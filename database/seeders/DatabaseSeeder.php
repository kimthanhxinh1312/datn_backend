<?php
use Illuminate\Database\Seeder;

use Database\Seeders\RolesPermissionsSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\PostCateloguesSeeder;
use Database\Seeders\ProductCatalogueSeeder;
use Database\Seeders\BrandSeeder;
use Database\Seeders\AttributeSeeder;
use Database\Seeders\AttributeValueSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\ProductVariantSeeder;
use Database\Seeders\VariantAttributeValueSeeder;
use Database\Seeders\PaymentMethodSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([

            // Quyền + user
            RolesPermissionsSeeder::class,
            UserSeeder::class,

            // Danh mục
            PostCateloguesSeeder::class,
            ProductCatalogueSeeder::class,
            BrandSeeder::class,

            // Thuộc tính
            AttributeSeeder::class,
            AttributeValueSeeder::class,

            // Sản phẩm
            ProductSeeder::class,
            ProductVariantSeeder::class,
            VariantAttributeValueSeeder::class,

            // Thanh toán
            PaymentMethodSeeder::class,
        ]);
    }
}

