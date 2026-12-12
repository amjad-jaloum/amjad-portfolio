<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $portfolio = config('portfolio');

        $sections = collect($portfolio['sections'] ?? [])
            ->filter(fn (array $section): bool => $section['enabled'] ?? true)
            ->all();

        $navSections = collect($sections)
            ->filter(fn (array $section): bool => $section['in_nav'] ?? false)
            ->all();

        $drawerSections = collect($sections)
            ->filter(fn (array $section): bool => $section['in_drawer'] ?? false)
            ->all();

        return view('portfolio.index', [
            'meta' => $portfolio['meta'] ?? [],
            'sections' => $sections,
            'navSections' => $navSections,
            'drawerSections' => $drawerSections,
            'hero' => $portfolio['hero'] ?? [],
            'projects' => $portfolio['projects'] ?? [],
            'about' => $portfolio['about'] ?? [],
            'resumes' => $portfolio['resumes'] ?? [],
            'socials' => $portfolio['socials'] ?? [],
            'themes' => $portfolio['themes'] ?? [],
        ]);
    }
}
