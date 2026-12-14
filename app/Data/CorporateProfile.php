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
    public const ENTITY_NAME = 'Das Kapital Limited';

    public const BRAND_NAME = self::ENTITY_NAME;

    /** Short form, only where space is tight: page titles and the hero report header. */
    public const SHORT_NAME = 'Das Kapital';

    public const ADDRESS = 'P.O. Box 414, Vision City, Waigani, Port Moresby, Papua New Guinea';

    public const PHONE = '+675 7538 8212';

    public const PHONE_URI = 'tel:+67575388212';

    public const EMAIL = 'daskapitalltd@gmail.com';

    public const MISSION = 'To empower Papua New Guinean businesses including SMEs with accurate, real-time, cloud-based financial information and AI-aided insights, so business owners can make faster, better-informed decisions and spend less time chasing spreadsheets.';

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
     * The four services, worded as in COPY.md (client-approved copy, v1).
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
                'title' => 'Cloud bookkeeping',
                'shortTitle' => 'Cloud bookkeeping',
                'icon' => 'cloud',
                // No photo: the previous one showed US tax forms.
                'image' => '',
                'fallbackImage' => '',
                'imageAlt' => '',
                'summary' => 'Your books kept current in your cloud accounting platform, with bank reconciliations, payables, receivables, payroll and GST support.',
                'linkLabel' => 'Read about cloud bookkeeping',
                'tagline' => 'Accurate, up-to-date books kept directly in your cloud accounting platform, so you always know where your business stands. For owners who are behind on their books, or tired of doing them themselves.',
                'badge' => '',
                'seoTitle' => 'Cloud bookkeeping in Port Moresby and PNG | Das Kapital',
                'seoDescription' => 'Books kept current in your cloud accounting platform on a daily, weekly or monthly cycle, with payroll, GST and reconciliations handled.',
                'highlights' => [],
                'deliverables' => [
                    'Daily, weekly or monthly bookkeeping on Xero, MYOB, QuickBooks, Zoho and other cloud platforms',
                    'Bank feed setup and reconciliations',
                    'Accounts payable and receivable',
                    'Payroll processing and compliance support',
                    'Chart of accounts design and clean-up',
                    'GST and statutory reporting support',
                ],
                'outcomes' => [
                    'Reconciled accounts on the cycle you choose',
                    'A monthly profit and loss statement and balance sheet',
                    'A short note on anything that needs your attention',
                ],
                'faqs' => [
                    ['q' => 'Do I need to be on Xero already?', 'a' => 'No. If you use spreadsheets or other software, we move you onto Xero first. See Xero setup and migration.'],
                    ['q' => 'How often will you update my books?', 'a' => 'Daily, weekly or monthly. We agree the cycle with you, based on how many transactions you have and how often you need reports.'],
                    ['q' => 'Can you help with GST?', 'a' => 'Yes. We keep your records ready for GST and statutory reporting, and support you with your returns.'],
                    ['q' => 'Do you process payroll?', 'a' => 'Yes. Payroll processing and compliance support are part of the service.'],
                    ['q' => 'How do you keep my data confidential?', 'a' => 'We follow strict confidentiality procedures and work inside secure cloud systems.'],
                    ['q' => 'What does it cost?', 'a' => 'It depends on your transaction volume and how often you need your books updated. We give you a quote after the assessment.'],
                ],
                'related' => [
                    ['label' => 'AI-aided financial analytics', 'path' => '/services/ai-financial-analytics'],
                    ['label' => 'Retail, trade and services', 'path' => '/industries/retail-trade-services-png'],
                ],
            ],
            [
                'id' => 'ai-analytics',
                'slug' => 'ai-financial-analytics',
                'code' => '02',
                'title' => 'AI-aided financial analytics',
                'shortTitle' => 'AI-aided financial analytics',
                'icon' => 'bar-chart-3',
                'image' => '/images/services/ai-analytics.webp',
                'fallbackImage' => '/images/services/ai-analytics.jpg',
                'imageAlt' => 'A laptop showing charts on a reporting dashboard',
                'summary' => 'Reports and dashboards that show cash flow, trends and anything unusual, explained in plain language.',
                'linkLabel' => 'Read about financial analytics',
                'tagline' => 'We use AI tools on your accounting data to produce clear reports, and our team checks and explains them. You get the numbers that matter, and what they mean for your business.',
                'badge' => '',
                'seoTitle' => 'Management reports and cash flow forecasts | Das Kapital',
                'seoDescription' => 'Reports, dashboards and cash flow forecasts built on your cloud accounting data, with a plain-language summary every month.',
                'highlights' => [],
                'deliverables' => [
                    'Management reports and performance dashboards',
                    'Cash flow monitoring, trends and forecasts',
                    'Automatic checks for unusual transactions and variances',
                    'KPIs that fit your industry',
                    'Plain-language summaries for non-accountants',
                    'Scenario planning and budget-versus-actual analysis',
                ],
                'outcomes' => [],
                'faqs' => [
                    ['q' => 'What does "AI-aided" mean?', 'a' => 'Software reviews your transactions to spot trends, duplicates and unusual entries faster than a person could. Our team checks the results before they reach you.'],
                    ['q' => 'Do I need to change my accounting software?', 'a' => 'It works with Xero, MYOB, QuickBooks, Zoho and other cloud accounting platforms. If your books are not in the cloud yet, we start with setup and migration.'],
                    ['q' => 'What will the reports look like?', 'a' => 'A monthly report with your key figures and a one-page summary in plain English.'],
                ],
                'related' => [
                    ['label' => 'Cloud bookkeeping', 'path' => '/services/cloud-bookkeeping-png'],
                    ['label' => 'Advisory and outsourced support', 'path' => '/services/advisory-outsourced-support'],
                ],
            ],
            [
                'id' => 'setup-migration',
                'slug' => 'xero-setup-migration',
                'code' => '03',
                'title' => 'Xero setup and migration',
                'shortTitle' => 'Xero setup and migration',
                'icon' => 'refresh-cw',
                'image' => '/images/services/setup-migration.webp',
                'fallbackImage' => '/images/services/setup-migration.jpg',
                'imageAlt' => 'A team working on laptops around a shared table',
                'summary' => 'We move you from spreadsheets or older software onto Xero, set up bank feeds and train your staff.',
                'linkLabel' => 'Read about Xero setup',
                'tagline' => 'End-to-end help moving your business onto Xero or another cloud platform, or getting more out of the system you already use.',
                'badge' => '',
                'seoTitle' => 'Xero setup and migration in PNG | Das Kapital',
                'seoDescription' => 'Move from spreadsheets or older software onto Xero, with bank feeds, apps and staff training set up for you.',
                'highlights' => [],
                'deliverables' => [
                    'Needs assessment and platform recommendation',
                    'Migration from manual records or older software',
                    'System setup, apps and integrations',
                    'Bank feed setup',
                    'Staff training and ongoing support',
                ],
                'outcomes' => [],
                'faqs' => [
                    ['q' => 'How long does a move to Xero take?', 'a' => 'It depends on how many years of records you have and how clean they are.'],
                    ['q' => 'Which systems can you move us from?', 'a' => 'Manual records, spreadsheets and older accounting software.'],
                    ['q' => 'Can my bank account connect to Xero?', 'a' => 'Kina Bank offers a Xero bank feed for its business customers.'],
                    ['q' => 'Will my staff need training?', 'a' => "Yes, and it's included. We train your team on the tasks they'll do day to day."],
                ],
                'related' => [
                    ['label' => 'Cloud bookkeeping', 'path' => '/services/cloud-bookkeeping-png'],
                    ['label' => 'Industries we work with', 'path' => '/industries'],
                ],
            ],
            [
                'id' => 'advisory-support',
                'slug' => 'advisory-outsourced-support',
                'code' => '04',
                'title' => 'Advisory and outsourced support',
                'shortTitle' => 'Advisory and outsourced support',
                'icon' => 'compass',
                'image' => '/images/services/advisory-support.webp',
                'fallbackImage' => '/images/services/advisory-support.jpg',
                'imageAlt' => 'Two colleagues celebrating at a desk with a laptop and reports',
                'summary' => "Budgets, forecasts and a finance team you don't have to hire.",
                'linkLabel' => 'Read about advisory support',
                'tagline' => 'Practical advice that helps you act on your numbers, and a finance function you can hand over instead of hiring.',
                'badge' => '',
                'seoTitle' => 'Outsourced accounting and advisory in PNG | Das Kapital',
                'seoDescription' => 'Budgets, forecasts, performance reviews and an outsourced finance function for growing businesses in PNG.',
                'highlights' => [],
                'deliverables' => [
                    'Financial planning, budgeting and forecasting',
                    'An outsourced finance function for growing businesses',
                    'Business performance reviews',
                    'Access to our wider services: tax, import and export, and business advisory',
                    'Advice on digital systems: technology choices, cybersecurity, and data and AI',
                ],
                'outcomes' => [],
                'faqs' => [
                    ['q' => 'How is this different from bookkeeping?', 'a' => 'Bookkeeping keeps your records current. Advisory and outsourced support goes further: budgets, forecasts, reports for your board or donors, and advice on decisions.'],
                    ['q' => 'Can you help with tax?', 'a' => 'Yes, through our wider tax and advisory services.'],
                    ['q' => 'Do you work with businesses outside Port Moresby?', 'a' => 'Yes. Because we work in the cloud, we can support businesses anywhere in Papua New Guinea.'],
                ],
                'related' => [
                    ['label' => 'AI-aided financial analytics', 'path' => '/services/ai-financial-analytics'],
                    ['label' => 'NGOs and not-for-profits', 'path' => '/industries/ngos-not-for-profit-png'],
                ],
            ],
        ];
    }

    /**
     * Database columns for one default service (seeder and copy migration).
     *
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    public static function serviceRow(array $item): array
    {
        return [
            'slug' => $item['slug'],
            'code' => $item['code'],
            'title' => $item['title'],
            'short_title' => $item['shortTitle'],
            'icon' => $item['icon'],
            'image' => $item['image'],
            'fallback_image' => $item['fallbackImage'],
            'image_alt' => $item['imageAlt'],
            'summary' => $item['summary'],
            'link_label' => $item['linkLabel'],
            'tagline' => $item['tagline'],
            'badge' => $item['badge'],
            'seo_title' => $item['seoTitle'],
            'seo_description' => $item['seoDescription'],
            'highlights' => $item['highlights'],
            'deliverables' => $item['deliverables'],
            'outcomes' => $item['outcomes'],
            'faqs' => $item['faqs'],
            'related' => $item['related'],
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

        return array_map(fn (array $sector) => $sector + ['seoDescription' => self::sectorSeoDescription($sector)], self::defaultSectors());
    }

    /**
     * The eight industries, worded exactly as in INDUSTRIES.md (client document received 10 December 2026),
     * in that order. "focusLine" is the short line under each tile and the page lead; "description",
     * "howWeHelp" and "outcome" fill the industry page.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultSectors(): array
    {
        return [
            [
                'id' => 'retail',
                'slug' => 'retail-trade-services-png',
                'name' => 'Retail, trade and services',
                'shortName' => 'Retail, trade and services',
                'focusLine' => 'Point-of-sale records, stock, daily bank reconciliations and margins',
                'description' => 'Busy shops, wholesalers and service businesses handle many small transactions every day. Cash, mobile and bank payments need to match your sales, and stock needs to match your records.',
                'howWeHelp' => [
                    'Daily sales and bank reconciliation',
                    'Stock tracking and margin reporting by product',
                    'GST preparation and filing support',
                    'Supplier payment and credit tracking',
                ],
                'outcome' => 'Know which products make money and where cash is going, without waiting until month-end.',
                'icon' => 'store',
                'kpiFocus' => '',
                'image' => '/images/sectors/retail.webp',
                'fallbackImage' => '/images/sectors/retail.jpg',
                'seoTitle' => 'Bookkeeping for retail and trade in PNG | Das Kapital',
            ],
            [
                'id' => 'import-export',
                'slug' => 'import-export-businesses-png',
                'name' => 'Import and export',
                'shortName' => 'Import and export',
                'focusLine' => 'Landed costs, exchange rates and supplier payments',
                'description' => 'Importers and exporters deal with freight, duties, currency movements and long supplier payment cycles. Without accurate costing, a profitable-looking shipment can lose money.',
                'howWeHelp' => [
                    'Landed cost calculation per shipment',
                    'Foreign currency recording and exchange gain/loss tracking',
                    'Supplier and customer payment schedules',
                    'Records ready for customs, bank and tax queries',
                ],
                'outcome' => 'See the true cost and profit of every shipment.',
                'icon' => 'ship',
                'kpiFocus' => '',
                'image' => '/images/sectors/import-export.webp',
                'fallbackImage' => '/images/sectors/import-export.jpg',
                'seoTitle' => 'Bookkeeping for import and export in PNG | Das Kapital',
            ],
            [
                'id' => 'construction',
                'slug' => 'construction-contracting-png',
                'name' => 'Construction and contracting',
                'shortName' => 'Construction and contracting',
                'focusLine' => 'Job costing, progress claims, retentions and subcontractor payments',
                'description' => 'Contractors carry large costs before they are paid. Late progress claims, untracked variations and mixed-up job costs can quietly drain cash.',
                'howWeHelp' => [
                    'Job-by-job costing and profitability reports',
                    'Progress claim and retention tracking',
                    'Subcontractor and supplier payment records',
                    'Payroll for site and office staff',
                    'Cash-flow forecasts for upcoming projects',
                ],
                'outcome' => 'Know which jobs make money before the next tender.',
                'icon' => 'hard-hat',
                'kpiFocus' => '',
                'image' => '/images/industries/construction-contracting-png.webp',
                'fallbackImage' => '/images/sectors/construction.jpg',
                'seoTitle' => 'Bookkeeping for construction in PNG | Das Kapital',
            ],
            [
                'id' => 'mining',
                'slug' => 'mining-resource-suppliers-png',
                'name' => 'Mining and resource-sector suppliers',
                'shortName' => 'Mining and resource-sector suppliers',
                'focusLine' => 'Invoicing large clients, contract compliance and multi-currency records',
                'description' => 'Businesses supplying mines, energy projects and their contractors, such as catering, security, transport, equipment hire and landowner companies, work to strict contract and audit requirements.',
                'howWeHelp' => [
                    'Clean, timely invoicing and receivables follow-up',
                    'Contract and project-based income tracking',
                    'Multi-currency record keeping',
                    'Records prepared for client, bank and tax audits',
                    'Cash-flow forecasting around payment terms',
                ],
                'outcome' => 'Be ready when your client\'s auditors, or your bank, ask for your records.',
                'icon' => 'pickaxe',
                'kpiFocus' => '',
                'image' => '/images/industries/mining-resource-suppliers-png.webp',
                'fallbackImage' => '/images/sectors/mining.jpg',
                'seoTitle' => 'Bookkeeping for mining suppliers in PNG | Das Kapital',
            ],
            [
                'id' => 'professional',
                'slug' => 'professional-services-png',
                'name' => 'Professional services',
                'shortName' => 'Professional services',
                'focusLine' => 'Billable time, unpaid invoices and cash flow',
                'description' => 'Consultancies, law firms, medical clinics and practices, architecture and engineering firms, and agencies sell time and expertise. Revenue is lost when time is not billed or invoices are not chased.',
                'howWeHelp' => [
                    'Billable time and invoice tracking',
                    'Debtor ageing and follow-up reports',
                    'Partner and staff payroll',
                    'Monthly profit and cash-flow reports',
                ],
                'outcome' => 'Turn your hours into invoices, and your invoices into cash.',
                'icon' => 'briefcase',
                'kpiFocus' => '',
                'image' => '/images/sectors/professional.webp',
                'fallbackImage' => '/images/sectors/professional.jpg',
                'seoTitle' => 'Bookkeeping for professional services in PNG | Das Kapital',
            ],
            [
                'id' => 'hospitality',
                'slug' => 'hospitality-tourism-operators-png',
                'name' => 'Hospitality and tourism',
                'shortName' => 'Hospitality and tourism',
                'focusLine' => 'Seasonal cash flow, payroll and supplier costs',
                'description' => 'Hotels, guesthouses, restaurants and tour operators face busy and quiet periods, perishable stock and heavy staff costs.',
                'howWeHelp' => [
                    'Seasonal cash-flow planning',
                    'Payroll and roster-cost reporting',
                    'Food, beverage and supplier cost tracking',
                    'Booking and sales reconciliation',
                ],
                'outcome' => 'Plan for the quiet months while you are still in the busy ones.',
                'icon' => 'palmtree',
                'kpiFocus' => '',
                'image' => '/images/sectors/hospitality.webp',
                'fallbackImage' => '/images/sectors/hospitality.jpg',
                'seoTitle' => 'Bookkeeping for hospitality and tourism in PNG | Das Kapital',
            ],
            [
                'id' => 'ngos',
                'slug' => 'ngos-not-for-profit-png',
                'name' => 'NGOs and not-for-profits',
                'shortName' => 'NGOs and not-for-profits',
                'focusLine' => 'Grant tracking, donor reporting and audit readiness',
                'description' => 'Donors expect every kina to be accounted for. Separate funds, restricted grants and reporting deadlines need careful records.',
                'howWeHelp' => [
                    'Grant and project fund tracking',
                    'Donor-ready financial reports',
                    'Expense coding and supporting document files',
                    'Audit-ready records throughout the year',
                ],
                'outcome' => 'Keep donors confident and audits calm.',
                'icon' => 'heart-handshake',
                'kpiFocus' => '',
                'image' => '/images/sectors/ngos.webp',
                'fallbackImage' => '/images/sectors/ngos.jpg',
                'seoTitle' => 'Bookkeeping for NGOs in PNG | Das Kapital',
            ],
            [
                'id' => 'agriculture',
                'slug' => 'agriculture-businesses-png',
                'name' => 'Agriculture',
                'shortName' => 'Agriculture',
                'focusLine' => 'Seasonal income, input costs and cash planning across the year',
                'description' => 'Farms, cooperatives, processors and exporters earn income in seasons but pay costs all year. Crop prices, weather and transport costs add uncertainty.',
                'howWeHelp' => [
                    'Seasonal budgeting and cash planning',
                    'Input, labour and transport cost tracking',
                    'Farmer, buyer and cooperative payment records',
                    'Export sales and currency records',
                ],
                'outcome' => 'Plan the whole year, not just the harvest.',
                'icon' => 'sprout',
                'kpiFocus' => '',
                'image' => '/images/sectors/agriculture.webp',
                'fallbackImage' => '/images/sectors/agriculture.jpg',
                'seoTitle' => 'Bookkeeping for agriculture in PNG | Das Kapital',
            ],
        ];
    }

    /**
     * "Retail, trade and services" -> "retail, trade and services", for use
     * mid-sentence. Names that start with an acronym keep their capitals.
     */
    public static function inSentence(string $name): string
    {
        return preg_match('/^[A-Z]{2,}/', $name) ? $name : lcfirst($name);
    }

    /**
     * Meta description format approved on 7 December 2026.
     *
     * @param  array<string, mixed>  $sector
     */
    public static function sectorSeoDescription(array $sector): string
    {
        return 'Bookkeeping for '.self::inSentence($sector['name']).' in Papua New Guinea: '.lcfirst($sector['focusLine']).'.';
    }

    /**
     * Database columns for one default industry (seeder and copy migration).
     *
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    public static function sectorRow(array $item): array
    {
        return [
            'slug' => $item['slug'],
            'name' => $item['name'],
            'short_name' => $item['shortName'],
            'focus_line' => $item['focusLine'],
            'description' => $item['description'],
            'how_we_help' => $item['howWeHelp'],
            'outcome' => $item['outcome'],
            'icon' => $item['icon'],
            'kpi_focus' => $item['kpiFocus'],
            'image' => $item['image'],
            'fallback_image' => $item['fallbackImage'],
            'seo_title' => $item['seoTitle'],
            'seo_description' => self::sectorSeoDescription($item),
        ];
    }

    /**
     * "Why businesses choose Das Kapital Limited".
     *
     * @return array<int, array<string, string>>
     */
    public static function whyChooseUs(): array
    {
        return [
            ['title' => 'A local team.', 'description' => 'Based in Port Moresby and backed by our accounting and advisory experience.'],
            ['title' => 'Built around cloud accounting.', 'description' => 'We work with Xero, MYOB, QuickBooks, Zoho and other cloud platforms.'],
            ['title' => 'Numbers you can understand.', 'description' => 'Every report comes with a plain-language summary.'],
            ['title' => 'Your books, any time.', 'description' => 'Your accounts are current and available from anywhere.'],
            ['title' => 'Scaled to fit.', 'description' => 'From a one-person business to a growing team.'],
            ['title' => 'Confidential and secure.', 'description' => 'Strict confidentiality and secure cloud systems protect your data.'],
        ];
    }

    /**
     * The 5-step process: "description" for the home page, "what" and
     * "needs" for the /how-we-work table.
     *
     * @return array<int, array<string, string>>
     */
    public static function howWeWork(): array
    {
        return [
            ['title' => 'Discovery and assessment', 'description' => 'We review your current bookkeeping, systems and reporting needs.', 'what' => 'Review your current bookkeeping, systems and reporting needs', 'needs' => 'Access to your current records and a short call'],
            ['title' => 'Setup and migration', 'description' => 'We set up or clean up your cloud accounting file, bank feeds and chart of accounts.', 'what' => 'Set up or clean up your cloud accounting file, bank feeds and chart of accounts', 'needs' => 'Bank access approvals and past records'],
            ['title' => 'Ongoing bookkeeping', 'description' => 'We keep your books current on a daily, weekly or monthly cycle.', 'what' => 'Keep your books current on the cycle you choose', 'needs' => 'Receipts and invoices as they come in'],
            ['title' => 'Analytics and reporting', 'description' => 'You get reports and dashboards that show where your business stands.', 'what' => 'Send reports and dashboards with a plain-language summary', 'needs' => 'The questions you want answered'],
            ['title' => 'Advisory check-ins', 'description' => 'We meet regularly to walk through the numbers with you.', 'what' => 'Walk through the numbers with you regularly', 'needs' => 'Time for the check-in'],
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
