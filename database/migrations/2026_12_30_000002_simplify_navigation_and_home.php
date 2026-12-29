<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Shorter main menu: the logo already leads home, and hosting moves to the footer.
 * The home page names three concrete services. Everything here is only hidden and can be shown again from the panel.
 */
return new class extends Migration
{
    public function up(): void
    {
        $header = DB::table('menus')->where('location', 'header')->value('id');
        $footer = DB::table('menus')->where('location', 'footer')->value('id');

        DB::table('menu_items')->where('menu_id', $header)->whereIn('route_name', ['home', 'hosting'])->update(['is_visible' => false]);

        DB::table('services')->whereIn('slug', ['systems-analysis', 'ui-ux-design', 'saas-platforms'])->update(['show_on_homepage' => false]);

        if ($footer && ! DB::table('menu_items')->where('menu_id', $footer)->where('route_name', 'hosting')->exists()) {
            DB::table('menu_items')->insert([
                'menu_id' => $footer, 'title' => 'الاستضافة والسيرفرات', 'route_name' => 'hosting', 'url' => '/hosting',
                'target' => '_self', 'is_visible' => true, 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $header = DB::table('menus')->where('location', 'header')->value('id');

        DB::table('menu_items')->where('menu_id', $header)->whereIn('route_name', ['home', 'hosting'])->update(['is_visible' => true]);
        DB::table('services')->whereIn('slug', ['systems-analysis', 'ui-ux-design', 'saas-platforms'])->update(['show_on_homepage' => true]);
    }
};
