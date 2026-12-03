<?php

namespace Database\Seeders;

use App\Models\DataPribadi;
use App\Models\Hobi;
use App\Models\Kategori;
use App\Models\Kontak;
use App\Models\Pendidikan;
use App\Models\Portofolio;
use App\Models\Skill;
use App\Models\Ulasan;
use Illuminate\Database\Seeder;

class PortofolioSeeder extends Seeder
{
    /**
     * Seed the portfolio tables with initial data.
     */
    public function run(): void
    {
        $webId = Kategori::where('slug', 'web-development')->value('id_kategori');
        $uiId = Kategori::where('slug', 'ui-frontend')->value('id_kategori');
        $web3Id = Kategori::where('slug', 'blockchain-web3')->value('id_kategori');

        DataPribadi::create([
            'nama' => 'Yoga Pratama',
            'nim' => '125103056',
            'profesi' => 'Junior Web Developer',
            'lokasi' => 'Indonesia',
            'email' => 'prtmyog17@gmail.com',
            'github' => 'Yogaprtamaa',
            'deskripsi' => 'Halo, nama saya Yoga Pratama. Saya sedang belajar pengembangan web modern: HTML, CSS, PHP, MySQL, dan smart contract Solana (Rust Anchor).',
            'foto' => 'assets/image.png',
        ]);

        Pendidikan::insert([
            [
                'jenjang' => 'S1',
                'institusi' => 'Universitas Paramadina',
                'jurusan' => 'Informatika',
                'tahun_mulai' => 2025,
                'tahun_selesai' => null,
                'keterangan' => 'Sedang menempuh semester aktif',
            ],
            [
                'jenjang' => 'SMA',
                'institusi' => 'SMA Triguna Utama',
                'jurusan' => 'IPA',
                'tahun_mulai' => 2022,
                'tahun_selesai' => 2025,
                'keterangan' => 'Lulus',
            ],
            [
                'jenjang' => 'MTs',
                'institusi' => 'MTs Wathoniah Islamiyah',
                'jurusan' => 'Umum',
                'tahun_mulai' => 2019,
                'tahun_selesai' => 2022,
                'keterangan' => 'Lulus',
            ],
        ]);

        Skill::insert([
            ['nama_skill' => 'HTML', 'level' => 'Mahir', 'keterangan' => 'sejak era Sublime', 'urutan' => 1],
            ['nama_skill' => 'CSS / Tailwind', 'level' => 'Mahir', 'keterangan' => 'layout responsif', 'urutan' => 2],
            ['nama_skill' => 'PHP & MySQL', 'level' => 'Menengah', 'keterangan' => 'CRUD dan PDO', 'urutan' => 3],
            ['nama_skill' => 'JavaScript', 'level' => 'Menengah', 'keterangan' => 'DOM dan fetch API', 'urutan' => 4],
            ['nama_skill' => 'Rust Anchor (Solana)', 'level' => 'Menengah', 'keterangan' => 'smart contract', 'urutan' => 5],
        ]);

        Hobi::insert([
            ['hobi' => 'Baca Substack', 'urutan' => 1],
            ['hobi' => 'Belajar hal baru', 'urutan' => 2],
            ['hobi' => 'Kritik Pemerintah', 'urutan' => 3],
        ]);

        $porto1 = Portofolio::create([
            'kategori_id' => $webId,
            'judul' => '1. Halaman Portofolio',
            'deskripsi' => 'Website portofolio pribadi menggunakan HTML, CSS, PHP, MySQL, dan Tailwind.',
            'gambar' => 'assets/image copy 2.png',
            'tags' => 'HTML5,CSS,PHP,MySQL,Tailwind',
            'link' => 'https://d-portofolio.vercel.app/',
            'label_link' => 'Lihat portofolio',
            'gaya_link' => 'primary',
            'urutan' => 1,
        ]);

        Portofolio::create([
            'kategori_id' => $uiId,
            'judul' => '2. Halaman Biodata',
            'deskripsi' => 'Halaman biodata sederhana dengan tabel dan form responsif yang datanya berasal dari database.',
            'gambar' => 'assets/image copy.png',
            'tags' => 'PHP,MySQL,Form',
            'link' => '/#tentang',
            'label_link' => 'Lihat biodata',
            'gaya_link' => 'outline',
            'urutan' => 2,
        ]);

        $porto3 = Portofolio::create([
            'kategori_id' => $web3Id,
            'judul' => '3. Rust Anchor Smart Contract',
            'deskripsi' => 'Smart contract Solana memakai Anchor (Rust): struktur program, akun, dan instruksi.',
            'gambar' => 'assets/image.png',
            'tags' => 'Rust,Anchor,Solana',
            'link' => 'https://github.com/Yogaprtamaa/contract-rust',
            'label_link' => 'Lihat di GitHub',
            'gaya_link' => 'primary',
            'urutan' => 3,
        ]);

        Ulasan::create([
            'portofolio_id' => $porto1->id_portofolio,
            'nama_pengulas' => 'Sari',
            'rating' => 5,
            'komentar' => 'Tampilan bersih bergaya Apple HIG dan struktur MVC-nya rapi.',
        ]);

        Ulasan::create([
            'portofolio_id' => $porto3->id_portofolio,
            'nama_pengulas' => 'Raka',
            'rating' => 5,
            'komentar' => 'Implementasi akun dan instruksi Anchor mudah diikuti.',
        ]);

        Kontak::create([
            'nama' => 'Budi',
            'email' => 'budi@contoh.com',
            'pesan' => 'Halo, saya tertarik dengan portofolio kamu.',
        ]);
    }
}
