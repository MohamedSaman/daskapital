<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The cloud bookkeeping photo showed US tax forms. The service page
     * shows no photo when the image is empty.
     */
    public function up(): void
    {
        DB::table('services')
            ->where('key', 'cloud-bookkeeping')
            ->update(['image' => '', 'fallback_image' => '', 'image_alt' => '']);

        Cache::forget('dk_services');
    }

    public function down(): void
    {
        // The photo files are deleted; nothing to restore.
    }
};
