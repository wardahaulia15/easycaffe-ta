<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cafe;
use App\Models\Category;
use App\Models\MenuItem;

class CafeSeeder extends Seeder
{
    public function run()
    {
        // Cafe 1: Toko Aku Kopi
        $cafe1 = Cafe::create([
            'name' => 'Toko Aku Kopi',
            'image' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800',
            'location' => 'Bandung',
            'description' => 'Kopi lokal terbaik dengan suasana nyaman',
            'gallery' => json_encode([
                'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800',
                'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=800',
                'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=800',
            ]),
            'opening_hours' => '08.00 - 22.00',
        ]);

        // Kategori & menu untuk Cafe 1 (kategori bersifat per-cafe)
        $categories = $this->categoriesFor($cafe1);
        MenuItem::create([
            'cafe_id' => $cafe1->id,
            'name' => 'Espresso',
            'description' => 'Kopi hitam pekat khas Italia',
            'price' => 18000,
            'category_id' => $categories['coffee'],
            'is_recommended' => false,
            'is_available' => true,
        ]);

        MenuItem::create([
            'cafe_id' => $cafe1->id,
            'name' => 'Cappuccino',
            'description' => 'Espresso dengan susu berbusa',
            'price' => 25000,
            'category_id' => $categories['coffee'],
            'is_recommended' => true,
            'is_available' => true,
        ]);

        MenuItem::create([
            'cafe_id' => $cafe1->id,
            'name' => 'Latte',
            'description' => 'Espresso dengan susu steamed',
            'price' => 27000,
            'category_id' => $categories['coffee'],
            'is_recommended' => false,
            'is_available' => true,
        ]);

        MenuItem::create([
            'cafe_id' => $cafe1->id,
            'name' => 'Croissant',
            'description' => 'Roti croissant butter klasik',
            'price' => 22000,
            'category_id' => $categories['food'],
            'is_recommended' => false,
            'is_available' => true,
        ]);

        MenuItem::create([
            'cafe_id' => $cafe1->id,
            'name' => 'Tiramisu',
            'description' => 'Dessert khas Italia dengan kopi',
            'price' => 35000,
            'category_id' => $categories['dessert'],
            'is_recommended' => true,
            'is_available' => true,
        ]);

        // Cafe 2: Kopi Kenangan
        $cafe2 = Cafe::create([
            'name' => 'Kopi Kenangan',
            'image' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=800',
            'location' => 'Bandung',
            'description' => 'Kopi kekinian dengan berbagai varian rasa',
            'gallery' => json_encode([
                'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=800',
                'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=800',
            ]),
            'opening_hours' => '10.00 - 23.00',
        ]);

        // Kategori & menu untuk Cafe 2 (kategori bersifat per-cafe)
        $categories = $this->categoriesFor($cafe2);
        MenuItem::create([
            'cafe_id' => $cafe2->id,
            'name' => 'Kopi Kenangan Mantan',
            'description' => 'Kopi susu gula aren signature',
            'price' => 20000,
            'category_id' => $categories['coffee'],
            'is_recommended' => true,
            'is_available' => true,
        ]);

        MenuItem::create([
            'cafe_id' => $cafe2->id,
            'name' => 'Americano',
            'description' => 'Espresso dengan air panas',
            'price' => 22000,
            'category_id' => $categories['coffee'],
            'is_recommended' => false,
            'is_available' => true,
        ]);

        MenuItem::create([
            'cafe_id' => $cafe2->id,
            'name' => 'Matcha Latte',
            'description' => 'Teh hijau Jepang dengan susu',
            'price' => 28000,
            'category_id' => $categories['non-coffee'],
            'is_recommended' => true,
            'is_available' => true,
        ]);

        MenuItem::create([
            'cafe_id' => $cafe2->id,
            'name' => 'Chicken Wings',
            'description' => 'Sayap ayam goreng crispy',
            'price' => 32000,
            'category_id' => $categories['food'],
            'is_recommended' => false,
            'is_available' => true,
        ]);

        MenuItem::create([
            'cafe_id' => $cafe2->id,
            'name' => 'Brownies',
            'description' => 'Kue coklat lembut',
            'price' => 30000,
            'category_id' => $categories['dessert'],
            'is_recommended' => true,
            'is_available' => true,
        ]);

        // Cafe 3: Kopi Harum Manis
        $cafe3 = Cafe::create([
            'name' => 'Kopi Harum Manis',
            'image' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=800',
            'location' => 'Bandung',
            'description' => 'Kopi tradisional dengan cita rasa autentik',
            'gallery' => json_encode([
                'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=800',
                'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800',
            ]),
            'opening_hours' => '07.00 - 21.00',
        ]);

        // Kategori & menu untuk Cafe 3 (kategori bersifat per-cafe)
        $categories = $this->categoriesFor($cafe3);
        MenuItem::create([
            'cafe_id' => $cafe3->id,
            'name' => 'Vietnamese Drip',
            'description' => 'Kopi Vietnam dengan susu kental',
            'price' => 24000,
            'category_id' => $categories['coffee'],
            'is_recommended' => true,
            'is_available' => true,
        ]);

        MenuItem::create([
            'cafe_id' => $cafe3->id,
            'name' => 'Cold Brew',
            'description' => 'Kopi dingin diseduh 12 jam',
            'price' => 26000,
            'category_id' => $categories['coffee'],
            'is_recommended' => true,
            'is_available' => true,
        ]);

        MenuItem::create([
            'cafe_id' => $cafe3->id,
            'name' => 'Affogato',
            'description' => 'Es krim vanilla dengan espresso',
            'price' => 32000,
            'category_id' => $categories['dessert'],
            'is_recommended' => true,
            'is_available' => true,
        ]);

        MenuItem::create([
            'cafe_id' => $cafe3->id,
            'name' => 'Nasi Goreng Spesial',
            'description' => 'Nasi goreng dengan telur',
            'price' => 35000,
            'category_id' => $categories['food'],
            'is_recommended' => false,
            'is_available' => true,
        ]);

        MenuItem::create([
            'cafe_id' => $cafe3->id,
            'name' => 'Fruit Tea',
            'description' => 'Teh buah segar',
            'price' => 20000,
            'category_id' => $categories['non-coffee'],
            'is_recommended' => false,
            'is_available' => false,
        ]);
    }

    /**
     * Buat 4 kategori standar untuk sebuah cafe, kembalikan [slug => id].
     */
    private function categoriesFor(Cafe $cafe): \Illuminate\Support\Collection
    {
        foreach ([
            ['name' => 'Coffee', 'slug' => 'coffee'],
            ['name' => 'Non-Coffee', 'slug' => 'non-coffee'],
            ['name' => 'Food', 'slug' => 'food'],
            ['name' => 'Dessert', 'slug' => 'dessert'],
        ] as $category) {
            Category::updateOrCreate(
                ['cafe_id' => $cafe->id, 'slug' => $category['slug']],
                ['name' => $category['name']]
            );
        }

        return Category::where('cafe_id', $cafe->id)->pluck('id', 'slug');
    }
}
