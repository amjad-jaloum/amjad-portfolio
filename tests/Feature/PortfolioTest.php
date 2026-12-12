<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_portfolio_page_renders_all_enabled_sections(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('SecHome', false);
        $response->assertSee('SecProjects', false);
        $response->assertSee('SecAbout', false);
        $response->assertSee('SecContact', false);
        $response->assertSee('Integrated Career & Social Platform');
        $response->assertSee('CareerAI');
    }

    public function test_disabled_section_is_omitted_from_navigation_and_body(): void
    {
        config()->set('portfolio.sections.projects.enabled', false);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('id="SecProjects"', false);
        $response->assertDontSee('href="#SecProjects"', false);
    }

    public function test_static_export_generates_dist_index_with_relative_assets(): void
    {
        $exportDir = 'storage/framework/testing-dist';
        $fullExportPath = base_path($exportDir);
        File::deleteDirectory($fullExportPath);

        $createdDummyManifest = false;
        $manifestPath = public_path('build/manifest.json');
        if (! File::exists($manifestPath)) {
            File::ensureDirectoryExists(dirname($manifestPath));
            File::put($manifestPath, json_encode([
                'resources/css/app.css' => ['file' => 'assets/app.css', 'src' => 'resources/css/app.css', 'isEntry' => true],
                'resources/js/app.js' => ['file' => 'assets/app.js', 'src' => 'resources/js/app.js', 'isEntry' => true],
            ]));
            $createdDummyManifest = true;
        }

        try {
            $this->artisan('portfolio:export', ['--output' => $exportDir])
                ->assertSuccessful();

            $exportedHtml = File::get($fullExportPath.DIRECTORY_SEPARATOR.'index.html');

            $this->assertStringContainsString('href="./apple-touch-icon.png"', $exportedHtml);
            $this->assertStringContainsString("url('./Img/Pngtree.png')", $exportedHtml);
            $this->assertStringNotContainsString('http://localhost', $exportedHtml);
            $this->assertFileExists($fullExportPath.DIRECTORY_SEPARATOR.'.nojekyll');
            $this->assertFileExists($fullExportPath.DIRECTORY_SEPARATOR.'Img'.DIRECTORY_SEPARATOR.'amjad.png');
            $this->assertFileExists($fullExportPath.DIRECTORY_SEPARATOR.'MyResumes'.DIRECTORY_SEPARATOR.'Amgad-Galaom-Software-Engineer.pdf');
        } finally {
            File::deleteDirectory($fullExportPath);
            if ($createdDummyManifest) {
                File::delete($manifestPath);
            }
        }
    }
}
