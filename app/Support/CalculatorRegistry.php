<?php

namespace App\Support;

class CalculatorRegistry
{
    public static function categories(): array
    {
        return [
            [
                'id' => 'finance',
                'name' => 'Finance & Mortgage',
                'short_name' => 'Finance',
                'description' => 'Plan home purchases, long-term investments, compound growth, and loan repayments for US and UK markets.',
                'icon' => 'landmark',
            ],
            [
                'id' => 'freelance',
                'name' => 'Freelance & Tax',
                'short_name' => 'Freelance & Tax',
                'description' => 'Estimate Stripe & Razorpay processing fees, reverse-calculate invoice totals, add or remove VAT/GST, and estimate self-employment taxes.',
                'icon' => 'receipt',
            ],
            [
                'id' => 'salary',
                'name' => 'Salary & Work',
                'short_name' => 'Salary & Work',
                'description' => 'Convert hourly wages to annual gross salary across USD & GBP and solve everyday percentage problems.',
                'icon' => 'briefcase',
            ],
            [
                'id' => 'everyday',
                'name' => 'Everyday & Sports',
                'short_name' => 'Everyday',
                'description' => 'Calculate BMI & daily calories, tips and bill splits, retail discounts with sales tax, exact age, cricket Net Run Rate, and AI token costs.',
                'icon' => 'compass',
            ],
        ];
    }

    public static function summaryList(): array
    {
        return array_map(fn ($c) => [
            'slug' => $c['slug'],
            'name' => $c['name'],
            'h1' => $c['h1'],
            'uk_h1' => $c['uk_h1'] ?? $c['h1'],
            'short_description' => $c['short_description'],
            'uk_short_description' => $c['uk_short_description'] ?? $c['short_description'],
            'category' => $c['category'],
            'category_label' => $c['category_label'],
            'badge' => $c['badge'] ?? null,
            'icon' => $c['icon'],
            'keywords' => $c['keywords'] ?? [],
        ], self::all());
    }

    public static function find(string $slug): ?array
    {
        foreach (self::all() as $calc) {
            if ($calc['slug'] === $slug) {
                return $calc;
            }
        }

        return null;
    }

    public static function related(string $slug, int $limit = 4): array
    {
        $current = self::find($slug);
        if (! $current) {
            return [];
        }

        $slugs = $current['related'] ?? [];
        $allBySlug = [];
        foreach (self::summaryList() as $item) {
            $allBySlug[$item['slug']] = $item;
        }

        $results = [];
        foreach ($slugs as $relSlug) {
            if (isset($allBySlug[$relSlug]) && $relSlug !== $slug) {
                $results[] = $allBySlug[$relSlug];
            }
        }

        return array_slice($results, 0, $limit);
    }

    public static function all(): array
    {
        return [
            // 1. Mortgage Calculator
            [
                'slug' => 'mortgage-calculator',
                'component' => 'MortgageCalculator',
                'name' => 'Mortgage Calculator',
                'h1' => 'Mortgage Calculator (US & UK)',
                'uk_h1' => 'UK Mortgage Repayment Calculator',
                'meta_title' => 'Mortgage Calculator (US & UK) — Monthly Payment & Amortization | SmartCalcTech',
                'uk_meta_title' => 'UK Mortgage Calculator — Monthly Repayments & Interest Breakdown | SmartCalcTech',
                'meta_description' => 'Free US & UK mortgage calculator. Estimate monthly principal, interest, property tax, home insurance, total cost, and full year-by-year amortization schedule.',
                'uk_meta_description' => 'Free UK mortgage repayment calculator in GBP (£). Calculate monthly payments based on property price, deposit %, interest rate, and term with full amortization.',
                'short_description' => 'Estimate monthly mortgage payments including deposit, interest, property taxes, and amortization.',
                'uk_short_description' => 'Estimate monthly UK mortgage repayments including deposit %, interest rate, and total cost in GBP.',
                'category' => 'finance',
                'category_label' => 'Finance & Mortgage',
                'badge' => 'Popular',
                'icon' => 'home',
                'keywords' => ['mortgage', 'home loan', 'repayment', 'amortization', 'down payment', 'deposit', 'property tax', 'PITI', 'UK', 'US'],
                'related' => ['loan-payment-calculator', 'compound-interest-calculator', 'hourly-to-salary-calculator', 'percentage-calculator', 'mortgage-overpayment-calculator'],
                'content' => [
                    'intro' => 'Buying a home is the biggest financial decision most of us will ever make. Whether you\'re looking at a $350,000 starter home in Ohio or a £400,000 flat in Manchester, the monthly payment is only part of the story. This calculator breaks down exactly what you\'ll pay each month—principal, interest, property taxes, and insurance—so you can see the true cost before you talk to a lender. No sign-ups, no data leaves your browser, and it works for both US and UK mortgage structures.',
                    'how_to_use' => [
                        'Pick your market (US or UK) using the toggle at the top—the labels and currency switch automatically.',
                        'Enter the purchase price of the property.',
                        'Set your down payment (US) or deposit (UK) as either a dollar/pound amount or a percentage.',
                        'Choose your loan term: 15 or 30 years are standard in the US; 25 or 30 years in the UK.',
                        'Enter the annual interest rate your lender quoted.',
                        'Optionally add annual property tax and homeowners insurance to see your full monthly housing cost (PITI in the US).',
                        'The amortization chart below shows how much of each payment goes to principal vs. interest over time.',
                    ],
                    'formula_title' => 'Standard Fixed-Rate Mortgage Formula',
                    'formula' => 'M = P × [ r(1 + r)^n ] / [ (1 + r)^n − 1 ]',
                    'formula_notes' => 'M = monthly principal & interest payment. P = loan amount (price minus down payment). r = monthly interest rate (annual APR ÷ 12 ÷ 100). n = total number of monthly payments (years × 12). Property tax and insurance are added as 1/12th of their annual amounts.',
                    'example_title' => 'Worked Example: $350,000 US Home with 20% Down',
                    'example' => 'You\'re buying a $350,000 house with $70,000 down (20%), so the loan is $280,000. At 6.5% APR over 30 years, your monthly principal and interest comes to $1,769.79. Add $3,500/year property tax ($291.67/month) and $1,200/year insurance ($100/month), and your total monthly outlay is $2,161.46. Over 30 years you\'ll pay about $357,124 in interest alone. For a UK buyer putting £25,000 down on a £250,000 property (10% deposit) at 4.75% over 25 years, the monthly repayment is roughly £1,283 before insurance or council tax.',
                    'tips' => [
                        'Putting down 20% in the US avoids PMI (private mortgage insurance), which can add $100–$300/month.',
                        'In the UK, a 15%+ deposit usually unlocks noticeably better rates than 5–10%.',
                        'Property tax rates vary wildly by US county—check your local assessor\'s website for the real number.',
                        'If you plan to overpay, check whether your UK fixed-rate deal allows 10%/year without early repayment charges.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'How much deposit or down payment do I really need?',
                            'answer' => 'US conventional loans can go as low as 3–5%, but under 20% means paying PMI. FHA loans allow 3.5% with mortgage insurance. In the UK, 5% is the absolute minimum for most lenders, but 10–15% gets you better rates, and 25%+ unlocks the best deals.',
                        ],
                        [
                            'question' => 'Why does so much of my early payments go to interest?',
                            'answer' => 'Interest is calculated on the remaining balance. At the start, the balance is highest, so the interest portion is largest. As you pay down principal, more of each payment chips away at the debt instead of covering interest.',
                        ],
                        [
                            'question' => 'Does this include closing costs or stamp duty?',
                            'answer' => 'No. This covers ongoing monthly costs only. Budget separately for US closing costs (2–5% of loan amount) or UK Stamp Duty Land Tax (use our SDLT calculator for that).',
                        ],
                        [
                            'question' => '15-year vs 30-year mortgage—what\'s the trade-off?',
                            'answer' => 'A 15-year term has higher monthly payments but a lower rate and dramatically less total interest. A 30-year keeps cash flow flexible. Many people take the 30-year and overpay when they can.',
                        ],
                        [
                            'question' => 'What\'s PITI and why does it matter?',
                            'answer' => 'PITI stands for Principal, Interest, Taxes, and Insurance. Lenders use your total PITI to calculate your debt-to-income ratio. If you only look at principal + interest, you\'ll underestimate what the bank thinks you owe each month.',
                        ],
                    ],
                ],
            ],

            // 2. Compound Interest Calculator
            [
                'slug' => 'compound-interest-calculator',
                'component' => 'CompoundInterestCalculator',
                'name' => 'Compound Interest Calculator',
                'h1' => 'Compound Interest Calculator',
                'uk_h1' => 'Compound Interest Calculator (ISA & Savings)',
                'meta_title' => 'Compound Interest Calculator — Growth & Contributions Table | SmartCalcTech',
                'uk_meta_title' => 'UK Compound Interest Calculator — Savings & ISA Growth (£) | SmartCalcTech',
                'meta_description' => 'Calculate how your investments grow with compound interest. Supports initial principal, monthly or annual contributions, compounding frequency, USD/GBP toggle, and year-by-year table.',
                'uk_meta_description' => 'Free UK compound interest calculator for Stocks & Shares ISAs, pensions, and savings accounts. Model growth in GBP (£) with regular monthly contributions.',
                'short_description' => 'Visualize long-term wealth growth with recurring contributions and compounding frequencies.',
                'uk_short_description' => 'Project Stocks & Shares ISA and savings growth with monthly contributions and compound returns.',
                'category' => 'finance',
                'category_label' => 'Finance & Mortgage',
                'badge' => 'High Impact',
                'icon' => 'trending-up',
                'keywords' => ['compound interest', 'investment', '401k', 'ISA', 'savings', 'APY', 'compounding', 'growth'],
                'related' => ['sip-step-up-calculator', 'mortgage-calculator', 'loan-payment-calculator', 'percentage-calculator'],
                'content' => [
                    'intro' => 'Compound interest is how regular people build serious wealth over time. The idea is simple: you earn returns not just on your original money, but on the returns you\'ve already earned. Whether you\'re funding a 401(k) in the US, a Stocks & Shares ISA in the UK, or just a high-yield savings account, this calculator shows you exactly how your money grows year by year—with no jargon, no sign-up, and no data sent anywhere.',
                    'how_to_use' => [
                        'Enter your starting balance (what you have invested today).',
                        'Add your recurring contribution—monthly or annually—and how much.',
                        'Set your expected annual return (7% is a common long-term stock market average; 4–5% for conservative bond mixes).',
                        'Pick compounding frequency (monthly is standard for most accounts).',
                        'Slide the time horizon to see how 10, 20, or 30 years changes the outcome.',
                        'Switch between USD, GBP, EUR, AUD, or INR at the top without losing your inputs.',
                    ],
                    'formula_title' => 'Compound Interest with Regular Contributions',
                    'formula' => 'A = P(1 + r/n)^(nt) + PMT × [ ((1 + r/n)^(nt) − 1) / (r/n) ]',
                    'formula_notes' => 'A = future value. P = starting principal. r = annual rate (decimal). n = compounding periods per year. t = years. PMT = periodic contribution. The first part grows your initial lump sum; the second adds up each contribution with its own compounding time.',
                    'example_title' => 'Worked Example: $500/Month into a 401(k) for 20 Years',
                    'example' => 'You start with $10,000 and add $500 every month for 20 years at 7% annual return, compounded monthly. You\'ll personally contribute $130,000 ($10k initial + $120k monthly). Thanks to compounding, your ending balance reaches about $300,851—meaning $170,851 is pure growth. A UK investor putting £400/month into a Stocks & Shares ISA at 6% for 15 years would contribute £72,000 and finish around £115,000.',
                    'tips' => [
                        'Time matters more than rate. Starting 5 years earlier often beats a 1% higher return.',
                        'Fees compound too. A 1% annual fund fee can eat 20%+ of your gains over 30 years.',
                        'Inflation isn\'t shown here. Subtract 2.5–3% from your return to see real purchasing power.',
                        'Tax-advantaged accounts (401k, IRA, ISA, SIPP) let compounding work without annual tax drag.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'What\'s the difference between simple and compound interest?',
                            'answer' => 'Simple interest pays only on your original principal. Compound interest pays on your principal plus all previously earned interest, creating exponential growth over time.',
                        ],
                        [
                            'question' => 'Does compounding frequency (daily vs monthly) make a big difference?',
                            'answer' => 'Not really. At typical savings rates, the difference between daily and monthly compounding is a few basis points. Your contribution amount and time in the market matter far more.',
                        ],
                        [
                            'question' => 'Does this account for taxes or inflation?',
                            'answer' => 'No—it shows nominal growth before tax and inflation. For real returns, subtract your expected inflation rate (2.5–3%) from the annual return. For taxable accounts, factor in your marginal tax rate on dividends and capital gains.',
                        ],
                        [
                            'question' => 'What\'s a realistic return assumption for stocks vs savings?',
                            'answer' => 'High-yield savings: 3–5%. Broad stock market index funds: 6–8% nominal long-term average. Bonds: 3–5%. A 60/40 portfolio often lands around 5–6%. Markets fluctuate yearly—these are averages over decades.',
                        ],
                        [
                            'question' => 'What if I stop contributing halfway through?',
                            'answer' => 'The calculator assumes consistent contributions. If you stop, the existing balance keeps compounding. You can model this by setting the contribution to $0 after a certain year and letting the principal grow on its own.',
                        ],
                    ],
                ],
            ],

            // 3. Loan Payment Calculator
            [
                'slug' => 'loan-payment-calculator',
                'component' => 'LoanPaymentCalculator',
                'name' => 'Loan Payment Calculator',
                'h1' => 'Personal, Auto & Home Loan Calculator',
                'uk_h1' => 'Loan Repayment Calculator (Personal & Car Finance)',
                'meta_title' => 'Loan Payment Calculator — Auto, Personal & Home Loan APR | SmartCalcTech',
                'uk_meta_title' => 'UK Loan Repayment Calculator — APR & Monthly Cost (£) | SmartCalcTech',
                'meta_description' => 'Calculate monthly loan payments, total interest payable, and total repayment cost for personal loans, car/auto finance, or fixed-rate home loans.',
                'uk_meta_description' => 'Estimate monthly repayments for UK personal loans and car finance in GBP (£). Compare APRs, loan terms in months or years, and total interest payable.',
                'short_description' => 'Calculate monthly payments and total interest for personal, auto, or fixed-rate loans.',
                'uk_short_description' => 'Estimate monthly repayments and total APR interest for personal or car finance loans.',
                'category' => 'finance',
                'category_label' => 'Finance & Mortgage',
                'badge' => null,
                'icon' => 'credit-card',
                'keywords' => ['loan', 'auto loan', 'car finance', 'personal loan', 'APR', 'EMI', 'monthly payment'],
                'related' => ['mortgage-calculator', 'compound-interest-calculator', 'percentage-calculator', 'hourly-to-salary-calculator'],
                'content' => [
                    'intro' => 'Before you sign for a car loan, personal loan, or any fixed-rate borrowing, you need to know the real monthly cost and how much interest you\'ll pay over the life of the loan. Lenders quote APRs, but the monthly payment and total interest tell the full story. This calculator gives you both instantly—no email required, no data sent to any server.',
                    'how_to_use' => [
                        'Enter the loan amount you\'re borrowing.',
                        'Input the APR (annual percentage rate) your lender quoted.',
                        'Choose term in years or months, then set the duration.',
                        'See the monthly payment, total interest, and total repayment cost.',
                        'Compare different terms—shorter almost always saves significant interest.',
                    ],
                    'formula_title' => 'Amortizing Loan Payment Formula',
                    'formula' => 'Payment = P × [ r(1 + r)^n ] / [ (1 + r)^n − 1 ]',
                    'formula_notes' => 'P = loan principal. r = monthly rate (APR ÷ 12 ÷ 100). n = total monthly payments. At 0% APR (some promo car deals), payment simplifies to P ÷ n.',
                    'example_title' => 'Worked Example: $25,000 Car Loan at 7.2% APR',
                    'example' => 'You borrow $25,000 for a car at 7.2% APR over 5 years (60 months). Monthly payment: $497.39. Total repaid: $29,843.55. Total interest: $4,843.55. If you shorten to 3 years (36 months), payment jumps to $774.22 but total interest drops to $2,871.93—saving you nearly $1,972. For a UK buyer financing £15,000 at 6.9% over 4 years, monthly is about £356 with £2,088 total interest.',
                    'tips' => [
                        'APR includes mandatory fees; the interest rate alone doesn\'t. Always compare APRs.',
                        'Dealership 0% financing often means you lose a cash rebate—run both scenarios.',
                        'Prepayment penalties are rare on US personal loans but check UK fixed-rate deals.',
                        'Your credit score drives the APR you\'re offered. A 720+ score can save 2–3% vs sub-650.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'What\'s the difference between interest rate and APR?',
                            'answer' => 'The interest rate is the percentage charged on the principal. APR includes the rate plus mandatory lender fees (origination, processing), giving you the true yearly cost of the loan.',
                        ],
                        [
                            'question' => 'How do I reduce the total interest I pay?',
                            'answer' => 'Shorten the term, put more down upfront, improve your credit score before applying, or make extra principal payments if your lender allows it without penalty.',
                        ],
                        [
                            'question' => 'Does this work for 0% APR promotional financing?',
                            'answer' => 'Yes. Set APR to 0% and the calculator divides the principal evenly across the months.',
                        ],
                        [
                            'question' => 'Can I use this for credit card payoff planning?',
                            'answer' => 'Not directly—credit cards are revolving debt with minimum payments. This calculator is for fixed-term installment loans. For credit cards, use a dedicated payoff calculator.',
                        ],
                        [
                            'question' => 'What\'s a "good" APR for a personal loan in 2024?',
                            'answer' => 'Excellent credit (720+): 7–10%. Good (690–719): 11–15%. Fair (630–689): 16–22%. Below 630: 23%+ or denial. Rates vary by lender—credit unions often beat big banks.',
                        ],
                    ],
                ],
            ],

            // 4. SIP Step-Up Calculator
            [
                'slug' => 'sip-step-up-calculator',
                'component' => 'SipStepUpCalculator',
                'name' => 'Step-Up SIP & Investment Calculator',
                'h1' => 'Investment & Step-Up SIP Calculator',
                'uk_h1' => 'Step-Up Investment & Regular Savings Calculator',
                'meta_title' => 'Step-Up SIP Calculator — Annual Increase Investment Planner | SmartCalcTech',
                'uk_meta_title' => 'Step-Up Investment Calculator — Annual Contribution Growth (£) | SmartCalcTech',
                'meta_description' => 'Calculate future wealth from monthly investments with an annual percentage step-up. Compare Invested Amount, Estimated Returns, and Total Value instantly.',
                'uk_meta_description' => 'Model monthly investments that increase every year with inflation or pay rises. See total contributed, estimated growth, and ending value in GBP (£).',
                'short_description' => 'Project long-term wealth when you increase your monthly investment automatically every year.',
                'uk_short_description' => 'Calculate returns when you boost your monthly ISA or fund contributions each year.',
                'category' => 'finance',
                'category_label' => 'Finance & Mortgage',
                'badge' => null,
                'icon' => 'bar-chart-3',
                'keywords' => ['SIP', 'step-up', 'monthly investment', 'index fund', 'mutual fund', 'top-up', 'wealth'],
                'related' => ['compound-interest-calculator', 'mortgage-calculator', 'hourly-to-salary-calculator', 'percentage-calculator'],
                'content' => [
                    'intro' => 'Most people set up a monthly investment and forget about it. But as your income grows, keeping contributions flat leaves a lot of compounding potential on the table. A step-up SIP (Systematic Investment Plan)—called "annual increase" or "escalation" in the US and UK—automatically raises your monthly contribution by a set percentage each year. This calculator shows you exactly how much extra wealth that simple habit creates.',
                    'how_to_use' => [
                        'Set your starting monthly investment (e.g., $500 or £400).',
                        'Choose your annual step-up percentage (5–10% matches typical pay raises).',
                        'Enter your expected annual return (7–10% for equity index funds).',
                        'Pick your time horizon in years.',
                        'Compare the step-up result against a flat contribution to see the difference.',
                    ],
                    'formula_title' => 'Step-Up Monthly Investment Method',
                    'formula' => 'FV = Σ [ PMT_y × (1 + r_m)^(N − k) ] where PMT_y = PMT_1 × (1 + s)^(y − 1)',
                    'formula_notes' => 'Each month k in year y invests a stepped-up amount PMT_y that grows by step-up rate s every 12 months. Each installment compounds at monthly rate r_m = annual_return ÷ 12 ÷ 100 for the remaining months until the end of period N (years × 12).',
                    'example_title' => 'Worked Example: $500/Month with 10% Annual Step-Up for 15 Years',
                    'example' => 'Flat $500/month at 8% for 15 years: you invest $90,000 and finish around $173,019. With a 10% annual step-up (Year 1: $500, Year 2: $550, Year 3: $605, etc.), you invest $190,635 and finish around $306,422. The extra $100,635 invested generates an additional $133,403 in growth—simply by redirecting a slice of each year\'s raise into investments.',
                    'tips' => [
                        'Many US 401(k) plans offer "auto-escalation"—opt in if yours does.',
                        'UK ISA direct debits can be manually increased each tax year.',
                        'A 5% step-up is barely noticeable in your budget but powerful over 20+ years.',
                        'If markets drop, keep stepping up—you\'re buying more shares cheaper.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'Why should I increase my monthly investments every year?',
                            'answer' => 'It aligns your investing with your income growth. A 5–10% annual increase feels painless (it\'s a fraction of a typical raise) but dramatically grows your portfolio over decades.',
                        ],
                        [
                            'question' => 'Is "SIP" only an Indian thing?',
                            'answer' => 'The term comes from India, but the strategy is universal. US 401(k) auto-escalation, UK ISA direct debit increases, and brokerage recurring investments all work the same way.',
                        ],
                        [
                            'question' => 'What happens if I set step-up to 0%?',
                            'answer' => 'It becomes a standard flat monthly investment calculator—useful for comparing flat vs. escalating side by side.',
                        ],
                        [
                            'question' => 'Can I model a step-up that matches inflation instead of my raise?',
                            'answer' => 'Yes. Use 2–3% for inflation-matching, or your actual expected raise percentage. The calculator accepts any annual percentage.',
                        ],
                        [
                            'question' => 'Does this account for fund fees?',
                            'answer' => 'No—it shows gross returns. Subtract your fund\'s expense ratio (e.g., 0.1–0.5% for index funds) from the annual return for a net figure.',
                        ],
                    ],
                ],
            ],

            // 5. Stripe Fee Calculator
            [
                'slug' => 'stripe-fee-calculator',
                'component' => 'StripeFeeCalculator',
                'name' => 'Stripe Fee Calculator',
                'h1' => 'Stripe Fee Calculator (US, UK, AU, EU & India)',
                'uk_h1' => 'Stripe UK Fee Calculator — Exact Payout & Reverse Charge (£)',
                'meta_title' => 'Stripe Fee Calculator (2026) — US, UK, AU, EU & Reverse Invoice | SmartCalcTech',
                'uk_meta_title' => 'Stripe UK Fee Calculator — 1.5% + 20p & Reverse Invoice | SmartCalcTech',
                'meta_description' => 'Calculate exact Stripe card processing fees for US, UK, Australia, EU, and India. Includes custom rate inputs and reverse calculation to receive an exact net payout.',
                'uk_meta_description' => 'Calculate Stripe UK processing fees (1.5% + 20p UK cards, 2.5% + 20p EEA, 3.25% + 20p international) and find out exactly how much to invoice.',
                'short_description' => 'Calculate Stripe processing fees by country and reverse-calculate invoices for an exact net payout.',
                'uk_short_description' => 'Calculate Stripe UK fees and reverse-calculate how much to bill clients to receive the exact £ amount.',
                'category' => 'freelance',
                'category_label' => 'Freelance & Tax',
                'badge' => 'Popular',
                'icon' => 'zap',
                'keywords' => ['stripe', 'stripe fee', 'freelance', 'invoice', 'processing fee', 'payout', 'reverse fee'],
                'related' => ['vat-gst-calculator', 'razorpay-fee-calculator', 'hourly-to-salary-calculator', 'percentage-calculator', 'freelance-tax-estimator'],
                'content' => [
                    'intro' => 'Stripe fees eat into every invoice you send. Whether you\'re a SaaS founder, freelancer, or agency owner, knowing exactly what hits your bank account—or what to charge a client so you net a specific amount—saves hours of spreadsheet math. This calculator covers Stripe\'s standard rates for the US, UK, Australia, EU, and India, plus custom rates for volume pricing or international cards.',
                    'how_to_use' => [
                        'Pick your Stripe account country to load the standard domestic rate.',
                        'Choose Standard mode (invoice amount → net payout) or Reverse mode (desired payout → invoice amount).',
                        'Add custom percentage/fixed fees if you have negotiated pricing or international surcharges.',
                        'Copy the breakdown straight into your quote or invoice.',
                    ],
                    'formula_title' => 'Standard & Reverse Stripe Fee Formulas',
                    'formula' => 'Fee = (Amount × p) + F  |  Charge = (Target + F) / (1 − p)',
                    'formula_notes' => 'p = percentage fee as decimal (0.029 for 2.9%). F = fixed fee ($0.30 US, £0.20 UK). Amount = invoice total. Target = net amount you want in your bank. The reverse formula solves the circular math: Stripe charges its percentage on the full gross amount including the fee itself.',
                    'example_title' => 'Worked Example: You Want to Net $1,000 from a US Client',
                    'example' => 'Standard US rate: 2.9% + $0.30. To net $1,000: ($1,000 + $0.30) ÷ (1 − 0.029) = $1,030.18 invoice. Stripe takes $30.18 fee, you get $1,000.00. If you just invoiced $1,000, the fee would be $29.30 and you\'d net $970.70. UK rate (1.5% + £0.20): a £1,000 invoice costs £15.20 in fees, netting £984.80.',
                    'tips' => [
                        'International cards add ~1.5% on Stripe. Currency conversion adds another 1–2%.',
                        'Stripe doesn\'t refund processing fees when you issue a refund (US/UK).',
                        'Passing fees to clients via surcharges is restricted in some US states and the UK/EU for B2C. For B2B, build it into your rate.',
                        'Volume pricing kicks in at $80k/month (US) — contact Stripe for custom rates.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'Why is the reverse fee higher than just adding 2.9%?',
                            'answer' => 'Stripe charges its percentage on the entire gross amount the customer pays—including the fee portion itself. Dividing by (1 − p) solves that circular math so you net exactly your target.',
                        ],
                        [
                            'question' => 'Do international cards or currency conversion cost more?',
                            'answer' => 'Yes. Stripe typically adds +1.5% for international cards and +1–2% if currency conversion happens. Add those in the custom percentage field.',
                        ],
                        [
                            'question' => 'Does Stripe refund fees when I refund a client?',
                            'answer' => 'In most regions (US, UK, EU), Stripe keeps the original processing fee when you refund. You only get the net amount back.',
                        ],
                        [
                            'question' => 'Can I legally pass Stripe fees to my clients?',
                            'answer' => 'Rules vary. Credit card surcharging is banned/restricted in several US states (CA, CO, CT, FL, KS, ME, MA, NY, OK, TX) and for UK/EU consumers. For B2B, most freelancers just bake the fee into their quoted rate.',
                        ],
                        [
                            'question' => 'What are the current UK Stripe rates?',
                            'answer' => 'UK domestic: 1.5% + 20p. EEA cards: 2.5% + 20p. International: 3.25% + 20p. American Express is often higher. Check Stripe\'s pricing page for your specific account.',
                        ],
                    ],
                ],
            ],

            // 6. VAT / GST Calculator
            [
                'slug' => 'vat-gst-calculator',
                'component' => 'VatGstCalculator',
                'name' => 'VAT & GST Calculator',
                'h1' => 'VAT & GST Calculator (UK, AU, India & Custom)',
                'uk_h1' => 'UK VAT Calculator — Add or Remove 20% / 5% VAT (£)',
                'meta_title' => 'VAT & GST Calculator — Add or Remove UK VAT, AU & India GST | SmartCalcTech',
                'uk_meta_title' => 'UK VAT Calculator (20% & 5%) — Add or Remove VAT Online | SmartCalcTech',
                'meta_description' => 'Fast VAT & GST calculator with presets for UK VAT (20%/5%), Australia GST (10%), India GST (5%/12%/18%/28%), and custom rates. Add or remove tax instantly.',
                'uk_meta_description' => 'Free UK VAT calculator. Instantly add 20% standard VAT or 5% reduced rate to net prices, or extract VAT from gross totals in GBP (£).',
                'short_description' => 'Add or remove VAT and GST using UK (20%/5%), Australia (10%), India, or custom tax rates.',
                'uk_short_description' => 'Quickly add 20% or 5% UK VAT to net prices, or calculate net price excluding VAT from gross totals.',
                'category' => 'freelance',
                'category_label' => 'Freelance & Tax',
                'badge' => 'UK Essential',
                'icon' => 'percent',
                'keywords' => ['VAT', 'GST', 'UK VAT', '20%', 'tax calculator', 'exclude VAT', 'add VAT', 'sales tax'],
                'related' => ['stripe-fee-calculator', 'percentage-calculator', 'razorpay-fee-calculator', 'hourly-to-salary-calculator', 'freelance-tax-estimator'],
                'content' => [
                    'intro' => 'Adding or removing VAT/GST is a daily task for freelancers, contractors, and small business owners. Get it wrong and you either undercharge (losing money) or overcharge (annoying clients). This calculator handles UK VAT (20% standard, 5% reduced), Australia GST (10%), India GST slabs (5/12/18/28%), and any custom rate for EU VAT or US sales tax. One click switches between "add tax" and "remove tax."',
                    'how_to_use' => [
                        'Pick "Add Tax" (net → gross) or "Remove Tax" (gross → net).',
                        'Tap a preset button for UK, Australia, or India rates, or type any custom percentage.',
                        'Enter your amount—the net, tax, and gross update instantly.',
                        'Copy the result straight into your invoice or accounting software.',
                    ],
                    'formula_title' => 'Adding & Removing VAT / GST Formulas',
                    'formula' => 'Gross = Net × (1 + r)  |  Net = Gross / (1 + r)',
                    'formula_notes' => 'r = tax rate as decimal (0.20 for 20%). Removing 20% VAT: divide gross by 1.20 (not subtract 20%). The VAT portion is 1/6th of the gross price.',
                    'example_title' => 'Worked Example: UK 20% VAT on a £1,200 Invoice',
                    'example' => 'Add VAT: £1,200 × 0.20 = £240 VAT. Gross = £1,440. Remove VAT: £1,200 gross ÷ 1.20 = £1,000 net. VAT = £200. Australia 10% GST on A$110 gross: A$110 ÷ 1.10 = A$100 net, A$10 GST. US sales tax: set custom rate to your combined state+local rate (e.g., 8.25% for Texas) and switch currency to USD.',
                    'tips' => [
                        'Never subtract the percentage from a gross price—always divide by (1 + rate).',
                        'UK reduced rate (5%) applies to home energy, child car seats, mobility aids.',
                        'Zero-rated (0%) covers most food, books, children\'s clothes, prescription meds.',
                        'US sales tax varies by state/city—look up your combined rate for accuracy.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'Why can\'t I just subtract 20% from a VAT-inclusive price?',
                            'answer' => 'The 20% VAT was calculated on the smaller net price, not the gross. Subtracting 20% from £120 gives £96 (wrong). Dividing £120 by 1.20 gives £100 (correct).',
                        ],
                        [
                            'question' => 'What are the current UK VAT rates?',
                            'answer' => 'Standard: 20% (most goods/services). Reduced: 5% (home energy, child seats, mobility aids). Zero: 0% (most food, books, kids\' clothes, prescription meds). Exempt: no VAT but can\'t reclaim input VAT (insurance, finance, education).',
                        ],
                        [
                            'question' => 'Can I use this for US state sales tax?',
                            'answer' => 'Yes. Select Custom, enter your combined state+local rate (e.g., 8.25% for Texas, 8.875% for NYC), and switch currency to USD ($).',
                        ],
                        [
                            'question' => 'What\'s the difference between zero-rated and exempt?',
                            'answer' => 'Both charge 0% VAT to the customer. But zero-rated businesses CAN reclaim VAT on their costs; exempt businesses CAN\'T. This matters for your VAT return.',
                        ],
                        [
                            'question' => 'Do I need to register for VAT in the UK?',
                            'answer' => 'Mandatory registration at £90,000 turnover (2024/25 threshold). You can register voluntarily below that if it helps reclaim input VAT.',
                        ],
                    ],
                ],
            ],

            // 7. Razorpay Fee Calculator
            [
                'slug' => 'razorpay-fee-calculator',
                'component' => 'RazorpayFeeCalculator',
                'name' => 'Razorpay Fee Calculator',
                'h1' => 'Razorpay Fee & Settlement Calculator',
                'uk_h1' => 'Razorpay Payment Gateway Fee Calculator',
                'meta_title' => 'Razorpay Fee Calculator — Domestic, International & GST Breakdown | SmartCalcTech',
                'uk_meta_title' => 'Razorpay Fee Calculator — Merchant vs Customer Pays | SmartCalcTech',
                'meta_description' => 'Calculate exact Razorpay transaction fees, 18% GST on fees, and bank settlement amount. Supports standard & international cards and "Who bears the fee" toggle.',
                'uk_meta_description' => 'Free Razorpay fee calculator with domestic & international card options, GST on gateway fees, and exact settlement breakdowns.',
                'short_description' => 'Calculate Razorpay gateway fees, GST on fees, and net settlement with customer-pays toggle.',
                'uk_short_description' => 'Estimate Razorpay domestic or international processing fees and net settlement payouts.',
                'category' => 'freelance',
                'category_label' => 'Freelance & Tax',
                'badge' => null,
                'icon' => 'wallet',
                'keywords' => ['razorpay', 'payment gateway', 'settlement', 'TDR', 'GST on fee', 'INR', 'merchant'],
                'related' => ['stripe-fee-calculator', 'vat-gst-calculator', 'percentage-calculator', 'hourly-to-salary-calculator'],
                'content' => [
                    'intro' => 'If you accept payments in India via Razorpay, the settlement amount in your bank is never the full order value. Gateway fees plus 18% GST on those fees reduce what you actually receive. This calculator shows you the exact settlement for domestic cards (2%), international/Amex (3%), or custom rates—and lets you toggle whether you or your customer absorbs the cost.',
                    'how_to_use' => [
                        'Enter the order/base amount in INR (or any currency).',
                        'Select payment type: Standard Domestic (2%), International/Amex (3%), or Custom.',
                        'Keep 18% GST on gateway fee enabled (standard in India) or set to 0% if not applicable.',
                        'Choose who bears the fee: Merchant (deducted from settlement) or Customer (grossed up).',
                        'See the exact settlement, fee breakdown, and effective rate.',
                    ],
                    'formula_title' => 'Razorpay Fee & GST on Fee Formula',
                    'formula' => 'Effective Rate e = r × (1 + g)  |  Customer Pays Gross = Base / (1 − e)',
                    'formula_notes' => 'r = gateway fee rate (0.02 for 2%). g = GST on gateway fee (0.18 for 18%). Effective rate on 2% domestic: 2% × 1.18 = 2.36%. If customer pays, divide base by (1 − 0.0236).',
                    'example_title' => 'Worked Example: ₹10,000 Domestic Transaction',
                    'example' => '₹10,000 order, domestic card (2% + 18% GST on fee). Gateway fee: ₹200. GST on fee: ₹36. Total charges: ₹236. Merchant absorbs: settlement = ₹9,764. Customer pays: ₹10,000 ÷ (1 − 0.0236) = ₹10,241.70 charged, merchant receives ₹10,000. International card (3%): effective rate = 3.54%, settlement = ₹9,646.',
                    'tips' => [
                        'GST applies only to Razorpay\'s gateway fee, not your full sale amount.',
                        'International cards (3%) + 18% GST = 3.54% effective deduction.',
                        'Razorpay settles T+1 or T+2 depending on your plan. Instant settlements cost extra.',
                        'Negotiated enterprise rates can drop domestic below 2%—use Custom rate field.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'Is GST charged on the full order amount or just the Razorpay fee?',
                            'answer' => 'Only on the gateway fee itself (18% of the 2% or 3% fee). You handle GST on your actual sale separately.',
                        ],
                        [
                            'question' => 'What\'s the effective fee for international cards?',
                            'answer' => '3% gateway fee × 1.18 GST = 3.54% effective deduction on the transaction value.',
                        ],
                        [
                            'question' => 'Can I use a custom rate for negotiated enterprise plans?',
                            'answer' => 'Yes. Select Custom Rate and enter any percentage and fixed fee you\'ve negotiated.',
                        ],
                        [
                            'question' => 'Does Razorpay refund fees when I refund a customer?',
                            'answer' => 'Typically no—Razorpay doesn\'t return gateway fees on refunds. Check your specific agreement.',
                        ],
                        [
                            'question' => 'What\'s the difference between TDR and MDR?',
                            'answer' => 'TDR (Transaction Discount Rate) is what Razorpay charges you. MDR (Merchant Discount Rate) is the broader industry term including network fees. In India they\'re often used interchangeably.',
                        ],
                    ],
                ],
            ],

            // 8. Hourly to Salary Calculator
            [
                'slug' => 'hourly-to-salary-calculator',
                'component' => 'HourlyToSalaryCalculator',
                'name' => 'Hourly to Salary Calculator',
                'h1' => 'Hourly to Salary Converter (US & UK)',
                'uk_h1' => 'UK Hourly Rate to Annual Salary Calculator (£)',
                'meta_title' => 'Hourly to Salary Calculator (USD & GBP) — Annual, Monthly & Bi-Weekly | SmartCalcTech',
                'uk_meta_title' => 'UK Hourly to Annual Salary Calculator — Convert £/hr to Gross Pay | SmartCalcTech',
                'meta_description' => 'Convert hourly wages to annual, monthly, bi-weekly, weekly, and daily gross pay. Customize hours per week and weeks per year with USD ($) & GBP (£) toggle.',
                'uk_meta_description' => 'Free UK hourly rate to annual salary converter in GBP (£). Adjust hours per week and working weeks to view gross annual, monthly, and weekly pay.',
                'short_description' => 'Convert hourly rates into daily, weekly, bi-weekly, monthly, and annual gross salary.',
                'uk_short_description' => 'Convert an hourly wage in GBP (£) to annual, monthly, weekly, and daily gross salary.',
                'category' => 'salary',
                'category_label' => 'Salary & Work',
                'badge' => 'Popular',
                'icon' => 'clock',
                'keywords' => ['hourly to salary', 'annual salary', 'wage converter', 'bi-weekly', 'gross pay', 'freelance rate', 'UK salary'],
                'related' => ['no-tax-on-overtime-calculator', 'freelance-tax-estimator', 'percentage-calculator', 'no-tax-on-tips-calculator'],
                'content' => [
                    'intro' => 'Comparing a salaried offer to an hourly contract is frustrating when the numbers don\'t line up. This converter translates any hourly rate into annual, monthly, bi-weekly, weekly, and daily gross pay—so you can evaluate US and UK job offers on equal footing. Adjust hours/week and paid weeks/year to match reality (contractors don\'t get paid vacation).',
                    'how_to_use' => [
                        'Enter your hourly rate (toggle USD, GBP, EUR, AUD, INR anytime).',
                        'Set hours per week (40 US standard, 37.5 UK common).',
                        'Set paid weeks per year (52 for salaried with PTO; 48–50 for contractors with unpaid time off).',
                        'Flip to "Salary → Hourly" if you know the annual and want the true hourly.',
                    ],
                    'formula_title' => 'Hourly to Annual Gross Pay Formula',
                    'formula' => 'Annual Salary = Hourly Rate × Hours per Week × Weeks per Year',
                    'formula_notes' => 'Monthly = Annual ÷ 12. Bi-weekly = Annual ÷ 26. Weekly = Annual ÷ 52 (or Hourly × Hours/Week). Daily assumes 5-day workweek.',
                    'example_title' => 'Worked Example: £50k UK Salary vs $35/hr US Wage',
                    'example' => 'UK: £50,000 / (37.5 hrs × 52 weeks) = £25.64/hr. Monthly £4,167, weekly £962. US: $35/hr × 40 hrs × 52 weeks = $72,800/year. Monthly $6,067, bi-weekly $2,800. Both are GROSS—before tax, NI, FICA, pension, etc.',
                    'tips' => [
                        'US full-time = 2,080 hrs/yr (40×52). UK often 1,950 hrs (37.5×52).',
                        'Contractors: drop weeks to 48 or 46 to account for unpaid holidays/sick days.',
                        'Benefits (health, 401k match, pension) can add 20–30% to total compensation.',
                        'Use this to sanity-check freelance day rates: day rate × 230 days ≈ annual.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'How many working hours in a standard full-time year?',
                            'answer' => 'US: 40 hrs/week × 52 weeks = 2,080 hours. UK: 37.5 hrs/week × 52 weeks = 1,950 hours. Some UK roles use 35 or 40 hours.',
                        ],
                        [
                            'question' => 'Does this show take-home pay after tax?',
                            'answer' => 'No—it calculates gross (pre-tax) compensation. Net pay depends on your tax bracket, FICA (US), or Income Tax + NI + pension (UK).',
                        ],
                        [
                            'question' => 'How should freelancers account for unpaid time off?',
                            'answer' => 'Reduce "Weeks per Year" to 48 or 46 to reflect 2–4 weeks of unpaid vacation/holidays. Your effective annual gross drops accordingly.',
                        ],
                        [
                            'question' => 'What\'s the difference between bi-weekly and semi-monthly?',
                            'answer' => 'Bi-weekly = every 2 weeks (26 paychecks/year). Semi-monthly = twice a month (24 paychecks/year). Bi-weekly paychecks are slightly smaller but you get two "extra" paychecks a year.',
                        ],
                        [
                            'question' => 'Can I use this to set a freelance day rate?',
                            'answer' => 'Yes. Target annual gross ÷ 230 working days = day rate. Or hourly × 7.5 hrs = day rate (UK). Add 20–30% for benefits/taxes you cover yourself.',
                        ],
                    ],
                ],
            ],

            // 9. Percentage Calculator
            [
                'slug' => 'percentage-calculator',
                'component' => 'PercentageCalculator',
                'name' => 'Percentage Calculator',
                'h1' => 'All-in-One Percentage Calculator',
                'uk_h1' => 'Percentage Calculator — % Of, % Change & Difference',
                'meta_title' => 'Percentage Calculator — X% of Y, % Increase & Decrease | SmartCalcTech',
                'uk_meta_title' => 'Free Percentage Calculator — Calculate % Change, Increase & Of | SmartCalcTech',
                'meta_description' => 'Fast all-in-one percentage calculator: find X% of Y, what percentage X is of Y, and percentage increase or decrease between two numbers.',
                'uk_meta_description' => 'Calculate percentages instantly: find X% of a number, what percent X is of Y, and percentage increase or decrease with step-by-step formulas.',
                'short_description' => 'Solve all three everyday percentage calculations in one clean, instant interface.',
                'uk_short_description' => 'Find X% of Y, what percentage X is of Y, and % increase or decrease instantly.',
                'category' => 'salary',
                'category_label' => 'Salary & Work',
                'badge' => null,
                'icon' => 'percent',
                'keywords' => ['percentage', 'percent increase', 'percent decrease', 'discount', 'tip', 'markup', 'ratio'],
                'related' => ['vat-gst-calculator', 'hourly-to-salary-calculator', 'compound-interest-calculator', 'mortgage-calculator'],
                'content' => [
                    'intro' => 'Percentages pop up everywhere—tipping at a restaurant, checking a discount, figuring a raise, or measuring investment returns. Instead of hunting for the right formula, this calculator shows all three common percentage problems at once with live results as you type. No tabs, no switching, no mental math.',
                    'how_to_use' => [
                        'X% of Y: Enter the percentage and the base number (e.g., 15% of $240 for a tip).',
                        'X is what % of Y: Enter the part and the whole (e.g., $750 saved from $3,000 income = 25%).',
                        '% Increase/Decrease: Enter old and new values (e.g., $60k → $67.5k = +12.5%).',
                        'Click Copy on any card to grab the formatted result.',
                    ],
                    'formula_title' => 'Core Percentage Formulas',
                    'formula' => 'Part = (X ÷ 100) × Y  |  Pct = (X ÷ Y) × 100  |  Change = ((New − Old) ÷ |Old|) × 100',
                    'formula_notes' => 'Division by zero is handled safely. Negative numbers work cleanly for loss calculations. The change formula uses absolute value of the old number so decreases show as negative percentages.',
                    'example_title' => 'Worked Examples: Real US & UK Scenarios',
                    'example' => '1) Tip: 15% of $240 = $36.00. 2) Savings rate: £750 ÷ £3,000 × 100 = 25%. 3) Salary raise: ($67,500 − $60,000) ÷ $60,000 × 100 = +12.5%. 4) Discount: $150 → $112.50 = -25% change.',
                    'tips' => [
                        'Percentage points ≠ percent change. 4% → 5% is +1 percentage point but +25% relative change.',
                        'A 50% drop needs a 100% gain to recover. $100 → $50 → needs +100% ($50) to get back to $100.',
                        'Stacked discounts don\'t add: 20% off + 10% off = 28% total, not 30%.',
                        'For markup vs margin: markup = profit ÷ cost; margin = profit ÷ selling price.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'What\'s the difference between percentage change and percentage points?',
                            'answer' => 'Moving from 4% to 5% is a 1 percentage point increase, but a 25% relative increase (1 is 25% of 4). Always clarify which you mean.',
                        ],
                        [
                            'question' => 'How do I calculate the percentage saved after a discount?',
                            'answer' => 'Enter original price in "From" and sale price in "To" in the % Change calculator. The result is your savings percentage.',
                        ],
                        [
                            'question' => 'Why isn\'t a 50% loss followed by a 50% gain break-even?',
                            'answer' => 'The second percentage applies to the smaller base. $100 loses 50% → $50. Gaining 50% of $50 = $25, only reaching $75. You need a 100% gain on the reduced amount to recover.',
                        ],
                        [
                            'question' => 'What\'s the difference between markup and margin?',
                            'answer' => 'Markup = profit ÷ cost (e.g., $50 cost, $75 price = 50% markup). Margin = profit ÷ price (same example = 33% margin). Retail uses markup; finance uses margin.',
                        ],
                        [
                            'question' => 'Can I use this for grade percentages?',
                            'answer' => 'Yes. "X is what % of Y" works perfectly: 85 points earned out of 100 possible = 85%.',
                        ],
                    ],
                ],
            ],

            // 10. Cricket Net Run Rate Calculator
            [
                'slug' => 'net-run-rate-calculator',
                'component' => 'NetRunRateCalculator',
                'name' => 'Net Run Rate (NRR) Calculator',
                'h1' => 'Cricket Net Run Rate (NRR) Calculator',
                'uk_h1' => 'Cricket Net Run Rate (NRR) Calculator',
                'meta_title' => 'Cricket Net Run Rate (NRR) Calculator — Accurate Overs & All-Out Rule | SmartCalcTech',
                'uk_meta_title' => 'Cricket Net Run Rate (NRR) Calculator — ICC Overs Formula | SmartCalcTech',
                'meta_description' => 'Calculate cricket Net Run Rate accurately with ball-by-ball over decimals (e.g., 19.4 overs = 19 + 4/6) and official ICC all-out innings rules.',
                'uk_meta_description' => 'Free cricket NRR calculator supporting T20, ODI, and tournament tables. Correctly converts cricket over notation (.1–.5) and handles all-out innings.',
                'short_description' => 'Compute cricket NRR accurately with over decimals (19.4 = 19 + 4/6) and all-out rules.',
                'uk_short_description' => 'Calculate cricket Net Run Rate with true ball-by-ball overs conversion and ICC all-out rules.',
                'category' => 'everyday',
                'category_label' => 'Everyday & Sports',
                'badge' => null,
                'icon' => 'trophy',
                'keywords' => ['net run rate', 'NRR', 'cricket', 'T20', 'ODI', 'IPL', 'World Cup', 'overs'],
                'related' => ['percentage-calculator', 'age-calculator', 'hourly-to-salary-calculator', 'compound-interest-calculator'],
                'content' => [
                    'intro' => 'Net Run Rate decides tournament standings when teams are level on points—but most spreadsheets get it wrong because they treat 19.4 overs as 19.40 instead of 19 + 4/6. This calculator uses true ball-by-ball math (base-6 for overs) and applies the official ICC all-out rule: if a team is bowled out early, their run rate uses the full quota of overs, not what they actually faced. Works for T20, ODI, and multi-match tournaments.',
                    'how_to_use' => [
                        'Enter runs scored and overs faced by your team (use 19.4 for 19 overs 4 balls).',
                        'Enter runs conceded and overs bowled against your team.',
                        'If your team was bowled all out, tick the box and enter the match overs limit (20 for T20, 50 for ODI).',
                        'See batting run rate, bowling run rate, and NRR to 3 decimal places.',
                    ],
                    'formula_title' => 'Official ICC Net Run Rate Formula',
                    'formula' => 'NRR = (Runs Scored ÷ Overs Faced) − (Runs Conceded ÷ Overs Bowled)',
                    'formula_notes' => 'Overs are base-6: .1 = 1/6, .2 = 2/6, .3 = 3/6, .4 = 4/6, .5 = 5/6. So 19.4 overs = 19.6667. All-out rule: if all 10 wickets fall before quota, use full quota (e.g., 20.0 or 50.0) as denominator, not actual overs faced.',
                    'example_title' => 'Worked Example: T20 Chase in 19.4 Overs',
                    'example' => 'Team A: 178 runs in 20.0 overs. Team B: chases 179 in 19.4 overs (19.6667). Team B batting RR = 179 ÷ 19.6667 = 9.102. Bowling RR = 178 ÷ 20.0 = 8.900. NRR = +0.202. If Team A was bowled out for 150 in 17.2 overs, their batting RR uses 20.0 overs: 150 ÷ 20.0 = 7.500 (not 150 ÷ 17.333).',
                    'tips' => [
                        'Never enter 19.4 as 19.40—it\'s 19.6667 in decimal.',
                        'For tournament NRR, sum all runs/overs across matches correctly (carry balls into overs).',
                        'Rain-shortened matches (DLS) use revised targets/overs—enter the revised figures.',
                        'NRR can be negative; a team can qualify with negative NRR if others are worse.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'Why doesn\'t 19.4 overs equal 19.4 mathematically?',
                            'answer' => 'Cricket overs have 6 balls, not 10. The decimal .4 means 4/6 of an over (0.6667), so 19.4 overs = 19.6667 in real math.',
                        ],
                        [
                            'question' => 'What happens to NRR when a team is bowled all out?',
                            'answer' => 'ICC rules use the full allocated overs (20 for T20, 50 for ODI) as the denominator, not the actual overs faced. This penalizes teams that collapse early.',
                        ],
                        [
                            'question' => 'Can I enter tournament totals across multiple matches?',
                            'answer' => 'Yes. Sum total runs scored, total overs faced (carrying balls into overs correctly), total runs conceded, and total overs bowled across all matches.',
                        ],
                        [
                            'question' => 'How does DLS/rain affect NRR calculation?',
                            'answer' => 'Use the revised target and revised overs for the team batting second. The par score at the point of interruption becomes the effective target.',
                        ],
                        [
                            'question' => 'Does this work for The Hundred or T10 formats?',
                            'answer' => 'Yes—just set the match overs limit to 100 balls (16.4 overs) or 10 overs respectively. The base-6 conversion still applies to ball notation.',
                        ],
                    ],
                ],
            ],

            // 11. Exact Age Calculator
            [
                'slug' => 'age-calculator',
                'component' => 'AgeCalculator',
                'name' => 'Age Calculator',
                'h1' => 'Exact Age Calculator',
                'uk_h1' => 'Exact Age Calculator (Years, Months & Days)',
                'meta_title' => 'Exact Age Calculator — Years, Months, Days & Birthday Countdown | SmartCalcTech',
                'uk_meta_title' => 'Age Calculator — Calculate Exact Age & Next Birthday Countdown | SmartCalcTech',
                'meta_description' => 'Find your exact age in years, months, days, hours, and total days lived. Respects US (MM/DD/YYYY) and UK (DD/MM/YYYY) date formats plus birthday countdown.',
                'uk_meta_description' => 'Calculate your exact age from date of birth in years, months, and days with UK DD/MM/YYYY formatting, total days lived, and next birthday countdown.',
                'short_description' => 'Calculate exact age in years, months, and days with total days lived and birthday countdown.',
                'uk_short_description' => 'Find your exact age in years, months, and days with UK date format and next birthday countdown.',
                'category' => 'everyday',
                'category_label' => 'Everyday & Sports',
                'badge' => null,
                'icon' => 'calendar',
                'keywords' => ['age calculator', 'birthday', 'date of birth', 'days lived', 'exact age', 'countdown'],
                'related' => ['net-run-rate-calculator', 'percentage-calculator', 'hourly-to-salary-calculator', 'compound-interest-calculator'],
                'content' => [
                    'intro' => 'Whether you\'re checking a passport eligibility cutoff, a school enrollment deadline, a pension milestone, or just counting down to your next birthday, this calculator gives you your precise age in years, months, and days—handling leap years, varying month lengths, and both US (MM/DD/YYYY) and UK (DD/MM/YYYY) formats correctly.',
                    'how_to_use' => [
                        'Pick your date of birth.',
                        'The "Calculate Age On" date defaults to today; change it for any past/future milestone.',
                        'See exact age in years/months/days, plus total months, weeks, days, and hours lived.',
                        'Switch region (US/UK/Global) in the header/footer for correct date formatting.',
                    ],
                    'formula_title' => 'Calendar-Aware Age Calculation Logic',
                    'formula' => 'Age = (Y2 − Y1) years, (M2 − M1) months, (D2 − D1) days (with month-length borrowing)',
                    'formula_notes' => 'If target day < birth day, borrow days from the prior calendar month (28/29/30/31). If target month < birth month after borrowing, convert 1 year to 12 months. Leap years handled via Gregorian calendar arithmetic.',
                    'example_title' => 'Worked Example: Age on a Specific Date',
                    'example' => 'Born March 15, 1990. Age on December 21, 2026: 36 years, 9 months, 6 days = ~13,430 days lived (9 leap years: 1992, 1996, 2000, 2004, 2008, 2012, 2016, 2020, 2024). Next birthday: March 15, 2027. UK format shows 15/03/1990; US shows 03/15/1990.',
                    'tips' => [
                        'Leap year birthdays (Feb 29): in non-leap years, age increments on Feb 28 or Mar 1 depending on jurisdiction.',
                        'For retirement planning, set "Calculate Age On" to your target retirement date.',
                        'School cutoffs often use Sept 1 (UK) or Sept 1/Dec 31 (US) — check local rules.',
                        'Total days lived is exact; hours assumes 24 per day (no DST adjustment).',
                    ],
                    'faqs' => [
                        [
                            'question' => 'Does this account for leap years accurately?',
                            'answer' => 'Yes. Total days and month borrowing use JavaScript\'s Gregorian calendar arithmetic, correctly handling Feb 29 in leap years.',
                        ],
                        [
                            'question' => 'How does it handle US vs UK date formats?',
                            'answer' => 'Use the Region Selector (US/UK/Global) in the top bar or footer to toggle between MM/DD/YYYY (US) and DD/MM/YYYY (UK) display.',
                        ],
                        [
                            'question' => 'Can I calculate my age on a future retirement date?',
                            'answer' => 'Yes. Change "Calculate Age On" to any future date to see your exact age at that milestone.',
                        ],
                        [
                            'question' => 'What happens if someone is born on February 29?',
                            'answer' => 'In non-leap years, the calculator treats Feb 28 as the anniversary for age increment purposes, consistent with most legal frameworks.',
                        ],
                        [
                            'question' => 'Is the birthday countdown exact to the day?',
                            'answer' => 'Yes—it calculates days from the target date to the next anniversary of the birth date.',
                        ],
                    ],
                ],
            ],

            // 12. Auto / Car Loan Calculator
            [
                'slug' => 'auto-loan-calculator',
                'component' => 'AutoLoanCalculator',
                'name' => 'Auto Loan Calculator',
                'h1' => 'Auto & Car Loan Calculator (US & UK)',
                'uk_h1' => 'UK Car Finance & Auto Loan Calculator (£)',
                'meta_title' => 'Auto Loan Calculator — Monthly Car Payment, APR & Tax | SmartCalcTech',
                'uk_meta_title' => 'UK Car Loan Calculator — Monthly Payments & APR (£) | SmartCalcTech',
                'meta_description' => 'Free auto and car loan calculator. Estimate monthly payments from vehicle price, down payment, trade-in value, optional sales tax, APR, and term with yearly amortization.',
                'uk_meta_description' => 'Calculate monthly UK car finance payments in GBP (£). Compare APR rates, deposits, trade-in value, and total interest payable across 36–84 month terms.',
                'short_description' => 'Estimate monthly car loan payments with down payment, trade-in, sales tax, APR, and amortization.',
                'uk_short_description' => 'Calculate monthly car finance repayments in GBP with deposit, APR, and total interest breakdown.',
                'category' => 'finance',
                'category_label' => 'Finance & Mortgage',
                'badge' => 'Popular',
                'icon' => 'car',
                'keywords' => ['auto loan', 'car loan', 'car payment', 'car finance', 'APR', 'trade-in', 'down payment', 'vehicle'],
                'related' => ['loan-payment-calculator', 'mortgage-calculator', 'percentage-calculator', 'discount-sales-tax-calculator'],
                'content' => [
                    'intro' => 'Car dealers love to talk monthly payment—but the real cost is the total interest over the loan term. This calculator shows you both, plus how trade-in value reduces your taxable amount (in most US states), and lets you compare terms side by side. Works for US auto loans and UK Hire Purchase/personal loan car finance.',
                    'how_to_use' => [
                        'Enter the negotiated vehicle price (before tax/fees).',
                        'Add cash down payment and trade-in value to reduce the financed amount.',
                        'Enter sales tax % (0% in UK where VAT is in the sticker price; 6–10% in US states).',
                        'Set APR and term (36–84 months).',
                        'Compare monthly payment, total interest, and amortization schedule.',
                    ],
                    'formula_title' => 'Fixed-Rate Auto Loan Formula',
                    'formula' => 'M = P × [ r(1 + r)^n ] / [ (1 + r)^n − 1 ]',
                    'formula_notes' => 'P = amount financed (Price + Tax − Down Payment − Trade-In). r = monthly rate (APR ÷ 12 ÷ 100). n = total months. Sales tax estimated on price net of trade-in (standard in most US states).',
                    'example_title' => 'Worked Example: $32,000 SUV at 6.49% APR',
                    'example' => '$32,000 vehicle, $5,000 down, $0 trade-in, 6.5% sales tax ($2,080). Financed: $29,080. 60 months at 6.49% APR → $568.86/month. Total interest: ~$5,051. Total cost: $39,131. 48 months at same rate: $687.50/month, ~$3,920 interest—saves ~$1,131. UK: £25,000 car, £3,000 deposit, 0% VAT, 7.9% APR, 48 months → ~£535/month.',
                    'tips' => [
                        'Financial planners recommend ≤60 months. 72–84 month loans increase negative equity risk.',
                        'In most US states, you only pay sales tax on (price − trade-in). CA is an exception.',
                        'The 20/4/10 rule: 20% down, ≤4 years, total transport <10% of gross monthly income.',
                        'Dealer financing often has higher APR than credit union pre-approval—get pre-approved first.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'What\'s a good car loan term in the US or Canada?',
                            'answer' => '60 months (5 years) or less. Longer terms lower the payment but significantly increase total interest and the chance you\'ll owe more than the car is worth.',
                        ],
                        [
                            'question' => 'How does trade-in reduce sales tax?',
                            'answer' => 'In most US states, tax is only on (price − trade-in allowance). Our calculator applies this automatically. California and a few others tax the full price.',
                        ],
                        [
                            'question' => 'How much should I put down on a car loan?',
                            'answer' => 'At least 20% is ideal. The 20/4/10 guideline: 20% down, ≤4 years financing, transport costs <10% of gross monthly income.',
                        ],
                        [
                            'question' => 'Does this work for UK car finance (HP/PCP)?',
                            'answer' => 'For Hire Purchase (HP) or personal loan: set tax to 0%, switch to GBP, enter deposit and APR. PCP (with balloon payment) isn\'t modeled here.',
                        ],
                        [
                            'question' => 'What\'s a decent APR for a used car in 2024?',
                            'answer' => 'New: 5–7% (excellent credit). Used: 7–12%. Sub-prime: 14%+. Credit unions often beat dealer financing by 1–2%.',
                        ],
                    ],
                ],
            ],

            // 13. BMI & Calorie / TDEE Calculator
            [
                'slug' => 'bmi-calorie-calculator',
                'component' => 'BmiCalorieCalculator',
                'name' => 'BMI & Calorie (TDEE) Calculator',
                'h1' => 'BMI & Daily Calorie / TDEE Calculator',
                'uk_h1' => 'BMI & Calorie (TDEE) Calculator (Metric & Imperial)',
                'meta_title' => 'BMI & Calorie / TDEE Calculator (lbs/ft-in & kg/cm) | SmartCalcTech',
                'uk_meta_title' => 'Free BMI & Daily Calorie Calculator (kg/cm & Imperial) | SmartCalcTech',
                'meta_description' => 'Free BMI and TDEE calorie calculator supporting both US Imperial (lbs, ft/in) and Metric (kg, cm). Get your BMI category, BMR, and daily calories for weight loss or gain.',
                'uk_meta_description' => 'Calculate Body Mass Index (BMI), Basal Metabolic Rate (BMR), and daily maintenance calories (TDEE) in Metric (kg/cm) or Imperial (lbs/ft-in) units.',
                'short_description' => 'Calculate BMI, BMR, and daily TDEE calories with both Imperial (lbs/ft-in) and Metric (kg/cm) units.',
                'uk_short_description' => 'Check your BMI category and daily calorie needs (TDEE) using kg/cm or lbs/ft-in.',
                'category' => 'everyday',
                'category_label' => 'Everyday & Sports',
                'badge' => 'New',
                'icon' => 'heart-pulse',
                'keywords' => ['BMI', 'TDEE', 'calorie calculator', 'BMR', 'weight loss', 'imperial', 'metric', 'health'],
                'related' => ['age-calculator', 'percentage-calculator', 'hourly-to-salary-calculator', 'net-run-rate-calculator'],
                'content' => [
                    'intro' => 'BMI and TDEE give you a practical baseline for nutrition and fitness planning. This calculator handles both US Imperial (pounds, feet/inches) and Metric (kg, cm) seamlessly—switch anytime. It uses the Mifflin-St Jeor equation for BMR (widely considered the most accurate for modern adults) and standard activity multipliers for TDEE. No personal data leaves your browser.',
                    'how_to_use' => [
                        'Pick Imperial (lbs/ft-in) or Metric (kg/cm).',
                        'Select sex and enter age.',
                        'Enter height and weight—BMI and category update instantly.',
                        'Choose activity level (Sedentary to Extra Active) for BMR and TDEE.',
                        'See Mild Loss / Weight Loss / Lean Gain calorie targets as starting points.',
                    ],
                    'formula_title' => 'BMI & Mifflin-St Jeor TDEE Formulas',
                    'formula' => 'BMI = kg ÷ m²  |  BMR (Men) = 10W + 6.25H − 5A + 5  |  BMR (Women) = 10W + 6.25H − 5A − 161',
                    'formula_notes' => 'W = weight in kg, H = height in cm, A = age in years. TDEE = BMR × activity factor (1.2 sedentary to 1.9 extra active). Imperial auto-converts: 1 in = 2.54 cm, 1 lb = 0.45359 kg.',
                    'example_title' => 'Worked Example: 5\'9", 170 lbs, Moderately Active Male, 30',
                    'example' => 'Height: 175.26 cm, Weight: 77.11 kg. BMI = 77.11 ÷ 1.7526² = 25.1 (Overweight). BMR = 10×77.11 + 6.25×175.26 − 5×30 + 5 ≈ 1,721 kcal/day. TDEE = 1,721 × 1.55 ≈ 2,668 kcal/day maintenance. 500 kcal deficit = ~2,168 kcal/day for ~1 lb/week loss.',
                    'tips' => [
                        'BMI doesn\'t distinguish muscle from fat. Athletes often show "overweight" despite low body fat.',
                        'BMR is calories at complete rest. TDEE adds movement, digestion, exercise.',
                        'A 250–500 kcal daily deficit typically yields 0.5–1 lb/week loss—considered sustainable.',
                        'For body composition, track waist circumference and progress photos alongside weight.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'Is BMI accurate for muscular people?',
                            'answer' => 'No. BMI only uses height and weight—it can\'t distinguish muscle from fat. Muscular individuals often register "overweight" despite low body fat. Use waist circumference or body fat % for better assessment.',
                        ],
                        [
                            'question' => 'What\'s the difference between BMR and TDEE?',
                            'answer' => 'BMR = calories at complete rest to stay alive. TDEE = BMR + all daily activity (movement, digestion, exercise). TDEE is your maintenance calorie level.',
                        ],
                        [
                            'question' => 'How many calories should I cut to lose weight safely?',
                            'answer' => '250–500 kcal below TDEE typically yields 0.5–1 lb (0.25–0.45 kg) per week. Consult a healthcare professional for personalized advice.',
                        ],
                        [
                            'question' => 'Which BMR formula do you use?',
                            'answer' => 'Mifflin-St Jeor—clinical studies recognize it as the most accurate standard formula for resting metabolic rate in modern adults.',
                        ],
                        [
                            'question' => 'Can I use this for weight gain?',
                            'answer' => 'Yes. The "Lean Gain" target shows a modest surplus (~250–500 kcal above TDEE) for muscle-focused gaining.',
                        ],
                    ],
                ],
            ],

            // 14. Tip & Bill Split Calculator
            [
                'slug' => 'tip-calculator',
                'component' => 'TipCalculator',
                'name' => 'Tip & Bill Split Calculator',
                'h1' => 'Tip & Bill Split Calculator (US & UK)',
                'uk_h1' => 'Tip & Bill Split Calculator (£)',
                'meta_title' => 'Tip Calculator & Bill Splitter — 15%, 18%, 20% Presets | SmartCalcTech',
                'uk_meta_title' => 'UK Tip & Bill Split Calculator — Service Charge & Split | SmartCalcTech',
                'meta_description' => 'Fast tip and bill split calculator with US standard 15%, 18%, 20%, 25% presets (and UK 10–15% defaults). Split totals fairly between any number of people.',
                'uk_meta_description' => 'Quickly calculate restaurant tips, service charges, and split bills evenly between friends in GBP (£) or USD ($).',
                'short_description' => 'Calculate tips with 15%/18%/20% presets and split restaurant bills evenly per person.',
                'uk_short_description' => 'Calculate service charge tips and split restaurant bills evenly across any group size.',
                'category' => 'everyday',
                'category_label' => 'Everyday & Sports',
                'badge' => 'New',
                'icon' => 'utensils',
                'keywords' => ['tip calculator', 'bill split', 'gratuity', 'restaurant tip', '15%', '18%', '20%', 'service charge'],
                'related' => ['no-tax-on-tips-calculator', 'discount-sales-tax-calculator', 'percentage-calculator', 'vat-gst-calculator'],
                'content' => [
                    'intro' => 'Splitting a restaurant bill shouldn\'t require a math degree. This calculator gives you US presets (15%, 18%, 20%, 25%) and UK presets (10%, 12.5%, 15%, 20%), plus a round-up option for clean cash/Venmo/Monzo payments. Enter the pre-tax subtotal, pick your tip, set the headcount, and everyone knows what they owe.',
                    'how_to_use' => [
                        'Enter the bill amount before tip (usually pre-tax subtotal in US/Canada).',
                        'Tap a preset (15/18/20/25% US; 10/12.5/15/20% UK) or enter custom.',
                        'Set the number of people splitting.',
                        'Toggle "Round total up" for even per-person amounts.',
                        'See tip, total, and per-person breakdown.',
                    ],
                    'formula_title' => 'Tip & Per-Person Split Formula',
                    'formula' => 'Tip = Bill × (Tip% ÷ 100)  |  Per Person = (Bill + Tip) ÷ People',
                    'formula_notes' => 'With round-up: total = ceil(Bill + Tip); tip adjusts to match the difference.',
                    'example_title' => 'Worked Example: $120 Dinner, 4 People, 18% Tip',
                    'example' => 'Subtotal: $120.00. 18% tip = $21.60. Total = $141.60. Per person = $35.40 ($30 food + $5.40 tip). At 20%: $24 tip, $144 total, $36/person. With round-up: $142 total → $35.50 each.',
                    'tips' => [
                        'US standard: 15% adequate, 18% standard, 20%+ for great service. Check for auto-gratuity on large parties.',
                        'Tip on pre-tax subtotal, not the tax line—etiquette guides agree on this.',
                        'UK: 10–12.5% typical; many places add optional 12.5% service charge—check before tipping extra.',
                        'For uneven splits (someone had wine, someone didn\'t), calculate per-person subtotals first.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'What\'s the standard tipping percentage in the US and Canada?',
                            'answer' => 'Sit-down service: 15% adequate, 18% standard, 20%+ for excellent. Always check if auto-gratuity was added for parties of 6+.',
                        ],
                        [
                            'question' => 'Should you tip on pre-tax or post-tax amount?',
                            'answer' => 'Pre-tax subtotal. The tax goes to the government, not the server. Either is common, but pre-tax is the etiquette standard.',
                        ],
                        [
                            'question' => 'How does tipping work in the UK?',
                            'answer' => 'Optional and lower than US. Many restaurants add optional 12.5% service charge. Otherwise 10–12.5% for good service. No obligation if service charge included.',
                        ],
                        [
                            'question' => 'What if someone orders way more than everyone else?',
                            'answer' => 'Calculate individual subtotals first, then apply tip % to each person\'s share, or use the calculator multiple times for each sub-group.',
                        ],
                        [
                            'question' => 'Does the round-up feature change the tip %?',
                            'answer' => 'Yes, slightly. The calculator rounds the total up to the next whole currency unit and adjusts the tip to match the difference.',
                        ],
                    ],
                ],
            ],

            // 15. Discount & Sales Tax Calculator
            [
                'slug' => 'discount-sales-tax-calculator',
                'component' => 'DiscountSalesTaxCalculator',
                'name' => 'Discount & Sales Tax Calculator',
                'h1' => 'Discount & Sales Tax Calculator',
                'uk_h1' => 'Discount & VAT/Tax Calculator (£)',
                'meta_title' => 'Discount & Sales Tax Calculator — Final Price & Savings | SmartCalcTech',
                'uk_meta_title' => 'Sale Discount Calculator — % Off & Final Price | SmartCalcTech',
                'meta_description' => 'Calculate sale prices, stacked coupon discounts, total savings, and optional US/Canada sales tax instantly. Supports quick 10%–50% off presets.',
                'uk_meta_description' => 'Free discount calculator to find final sale price, stacked voucher savings, and optional tax or VAT in GBP (£) or USD ($).',
                'short_description' => 'Calculate final sale prices with discount %, stacked coupons, and optional sales tax.',
                'uk_short_description' => 'Find the final price after % off discounts, extra promo codes, and optional tax.',
                'category' => 'everyday',
                'category_label' => 'Everyday & Sports',
                'badge' => 'New',
                'icon' => 'tag',
                'keywords' => ['discount calculator', 'sales tax', 'percent off', 'sale price', 'coupon', 'Black Friday', 'savings'],
                'related' => ['vat-gst-calculator', 'percentage-calculator', 'tip-calculator', 'auto-loan-calculator'],
                'content' => [
                    'intro' => 'Stacked discounts and sales tax make checkout prices confusing. A "20% off plus extra 10% off" isn\'t 30% off—it\'s 28%. This calculator shows the real final price: enter the original price, apply the sale discount, add any stacked coupon, then add your local sales tax. Works for US/Canada sales tax; leave tax at 0% for UK where VAT is already in the shelf price.',
                    'how_to_use' => [
                        'Enter the original/sticker price.',
                        'Pick a discount preset (10/15/20/25/30/50%) or enter custom.',
                        'Add an extra coupon % for stacked promos (applied sequentially, not added).',
                        'Enter your sales tax % (8.25% Texas, 13% HST Ontario; 0% for UK VAT-inclusive prices).',
                        'See savings, discounted subtotal, tax, and final price.',
                    ],
                    'formula_title' => 'Stacked Discount & Sales Tax Formula',
                    'formula' => 'Sale = Price × (1 − d1) × (1 − d2)  |  Final = Sale × (1 + tax)',
                    'formula_notes' => 'Stacked discounts multiply, not add: 20% then 10% = 1 − (0.80 × 0.90) = 28% off, not 30%. Sales tax applies to discounted subtotal in most US states/Canadian provinces.',
                    'example_title' => 'Worked Example: $150 Jacket, 25% Off + 8.25% Tax',
                    'example' => '25% off: save $37.50 → $112.50 sale. 8.25% tax = $9.28. Final = $121.78. Extra 10% coupon on sale: $112.50 × 0.90 = $101.25 (effective 32.5% off original). UK: leave tax at 0%—shelf prices include 20% VAT.',
                    'tips' => [
                        'Stacked coupons apply to the reduced price, not the original—never just add the percentages.',
                        'Store sales/coupons: tax on discounted price. Manufacturer rebates: sometimes taxed on original (varies by state).',
                        'UK retail prices include 20% VAT—set tax to 0% unless you\'re quoting B2B net prices.',
                        'Black Friday "50% off" often excludes clearance or applies to inflated "original" prices.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'Why isn\'t 20% off plus 10% off equal to 30% off?',
                            'answer' => 'The second coupon applies to the already-reduced price. $100 → 20% off = $80. 10% off $80 = $8. Final $72 = 28% total discount, not 30%.',
                        ],
                        [
                            'question' => 'Is US sales tax calculated before or after store discounts?',
                            'answer' => 'After. For store sales and retailer coupons, tax is on the discounted final selling price. Manufacturer rebates may differ by state.',
                        ],
                        [
                            'question' => 'Should UK shoppers enter 20% VAT here?',
                            'answer' => 'No. UK shelf prices already include 20% VAT. Leave tax at 0% unless you\'re calculating a B2B net quote.',
                        ],
                        [
                            'question' => 'What if I have three stacked coupons?',
                            'answer' => 'Apply them sequentially: Price × (1−d1) × (1−d2) × (1−d3). This calculator handles two; for three, apply the first two, then use the result as the new price with the third.',
                        ],
                        [
                            'question' => 'Does this work for "buy one get one" deals?',
                            'answer' => 'Not directly. BOGO is effectively 50% off the second item. For two identical items, it\'s 25% off total. Use custom discount for complex promos.',
                        ],
                    ],
                ],
            ],

            // 16. Freelance Tax Estimator (US 1099 / UK Self-Employed)
            [
                'slug' => 'freelance-tax-estimator',
                'component' => 'FreelanceTaxCalculator',
                'name' => 'Freelance Tax Estimator',
                'h1' => 'Freelance Tax Estimator (US 1099 & UK Self-Employed)',
                'uk_h1' => 'UK Self-Employed Tax Calculator — Income Tax & NICs (£)',
                'meta_title' => 'Freelance Tax Estimator (2026) — US 1099 & UK Self-Employed Tax Calculator | SmartCalcTech',
                'uk_meta_title' => 'UK Self-Employed Tax Calculator 2026/27 — Income Tax & National Insurance | SmartCalcTech',
                'meta_description' => 'Estimate your 2026 tax bill as a US freelancer (1099) or UK sole trader. Covers federal/state income tax, self-employment tax, NICs, and personal allowance.',
                'uk_meta_description' => 'Free UK self-employed tax calculator for 2026/27. Estimate Income Tax, Class 2 & Class 4 NICs, and take-home pay for sole traders.',
                'short_description' => 'Estimate 2026 tax liability for US freelancers (1099) and UK sole traders including self-employment tax and NICs.',
                'uk_short_description' => 'Calculate UK sole trader Income Tax and National Insurance for 2026/27 tax year.',
                'category' => 'freelance',
                'category_label' => 'Freelance & Tax',
                'badge' => 'New',
                'icon' => 'calculator',
                'keywords' => ['freelance tax', 'self-employed tax', '1099 tax', 'sole trader', 'income tax', 'national insurance', 'self-employment tax', 'quarterly tax'],
                'related' => ['stripe-fee-calculator', 'vat-gst-calculator', 'hourly-to-salary-calculator', 'percentage-calculator'],
                'content' => [
                    'intro' => 'Freelancers and sole traders are both the employer and the employee for tax purposes. In the US, 1099 contractors pay the full 15.3% self-employment tax (Social Security + Medicare) plus federal and state income taxes. In the UK, sole traders pay Income Tax above the Personal Allowance plus Class 2 and Class 4 National Insurance. This estimator models both with 2026/27 rates so you can plan quarterly payments and avoid year-end surprises. No data leaves your browser.',
                    'how_to_use' => [
                        'Pick jurisdiction: US (1099) or UK (Self-Employed/Sole Trader).',
                        'Enter annual gross revenue (total client billings before expenses).',
                        'Enter annual business expenses (software, home office, travel, equipment, professional services).',
                        'US: optionally pick state (for state tax estimate) and filing status.',
                        'UK: 2026/27 rates auto-applied—Personal Allowance £12,570, Basic 20% to £50,270, Higher 40% to £125,140, Additional 45% above. Class 4 NICs: 6% (£12,570–£50,270), 2% above. Class 2: £3.45/week if profits > £12,570.',
                        'Review taxable profit, total tax, effective rate, and quarterly breakdown.',
                    ],
                    'formula_title' => 'US & UK Self-Employed Tax Formulas (2026)',
                    'formula' => 'US: Taxable Profit = Revenue − Expenses | SE Tax = Profit × 0.9235 × 0.153 | Fed Tax = brackets | State Tax = rate × Profit | UK: Taxable Profit = Revenue − Expenses | Income Tax = brackets(Profit − PA) | Class 4 NICs = 6% (£12,570–£50,270) + 2% (>£50,270) | Class 2 NICs = £3.45/week if Profit > £12,570',
                    'formula_notes' => 'US SE tax on 92.35% of net earnings (employer-equivalent portion). 15.3% = 12.4% SS (capped at $168,600) + 2.9% Medicare (no cap, +0.9% >$200k single/$250k married). Fed brackets 2024/25: 10/12/22/24/32/35/37%. UK rates above; Scottish taxpayers have different bands.',
                    'example_title' => 'Worked Example: US $120k Revenue vs UK £80k Revenue',
                    'example' => 'US: $120k revenue − $20k expenses = $100k profit. SE tax = $100k × 0.9235 × 0.153 = $14,129. Fed tax (single) ≈ $17,053. Total fed ≈ $31,182 (26.0% effective). UK: £80k − £10k = £70k profit. PA £12,570 → taxable £57,430. Income Tax = £37,700×20% + £19,730×40% = £15,432. Class 4 NICs = £37,700×6% + £19,730×2% = £2,657. Class 2 = £179. Total UK ≈ £18,268 (26.1% effective).',
                    'tips' => [
                        'US: If you\'ll owe $1,000+ after withholding, IRS requires quarterly estimated payments (Apr 15, Jun 15, Sep 15, Jan 15).',
                        'Deduct "wholly and exclusively" business expenses: software, home office (simplified or actual), equipment, insurance, accounting, marketing, travel, training.',
                        'UK Personal Allowance tapers: for every £2 over £100k, lose £1 PA. At £125,140+, PA = £0 (effective 60% marginal rate on £100k–£125k).',
                        'This tool doesn\'t handle VAT registration (mandatory at £90k UK turnover). Use our VAT calculator for that.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'Do I need to pay quarterly estimated taxes in the US?',
                            'answer' => 'Yes. If you expect to owe $1,000+ in federal tax after withholding, IRS requires quarterly payments (Apr 15, Jun 15, Sep 15, Jan 15). Underpayment triggers penalties. Use the quarterly breakdown to set aside the right amount.',
                        ],
                        [
                            'question' => 'What expenses can I deduct as a freelancer/sole trader?',
                            'answer' => 'Any expense "wholly and exclusively" for business: software subscriptions, home office (simplified $5/sq ft up to 300 sq ft or actual method), equipment, professional indemnity insurance, accounting fees, marketing, travel, training. Keep receipts 6 years (UK) / 3+ years (US).',
                        ],
                        [
                            'question' => 'How does the UK Personal Allowance taper work?',
                            'answer' => 'For every £2 of adjusted net income above £100,000, your Personal Allowance reduces by £1. At £125,140+ income, the allowance is zero, creating an effective 60% marginal rate on the £100k–£125k band.',
                        ],
                        [
                            'question' => 'Does this handle VAT registration thresholds?',
                            'answer' => 'No. This estimates Income Tax and NICs only. UK VAT registration is mandatory at £90,000 turnover (2024/25). Use our VAT/GST Calculator for VAT-specific calculations.',
                        ],
                        [
                            'question' => 'What about the US Qualified Business Income (QBI) deduction?',
                            'answer' => 'This simplified estimator doesn\'t model the 20% QBI deduction for pass-through entities. It can reduce effective tax significantly for eligible freelancers—consult a tax pro for precise planning.',
                        ],
                    ],
                ],
            ],

            // 17. UK Stamp Duty Land Tax (SDLT) Calculator
            [
                'slug' => 'stamp-duty-calculator',
                'component' => 'StampDutyCalculator',
                'name' => 'UK Stamp Duty Calculator',
                'h1' => 'UK Stamp Duty Land Tax (SDLT) Calculator',
                'uk_h1' => 'UK Stamp Duty Land Tax (SDLT) Calculator (£)',
                'meta_title' => 'UK Stamp Duty Calculator 2026 — SDLT Rates, First-Time Buyer & Second Home | SmartCalcTech',
                'uk_meta_title' => 'UK Stamp Duty Calculator 2026 — SDLT, First-Time Buyer Relief & Additional Property | SmartCalcTech',
                'meta_description' => 'Calculate UK Stamp Duty Land Tax (SDLT) for 2026. Supports residential, first-time buyer relief, additional property surcharge (3%), and non-resident surcharge (2%).',
                'uk_meta_description' => 'Free UK SDLT calculator with 2026 rates. Calculate stamp duty for home movers, first-time buyers (up to £425k relief), buy-to-let/second homes (+3%), and non-UK residents (+2%).',
                'short_description' => 'Calculate UK SDLT with 2026 rates, first-time buyer relief, second home surcharge, and non-resident surcharge.',
                'uk_short_description' => 'Calculate Stamp Duty Land Tax for residential purchases with all 2026 reliefs and surcharges.',
                'category' => 'finance',
                'category_label' => 'Finance & Mortgage',
                'badge' => 'UK Essential',
                'icon' => 'home',
                'keywords' => ['stamp duty', 'SDLT', 'land tax', 'first-time buyer', 'second home', 'buy-to-let', 'property tax', 'UK property'],
                'related' => ['mortgage-calculator', 'auto-loan-calculator', 'vat-gst-calculator', 'percentage-calculator'],
                'content' => [
                    'intro' => 'Stamp Duty Land Tax (SDLT) is the lump-sum tax on property purchases in England and Northern Ireland above certain thresholds. (Scotland uses LBTT, Wales uses LTT—this calculator is SDLT only.) 2026 standard residential bands: 0% to £250k; 5% £250k–£925k; 10% £925k–£1.5M; 12% above £1.5M. First-time buyers: 0% to £425k, 5% £425k–£625k (no relief above £625k). Additional property (buy-to-let/second home): +3% on each band. Non-UK resident: +2%. All surcharges stack.',
                    'how_to_use' => [
                        'Enter the purchase price in GBP.',
                        'Select buyer type: Home Mover (standard), First-Time Buyer, or Additional Property.',
                        'Toggle Non-UK Resident if buyer hasn\'t been in UK 183+ days in prior 12 months.',
                        'See band-by-band breakdown and total SDLT payable.',
                        'Use effective rate to compare total tax as % of purchase price.',
                    ],
                    'formula_title' => 'SDLT Band Calculation (2026 Rates)',
                    'formula' => 'Total SDLT = Σ[(min(Price, Band Upper) − Band Lower) × Band Rate] + (Additional Property? 3% × Price : 0) + (Non-UK Resident? 2% × Price : 0)',
                    'formula_notes' => 'Standard: £0–£250k 0%; £250k–£925k 5%; £925k–£1.5M 10%; >£1.5M 12%. FTB: £0–£425k 0%; £425k–£625k 5%; >£625k reverts to standard. Additional property: +3% on full price (each band). Non-resident: +2% on full price. Both stack (up to +5%).',
                    'example_title' => 'Worked Example: £600k Home Mover vs FTB vs Buy-to-Let',
                    'example' => 'Home Mover £600k: £0–£250k @ 0% = £0; £250k–£600k @ 5% = £17,500. Total £17,500 (2.9% effective). FTB £600k: £0–£425k @ 0% = £0; £425k–£600k @ 5% = £8,750. Total £8,750 (1.5% effective) — saves £8,750. Additional Property: Standard £17,500 + 3% surcharge (£18,000) = £35,500 (5.9%). Non-UK Additional: £35,500 + 2% (£12,000) = £47,500 (7.9%).',
                    'tips' => [
                        'FTB relief requires ALL purchasers to have never owned property anywhere (including inherited).',
                        'Additional property surcharge triggers if you own ANY residential property worldwide.',
                        'Non-resident = not present in UK 183+ days in prior 12 months (statutory residence test).',
                        'Sell previous main residence within 36 months → claim 3% surcharge refund from HMRC (not automatic).',
                    ],
                    'faqs' => [
                        [
                            'question' => 'Does this work for Scotland or Wales?',
                            'answer' => 'No. Scotland uses LBTT (different bands/rates). Wales uses LTT. This is England/Northern Ireland SDLT only.',
                        ],
                        [
                            'question' => 'What counts as a "first-time buyer" for SDLT relief?',
                            'answer' => 'Never owned residential property anywhere in the world (including inherited). If buying jointly, all purchasers must qualify. Relief only up to £625k purchase price; above that, standard rates on full amount.',
                        ],
                        [
                            'question' => 'When is the 3% additional property surcharge triggered?',
                            'answer' => 'When buying a second residential property (buy-to-let, holiday home, helping family) and you already own one+ residential properties anywhere. Surcharge is 3% on the full purchase price, not just above a threshold.',
                        ],
                        [
                            'question' => 'Can I claim a refund of the 3% surcharge if I sell my old main residence?',
                            'answer' => 'Yes. If you sell your previous main residence within 36 months of buying the new one, you can apply to HMRC for a refund. Not automatic—you must submit a claim.',
                        ],
                        [
                            'question' => 'What if I\'m buying through a limited company?',
                            'answer' => 'Corporate buyers always pay the 3% additional property surcharge (even on first purchase) plus the standard rates. No FTB relief available.',
                        ],
                    ],
                ],
            ],

            // 18. Mortgage Overpayment / Early Payoff Calculator
            [
                'slug' => 'mortgage-overpayment-calculator',
                'component' => 'MortgageOverpaymentCalculator',
                'name' => 'Mortgage Overpayment Calculator',
                'h1' => 'Mortgage Overpayment & Early Payoff Calculator (US & UK)',
                'uk_h1' => 'Mortgage Overpayment Calculator — Early Payoff & Interest Saved (£)',
                'meta_title' => 'Mortgage Overpayment Calculator — Extra Payments, Interest Saved & Payoff Date | SmartCalcTech',
                'uk_meta_title' => 'UK Mortgage Overpayment Calculator — Lump Sum & Monthly Extra Payments (£) | SmartCalcTech',
                'meta_description' => 'Calculate how extra mortgage payments reduce your term and save interest. Supports one-time lump sums, recurring monthly overpayments, and annual overpayments in USD ($) and GBP (£).',
                'uk_meta_description' => 'Free UK mortgage overpayment calculator. See how lump sums or regular extra payments shorten your mortgage term and reduce total interest in GBP (£).',
                'short_description' => 'See how extra mortgage payments (lump sum or monthly) reduce your loan term and save thousands in interest.',
                'uk_short_description' => 'Calculate interest saved and months shaved off your UK mortgage with extra payments.',
                'category' => 'finance',
                'category_label' => 'Finance & Mortgage',
                'badge' => 'High Impact',
                'icon' => 'trending-down',
                'keywords' => ['mortgage overpayment', 'early payoff', 'extra payment', 'lump sum', 'interest saved', 'mortgage freedom', 'overpay mortgage'],
                'related' => ['mortgage-calculator', 'loan-payment-calculator', 'compound-interest-calculator', 'auto-loan-calculator'],
                'content' => [
                    'intro' => 'Overpaying your mortgage is one of the highest-return, risk-free financial moves available. Every extra dollar or pound goes straight to principal, eliminating decades of compound interest. This calculator models one-time lump sums (bonus, inheritance, tax refund), recurring monthly overpayments, and annual overpayments—showing your new payoff date, months saved, and total interest saved. Works for US 30-year fixed and UK 25-year repayment mortgages with USD/GBP toggle.',
                    'how_to_use' => [
                        'Enter original loan amount, interest rate, and original term.',
                        'Enter current remaining balance and remaining term (or leave blank to calculate from original).',
                        'Add one-time lump sum overpayment with the month it\'ll be applied.',
                        'Add recurring monthly overpayment starting from a selected month.',
                        'Optionally add an annual overpayment (e.g., each January).',
                        'Compare original vs. overpayment schedule: new payoff date, months saved, interest saved.',
                    ],
                    'formula_title' => 'Mortgage Amortization with Overpayments',
                    'formula' => 'New Balanceₜ = max(0, Balanceₜ₋₁ × (1 + r) − RegularPayment − Overpaymentₜ) | Interest Saved = Σ Original_Interest − Σ New_Interest | Months Saved = Original_Term_Months − New_Term_Months',
                    'formula_notes' => 'Monthly interest accrues on remaining balance at r = APR÷12÷100. Regular payment covers interest first, then principal. Overpayments apply entirely to principal immediately after regular payment. Loop continues until balance = 0. UK fixed deals often allow 10%/year penalty-free—check your ERC terms.',
                    'example_title' => 'Worked Example: $300k US Mortgage at 6.5% with $200/mo Extra',
                    'example' => 'Original: $300k at 6.5% over 30 years → P&I = $1,896.20/mo. Total interest = $382,632. With $200/mo extra from month 1: payoff = 22y 11m (85 months early). Total interest = $267,841. Saved = $114,791. UK: £250k at 4.75% over 25 years → £1,418/mo. £150/mo extra: payoff 19y 2m (69 months early), saving ~£48k. One-time £20k lump sum at year 5 saves ~£32k and cuts 4 years.',
                    'tips' => [
                        'US mortgages rarely have prepayment penalties. UK fixed deals typically allow 10%/year without ERCs.',
                        'If mortgage rate > expected investment return (after tax/risk), overpaying wins mathematically.',
                        'Psychologically, many prefer guaranteed debt freedom. Balanced approach: overpay to clear by retirement, still invest.',
                        'Offset mortgages link savings to mortgage balance—roughly model by treating offset savings as lump sum at start.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'Are there penalties for overpaying my mortgage?',
                            'answer' => 'Most US mortgages have no prepayment penalty. UK fixed-rate deals usually allow 10% of outstanding balance/year without Early Repayment Charges (ERCs). Exceeding that can trigger 1–5% fees. Check your mortgage offer.',
                        ],
                        [
                            'question' => 'Should I overpay my mortgage or invest the money?',
                            'answer' => 'If your mortgage rate exceeds your expected investment return (after tax and risk), overpaying wins mathematically. Many prefer the guaranteed return and debt freedom. Balanced: overpay enough to clear by retirement, keep investing for growth.',
                        ],
                        [
                            'question' => 'Does the calculator account for Early Repayment Charges (ERCs)?',
                            'answer' => 'No—it assumes penalty-free overpayments. If your deal has ERCs, subtract the estimated charge from "Interest Saved" for net benefit. Most UK fixed deals allow 10%/year penalty-free.',
                        ],
                        [
                            'question' => 'Can I model an offset mortgage with this?',
                            'answer' => 'Not directly. Offset mortgages link savings to mortgage so you only pay interest on the difference. For a rough estimate, treat your offset savings as a lump-sum overpayment applied at the start.',
                        ],
                        [
                            'question' => 'What if I make a large lump sum mid-year?',
                            'answer' => 'Enter it as a one-time lump sum with the specific month. The calculator applies it immediately after that month\'s regular payment and recalculates the schedule from there.',
                        ],
                    ],
                ],
            ],

            // 19. AI Token & API Cost Calculator
            [
                'slug' => 'ai-token-cost-calculator',
                'component' => 'AiTokenCostCalculator',
                'name' => 'AI Token Cost Calculator',
                'h1' => 'AI Token & API Cost Calculator (OpenAI, Anthropic, Google, etc.)',
                'uk_h1' => 'AI Token & API Cost Calculator (OpenAI, Anthropic, Google, etc.)',
                'meta_title' => 'AI Token Cost Calculator 2026 — OpenAI, Anthropic, Google, Mistral Pricing | SmartCalcTech',
                'uk_meta_title' => 'AI Token Cost Calculator 2026 — Estimate LLM API Costs in USD/GBP | SmartCalcTech',
                'meta_description' => 'Estimate LLM API costs for OpenAI (GPT-4o, GPT-4o-mini), Anthropic (Claude 3.5 Sonnet/Haiku), Google (Gemini 1.5 Pro/Flash), and Mistral. Calculate input/output token costs, cached tokens, and batch discounts.',
                'uk_meta_description' => 'Free AI token cost calculator for developers. Compare 2026 pricing across OpenAI, Anthropic, Google, Mistral, and custom models. Supports USD ($) and GBP (£) with cached token and batch discounts.',
                'short_description' => 'Calculate API costs for GPT-4o, Claude 3.5, Gemini 1.5, and other LLMs. Compare input/output token pricing with cached/batch discounts.',
                'uk_short_description' => 'Estimate LLM API costs across major providers with 2026 pricing in USD and GBP.',
                'category' => 'everyday',
                'category_label' => 'Everyday & Sports',
                'badge' => 'New',
                'icon' => 'cpu',
                'keywords' => ['AI token cost', 'LLM pricing', 'OpenAI pricing', 'Anthropic pricing', 'Claude pricing', 'Gemini pricing', 'GPT-4o cost', 'token calculator', 'API cost'],
                'related' => ['percentage-calculator', 'compound-interest-calculator', 'hourly-to-salary-calculator', 'freelance-tax-estimator'],
                'content' => [
                    'intro' => 'As AI features become standard in apps and internal tools, estimating LLM API costs is critical for budgeting. Token pricing varies wildly: GPT-4o $2.50/$10 per 1M tokens; GPT-4o-mini $0.15/$0.60; Claude 3.5 Sonnet $3/$15; Gemini 1.5 Flash $0.075/$0.30. Many providers offer 50–75% discounts on cached prompt tokens and 50% on batch/async processing. This calculator lets you compare models side-by-side, model cached vs fresh tokens, and project monthly costs at scale. Prices change frequently—verify on provider pages before committing.',
                    'how_to_use' => [
                        'Select a provider/model preset (GPT-4o, GPT-4o-mini, Claude 3.5 Sonnet/Haiku, Gemini 1.5 Pro/Flash, Mistral Large/Small, or Custom).',
                        'Enter estimated monthly input tokens (sent to model) and output tokens (generated by model).',
                        'Enable cached prompt % (e.g., 50% for repeated system prompts) and batch discount % (50% for OpenAI/Anthropic batch APIs).',
                        'Toggle USD/GBP — GBP uses configurable USD/GBP rate (default 0.79).',
                        'Review monthly breakdown: input, output, cached savings, batch savings, total.',
                        'Use "Compare Models" to see all providers for your token volumes.',
                    ],
                    'formula_title' => 'LLM API Cost Formula (2026 Pricing)',
                    'formula' => 'Input Cost = (Input Tokens ÷ 1M) × Input Price × (1 − Cached% × Cached Discount) | Output Cost = (Output Tokens ÷ 1M) × Output Price × (1 − Batch Discount) | Total = Input Cost + Output Cost',
                    'formula_notes' => '2026 reference prices per 1M: GPT-4o $2.50/$10; GPT-4o-mini $0.15/$0.60; GPT-4-turbo $10/$30; Claude 3.5 Sonnet $3/$15; Claude 3.5 Haiku $0.25/$1.25; Claude 3 Opus $15/$75; Gemini 1.5 Pro $1.25/$5; Gemini 1.5 Flash $0.075/$0.30; Mistral Large 2 $2/$6; Mistral Small $0.20/$0.60. Cached discount: OpenAI 50%, Anthropic 90% (cache write), Google 75%. Batch discount: OpenAI 50%, Anthropic 50%.',
                    'example_title' => 'Worked Example: Chat App with 10M Input / 2M Output Tokens/Month',
                    'example' => 'GPT-4o-mini ($0.15/$0.60): Input 10×$0.15=$1.50; Output 2×$0.60=$1.20; Total $2.70/mo. GPT-4o ($2.50/$10): Input $25; Output $20; Total $45/mo. 50% cached on GPT-4o: Input $12.50; Total $32.50 (28% savings). Claude 3.5 Haiku ($0.25/$1.25): $5.00/mo. At £/$ 0.79: GPT-4o-mini ~£2.13/mo vs GPT-4o ~£35.55/mo.',
                    'tips' => [
                        '1 token ≈ 0.75 English words ≈ 4 chars. Typical chat message: 50–200 tokens.',
                        'Use provider tokenizers (tiktoken for OpenAI) on actual prompts for precise counts.',
                        'Batch APIs (50% off) suit bulk classification, summarization, embeddings—not real-time chat.',
                        'Cached prompts save big on repeated system instructions/RAG context. OpenAI 50%, Anthropic 90% (write), Google 75%.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'How accurate are these prices?',
                            'answer' => 'Based on publicly announced 2026 rates. They can change without notice (e.g., OpenAI dropped GPT-4o prices in Aug 2024). Always verify on the provider\'s official pricing page before budgeting.',
                        ],
                        [
                            'question' => 'What are "cached tokens" and how do they save money?',
                            'answer' => 'Cached tokens reuse a large system prompt across many API calls without paying full price each time. OpenAI caches the prefix and charges 50% for cached input. Anthropic charges 10% for cache writes, 50% for reads. Google offers 75% off cached tokens.',
                        ],
                        [
                            'question' => 'Should I use batch/async APIs for cost savings?',
                            'answer' => 'If your workload tolerates latency (minutes to 24 hours), batch APIs offer 50% off input and output on OpenAI/Anthropic. Ideal for bulk classification, summarization, embedding generation, offline processing. Not suitable for real-time chat.',
                        ],
                        [
                            'question' => 'How do I estimate tokens for my use case?',
                            'answer' => 'Rough rule: 1 token ≈ 0.75 English words ≈ 4 characters. Typical chat message: 50–200 tokens. Use the provider\'s tokenizer (tiktoken for OpenAI) on your actual prompts for precise counts. This calculator accepts raw token counts—pair it with a tokenizer tool.',
                        ],
                        [
                            'question' => 'What\'s the difference between input and output token pricing?',
                            'answer' => 'Input tokens = what you send to the model (prompts, context, RAG docs). Output tokens = what the model generates back. Output is typically 3–5x more expensive because generation is compute-heavy.',
                        ],
                    ],
                ],
            ],

            // 20. No Tax on Tips Calculator (US Federal Deduction, 2025–2028)
            [
                'slug' => 'no-tax-on-tips-calculator',
                'component' => 'NoTaxOnTipsCalculator',
                'name' => 'No Tax on Tips Calculator',
                'h1' => 'No Tax on Tips Calculator (2025–2028 Federal Deduction)',
                'uk_h1' => 'US No Tax on Tips Calculator (2025–2028 Deduction)',
                'meta_title' => 'No Tax on Tips Calculator (2025–2028) — Estimate IRS Tip Deduction & Savings | SmartCalcTech',
                'uk_meta_title' => 'US No Tax on Tips Calculator (2025–2028) — Federal Deduction Estimator | SmartCalcTech',
                'meta_description' => 'Estimate your federal income tax savings under the US No Tax on Tips deduction (2025–2028). Models the $25,000 cap, MAGI phaseout ($150k/$300k), filing status, and FICA rules.',
                'uk_meta_description' => 'Estimate US federal income tax savings under the 2025–2028 No Tax on Tips deduction. Includes the $25,000 cap, MAGI phaseout, and FICA clarification.',
                'short_description' => 'Estimate your US federal tax savings on qualified tips ($25,000 cap, MAGI phaseout, 2025–2028).',
                'uk_short_description' => 'Estimate US federal income tax savings on qualified tip income under 2025–2028 IRS rules.',
                'category' => 'freelance',
                'category_label' => 'Freelance & Tax',
                'badge' => 'New',
                'icon' => 'wallet',
                'keywords' => ['no tax on tips', 'tip tax deduction', 'IRS tip deduction', 'OBBBA', 'qualified tips', '25000 tip deduction', '2025', '2026', 'MAGI phaseout', 'federal tax savings', 'W-2 tips', 'FICA'],
                'related' => ['no-tax-on-overtime-calculator', 'hourly-to-salary-calculator', 'freelance-tax-estimator', 'tip-calculator'],
                'content' => [
                    'intro' => 'This is NOT a restaurant bill tip splitter—it estimates your federal income tax savings under the US "No Tax on Tips" deduction enacted for tax years 2025 through 2028. Eligible workers who receive voluntary, reported tips can deduct up to $25,000 per tax return from federal taxable income. Even though it is nicknamed "no tax on tips," it is a federal income tax deduction only: Social Security and Medicare (FICA) taxes and most state income taxes still apply.',
                    'how_to_use' => [
                        'Choose your filing status (Single / Head of Household, Married Filing Jointly, or Married Filing Separately—note that MFS is ineligible).',
                        'Select whether you are a W-2 employee or self-employed (self-employed deductions cannot exceed net business income).',
                        'Enter your total annual qualified voluntary tips reported on W-2, 1099-NEC/MISC/K, or Form 4137. Do not include mandatory service charges or auto-gratuities.',
                        'Enter your Modified Adjusted Gross Income (MAGI) to apply the IRS phaseout ($150,000 Single / $300,000 Married Filing Jointly).',
                        'Select your marginal federal income tax bracket (10% to 37%) to estimate your annual federal tax savings.',
                        'Review your allowed deduction, phaseout reduction, estimated federal savings, and the FICA/state taxes that still apply.',
                    ],
                    'formula_title' => 'No Tax on Tips Deduction Formula (2025–2028)',
                    'formula' => 'Allowed Deduction = max(0, min(Qualified Tips, $25,000, Self-Employed Net Cap) − Phaseout)  |  Est. Federal Savings = Allowed Deduction × Marginal Rate',
                    'formula_notes' => 'Phaseout reduces the deduction by $100 for each $1,000 (or fraction thereof) of MAGI above $150,000 (Single/HOH) or $300,000 (Married Filing Jointly). The $25,000 cap is per tax return—joint filers share a single $25,000 cap even if both spouses earn tips. Married Filing Separately filers receive $0.',
                    'example_title' => 'Worked Example: Server Earning $18,000 in Reported Tips',
                    'example' => 'A single server with $52,000 total MAGI (including $18,000 in qualified reported tips) is well below the $150,000 phaseout threshold. They can deduct the full $18,000 from federal taxable income. At a 12% marginal federal tax bracket, that saves about $2,160 in federal income tax. However, they still owe 7.65% employee FICA ($1,377) on those tips plus any applicable state income tax.',
                    'tips' => [
                        'Looking to split a restaurant bill? Use our separate Tip & Bill Split Calculator instead.',
                        'Mandatory service charges and automatic large-party gratuities do NOT count as qualified tips—only voluntary customer tips count.',
                        'Unreported cash tips are ineligible. Tips must appear on W-2, 1099-NEC/MISC/K, or Form 4137.',
                        'Married couples must file jointly to claim the deduction, and the $25,000 cap applies per return (not per spouse).',
                    ],
                    'faqs' => [
                        [
                            'question' => 'Is this different from a restaurant bill tip calculator?',
                            'answer' => 'Yes. A bill tip calculator helps diners figure out 15%, 18%, or 20% gratuity at a restaurant. This No Tax on Tips Calculator helps tipped workers estimate their US federal income tax deduction and savings under the 2025–2028 tax law.',
                        ],
                        [
                            'question' => 'Does "No Tax on Tips" eliminate Social Security and Medicare (FICA) taxes?',
                            'answer' => 'No. It is strictly a federal income tax deduction. Employees and self-employed workers still pay FICA (Social Security and Medicare) taxes on all tip income, and state or local income taxes may still apply depending on your state.',
                        ],
                        [
                            'question' => 'What is the maximum deduction and who qualifies?',
                            'answer' => 'Up to $25,000 per tax return for tax years 2025–2028. Only voluntary cash, card, check, or tip-pool gratuities in qualifying IRS occupations qualify. Mandatory service charges and auto-gratuities do not.',
                        ],
                        [
                            'question' => 'How does the MAGI phaseout work?',
                            'answer' => 'The deduction decreases by $100 for every $1,000 (or part thereof) your Modified Adjusted Gross Income exceeds $150,000 (Single/HOH) or $300,000 (Married Filing Jointly). It fully phases out at $400,000 (Single) or $550,000 (MFJ).',
                        ],
                        [
                            'question' => 'Can I claim this if I take the standard deduction?',
                            'answer' => 'Yes. The qualified tips deduction reduces your federal taxable income whether you take the standard deduction or itemize your deductions.',
                        ],
                    ],
                ],
            ],

            // 21. No Tax on Overtime Calculator (US Federal Deduction, 2025–2028)
            [
                'slug' => 'no-tax-on-overtime-calculator',
                'component' => 'NoTaxOnOvertimeCalculator',
                'name' => 'No Tax on Overtime Calculator',
                'h1' => 'No Tax on Overtime Calculator (2025–2028 Federal Deduction)',
                'uk_h1' => 'US No Tax on Overtime Calculator (2025–2028 Deduction)',
                'meta_title' => 'No Tax on Overtime Calculator (2025–2028) — FLSA Premium Deduction & Savings | SmartCalcTech',
                'uk_meta_title' => 'US No Tax on Overtime Calculator (2025–2028) — Federal Deduction Estimator | SmartCalcTech',
                'meta_description' => 'Calculate your US federal income tax savings under the No Tax on Overtime deduction (2025–2028). Computes only the FLSA 0.5x premium, $12,500/$25,000 caps, and MAGI phaseouts.',
                'uk_meta_description' => 'Estimate US federal income tax savings under the 2025–2028 No Tax on Overtime deduction. Includes FLSA premium calculation, caps, and MAGI phaseout.',
                'short_description' => 'Estimate federal tax savings on the FLSA overtime premium ($12,500 / $25,000 cap, 2025–2028).',
                'uk_short_description' => 'Estimate US federal income tax savings on qualified FLSA overtime premium pay (2025–2028).',
                'category' => 'freelance',
                'category_label' => 'Freelance & Tax',
                'badge' => 'New',
                'icon' => 'clock',
                'keywords' => ['no tax on overtime', 'overtime tax deduction', 'IRS overtime deduction', 'FLSA overtime premium', 'time and a half tax', '12500 overtime deduction', '25000 overtime deduction', 'OBBBA', '2025', '2026', 'MAGI phaseout'],
                'related' => ['no-tax-on-tips-calculator', 'hourly-to-salary-calculator', 'freelance-tax-estimator', 'percentage-calculator'],
                'content' => [
                    'intro' => 'Under the US "No Tax on Overtime" federal tax deduction (tax years 2025–2028), eligible W-2 hourly workers can deduct the qualified overtime premium portion of their pay from federal taxable income—up to $12,500 for single filers or $25,000 for married couples filing jointly. Crucially, ONLY the extra "half" in time-and-a-half pay (the 0.5× FLSA premium) qualifies—not your regular hourly wage for those hours. FICA payroll taxes and most state income taxes still apply.',
                    'how_to_use' => [
                        'Pick an input mode: enter your Regular Hourly Rate and Overtime Hours, OR enter your Total 1.5× Overtime Pay / exact W-2 Qualified Overtime Premium.',
                        'Choose your filing status (Single / Head of Household: $12,500 cap; Married Filing Jointly: $25,000 cap; Married Filing Separately is ineligible).',
                        'Enter your Modified Adjusted Gross Income (MAGI) to calculate any phaseout reduction above $150,000 (Single) or $300,000 (MFJ).',
                        'Select your marginal federal income tax bracket (10% to 37%) to estimate annual federal income tax savings.',
                        'Compare your total overtime pay, regular base portion (still taxed), qualified 0.5× premium, allowed deduction, and estimated savings.',
                    ],
                    'formula_title' => 'FLSA Overtime Premium & Deduction Formula (2025–2028)',
                    'formula' => 'Qualified Premium = 0.5 × Regular Rate × Annual OT Hours  (or 1/3 of Total 1.5× OT Pay)  |  Allowed Deduction = max(0, min(Qualified Premium, Cap) − Phaseout)',
                    'formula_notes' => 'Cap is $12,500 (Single / Head of Household) or $25,000 (Married Filing Jointly). Phaseout reduces the deduction by $100 per $1,000 (or fraction thereof) of MAGI above $150,000 (Single/HOH) or $300,000 (MFJ). Deduction reaches $0 at $275,000 (Single) or $550,000 (MFJ).',
                    'example_title' => 'Worked Example: $30/hr Worker Averaging 8 Overtime Hours/Week',
                    'example' => 'At $30/hr regular rate, your 1.5× overtime rate is $45/hr. Working 8 OT hours/week for 50 weeks (400 OT hours) earns $18,000 in total overtime pay. Only the $15/hr FLSA premium portion qualifies: 400 × $15 = $6,000 qualified deduction (the other $12,000 is regular base pay and remains taxable). At a 22% marginal federal tax bracket, that saves about $1,320 in federal income tax. Employee FICA (7.65%) still applies to the full $18,000.',
                    'tips' => [
                        'Double-time or employer-voluntary overtime beyond the FLSA 0.5× requirement generally only qualifies for the federal 0.5× premium portion.',
                        'Exempt salaried employees and 1099 independent contractors generally do not qualify for FLSA overtime.',
                        'Check Box 14 or your employer\'s W-2 reporting statement for your exact qualified overtime premium amount.',
                        'Pair this with our Hourly to Salary Calculator to estimate your total annual gross pay.',
                    ],
                    'faqs' => [
                        [
                            'question' => 'Is ALL of my overtime pay tax-free?',
                            'answer' => 'No. Only the FLSA overtime premium—the extra "half" in time-and-a-half pay (1/3 of total 1.5× overtime pay)—is deductible. Your regular base hourly rate for those hours is still fully taxed as ordinary income.',
                        ],
                        [
                            'question' => 'What is the maximum annual deduction?',
                            'answer' => '$12,500 per year for Single or Head of Household filers, and $25,000 per year for Married Filing Jointly (combined). Married Filing Separately filers are not eligible.',
                        ],
                        [
                            'question' => 'Do I still pay Social Security, Medicare, and state taxes on overtime?',
                            'answer' => 'Yes. The deduction applies only to federal income tax. FICA payroll taxes (7.65% for employees) and applicable state/local income taxes still apply to 100% of your overtime earnings.',
                        ],
                        [
                            'question' => 'When does the MAGI phaseout start?',
                            'answer' => 'It starts at $150,000 MAGI for Single/HOH filers (phasing out completely at $275,000) and $300,000 MAGI for Married Filing Jointly (phasing out completely at $550,000), reducing by $100 for each $1,000 (or fraction thereof) over the threshold.',
                        ],
                        [
                            'question' => 'How do I calculate the qualified premium if I only know total 1.5× overtime pay?',
                            'answer' => 'Divide your total 1.5× overtime pay by 3. For example, if you earned $15,000 in total time-and-a-half overtime pay, $10,000 is your regular base pay and $5,000 is the qualified overtime premium.',
                        ],
                    ],
                ],
            ],
        ];
    }
}