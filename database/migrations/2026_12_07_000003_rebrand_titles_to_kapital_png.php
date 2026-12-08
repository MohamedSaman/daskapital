<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kapital PNG leads in titles; Das Kapital Limited is the legal name.
     * Rewrites stored SEO titles and descriptions; article bodies are left alone.
     */
    public function up(): void
    {
        foreach (['posts', 'services', 'sectors'] as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            DB::table($table)->select(['id', 'seo_title', 'seo_description'])->orderBy('id')->each(function ($row) use ($table) {
                DB::table($table)->where('id', $row->id)->update([
                    'seo_title' => str_replace('| DAS KAPITAL LIMITED', '| Kapital PNG', (string) $row->seo_title),
                    'seo_description' => str_replace('DAS KAPITAL LIMITED', 'Kapital PNG', (string) $row->seo_description),
                ]);
            });
        }

        if (Schema::hasTable('site_settings')) {
            DB::table('site_settings')->where('key', 'entity_name')->update(['value' => 'Das Kapital Limited']);
        }

        Cache::forget('dk_services');
        Cache::forget('dk_sectors');
    }

    public function down(): void
    {
        // Brand wording only; nothing to restore.
    }
};
