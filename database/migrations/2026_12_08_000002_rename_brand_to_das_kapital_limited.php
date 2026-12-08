<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * "Kapital PNG" was not approved as a business name, so the site trades as
     * Das Kapital Limited. Rewrites stored service, sector and article text:
     * a "| Kapital PNG" title suffix becomes "| Das Kapital" and every other
     * mention becomes "Das Kapital Limited". Rows are matched on id; nothing
     * is added or deleted.
     */
    public function up(): void
    {
        foreach (['services', 'sectors', 'posts'] as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $columns = array_values(array_filter(
                Schema::getColumnListing($table),
                fn (string $column) => ! in_array($column, ['id', 'created_at', 'updated_at', 'published_at'], true),
            ));

            DB::table($table)->orderBy('id')->each(function ($row) use ($table, $columns) {
                $changes = [];

                foreach ($columns as $column) {
                    $value = $row->{$column} ?? null;

                    if (! is_string($value) || stripos($value, 'kapital png') === false) {
                        continue;
                    }

                    $updated = (string) preg_replace('/\|\s*kapital png\b/i', '| Das Kapital', $value);
                    $updated = (string) preg_replace('/\bkapital png\b/i', 'Das Kapital Limited', $updated);

                    if ($updated !== $value) {
                        $changes[$column] = $updated;
                    }
                }

                if ($changes !== []) {
                    DB::table($table)->where('id', $row->id)->update($changes);
                }
            });
        }

        if (Schema::hasTable('site_settings')) {
            DB::table('site_settings')->where('key', 'brand_name')->update(['value' => 'Das Kapital Limited']);
        }

        Cache::forget('dk_site_settings');
        Cache::forget('dk_services');
        Cache::forget('dk_sectors');
    }

    public function down(): void
    {
        // Wording change only; not reversed.
    }
};
