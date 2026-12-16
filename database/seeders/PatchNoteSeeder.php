<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\PatchNote;
use Illuminate\Database\Seeder;

class PatchNoteSeeder extends Seeder
{
    /**
     * Seed data dummy game, patch note, dan game change.
     */
    public function run(): void
    {
        $mobileLegends = Game::create([
            'nama' => 'Mobile Legends: Bang Bang',
            'genre' => 'MOBA',
            'developer' => 'Moonton',
            'gambar' => 'https://picsum.photos/seed/mobile-legends/600/400',
        ]);

        $mlPatch1 = $mobileLegends->patchNotes()->create([
            'versi' => '1.9.20',
            'tanggal_rilis' => '2026-10-15',
            'judul' => 'Penyesuaian Assassin dan Perbaikan Rank',
            'ringkasan' => 'Patch ini fokus menyeimbangkan hero assassin yang terlalu dominan, sekaligus memperbaiki beberapa bug pada sistem rank dan matchmaking.',
        ]);

        $mlPatch1->changes()->createMany([
            [
                'tipe' => 'nerf',
                'target' => 'Ling',
                'deskripsi' => 'Damage Tempest of the Dragon dikurangi 8% pada level awal dan scaling physical attack diturunkan dari 1.2 menjadi 1.1.',
            ],
            [
                'tipe' => 'buff',
                'target' => 'Fanny',
                'deskripsi' => 'Steel Cable kini memberikan tambahan 5% movement speed selama 2 detik setelah berhasil mengenai dinding.',
            ],
            [
                'tipe' => 'fix',
                'target' => 'Zilong',
                'deskripsi' => 'Memperbaiki bug cooldown Dragon Spear yang kadang tidak ter-reset setelah eliminasi.',
            ],
            [
                'tipe' => 'fitur_baru',
                'target' => 'Sistem Rank',
                'deskripsi' => 'Menambahkan proteksi bintang tambahan bagi pemain yang kalah dua kali berturut-turut di divisi Epic ke atas.',
            ],
        ]);

        $mlPatch2 = $mobileLegends->patchNotes()->create([
            'versi' => '1.9.14',
            'tanggal_rilis' => '2026-09-05',
            'judul' => 'Patch September: Markman dan Tank',
            'ringkasan' => 'Buff beberapa tank jungler, nerf markman dengan win rate tinggi, dan penyesuaian item defense.',
        ]);

        $mlPatch2->changes()->createMany([
            [
                'tipe' => 'buff',
                'target' => 'Belerick',
                'deskripsi' => 'Passive Nature\'s Grasp kini memulihkan 1.5% max HP per detik saat menerima serangan, naik dari 1%.',
            ],
            [
                'tipe' => 'buff',
                'target' => 'Hylos',
                'deskripsi' => 'Base HP dinaikkan 120 poin dan slow dari Ring of Punishment diperpanjang menjadi 1.5 detik.',
            ],
            [
                'tipe' => 'nerf',
                'target' => 'Ixia',
                'deskripsi' => 'Attack speed bonus dari passive dikurangi dari 30% menjadi 20% pada semua level.',
            ],
            [
                'tipe' => 'fix',
                'target' => 'Item Antique Cuirass',
                'deskripsi' => 'Memperbaiki efek pengurangan physical attack yang tidak muncul pada musuh dengan shield aktif.',
            ],
        ]);

        $mlPatch3 = $mobileLegends->patchNotes()->create([
            'versi' => '1.9.02',
            'tanggal_rilis' => '2026-07-20',
            'judul' => 'Pembukaan Musim Baru',
            'ringkasan' => 'Awal musim baru dengan penyesuaian jungle, buff monster, dan hadiah ranked terbaru.',
        ]);

        $mlPatch3->changes()->createMany([
            [
                'tipe' => 'fitur_baru',
                'target' => 'Jungle',
                'deskripsi' => 'Menambahkan monster baru "Frost Crab" di area river yang memberikan shield sementara setelah dikalahkan.',
            ],
            [
                'tipe' => 'buff',
                'target' => 'Granger',
                'deskripsi' => 'Damage Rhapsody dikembalikan ke angka sebelum nerf musim lalu (buff 6%).',
            ],
            [
                'tipe' => 'nerf',
                'target' => 'Fredrinn',
                'deskripsi' => 'Cooldown Crystal Energy dinaikkan dari 12 detik menjadi 14 detik.',
            ],
        ]);

        $valorant = Game::create([
            'nama' => 'VALORANT',
            'genre' => 'FPS / Tactical Shooter',
            'developer' => 'Riot Games',
            'gambar' => 'https://picsum.photos/seed/valorant/600/400',
        ]);

        $valPatch1 = $valorant->patchNotes()->create([
            'versi' => '10.08',
            'tanggal_rilis' => '2026-10-01',
            'judul' => 'Penyesuaian Duelist dan Peta',
            'ringkasan' => 'Nerf kemampuan inisiasi Raze, buff utility Skye, serta perbaikan pada peta Ascent dan Lotus.',
        ]);

        $valPatch1->changes()->createMany([
            [
                'tipe' => 'nerf',
                'target' => 'Raze',
                'deskripsi' => 'Blast Pack kini hanya dapat membeli 1 buah dan damage-nya dikurangi dari 60 menjadi 45.',
            ],
            [
                'tipe' => 'buff',
                'target' => 'Skye',
                'deskripsi' => 'Regrowth kini menyembuhkan diri sendiri sebesar 20% dari total heal, sebelumnya 0%.',
            ],
            [
                'tipe' => 'fix',
                'target' => 'Ascent',
                'deskripsi' => 'Memperbaiki celah pada dinding mid courtyard yang membuat pemain bisa melihat kubu musuh tanpa terdeteksi.',
            ],
            [
                'tipe' => 'fitur_baru',
                'target' => 'Sistem Komunikasi',
                'deskripsi' => 'Menambahkan preset pesan cepat "Enemy util here" pada menu komunikasi.',
            ],
        ]);

        $valPatch2 = $valorant->patchNotes()->create([
            'versi' => '10.04',
            'tanggal_rilis' => '2026-08-12',
            'judul' => 'Patch Kontrol dan Sentinel',
            'ringkasan' => 'Penyesuaian controller dengan pick rate rendah, buff sentinel, dan update perilaku smoke.',
        ]);

        $valPatch2->changes()->createMany([
            [
                'tipe' => 'buff',
                'target' => 'Harbor',
                'deskripsi' => 'Durasi Cove ditambah dari 7 detik menjadi 8.5 detik dan radius bertambah 10%.',
            ],
            [
                'tipe' => 'buff',
                'target' => 'Killjoy',
                'deskripsi' => 'Health Turret dinaikkan dari 100 menjadi 125 sehingga lebih sulit dihancurkan dengan spray pendek.',
            ],
            [
                'tipe' => 'nerf',
                'target' => 'Viper',
                'deskripsi' => 'Fuel consumption Snake Bite dinaikkan 15% per detik.',
            ],
        ]);

        $genshin = Game::create([
            'nama' => 'Genshin Impact',
            'genre' => 'Action RPG',
            'developer' => 'HoYoverse',
            'gambar' => 'https://picsum.photos/seed/genshin-impact/600/400',
        ]);

        $genshinPatch1 = $genshin->patchNotes()->create([
            'versi' => '6.1',
            'tanggal_rilis' => '2026-09-24',
            'judul' => 'Update 6.1: Optimalisasi Reaksi Elemental',
            'ringkasan' => 'Penyesuaian reaksi elemental, perbaikan domain, dan penambahan event musiman.',
        ]);

        $genshinPatch1->changes()->createMany([
            [
                'tipe' => 'buff',
                'target' => 'Reaksi Hyperbloom',
                'deskripsi' => 'Damage Hyperbloom dinaikkan dari 1.0 menjadi 1.1 kali elemental mastery.',
            ],
            [
                'tipe' => 'nerf',
                'target' => 'Reaksi Vaporize',
                'deskripsi' => 'Multiplier Vaporize terhadap musuh dengan resistensi tinggi dikurangi 5%.',
            ],
            [
                'tipe' => 'fix',
                'target' => 'Domain Emblem of Severed Fate',
                'deskripsi' => 'Memperbaiki bug debuff Foul Legacy yang tetap aktif setelah domain selesai.',
            ],
            [
                'tipe' => 'fitur_baru',
                'target' => 'Event',
                'deskripsi' => 'Event "Windblume Memories" dengan reward primogem dan senjata 4 bintang.',
            ],
        ]);

        $genshinPatch2 = $genshin->patchNotes()->create([
            'versi' => '5.8',
            'tanggal_rilis' => '2026-07-16',
            'judul' => 'Update 5.8: Peta Baru dan Kualitas Hidup',
            'ringkasan' => 'Area baru di Natlan, peningkatan navigasi artifact, dan penyesuaian karakter.',
        ]);

        $genshinPatch2->changes()->createMany([
            [
                'tipe' => 'fitur_baru',
                'target' => 'Sistem Artifact',
                'deskripsi' => 'Menambahkan fitur loadout artifact dan penyaringan berdasarkan stat utama.',
            ],
            [
                'tipe' => 'buff',
                'target' => 'Dehya',
                'deskripsi' => 'Damage Redirection dari passive dinaikkan dan durasi Golden Forged Form diperpanjang 2 detik.',
            ],
            [
                'tipe' => 'fix',
                'target' => 'Navigasi',
                'deskripsi' => 'Memperbaiki marker quest yang kadang tidak muncul di area Natlan.',
            ],
        ]);
    }
}
