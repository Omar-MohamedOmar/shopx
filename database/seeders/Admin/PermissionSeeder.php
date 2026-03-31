<?php

namespace Database\Seeders\Admin;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = array(
            array('id' => '2', 'name' => 'KYC Management', 'guard_name' => 'admin', 'group_name' => 'KYC Management', 'created_at' => '2025-11-04 12:13:05', 'updated_at' => '2025-11-04 12:13:05'),
            array('id' => '3', 'name' => 'Role Management', 'guard_name' => 'admin', 'group_name' => 'Access Management', 'created_at' => '2025-11-04 12:47:37', 'updated_at' => '2025-11-04 12:47:37'),
            array('id' => '4', 'name' => 'Role User Management', 'guard_name' => 'admin', 'group_name' => 'Access Management', 'created_at' => '2025-11-04 12:48:50', 'updated_at' => '2025-11-04 12:48:50'),
            array('id' => '5', 'name' => 'Category Management', 'guard_name' => 'admin', 'group_name' => 'Product Categories', 'created_at' => '2025-12-04 15:02:03', 'updated_at' => '2025-12-04 15:02:03'),
            array('id' => '6', 'name' => 'Tags Management', 'guard_name' => 'admin', 'group_name' => 'Product Tags', 'created_at' => '2025-12-04 15:02:35', 'updated_at' => '2025-12-04 15:02:35'),
            array('id' => '7', 'name' => 'Brand Management', 'guard_name' => 'admin', 'group_name' => 'Product Brands', 'created_at' => '2025-12-04 17:58:35', 'updated_at' => '2025-12-04 17:58:35'),
            array('id' => '8', 'name' => 'Product Management', 'guard_name' => 'admin', 'group_name' => 'Products', 'created_at' => '2025-12-24 23:08:19', 'updated_at' => '2025-12-24 23:08:19'),
            array('id' => '9', 'name' => 'Order Management', 'guard_name' => 'admin', 'group_name' => 'Order', 'created_at' => '2026-03-27 12:49:19', 'updated_at' => '2026-03-27 12:49:19'),
            array('id' => '10', 'name' => 'Ecommerce Management', 'guard_name' => 'admin', 'group_name' => 'Ecommerce', 'created_at' => '2026-03-27 13:04:30', 'updated_at' => '2026-03-27 13:04:30'),
            array('id' => '11', 'name' => 'Section Management', 'guard_name' => 'admin', 'group_name' => 'Home Sections', 'created_at' => '2026-03-27 13:20:37', 'updated_at' => '2026-03-27 13:20:37'),
            array('id' => '12', 'name' => 'Subscriber Management', 'guard_name' => 'admin', 'group_name' => 'Subscribers', 'created_at' => '2026-03-27 23:41:24', 'updated_at' => '2026-03-27 23:41:24'),
            array('id' => '13', 'name' => 'Withdraw Management', 'guard_name' => 'admin', 'group_name' => 'Withdraw', 'created_at' => '2026-03-27 23:42:57', 'updated_at' => '2026-03-27 23:42:57'),
            array('id' => '14', 'name' => 'Page Management', 'guard_name' => 'admin', 'group_name' => 'Page Builder', 'created_at' => '2026-03-27 23:43:54', 'updated_at' => '2026-03-27 23:43:54'),
            array('id' => '15', 'name' => 'Advertisement Management', 'guard_name' => 'admin', 'group_name' => 'Advertisement', 'created_at' => '2026-03-27 23:44:19', 'updated_at' => '2026-03-27 23:44:19'),
            array('id' => '16', 'name' => 'Contact Management', 'guard_name' => 'admin', 'group_name' => 'Contact', 'created_at' => '2026-03-27 23:44:52', 'updated_at' => '2026-03-27 23:44:52'),
            array('id' => '17', 'name' => 'Payment Setting', 'guard_name' => 'admin', 'group_name' => 'Payment Setting', 'created_at' => '2026-03-27 23:45:21', 'updated_at' => '2026-03-27 23:45:21'),
            array('id' => '18', 'name' => 'Settings Management', 'guard_name' => 'admin', 'group_name' => 'Site Settings', 'created_at' => '2026-03-28 00:26:36', 'updated_at' => '2026-03-28 00:26:36')
        );

        DB::table('permissions')->insert($permissions);
    }
}
