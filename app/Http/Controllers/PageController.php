<?php

namespace App\Http\Controllers;

use App\Support\CalculatorRegistry;
use App\Support\GuideRegistry;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\View;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class PageController extends Controller
{
    private function baseUrl(Request $request): string
    {
        $configured = rtrim((string) config('app.url'), '/');
        if ($configured !== '' && ! str_contains($configured, 'localhost') && ! str_contains($configured, '127.0.0.1') && ! str_contains($configured, 'onrender.com')) {
            return $configured;
        }

        return 'https://smartcalctech.com';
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
                ? 'SmartCalcTech UK — Free Mortgage, VAT, Salary & Finance Calculators (£)'
                : 'SmartCalcTech — Free Online Mortgage, Finance, Tax & Salary Calculators',
            'description' => $isUk
                ? 'Fast, privacy-first UK online calculators built for accuracy. Estimate mortgage repayments, UK VAT (20%/5%), Stripe UK fees, hourly to annual salary (£), BMI, and compound interest.'
                : 'Fast, 100% browser-based calculators for US, UK & Canada users. Calculate mortgages, auto loans, compound interest, BMI/TDEE, Stripe fees, VAT/GST, hourly salary, tip, discounts, and more.',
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
                    'name' => 'SmartCalcTech',
                    'url' => $base,
                    'description' => 'Free, instant, browser-based financial, freelance, salary, health, and everyday calculators.',
                ],
            ],
        ];

        $this->shareSeo($seo);

        return Inertia::render('Home', [
            'region' => $isUk ? 'UK' : 'US',
            'seo' => $seo,
            'categories' => CalculatorRegistry::categories(),
            'calculators' => CalculatorRegistry::summaryList(),
            'featuredGuides' => array_slice(GuideRegistry::summaryList(), 0, 6),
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

        // Merge rich static SEO content from JSON (zero database queries)
        $seoContent = $calc['content'];
        $seoJsonPath = resource_path('data/calculatorSeoContent.json');
        if (is_file($seoJsonPath)) {
            $allSeoContent = json_decode((string) file_get_contents($seoJsonPath), true);
            if (is_array($allSeoContent) && isset($allSeoContent[$slug]) && is_array($allSeoContent[$slug])) {
                $rich = $allSeoContent[$slug];
                $seoContent = array_merge($seoContent, $rich);
                if (! empty($rich['how_it_works'])) {
                    $seoContent['intro'] = $rich['how_it_works'];
                }
            }
        }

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
        ], $seoContent['faqs']);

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
        $relatedGuides = GuideRegistry::forCalculator($slug);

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
                'content' => $seoContent,
            ],
            'related' => $related,
            'relatedGuides' => $relatedGuides,
        ]);
    }

    public function guides(Request $request): InertiaResponse
    {
        $base = $this->baseUrl($request);
        $canonical = "{$base}/guides";

        $seo = [
            'lang' => 'en-US',
            'title' => 'Financial, Tax & Everyday Guides — SmartCalcTech',
            'description' => 'In-depth, easy-to-follow guides covering US & UK mortgages, compound interest, Stamp Duty (SDLT), freelance payment fees, VAT/GST, salaries, and nutrition math.',
            'canonical' => $canonical,
            'hreflang' => [
                'en-US' => $canonical,
                'en-GB' => $canonical,
                'x-default' => $canonical,
            ],
            'og_type' => 'website',
            'jsonLd' => [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'CollectionPage',
                    'name' => 'SmartCalcTech Guides',
                    'url' => $canonical,
                    'description' => 'Original financial, tax, freelance, salary, and health guides with worked examples and interactive calculators.',
                ],
            ],
        ];

        $this->shareSeo($seo);

        return Inertia::render('Guides/Index', [
            'seo' => $seo,
            'categories' => GuideRegistry::categories(),
            'guides' => GuideRegistry::summaryList(),
        ]);
    }

    public function guide(Request $request, string $slug): InertiaResponse
    {
        $guide = GuideRegistry::find($slug);
        abort_if(! $guide, 404);

        $base = $this->baseUrl($request);
        $canonical = "{$base}/guides/{$slug}";

        $faqEntities = array_map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['answer'],
            ],
        ], $guide['faqs'] ?? []);

        $jsonLd = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $guide['title'],
                'description' => $guide['meta_description'],
                'author' => [
                    '@type' => 'Organization',
                    'name' => $guide['author'],
                    'url' => $base,
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => 'SmartCalcTech',
                    'url' => $base,
                ],
                'mainEntityOfPage' => $canonical,
                'datePublished' => '2026-12-30',
                'dateModified' => '2026-12-30',
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => "{$base}/"],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Guides', 'item' => "{$base}/guides"],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $guide['title'], 'item' => $canonical],
                ],
            ],
        ];

        if (! empty($faqEntities)) {
            $jsonLd[] = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqEntities,
            ];
        }

        $seo = [
            'lang' => 'en-US',
            'title' => $guide['meta_title'],
            'description' => $guide['meta_description'],
            'canonical' => $canonical,
            'hreflang' => [
                'en-US' => $canonical,
                'en-GB' => $canonical,
                'x-default' => $canonical,
            ],
            'og_type' => 'article',
            'jsonLd' => $jsonLd,
        ];

        $this->shareSeo($seo);

        $linkedCalculators = [];
        foreach ($guide['related_calculators'] ?? [] as $calcSlug) {
            $calc = CalculatorRegistry::find($calcSlug);
            if ($calc) {
                $linkedCalculators[] = [
                    'slug' => $calc['slug'],
                    'name' => $calc['name'],
                    'short_description' => $calc['short_description'],
                    'category_label' => $calc['category_label'],
                ];
            }
        }

        return Inertia::render('Guides/Show', [
            'seo' => $seo,
            'guide' => $guide,
            'linkedCalculators' => $linkedCalculators,
            'relatedGuides' => GuideRegistry::related($slug),
        ]);
    }

    public function staticPage(Request $request, string $page): InertiaResponse
    {
        $pages = [
            'about' => [
                'component' => 'Static/About',
                'title' => 'About SmartCalcTech — Fast, Free & Private Online Calculators',
                'description' => 'Learn about SmartCalcTech (smartcalctech.com), our mission to provide transparent, 100% browser-based financial, tax, health, and everyday calculators for US, UK, and Canada users.',
                'path' => '/about',
            ],
            'contact' => [
                'component' => 'Static/Contact',
                'title' => 'Contact SmartCalcTech — Feedback, Corrections & Suggestions',
                'description' => 'Get in touch with the SmartCalcTech editorial and engineering team at contact@smartcalctech.com for calculator suggestions, formula questions, or partnership inquiries.',
                'path' => '/contact',
            ],
            'privacy-policy' => [
                'component' => 'Static/PrivacyPolicy',
                'title' => 'Privacy Policy — SmartCalcTech (GDPR, UK GDPR & AdSense Ready)',
                'description' => 'Read the SmartCalcTech Privacy Policy detailing our zero-storage client-side calculations, cookies, Google AdSense advertising disclosures, and GDPR/CCPA rights.',
                'path' => '/privacy-policy',
            ],
            'terms' => [
                'component' => 'Static/Terms',
                'title' => 'Terms of Service — SmartCalcTech',
                'description' => 'Review the terms of use, informational accuracy notice, and liability disclaimers for SmartCalcTech online calculators.',
                'path' => '/terms',
            ],
            'disclaimer' => [
                'component' => 'Static/Disclaimer',
                'title' => 'Disclaimer — SmartCalcTech',
                'description' => 'Read the SmartCalcTech disclaimer stating that all calculators are for informational and educational purposes only, not financial, medical, tax, or legal advice.',
                'path' => '/disclaimer',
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

        $urls[] = [
            'loc' => "{$base}/guides",
            'priority' => '0.9',
            'changefreq' => 'weekly',
        ];

        foreach (GuideRegistry::all() as $guide) {
            $urls[] = [
                'loc' => "{$base}/guides/{$guide['slug']}",
                'priority' => '0.85',
                'changefreq' => 'monthly',
            ];
        }

        foreach (['/about', '/contact', '/privacy-policy', '/terms', '/disclaimer'] as $path) {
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
        $content = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /login/\n\nSitemap: {$base}/sitemap.xml\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
