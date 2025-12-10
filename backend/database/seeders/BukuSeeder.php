<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            ['isbn' => '0-699-11236-4', 'judul' => 'Instructors Guide for Applied Data Structures Using Pascal', 'pengarang' => 'Guy J Hata, dkk', 'tahun' => 2021],
            ['isbn' => '0-07-066781-0', 'judul' => 'Digital Control A State-space Approach', 'pengarang' => 'Richard J.Vaccaro', 'tahun' => 2020],
            ['isbn' => '0-07-072832-1', 'judul' => 'Abstraction for Programmers', 'pengarang' => 'J.A Zimmer', 'tahun' => 2010],
            ['isbn' => '978-602-00-0088-6', 'judul' => '5 Sistem Populer dengan Java', 'pengarang' => 'Yuniar Supardi', 'tahun' => 2012],
            ['isbn' => '978-602-00-0384-9', 'judul' => 'Pemrograman web aplikasi dengan java', 'pengarang' => 'Luwis', 'tahun' => 2015],
            ['isbn' => '978-602-8758-23-9', 'judul' => 'Android pemrograman aplikasi mobile smartphone dan tablet pc', 'pengarang' => 'Nazruddin Safaat h', 'tahun' => 2019],
            ['isbn' => '978-602-8758-76-5', 'judul' => 'Mudah belajar JAVA', 'pengarang' => 'Budi Raharjo', 'tahun' => 2012],
            ['isbn' => '978-979-29-0642-4', 'judul' => 'Membuat Aplikasi Database Dengan Java dan MySQL', 'pengarang' => 'Wahana Komputer', 'tahun' => 2020],
            ['isbn' => '978-602-02-0134-4', 'judul' => 'Kitab foto glamour photoshop', 'pengarang' => 'Jubilee Enterprise', 'tahun' => 2021],
            ['isbn' => '978-979-27-8189-2', 'judul' => 'Menjadi Master PHP dengan Framework Codeigniter', 'pengarang' => 'Wardana', 'tahun' => 2010],
        ];

        DB::table('buku')->insert($books);
    }
}
