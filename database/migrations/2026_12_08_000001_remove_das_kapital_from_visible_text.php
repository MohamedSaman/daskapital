<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kapital PNG is the only visible name. Rewrites stored service, sector and
     * article text that still names the legal entity. Rows are matched on id;
     * nothing is added or deleted.
     */
    private const PHRASES = [
        "Access to Das Kapital Limited's wider services" => 'Access to our wider services',
        "through Das Kapital Limited's wider tax" => 'through our wider tax',
        "backed by Das Kapital Limited's accounting" => 'backed by our accounting',
    ];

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

                    if (! is_string($value) || stripos($value, 'das kapital') === false) {
                        continue;
                    }

                    $updated = strtr($value, self::PHRASES);

                    // Article copy and SEO fields: any remaining mention, in any case, becomes the brand.
                    if ($table === 'posts') {
                        $updated = (string) preg_replace('/\bdas kapital(?: limited)?\b/i', 'Kapital PNG', $updated);
                    }

                    if ($updated !== $value) {
                        $changes[$column] = $updated;
                    }
                }

                if ($changes !== []) {
                    DB::table($table)->where('id', $row->id)->update($changes);
                }
            });
        }

        Cache::forget('dk_services');
        Cache::forget('dk_sectors');
    }

    public function down(): void
    {
        // Wording change only; not reversed.
    }
};
