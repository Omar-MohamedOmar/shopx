<?php

namespace Database\Seeders\Admin;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = array(
            array('id' => '1', 'key' => 'site_name', 'value' => 'Shop', 'created_at' => '2026-01-27 19:57:39', 'updated_at' => '2026-01-27 19:57:39'),
            array('id' => '2', 'key' => 'site_email', 'value' => 'shop@example.com', 'created_at' => '2026-01-27 19:57:39', 'updated_at' => '2026-01-27 19:57:39'),
            array('id' => '3', 'key' => 'site_phone', 'value' => '000-000-0000', 'created_at' => '2026-01-27 19:57:39', 'updated_at' => '2026-01-27 19:57:39'),
            array('id' => '4', 'key' => 'site_currency', 'value' => 'USD', 'created_at' => '2026-01-27 19:57:39', 'updated_at' => '2026-01-27 19:57:39'),
            array('id' => '5', 'key' => 'site_currency_icon', 'value' => '$', 'created_at' => '2026-01-27 19:57:39', 'updated_at' => '2026-01-27 19:57:39'),
            array('id' => '6', 'key' => 'paypal_status', 'value' => 'active', 'created_at' => '2026-01-28 00:15:07', 'updated_at' => '2026-01-28 00:15:07'),
            array('id' => '7', 'key' => 'paypal_mode', 'value' => 'sandbox', 'created_at' => '2026-01-28 00:15:07', 'updated_at' => '2026-01-28 00:15:07'),
            array('id' => '8', 'key' => 'paypal_currency', 'value' => 'USD', 'created_at' => '2026-01-28 00:15:07', 'updated_at' => '2026-01-30 12:29:35'),
            array('id' => '9', 'key' => 'paypal_rate', 'value' => '1', 'created_at' => '2026-01-28 00:15:07', 'updated_at' => '2026-01-28 00:15:07'),
            array('id' => '12', 'key' => 'stripe_status', 'value' => 'active', 'created_at' => '2026-01-30 12:56:02', 'updated_at' => '2026-01-30 12:56:02'),
            array('id' => '13', 'key' => 'stripe_mode', 'value' => 'sandbox', 'created_at' => '2026-01-30 12:56:02', 'updated_at' => '2026-01-30 12:56:25'),
            array('id' => '14', 'key' => 'stripe_currency', 'value' => 'USD', 'created_at' => '2026-01-30 12:56:02', 'updated_at' => '2026-01-30 12:56:02'),
            array('id' => '15', 'key' => 'stripe_rate', 'value' => '1', 'created_at' => '2026-01-30 12:56:02', 'updated_at' => '2026-01-30 12:56:02'),
            array('id' => '34', 'key' => 'admin_commission', 'value' => '15', 'created_at' => '2026-02-02 23:23:01', 'updated_at' => '2026-02-02 23:23:01'),
            array('id' => '35', 'key' => 'site_short_description', 'value' => 'Ea reiciendis sunt a', 'created_at' => '2026-03-22 15:54:11', 'updated_at' => '2026-03-22 15:54:11'),
            array('id' => '36', 'key' => 'site_address', 'value' => 'Qui explicabo Incid', 'created_at' => '2026-03-22 15:54:11', 'updated_at' => '2026-03-22 15:54:11'),
            array('id' => '37', 'key' => 'site_copyright', 'value' => 'Totam voluptatum mol', 'created_at' => '2026-03-22 15:54:11', 'updated_at' => '2026-03-22 15:54:11'),
            array('id' => '38', 'key' => 'site_hours', 'value' => 'Placeat accusamus o', 'created_at' => '2026-03-22 15:54:11', 'updated_at' => '2026-03-22 15:54:11'),
            array('id' => '39', 'key' => 'site_logo', 'value' => 'uploads/c95ff119-4082-4c4c-91d3-3239e78bdbd0.svg', 'created_at' => '2026-03-23 15:32:36', 'updated_at' => '2026-03-23 15:32:36'),
            array('id' => '40', 'key' => 'site_favicon', 'value' => 'uploads/aad98c9b-3b0e-4c71-b7b5-adc30f1e5e56.svg', 'created_at' => '2026-03-23 15:32:36', 'updated_at' => '2026-03-23 15:32:36')
        );

        DB::table('settings')->insert($settings);
    }
}
