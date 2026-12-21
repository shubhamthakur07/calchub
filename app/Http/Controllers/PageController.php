<?php

namespace App\Http\Controllers;

use App\Support\CalculatorRegistry;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\View;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class PageController extends Controller
{
    private function baseUrl(Request $request): string
    {
        return rtrim(config('app.url') ?: $request->getSchemeAndHttpHost(), '/');
    }

    private function shareSeo(array $seo): void
    {
        View::share('seo', $seo);
    }

    public function home(Request $request, string $region = 'US'): InertiaResponse
    {
        $isUk = strtoupper($region) === 'UK';
        $base = $this->baseUrl($request);
        $canonical = $isUk ? "{$base}/uk" : "{$base}/";

        $seo = [
            'lang' => $isUk ? 'en-GB' : 'en-US',
            'title' => $isUk
                ? 'CalcHub UK — Free Mortgage, VAT, Salary & Finance Calculators (£)'
                : 'CalcHub — Free Online Mortgage, Finance, Tax & Salary Calculators',
            'description' => $isUk
                ? 'Fast, privacy-first UK online calculators built for accuracy. Estimate mortgage repayments, UK VAT (20%/5%), Stripe UK fees, hourly to annual salary (£), and compound interest.'
                : 'Fast, 100% browser-based calculators for US and UK users. Calculate mortgages, compound interest, loan payments, Stripe fees, VAT/GST, hourly to salary, percentages, and more.',
            'canonical' => $canonical,
            'hreflang' => [
                'en-US' => "{$base}/",
                'en-GB' => "{$base}/uk",
                'x-default' => "{$base}/",
            ],
            'og_type' => 'website',
            'jsonLd' => [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebSite',
                    'name' => 'CalcHub',
                    'url' => $base,
                    'description' => 'Free, instant, browser-based financial, freelance, salary, and everyday calculators.',
                ],
            ],
        ];

        $this->shareSeo($seo);

        return Inertia::render('Home', [
            'region' => $isUk ? 'UK' : 'US',
            'seo' => $seo,
            'categories' => CalculatorRegistry::categories(),
            'calculators' => CalculatorRegistry::summaryList(),
        ]);
    }

    public function calculator(Request $request, string $slug, string $region = 'US'): InertiaResponse
    {
        $calc = CalculatorRegistry::find($slug);
        abort_if(! $calc, 404);

        $isUk = strtoupper($region) === 'UK';
        $base = $this->baseUrl($request);
        $usUrl = "{$base}/calculators/{$slug}";
        $ukUrl = "{$base}/uk/calculators/{$slug}";
        $canonical = $isUk ? $ukUrl : $usUrl;

        $title = $isUk && ! empty($calc['uk_meta_title']) ? $calc['uk_meta_title'] : $calc['meta_title'];
        $description = $isUk && ! empty($calc['uk_meta_description']) ? $calc['uk_meta_description'] : $calc['meta_description'];
        $h1 = $isUk && ! empty($calc['uk_h1']) ? $calc['uk_h1'] : $calc['h1'];

        $faqEntities = array_map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['answer'],
            ],
        ], $calc['content']['faqs']);

        $jsonLd = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebApplication',
                'name' => $h1,
                'url' => $canonical,
                'applicationCategory' => 'FinanceApplication',
                'operatingSystem' => 'All',
                'offers' => [
                    '@type' => 'Offer',
                    'price' => '0',
                    'priceCurrency' => $isUk ? 'GBP' : 'USD',
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqEntities,
            ],
        ];

        $seo = [
            'lang' => $isUk ? 'en-GB' : 'en-US',
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'hreflang' => [
                'en-US' => $usUrl,
                'en-GB' => $ukUrl,
                'x-default' => $usUrl,
            ],
            'og_type' => 'article',
            'jsonLd' => $jsonLd,
        ];

        $this->shareSeo($seo);

        $related = CalculatorRegistry::related($slug);

        return Inertia::render("Calculators/{$calc['component']}", [
            'region' => $isUk ? 'UK' : 'US',
            'seo' => $seo,
            'calculator' => [
                'slug' => $calc['slug'],
                'name' => $calc['name'],
                'h1' => $h1,
                'short_description' => $isUk && ! empty($calc['uk_short_description']) ? $calc['uk_short_description'] : $calc['short_description'],
                'category' => $calc['category'],
                'category_label' => $calc['category_label'],
                'badge' => $calc['badge'] ?? null,
                'content' => $calc['content'],
            ],
            'related' => $related,
        ]);
    }

    public function staticPage(Request $request, string $page): InertiaResponse
    {
        $pages = [
            'about' => [
                'component' => 'Static/About',
                'title' => 'About CalcHub — Fast, Free & Private Online Calculators',
                'description' => 'Learn about CalcHub, our mission to provide transparent, 100% browser-based financial, tax, and everyday calculators for US, UK, and global users.',
                'path' => '/about',
            ],
            'contact' => [
                'component' => 'Static/Contact',
                'title' => 'Contact CalcHub — Feedback, Corrections & Suggestions',
                'description' => 'Get in touch with the CalcHub editorial and engineering team for calculator suggestions, formula questions, or partnership inquiries.',
                'path' => '/contact',
            ],
            'privacy-policy' => [
                'component' => 'Static/PrivacyPolicy',
                'title' => 'Privacy Policy — CalcHub (GDPR, UK GDPR & AdSense Ready)',
                'description' => 'Read the CalcHub Privacy Policy detailing our zero-storage client-side calculations, cookie preferences, UK/EU GDPR rights, and advertising disclosures.',
                'path' => '/privacy-policy',
            ],
            'terms' => [
                'component' => 'Static/Terms',
                'title' => 'Terms of Service — CalcHub',
                'description' => 'Review the terms of use, informational accuracy notice, and liability disclaimers for CalcHub online calculators.',
                'path' => '/terms',
            ],
        ];

        abort_if(! isset($pages[$page]), 404);
        $meta = $pages[$page];
        $base = $this->baseUrl($request);
        $canonical = "{$base}{$meta['path']}";

        $seo = [
            'lang' => 'en-US',
            'title' => $meta['title'],
            'description' => $meta['description'],
            'canonical' => $canonical,
            'hreflang' => [
                'en-US' => $canonical,
                'en-GB' => $canonical,
                'x-default' => $canonical,
            ],
            'og_type' => 'website',
            'jsonLd' => [],
        ];

        $this->shareSeo($seo);

        return Inertia::render($meta['component'], [
            'seo' => $seo,
        ]);
    }

    public function sitemap(Request $request): Response
    {
        $base = $this->baseUrl($request);
        $today = date('Y-m-d');

        $urls = [
            ['loc' => "{$base}/", 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => "{$base}/uk", 'priority' => '0.9', 'changefreq' => 'weekly'],
        ];

        foreach (CalculatorRegistry::all() as $calc) {
            $urls[] = [
                'loc' => "{$base}/calculators/{$calc['slug']}",
                'priority' => '0.9',
                'changefreq' => 'monthly',
            ];
            $urls[] = [
                'loc' => "{$base}/uk/calculators/{$calc['slug']}",
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        foreach (['/about', '/contact', '/privacy-policy', '/terms'] as $path) {
            $urls[] = [
                'loc' => "{$base}{$path}",
                'priority' => '0.5',
                'changefreq' => 'yearly',
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>".htmlspecialchars($u['loc'], ENT_XML1)."</loc>\n";
            $xml .= "    <lastmod>{$today}</lastmod>\n";
            $xml .= "    <changefreq>{$u['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$u['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(Request $request): Response
    {
        $base = $this->baseUrl($request);
        $content = "User-agent: *\nAllow: /\n\nSitemap: {$base}/sitemap.xml\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
