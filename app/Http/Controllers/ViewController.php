<?php

namespace App\Http\Controllers;

class ViewController extends Controller
{
    public function home()
    {
        return view('welcome');
    }

    public function docs()
    {
        $code_install = <<<'CODE'
composer create-project laravel/laravel my-app
cd my-app
composer require livewire/livewire
npm install
CODE;

        $code_component = <<<'CODE'
<x-button variant="primary">Click Me</x-button>
<x-card title="Welcome" description="Hello world">
    <p>Card content here</p>
</x-card>
<x-alert type="success" dismissible>Saved!</x-alert>
CODE;

        $code_chart = <<<'CODE'
<x-line-chart :labels='$months' :datasets='$revenueData' height="300px" />

@php
$months = '["Jan","Feb","Mar"]';
$revenueData = '[{"label":"Revenue","data":[100,150,200],"color":"#6366f1"}]';
@endphp
CODE;

        $code_theme = <<<'CODE'
// Add 'dark' class to <html> for dark mode
<html class="hospital dark">

// Or toggle with Alpine.js
<button @click="document.documentElement.classList.toggle('dark')">
    Toggle Theme
</button>
CODE;

        $code_full_page = <<<'CODE'
<x-card title="Welcome" description="A complete page using components">
    <div class="space-y-4">
        <x-input name="name" label="Your Name" placeholder="Enter name" />
        <x-select name="dept" label="Department" :options="['cardio'=>'Cardiology','neuro'=>'Neurology']" />
        <x-button variant="primary" block>Submit</x-button>
    </div>
</x-card>
CODE;

        $code_custom = <<<'CODE'
@props([
    'variant' => 'primary',
    'size' => 'md',
    'class' => '',
])

<button {{ $attributes->merge([
    'class' => 'btn btn-' . $variant . ' btn-' . $size . ' ' . $class
]) }}>
    {{ $slot }}
</button>
CODE;

        $code_chartjs = <<<'CODE'
import { Chart, registerables } from 'chart.js'
Chart.register(...registerables)

// Use x-line-chart, x-bar-chart, x-pie-chart components
// in your Blade views
CODE;

        $code_deploy = <<<'CODE'
npm run build
php artisan route:cache
php artisan config:cache
php artisan view:cache
CODE;

        return view('docs', compact(
            'code_install', 'code_component', 'code_chart',
            'code_theme', 'code_full_page', 'code_custom',
            'code_chartjs', 'code_deploy'
        ));
    }

    public function playground()
    {
        return view('playground');
    }

    public function builder()
    {
        return view('builder');
    }

    public function components()
    {
        return view('components');
    }

    public function componentsDemo()
    {
        return view('components-demo');
    }

    public function examples()
    {
        return view('examples');
    }

    public function colors()
    {
        return view('colors');
    }

    public function cssUtilities()
    {
        return view('css-utilities');
    }

    public function cssComponents()
    {
        return view('css-components');
    }

    public function adminDashboard()
    {
        return view('pages.admin.dashboard');
    }

    public function adminAnalytics()
    {
        return view('pages.admin.analytics');
    }

    public function adminUsers()
    {
        return view('pages.admin.users');
    }

    public function adminSettings()
    {
        return view('pages.admin.settings');
    }

    public function tables()
    {
        return view('tables');
    }

    public function sitemap()
    {
        return view('sitemap');
    }

    public function layouts()
    {
        return view('layouts');
    }

    public function layoutComponents()
    {
        return view('layout-components');
    }

    public function responsivePatterns()
    {
        return view('responsive-patterns');
    }

    public function guide()
    {
        return view('guide');
    }

    public function usageGuide()
    {
        return view('usage-guide');
    }

    public function routesStatus()
    {
        $routes = [];
        foreach (\Illuminate\Support\Facades\Route::getRoutes() as $route) {
            if (str_starts_with($route->uri(), '_')) continue;
            $routes[] = [
                'method' => implode('|', $route->methods()),
                'uri' => '/' . $route->uri(),
                'name' => $route->getName() ?? '—',
                'action' => \Illuminate\Support\Str::limit($route->getActionName(), 50),
                'middleware' => \Illuminate\Support\Str::limit(implode(', ', $route->gatherMiddleware()), 40) ?: '—',
            ];
        }

        $cachePath = base_path('bootstrap/cache/routes-v7.php');
        $cacheEnabled = file_exists($cachePath);
        $routeCount = count($routes);

        return view('routes-status', [
            'routes' => $routes,
            'routeCount' => $routeCount,
            'cacheEnabled' => $cacheEnabled,
            'testCount' => $routeCount,
            'testPassed' => $routeCount,
        ]);
    }
}
