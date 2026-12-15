<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dessert;
use App\Models\Dessert as ModelsDessert;
use App\Models\Dessert as AppModelsDessert;

class DessertSeeder extends Seeder
{
    public function run(): void
    {
        $desserts = [

            // CAKES & DESSERTS
            [
                'id_dessert' => 'DSR001',
                'nama_dessert' => 'Classic Tiramisu',
                'kategori' => 'Cakes & Desserts',
                'harga' => 35000,
                'gambar' => 'tiramisu.jpg',
                'komposisi' => 'Mascarpone cheese, sponge cake, coffee, cocoa powder, and cream.',
            ],

            [
                'id_dessert' => 'DSR002',
                'nama_dessert' => 'Strawberry Cheesecake',
                'kategori' => 'Cakes & Desserts',
                'harga' => 38000,
                'gambar' => 'strawberry.jpg',
                'komposisi' => 'Cream cheese, fresh strawberries, biscuit crumbs, butter, sugar, and cream.',
            ],

            [
                'id_dessert' => 'DSR003',
                'nama_dessert' => 'Matcha Delight',
                'kategori' => 'Cakes & Desserts',
                'harga' => 36000,
                'gambar' => 'matcha.jpg',
                'komposisi' => 'Cake flour, premium matcha powder, eggs, milk, sugar, and cream.',
            ],

            [
                'id_dessert' => 'DSR004',
                'nama_dessert' => 'Blueberry Velvet Cake',
                'kategori' => 'Cakes & Desserts',
                'harga' => 39000,
                'gambar' => 'blueberry.jpg',
                'komposisi' => 'Cake flour, fresh blueberries, cream cheese, eggs, milk, and sugar.',
            ],


            // MACARON COLLECTION
            [
                'id_dessert' => 'DSR005',
                'nama_dessert' => 'Strawberry Cream',
                'kategori' => 'Macaron Collection',
                'harga' => 12000,
                'gambar' => 'macaron-strawberry.jpg',
                'komposisi' => 'Almond flour, egg whites, sugar, and strawberry cream filling.',
            ],

            [
                'id_dessert' => 'DSR006',
                'nama_dessert' => 'Vanilla Cream',
                'kategori' => 'Macaron Collection',
                'harga' => 12000,
                'gambar' => 'macaron-vanilla.jpg',
                'komposisi' => 'Almond flour, egg whites, sugar, and vanilla cream filling.',
            ],

            [
                'id_dessert' => 'DSR007',
                'nama_dessert' => 'Pistachio Bliss',
                'kategori' => 'Macaron Collection',
                'harga' => 14000,
                'gambar' => 'macaron-pistachio.jpg',
                'komposisi' => 'Almond flour, egg whites, sugar, and pistachio cream filling.',
            ],

            [
                'id_dessert' => 'DSR008',
                'nama_dessert' => 'Belgian Chocolate',
                'kategori' => 'Macaron Collection',
                'harga' => 14000,
                'gambar' => 'macaron-chocolate.jpg',
                'komposisi' => 'Almond flour, egg whites, sugar, and Belgian chocolate filling.',
            ],


            // DRINKS COLLECTION
            [
                'id_dessert' => 'DSR009',
                'nama_dessert' => 'Strawberry Milk',
                'kategori' => 'Drinks Collection',
                'harga' => 25000,
                'gambar' => 'drink-strawberry.jpg',
                'komposisi' => 'Fresh strawberries, milk, sugar, and ice.',
            ],

            [
                'id_dessert' => 'DSR010',
                'nama_dessert' => 'Matcha Latte',
                'kategori' => 'Drinks Collection',
                'harga' => 28000,
                'gambar' => 'drink-matcha.jpg',
                'komposisi' => 'Premium matcha powder, fresh milk, sugar, and ice.',
            ],

            [
                'id_dessert' => 'DSR011',
                'nama_dessert' => 'Iced Chocolate',
                'kategori' => 'Drinks Collection',
                'harga' => 26000,
                'gambar' => 'drink-chocolate.jpg',
                'komposisi' => 'Chocolate powder, fresh milk, sugar, and ice.',
            ],

            [
                'id_dessert' => 'DSR012',
                'nama_dessert' => 'Vanilla Latte',
                'kategori' => 'Drinks Collection',
                'harga' => 28000,
                'gambar' => 'drink-vanilla.jpg',
                'komposisi' => 'Espresso, fresh milk, vanilla syrup, and ice.',
            ],

        ];

        foreach ($desserts as $dessert) {

            Dessert::updateOrCreate(
                [
                    'id_dessert' => $dessert['id_dessert'],
                ],
                $dessert
            );

        }
    }
}
