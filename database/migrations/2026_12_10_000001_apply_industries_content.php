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
     * INDUSTRIES.md (client document, 10 December 2026): eight industries in a new order.
     * Each stores its focus line, description, "How we help" list and outcome line.
     * The six that stay are updated on their key (Professional practices is renamed, same slug),
     * Construction and contracting and Mining and resource-sector suppliers are added, and
     * Start-ups is removed (its URL redirects to /industries). The industry pages no longer
     * list common problems or matched services, so pain_points and service_keys are dropped.
     */
    public function up(): void
    {
        Schema::table('sectors', function (Blueprint $table) {
            $table->string('focus_line')->nullable()->after('short_name');
            $table->json('how_we_help')->nullable()->after('description');
            $table->text('outcome')->nullable()->after('how_we_help');
        });

        Schema::table('sectors', function (Blueprint $table) {
            $table->dropColumn(['pain_points', 'service_keys']);
        });

        DB::table('sectors')->where('key', 'startups')->delete();

        $now = now();
        foreach (CorporateProfile::defaultSectors() as $index => $item) {
            $row = $this->encode(CorporateProfile::sectorRow($item)) + ['sort_order' => $index + 1, 'updated_at' => $now];

            if (DB::table('sectors')->where('key', $item['id'])->exists()) {
                DB::table('sectors')->where('key', $item['id'])->update($row);
            } else {
                DB::table('sectors')->insert($row + ['key' => $item['id'], 'is_active' => true, 'created_at' => $now]);
            }
        }

        Cache::forget('dk_sectors');
    }

    /**
     * Restores the columns (pain_points and service_keys come back nullable) and removes the
     * two added industries. The Start-ups row and the old wording are not restored.
     */
    public function down(): void
    {
        DB::table('sectors')->whereIn('key', ['construction', 'mining'])->delete();

        Schema::table('sectors', function (Blueprint $table) {
            $table->json('pain_points')->nullable()->after('seo_description');
            $table->json('service_keys')->nullable()->after('pain_points');
        });

        Schema::table('sectors', function (Blueprint $table) {
            $table->dropColumn(['focus_line', 'how_we_help', 'outcome']);
        });

        Cache::forget('dk_sectors');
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
