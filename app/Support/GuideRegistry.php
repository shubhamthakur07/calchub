<?php

namespace App\Support;

class GuideRegistry
{
    public static function categories(): array
    {
        return [
            ['id' => 'all', 'name' => 'All Guides'],
            ['id' => 'finance', 'name' => 'Mortgage & Finance'],
            ['id' => 'freelance', 'name' => 'Freelance & Tax'],
            ['id' => 'salary', 'name' => 'Salary & Work'],
            ['id' => 'everyday', 'name' => 'Health & Everyday'],
        ];
    }

    public static function summaryList(): array
    {
        return array_map(fn (array $g) => [
            'slug' => $g['slug'],
            'title' => $g['title'],
            'category' => $g['category'],
            'category_label' => $g['category_label'],
            'excerpt' => $g['excerpt'],
            'read_time' => $g['read_time'],
            'updated_at' => $g['updated_at'],
            'author' => $g['author'],
            'badge' => $g['badge'] ?? null,
        ], self::all());
    }

    public static function find(string $slug): ?array
    {
        foreach (self::all() as $guide) {
            if ($guide['slug'] === $slug) {
                return $guide;
            }
        }

        return null;
    }

    public static function forCalculator(string $calcSlug): array
    {
        $matches = [];
        foreach (self::all() as $guide) {
            if (in_array($calcSlug, $guide['related_calculators'] ?? [], true)) {
                $matches[] = [
                    'slug' => $guide['slug'],
                    'title' => $guide['title'],
                    'excerpt' => $guide['excerpt'],
                    'read_time' => $guide['read_time'],
                    'category_label' => $guide['category_label'],
                ];
            }
        }

        return array_slice($matches, 0, 3);
    }

    public static function related(string $slug): array
    {
        $current = self::find($slug);
        if (! $current) {
            return [];
        }

        $items = [];
        foreach (self::all() as $g) {
            if ($g['slug'] === $slug) {
                continue;
            }
            if ($g['category'] === $current['category']) {
                $items[] = [
                    'slug' => $g['slug'],
                    'title' => $g['title'],
                    'excerpt' => $g['excerpt'],
                    'read_time' => $g['read_time'],
                    'category_label' => $g['category_label'],
                ];
            }
        }

        foreach (self::all() as $g) {
            if (count($items) >= 3) {
                break;
            }
            if ($g['slug'] === $slug) {
                continue;
            }
            if (! in_array($g['slug'], array_column($items, 'slug'), true)) {
                $items[] = [
                    'slug' => $g['slug'],
                    'title' => $g['title'],
                    'excerpt' => $g['excerpt'],
                    'read_time' => $g['read_time'],
                    'category_label' => $g['category_label'],
                ];
            }
        }

        return array_slice($items, 0, 3);
    }

    public static function all(): array
    {
        return [
            [
                'slug' => 'mortgage-payment-guide-us-vs-uk',
                'title' => 'How Mortgage Payments Work in the US vs UK (2026 Guide & Examples)',
                'meta_title' => 'US vs UK Mortgage Payments Explained (Formulas & Examples) | SmartCalcTech',
                'meta_description' => 'Understand exactly how monthly mortgage payments are calculated in the US and UK, including fixed vs tracker deals, escrow/taxes, down payments, and worked examples.',
                'category' => 'finance',
                'category_label' => 'Mortgage & Finance',
                'badge' => 'Essential Guide',
                'read_time' => '7 min read',
                'updated_at' => 'December 2026',
                'author' => 'SmartCalcTech Editorial Team',
                'reviewer' => 'Reviewed for formula accuracy',
                'excerpt' => 'A clear breakdown of amortization, interest rates, down payments, and why US 30-year fixed mortgages differ sharply from UK 2- to 5-year fixed deals.',
                'related_calculators' => ['mortgage-calculator', 'mortgage-overpayment-calculator', 'stamp-duty-calculator'],
                'key_takeaways' => [
                    'Both US and UK repayment mortgages use the same standard amortization formula to split each monthly payment between principal and interest.',
                    'US borrowers typically lock a single rate for 15 or 30 years, while UK borrowers usually refix every 2 or 5 years onto a new rate.',
                    'Sticker price is never the full monthly cost: US buyers must budget for property tax, insurance, HOA, and PMI; UK buyers must plan for Stamp Duty (SDLT), council tax, and buildings insurance.',
                    'In the early years of a 25- or 30-year loan, most of every payment goes toward interest — which is why small extra payments create huge lifetime savings.',
                ],
                'sections' => [
                    [
                        'heading' => 'The Core Mortgage Payment Formula',
                        'paragraphs' => [
                            'Whether you are buying a townhouse in Austin or a semi-detached home in Manchester, a standard capital-and-interest repayment mortgage uses the exact same present-value annuity formula. Lenders calculate the fixed monthly payment required to bring your loan balance down to zero over the agreed number of months.',
                            'The formula is M = P × [r(1 + r)^n] / [(1 + r)^n − 1], where P is the loan principal (home price minus deposit or down payment), r is the monthly interest rate (annual rate divided by 12), and n is the total number of monthly payments (for example, 360 for a 30-year loan or 300 for a 25-year loan).',
                            'Notice what happens when interest rates rise by even one percentage point: because interest is charged on the remaining principal every single month, a 1% rate jump on a 300,000 loan does not just add a small fee — it raises the monthly cost noticeably and adds tens of thousands in cumulative interest over the life of the loan.',
                        ],
                    ],
                    [
                        'heading' => 'Key Differences Between US and UK Mortgages',
                        'paragraphs' => [
                            'Although the underlying math is identical, mortgage market structure differs significantly between the United States and the United Kingdom. Understanding these differences prevents painful surprises when comparing online calculators.',
                            'In the US, the 30-year fixed-rate mortgage is the dominant product. Once you close, your principal-and-interest payment stays unchanged for three decades unless you refinance. In the UK, borrowers normally take a 25- to 35-year term overall, but the interest rate is fixed only for an initial 2-, 3-, or 5-year period. At the end of that period you remortgage onto a new deal — otherwise you revert to the lender’s higher Standard Variable Rate (SVR).',
                        ],
                        'table' => [
                            'headers' => ['Feature', 'United States', 'United Kingdom'],
                            'rows' => [
                                ['Typical Loan Term', '15 or 30 years', '25 to 35 years'],
                                ['Rate Lock Period', 'Full term (fixed)', '2, 3, or 5 years (then remortgage)'],
                                ['Minimum Deposit', '3%–20% (PMI below 20%)', '5%–15% (better LTV tiers at 10%+)'],
                                ['Upfront Purchase Tax', 'Varies by state/county', 'Stamp Duty (SDLT / LBTT / LTT)'],
                                ['Early Repayment Penalty', 'Usually none on conforming loans', 'Often 1%–5% during fixed period'],
                            ],
                        ],
                    ],
                    [
                        'heading' => 'Worked Example: $360,000 US Loan vs £270,000 UK Loan',
                        'paragraphs' => [
                            'Suppose a US buyer purchases a $450,000 home with 20% down ($90,000), leaving a $360,000 loan at 6.5% APR over 30 years (360 months). Using the amortization formula, the monthly principal-and-interest payment comes to roughly $2,275.44. Over 30 years, total payments reach about $819,158 — meaning roughly $459,158 is interest.',
                            'Now consider a UK buyer purchasing a £300,000 home with a 10% deposit (£30,000), borrowing £270,000 at 4.75% over 25 years (300 months). The monthly repayment is roughly £1,539.32. In month one, about £1,068.75 goes to interest and only £470.57 reduces the loan balance. Each month, the interest share shrinks slightly as the balance falls.',
                            'This front-loaded interest curve is why comparing only the monthly payment can mislead buyers. Extending a term from 25 years to 35 years lowers the monthly payment, but increases total interest paid dramatically.',
                        ],
                    ],
                    [
                        'heading' => 'Hidden Costs You Should Always Budget For',
                        'paragraphs' => [
                            'A smart affordability check never stops at principal and interest. In the US, lenders often bundle property taxes and homeowners insurance into an escrow account, pushing the true monthly payment 20%–35% higher than principal and interest alone. Condos and planned communities may also charge HOA dues, and putting less than 20% down triggers Private Mortgage Insurance (PMI).',
                            'In the UK, Stamp Duty Land Tax (England and Northern Ireland), LBTT (Scotland), or LTT (Wales) must be paid upfront in cash — it is not usually added to the mortgage. Add solicitor fees, valuation/survey costs, mortgage product fees, and buildings insurance before finalizing your deposit budget.',
                        ],
                        'bullets' => [
                            'Keep total housing cost (mortgage + taxes + insurance) comfortably below 28%–33% of gross monthly income where possible.',
                            'Maintain a separate emergency fund after paying your deposit and closing costs.',
                            'Stress-test your budget by running the calculator at 1%–1.5% above today’s quoted rate.',
                        ],
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'Does making one extra mortgage payment per year really save years?',
                        'answer' => 'Yes. Making one extra full monthly payment toward principal each year typically shaves 4 to 6 years off a 30-year mortgage (depending on your interest rate) because it cuts the balance early and avoids decades of compounding interest on that portion.',
                    ],
                    [
                        'question' => 'What is Loan-to-Value (LTV) and why does it matter?',
                        'answer' => 'LTV is your loan amount divided by the property value. Lower LTV tiers (such as 80%, 75%, or 60%) signal lower risk to lenders and unlock noticeably cheaper interest rates in both the US and UK.',
                    ],
                    [
                        'question' => 'Is a 15-year mortgage always better than a 30-year mortgage?',
                        'answer' => 'A 15-year mortgage saves a huge amount of interest and usually carries a lower rate, but it locks you into higher mandatory payments. Many borrowers prefer a 30-year term for flexibility and voluntarily overpay when cash flow is strong.',
                    ],
                ],
            ],
            [
                'slug' => 'mortgage-overpayment-vs-investing',
                'title' => 'Mortgage Overpayment vs Investing: Which Builds More Wealth?',
                'meta_title' => 'Mortgage Overpayment vs Investing: Complete Comparison | SmartCalcTech',
                'meta_description' => 'Should you pay down your mortgage early or invest extra cash in index funds? Compare guaranteed interest savings, taxes, liquidity, and worked scenarios.',
                'category' => 'finance',
                'category_label' => 'Mortgage & Finance',
                'read_time' => '6 min read',
                'updated_at' => 'December 2026',
                'author' => 'SmartCalcTech Editorial Team',
                'reviewer' => 'Reviewed for formula accuracy',
                'excerpt' => 'A practical framework for deciding whether extra monthly cash should attack your mortgage balance or compound inside a long-term investment account.',
                'related_calculators' => ['mortgage-overpayment-calculator', 'compound-interest-calculator', 'sip-step-up-calculator'],
                'key_takeaways' => [
                    'Every extra unit paid toward your mortgage earns a guaranteed, tax-free return equal to your mortgage interest rate.',
                    'Long-term equity investing historically averages higher returns, but with market volatility and potential taxes outside tax-advantaged accounts.',
                    'Liquidity matters: money locked inside home equity cannot easily be spent in a job loss or emergency without selling or refinancing.',
                    'A split strategy — funding tax-advantaged accounts first, then overpaying your mortgage — often balances math and peace of mind.',
                ],
                'sections' => [
                    [
                        'heading' => 'The True Return of Paying Down Your Mortgage',
                        'paragraphs' => [
                            'When you pay an extra $300 or £300 toward your mortgage principal, you stop being charged your mortgage interest rate on that money every month until the loan ends. Because avoiding interest does not generate a taxable gain, a 5.5% mortgage overpayment behaves like a guaranteed, risk-free, after-tax return of 5.5% per year.',
                            'To beat that risk-free benchmark in a regular taxable brokerage account, an investment may need to return significantly more before tax — and you have to accept ups and downs along the way. Inside tax-sheltered accounts such as a 401(k), Roth IRA, Stocks & Shares ISA, or workplace pension, the comparison becomes much more favorable for investing.',
                        ],
                    ],
                    [
                        'heading' => 'Side-by-Side Comparison: $300/Month Extra Over 15 Years',
                        'paragraphs' => [
                            'Consider a borrower with $300 per month of spare cash and 15 years remaining on a 5.5% mortgage. Overpaying gives a steady, predictable reduction in debt and interest. Investing the same $300 per month into a diversified index fund delivering 7.5% annualized net return produces a larger ending balance, though actual returns will fluctuate year to year.',
                        ],
                        'table' => [
                            'headers' => ['Strategy (15 Years)', 'Total Cash Added', 'Estimated Net Benefit', 'Risk Level'],
                            'rows' => [
                                ['Overpay 5.5% Mortgage', '$54,000', '~$28,000+ interest avoided & earlier payoff', 'Zero market risk'],
                                ['Invest at 7.5% (Tax-Sheltered)', '$54,000', '~$97,000 portfolio (~$43,000 growth)', 'Moderate–High'],
                                ['High-Yield Savings at 4.0%', '$54,000', '~$73,500 before tax', 'Very Low'],
                            ],
                        ],
                    ],
                    [
                        'heading' => 'How Interest Rates, Taxes & Time Horizon Shift the Winner',
                        'paragraphs' => [
                            'The right choice changes dramatically depending on your tax bracket, your mortgage rate, and how many years remain before you need the money. In the United States, homeowners who itemize deductions can sometimes deduct mortgage interest on qualifying loan balances, lowering the effective after-tax cost of the mortgage even further. Most standard-deduction filers do not receive that benefit, so their stated APR equals their true effective rate.',
                            'In the United Kingdom, mortgage interest on your primary residence is never tax-deductible. However, UK residents benefit from generous annual tax-free wrappers — most notably the Stocks & Shares ISA and workplace pensions with employer matching and upfront tax relief. Investing inside a pension or ISA prevents capital gains and dividend taxes from eroding your long-term compounding.',
                            'Time horizon is equally critical. Over a 2- to 3-year window, global stock markets can drop 20% or more — making overpaying a 5.5% mortgage far safer if you plan to move or pay off the loan soon. Over a 15- to 25-year window, diversified equity index funds have historically delivered positive real returns far more often than short horizons.',
                        ],
                    ],
                    [
                        'heading' => 'Liquidity, Psychological Peace & Real-World Risks',
                        'paragraphs' => [
                            'Spreadsheets rarely capture cash-flow stress. Extra payments sent to your mortgage reduce your principal permanently, but unless you hold a flexible offset mortgage, you cannot easily withdraw those dollars or pounds to handle a medical bill, home repair, or sudden job loss. If you lose income while holding $40,000 in extra home equity and only $1,000 in checking, your lender will still expect next month’s payment on time.',
                            'On the other hand, holding a fully paid-off home carries unmistakable emotional security. Eliminating your largest fixed monthly bill lowers the income required to live comfortably, gives you career flexibility, and cuts sequence-of-returns risk dramatically as you approach retirement. That is why personal finance professionals evaluate both the mathematical expected value and your personal risk tolerance before recommending one path.',
                        ],
                        'bullets' => [
                            'Keep a dedicated 3- to 6-month emergency fund in an accessible high-yield savings account before locking extra cash into either your home or the stock market.',
                            'Never skip an employer 401(k) or UK workplace pension match — it is an immediate return no mortgage overpayment can beat.',
                            'If you decide to overpay a UK fixed-rate deal, verify the annual penalty-free limit (usually 10% of the outstanding balance) so you do not trigger Early Repayment Charges.',
                            'Revisit the decision each time your fixed rate resets or interest rates move by more than 1%.',
                        ],
                    ],
                    [
                        'heading' => 'A Practical Order of Operations',
                        'paragraphs' => [
                            'For most households, this decision is not strictly all-or-nothing. Before making extra mortgage payments, clear any high-interest consumer debt (credit cards, payday loans, or high-APR car finance), build a 3- to 6-month emergency fund in liquid cash, and claim your full employer retirement match — which is an immediate 50% to 100% return.',
                            'In the UK, also check your lender’s Early Repayment Charge (ERC) limit. Most fixed-rate UK mortgages allow you to overpay up to 10% of the remaining balance per year penalty-free. Exceeding that cap can trigger hefty fees that wipe out the interest saved.',
                        ],
                        'bullets' => [
                            'Favor overpaying if your mortgage rate is high (6%+), you are nearing retirement, or being debt-free significantly reduces stress.',
                            'Favor investing if your mortgage rate is low (under 4%), you have a 10+ year time horizon, and you still have unused tax-advantaged allowance.',
                            'Use a 50/50 split if you want both lower future monthly obligations and long-term compounding.',
                        ],
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'Should mortgage overpayments reduce the term or the monthly payment?',
                        'answer' => 'Reducing the term saves the most total interest because you clear the debt sooner. Reducing the monthly payment gives you extra monthly breathing room, though you pay slightly more interest unless you keep paying the old higher amount.',
                    ],
                    [
                        'question' => 'Can I access mortgage overpayments later if I need cash?',
                        'answer' => 'Usually not without refinancing, taking a home equity loan, or having a specific offset/flexible mortgage feature. That is why keeping an emergency fund outside your house is critical.',
                    ],
                    [
                        'question' => 'Does overpaying help me get a better remortgage rate in the UK?',
                        'answer' => 'Yes. Lowering your balance can push you into a lower LTV bracket (for example, from 82% down to 75%) before your fixed deal ends, unlocking noticeably cheaper rates on your next mortgage.',
                    ],
                ],
            ],
            [
                'slug' => 'compound-interest-wealth-building-guide',
                'title' => 'Compound Interest Explained: How Consistent Investing Multiplies Wealth',
                'meta_title' => 'Compound Interest Guide: Formula, Rule of 72 & Examples | SmartCalcTech',
                'meta_description' => 'Learn how compound interest works, why compounding frequency matters, how to use the Rule of 72, and see how starting 10 years earlier transforms retirement savings.',
                'category' => 'finance',
                'category_label' => 'Mortgage & Finance',
                'read_time' => '6 min read',
                'updated_at' => 'December 2026',
                'author' => 'SmartCalcTech Editorial Team',
                'reviewer' => 'Reviewed for formula accuracy',
                'excerpt' => 'How interest-on-interest works in real life, with the exact formula, the Rule of 72, and a side-by-side table showing why time beats timing.',
                'related_calculators' => ['compound-interest-calculator', 'sip-step-up-calculator', 'loan-payment-calculator'],
                'key_takeaways' => [
                    'Compound interest calculates returns on both your original deposit and all previously earned interest.',
                    'Time in the market matters far more than contribution size: starting at age 25 instead of 35 can nearly double your ending balance.',
                    'Small differences in annual fees (0.1% vs 1.0%) quietly compound against you over decades.',
                    'The Rule of 72 gives an instant estimate of doubling time: divide 72 by your annual return percentage.',
                ],
                'sections' => [
                    [
                        'heading' => 'Simple Interest vs Compound Interest',
                        'paragraphs' => [
                            'With simple interest, you only ever earn interest on your original principal. If you invest $10,000 at 7% simple interest for 30 years, you earn $700 every single year and finish with $31,000.',
                            'With compound interest, every year’s earnings stay inside the account and begin earning interest of their own. Using A = P(1 + r/n)^(nt), that same $10,000 earning 7% compounded annually grows to $76,123 after 30 years — more than double the simple-interest result, without adding a single extra dollar.',
                        ],
                    ],
                    [
                        'heading' => 'Why Starting Early Beats Investing More Later',
                        'paragraphs' => [
                            'Compounding looks slow in years 1 through 5, which discourages many beginners. The dramatic curve happens in years 15 through 30, when annual investment growth exceeds your own yearly contributions.',
                        ],
                        'table' => [
                            'headers' => ['Scenario (7% Annual Return)', 'Monthly Contribution', 'Total Contributed', 'Balance at Age 60'],
                            'rows' => [
                                ['Start at Age 25 (35 yrs)', '$300', '$126,000', '~$516,000'],
                                ['Start at Age 35 (25 yrs)', '$300', '$90,000', '~$236,000'],
                                ['Start at Age 45 (15 yrs)', '$600', '$108,000', '~$187,000'],
                            ],
                        ],
                    ],
                    [
                        'heading' => 'The Hidden Enemy: Investment Fees & Taxes Compound Too',
                        'paragraphs' => [
                            'Most savers pay close attention to expected returns but ignore annual fund fees and account charges. Just as positive returns compound in your favor, ongoing fees quietly compound against you year after year because you lose not only the fee itself, but all future growth that fee would have generated over the next two or three decades.',
                            'Consider investing $500 per month for 30 years earning 8% gross before fees. With a low-cost index fund charging 0.05% per year, your balance grows to roughly $738,000. With an actively managed fund charging 1.00% per year (dropping net return to 7.0%), your balance finishes near $610,000 — meaning a seemingly tiny 0.95% fee difference quietly consumes roughly $128,000 of your future retirement wealth.',
                        ],
                        'table' => [
                            'headers' => ['Annual Fee ($500/mo, 8% Gross, 30 Yrs)', 'Net Return', 'Ending Balance', 'Wealth Lost to Fees'],
                            'rows' => [
                                ['0.05% Low-Cost Index ETF', '7.95%', '~$738,000', '~$8,000'],
                                ['0.50% Mid-Tier Fund', '7.50%', '~$675,000', '~$71,000'],
                                ['1.00% Active Fund', '7.00%', '~$610,000', '~$136,000'],
                                ['1.50% High-Fee Advisor + Fund', '6.50%', '~$553,000', '~$193,000'],
                            ],
                        ],
                    ],
                    [
                        'heading' => 'Practical Habits to Put Compounding on Autopilot',
                        'paragraphs' => [
                            'Compounding rewards consistency far more than clever market timing. Setting up an automated monthly transfer the day after payday removes willpower from the equation and ensures you keep buying through both market highs and market dips (often called dollar-cost averaging in the US or pound-cost averaging in the UK).',
                            'When you receive bonuses, tax refunds, or freelance windfalls, investing even half of each lump sum permanently accelerates your timeline because those extra dollars get maximum years to compound. Track your progress annually rather than checking daily balances — watching long-term curves bend upward over 5, 10, and 20 years keeps you anchored to the plan.',
                        ],
                        'bullets' => [
                            'Start as soon as possible, even if your first monthly contribution feels small ($50 or £50 beats waiting two years to start with $300).',
                            'Use tax-advantaged accounts first (401(k), Roth IRA, UK ISA, or workplace pension) to prevent annual tax drag.',
                            'Favor low-cost, broadly diversified index funds to keep compounding working for you rather than fund managers.',
                            'Increase your monthly contribution automatically every time you get a pay raise — even a 5% annual step-up transforms decade-long outcomes.',
                        ],
                    ],
                    [
                        'heading' => 'Three Common Compounding Mistakes to Avoid',
                        'paragraphs' => [
                            'The first mistake is interrupting compounding early by cashing out investments during temporary market pullbacks. Selling after a downturn locks in losses and removes your capital right before recoveries — which historically deliver some of the strongest compounding days in a decade.',
                            'The second mistake is confusing nominal returns with inflation-adjusted purchasing power. A 6% savings return during 3.5% inflation only grows real wealth by roughly 2.5% per year. Always run conservative, real-return projections alongside optimistic ones so your retirement target stays grounded.',
                            'The third mistake is chasing speculative, high-fee products in search of faster doubling times. Steady, low-cost, globally diversified contributions held across decades consistently outperform frantic trading for the overwhelming majority of individual savers and families.',
                        ],
                    ],
                    [
                        'heading' => 'The Rule of 72 & Step-Up Investing',
                        'paragraphs' => [
                            'To estimate quickly how long an investment takes to double, divide 72 by the expected annual return rate. At 6%, money doubles in roughly 12 years (72 ÷ 6). At 8%, it doubles in roughly 9 years. At 9%, it doubles in about 8 years.',
                            'A powerful way to accelerate compounding without feeling pinched is step-up investing: increasing your monthly contribution by 5%–10% every year whenever you receive a salary raise. Even modest annual step-ups dramatically lift your long-term outcome while preserving your day-to-day lifestyle.',
                        ],
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'Does daily compounding make a huge difference vs monthly compounding?',
                        'answer' => 'No. On $10,000 at 6% over 10 years, annual compounding gives $17,908, monthly gives $18,194, and daily gives $18,220. Rate, fees, and time horizon matter much more than compounding frequency.',
                    ],
                    [
                        'question' => 'How does inflation affect compound interest?',
                        'answer' => 'Inflation reduces purchasing power over time. To estimate "real" future wealth in today’s money, subtract expected inflation (e.g. 2.5%–3%) from your nominal return rate when running projections.',
                    ],
                    [
                        'question' => 'Can compound interest work against me?',
                        'answer' => 'Yes. Credit card debt and personal loans use the same compounding math against you. Paying off high-APR debt should always come before chasing modest investment returns.',
                    ],
                ],
            ],
            [
                'slug' => 'uk-stamp-duty-sdlt-explained',
                'title' => 'UK Stamp Duty (SDLT) Explained: Bands, First-Time Buyers & Surcharges',
                'meta_title' => 'UK Stamp Duty (SDLT) Guide: Bands & Calculation Examples | SmartCalcTech',
                'meta_description' => 'Learn how Stamp Duty Land Tax (SDLT) works in England and Northern Ireland using marginal slices, first-time buyer relief, and additional property surcharges.',
                'category' => 'finance',
                'category_label' => 'Mortgage & Finance',
                'read_time' => '5 min read',
                'updated_at' => 'December 2026',
                'author' => 'SmartCalcTech Editorial Team',
                'reviewer' => 'Reviewed for UK calculation rules',
                'excerpt' => 'How UK Stamp Duty bands actually work (you only pay the higher rate on the slice above each threshold), plus common mistakes buyers make.',
                'related_calculators' => ['stamp-duty-calculator', 'mortgage-calculator'],
                'key_takeaways' => [
                    'SDLT is charged on progressive "slices" — moving into a higher band does NOT increase the tax rate on your entire purchase price.',
                    'England & Northern Ireland use SDLT, Scotland uses LBTT, and Wales uses LTT — each has its own thresholds.',
                    'First-time buyers benefit from reduced rates up to qualifying price caps, while second-home and buy-to-let purchases carry an additional surcharge.',
                    'Stamp Duty must be paid shortly after completion (14 days in England/NI) and is usually funded from cash savings rather than your mortgage.',
                ],
                'sections' => [
                    [
                        'heading' => 'How Progressive SDLT Slices Work',
                        'paragraphs' => [
                            'The most common misconception among homebuyers is the "slab" myth — thinking that paying £1 over a threshold makes the whole property jump to a higher tax rate. Today, Stamp Duty Land Tax works like income tax: you pay each percentage only on the portion of the property price that falls inside that specific band.',
                            'For example, if you buy a home just above a zero-rate threshold, you pay 0% on the portion below the threshold and only the next percentage rate on the extra pounds above it. That means there is no sudden cliff edge at band boundaries for standard home movers.',
                        ],
                    ],
                    [
                        'heading' => 'Special Cases: First-Time Buyers, Second Homes & Non-Residents',
                        'paragraphs' => [
                            'First-time buyers receive relief when purchasing their first main residence below the eligible property price cap — provided every buyer on the deed has never owned residential property anywhere in the world before.',
                            'Conversely, if you already own a residential property and are buying an additional home or buy-to-let investment, an additional-property surcharge applies on top of standard rates across every slice. Non-UK residents purchasing residential property in England or Northern Ireland may also face an additional 2% non-resident surcharge.',
                        ],
                    ],
                    [
                        'heading' => 'Budgeting Tips Before Making an Offer',
                        'paragraphs' => [
                            'Always calculate Stamp Duty alongside solicitor fees, searches, mortgage arrangement fees, and moving costs before deciding your maximum offer price. Keeping these upfront transaction costs clearly separated from your mortgage deposit prevents cash shortfalls right before exchange and completion.',
                        ],
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'When is Stamp Duty paid in the UK?',
                        'answer' => 'In England and Northern Ireland, your solicitor normally files the SDLT return and pays HMRC within 14 days of completion. Most solicitors collect the funds from you just before completion day.',
                    ],
                    [
                        'question' => 'Do Scotland and Wales charge the same Stamp Duty?',
                        'answer' => 'No. Scotland charges Land and Buildings Transaction Tax (LBTT) and Wales charges Land Transaction Tax (LTT). Always check the devolved tax authority if buying outside England or Northern Ireland.',
                    ],
                    [
                        'question' => 'Can I add Stamp Duty to my mortgage?',
                        'answer' => 'Usually not directly, though some buyers reduce their deposit slightly to keep cash for SDLT — which raises LTV and may lead to a higher interest rate.',
                    ],
                ],
            ],
            [
                'slug' => 'auto-loan-total-cost-guide',
                'title' => 'Auto Loan Guide: Why Monthly Payments Hide the Real Cost of a Car',
                'meta_title' => 'Auto Loan Cost Guide: APR, Loan Term & Depreciation | SmartCalcTech',
                'meta_description' => 'Learn how dealers use 72- and 84-month loans to lower monthly payments while raising total interest, and how to compare car financing offers accurately.',
                'category' => 'finance',
                'category_label' => 'Mortgage & Finance',
                'read_time' => '5 min read',
                'updated_at' => 'December 2026',
                'author' => 'SmartCalcTech Editorial Team',
                'reviewer' => 'Reviewed for formula accuracy',
                'excerpt' => 'How to compare total out-the-door price, APR, loan term, and trade-in equity before signing any dealership finance contract.',
                'related_calculators' => ['auto-loan-calculator', 'loan-payment-calculator', 'percentage-calculator'],
                'key_takeaways' => [
                    'Always negotiate the total out-the-door price first, never the monthly payment.',
                    'Stretching an auto loan from 48 to 84 months drops the monthly bill, but can double total interest and create negative equity.',
                    'Check the 20/4/10 guideline: 20% down, no longer than a 4-year term, and total car costs under 10% of gross income.',
                ],
                'sections' => [
                    [
                        'heading' => 'The 84-Month Loan Trap',
                        'paragraphs' => [
                            'When financing a $30,000 car (after down payment and tax) at 7.0% APR, the difference between a 48-month loan and an 84-month loan is dramatic. At 48 months, you pay roughly $718 per month and $4,480 in total interest. At 84 months, the payment drops to about $453 per month — making the car feel far cheaper — yet total interest balloons to over $8,040.',
                            'Worse still, cars depreciate rapidly during the first 3–4 years. With a long loan and small down payment, you often owe more than the car is worth (negative equity) if it is totaled or if you need to sell early.',
                        ],
                        'table' => [
                            'headers' => ['Loan Term ($30k at 7% APR)', 'Monthly Payment', 'Total Interest Paid'],
                            'rows' => [
                                ['36 months', '$926', '$3,347'],
                                ['48 months', '$718', '$4,483'],
                                ['60 months', '$594', '$5,642'],
                                ['72 months', '$511', '$6,825'],
                                ['84 months', '$453', '$8,037'],
                            ],
                        ],
                    ],
                    [
                        'heading' => 'How to Save Before Visiting the Dealership',
                        'paragraphs' => [
                            'Get pre-approved with a bank or credit union before stepping onto a lot. Pre-approval gives you a firm interest-rate benchmark so you know immediately whether the dealer’s finance offer is competitive or marked up. Also remember to factor in sales tax, registration, gap insurance, and ongoing insurance quotes.',
                        ],
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'Does a bigger down payment reduce my interest rate?',
                        'answer' => 'It often can, and it always reduces the amount you borrow — saving interest every single month and protecting you from negative equity.',
                    ],
                    [
                        'question' => 'Is 0% dealer financing always the best deal?',
                        'answer' => 'Not always. Sometimes manufacturers offer a choice between 0% APR or a large cash rebate. Run both scenarios in our loan calculator to see which leaves you paying less overall.',
                    ],
                ],
            ],
            [
                'slug' => 'freelance-pricing-stripe-razorpay-fees',
                'title' => 'Freelance Pricing Guide: Accounting for Stripe, Razorpay & Payment Fees',
                'meta_title' => 'Freelance Invoice Pricing: Stripe & Razorpay Fee Guide | SmartCalcTech',
                'meta_description' => 'Learn how to calculate reverse payment gateway fees so you always receive your exact target net amount on Stripe, Razorpay, and international client invoices.',
                'category' => 'freelance',
                'category_label' => 'Freelance & Tax',
                'read_time' => '5 min read',
                'updated_at' => 'December 2026',
                'author' => 'SmartCalcTech Editorial Team',
                'reviewer' => 'Reviewed for formula accuracy',
                'excerpt' => 'Stop under-charging by 3%–5% on every invoice. Learn the exact reverse-fee formula for passing Stripe and Razorpay processing costs cleanly.',
                'related_calculators' => ['stripe-fee-calculator', 'razorpay-fee-calculator', 'freelance-tax-estimator'],
                'key_takeaways' => [
                    'Adding 2.9% directly to a $1,000 invoice does NOT cover a 2.9% fee — because the processor takes 2.9% of the new larger total.',
                    'Use the reverse-fee formula: Charge = (Target + Fixed Fee) ÷ (1 − Percentage Rate).',
                    'Cross-border card fees and currency conversion add 1%–3.5% extra on top of domestic rates.',
                ],
                'sections' => [
                    [
                        'heading' => 'Why Most Freelancers Miscalculate Gross-Up Fees',
                        'paragraphs' => [
                            'Suppose you want to receive exactly $1,000 net after Stripe US domestic card fees (2.9% + $0.30). Many freelancers simply multiply $1,000 × 1.029 and send an invoice for $1,029.30. However, Stripe charges 2.9% on $1,029.30 ($29.85) plus $0.30 — totaling $30.15 — so you only receive $999.15.',
                            'The exact reverse formula solves this instantly: Invoice Total = (Desired Net + Fixed Fee) ÷ (1 − Fee Rate). For $1,000 net: ($1,000 + $0.30) ÷ (1 − 0.029) = $1,030.18. After the fee is deducted, you keep exactly $1,000.00.',
                        ],
                    ],
                    [
                        'heading' => 'International Payments & Currency Conversion',
                        'paragraphs' => [
                            'When billing US, UK, or EU clients across borders, domestic fee rates rarely apply. Processors commonly stack an international card fee (around +1.5% on Stripe) and a currency conversion fee (often 1%–2% if settling in a different currency). On Indian domestic transactions via Razorpay, remember to account for 18% GST charged on the platform fee itself — not just the base 2% rate.',
                            'Rather than listing a surprise fee line item on invoices, many experienced consultants bake average processing costs directly into their project quote or hourly rate so clients see a single clean, predictable price.',
                        ],
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'Are payment gateway fees tax-deductible for freelancers?',
                        'answer' => 'In most jurisdictions (including the US IRS Schedule C, UK HMRC Self Assessment, and Indian business tax filings), legitimate payment processing fees are deductible business expenses.',
                    ],
                    [
                        'question' => 'Should I switch large invoices to ACH or bank transfer?',
                        'answer' => 'Yes. For invoices above $1,000–$2,000, ACH bank transfers, SEPA, or Wise/SWIFT local accounts usually cost a fraction of card processing fees.',
                    ],
                ],
            ],
            [
                'slug' => 'vat-gst-sales-tax-guide-freelancers',
                'title' => 'VAT, GST & Sales Tax Guide: Adding vs Extracting Tax on Invoices',
                'meta_title' => 'VAT & GST Calculation Guide: Add vs Remove Tax Correctly | SmartCalcTech',
                'meta_description' => 'Stop making the classic 20% VAT removal mistake. Learn exact formulas to add or extract UK VAT (20%), GST (18%/10%/5%), and US sales tax.',
                'category' => 'freelance',
                'category_label' => 'Freelance & Tax',
                'read_time' => '5 min read',
                'updated_at' => 'December 2026',
                'author' => 'SmartCalcTech Editorial Team',
                'reviewer' => 'Reviewed for formula accuracy',
                'excerpt' => 'The exact math behind tax-exclusive and tax-inclusive pricing — and why subtracting 20% from a VAT-inclusive price always gives the wrong answer.',
                'related_calculators' => ['vat-gst-calculator', 'discount-sales-tax-calculator', 'freelance-tax-estimator'],
                'key_takeaways' => [
                    'To add 20% VAT, multiply the net amount by 1.20.',
                    'To remove 20% VAT from a gross total, DIVIDE by 1.20 — never subtract 20%.',
                    'For an 18% GST total, divide by 1.18 to find the original pre-tax value.',
                ],
                'sections' => [
                    [
                        'heading' => 'The Classic VAT Extraction Mistake',
                        'paragraphs' => [
                            'Imagine a client pays you £120 inclusive of 20% UK VAT. If you subtract 20% from £120, you get £96 — which is wrong! Why? Because 20% of £96 is £19.20, not £24.00. The correct net price is £120 ÷ 1.20 = £100.00, with exactly £20.00 of VAT.',
                            'This same rule applies to every percentage-based consumption tax worldwide: divide the tax-inclusive total by (1 + tax rate as a decimal).',
                        ],
                        'table' => [
                            'headers' => ['Tax Regime', 'Common Rate', 'Add Tax Multiplier', 'Remove Tax Divisor'],
                            'rows' => [
                                ['UK Standard VAT', '20%', '× 1.20', '÷ 1.20'],
                                ['UK Reduced VAT', '5%', '× 1.05', '÷ 1.05'],
                                ['India Standard GST', '18%', '× 1.18', '÷ 1.18'],
                                ['Canada GST', '5%', '× 1.05', '÷ 1.05'],
                                ['Australia GST', '10%', '× 1.10', '÷ 1.10'],
                            ],
                        ],
                    ],
                    [
                        'heading' => 'Practical Invoice Hygiene',
                        'paragraphs' => [
                            'Keep your tax-collected balance strictly separate from operating cash in a dedicated business savings account. Because VAT, GST, and sales tax belong to the government — not your revenue — treating them as spendable profit is one of the fastest ways new freelancers run into cash-flow trouble at filing time.',
                        ],
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'Why do US receipts add tax at checkout while UK prices include VAT?',
                        'answer' => 'US sales tax varies widely by state, county, and city, so retailers advertise pre-tax prices. UK law generally requires consumer-facing prices to already include VAT.',
                    ],
                    [
                        'question' => 'Does a discount apply before or after sales tax?',
                        'answer' => 'In most cases, percentage discounts reduce the taxable selling price first, and sales tax or VAT is then calculated on the discounted net amount.',
                    ],
                ],
            ],
            [
                'slug' => 'hourly-rate-to-annual-salary-guide',
                'title' => 'Hourly Rate vs Annual Salary: How to Convert & Compare Job Offers',
                'meta_title' => 'Hourly to Salary Guide: Full-Time Hours, PTO & Contractor Math | SmartCalcTech',
                'meta_description' => 'Learn how to accurately convert hourly wages into annual salaries, factor in unpaid vacation and benefits, and price freelance hourly rates against W-2/PAYE offers.',
                'category' => 'salary',
                'category_label' => 'Salary & Work',
                'read_time' => '5 min read',
                'updated_at' => 'December 2026',
                'author' => 'SmartCalcTech Editorial Team',
                'reviewer' => 'Reviewed for formula accuracy',
                'excerpt' => 'A simple mental formula for quick comparisons — plus why a $50/hour freelance contract does NOT equal a $104,000 full-time salary.',
                'related_calculators' => ['hourly-to-salary-calculator', 'percentage-calculator', 'freelance-tax-estimator'],
                'key_takeaways' => [
                    'Quick US rule of thumb: multiply an hourly wage by 2,080 (40 hours × 52 weeks) to estimate gross annual full-time pay.',
                    'Quick shortcut: double the hourly rate and add three zeros ($40/hr ≈ $80,000/yr).',
                    'Contractors must price in self-employment tax, unpaid PTO, health insurance, and non-billable admin hours.',
                ],
                'sections' => [
                    [
                        'heading' => 'The 2,080-Hour Formula & Unpaid Time Off',
                        'paragraphs' => [
                            'A standard 40-hour full-time workweek across 52 weeks equals 2,080 paid hours per year. Multiply $35/hour by 2,080 and you get $72,800 per year before taxes. In the UK, full-time contracts are often 37.5 hours per week (1,950 hours per year), so £25/hour equals £48,750 annually.',
                            'However, if you are paid strictly for hours worked with NO paid vacation or holidays, subtract those weeks from 52 first. Taking 3 weeks unpaid leaves 49 working weeks — dropping $35/hour × 40 × 49 from $72,800 down to $68,600.',
                        ],
                    ],
                    [
                        'heading' => 'Comparing Salaried Benefits to Contractor Day/Hourly Rates',
                        'paragraphs' => [
                            'When moving from a salaried job to freelancing or contracting, you take on expenses your employer used to cover: the employer portion of payroll taxes (7.65% in the US), health insurance, retirement matching, paid leave, equipment, and unbillable hours spent on proposals and accounting. As a practical baseline, independent contractors typically add 25%–40% on top of the simple salary-to-hourly equivalent just to break even.',
                        ],
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'How much is $50 an hour annually?',
                        'answer' => 'At 40 hours per week for 52 weeks, $50/hour equals $104,000 per year gross (about $8,667 per month).',
                    ],
                    [
                        'question' => 'How many hours are in a standard UK work year?',
                        'answer' => 'Many UK full-time roles specify 37.5 hours per week (1,950 hours/year) rather than 40 hours (2,080 hours/year).',
                    ],
                ],
            ],
            [
                'slug' => 'no-tax-on-tips-and-overtime-explained',
                'title' => 'No Tax on Tips & Overtime: What Workers Need to Know Before Estimating Savings',
                'meta_title' => 'No Tax on Tips & Overtime Explained (Federal vs Payroll Taxes) | SmartCalcTech',
                'meta_description' => 'Understand the difference between federal income tax deductions, FICA payroll taxes, and state taxes when estimating take-home pay from tips and overtime.',
                'category' => 'freelance',
                'category_label' => 'Freelance & Tax',
                'read_time' => '5 min read',
                'updated_at' => 'December 2026',
                'author' => 'SmartCalcTech Editorial Team',
                'reviewer' => 'Reviewed for educational accuracy',
                'excerpt' => 'How federal tax deductions on tip and overtime income differ from zero tax altogether — and why Social Security, Medicare, and state rules still matter.',
                'related_calculators' => ['no-tax-on-tips-calculator', 'no-tax-on-overtime-calculator', 'hourly-to-salary-calculator'],
                'key_takeaways' => [
                    'A federal income tax deduction lowers your taxable income — your savings equal your marginal federal tax bracket multiplied by the eligible amount.',
                    'Social Security and Medicare (FICA) payroll taxes and state income taxes often follow separate rules.',
                    'Keep accurate pay-stub records separating base wages, qualified overtime premiums, and reported tips.',
                ],
                'sections' => [
                    [
                        'heading' => 'Marginal Bracket Math: Why Tax Savings Depend on Income',
                        'paragraphs' => [
                            'When a headline says "no tax on tips" or "no tax on overtime," many workers assume they receive 100% of every tip or overtime dollar completely tax-free. In reality, when implemented as a federal income tax deduction, your real savings depend on your marginal tax bracket.',
                            'For example, if you earn $10,000 in qualifying tip income and fall into the 12% federal marginal bracket, the federal income tax savings are roughly $1,200 — not $10,000. Workers in the 22% bracket would save roughly $2,200 on that same $10,000 deduction, subject to any annual caps or phase-outs.',
                        ],
                    ],
                    [
                        'heading' => 'Record-Keeping Tips for Service & Hourly Workers',
                        'paragraphs' => [
                            'Always keep copies of year-end W-2 statements and final pay stubs that break down regular hours, overtime hours (and the premium portion), cash tips reported, and credit-card tips. If you are planning a major budget or tax return, verify eligibility rules with IRS guidance or a qualified tax preparer.',
                        ],
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'Does a tip or overtime deduction eliminate FICA payroll tax?',
                        'answer' => 'No. Federal income tax rules and FICA (Social Security and Medicare) payroll taxes are separate, so workers should not assume payroll withholdings disappear automatically.',
                    ],
                    [
                        'question' => 'How do I estimate my exact tax savings quickly?',
                        'answer' => 'Enter your base salary, filing status, and annual tips or overtime hours into our dedicated No Tax on Tips or No Tax on Overtime calculators for an instant bracket-based estimate.',
                    ],
                ],
            ],
            [
                'slug' => 'bmi-tdee-calorie-deficit-guide',
                'title' => 'BMI vs TDEE Explained: How to Set a Realistic Daily Calorie Target',
                'meta_title' => 'BMI vs TDEE Guide: Maintenance Calories & Safe Deficit | SmartCalcTech',
                'meta_description' => 'Learn the difference between BMI, BMR, and TDEE (using the Mifflin-St Jeor equation) and how to plan a sustainable calorie deficit without extreme dieting.',
                'category' => 'everyday',
                'category_label' => 'Health & Everyday',
                'read_time' => '5 min read',
                'updated_at' => 'December 2026',
                'author' => 'SmartCalcTech Editorial Team',
                'reviewer' => 'Educational guide — not medical advice',
                'excerpt' => 'Why BMI is only a rough screening tool, how TDEE estimates real daily calorie burn, and what a sustainable pace of weight change looks like.',
                'related_calculators' => ['bmi-calorie-calculator', 'age-calculator', 'percentage-calculator'],
                'key_takeaways' => [
                    'BMI measures weight relative to height only — it cannot distinguish muscle mass from body fat.',
                    'BMR is what your body burns at complete rest; TDEE multiplies BMR by your daily activity level to estimate maintenance calories.',
                    'A moderate deficit of 300–500 kcal/day below TDEE is far more sustainable than aggressive crash dieting.',
                ],
                'sections' => [
                    [
                        'heading' => 'Understanding BMR, TDEE, and the Mifflin-St Jeor Formula',
                        'paragraphs' => [
                            'Your Basal Metabolic Rate (BMR) is the minimum energy your body needs just to breathe, circulate blood, and regulate temperature while resting. Most modern nutrition calculators estimate BMR using the Mifflin-St Jeor equation, which incorporates weight, height, age, and biological sex.',
                            'To find your Total Daily Energy Expenditure (TDEE) — the estimated number of calories you burn in a typical day — BMR is multiplied by an activity factor ranging from 1.2 (sedentary desk job) to 1.725+ (daily intense training or physical labor).',
                        ],
                        'table' => [
                            'headers' => ['Activity Level', 'Multiplier', 'Typical Weekly Routine'],
                            'rows' => [
                                ['Sedentary', '1.2', 'Desk job, little or no formal exercise'],
                                ['Lightly Active', '1.375', 'Light exercise 1–3 days/week'],
                                ['Moderately Active', '1.55', 'Moderate exercise 3–5 days/week'],
                                ['Very Active', '1.725', 'Hard training 6–7 days/week'],
                            ],
                        ],
                    ],
                    [
                        'heading' => 'Why BMI Should Be Used Carefully',
                        'paragraphs' => [
                            'Body Mass Index (BMI = weight in kg ÷ height in m²) is useful for broad population screening because it is quick and non-invasive. However, athletes with high muscle mass often score in the "overweight" range despite low body fat, while older adults with low muscle mass can appear "normal." Pairing TDEE tracking with waist circumference and energy levels gives a much clearer picture than BMI alone.',
                        ],
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'Is a 500-calorie daily deficit really equal to 1 lb per week?',
                        'answer' => 'Roughly, yes as a starting estimate (3,500 kcal ≈ 1 lb of body fat). Real weight loss fluctuates due to water retention, sleep, sodium, and gradual metabolic adaptation.',
                    ],
                    [
                        'question' => 'Should I pick "lightly active" or "sedentary" if I walk daily?',
                        'answer' => 'If you work a desk job and walk 20–30 minutes a day, starting between Sedentary and Lightly Active is realistic. Adjust after 2–3 weeks based on actual weight trends.',
                    ],
                ],
            ],
        ];
    }
}
