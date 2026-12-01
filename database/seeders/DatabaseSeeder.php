<?php

namespace Database\Seeders;

use App\Data\CorporateProfile;
use App\Models\Post;
use App\Models\Sector;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kapitalpng.com'],
            [
                'name' => 'DAS KAPITAL Admin',
                'password' => Hash::make('KapitalAdmin2026!'),
                'email_verified_at' => now(),
            ]
        );

        foreach (CorporateProfile::defaultServices() as $index => $item) {
            Service::updateOrCreate(
                ['key' => $item['id']],
                [
                    'slug' => $item['slug'],
                    'code' => $item['code'],
                    'title' => $item['title'],
                    'short_title' => $item['shortTitle'],
                    'icon' => $item['icon'],
                    'image' => $item['image'],
                    'fallback_image' => $item['fallbackImage'],
                    'image_alt' => $item['imageAlt'],
                    'tagline' => $item['tagline'],
                    'badge' => $item['badge'],
                    'seo_title' => $item['seoTitle'],
                    'seo_description' => $item['seoDescription'],
                    'highlights' => $item['highlights'],
                    'deliverables' => $item['deliverables'],
                    'faqs' => $item['faqs'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        foreach (CorporateProfile::defaultSectors() as $index => $item) {
            Sector::updateOrCreate(
                ['key' => $item['id']],
                [
                    'slug' => $item['slug'],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'icon' => $item['icon'],
                    'kpi_focus' => $item['kpiFocus'],
                    'image' => $item['image'],
                    'fallback_image' => $item['fallbackImage'],
                    'seo_title' => $item['seoTitle'],
                    'seo_description' => $item['seoDescription'],
                    'pain_points' => $item['painPoints'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        $settings = [
            'entity_name' => CorporateProfile::ENTITY_NAME,
            'brand_name' => CorporateProfile::BRAND_NAME,
            'address' => CorporateProfile::ADDRESS,
            'phone' => CorporateProfile::PHONE,
            'email' => CorporateProfile::EMAIL,
            'mission' => CorporateProfile::MISSION,
            'vision' => CorporateProfile::VISION,
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $posts = [
            [
                'slug' => 'xero-cloud-bookkeeping-png-gst-compliance',
                'title' => 'How Papua New Guinea SMEs Streamline GST & Bank Reconciliations with Xero',
                'category' => 'Xero & PNG Compliance',
                'excerpt' => 'Moving off manual spreadsheets into structured Xero bank feeds cuts month-end close time and eliminates last-minute PNG GST surprises.',
                'body' => "Many growing enterprises in Port Moresby, Lae, and Mt Hagen still reconcile bank statements manually in spreadsheets at the end of each month. By the time figures are compiled, cashflow decisions are already weeks behind reality.\n\nSetting up Xero around Papua New Guinea tax codes and structured bank feeds gives owners live visibility over operating cash (PGK), supplier payables, and upcoming GST liabilities.\n\nAt DAS KAPITAL LIMITED, our onboarding workflow cleans up historical charts of accounts, establishes clear AP/AR tracking, and maintains daily, weekly, or monthly reconciliations so your statutory schedules are always audit-ready.",
                'seo_title' => 'Xero Cloud Bookkeeping & PNG GST Compliance Guide | DAS KAPITAL LIMITED',
                'seo_description' => 'Learn how PNG SMEs streamline bank reconciliations, payroll, and IRC GST reporting using Xero cloud bookkeeping with DAS KAPITAL LIMITED.',
                'read_minutes' => 4,
                'published_at' => now()->subDays(10),
            ],
            [
                'slug' => 'ai-aided-financial-analytics-for-png-business-owners',
                'title' => 'AI-Aided Financial Analytics: Turning Xero Ledgers into Plain-Language Insight',
                'category' => 'AI Analytics',
                'excerpt' => 'Raw accounting ledgers rarely answer why margins shifted or freight costs spiked. AI-aided variance detection bridges the gap for busy SME leaders.',
                'body' => "Traditional bookkeeping looks backward—producing static Profit & Loss reports weeks after month-end. Modern PNG businesses need forward-looking clarity.\n\nBy layering AI-aided analytics on top of clean Xero transaction feeds, DAS KAPITAL LIMITED surfaces duplicate supplier bills, unusual freight or customs variances, and 90-day cash runway shifts before they impact liquidity.\n\nEvery insight is reviewed by qualified Port Moresby accounting specialists and delivered in plain English—so directors and managers can act immediately without decoding complex spreadsheets.",
                'seo_title' => 'AI-Aided Financial Analytics for PNG SMEs | DAS KAPITAL LIMITED',
                'seo_description' => 'Discover how AI-aided anomaly detection, 90-day cashflow forecasting, and plain-language executive summaries help PNG business owners act faster.',
                'read_minutes' => 5,
                'published_at' => now()->subDays(5),
            ],
            [
                'slug' => 'migrating-from-excel-or-legacy-software-to-xero-port-moresby',
                'title' => 'Checklist for Migrating Off Manual Books & Legacy Software to Xero in PNG',
                'category' => 'Setup & Migration',
                'excerpt' => 'A clean Xero transition starts with opening balance verification, GST code mapping, and practical staff training tailored to your team.',
                'body' => "Transitioning from paper ledgers, Excel workbooks, or desktop accounting software does not have to disrupt daily trading.\n\nOur five-step migration checklist covers: (1) Discovery & systems assessment, (2) Chart of accounts redesign, (3) Verified opening balances & open debtor/creditor cutover, (4) Bank feed & POS/inventory app connections, and (5) Role-based training for Port Moresby and regional staff.\n\nWhether you run a retail store, import/export operation, NGO, or agricultural enterprise, a structured setup ensures clean data from day one.",
                'seo_title' => 'Migrating from Manual Books to Xero in Port Moresby | DAS KAPITAL LIMITED',
                'seo_description' => 'Step-by-step checklist for migrating from spreadsheets or legacy accounting software into Xero in Papua New Guinea.',
                'read_minutes' => 4,
                'published_at' => now()->subDays(2),
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                array_merge($post, ['is_published' => true])
            );
        }

        SiteSetting::clearCache();
    }
}
