<?php

namespace Tests\Feature;

use App\Support\CalculatorRegistry;
use Tests\TestCase;

class CalcHubRoutesTest extends TestCase
{
    public function test_home_and_uk_home_render_with_seo_headers(): void
    {
        $us = $this->get('/');
        $us->assertOk();
        $us->assertSee('<html lang="en-US">', false);
        $us->assertSee('hreflang="en-GB"', false);
        $us->assertSee('hreflang="x-default"', false);

        $uk = $this->get('/uk');
        $uk->assertOk();
        $uk->assertSee('<html lang="en-GB">', false);
        $uk->assertSee('hreflang="en-US"', false);
    }

    public function test_all_nineteen_calculators_render_in_us_and_uk_modes(): void
    {
        $calculators = CalculatorRegistry::all();
        $this->assertCount(19, $calculators);

        foreach ($calculators as $calc) {
            $slug = $calc['slug'];

            $usRes = $this->get("/calculators/{$slug}");
            $usRes->assertOk();
            $usRes->assertSee('<html lang="en-US">', false);
            $usRes->assertSee('"@type":"FAQPage"', false);
            $usRes->assertSee('"@type":"WebApplication"', false);
            $usRes->assertSee('rel="canonical" href="https://smartcalctech.com/calculators/'.$slug.'"', false);

            $ukRes = $this->get("/uk/calculators/{$slug}");
            $ukRes->assertOk();
            $ukRes->assertSee('<html lang="en-GB">', false);
            $ukRes->assertSee('hreflang="en-US"', false);
        }
    }

    public function test_static_trust_pages_render(): void
    {
        foreach (['/about', '/contact', '/privacy-policy', '/terms', '/disclaimer'] as $path) {
            $res = $this->get($path);
            $res->assertOk();
            $res->assertSee('https://smartcalctech.com'.$path, false);
        }
    }

    public function test_sitemap_and_robots_are_valid(): void
    {
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $sitemap->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $sitemap->assertSee('<urlset', false);
        $sitemap->assertSee('https://smartcalctech.com/calculators/mortgage-calculator', false);
        $sitemap->assertSee('https://smartcalctech.com/calculators/auto-loan-calculator', false);
        $sitemap->assertSee('https://smartcalctech.com/calculators/bmi-calorie-calculator', false);
        $sitemap->assertSee('https://smartcalctech.com/calculators/tip-calculator', false);
        $sitemap->assertSee('https://smartcalctech.com/calculators/discount-sales-tax-calculator', false);
        $sitemap->assertSee('https://smartcalctech.com/disclaimer', false);
        $sitemap->assertSee('https://smartcalctech.com/privacy-policy', false);

        $xml = simplexml_load_string($sitemap->getContent());
        $this->assertNotFalse($xml, 'sitemap.xml must be valid XML');

        $robots = $this->get('/robots.txt');
        $robots->assertOk();
        $robots->assertSee('Sitemap: https://smartcalctech.com/sitemap.xml', false);
    }

    public function test_unknown_calculator_returns_404(): void
    {
        $this->get('/calculators/does-not-exist')->assertNotFound();
    }
}
