<?php

namespace Database\Seeders;

use App\Models\Planet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $planets = [
            [
                'name' => 'Merkurius',
                'nickname' => 'Planet Terdekat dengan Matahari',
                'position' => 1,
                'type' => 'terrestrial',
                'diameter_km' => 4879,
                'distance_from_sun_km' => 57909227,
                'description' => 'Planet terkecil di tata surya kami, panas, dan berbatu.',
                'detailed_info' => 'Merkurius adalah planet pertama dari Matahari. Meskipun kecil, Merkurius adalah planet terdekat dengan Matahari. Permukaan Merkurius sangat panas pada siang hari (430°C) namun sangat dingin di malam hari (-180°C). Planet ini tidak memiliki atmosfer, sehingga tidak ada angin atau cuaca. Satu hari di Merkurius lebih panjang dari satu tahunnya!',
                'moons' => 0,
                'temperature_celsius' => 167,
                'color' => '#8C7853',
                'image_url' => '/images/merkurius.png'
            ],
            [
                'name' => 'Venus',
                'nickname' => 'Planet Paling Panas',
                'position' => 2,
                'type' => 'terrestrial',
                'diameter_km' => 12104,
                'distance_from_sun_km' => 108209475,
                'description' => 'Planet terdekat dengan Bumi, sangat panas dengan tekanan atmosfer tinggi.',
                'detailed_info' => 'Venus adalah planet kedua dari Matahari dan sering disebut "bintang pagi" atau "bintang sore". Venus memiliki awan tebal yang mencerminkan cahaya matahari, sehingga sangat terang. Planet ini memiliki permukaan yang paling panas di tata surya (464°C), bahkan lebih panas dari Merkurius! Atmosfer Venus terdiri dari karbon dioksida yang sangat tebal, menciptakan efek rumah kaca yang ekstrem. Fakta menarik: Venus berputar dari timur ke barat (berlawanan dengan planet lain).',
                'moons' => 0,
                'temperature_celsius' => 464,
                'color' => '#FFC649',
                'image_url' => '/images/venus.png'
            ],
            [
                'name' => 'Bumi',
                'nickname' => 'Planet Biru - Rumah Kita',
                'position' => 3,
                'type' => 'terrestrial',
                'diameter_km' => 12742,
                'distance_from_sun_km' => 149597871,
                'description' => 'Planet ketiga, satu-satunya dikenal memiliki kehidupan. Planet kita!',
                'detailed_info' => 'Bumi adalah planet ketiga dari Matahari dan satu-satunya planet yang diketahui memiliki kehidupan. Permukaan Bumi terdiri dari 71% air dan 29% daratan. Atmosfer Bumi terdiri dari nitrogen (78%), oksigen (21%), dan gas lainnya. Planet kita memiliki satu bulan alami yang mengatur pasang surut laut. Jarak Bumi dari Matahari yang sempurna memungkinkan kehidupan berkembang di planet ini. Bumi juga memiliki medan magnet yang melindungi kita dari radiasi matahari.',
                'moons' => 1,
                'temperature_celsius' => 15,
                'color' => '#4B9FDB',
                'image_url' => '/images/bumi.png'
            ],
            [
                'name' => 'Mars',
                'nickname' => 'Planet Merah',
                'position' => 4,
                'type' => 'terrestrial',
                'diameter_km' => 6779,
                'distance_from_sun_km' => 227923663,
                'description' => 'Planet merah yang dikenal sebagai target eksplorasi ruang angkasa.',
                'detailed_info' => 'Mars adalah planet keempat dari Matahari dan dinamakan sesuai dewa perang Romawi. Warna merahnya berasal dari besi oksida (karat) di permukaan. Mars memiliki dua bulan kecil bernama Phobos dan Deimos. Planet ini memiliki karakteristik yang menarik seperti Valles Marineris (lembah terbesar di tata surya) dan Olympus Mons (gunung berapi terbesar). Atmosfer Mars sangat tipis dan sebagian besar terdiri dari karbon dioksida. Saat ini, NASA dan lembaga antariksa lainnya sedang melakukan eksplorasi untuk menemukan air dan bukti kehidupan masa lalu di Mars.',
                'moons' => 2,
                'temperature_celsius' => -63,
                'color' => '#E27B58',
                'image_url' => '/images/mars.png'
            ],
            [
                'name' => 'Jupiter',
                'nickname' => 'Raksasa Gas Terbesar',
                'position' => 5,
                'type' => 'gas giant',
                'diameter_km' => 139820,
                'distance_from_sun_km' => 778496447,
                'description' => 'Planet terbesar dengan badai besar dan banyak bulan.',
                'detailed_info' => 'Jupiter adalah planet kelima dari Matahari dan planet terbesar di tata surya. Garis besar di permukaan Jupiter adalah pita awan yang terdiri dari hidrogen dan helium. Ciri khas Jupiter adalah Bintik Merah Besar - badai besar yang telah berlangsung selama berabad-abad. Jupiter memiliki 95 bulan yang diketahui, termasuk empat bulan Galilean (Io, Europa, Ganymede, dan Callisto). Jupiter memancarkan lebih banyak energi daripada yang diterimanya dari Matahari. Planet ini memiliki medan magnet yang sangat kuat dan cincin yang samar.',
                'moons' => 95,
                'temperature_celsius' => -110,
                'color' => '#C88B3A',
                'image_url' => '/images/jupiter.png'
            ],
            [
                'name' => 'Saturnus',
                'nickname' => 'Planet Cincin',
                'position' => 6,
                'type' => 'gas giant',
                'diameter_km' => 116460,
                'distance_from_sun_km' => 1427102471,
                'description' => 'Planet terkenal dengan cincinnya yang indah.',
                'detailed_info' => 'Saturnus adalah planet keenam dari Matahari dan terkenal karena cincinnya yang spektakuler. Cincin Saturnus terdiri dari miliaran partikel es dan batu dengan ukuran dari debu hingga gunung es. Saturnus adalah planet gas raksasa dengan komposisi sebagian besar hidrogen dan helium. Planet ini memiliki 146 bulan yang diketahui, termasuk Titan yang besar dengan atmosfer tebal. Saturnus adalah planet paling ringan - jika ada lautan besar, Saturnus akan mengapung! Kecepatan angin di Saturnus dapat mencapai 1800 km/jam, lebih cepat daripada badai Bintik Merah Besar di Jupiter.',
                'moons' => 146,
                'temperature_celsius' => -140,
                'color' => '#FAD5A5',
                'image_url' => '/images/saturnus.png'
            ],
            [
                'name' => 'Uranus',
                'nickname' => 'Planet yang Berputar Miring',
                'position' => 7,
                'type' => 'ice giant',
                'diameter_km' => 50724,
                'distance_from_sun_km' => 2870972220,
                'description' => 'Planet biru-hijau dengan rotasi yang unik.',
                'detailed_info' => 'Uranus adalah planet ketujuh dari Matahari dan planet es raksasa. Fitur paling unik Uranus adalah rotasinya - planet ini berputar pada sisinya dengan sumbu rotasi hampir sejajar dengan orbitnya (kemiringan 98 derajat). Warna biru-hijau Uranus berasal dari metana di atmosfernya. Uranus memiliki 27 bulan yang diketahui dan sistem cincin yang samar. Planet ini dikenal sebagai planet paling dingin di tata surya dengan suhu sekitar -224°C. Angin di Uranus dapat mencapai 900 km/jam. Uranus adalah planet terjauh yang dapat dilihat dengan mata telanjang, meskipun sangat redup.',
                'moons' => 27,
                'temperature_celsius' => -224,
                'color' => '#4FD0E7',
                'image_url' => '/images/uranus.png'
            ],
            [
                'name' => 'Neptunus',
                'nickname' => 'Planet Angin Kuat',
                'position' => 8,
                'type' => 'ice giant',
                'diameter_km' => 49244,
                'distance_from_sun_km' => 4495060928,
                'description' => 'Planet terjauh dengan badai angin yang paling kuat.',
                'detailed_info' => 'Neptunus adalah planet kedelapan dan terjauh dari Matahari. Seperti Uranus, Neptunus adalah planet es raksasa dengan atmosfer yang terdiri dari hidrogen, helium, dan metana. Neptunus memiliki warna biru yang indah akibat metana di atmosfernya. Planet ini dikenal dengan angin paling kuat di tata surya yang dapat mencapai 2100 km/jam. Neptunus memiliki 16 bulan yang diketahui, termasuk Triton yang menarik dengan geyser nitrogen. Planet ini dinamai berdasarkan dewa laut Romawi. Suhu di Neptunus sekitar -200°C, namun planet ini memancarkan lebih banyak energi daripada yang diterimanya dari Matahari.',
                'moons' => 16,
                'temperature_celsius' => -200,
                'color' => '#4166F5',
                'image_url' => '/images/neptunus.png'
            ]
        ];

        foreach ($planets as $planet) {
            Planet::create($planet);
        }
    }
}
