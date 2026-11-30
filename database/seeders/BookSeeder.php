<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Format;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // Cari id berdasarkan nama supaya seeder tidak bergantung pada urutan id.
        $categories = Category::pluck('id', 'name');
        $formats = Format::pluck('id', 'name');

        $books = [
            [
                'title' => 'Light Novel The Rising Shield Hero 01',
                'author' => 'Aneko Yusagi',
                'isbn' => '9786231049070',
                'publisher' => 'Phoenix Gramedia Indonesia',
                'publication_date' => '2024-12-03',
                'pages' => 364,
                'weight_grams' => 250,
                'width_cm' => 12.7,
                'length_cm' => 18.8,
                'price' => 80000,
                'category' => 'Komik',
                'format' => 'Soft Cover',
                'image' => 'images/RisingShield.jpeg',
            ],
            [
                'title' => 'Koloni Rajasa and the Flag Bearer',
                'author' => 'Akhmad Fadly',
                'isbn' => '9786230314810',
                'publisher' => 'm&c!',
                'publication_date' => '2024-10-27',
                'pages' => 184,
                'weight_grams' => 140,
                'width_cm' => 13.2,
                'length_cm' => 20.0,
                'price' => 35000,
                'category' => 'Komik',
                'format' => 'Soft Cover',
                'image' => 'images/Rajasa.jpg',
            ],
            [
                'title' => 'Overload Vol 2',
                'author' => 'Kinosuke Naito',
                'isbn' => '9786231024480',
                'publisher' => 'Phoenix Gramedia Indonesia',
                'publication_date' => '2024-10-09',
                'pages' => 148,
                'weight_grams' => 135,
                'width_cm' => 13.0,
                'length_cm' => 18.0,
                'price' => 55000,
                'category' => 'Komik',
                'format' => 'Soft Cover',
                'image' => 'images/overload.jpeg',
            ],
            [
                'title' => 'Cerobong Tua Terus Mendera',
                'author' => 'Raudal Tanjung Banua',
                'isbn' => '9786238678075',
                'publisher' => 'Shira Media',
                'publication_date' => '2024-12-03',
                'pages' => 146,
                'weight_grams' => 125,
                'width_cm' => 13.0,
                'length_cm' => 19.0,
                'price' => 65000,
                'category' => 'Fiksi',
                'format' => 'Soft Cover',
                'image' => 'images/Cerombong.jpeg',
            ],
            [
                'title' => 'Tanpa Rencana',
                'author' => 'Dee Lestari',
                'isbn' => '9786231864383',
                'publisher' => 'Bentang Pustaka',
                'publication_date' => '2024-11-12',
                'pages' => 220,
                'weight_grams' => 250,
                'width_cm' => 13.5,
                'length_cm' => 20.0,
                'price' => 95000,
                'category' => 'Fiksi',
                'format' => 'Hard Cover',
                'image' => 'images/TanpaRencana.jpeg',
            ],
            [
                'title' => 'Cerpen Pilihan Kompas 2002 Jejak Tanah',
                'author' => 'Danarto Seno dkk',
                'isbn' => '9789797090353',
                'publisher' => 'Penerbit Buku Kompas',
                'publication_date' => '2024-10-27',
                'pages' => 164,
                'weight_grams' => 180,
                'width_cm' => 14.0,
                'length_cm' => 21.0,
                'price' => 23000,
                'category' => 'Fiksi',
                'format' => 'Soft Cover',
                'image' => 'images/Cerpen.jpg',
            ],
            [
                'title' => 'Melody Pop Hits : Piano & Gitar',
                'author' => 'Eureka Julius Teruna Ryan',
                'isbn' => '9790902191227',
                'publisher' => 'Anak Hebat Indonesia',
                'publication_date' => '2023-09-06',
                'pages' => 89,
                'weight_grams' => 215,
                'width_cm' => 20.0,
                'length_cm' => 27.0,
                'price' => 40000,
                'category' => 'Musik',
                'format' => 'Soft Cover',
                'image' => 'images/melody.jpeg',
            ],
            [
                'title' => 'Moshi Moshi Japan',
                'author' => 'Claudia Khansa Okuzumi',
                'isbn' => '9786234930177',
                'publisher' => 'Kawah Media',
                'publication_date' => '2023-04-09',
                'pages' => 171,
                'weight_grams' => 240,
                'width_cm' => 13.0,
                'length_cm' => 19.0,
                'price' => 75000,
                'category' => 'Travel',
                'format' => 'Digital',
                'image' => 'images/moshi.jpg',
            ],
            [
                'title' => 'Annyeong, Korean Fever!',
                'author' => 'Syamsul Arifin',
                'isbn' => '9786025992254',
                'publisher' => 'C-Klik Media',
                'publication_date' => '2019-09-04',
                'pages' => 141,
                'weight_grams' => 174,
                'width_cm' => 14.0,
                'length_cm' => 20.0,
                'price' => 25000,
                'category' => 'Travel',
                'format' => 'Soft Cover',
                'image' => 'images/anyeong.jpeg',
            ],
            [
                'title' => 'K-Pop Dictionary Gaul',
                'author' => 'Woosung Kang',
                'isbn' => '9786021201480',
                'publisher' => 'Renebook',
                'publication_date' => '2019-05-01',
                'pages' => 244,
                'weight_grams' => 200,
                'width_cm' => 14.0,
                'length_cm' => 21.0,
                'price' => 20000,
                'category' => 'Travel',
                'format' => 'Soft Cover',
                'image' => 'images/kpop.jpeg',
            ],
        ];

        foreach ($books as $book) {
            Book::create([
                ...collect($book)->except(['category', 'format'])->all(),
                'category_id' => $categories[$book['category']],
                'format_id' => $formats[$book['format']],
                'stock' => 8,
            ]);
        }
    }
}
