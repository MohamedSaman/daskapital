<?php

use App\Data\CorporateProfile;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * COPY.md v1 (7 December 2026): new fields for the service and industry
     * pages, then the approved wording written into the existing rows.
     * Rows are matched on their key; nothing is added or deleted.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->text('summary')->nullable()->after('tagline');
            $table->string('link_label')->nullable()->after('summary');
            $table->json('outcomes')->nullable()->after('deliverables');
            $table->json('related')->nullable()->after('faqs');
        });

        Schema::table('sectors', function (Blueprint $table) {
            $table->string('short_name')->nullable()->after('name');
            $table->json('service_keys')->nullable()->after('pain_points');
        });

        foreach (CorporateProfile::defaultServices() as $item) {
            DB::table('services')->where('key', $item['id'])->update($this->encode(CorporateProfile::serviceRow($item)));
        }

        // sectorRow() follows the current schema; keep only the columns that exist at this point
        // (focus_line, how_we_help and outcome arrive with the 10 December industries migration).
        $columns = array_flip(Schema::getColumnListing('sectors'));
        foreach (CorporateProfile::defaultSectors() as $item) {
            DB::table('sectors')->where('key', $item['id'])->update($this->encode(array_intersect_key(CorporateProfile::sectorRow($item), $columns)));
        }

        Cache::forget('dk_services');
        Cache::forget('dk_sectors');
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['summary', 'link_label', 'outcomes', 'related']);
        });

        Schema::table('sectors', function (Blueprint $table) {
            $table->dropColumn(['short_name', 'service_keys']);
        });
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    private function encode(array $row): array
    {
        return array_map(fn ($value) => is_array($value) ? json_encode($value) : $value, $row);
    }
};
