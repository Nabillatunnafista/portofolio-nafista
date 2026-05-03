<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        DB::table('users')->insertOrIgnore([
            'name'       => 'Admin Nafista',
            'email'      => 'admin@nafista.dev',
            'password'   => Hash::make('admin123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Profile
        DB::table('profiles')->insertOrIgnore([
            'name'       => 'Nabillatun Nafista',
            'nickname'   => 'Nafista',
            'title'      => 'D3 Teknik Informatika',
            'location'   => 'Jawa Timur, Indonesia',
            'email'      => 'nnafista@gmail.com',
            'instagram'  => 'https://www.instagram.com/_nnnfta/',
            'github'     => 'https://github.com/Nabillatunnafista',
            'photo'      => 'images/fista1.jpg',
            'bio'        => 'Saya adalah seorang Junior Developer dan mahasiswa Teknik Informatika dari Politeknik Elektronika Negeri Surabaya (PENS). Saya memiliki antusiasme besar dalam membangun solusi digital yang tidak hanya fungsional, tetapi juga memberikan pengalaman pengguna yang baik.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Education
        DB::table('educations')->insert([
            ['year' => '2024 - Sekarang', 'institution' => 'Politeknik Elektronika Negeri Surabaya', 'major' => 'D3 Teknik Informatika', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['year' => '2021 - 2024',     'institution' => 'SMA Negeri 1 Lamongan',                 'major' => 'MPLB',                   'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Skills
        DB::table('skills')->insert([
            ['name' => 'Flutter',      'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dart',         'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Laravel',      'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'UI/UX Design', 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'MySQL',        'sort_order' => 5, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Projects
        DB::table('projects')->insert([
            ['title' => 'LAkost',     'description' => 'Aplikasi pencarian kos di daerah Lamongan.',              'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'FocusFlow',  'description' => 'Aplikasi manajemen waktu untuk mahasiswa.',               'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Portfolio',  'description' => 'Website portofolio pribadi menggunakan Laravel & Flutter.', 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}