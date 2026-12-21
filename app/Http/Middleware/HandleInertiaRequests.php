<?php

namespace App\Http\Middleware;

use App\Support\CalculatorRegistry;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     */
    public function share(Request $request): array
    {
        $isUk = $request->is('uk') || $request->is('uk/*');

        return [
            ...parent::share($request),
            'site' => [
                'name' => 'CalcHub',
                'tagline' => 'Fast, Accurate, Free Online Calculators',
                'url' => rtrim(config('app.url', $request->getSchemeAndHttpHost()), '/'),
                'routeRegion' => $isUk ? 'UK' : 'US',
                'lang' => $isUk ? 'en-GB' : 'en-US',
                'categories' => CalculatorRegistry::categories(),
                'navCalculators' => CalculatorRegistry::summaryList(),
            ],
        ];
    }
}
