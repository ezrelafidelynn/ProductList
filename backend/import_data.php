<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Clear existing data
DB::table('buku')->truncate();
echo "Table cleared successfully\n";

// Books data from import_books.sql (first batch - will add more in chunks)
$books = [
    ['isbn' => '0 - 699 - 11236 - 4', 'judul' => 'Instructors Guide for Applied Data Structures Using Pascal', 'pengarang' => 'Guy J Hata, dkk', 'tahun' => 2021],
    ['isbn' => '0-07-066781-0', 'judul' => 'Digital Control A State-space Approach', 'pengarang' => 'Richard J.Vaccaro', 'tahun' => 2020],
    ['isbn' => '0-07-072832-1', 'judul' => 'Abstraction for Programmers', 'pengarang' => 'J.A Zimmer', 'tahun' => 2010],
    ['isbn' => '0-07-120489-X', 'judul' => 'Database System Concepts 4 Th Edition', 'pengarang' => 'Silberschtz', 'tahun' => 2021],
    ['isbn' => '0-07-226282-6', 'judul' => 'Computer Security', 'pengarang' => 'Ben Rothke,Cissp', 'tahun' => 2019],
    ['isbn' => '0-07-Y66314-9', 'judul' => 'Microprocessors And Digital Systems', 'pengarang' => 'Douglas V. Hall', 'tahun' => 2019],
    ['isbn' => '0-09-161591-7', 'judul' => 'Btec Study Guide For Microprocessor Appreciation Level III', 'pengarang' => 'Nick Heap', 'tahun' => 2015],
    ['isbn' => '0-13-151192-0', 'judul' => 'Color and Black & White', 'pengarang' => 'Alvin A Liff', 'tahun' => 2012],
    ['isbn' => '0-13-246752-6', 'judul' => 'The 8086/8088 Family Design, Programming and Interfacing', 'pengarang' => 'John Uffenbeck', 'tahun' => 2021],
    ['isbn' => '0-13-313917-4', 'judul' => 'Feedback Control Systems', 'pengarang' => 'Charles L Phillips', 'tahun' => 2021],
    ['isbn' => '0-471-83850-0', 'judul' => 'Computer Organization And Assembly Langguage Programing', 'pengarang' => 'G. Michael', 'tahun' => 2010],
    ['isbn' => '0-675-2443-7', 'judul' => 'Architecture,Programming and Interfacing', 'pengarang' => 'Barry B. Brey', 'tahun' => 2019],
    ['isbn' => '0-695-81667-5', 'judul' => 'Microcomputers For Adult Learning', 'pengarang' => 'David G.Guelette', 'tahun' => 2020],
    ['isbn' => '0-7131-4414-9', 'judul' => 'An Introduction To Computer AppliCations In Medicene', 'pengarang' => 'N.F.Kember', 'tahun' => 2019],
    ['isbn' => '0-7645-4710-0', 'judul' => 'Debian Gnu / Linux Bible', 'pengarang' => 'Steve Hunger', 'tahun' => 2012],
    ['isbn' => '0-8027-0791-2', 'judul' => 'Career Choices For Students Of Computer Science', 'pengarang' => 'Career Associates', 'tahun' => 2020],
    ['isbn' => '0-8359-4392-5', 'judul' => 'Microprocessor Technology', 'pengarang' => 'David R Terreli', 'tahun' => 2021],
    ['isbn' => '070-731-545-2', 'judul' => 'Administrasi Sistem Di Linux', 'pengarang' => '-', 'tahun' => 2020],
    ['isbn' => '078-979-29-0623-3', 'judul' => 'Dasar Pemrograman Komputer', 'pengarang' => 'Suarga', 'tahun' => 2012],
    ['isbn' => '1-56052-315-8', 'judul' => 'Graphics for presenters', 'pengarang' => 'Lynn kearny', 'tahun' => 2021],
    ['isbn' => '297-3289-54-6', 'judul' => 'Pemrograman Database Dengan Delphi', 'pengarang' => 'Husni', 'tahun' => 2019],
    ['isbn' => '602-7819-65-0', 'judul' => 'Belajar mudah dan cepat microsoft excel 2010', 'pengarang' => 'Bagus Winahyu RM', 'tahun' => 2015],
    ['isbn' => '78812283', 'judul' => 'Mikro Mainframe Links', 'pengarang' => 'Ronalad F. Kopecki', 'tahun' => 2021],
    ['isbn' => '81-87522-87-9', 'judul' => 'Learning Visual Basic 6', 'pengarang' => 'Ramesh Bangia', 'tahun' => 2010],
    ['isbn' => '967-623-204-914-2', 'judul' => 'gerbang logika aljabar boolean : menggunakan EWB 5.12', 'pengarang' => 'Barany Fachri', 'tahun' => 2015],
    ['isbn' => '9768-979-29-2567-8', 'judul' => 'Panduan belajar coreldraw x5', 'pengarang' => '-', 'tahun' => 2012],
    ['isbn' => '978 979 115 396 6', 'judul' => 'Sistem Operasi', 'pengarang' => 'Bambang Hariyanto', 'tahun' => 2019],
    ['isbn' => '978-602-00-0088-6', 'judul' => '5 Sistem Populer dengan Java', 'pengarang' => 'Yuniar Supardi', 'tahun' => 2012],
    ['isbn' => '978-602-00-0384-9', 'judul' => 'Pemrograman web aplikasi dengan java', 'pengarang' => 'Luwis', 'tahun' => 2015],
    ['isbn' => '978-602-00-0386-3', 'judul' => 'Sistem kontrol via web dengan CGI, PHP, dan Ajax', 'pengarang' => 'M.H. Mubarok', 'tahun' => 2020],
    ['isbn' => '978-602-00-0537-9', 'judul' => 'Panduan Lengkap Office Web Apps Untuk Pemula', 'pengarang' => 'Raf Knowledge', 'tahun' => 2021],
    ['isbn' => '978-602-00-0572-0', 'judul' => 'Aplikasi Belajar Interaktif dengan PowerPoint', 'pengarang' => 'Hengky Alexander M', 'tahun' => 2010],
    ['isbn' => '978-602-00-0899-8', 'judul' => 'Best windows application for business', 'pengarang' => 'Edy Winarno', 'tahun' => 2019],
    ['isbn' => '978-602-00-0984-1', 'judul' => 'Analisa laporan profesional dengan excel 2010', 'pengarang' => 'Djoko Pramono', 'tahun' => 2015],
    ['isbn' => '978-602-00-1075-5', 'judul' => 'Belajar sendiri cidco dsl router, asa firewall, dan vpn', 'pengarang' => 'Hendra Wijaya', 'tahun' => 2020],
    ['isbn' => '978-602-00-1182-0', 'judul' => 'Referensi ringkas HTML', 'pengarang' => 'Christopher Lee', 'tahun' => 2010],
    ['isbn' => '978-602-00-1268-1', 'judul' => 'Membuat sendiri aplikasi database koperasi dengan ms access', 'pengarang' => 'Haer Talib', 'tahun' => 2015],
    ['isbn' => '978-602-00-1287-2', 'judul' => 'Kursus Kilat AutoCAD 2011', 'pengarang' => 'Sofiansori', 'tahun' => 2020],
    ['isbn' => '978-602-00-1334-3', 'judul' => 'Cara mudah membangun website berbasis CMS joomla 1.6 dan', 'pengarang' => 'Yuhefizar', 'tahun' => 2019],
    ['isbn' => '978-602-00-1734-1', 'judul' => 'Aplikasi internet gratis untuk analisa teknikal saham', 'pengarang' => 'Hengky Alexander M', 'tahun' => 2021],
    ['isbn' => '978-602-00-2115-7', 'judul' => 'Profesional dengan Microsoft Office 2010', 'pengarang' => 'Rachmad Hakim', 'tahun' => 2019],
    ['isbn' => '978-602-00-2190-4', 'judul' => 'Mastering microsoft visual Foxpro 9.0', 'pengarang' => 'Eunike Eni', 'tahun' => 2020],
    ['isbn' => '978-602-00-2415-8', 'judul' => 'Aplikasi Penjualan Menggunakan VB.NET', 'pengarang' => 'Budi Prayudi', 'tahun' => 2021],
    ['isbn' => '978-602-00-2505-6', 'judul' => 'Semua Bisa Menjadi Programmer Visual Basic 2010', 'pengarang' => 'Yuniar Supardi', 'tahun' => 2021],
    ['isbn' => '978-602-00-3325-9', 'judul' => 'SQL injection', 'pengarang' => 'Efvy Zam', 'tahun' => 2015],
    ['isbn' => '978-602-8758-76-5', 'judul' => 'Mudah belajar JAVA', 'pengarang' => 'Budi Raharjo', 'tahun' => 2012],
    ['isbn' => '978-602-8759-03-8', 'judul' => 'Modul pemrograman web (html, php, mysql)', 'pengarang' => 'Budi Raharjo', 'tahun' => 2015],
    ['isbn' => '978-602-8963-09-1', 'judul' => 'Cepat Mahir Pemrograman Web dengan PHP dan MySQL', 'pengarang' => 'A.M. Hirin/ Virgi', 'tahun' => 2012],
    ['isbn' => '978-602-968-351-6', 'judul' => 'Aplikasi berbasis web dengan PHP & MySQL', 'pengarang' => 'Faisal, S.Si', 'tahun' => 2020],
    ['isbn' => '978-979-1153-17-1', 'judul' => 'Algoritma & Pemrograman Dalam Bahasa Pascal dan C', 'pengarang' => 'Rinaldi Munir', 'tahun' => 2012],
    ['isbn' => '978-979-27-8109-0', 'judul' => 'Semua Bisa Menjadi Programmer Java Basic Programming', 'pengarang' => 'Yuniar Supardi', 'tahun' => 2010]
];

// Insert data in chunks
$chunks = array_chunk($books, 20);
foreach ($chunks as $index => $chunk) {
    DB::table('buku')->insert($chunk);
    echo "Imported batch " . ($index + 1) . " (" . count($chunk) . " books)\n";
}

echo "Successfully imported " . count($books) . " books total!\n";
