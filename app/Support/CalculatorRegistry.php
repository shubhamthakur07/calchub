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
                    'intro' => 'Buying a home is typically the largest financial commitment you will ever make, whether you are purchasing a property in the United States with a 30-year fixed-rate mortgage or securing a 25-year repayment mortgage in the United Kingdom. Our Mortgage Calculator gives you an instant, privacy-first breakdown of your estimated monthly payment, total interest paid over the life of the loan, and year-by-year amortization schedule—without requiring sign-ups or sending your financial numbers to any server.',
                    'how_to_use' => [
                        'Choose your preferred market mode (US or UK) or switch currency at the top of the page to match your local format.',
                        'Enter the Home Price (property value) and set your Down Payment / Deposit either as a dollar/pound amount or as a percentage.',
                        'Adjust the Loan Term in years (common terms are 15 or 30 years in the US, and 25 or 30 years in the UK) and your quoted annual Interest Rate (%).',
                        'Optionally include annual Property Tax and Homeowners Insurance to view your full estimated monthly housing cost (often called PITI in the US).',
                        'Review the donut chart and amortization schedule below to see how each year shifts more of your payment toward building home equity rather than paying interest.',
                    ],
                    'formula_title' => 'Standard Fixed-Rate Mortgage Formula',
                    'formula' => 'M = P × [ r(1 + r)^n ] / [ (1 + r)^n − 1 ]',
                    'formula_notes' => 'Where M is the monthly principal and interest payment, P is the principal loan amount (Home Price minus Down Payment), r is the monthly interest rate (annual APR divided by 12 and 100), and n is the total number of monthly payments (loan term in years × 12). If property tax and insurance are entered, 1/12th of each annual amount is added to M.',
                    'example_title' => 'Worked Example: $350,000 US Home Purchase',
                    'example' => 'Suppose you buy a home in the United States for $350,000 with a 20% down payment ($70,000), leaving a principal mortgage of $280,000. On a 30-year fixed-rate mortgage at 6.50% annual interest, your monthly rate r is 0.065 / 12 = 0.0054167 across n = 360 payments. Your monthly principal and interest payment is approximately $1,769.79. If annual property tax is $3,500 ($291.67/month) and home insurance is $1,200 ($100.00/month), your total estimated monthly outlay is $2,161.46. Over 30 years, total interest paid equals roughly $357,124. On the UK side, borrowing £225,000 on a £250,000 property (10% deposit) over 25 years at 4.75% results in a monthly repayment of roughly £1,282.77 before buildings insurance or council tax.',
                    'faqs' => [
                        [
                            'question' => 'How much deposit or down payment do I need for a mortgage?',
                            'answer' => 'In the US, conventional loans often accept 3% to 5% down, though putting down 20% avoids Private Mortgage Insurance (PMI). In the UK, first-time buyers typically need at least a 5% to 10% deposit, while larger deposits (15%–25%+) unlock lower loan-to-value (LTV) interest rates.',
                        ],
                        [
                            'question' => 'Why is my interest share so high in the early years of a mortgage?',
                            'answer' => 'With a standard amortizing mortgage, monthly interest is calculated on your remaining loan balance. Early on, the balance is at its highest, so most of your payment covers interest. As the principal declines, a progressively larger fraction of each monthly payment reduces the debt.',
                        ],
                        [
                            'question' => 'Does this calculator include stamp duty or closing costs?',
                            'answer' => 'No. It focuses on ongoing monthly repayments (principal, interest, optional property tax, and insurance). Remember to budget separately for UK Stamp Duty Land Tax (SDLT) or US closing costs, attorney fees, and inspection fees.',
                        ],
                        [
                            'question' => 'Is it better to choose a 15-year or 30-year mortgage term?',
                            'answer' => 'A shorter term like 15 or 20 years has higher monthly payments but dramatically lowers total interest paid and often comes with a slightly lower interest rate. A 30-year term keeps monthly cash flow manageable and gives you flexibility to overpay later.',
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
                    'intro' => 'Compound interest is the engine behind long-term wealth building in retirement accounts such as a US 401(k) or Roth IRA, and UK tax-advantaged accounts like a Stocks & Shares ISA or SIPP. Instead of earning returns solely on your original deposit, compounding generates returns on both your principal and previously accumulated gains. Our calculator projects your ending balance, total contributions, and earned interest—plus a full year-by-year growth schedule.',
                    'how_to_use' => [
                        'Enter your starting Principal (initial investment or current savings balance).',
                        'Add a recurring Contribution amount and select whether you contribute monthly or annually.',
                        'Set your expected Annual Interest Rate (%) and select how often interest compounds (Daily, Monthly, Quarterly, or Annually).',
                        'Slide the Investment Horizon (Years) to observe how additional time accelerates compounding.',
                        'Switch between USD ($), GBP (£), AUD, EUR, or INR anytime using the top navigation bar without losing your inputs.',
                    ],
                    'formula_title' => 'Compound Interest with Regular Contributions',
                    'formula' => 'A = P(1 + r/n)^(nt) + PMT × [ ((1 + r/n)^(nt) − 1) / (r/n) ]',
                    'formula_notes' => 'Here, A is the future value, P is the starting principal, r is the annual nominal interest rate (as a decimal), n is the number of compounding periods per year, t is the duration in years, and PMT is the equivalent periodic contribution made at the end of each compounding period.',
                    'example_title' => 'Worked Example: US 401(k) / UK ISA Growth',
                    'example' => 'Imagine starting with $10,000 in a diversified index fund (or a US 401(k) rollover) and contributing $500 every month for 20 years at a 7% annual return compounded monthly. Your total out-of-pocket contributions equal $130,000 ($10,000 initial + $120,000 monthly deposits). Because of compounding, your ending balance grows to approximately $300,851—meaning over $170,851 comes purely from investment growth. Similarly, a UK saver investing £500 per month into a Stocks & Shares ISA at 6% over 15 years accumulates over £145,000 on £90,000 contributed.',
                    'faqs' => [
                        [
                            'question' => 'What is the difference between simple interest and compound interest?',
                            'answer' => 'Simple interest is earned only on the original principal amount each year. Compound interest earns returns on both your principal and previously accrued interest, creating exponential growth over long time horizons.',
                        ],
                        [
                            'question' => 'How much difference does compounding frequency make?',
                            'answer' => 'More frequent compounding (monthly or daily vs annually) produces a slightly higher effective annual yield (APY/AER). However, at typical savings rates, your contribution amount and time invested have a much larger impact than compounding frequency alone.',
                        ],
                        [
                            'question' => 'Does this account for inflation or taxes?',
                            'answer' => 'This tool displays nominal future values before tax or inflation. To model real purchasing power, subtract your expected inflation rate (for example, 2.5% to 3%) from your annual return rate.',
                        ],
                        [
                            'question' => 'What is a realistic annual return rate to enter?',
                            'answer' => 'For high-yield savings accounts, rates typically track central bank benchmarks (often 3%–5%). For long-term diversified stock market index funds, financial planners frequently model 6%–8% nominal annual returns, noting that markets fluctuate year to year.',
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
                    'intro' => 'Whether you are financing a car, consolidating credit card debt with a personal loan, or comparing lender quotes, understanding the true monthly payment and lifetime interest cost is essential before signing an agreement. Our Loan Payment Calculator computes exact fixed-rate repayments in seconds with both year and month tenure options.',
                    'how_to_use' => [
                        'Enter the total Loan Amount you plan to borrow.',
                        'Input the lender\'s quoted annual interest rate (APR %).',
                        'Choose whether to enter the Loan Term in Years or Months, then set your repayment duration.',
                        'Compare the Monthly Payment, Total Interest Payable, and Total Cost to see how shorter terms save money.',
                        'Use the Principal vs. Interest visual breakdown to verify whether the loan fits comfortably within your monthly budget.',
                    ],
                    'formula_title' => 'Amortizing Loan Payment Formula',
                    'formula' => 'Payment = P × [ r(1 + r)^n ] / [ (1 + r)^n − 1 ]',
                    'formula_notes' => 'P is the borrowed principal, r is the monthly interest rate (APR / 12 / 100), and n is the total number of monthly payments. When the interest rate is 0% (such as promotional 0% APR car finance), the monthly payment simplifies directly to P / n.',
                    'example_title' => 'Worked Example: $25,000 Auto Loan at 7.2% APR',
                    'example' => 'Suppose you take out a $25,000 auto loan over 5 years (60 months) at an APR of 7.2%. Your monthly interest rate is 0.072 / 12 = 0.006. Plugging into the formula gives a monthly payment of $497.39. Across 60 months, you repay $29,843.55 in total—meaning $4,843.55 goes to interest. Shortening the term to 3 years (36 months) increases the monthly payment to $774.22, but slashes total interest paid to just $2,871.93, saving you nearly $1,972.',
                    'faqs' => [
                        [
                            'question' => 'What is the difference between interest rate and APR?',
                            'answer' => 'The nominal interest rate is strictly the percentage charged on the principal balance. APR (Annual Percentage Rate) reflects the broader yearly cost of borrowing, typically including mandatory lender origination fees.',
                        ],
                        [
                            'question' => 'How can I reduce the total interest I pay on a loan?',
                            'answer' => 'You can reduce total interest by choosing a shorter loan term, making a larger upfront deposit, improving your credit score to qualify for a lower APR, or making extra principal repayments if your lender charges no early repayment fee.',
                        ],
                        [
                            'question' => 'Does this calculator support 0% APR finance offers?',
                            'answer' => 'Yes. Set the APR to 0% and the calculator accurately divides the loan principal evenly across the selected number of months.',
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
                    'intro' => 'As your career progresses and your salary grows, keeping your monthly investment amount flat leaves significant compounding potential on the table. A Step-Up SIP (Systematic Investment Plan)—also known as escalating monthly contributions in the US and UK—automatically increases your monthly contribution by a fixed percentage each year, aligning your wealth-building pace with your income growth.',
                    'how_to_use' => [
                        'Set your starting Monthly Investment amount (for example, $500 or £400 per month).',
                        'Choose your Annual Step-Up (%)—most investors align this with typical annual pay raises of 5% to 10%.',
                        'Enter your Expected Annual Return (%) based on your asset allocation (e.g., 7%–10% for broad equity index funds).',
                        'Select your Time Period in years to inspect your Total Invested Amount, Estimated Returns, and Final Corpus.',
                        'Compare the step-up result against a flat monthly investment to quantify the extra wealth generated by annual increases.',
                    ],
                    'formula_title' => 'Step-Up Monthly Investment Method',
                    'formula' => 'FV = Σ [ PMT_y × (1 + r_m)^(N − k) ]  where PMT_y = PMT_1 × (1 + s)^(y − 1)',
                    'formula_notes' => 'Each month k in year y invests a stepped-up amount PMT_y that grows by step-up rate s every 12 months. Each monthly installment compounds at the monthly rate r_m = annual_return / 12 / 100 for the remaining months until the end of the total period N (years × 12).',
                    'example_title' => 'Worked Example: Increasing Monthly Contributions by 10% Yearly',
                    'example' => 'Suppose you invest $500 per month starting today at an expected annual return of 8% over 15 years. With no annual increase, you invest $90,000 and end with roughly $173,019. If you add a 10% annual step-up (investing $500/mo in Year 1, $550/mo in Year 2, $605/mo in Year 3, and so on), your total invested amount rises to $190,635, and your final portfolio jumps to approximately $306,422—generating an additional $133,403 in future value simply by channeling a slice of annual raises into investments.',
                    'faqs' => [
                        [
                            'question' => 'Why should I step up my monthly investments every year?',
                            'answer' => 'Annual step-ups protect your savings rate against inflation and harness salary growth automatically. Small yearly increases of 5% to 10% feel painless in your budget yet substantially enlarge your retirement or ISA nest egg.',
                        ],
                        [
                            'question' => 'Is a step-up calculator only for Indian mutual funds?',
                            'answer' => 'No. While the term "SIP" is widely used in India, the exact same strategy applies to US 401(k) auto-escalation features, automated brokerage recurring buys, and UK monthly Stocks & Shares ISA direct debits.',
                        ],
                        [
                            'question' => 'What happens if I set the step-up rate to 0%?',
                            'answer' => 'Setting the annual step-up to 0% turns this into a standard constant monthly investment calculator, making it easy to compare flat vs escalating savings plans side by side.',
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
                    'intro' => 'Whether you run a SaaS product, sell digital goods, or send freelance invoices, Stripe card processing fees quietly eat into your margins on every transaction. Our Stripe Fee Calculator supports standard domestic presets for the United States, United Kingdom, Australia, European Union, and India/International—plus custom percentage and fixed fee inputs—so you always know your exact net payout or the exact amount to bill a client.',
                    'how_to_use' => [
                        'Select your Stripe account country/region (US, UK, Australia, EU, or India/International) to prefill standard card processing rates.',
                        'Choose between Standard mode (enter the Invoice Amount to see fees deducted and Net Payout) or Reverse mode (enter your Desired Payout to calculate how much to charge).',
                        'Optionally enable Custom Fee Rates if you have negotiated volume pricing, international card surcharges, or currency conversion fees.',
                        'Copy the exact breakdown directly into your client quote, invoice, or pricing spreadsheet with one click.',
                    ],
                    'formula_title' => 'Standard & Reverse Stripe Fee Formulas',
                    'formula' => 'Fee = (Amount × p) + F    |    Charge = (Target + F) / (1 − p)',
                    'formula_notes' => 'Where p is the percentage fee as a decimal (for example, 0.029 for 2.9%), F is the fixed transaction fee (e.g., $0.30 in the US or £0.20 in the UK), Amount is the invoice total, and Target is the exact net amount you want deposited into your bank account.',
                    'example_title' => 'Worked Example: Billing a $1,000 US Client Invoice',
                    'example' => 'For a standard domestic US card transaction (2.9% + $0.30), charging a client $1,000 results in a Stripe fee of ($1,000 × 0.029) + $0.30 = $29.30, leaving you with a net payout of $970.70. If you instead want to receive exactly $1,000 net, use the reverse formula: ($1,000 + $0.30) / (1 − 0.029) = $1,030.18. Charging $1,030.18 incurs a fee of $30.18, depositing exactly $1,000.00 into your account. In the UK at 1.5% + £0.20, a £1,000 invoice costs £15.20 in fees.',
                    'faqs' => [
                        [
                            'question' => 'Why is the reverse fee slightly higher than simply adding 2.9%?',
                            'answer' => 'Because Stripe charges its percentage fee on the entire gross amount paid by the customer—including the fee portion itself. Dividing by (1 − p) solves that circular math accurately so you receive the exact target payout.',
                        ],
                        [
                            'question' => 'Do Stripe fees vary for international cards or currency conversion?',
                            'answer' => 'Yes. Stripe typically adds an extra percentage surcharge (commonly +1.5% for international cards and +1%–2% if currency conversion is required). You can add those directly using the custom percentage field.',
                        ],
                        [
                            'question' => 'Does Stripe refund processing fees when you issue a refund?',
                            'answer' => 'In most regions, including the US and UK, Stripe does not return the original processing fee when you refund a customer payment. Keeping track of fees helps you price refunds accurately.',
                        ],
                        [
                            'question' => 'Is it legal to pass Stripe processing fees on to clients?',
                            'answer' => 'Rules vary by jurisdiction (for example, credit card surcharging is banned or restricted in certain US states, the UK consumer market, and parts of the EU). For B2B freelance work, many professionals simply build the estimated fee into their quoted invoice rate.',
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
                    'intro' => 'Adding or stripping out Value Added Tax (VAT) or Goods and Services Tax (GST) is one of the most frequent daily tasks for business owners, accountants, bookkeepers, and freelancers. Our VAT & GST Calculator provides one-click presets for UK VAT (20% standard and 5% reduced), Australia GST (10%), India GST slabs (5%, 12%, 18%, 28%), plus a custom rate input for EU VAT or local sales tax.',
                    'how_to_use' => [
                        'Choose Add Tax (Net → Gross) if you have a price excluding tax and need the final invoice total, or Remove Tax (Gross → Net) if you want to extract the tax from a tax-inclusive receipt.',
                        'Click a quick preset button for UK VAT, Australia GST, or India GST, or type any custom percentage rate.',
                        'Enter your Net or Gross amount—the Net Price, Tax Amount, and Gross Total update instantaneously.',
                        'Click Copy Result to paste the exact figures directly into your accounting software or invoice.',
                    ],
                    'formula_title' => 'Adding & Removing VAT / GST Formulas',
                    'formula' => 'Gross = Net × (1 + r)    |    Net = Gross / (1 + r)',
                    'formula_notes' => 'Where r is the tax rate as a decimal (for instance, 0.20 for 20% UK VAT). When removing 20% VAT from a gross price, do not subtract 20% of the gross price—instead divide by 1.20 (which equals 1/6th of the gross amount as tax).',
                    'example_title' => 'Worked Example: UK 20% Standard VAT Calculation',
                    'example' => 'Suppose you are a UK contractor invoicing a client £1,200 excluding VAT (net) at the 20% standard rate. Multiply £1,200 × 0.20 = £240 VAT, giving a gross invoice total of £1,440. Conversely, if a receipt shows a gross total of £1,200 including 20% VAT, the net amount before tax is £1,200 / 1.20 = £1,000, and the VAT portion is £200. For a 10% Australia GST inclusive price of A$110, dividing by 1.10 yields A$100 net and A$10 GST.',
                    'faqs' => [
                        [
                            'question' => 'Why can\'t I just subtract 20% from a VAT-inclusive price?',
                            'answer' => 'Because the 20% VAT was originally calculated on the smaller net price, not the gross total. For example, subtracting 20% from £120 gives £96—which is wrong. Dividing £120 by 1.20 gives the true net price of £100.',
                        ],
                        [
                            'question' => 'What are the current UK VAT rates?',
                            'answer' => 'The UK has three primary VAT rates: Standard rate (20%) for most goods and services, Reduced rate (5%) for items like home energy and child car seats, and Zero rate (0%) for most food, books, and children\'s clothing.',
                        ],
                        [
                            'question' => 'Can I use this calculator for US state sales tax?',
                            'answer' => 'Yes. Select the Custom rate option, enter your combined state and local sales tax rate (for example, 8.25%), and switch your currency to USD ($).',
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
                    'intro' => 'If you sell online products, courses, or services in India—or collect cross-border international card payments using Razorpay—knowing the exact settlement amount after gateway charges and GST on fees helps keep your pricing profitable. This calculator lets you toggle between standard domestic rates (2%), international cards (3%), or custom rates, and switch who absorbs the fee.',
                    'how_to_use' => [
                        'Enter your Order / Base Amount (the default currency works great in INR ₹ or any supported currency).',
                        'Select your Payment Method preset: Standard Domestic (2%), International / Amex (3%), or Custom Rate.',
                        'Keep the 18% GST on Gateway Fee toggle enabled (standard in India) or adjust it to 0% if applicable.',
                        'Switch "Who bears the fee?" between Merchant Absorbs (deducted from settlement) and Customer Pays (grossed up so you receive the full base amount).',
                    ],
                    'formula_title' => 'Razorpay Fee & GST on Fee Formula',
                    'formula' => 'Effective Rate e = r × (1 + g)    |    Customer Pays Gross = Base / (1 − e)',
                    'formula_notes' => 'Where r is the gateway fee rate (e.g., 2% = 0.02), and g is the GST rate applied strictly to the gateway fee (18% = 0.18). Thus the effective fee rate on a 2% domestic transaction is 2% × 1.18 = 2.36%.',
                    'example_title' => 'Worked Example: ₹10,000 Domestic Transaction',
                    'example' => 'On a ₹10,000 order using standard domestic payment (2% fee + 18% GST on the fee), the gateway fee is ₹200 and GST on that fee is ₹36, totaling ₹236 in charges. If the merchant absorbs the fee, the net bank settlement is ₹9,764. If the customer bears the fee, dividing ₹10,000 by (1 − 0.0236) yields a total charge of ₹10,241.70 so that ₹10,000.00 settles cleanly to the merchant.',
                    'faqs' => [
                        [
                            'question' => 'Is GST charged on the full order amount or just the Razorpay fee?',
                            'answer' => 'Razorpay charges 18% GST only on the payment gateway processing fee itself—not on your entire product or service price. You remain responsible for any GST due on your underlying sale.',
                        ],
                        [
                            'question' => 'What is the effective Razorpay fee for international cards?',
                            'answer' => 'At the standard 3% international card rate plus 18% GST on the fee, the effective deduction is 3% × 1.18 = 3.54% of the transaction value.',
                        ],
                        [
                            'question' => 'Can I customize the rate for negotiated enterprise plans?',
                            'answer' => 'Yes. Select the Custom Rate option to enter any percentage fee and fixed fee negotiated with your payment provider.',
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
                'related' => ['percentage-calculator', 'mortgage-calculator', 'stripe-fee-calculator', 'compound-interest-calculator', 'freelance-tax-estimator'],
                'content' => [
                    'intro' => 'Comparing a salaried job offer against an hourly contract or freelance rate can be tricky—especially when working hours or paid holiday weeks differ. Our Hourly to Salary Converter translates any hourly wage into exact daily, weekly, bi-weekly, semi-monthly, monthly, and annual gross pay figures so you can evaluate US and UK job offers apples-to-apples.',
                    'how_to_use' => [
                        'Enter your Hourly Rate (toggle USD $, GBP £, AUD A$, EUR €, or INR ₹ anytime).',
                        'Adjust Hours per Week—full-time is typically 40 hours in the US and 37.5 to 40 hours in the UK.',
                        'Set Paid Weeks per Year (52 weeks if paid vacation is included; reduce to 48–50 weeks for unpaid contractor time off).',
                        'Switch direction to Salary → Hourly if you already know your annual salary and want to find your true hourly rate.',
                    ],
                    'formula_title' => 'Hourly to Annual Gross Pay Formula',
                    'formula' => 'Annual Salary = Hourly Rate × Hours per Week × Weeks per Year',
                    'formula_notes' => 'Monthly gross pay is calculated as Annual Salary / 12, bi-weekly (fortnightly) as Annual Salary / 26, weekly as Annual Salary / 52 (or Hourly × Hours/Week when working 52 weeks), and daily assuming a standard 5-day workweek.',
                    'example_title' => 'Worked Example: £50,000 UK Annual Salary vs. $35/hr US Wage',
                    'example' => 'In the UK, a £50,000 gross annual salary across a standard 37.5-hour week (52 weeks, 1,950 hours/year) equals approximately £25.64 per hour, £961.54 per week, and £4,166.67 per month before Income Tax and National Insurance. In the US, earning $35.00 per hour for 40 hours per week across 52 weeks equals $72,800 per year gross—or $6,066.67 per month and $2,800.00 bi-weekly.',
                    'faqs' => [
                        [
                            'question' => 'How many working hours are in a standard full-time year?',
                            'answer' => 'In the United States, a standard 40-hour week for 52 weeks totals 2,080 hours per year. In the United Kingdom, many full-time contracts are 37.5 hours per week, which equals 1,950 hours per year.',
                        ],
                        [
                            'question' => 'Does this calculator show gross pay or take-home pay after tax?',
                            'answer' => 'It calculates gross (pre-tax) compensation. Actual net take-home pay depends on your federal/state tax brackets and FICA in the US, or Income Tax, National Insurance, and pension contributions shown on your UK payslip.',
                        ],
                        [
                            'question' => 'How should freelancers account for unpaid time off?',
                            'answer' => 'Independent contractors do not receive paid sick days or holidays. Reduce the "Weeks per Year" slider to 48 or 46 weeks to see what your real annual gross income looks like after accounting for vacation and holidays.',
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
                    'intro' => 'Percentages show up everywhere—checking a 20% retail discount, calculating a salary raise, measuring investment returns, or computing tax and tip totals. Rather than forcing you to flip between tabs, our All-in-One Percentage Calculator displays the three most useful percentage formulas simultaneously with live results as you type.',
                    'how_to_use' => [
                        'Use "What is X% of Y?" to calculate discounts, sales tips, commissions, or deposits.',
                        'Use "X is what % of Y?" to find test scores, budget shares, or savings rates relative to total income.',
                        'Use "% Increase / Decrease" to measure price changes, year-over-year revenue growth, or salary raises from an old value to a new value.',
                        'Click Copy on any individual card to grab the clean formatted result immediately.',
                    ],
                    'formula_title' => 'Core Percentage Formulas',
                    'formula' => 'Part = (X / 100) × Y   |   Pct = (X / Y) × 100   |   Change = ((New − Old) / |Old|) × 100',
                    'formula_notes' => 'Dividing by zero is safely handled so you never see NaN or Infinity errors. Negative numbers are also supported cleanly for profit-and-loss comparisons.',
                    'example_title' => 'Worked Examples: Everyday US & UK Scenarios',
                    'example' => '1) Tip or Discount: What is 15% of $240? (15 / 100) × 240 = $36.00. 2) Savings Rate: Saving £750 per month from a £3,000 net monthly paycheque/payslip equals (750 / 3,000) × 100 = 25%. 3) Salary Raise: Moving from a $60,000 salary to $67,500 represents a percentage increase of ((67,500 − 60,000) / 60,000) × 100 = +12.5%.',
                    'faqs' => [
                        [
                            'question' => 'What is the difference between percentage change and percentage points?',
                            'answer' => 'Moving an interest rate from 4% to 5% is an increase of 1 percentage point, but a 25% relative percentage increase (because 1 is 25% of 4).',
                        ],
                        [
                            'question' => 'How do I calculate a percentage decrease after a discount?',
                            'answer' => 'Enter the original price in the "From" field and the discounted sale price in the "To" field inside the Percentage Change calculator to see the exact percent saved.',
                        ],
                        [
                            'question' => 'Why is a 50% drop followed by a 50% gain not back to the start?',
                            'answer' => 'Because the second percentage applies to the smaller base value. A $100 investment losing 50% falls to $50; gaining 50% of $50 only brings it back to $75.',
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
                    'intro' => 'In T20 leagues, ODI bilaterals, and ICC World Cup tournaments, Net Run Rate (NRR) is the primary tie-breaker when teams finish level on points. Standard spreadsheets often calculate NRR incorrectly because they treat 19.4 overs as 19.40 instead of 19 and 4/6 overs. Our calculator implements exact cricket ball-by-ball math plus the official ICC all-out innings adjustment.',
                    'how_to_use' => [
                        'Enter the Total Runs Scored and Overs Faced by your team (use standard notation like 19.4 for 19 overs and 4 balls).',
                        'Enter the Total Runs Conceded and Overs Bowled against your team.',
                        'Toggle "Team was bowled all out" if an innings ended early with all 10 wickets lost—and enter the Match Overs Limit (e.g., 20 for T20 or 50 for ODI).',
                        'View your exact Batting Run Rate, Bowling Run Rate, and Net Run Rate formatted to 3 decimal places.',
                    ],
                    'formula_title' => 'Official ICC Net Run Rate Formula',
                    'formula' => 'NRR = (Total Runs Scored / Overs Faced) − (Total Runs Conceded / Overs Bowled)',
                    'formula_notes' => 'Cricket overs are base-6 for balls: each ".1" represents 1/6th of an over (19.4 overs = 19 + 4/6 = 19.6667 overs). Per ICC rules, if a team is bowled out before completing its full quota of overs, the full allocated overs (e.g., 20.0 or 50.0) are used in the denominator instead of the actual overs faced.',
                    'example_title' => 'Worked Example: T20 Match with 19.4 Overs Chase',
                    'example' => 'Suppose Team A scores 178 runs in 20.0 overs, and Team B chases down 179 in 19.4 overs (19 + 4/6 = 19.6667 overs). Team B\'s batting run rate is 179 / 19.6667 = 9.102, while its bowling run rate is 178 / 20.0 = 8.900. Subtracting the two gives Team B an NRR of +0.202 (and Team A an NRR of −0.202). If Team A had instead been bowled out for 150 in 17.2 overs, Team A\'s batting rate would still be divided by the full 20.0 overs (7.500), not 17.333.',
                    'faqs' => [
                        [
                            'question' => 'Why does 19.4 overs not equal 19.4 mathematically?',
                            'answer' => 'Because each cricket over has 6 legal deliveries, not 10. Therefore, .4 means 4 balls out of 6 (0.6667 of an over), making 19.4 overs equal to 19.6667 in decimal math.',
                        ],
                        [
                            'question' => 'What happens to NRR when a team is bowled all out?',
                            'answer' => 'Under official ICC playing conditions, if a team loses all 10 wickets before its maximum overs are completed, its run rate is calculated using the full quota of overs allocated for the match (e.g., 20 overs in T20, 50 in ODI).',
                        ],
                        [
                            'question' => 'Can I enter tournament totals across multiple matches?',
                            'answer' => 'Yes! Simply add total runs scored across all matches, total overs faced (correctly summing balls into overs), total runs conceded, and total overs bowled to get the cumulative tournament NRR.',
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
                    'intro' => 'Whether you are checking an eligibility cutoff date for a passport, school enrollment, pension/retirement milestone, or simply counting down to your next birthday, our Exact Age Calculator computes your precise age in years, months, and days—respecting leap years, varying month lengths, and both US (MM/DD/YYYY) and UK (DD/MM/YYYY) display formats.',
                    'how_to_use' => [
                        'Select your Date of Birth using the date picker.',
                        'The "Calculate Age On" target date defaults to today, but you can pick any past or future date to check age at a specific milestone.',
                        'Review your exact chronological age broken down into Years, Months, and Days, plus total months, weeks, days, and hours lived.',
                        'Switch Region (US / UK / Global) in the header or footer to display formatted dates in MM/DD/YYYY or DD/MM/YYYY.',
                    ],
                    'formula_title' => 'Calendar-Aware Age Calculation Logic',
                    'formula' => 'Age = (Y2 − Y1) years, (M2 − M1) months, (D2 − D1) days  (with month-length borrowing)',
                    'formula_notes' => 'If the target day D2 is less than the birth day D1, the calculator borrows the exact number of days from the preceding calendar month (28, 29 in leap years, 30, or 31). If M2 is less than M1 after borrowing, 1 year is converted to 12 months.',
                    'example_title' => 'Worked Example: Calculating Age on a Milestone Date',
                    'example' => 'Suppose a person was born on March 15, 1990 (03/15/1990 in the US or 15/03/1990 in the UK) and wants to know their exact age on December 21, 2026. Subtracting the dates accurately yields 36 years, 9 months, and 6 days—which equals roughly 13,430 total days lived (accounting for 9 leap years between 1992 and 2024). Their next birthday falls on March 15, 2027, giving them an exact countdown in days.',
                    'faqs' => [
                        [
                            'question' => 'Does this age calculator account for leap years accurately?',
                            'answer' => 'Yes. Total days lived and month borrowing use JavaScript\'s calendar-aware Gregorian date arithmetic, properly handling February 29 during leap years.',
                        ],
                        [
                            'question' => 'How does it handle US vs UK date formats?',
                            'answer' => 'Use the Region Selector (US / UK / Global) in the top bar or footer to toggle display dates between MM/DD/YYYY (US) and DD/MM/YYYY (UK).',
                        ],
                        [
                            'question' => 'Can I calculate how old I will be on a future retirement date?',
                            'answer' => 'Yes. Change the "Calculate Age On" date to any future year to verify your exact age on that milestone date.',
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
                    'intro' => 'Financing a new or used vehicle is one of the most common household loans in the United States, Canada, and the United Kingdom. Our Auto Loan Calculator helps you compare dealership financing offers against credit union pre-approvals by factoring in vehicle price, cash down payment, trade-in equity, optional sales tax, APR, and loan term—with zero sign-ups and instant amortization breakdowns.',
                    'how_to_use' => [
                        'Enter the negotiated Vehicle Price before taxes and fees.',
                        'Add any cash Down Payment and your Trade-In Value to lower the financed loan principal.',
                        'Optionally enter your state or provincial Sales Tax % (set to 0% in the UK where VAT is typically included in the sticker price).',
                        'Adjust your quoted annual percentage rate (APR %) and select a loan term from 36 to 84 months.',
                        'Compare Monthly Payment, Total Interest, and the Yearly Amortization Breakdown to find the most cost-effective term.',
                    ],
                    'formula_title' => 'Fixed-Rate Auto Loan Formula',
                    'formula' => 'M = P × [ r(1 + r)^n ] / [ (1 + r)^n − 1 ]',
                    'formula_notes' => 'Where P is the amount financed (Vehicle Price + Sales Tax − Down Payment − Trade-In), r is the monthly interest rate (APR / 12 / 100), and n is the total number of monthly payments. Sales tax is estimated on the price net of trade-in value, which matches rules in most US states.',
                    'example_title' => 'Worked Example: $32,000 US Car Purchase at 6.49% APR',
                    'example' => 'Suppose you purchase a $32,000 SUV in the US with a $5,000 down payment, $0 trade-in, and 6.5% sales tax ($2,080). Your total amount financed is $29,080. On a 60-month (5-year) loan at 6.49% APR, your monthly payment is approximately $568.86. Over 5 years, you pay roughly $5,051 in interest, bringing your total vehicle cost to $39,131. Increasing your down payment or choosing a 48-month term can save over $1,000 in interest.',
                    'faqs' => [
                        [
                            'question' => 'What is a good car loan term in the US or Canada?',
                            'answer' => 'Financial planners generally recommend keeping auto loan terms at 60 months (5 years) or shorter. While 72- or 84-month loans lower the monthly bill, they significantly increase total interest paid and raise the risk of owing more than the car is worth (negative equity).',
                        ],
                        [
                            'question' => 'How does a trade-in reduce sales tax?',
                            'answer' => 'In most US states (with a few exceptions such as California), you only pay sales tax on the difference between the new car\'s price and your trade-in allowance. Our calculator applies that standard rule automatically.',
                        ],
                        [
                            'question' => 'How much should I put down on a car loan?',
                            'answer' => 'A common rule of thumb is the 20/4/10 guideline: put 20% down, finance for no more than 4 years, and keep total monthly transportation expenses under 10% of your gross monthly income.',
                        ],
                        [
                            'question' => 'Does this work for UK car finance agreements?',
                            'answer' => 'Yes. Set Sales Tax to 0%, switch currency to GBP (£), and enter your cash deposit and APR to model a standard Hire Purchase (HP) or personal loan car finance repayment.',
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
                    'intro' => 'Tracking your Body Mass Index (BMI) alongside your Total Daily Energy Expenditure (TDEE) gives you a practical starting point for weight management, fitness planning, and healthy nutrition. Our calculator seamlessly supports both US Imperial units (pounds, feet, and inches) and UK/International Metric units (kilograms and centimeters) directly in your browser.',
                    'how_to_use' => [
                        'Select Imperial (lbs / ft-in) for US units or Metric (kg / cm) for UK/Canada/global units.',
                        'Choose your biological sex and enter your age in years.',
                        'Input your height and current weight to see your BMI score and category instantly on the visual scale bar.',
                        'Select your typical weekly Activity Level to calculate your Basal Metabolic Rate (BMR) and daily TDEE maintenance calories.',
                        'Use the Mild Loss, Weight Loss, or Lean Gain cards as educational calorie targets.',
                    ],
                    'formula_title' => 'BMI & Mifflin-St Jeor TDEE Formulas',
                    'formula' => 'BMI = kg / m²    |    BMR (Men) = 10W + 6.25H − 5A + 5    |    BMR (Women) = 10W + 6.25H − 5A − 161',
                    'formula_notes' => 'Where W is weight in kilograms, H is height in centimeters, and A is age in years. TDEE equals BMR multiplied by an activity factor ranging from 1.2 (sedentary) to 1.9 (extra active). Imperial inputs are converted accurately (1 in = 2.54 cm, 1 lb = 0.45359 kg).',
                    'example_title' => 'Worked Example: 5\'9" & 170 lbs Moderately Active Male',
                    'example' => 'A 30-year-old man who is 5 ft 9 in tall (175.26 cm) and weighs 170 lbs (77.11 kg) has a BMI of 77.11 / (1.7526)² = 25.1 (just inside the Overweight range). Using the Mifflin-St Jeor equation, his resting BMR is roughly 1,721 kcal/day. With a moderately active multiplier of 1.55, his maintenance TDEE is about 2,668 kcal/day. Eating ~2,168 kcal/day (a 500 kcal deficit) typically supports a steady pace of about 1 pound (0.45 kg) of weight loss per week.',
                    'faqs' => [
                        [
                            'question' => 'Is BMI accurate for athletes or very muscular people?',
                            'answer' => 'BMI is a simple population screening metric based solely on height and weight—it does not distinguish between muscle mass and body fat. Muscular individuals often register a higher BMI despite having low body fat.',
                        ],
                        [
                            'question' => 'What is the difference between BMR and TDEE?',
                            'answer' => 'BMR (Basal Metabolic Rate) is the minimum number of calories your body needs at complete rest just to stay alive. TDEE (Total Daily Energy Expenditure) adds calories burned through daily movement, digestion, and exercise.',
                        ],
                        [
                            'question' => 'How many calories should I cut to lose weight safely?',
                            'answer' => 'A moderate daily deficit of 250 to 500 kcal below your TDEE typically leads to 0.5 to 1 lb (0.25 to 0.45 kg) of weight loss per week, which is widely considered sustainable. Always consult a healthcare professional for personalized medical advice.',
                        ],
                        [
                            'question' => 'Which BMR formula does SmartCalcTech use?',
                            'answer' => 'We use the Mifflin-St Jeor equation, which clinical nutrition studies widely recognize as the most accurate standard formula for predicting resting metabolic rate in modern adults.',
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
                'meta_description' => 'Fast tip and bill split calculator with US standard 15%, 18%, 20%, and 25% presets (and UK 10–15% defaults). Split totals fairly between any number of people.',
                'uk_meta_description' => 'Quickly calculate restaurant tips, service charges, and split bills evenly between friends in GBP (£) or USD ($).',
                'short_description' => 'Calculate tips with 15%/18%/20% presets and split restaurant bills evenly per person.',
                'uk_short_description' => 'Calculate service charge tips and split restaurant bills evenly across any group size.',
                'category' => 'everyday',
                'category_label' => 'Everyday & Sports',
                'badge' => 'New',
                'icon' => 'utensils',
                'keywords' => ['tip calculator', 'bill split', 'gratuity', 'restaurant tip', '15%', '18%', '20%', 'service charge'],
                'related' => ['discount-sales-tax-calculator', 'percentage-calculator', 'vat-gst-calculator', 'age-calculator'],
                'content' => [
                    'intro' => 'Whether you are dining out with friends in New York, Toronto, or London, splitting a check fairly with the right gratuity shouldn\'t take mental gymnastics. Our Tip & Bill Split Calculator offers one-tap presets matching US norms (15%, 18%, 20%, 25%) and UK norms (10%, 12.5%, 15%, 20%), plus a handy round-up option for clean per-person payments.',
                    'how_to_use' => [
                        'Enter the restaurant Bill Amount before tip (usually the pre-tax subtotal in the US/Canada).',
                        'Tap a quick tip percentage preset (15%, 18%, 20%, or 25% in the US) or enter a custom tip percentage.',
                        'Adjust the Split Between slider to match the number of people sharing the bill.',
                        'Optionally enable "Round total bill up" to make cash or Venmo/Monzo splits neat and even.',
                    ],
                    'formula_title' => 'Tip & Per-Person Split Formula',
                    'formula' => 'Tip = Bill × (Tip% / 100)    |    Per Person = (Bill + Tip) / People',
                    'formula_notes' => 'When the round-up toggle is enabled, the total bill is rounded up to the nearest whole currency unit using Math.ceil(), and the tip amount adjusts slightly to match the exact difference.',
                    'example_title' => 'Worked Example: $120 Dinner Split Between 4 Friends',
                    'example' => 'On a $120.00 dinner subtotal with an 18% tip, the gratuity equals $21.60, bringing the total bill to $141.60. Split evenly among 4 diners, each person pays $35.40 ($30.00 for food + $5.40 tip). With a 20% tip ($24.00), the total comes to $144.00, or $36.00 per person.',
                    'faqs' => [
                        [
                            'question' => 'What is the standard tipping percentage in the US and Canada?',
                            'answer' => 'For sit-down table service in the US and Canada, 15% is generally considered adequate, 18% is standard, and 20%+ is customary for great service. Always check if an automatic gratuity has already been added for large groups.',
                        ],
                        [
                            'question' => 'Should you tip on the pre-tax subtotal or after sales tax?',
                            'answer' => 'Etiquette guides generally recommend calculating your tip on the pre-tax subtotal, not the sales tax portion of the bill—though either approach is common.',
                        ],
                        [
                            'question' => 'How does tipping work in the UK?',
                            'answer' => 'In the UK, tipping is optional and less steep than in North America. Many restaurants automatically add an optional 12.5% service charge; otherwise, leaving 10% to 12.5% for good service is typical.',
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
                    'intro' => 'Knowing the real checkout price during a Black Friday sale, Boxing Day clearance, or promo-code stacking event takes more than guessing a quick percentage off—especially when US or Canadian sales tax applies at the register. Our Discount & Sales Tax Calculator computes your exact savings, discounted subtotal, sales tax, and final out-the-door price in milliseconds.',
                    'how_to_use' => [
                        'Enter the item\'s Original Price (sticker price).',
                        'Pick a quick discount preset (10%, 15%, 20%, 25%, 30%, or 50%) or type any custom Discount %.',
                        'Optionally enter an Extra Coupon % to model stacked promo codes accurately (applied sequentially, not simply added).',
                        'Add your local Sales Tax % (e.g., 8.25% in Texas or 13% HST in Ontario; leave at 0% if prices already include VAT in the UK).',
                    ],
                    'formula_title' => 'Stacked Discount & Sales Tax Formula',
                    'formula' => 'Sale = Price × (1 − d1) × (1 − d2)    |    Final = Sale × (1 + tax)',
                    'formula_notes' => 'Notice why stacked discounts do not add linearly: "20% off plus an extra 10% off" equals 1 − (0.80 × 0.90) = 28% off—not 30% off. Sales tax is charged on the discounted subtotal in most US states and Canadian provinces.',
                    'example_title' => 'Worked Example: $150 Jacket at 25% Off + 8.25% Sales Tax',
                    'example' => 'A $150.00 jacket marked 25% off saves you $37.50, bringing the sale price to $112.50. Adding an 8.25% sales tax adds $9.28 at checkout, resulting in a final total of $121.78. If you also apply an extra 10% email sign-up coupon on top of the sale price, the subtotal drops by another $11.25 to $101.25 (an effective discount of 32.5% off the original price).',
                    'faqs' => [
                        [
                            'question' => 'Why isn\'t 20% off plus an extra 10% off equal to 30% off?',
                            'answer' => 'Retailers apply the second coupon to the already-reduced price, not the original ticket price. On a $100 item, 20% off drops it to $80; taking 10% off $80 removes only $8, giving $72 (a 28% effective discount).',
                        ],
                        [
                            'question' => 'Is US sales tax calculated before or after a store discount?',
                            'answer' => 'For store sales and retailer coupons, sales tax is almost always calculated on the discounted final selling price. Manufacturer rebates may sometimes be taxed differently depending on the state.',
                        ],
                        [
                            'question' => 'Should UK shoppers enter 20% VAT here?',
                            'answer' => 'No. UK retail shelf prices already include 20% VAT, so leave Sales Tax at 0% unless you are pricing a business-to-business net quote.',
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
                    'intro' => 'Freelancers, contractors, and sole traders face a unique tax challenge: you are both the employer and the employee. In the US, 1099 contractors pay the full 15.3% self-employment tax (Social Security + Medicare) plus federal and state income taxes. In the UK, sole traders pay Income Tax on profits above the Personal Allowance plus Class 2 and Class 4 National Insurance Contributions (NICs). Our Freelance Tax Estimator models both regimes side-by-side with 2026/27 rates so you can plan quarterly payments, set aside the right amount, and avoid year-end surprises.',
                    'how_to_use' => [
                        'Select your tax jurisdiction: United States (1099) or United Kingdom (Self-Employed/Sole Trader).',
                        'Enter your expected Annual Gross Revenue (total client billings before expenses).',
                        'Enter your Annual Business Expenses (software, home office, travel, equipment, professional services, etc.).',
                        'For US: optionally enter your State (for state income tax estimate) and Filing Status (Single, Married Filing Jointly, Head of Household).',
                        'For UK: the calculator automatically applies the 2026/27 Personal Allowance (£12,570), Basic Rate (20% up to £50,270), Higher Rate (40% up to £125,140), Additional Rate (45% above £125,140), Class 2 NICs (£3.45/week if profits > £12,570), and Class 4 NICs (6% on £12,570–£50,270, 2% above £50,270).',
                        'Review your Estimated Taxable Profit, Total Tax Liability, and Effective Tax Rate. Use the quarterly breakdown to plan estimated payments.',
                    ],
                    'formula_title' => 'US & UK Self-Employed Tax Formulas (2026)',
                    'formula' => 'US: Taxable Profit = Revenue − Expenses  |  SE Tax = Taxable Profit × 0.9235 × 0.153  |  Income Tax = brackets(Federal) + State  |  UK: Taxable Profit = Revenue − Expenses  |  Income Tax = brackets(Profit − Personal Allowance)  |  Class 4 NICs = 6% (£12,570–£50,270) + 2% (>£50,270)  |  Class 2 NICs = £3.45/week if Profit > £12,570',
                    'formula_notes' => 'US self-employment tax applies to 92.35% of net earnings (the "employer-equivalent" portion). The 15.3% rate splits into 12.4% Social Security (capped at $168,600 for 2024, $176,100 for 2025) and 2.9% Medicare (no cap, +0.9% Additional Medicare Tax on earnings >$200k single/$250k married). Federal brackets for 2024/25: 10%, 12%, 22%, 24%, 32%, 35%, 37%. UK 2026/27 rates shown above; Scottish taxpayers have different bands (starter, basic, intermediate, higher, advanced, top).',
                    'example_title' => 'Worked Example: US Freelancer $120k Revenue vs. UK Sole Trader £80k Revenue',
                    'example' => 'US: A freelancer with $120,000 revenue and $20,000 expenses has $100,000 net profit. SE tax = $100,000 × 0.9235 × 0.153 = $14,129. Federal income tax (single, 2024 brackets) ≈ $17,053. Total federal tax ≈ $31,182 (26.0% effective). UK: A sole trader with £80,000 revenue and £10,000 expenses has £70,000 profit. Personal Allowance £12,570 → taxable £57,430. Income Tax = (£37,700 × 20%) + (£19,730 × 40%) = £7,540 + £7,892 = £15,432. Class 4 NICs = (£37,700 × 6%) + (£19,730 × 2%) = £2,262 + £395 = £2,657. Class 2 NICs = £3.45 × 52 = £179. Total UK tax ≈ £18,268 (26.1% effective).',
                    'faqs' => [
                        [
                            'question' => 'Do I need to pay quarterly estimated taxes in the US?',
                            'answer' => 'Yes. If you expect to owe $1,000 or more in federal tax after withholding, the IRS requires quarterly estimated payments (April 15, June 15, Sept 15, Jan 15). Underpayment can trigger penalties. Use this calculator\'s quarterly breakdown to set aside the right amount each period.',
                        ],
                        [
                            'question' => 'What expenses can I deduct as a freelancer/sole trader?',
                            'answer' => 'Generally, any expense "wholly and exclusively" for business: software subscriptions, home office (simplified or actual method), equipment, professional indemnity insurance, accounting fees, marketing, travel, and training. Keep receipts for 6 years (UK) or 3+ years (US).',
                        ],
                        [
                            'question' => 'How does the UK Personal Allowance taper work?',
                            'answer' => 'For every £2 of adjusted net income above £100,000, your Personal Allowance reduces by £1. At £125,140+ income, the allowance is zero, creating an effective 60% marginal rate on the £100k–£125k band.',
                        ],
                        [
                            'question' => 'Does this calculator handle VAT registration thresholds?',
                            'answer' => 'No. This tool estimates Income Tax and NICs only. UK VAT registration is mandatory at £90,000 turnover (2024/25 threshold). Use our VAT/GST Calculator for VAT-specific calculations.',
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
                    'intro' => 'Stamp Duty Land Tax (SDLT) is the lump-sum tax paid when buying property or land in England and Northern Ireland above certain thresholds. Scotland uses Land and Buildings Transaction Tax (LBTT) and Wales uses Land Transaction Tax (LTT)—this calculator focuses on SDLT. As of 2026, the standard residential bands are: 0% up to £250,000; 5% on £250,001–£925,000; 10% on £925,001–£1.5M; 12% above £1.5M. First-time buyers pay 0% up to £425,000 and 5% on £425,001–£625,000 (no relief above £625k). Additional properties (buy-to-let, second homes) attract a 3% surcharge on each band. Non-UK residents pay an extra 2% surcharge. Our calculator handles all combinations instantly.',
                    'how_to_use' => [
                        'Enter the Property Purchase Price in GBP (£).',
                        'Select Buyer Type: Home Mover (standard), First-Time Buyer, or Additional Property (buy-to-let/second home).',
                        'Optionally toggle Non-UK Resident if the buyer has not been present in the UK for 183+ days in the prior 12 months.',
                        'View the band-by-band breakdown showing the portion taxed at each rate, the subtotal per band, and the total SDLT payable.',
                        'Use the "Effective Rate" figure to compare the total tax as a percentage of the purchase price.',
                    ],
                    'formula_title' => 'SDLT Band Calculation (2026 Rates)',
                    'formula' => 'Total SDLT = Σ [ (min(Price, Band Upper) − Band Lower) × Band Rate ]  +  (Additional Property ? 3% × Price : 0)  +  (Non-UK Resident ? 2% × Price : 0)',
                    'formula_notes' => 'Standard residential bands (2026): £0–£250,000 @ 0%; £250,001–£925,000 @ 5%; £925,001–£1,500,000 @ 10%; >£1,500,000 @ 12%. First-time buyer bands: £0–£425,000 @ 0%; £425,001–£625,000 @ 5%; no relief above £625,000 (reverts to standard bands). Additional property surcharge: 3% on the full purchase price (applied to each band). Non-resident surcharge: 2% on the full purchase price. Both surcharges stack (up to 5% extra on top of standard rates).',
                    'example_title' => 'Worked Example: £600,000 Home Mover vs. First-Time Buyer vs. Buy-to-Let',
                    'example' => 'Home Mover buying £600,000: £0–£250k @ 0% = £0; £250k–£600k @ 5% = £17,500. Total = £17,500 (2.9% effective). First-Time Buyer buying £600,000: £0–£425k @ 0% = £0; £425k–£600k @ 5% = £8,750. Total = £8,750 (1.5% effective) — saving £8,750. Additional Property (buy-to-let) buying £600,000: Standard £17,500 + 3% surcharge (£18,000) = £35,500 (5.9% effective). Non-UK Resident buying £600,000 as Additional Property: £35,500 + 2% surcharge (£12,000) = £47,500 (7.9% effective).',
                    'faqs' => [
                        [
                            'question' => 'Does this calculator work for Scotland or Wales?',
                            'answer' => 'No. Scotland uses Land and Buildings Transaction Tax (LBTT) with different bands and rates. Wales uses Land Transaction Tax (LTT). This calculator is for England and Northern Ireland SDLT only.',
                        ],
                        [
                            'question' => 'What counts as a "first-time buyer" for SDLT relief?',
                            'answer' => 'You must never have owned a residential property anywhere in the world (including inherited property). If buying jointly, all purchasers must qualify. The relief applies up to £625,000 purchase price; above that, standard rates apply on the full amount.',
                        ],
                        [
                            'question' => 'When is the 3% additional property surcharge triggered?',
                            'answer' => 'When you buy a second residential property (including buy-to-let, holiday home, or helping a family member) and you already own one or more residential properties anywhere in the world. The surcharge is 3% on the entire purchase price, not just the amount above a threshold.',
                        ],
                        [
                            'question' => 'Can I claim a refund of the 3% surcharge if I sell my old main residence?',
                            'answer' => 'Yes. If you sell your previous main residence within 36 months of buying the new one, you can apply for a refund of the 3% surcharge from HMRC. The refund is not automatic—you must submit a claim.',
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
                    'intro' => 'Making overpayments on your mortgage is one of the highest-return, risk-free financial moves available. Every extra dollar or pound goes directly toward principal, slashing the interest that would otherwise compound over decades. Our Mortgage Overpayment Calculator lets you model one-time lump sums (bonus, inheritance, tax refund), recurring monthly overpayments, or annual overpayments—and instantly see your new payoff date, total interest saved, and months removed from the term. Works for both US (30-year fixed) and UK (25-year repayment) mortgages with USD ($) and GBP (£) toggles.',
                    'how_to_use' => [
                        'Enter your Original Loan Amount, Interest Rate (%), and Original Term (years).',
                        'Enter the Current Remaining Balance and Remaining Term (years/months) — or leave blank to calculate from original terms.',
                        'Add a One-Time Lump Sum Overpayment (e.g., $10,000 bonus) with the month/year it will be applied.',
                        'Add a Recurring Monthly Overpayment amount (e.g., $200 extra per month) starting from a selected month.',
                        'Optionally add an Annual Overpayment (e.g., $5,000 each January).',
                        'Compare the Original Schedule vs. Overpayment Schedule: new payoff date, months saved, total interest saved, and revised amortization.',
                    ],
                    'formula_title' => 'Mortgage Amortization with Overpayments',
                    'formula' => 'New Balance_t = max(0, Balance_{t-1} × (1 + r) − RegularPayment − Overpayment_t)  |  Interest Saved = Σ Original_Interest_t − Σ New_Interest_t  |  Months Saved = Original_Term_Months − New_Term_Months',
                    'formula_notes' => 'Each month, interest accrues on the remaining balance at the monthly rate r = APR/12/100. The regular payment covers interest first, then principal. Any overpayment (lump sum, recurring, or annual) is applied entirely to principal immediately after the regular payment. The loop continues until balance reaches zero. Some UK lenders cap annual overpayments at 10% of the outstanding balance without Early Repayment Charges (ERCs)—check your mortgage terms.',
                    'example_title' => 'Worked Example: $300,000 US Mortgage at 6.5% with $200/mo Extra',
                    'example' => 'Original: $300,000 at 6.5% over 30 years → monthly P&I = $1,896.20. Total interest = $382,632. With $200/mo extra from month 1: new payoff = 22 years 11 months (85 months early). Total interest = $267,841. Interest saved = $114,791. In the UK: £250,000 at 4.75% over 25 years → monthly = £1,418. With £150/mo extra: payoff in 19 years 2 months (69 months early), saving ~£48,000 in interest. A one-time £20,000 lump sum at year 5 saves ~£32,000 and cuts 4 years off the term.',
                    'faqs' => [
                        [
                            'question' => 'Are there penalties for overpaying my mortgage?',
                            'answer' => 'Many US mortgages have no prepayment penalty. In the UK, most fixed-rate deals allow up to 10% of the outstanding balance per year without Early Repayment Charges (ERCs). Exceeding this can trigger fees of 1%–5% of the overpaid amount. Check your mortgage offer or ask your lender.',
                        ],
                        [
                            'question' => 'Should I overpay my mortgage or invest the money?',
                            'answer' => 'Mathematically, if your mortgage rate is higher than your expected investment return (after tax and risk), overpaying wins. Psychologically, many prefer the guaranteed return and debt freedom. A balanced approach: overpay enough to clear the mortgage by retirement while still investing for growth.',
                        ],
                        [
                            'question' => 'Does the calculator account for Early Repayment Charges (ERCs)?',
                            'answer' => 'No. This tool assumes penalty-free overpayments. If your deal has ERCs, subtract the estimated charge from the "Interest Saved" figure to get a net benefit. Most UK fixed deals allow 10%/year penalty-free.',
                        ],
                        [
                            'question' => 'Can I model an offset mortgage with this calculator?',
                            'answer' => 'Not directly. Offset mortgages link your savings to your mortgage balance so you only pay interest on the difference. For a rough estimate, treat your offset savings as a lump-sum overpayment applied at the start.',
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
                    'intro' => 'As AI-powered features become standard in apps, SaaS products, and internal tools, estimating LLM API costs is critical for budgeting and pricing. Token pricing varies wildly across providers: GPT-4o charges $2.50/1M input + $10/1M output; GPT-4o-mini is $0.15/1M + $0.60/1M; Claude 3.5 Sonnet is $3/1M + $15/1M; Gemini 1.5 Flash is $0.075/1M + $0.30/1M. Many providers offer 50%–75% discounts on cached prompt tokens and 50% discounts on batch/async processing. Our calculator lets you compare models side-by-side, model cached vs. fresh tokens, and project monthly costs at scale.',
                    'how_to_use' => [
                        'Select an AI Provider/Model preset (OpenAI GPT-4o, GPT-4o-mini, Anthropic Claude 3.5 Sonnet/Haiku, Google Gemini 1.5 Pro/Flash, Mistral Large/Small, or Custom).',
                        'Enter your Estimated Monthly Input Tokens (tokens sent to the model) and Output Tokens (tokens generated by the model).',
                        'Optionally enable Cached Prompt Tokens % (e.g., 50% if using prompt caching on repeated system prompts) and Batch/Async Discount % (50% for OpenAI/Anthropic batch APIs).',
                        'Toggle currency between USD ($) and GBP (£) — GBP rates use a configurable USD/GBP exchange rate (default 0.79).',
                        'Review the Monthly Cost Breakdown: input cost, output cost, cached savings, batch savings, and total.',
                        'Use the "Compare Models" view to see all providers side-by-side for your token volumes.',
                    ],
                    'formula_title' => 'LLM API Cost Formula (2026 Pricing)',
                    'formula' => 'Input Cost = (Input Tokens / 1,000,000) × Input Price × (1 − Cached% × Cached Discount)  |  Output Cost = (Output Tokens / 1,000,000) × Output Price × (1 − Batch Discount)  |  Total = Input Cost + Output Cost',
                    'formula_notes' => '2026 reference prices (per 1M tokens): GPT-4o $2.50/$10.00; GPT-4o-mini $0.15/$0.60; GPT-4-turbo $10.00/$30.00; Claude 3.5 Sonnet $3.00/$15.00; Claude 3.5 Haiku $0.25/$1.25; Claude 3 Opus $15.00/$75.00; Gemini 1.5 Pro $1.25/$5.00; Gemini 1.5 Flash $0.075/$0.30; Mistral Large 2 $2.00/$6.00; Mistral Small $0.20/$0.60. Cached prompt discount: OpenAI 50%, Anthropic 90% (on cache write), Google 75%. Batch discount: OpenAI 50%, Anthropic 50%. Prices change frequently — verify on provider pricing pages before budgeting.',
                    'example_title' => 'Worked Example: Chat App with 10M Input / 2M Output Tokens/Month',
                    'example' => 'A chat application sends 10M input tokens and receives 2M output tokens monthly. With GPT-4o-mini ($0.15/$0.60): Input = 10 × $0.15 = $1.50; Output = 2 × $0.60 = $1.20; Total = $2.70/mo. With GPT-4o ($2.50/$10): Input = 10 × $2.50 = $25; Output = 2 × $10 = $20; Total = $45/mo. With 50% cached prompts on GPT-4o: Input = 10 × $2.50 × 0.5 = $12.50; Total = $32.50/mo (28% savings). With Claude 3.5 Haiku ($0.25/$1.25): Total = $5.00/mo. At £/$ 0.79, GPT-4o-mini costs ~£2.13/mo vs GPT-4o ~£35.55/mo.',
                    'faqs' => [
                        [
                            'question' => 'How accurate are these prices?',
                            'answer' => 'Prices are based on publicly announced 2026 rates from each provider. They can change without notice (e.g., OpenAI dropped GPT-4o prices in August 2024). Always verify on the provider\'s official pricing page before making financial commitments.',
                        ],
                        [
                            'question' => 'What are "cached tokens" and how do they save money?',
                            'answer' => 'Cached tokens let you reuse a large system prompt (e.g., your app\'s instructions, few-shot examples, RAG context) across many API calls without paying full price each time. OpenAI caches the prompt prefix and charges 50% for cached input tokens. Anthropic charges 10% for cache writes and 50% for cache reads. Google offers 75% off cached tokens.',
                        ],
                        [
                            'question' => 'Should I use batch/async APIs for cost savings?',
                            'answer' => 'If your workload tolerates latency (minutes to 24 hours), batch APIs offer 50% off both input and output tokens on OpenAI and Anthropic. Ideal for bulk classification, summarization, embedding generation, and offline processing. Not suitable for real-time chat.',
                        ],
                        [
                            'question' => 'How do I estimate tokens for my use case?',
                            'answer' => 'Rough rule: 1 token ≈ 0.75 English words ≈ 4 characters. A typical chat message is 50–200 tokens. Use the provider\'s tokenizer (e.g., tiktoken for OpenAI) on your actual prompts for precise counts. This calculator accepts raw token counts — pair it with a tokenizer tool for best results.',
                        ],
                    ],
                ],
            ],
        ];
    }
}
