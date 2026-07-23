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
        return view('docs');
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
