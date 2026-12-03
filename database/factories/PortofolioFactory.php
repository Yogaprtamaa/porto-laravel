<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Portofolio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Portofolio>
 */
class PortofolioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gambarOptions = [
            'assets/image.png',
            'assets/image copy.png',
            'assets/image copy 2.png',
        ];

        return [
            'kategori_id' => Kategori::inRandomOrder()->value('id_kategori'),
            'judul' => ucfirst(fake()->words(3, true)),
            'deskripsi' => fake()->sentence(12),
            'gambar' => fake()->randomElement($gambarOptions),
            'tags' => implode(',', fake()->randomElements(['Laravel', 'PHP', 'Tailwind', 'MySQL', 'Rust', 'Solana'], 3)),
            'link' => fake()->url(),
            'label_link' => 'Lihat proyek',
            'gaya_link' => fake()->randomElement(['primary', 'outline']),
            'urutan' => fake()->numberBetween(1, 20),
        ];
    }
}
