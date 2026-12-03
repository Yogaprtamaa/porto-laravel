<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Seed initial portfolio categories.
     */
    public function run(): void
    {
        $items = [
            ['nama' => 'Web Development', 'slug' => 'web-development'],
            ['nama' => 'UI & Frontend', 'slug' => 'ui-frontend'],
            ['nama' => 'Blockchain / Web3', 'slug' => 'blockchain-web3'],
        ];

        foreach ($items as $item) {
            Kategori::firstOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
