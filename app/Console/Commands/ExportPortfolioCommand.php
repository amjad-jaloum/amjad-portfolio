<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Vite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\URL;

class ExportPortfolioCommand extends Command
{
    protected $signature = 'portfolio:export
        {--output=dist : Output directory relative to the project root}
        {--build : Run npm run build before exporting}';

    protected $description = 'Export the Laravel portfolio as a static site (ready for GitHub Pages)';

    public function handle(Kernel $kernel, Vite $vite): int
    {
        if ($this->option('build')) {
            $this->info('Building Vite assets...');
            $result = Process::path(base_path())->run('npm run build', function (string $type, string $output): void {
                $this->output->write($output);
            });

            if (! $result->successful()) {
                $this->error('Vite build failed.');

                return self::FAILURE;
            }
        }

        if (! File::exists(public_path('build/manifest.json'))) {
            $this->error('Missing public/build/manifest.json. Run "npm run build" or pass --build.');

            return self::FAILURE;
        }

        $outputOption = trim((string) $this->option('output'), "/\\");
        if ($outputOption === '' || str_contains($outputOption, '..')) {
            $this->error('Invalid output directory.');

            return self::FAILURE;
        }

        $outputPath = base_path($outputOption);

        $previousAssetUrl = config('app.asset_url');
        config(['app.asset_url' => '.']);
        URL::forceRootUrl('.');
        $vite->useHotFile(storage_path('framework/export-disabled.hot'));

        try {
            $request = Request::create('/', 'GET');
            $response = $kernel->handle($request);

            if ($response->getStatusCode() !== 200) {
                $this->error('Failed to render portfolio route. HTTP status: '.$response->getStatusCode());

                return self::FAILURE;
            }

            $html = $response->getContent();
        } finally {
            config(['app.asset_url' => $previousAssetUrl]);
            URL::forceRootUrl(null);
            $vite->useHotFile(public_path('hot'));
        }

        if (File::exists($outputPath)) {
            File::deleteDirectory($outputPath);
        }
        File::makeDirectory($outputPath, 0755, true);

        $this->copyPublicAssets(public_path(), $outputPath);

        File::put($outputPath.DIRECTORY_SEPARATOR.'index.html', $html);
        File::put($outputPath.DIRECTORY_SEPARATOR.'.nojekyll', '');

        $this->info("Static portfolio exported to {$outputOption}/");

        return self::SUCCESS;
    }

    private function copyPublicAssets(string $source, string $destination): void
    {
        $excluded = ['index.php', '.htaccess', 'hot'];

        foreach (File::directories($source) as $directory) {
            $name = basename($directory);
            if ($name === 'storage') {
                continue;
            }
            File::copyDirectory($directory, $destination.DIRECTORY_SEPARATOR.$name);
        }

        foreach (File::files($source) as $file) {
            $name = $file->getFilename();
            if (in_array($name, $excluded, true)) {
                continue;
            }
            File::copy($file->getPathname(), $destination.DIRECTORY_SEPARATOR.$name);
        }
    }
}
