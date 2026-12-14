<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Client text changes, 14 December 2026 (batch 15): "Professional practices" becomes
     * "Professional services", with a new client list and a new slug (the old URL redirects in
     * routes/web.php).
     *
     * Each column changes only while it still holds the previous default, so wording edited in the
     * admin is kept. On a fresh migrate the industries migration already writes the new values from
     * CorporateProfile, and this finds nothing to change.
     */
    private const CHANGES = [
        'name' => ['Professional practices', 'Professional services'],
        'short_name' => ['Professional practices', 'Professional services'],
        'description' => [
            'Consultancies, law and accounting firms, clinics and agencies sell time and expertise. Revenue is lost when time is not billed or invoices are not chased.',
            'Consultancies, law firms, medical clinics and practices, architecture and engineering firms, and agencies sell time and expertise. Revenue is lost when time is not billed or invoices are not chased.',
        ],
        'seo_title' => [
            'Bookkeeping for professional firms in PNG | Das Kapital',
            'Bookkeeping for professional services in PNG | Das Kapital',
        ],
        'seo_description' => [
            'Bookkeeping for professional practices in Papua New Guinea: billable time, unpaid invoices and cash flow.',
            'Bookkeeping for professional services in Papua New Guinea: billable time, unpaid invoices and cash flow.',
        ],
        'slug' => ['professional-practices-consultancies-png', 'professional-services-png'],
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
        foreach (self::CHANGES as $column => $values) {
            // A slug is unique: never take one another industry already uses.
            if ($column === 'slug' && DB::table('sectors')->where('slug', $values[$to])->exists()) {
                continue;
            }

            DB::table('sectors')
                ->where('key', 'professional')
                ->where($column, $values[$from])
                ->update([$column => $values[$to], 'updated_at' => now()]);
        }

        Cache::forget('dk_sectors');
    }
};
