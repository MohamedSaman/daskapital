<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Client text changes, 14 December 2026 (batch 15): service copy no longer ties the work to
     * Xero alone. Cloud bookkeeping (summary, tagline, meta description, first deliverable) and
     * AI-aided financial analytics (meta description, software FAQ answer).
     *
     * Text columns change only while they still hold the previous default. In the JSON lists only
     * the one matching item is replaced, so other items and any admin edits are kept. On a fresh
     * migrate the earlier copy migrations already write the new values from CorporateProfile, and
     * this finds nothing to change.
     */
    private const TEXT = [
        'cloud-bookkeeping' => [
            'summary' => [
                'Your books kept current in Xero, with bank reconciliations, payables, receivables, payroll and GST support.',
                'Your books kept current in your cloud accounting platform, with bank reconciliations, payables, receivables, payroll and GST support.',
            ],
            'tagline' => [
                'Accurate, up-to-date books kept directly in Xero or your cloud accounting system, so you always know where your business stands. For owners who are behind on their books, or tired of doing them themselves.',
                'Accurate, up-to-date books kept directly in your cloud accounting platform, so you always know where your business stands. For owners who are behind on their books, or tired of doing them themselves.',
            ],
            'seo_description' => [
                'Books kept current in Xero on a daily, weekly or monthly cycle, with payroll, GST and reconciliations handled.',
                'Books kept current in your cloud accounting platform on a daily, weekly or monthly cycle, with payroll, GST and reconciliations handled.',
            ],
        ],
        'ai-analytics' => [
            'seo_description' => [
                'Reports, dashboards and cash flow forecasts built on your Xero data, with a plain-language summary every month.',
                'Reports, dashboards and cash flow forecasts built on your cloud accounting data, with a plain-language summary every month.',
            ],
        ],
    ];

    private const DELIVERABLE = [
        'Daily, weekly or monthly bookkeeping in Xero and other cloud platforms',
        'Daily, weekly or monthly bookkeeping on Xero, MYOB, QuickBooks, Zoho and other cloud platforms',
    ];

    private const FAQ_ANSWER = [
        'It works with Xero and other cloud accounting platforms. If your books are not in the cloud yet, we start with setup and migration.',
        'It works with Xero, MYOB, QuickBooks, Zoho and other cloud accounting platforms. If your books are not in the cloud yet, we start with setup and migration.',
    ];

    public function up(): void
    {
        $this->apply(0, 1);
    }

    public function down(): void
    {
        $this->apply(1, 0);
    }

    private function apply(int $from, int $to): void
    {
        $now = now();

        foreach (self::TEXT as $key => $columns) {
            foreach ($columns as $column => $values) {
                DB::table('services')
                    ->where('key', $key)
                    ->where($column, $values[$from])
                    ->update([$column => $values[$to], 'updated_at' => $now]);
            }
        }

        $this->replaceInList('cloud-bookkeeping', 'deliverables', fn ($item) => $item === self::DELIVERABLE[$from] ? self::DELIVERABLE[$to] : $item);

        $this->replaceInList('ai-analytics', 'faqs', function ($item) use ($from, $to) {
            if (is_array($item) && ($item['a'] ?? null) === self::FAQ_ANSWER[$from]) {
                $item['a'] = self::FAQ_ANSWER[$to];
            }

            return $item;
        });

        Cache::forget('dk_services');
    }

    /**
     * Maps one service's JSON list item by item and writes it back only if something changed.
     */
    private function replaceInList(string $key, string $column, callable $map): void
    {
        $json = DB::table('services')->where('key', $key)->value($column);
        $list = is_string($json) ? json_decode($json, true) : null;

        if (! is_array($list)) {
            return;
        }

        $mapped = array_map($map, $list);

        if ($mapped !== $list) {
            DB::table('services')->where('key', $key)->update([$column => json_encode($mapped), 'updated_at' => now()]);
        }
    }
};
