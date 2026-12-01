<?php

namespace App\Data;

use App\Models\Sector;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CorporateProfile
{
    public const ENTITY_NAME = 'DAS KAPITAL LIMITED';

    public const BRAND_NAME = 'Kapital PNG';

    public const TAGLINE = 'Smarter Numbers. Stronger Business. Built for Papua New Guinea.';

    public const SUB_TAGLINE = 'CLOUD BOOKKEEPING · AI-POWERED FINANCIAL ANALYTICS';

    public const ADDRESS = 'P.O. Box 414, Vision City, Waigani, Port Moresby, Papua New Guinea';

    public const PHONE = '+675 75388212';

    public const PHONE_URI = 'tel:+67575388212';

    public const EMAIL = 'daskapitalltd@gmail.com';

    public const MISSION = 'To empower Papua New Guinean businesses including SMEs with accurate, real-time, cloud-based financial information and AI-aided insights — so business owners can make faster, better-informed decisions and spend less time chasing spreadsheets.';

    public const VISION = "To be Papua New Guinea's leading cloud bookkeeping and financial analytics partner, recognised for making modern accounting technology accessible, affordable, and genuinely useful for local businesses.";

    public static function setting(string $key, string $default = ''): string
    {
        try {
            if (Schema::hasTable('site_settings')) {
                return SiteSetting::getValue($key, $default) ?: $default;
            }
        } catch (Throwable) {
        }

        return $default;
    }

    /**
     * Core service pillars (DB-backed with cached fallback).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function services(): array
    {
        try {
            if (Schema::hasTable('services')) {
                $cached = Cache::remember('dk_services', 3600, function () {
                    return Service::query()
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->get()
                        ->map(fn (Service $service) => $service->toViewArray())
                        ->all();
                });

                if ($cached !== []) {
                    return $cached;
                }
            }
        } catch (Throwable) {
        }

        return self::defaultServices();
    }

    /**
     * Core 4 service pillars from DAS KAPITAL LIMITED Business Profile & index.tsx.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultServices(): array
    {
        return [
            [
                'id' => 'cloud-bookkeeping',
                'slug' => 'cloud-bookkeeping-png',
                'code' => '01',
                'title' => 'Cloud Bookkeeping Services',
                'shortTitle' => 'Cloud Bookkeeping',
                'icon' => 'cloud',
                'image' => '/images/services/cloud-bookkeeping.webp',
                'fallbackImage' => '/images/services/cloud-bookkeeping.jpg',
                'imageAlt' => 'Cloud bookkeeping and Xero ledger reconciliation on laptop for PNG SMEs',
                'tagline' => 'Accurate, up-to-date books maintained directly in your cloud accounting system, so you always know where your business stands.',
                'badge' => 'Xero & Cloud Platforms',
                'seoTitle' => 'Cloud Bookkeeping Services & Xero Experts in Papua New Guinea | DAS KAPITAL LIMITED',
                'seoDescription' => 'Daily, weekly, and monthly Xero cloud bookkeeping, bank reconciliations, payroll, and PNG GST reporting in Port Moresby by DAS KAPITAL LIMITED.',
                'highlights' => [
                    ['label' => 'Cadence Options', 'value' => 'Daily, Weekly or Monthly'],
                    ['label' => 'Core Platform', 'value' => 'Xero & Leading Cloud Tools'],
                    ['label' => 'Compliance', 'value' => 'PNG GST & Statutory Ready'],
                ],
                'deliverables' => [
                    'Daily, weekly, or monthly bookkeeping in Xero and other cloud platforms',
                    'Bank feed setup and reconciliations',
                    'Accounts payable and receivable management',
                    'Payroll processing and compliance support',
                    'Chart of accounts design and clean-up',
                    'GST and statutory reporting support',
                ],
                'faqs' => [
                    [
                        'q' => 'Do you work with PNG banks like BSP, Kina Bank, and ANZ in Xero?',
                        'a' => 'Yes. We configure automated and structured bank statement feeds for major Papua New Guinea commercial banks so your Xero ledgers reconcile cleanly on a daily, weekly, or monthly cycle.',
                    ],
                    [
                        'q' => 'Can you help clean up overdue GST and uncoded transactions?',
                        'a' => 'Yes. Our Port Moresby bookkeeping specialists audit your existing chart of accounts, clear historical coding backlogs, and prepare accurate PNG GST and statutory schedules.',
                    ],
                ],
            ],
            [
                'id' => 'ai-analytics',
                'slug' => 'ai-financial-analytics',
                'code' => '02',
                'title' => 'AI-Aided Financial Analytics',
                'shortTitle' => 'AI Financial Analytics',
                'icon' => 'bar-chart-3',
                'image' => '/images/services/ai-analytics.webp',
                'fallbackImage' => '/images/services/ai-analytics.jpg',
                'imageAlt' => 'AI-aided financial analytics charts and real-time performance dashboard',
                'tagline' => 'We layer AI-driven analysis on top of your cloud accounting data to turn raw transactions into clear, actionable insight.',
                'badge' => 'AI-Powered Insights',
                'seoTitle' => 'AI-Aided Financial Analytics & Cash Flow Forecasting PNG | DAS KAPITAL LIMITED',
                'seoDescription' => 'Turn raw Xero data into plain-language executive summaries, 90-day cash flow forecasts, anomaly detection, and industry KPIs for Papua New Guinea SMEs.',
                'highlights' => [
                    ['label' => 'Reporting Style', 'value' => 'Plain-Language Summaries'],
                    ['label' => 'Risk Engine', 'value' => 'Automated Anomaly Detection'],
                    ['label' => 'Visibility', 'value' => 'Real-Time Cash & KPIs'],
                ],
                'deliverables' => [
                    'AI-generated management reports and performance dashboards',
                    'Cash flow monitoring, trend analysis, and forecasting',
                    'Automated anomaly and variance detection',
                    'KPI tracking tailored to your industry',
                    'Plain-language financial summaries for non-accountants',
                    'Scenario and budget-vs-actual analysis',
                ],
                'faqs' => [
                    [
                        'q' => 'How does AI-aided financial analytics help non-accountant business owners?',
                        'a' => 'Instead of sending dense spreadsheets, we pair qualified accountant review with AI-generated plain-language commentary that explains cash movements, margin changes, and cost spikes clearly.',
                    ],
                    [
                        'q' => 'What kinds of anomalies can automated variance detection catch?',
                        'a' => 'It flags duplicate supplier bills, sudden freight or customs spikes, overdue debtor clusters, and unusual payroll or expense variances before month-end payment runs.',
                    ],
                ],
            ],
            [
                'id' => 'setup-migration',
                'slug' => 'xero-setup-migration',
                'code' => '03',
                'title' => 'Cloud Accounting System Setup & Migration',
                'shortTitle' => 'Setup & Migration',
                'icon' => 'refresh-cw',
                'image' => '/images/services/setup-migration.webp',
                'fallbackImage' => '/images/services/setup-migration.jpg',
                'imageAlt' => 'Cloud accounting system setup and team onboarding in Port Moresby',
                'tagline' => 'End-to-end support moving your business onto Xero or another cloud platform, or getting more value from the system you already use.',
                'badge' => 'Onboarding & Xero Transition',
                'seoTitle' => 'Xero Setup & Accounting Migration Services in PNG | DAS KAPITAL LIMITED',
                'seoDescription' => 'End-to-end migration from manual books, Excel, or legacy accounting software into Xero with app integrations and staff training in Papua New Guinea.',
                'highlights' => [
                    ['label' => 'Transition From', 'value' => 'Manual Books & Legacy Apps'],
                    ['label' => 'Architecture', 'value' => 'Apps & Bank Integrations'],
                    ['label' => 'Enablement', 'value' => 'Hands-On Staff Training'],
                ],
                'deliverables' => [
                    'Needs assessment and platform recommendation',
                    'Migration from manual records or legacy software',
                    'System configuration, apps, and integrations',
                    'Staff training and ongoing user support',
                ],
                'faqs' => [
                    [
                        'q' => 'Can we migrate from spreadsheets, MYOB, or QuickBooks Desktop to Xero without losing history?',
                        'a' => 'Yes. We reconcile your opening balances, import clean historical trial balances and open receivables/payables, and configure your PNG GST tax codes seamlessly.',
                    ],
                    [
                        'q' => 'Do you train our Port Moresby or regional staff after setup?',
                        'a' => 'Yes. Every migration includes practical, role-based training for business owners, finance clerks, and operations staff plus ongoing user support.',
                    ],
                ],
            ],
            [
                'id' => 'advisory-support',
                'slug' => 'advisory-outsourced-support',
                'code' => '04',
                'title' => 'Advisory & Outsourced Support',
                'shortTitle' => 'Advisory & Outsourced CFO',
                'icon' => 'compass',
                'image' => '/images/services/advisory-support.webp',
                'fallbackImage' => '/images/services/advisory-support.jpg',
                'imageAlt' => 'Executive advisory consultation and financial planning in Papua New Guinea',
                'tagline' => 'Ongoing, practical advice that helps SME owners act on their numbers, backed by the full advisory capability of DAS KAPITAL LIMITED.',
                'badge' => 'Full-Stack Business Advisory',
                'seoTitle' => 'Business Advisory, Outsourced Finance & Digital Transformation PNG | DAS KAPITAL LIMITED',
                'seoDescription' => 'Outsourced finance function, budgeting, forecasting, tax and import/export advisory, plus digital transformation, cybersecurity, and AI guidance in PNG.',
                'highlights' => [
                    ['label' => 'Parent Backing', 'value' => 'DAS KAPITAL LIMITED (POM)'],
                    ['label' => 'Wider Scope', 'value' => 'Tax, Import/Export & Advisory'],
                    ['label' => 'Tech Advisory', 'value' => 'Digital, Cyber & AI Guidance'],
                ],
                'deliverables' => [
                    'Financial planning, budgeting, and forecasting',
                    'Outsourced finance function for growing businesses',
                    'Business performance reviews',
                    "Access to DAS KAPITAL LIMITED's wider consulting services (tax, import/export, business advisory) when needed",
                    'Advisory support for web-based systems including Digital transformation and tech stack advice, Cybersecurity and assurance, and Data analytics and AI guidance',
                ],
                'faqs' => [
                    [
                        'q' => 'What wider consulting capabilities can we access through DAS KAPITAL LIMITED?',
                        'a' => 'Beyond day-to-day bookkeeping, clients have direct access to Port Moresby tax, import/export, and broader commercial advisory services as well as digital transformation, cybersecurity, and AI guidance.',
                    ],
                    [
                        'q' => 'Is outsourced finance suitable for growing SMEs without a full-time CFO?',
                        'a' => 'Yes. Our outsourced finance support delivers senior budgeting, performance reviews, and board-ready reporting at a fraction of the cost of hiring a full-time executive.',
                    ],
                ],
            ],
        ];
    }

    /**
     * PNG Industry Sectors (DB-backed with cached fallback).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function sectors(): array
    {
        try {
            if (Schema::hasTable('sectors')) {
                $cached = Cache::remember('dk_sectors', 3600, function () {
                    return Sector::query()
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->get()
                        ->map(fn (Sector $sector) => $sector->toViewArray())
                        ->all();
                });

                if ($cached !== []) {
                    return $cached;
                }
            }
        } catch (Throwable) {
        }

        return self::defaultSectors();
    }

    /**
     * 7 PNG Industry Sectors from Business Profile & index.tsx.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultSectors(): array
    {
        return [
            [
                'id' => 'retail',
                'slug' => 'retail-trade-services-png',
                'name' => 'Retail, Trade & Services',
                'description' => 'Multi-outlet POS integrations, inventory tracking, daily bank reconciliations, and margin visibility for PNG retailers and service firms.',
                'icon' => 'store',
                'kpiFocus' => 'Gross Margin & Stock Turn',
                'image' => '/images/sectors/retail.webp',
                'fallbackImage' => '/images/sectors/retail.jpg',
                'seoTitle' => 'Cloud Bookkeeping for Retail, Trade & Services in PNG | DAS KAPITAL LIMITED',
                'seoDescription' => 'POS-to-Xero integrations, inventory tracking, and margin analytics for Papua New Guinea retail stores, wholesalers, and trade service companies.',
                'painPoints' => [
                    'Daily POS cash & EFTPOS settlements not matching bank deposits',
                    'Slow-moving stock tying up PGK working capital',
                    'Manual spreadsheet GST preparation across multiple branches',
                ],
            ],
            [
                'id' => 'import-export',
                'slug' => 'import-export-businesses-png',
                'name' => 'Import & Export Businesses',
                'description' => 'Multi-currency landed cost tracking, supplier payables, customs duty reconciliation, and FX cashflow forecasting.',
                'icon' => 'ship',
                'kpiFocus' => 'FX Exposure & Landed Cost',
                'image' => '/images/sectors/import-export.webp',
                'fallbackImage' => '/images/sectors/import-export.jpg',
                'seoTitle' => 'Import & Export Cloud Accounting & FX Analytics PNG | DAS KAPITAL LIMITED',
                'seoDescription' => 'Multi-currency Xero accounting, landed cost reconciliation, and FX cash flow forecasting for PNG importers and exporters.',
                'painPoints' => [
                    'PGK/USD/AUD foreign exchange timing variances distorting true margins',
                    'Unallocated freight, customs duty, and wharfage charges',
                    'Lack of visibility over upcoming overseas supplier Letters of Credit and payables',
                ],
            ],
            [
                'id' => 'professional',
                'slug' => 'professional-practices-consultancies-png',
                'name' => 'Professional Practices & Consultancies',
                'description' => 'Time-and-billing integration, debtor ageing alerts, partner profitability dashboards, and statutory compliance.',
                'icon' => 'briefcase',
                'kpiFocus' => 'Debtor Days & Utilization',
                'image' => '/images/sectors/professional.webp',
                'fallbackImage' => '/images/sectors/professional.jpg',
                'seoTitle' => 'Xero Bookkeeping for Law, Engineering & Consulting Firms in PNG | DAS KAPITAL LIMITED',
                'seoDescription' => 'Time-and-billing cloud sync, debtor ageing alerts, and partner profitability reporting for Papua New Guinea consultancies and practices.',
                'painPoints' => [
                    'Delayed client invoicing and lengthening debtor collection cycles',
                    'Disconnected project time-tracking and Xero general ledger',
                    'Limited visibility into project or service-line profitability',
                ],
            ],
            [
                'id' => 'hospitality',
                'slug' => 'hospitality-tourism-operators-png',
                'name' => 'Hospitality & Tourism Operators',
                'description' => 'Seasonal cashflow modeling, payroll & shift cost analytics, supplier controls, and weekly flash P&L reporting.',
                'icon' => 'palmtree',
                'kpiFocus' => 'RevPAR & Weekly Cash Burn',
                'image' => '/images/sectors/hospitality.webp',
                'fallbackImage' => '/images/sectors/hospitality.jpg',
                'seoTitle' => 'Cloud Accounting for Hospitality & Tourism in PNG | DAS KAPITAL LIMITED',
                'seoDescription' => 'Weekly flash P&L, payroll cost analytics, and seasonal cashflow forecasting for Papua New Guinea hotels, lodges, and tour operators.',
                'painPoints' => [
                    'High seasonal cash swings between peak tourism and quiet months',
                    'Food, beverage, and casual shift payroll cost creep',
                    'Booking platform payout reconciliations across multiple currencies',
                ],
            ],
            [
                'id' => 'ngos',
                'slug' => 'ngos-not-for-profit-png',
                'name' => 'NGOs & Not-for-Profit Organisations',
                'description' => 'Grant-by-grant fund tracking, donor acquittal reporting, transparent audit trails, and budget-vs-actual variance alerts.',
                'icon' => 'heart-handshake',
                'kpiFocus' => 'Grant Acquittal & Burn Rate',
                'image' => '/images/sectors/ngos.webp',
                'fallbackImage' => '/images/sectors/ngos.jpg',
                'seoTitle' => 'Cloud Bookkeeping & Grant Acquittal for PNG NGOs | DAS KAPITAL LIMITED',
                'seoDescription' => 'Xero tracking categories for donor grants, transparent audit trails, and budget-vs-actual variance reports for PNG NGOs and NFPs.',
                'painPoints' => [
                    'Manual re-keying of expenses into donor-specific acquittal spreadsheets',
                    'Risk of overspending or underspending restricted project budgets',
                    'Time-consuming annual external audit preparation',
                ],
            ],
            [
                'id' => 'agriculture',
                'slug' => 'agriculture-businesses-png',
                'name' => 'Agriculture Businesses',
                'description' => 'Harvest cycle cash forecasting, input cost tracking, outgrower payments, and export receivable management.',
                'icon' => 'sprout',
                'kpiFocus' => 'Yield Cost & Seasonal Liquidity',
                'image' => '/images/sectors/agriculture.webp',
                'fallbackImage' => '/images/sectors/agriculture.jpg',
                'seoTitle' => 'Cloud Bookkeeping & Cash Forecasting for PNG Agriculture | DAS KAPITAL LIMITED',
                'seoDescription' => 'Harvest-cycle cashflow modeling, outgrower payment tracking, and export receivables for Papua New Guinea agribusinesses.',
                'painPoints' => [
                    'Timing gap between upfront crop inputs and export harvest receipts',
                    'Tracking high-volume small payments to rural outgrowers and suppliers',
                    'Remote site visibility for owners based in Port Moresby or overseas',
                ],
            ],
            [
                'id' => 'startups',
                'slug' => 'startups-moving-off-manual-books-png',
                'name' => 'Start-Ups Moving Off Manual Books',
                'description' => 'Clean migration from spreadsheets and paper ledgers into Xero with structured charts of accounts built for growth.',
                'icon' => 'rocket',
                'kpiFocus' => 'Runway & Clean Book Readiness',
                'image' => '/images/sectors/startups.webp',
                'fallbackImage' => '/images/sectors/startups.jpg',
                'seoTitle' => 'Start-Up Xero Setup & Cloud Bookkeeping in PNG | DAS KAPITAL LIMITED',
                'seoDescription' => 'Move your PNG start-up off paper receipts and spreadsheets into clean, investor-ready Xero books with real-time cash runway tracking.',
                'painPoints' => [
                    'Receipts and invoices scattered across spreadsheets and emails',
                    'Uncertainty over monthly burn rate, profitability, and tax obligations',
                    'Lack of clean financial statements for bank financing or partners',
                ],
            ],
        ];
    }

    /**
     * 6 Why Choose Us pillars.
     *
     * @return array<int, array<string, string>>
     */
    public static function whyChooseUs(): array
    {
        return [
            [
                'title' => 'Local expertise, trusted foundation.',
                'description' => 'Backed by DAS KAPITAL LIMITED — an established Port Moresby accounting and consulting firm with deep Papua New Guinean commercial knowledge.',
                'icon' => 'shield-check',
            ],
            [
                'title' => 'Cloud-first, PNG-focused.',
                'description' => 'We specialise in Xero and other leading cloud accounting platforms built around PNG business realities—not generic bookkeeping.',
                'icon' => 'cloud',
            ],
            [
                'title' => 'Beyond the numbers.',
                'description' => 'Bookkeeping paired with AI-aided analytics gives you plain-language operational insight, not just historical compliance records.',
                'icon' => 'sparkles',
            ],
            [
                'title' => 'Real-time visibility.',
                'description' => 'Your books, cash position, and AI management dashboards are accessible anytime, from anywhere across PNG or abroad.',
                'icon' => 'eye',
            ],
            [
                'title' => 'Affordable and scalable.',
                'description' => 'Flexible service tiers scaled to fit PNG SMEs—from single-owner enterprises to multi-branch operating teams.',
                'icon' => 'trending-up',
            ],
            [
                'title' => 'Confidential and secure.',
                'description' => 'Strict institutional confidentiality protocols and encrypted cloud systems safeguard your sensitive financial data.',
                'icon' => 'lock',
            ],
        ];
    }

    /**
     * 5-step engagement process.
     *
     * @return array<int, array<string, string>>
     */
    public static function howWeWork(): array
    {
        return [
            [
                'step' => '01',
                'title' => 'Discovery & Assessment',
                'description' => 'We review your current bookkeeping, systems, and reporting needs.',
            ],
            [
                'step' => '02',
                'title' => 'Setup & Migration',
                'description' => 'We set up or clean up your Xero (or other cloud platform) file, bank feeds, and chart of accounts.',
            ],
            [
                'step' => '03',
                'title' => 'Ongoing Bookkeeping',
                'description' => 'Our team maintains your books on a regular cycle that suits your business.',
            ],
            [
                'step' => '04',
                'title' => 'Analytics & Reporting',
                'description' => 'We layer AI-aided dashboards and reports on your data for clear, real-time insight.',
            ],
            [
                'step' => '05',
                'title' => 'Advisory Check-ins',
                'description' => 'We meet with you regularly to walk through the numbers and support your decisions.',
            ],
        ];
    }

    /**
     * Home page FAQs for SEO FAQPage structured data and user clarity.
     *
     * @return array<int, array<string, string>>
     */
    public static function homeFaqs(): array
    {
        return [
            [
                'q' => 'Who is DAS KAPITAL LIMITED (Kapital PNG)?',
                'a' => 'DAS KAPITAL LIMITED is a Port Moresby-based consulting firm in Vision City, Waigani with a long-standing track record in accounting, bookkeeping, finance, and business advisory across Papua New Guinea, delivering Xero cloud bookkeeping and AI-aided financial analytics under Kapital PNG.',
            ],
            [
                'q' => 'What cloud accounting software do you specialise in?',
                'a' => 'We specialise in Xero and other leading cloud accounting platforms, including full system setup, migration from manual records or legacy software, bank feed configuration, and third-party app integrations.',
            ],
            [
                'q' => 'Do you support PNG SMEs outside Port Moresby?',
                'a' => 'Yes. Because our bookkeeping and AI-aided dashboards operate in the cloud, we support SMEs, NGOs, and commercial teams in Port Moresby, Lae, Mt Hagen, Kokopo, and across Papua New Guinea.',
            ],
            [
                'q' => 'How do I get started with a Discovery Assessment?',
                'a' => 'You can book a Discovery Assessment online via our consultation form, call our Port Moresby desk on +675 75388212, or email daskapitalltd@gmail.com.',
            ],
        ];
    }

    public static function findServiceBySlug(string $slug): ?array
    {
        foreach (self::services() as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }

    public static function findSectorBySlug(string $slug): ?array
    {
        foreach (self::sectors() as $sector) {
            if ($sector['slug'] === $slug) {
                return $sector;
            }
        }

        return null;
    }
}
