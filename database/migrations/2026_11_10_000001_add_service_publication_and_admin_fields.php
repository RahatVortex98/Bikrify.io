<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->boolean('is_published')->default(true)->index();
        });

        $services = DB::table('services')->get(['id', 'title', 'intro', 'data']);
        $ids = $services->pluck('id');

        foreach ($services as $service) {
            $data = json_decode((string) $service->data, true);
            $data = is_array($data) ? $data : [];

            $data += [
                'h1' => $service->title,
                'nav_title' => $service->title,
                'seo_title' => $service->title.' | Bikrify',
                'meta_description' => $service->intro,
                'problems' => [],
                'solutions' => [],
                'caps' => [],
                'sections' => [],
                'faq' => [],
                'steps' => [],
                'pricing_text' => 'Pricing depends on modules, users, and branches. We give a fixed quote after a short discovery call.',
                'related_services' => $ids->reject(fn ($id) => $id === $service->id)->values()->all(),
            ];

            DB::table('services')->where('id', $service->id)->update([
                'data' => json_encode($data, JSON_THROW_ON_ERROR),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('is_published');
        });
    }
};
