<?php

namespace App\Support;

class ErlesProfileData
{
    /**
     * Informasi utama profil merek dan kontak Erles Bakery.
     *
     * @return array{
     *     name: string,
     *     short_name: string,
     *     tagline: string,
     *     founder: string,
     *     founder_role: string,
     *     established_note: string,
     *     phone: string,
     *     whatsapp_digits: string,
     *     whatsapp_url: string,
     *     email: string,
     *     address: string,
     *     address_short: string,
     *     hours: string,
     *     fresh_note: string,
     *     instagram_url: string,
     *     instagram_handle: string,
     *     maps_url: string,
     *     maps_embed_url: string
     * }
     */
    public static function siteInfo(): array
    {
        return [
            'name' => 'Erles Bakery',
            'short_name' => 'erles',
            'tagline' => 'Freshly Baked Goods Every Day',
            'founder' => 'Bu Erni Lestari',
            'founder_role' => 'Founder & Head Baker',
            'established_note' => 'Homemade Artisan Bakery • Lowokwaru, Kota Malang',
            'phone' => '+62 821-4534-6270',
            'whatsapp_digits' => '6282145346270',
            'whatsapp_url' => 'https://wa.me/6282145346270',
            'email' => 'erlesbakery.mlg@gmail.com',
            'address' => 'Jl. Ikan Gurami Gg. II No.7e, Tunjungsekar, Kec. Lowokwaru, Kota Malang, Jawa Timur 65143',
            'address_short' => 'Jl. Ikan Gurami Gg. II No.7e, Lowokwaru, Malang',
            'hours' => 'Senin – Minggu: 07.00 – 21.00 WIB',
            'fresh_note' => 'Panggangan pertama mulai pukul 04.00 WIB & siap pukul 06.30 WIB setiap pagi',
            'instagram_url' => 'https://www.instagram.com/erles_donut.mlg',
            'instagram_handle' => '@erles_donut.mlg',
            'maps_url' => 'https://maps.app.goo.gl/P8WgohV3db6iBKWX6',
            'maps_embed_url' => 'https://maps.google.com/maps?q=-7.9254188,112.6231506&t=&z=17&ie=UTF8&iwloc=&output=embed',
        ];
    }

    /**
     * Daftar kategori katalog produk Erles Bakery.
     *
     * @return array<int, string>
     */
    public static function categories(): array
    {
        return [
            'Semua',
            'Roti Manis',
            'Donat Kentang',
            'Sourdough & Artisan',
            'Hampers',
        ];
    }

    /**
     * Seluruh koleksi produk katalog profil Erles Bakery.
     *
     * @return array<int, array{
     *     id: int,
     *     name: string,
     *     category: string,
     *     price: string,
     *     badge: string,
     *     featured: bool,
     *     description: string,
     *     ingredients: string,
     *     freshness: string,
     *     image: string
     * }>
     */
    public static function catalogProducts(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Roti Abon Sapi Spesial',
                'category' => 'Roti Manis',
                'price' => 'Rp 7.500',
                'badge' => 'Best Seller',
                'featured' => true,
                'description' => 'Roti manis super empuk bertabur abon sapi gurih melimpah dengan olesan saus manis khas dapur Erles.',
                'ingredients' => 'Tepung protein tinggi, mentega murni, susu segar, abon sapi asli, saus krim manis.',
                'freshness' => 'Dipanggang segar pukul 04.00 WIB • Tahan 2–3 hari suhu ruang.',
                'image' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 2,
                'name' => 'Donat Kentang Gula Halus',
                'category' => 'Donat Kentang',
                'price' => 'Rp 2.500',
                'badge' => 'Klasik Malang',
                'featured' => true,
                'description' => 'Donat kentang kukus tradisional asli Malang, tekstur lembut kenyal alami dengan taburan gula halus dingin.',
                'ingredients' => 'Kentang kukus lokal Malang, tepung pilihan, kuning telur, mentega murni, gula dingin.',
                'freshness' => 'Digoreng pagi hari • Tetap empuk hingga keesokan hari tanpa pelembut sintetis.',
                'image' => 'https://images.unsplash.com/photo-1551106652-a5bcf4b29ab6?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 3,
                'name' => 'Sourdough Country Boule',
                'category' => 'Sourdough & Artisan',
                'price' => 'Rp 45.000',
                'badge' => 'Fermentasi 24 Jam',
                'featured' => true,
                'description' => 'Kerak keemasan renyah berongga lembut hasil fermentasi dingin 24 jam menggunakan ragi alami dapur Bu Erni.',
                'ingredients' => 'Tepung gandum pilihan, starter ragi alami (levain), air mineral, garam laut murni.',
                'freshness' => 'Tanpa ragi instan & pengawet • Tahan 4 hari suhu ruang atau 3 minggu di freezer.',
                'image' => 'https://images.unsplash.com/photo-1589367920969-ab8e050bbb04?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 4,
                'name' => 'Roti Pisang Coklat Keju',
                'category' => 'Roti Manis',
                'price' => 'Rp 6.500',
                'badge' => 'Favorit Keluarga',
                'featured' => true,
                'description' => 'Paduan pisang raja manis alami, lelehan cokelat lumer, dan taburan keju cheddar gurih dalam adonan lembut.',
                'ingredients' => 'Pisang raja matang pohon, cokelat pasta, keju cheddar, mentega murni, tepung terigu.',
                'freshness' => 'Dipanggang setiap pagi • Cocok untuk teman minum teh dan bekal keluarga.',
                'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 5,
                'name' => 'Donat Meses Coklat Klasik',
                'category' => 'Donat Kentang',
                'price' => 'Rp 5.000',
                'badge' => 'Favorit Anak',
                'featured' => true,
                'description' => 'Donat kentang empuk dengan olesan buttercream lembut dan taburan meses cokelat tebal yang melimpah.',
                'ingredients' => 'Adonan donat kentang kukus, buttercream vanila lembut, meses cokelat premium.',
                'freshness' => 'Dibuat harian sesuai jadwal panggangan pagi • Tanpa bahan pengawet.',
                'image' => 'https://images.unsplash.com/photo-1527515862127-a4fc05baf7a5?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 6,
                'name' => 'Hampers Deluxe Kue & Roti',
                'category' => 'Hampers',
                'price' => 'Rp 350.000',
                'badge' => 'Hantaran Eksklusif',
                'featured' => true,
                'description' => 'Hardbox eksklusif pita satin berisi 3 toples kue kering butter Wisman (Nastar, Kastengel, Putri Salju) & kartu ucapan.',
                'ingredients' => 'Butter Wisman murni, selai nanas homemade, keju edam tua, kacang mede, gula halus.',
                'freshness' => 'Sistem made-to-order • Termasuk kartu ucapan tulisan tangan personal.',
                'image' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 7,
                'name' => 'Roti Sosis Sapi Panggang',
                'category' => 'Roti Manis',
                'price' => 'Rp 6.000',
                'badge' => 'Menu Sarapan',
                'featured' => false,
                'description' => 'Roti lembut dengan isian sosis sapi pilihan berpadu saus gurih dan peterseli panggang harum.',
                'ingredients' => 'Sosis sapi pilihan, adonan roti susu, saus tomat gurih, mayones panggang.',
                'freshness' => 'Hangat dari oven pukul 06.30 WIB • Praktis untuk sarapan pagi.',
                'image' => 'https://images.unsplash.com/photo-1586444248902-2f64eddc13df?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 8,
                'name' => 'Roti Keju Cheddar Manis',
                'category' => 'Roti Manis',
                'price' => 'Rp 5.500',
                'badge' => 'Harum Mentega',
                'featured' => false,
                'description' => 'Roti manis lembut berisi krim keju gurih dengan parutan keju cheddar panggang keemasan di atasnya.',
                'ingredients' => 'Keju cheddar parut, krim keju manis, mentega murni, susu full cream.',
                'freshness' => 'Dipanggang segar setiap subuh • Serat roti lembut berlapis.',
                'image' => 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 9,
                'name' => 'Roti Mini Pizza Rempah',
                'category' => 'Roti Manis',
                'price' => 'Rp 7.000',
                'badge' => 'Gurih',
                'featured' => false,
                'description' => 'Roti mini pizza dengan topping potongan sosis sapi, saus tomat oregano, dan lelehan keju gurih.',
                'ingredients' => 'Adonan roti empuk, sosis sapi, saus bolognese oregano, keju leleh.',
                'freshness' => 'Siap santap setiap pagi • Nikmat dihangatkan kembali 2 menit.',
                'image' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 10,
                'name' => 'Donat Coklat Almond Panggang',
                'category' => 'Donat Kentang',
                'price' => 'Rp 7.500',
                'badge' => 'Premium Glaze',
                'featured' => false,
                'description' => 'Donat kentang berbalut glaze dark chocolate pekat bertabur irisan kacang almond panggang renyah.',
                'ingredients' => 'Donat kentang lokal, dark chocolate couverture, irisan kacang almond sangrai.',
                'freshness' => 'Topping disiram segar setelah donat dingin sempurna.',
                'image' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 11,
                'name' => 'Olive & Rosemary Ciabatta',
                'category' => 'Sourdough & Artisan',
                'price' => 'Rp 32.000',
                'badge' => 'Artisan Italia',
                'featured' => false,
                'description' => 'Roti klasik Italia berhidrasi tinggi dengan potongan buah zaitun hitam dan aroma daun rosemary segar.',
                'ingredients' => 'Tepung artisan, extra virgin olive oil, buah zaitun hitam, rosemary segar.',
                'freshness' => 'Rongga kenyal lembap • Pasangan sempurna sup hangat atau sandwich.',
                'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 12,
                'name' => 'Roti Abon 1 Loyang (40 × 40 cm)',
                'category' => 'Hampers',
                'price' => 'Rp 65.000',
                'badge' => 'Loyang Keluarga',
                'featured' => false,
                'description' => 'Porsi besar satu loyang penuh 40 × 40 cm bertabur abon sapi tebal, favorit untuk acara pengajian, rapat, dan hantaran.',
                'ingredients' => 'Satu loyang penuh roti sobek lembut, saus krim manis, abon sapi spesial.',
                'freshness' => 'Dibuat berdasarkan pesanan (made-to-order) agar tiba dalam kondisi hangat.',
                'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=800&q=80',
            ],
        ];
    }

    /**
     * Produk unggulan untuk ditampilkan di halaman Beranda.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function featuredProducts(): array
    {
        return array_values(array_filter(
            self::catalogProducts(),
            fn (array $product): bool => $product['featured'] === true
        ));
    }

    /**
     * Empat keunggulan utama dapur Erles Bakery.
     *
     * @return array<int, array{num: string, title: string, desc: string}>
     */
    public static function whyPillars(): array
    {
        return [
            [
                'num' => '01',
                'title' => 'Panggangan Subuh 04.00 WIB',
                'desc' => 'Seluruh roti dan donat mulai dipanggang setiap subuh oleh Bu Erni Lestari di Lowokwaru Malang, memastikan kehangatan segar saat tiba di meja Anda.',
            ],
            [
                'num' => '02',
                'title' => 'Kentang Segar & Mentega Murni',
                'desc' => 'Donat kentang empuk alami dari kentang kukus lokal Malang, dipadukan mentega murni dan ragi hidup tanpa pelembut kimia sintetis.',
            ],
            [
                'num' => '03',
                'title' => 'Fermentasi Lambat 24 Jam',
                'desc' => 'Sourdough difermentasikan dingin selama 24 jam untuk menghasilkan rongga remah kenyal, kerak keemasan renyah, dan lebih ramah pencernaan.',
            ],
            [
                'num' => '04',
                'title' => 'Sistem Made-To-Order',
                'desc' => 'Setiap batch dibuat sesuai jadwal harian dalam jumlah terjaga, memastikan tidak ada roti sisa kemarin baik untuk keluarga maupun hampers hantaran.',
            ],
        ];
    }

    /**
     * Statistik dedikasi dan komitmen kualitas dapur Erles Bakery.
     *
     * @return array<int, array{num: string, label: string, desc: string}>
     */
    public static function stats(): array
    {
        return [
            [
                'num' => '04.00 WIB',
                'label' => 'Mulai Memanggang',
                'desc' => 'Oven dinyalakan setiap subuh agar panggangan tiba dalam kondisi hangat dan segar.',
            ],
            [
                'num' => '24 Jam',
                'label' => 'Fermentasi Alami',
                'desc' => 'Fermentasi lambat ragi starter untuk aroma khas dan tekstur remah optimal.',
            ],
            [
                'num' => '100%',
                'label' => 'Bahan Pangan Halal',
                'desc' => 'Komitmen bahan bersih tanpa pengawet atau pemanis buatan, aman bagi keluarga.',
            ],
            [
                'num' => '12+',
                'label' => 'Varian Unggulan',
                'desc' => 'Koleksi roti manis, donat kentang, sourdough, dan hampers yang dirawat kualitasnya.',
            ],
        ];
    }

    /**
     * Pilar keahlian kerajinan tangan dapur Erles Bakery.
     *
     * @return array<int, array{title: string, role: string, tag: string, desc: string, image: string}>
     */
    public static function artisanPillars(): array
    {
        return [
            [
                'title' => 'Ragi Alami Sourdough',
                'role' => 'Fermentasi Lambat 24 Jam',
                'tag' => 'Artisan Craft',
                'desc' => 'Starter ragi alami dirawat setiap hari dengan tepung pilihan untuk menghasilkan kerak renyah keemasan dan remah berongga lembut.',
                'image' => 'https://images.unsplash.com/photo-1589367920969-ab8e050bbb04?auto=format&fit=crop&w=700&q=80',
            ],
            [
                'title' => 'Donat Kentang Kukus',
                'role' => 'Resep Asli Kota Malang',
                'tag' => 'Resep Legendaris',
                'desc' => 'Menggunakan kentang kukus asli hasil pertanian dataran tinggi Malang, menghadirkan keempukan alami yang bertahan hingga keesokan hari.',
                'image' => 'https://images.unsplash.com/photo-1551106652-a5bcf4b29ab6?auto=format&fit=crop&w=700&q=80',
            ],
            [
                'title' => 'Hampers & Hantaran',
                'role' => 'Sentuhan Kasih Personal',
                'tag' => 'Bingkisan Hangat',
                'desc' => 'Dikemas rapi dalam kotak eksklusif dengan kartu ucapan tulisan tangan untuk hantaran silaturahmi, hari raya, dan momen spesial keluarga.',
                'image' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=700&q=80',
            ],
        ];
    }

    /**
     * Ulasan pelanggan tetap Erles Bakery di Malang.
     *
     * @return array<int, array{name: string, role: string, quote: string}>
     */
    public static function testimonials(): array
    {
        return [
            [
                'name' => 'Ibu Ratna',
                'role' => 'Pelanggan Harian • Lowokwaru, Malang',
                'quote' => 'Donat kentangnya lembut sekali dan tetap empuk sampai besoknya, wangi menteganya terasa jujur. Roti abon dan sourdough-nya selalu jadi favorit sarapan keluarga kami.',
            ],
            [
                'name' => 'Pak Hendra Wijaya',
                'role' => 'Pemesan Hampers Kantor • Klojen, Malang',
                'quote' => 'Pesan roti abon loyang besar dan hampers untuk acara kantor selalu tepat waktu dan masih hangat. Kemasannya rapi dan kartu ucapannya sangat berkesan.',
            ],
            [
                'name' => 'Kak Nadia Putri',
                'role' => 'Pecinta Roti Artisan • Soekarno Hatta, Malang',
                'quote' => 'Susah cari sourdough rumahan yang crust-nya renyah tapi dalamnya moist di Malang. Buatan Bu Erni benar-benar terasa dibuat dengan sepenuh hati.',
            ],
        ];
    }

    /**
     * Artikel cerita dan catatan dapur Bu Erni Lestari.
     *
     * @return array<string, array{
     *     slug: string,
     *     title: string,
     *     category: string,
     *     date: string,
     *     author: string,
     *     role: string,
     *     read_time: string,
     *     image: string,
     *     excerpt: string,
     *     blocks: array<int, array{type: string, text: string, title?: string}>,
     *     recommended: array<int, array{name: string, price: string, tag: string}>
     * }>
     */
    public static function stories(): array
    {
        return [
            'panggangan-musim-ini-dapur-malang' => [
                'slug' => 'panggangan-musim-ini-dapur-malang',
                'title' => 'Apa yang Sedang Kami Panggang Musim Ini di Dapur Malang',
                'category' => 'SEASONAL',
                'date' => '15 April 2026',
                'author' => 'Bu Erni Lestari',
                'role' => 'Founder & Head Baker',
                'read_time' => '4 menit baca',
                'image' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1000&q=85',
                'excerpt' => 'Kisah pemilihan varietas gandum utuh, fermentasi sourdough 24 jam, dan racikan donat kentang lokal segar langsung dari dapur Tunjungsekar, Lowokwaru.',
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Pagi di Lowokwaru selalu dimulai lebih awal bagi kami. Tepat pukul 04.00 subuh, saat udara Kota Malang masih diselimuti hawa dingin, oven di dapur Erles Bakery sudah mulai memancarkan kehangatan pertama. Bagi saya, memanggang bukan sekadar memproses tepung dan air, melainkan percakapan sabar antara waktu, suhu ruang, dan ragi alami.',
                    ],
                    [
                        'type' => 'heading',
                        'text' => 'Memilih Kentang Segar Lokal Malang untuk Tekstur Donat Legendaris',
                    ],
                    [
                        'type' => 'paragraph',
                        'text' => 'Banyak pelanggan bertanya mengapa donat kentang Erles Bakery memiliki kelembutan yang bertahan hingga malam hari tanpa terasa berminyak. Kuncinya terletak pada pemilihan kentang lokal dataran tinggi Malang yang dikukus di hari yang sama dan dilumatkan selagi hangat ke dalam adonan bersama mentega murni tanpa pelembut kimia sintetis.',
                    ],
                    [
                        'type' => 'heading',
                        'text' => 'Sourdough Fermentasi 24 Jam: Kesabaran yang Membuahkan Rongga Sempurna',
                    ],
                    [
                        'type' => 'paragraph',
                        'text' => 'Adonan Sourdough Country Boule melalui fermentasi dingin selama 24 jam penuh. Proses lambat ini memecah gluten secara alami sehingga menghasilkan kerak keemasan renyah, bagian dalam kenyal berongga, serta jauh lebih nyaman bagi pencernaan.',
                    ],
                    [
                        'type' => 'tip',
                        'title' => 'Tips Menikmati dari Dapur Bu Erni',
                        'text' => 'Iris sourdough setebal 1,5 cm, panggang sebentar di wajan dengan sedikit salted butter hingga kecokelatan, lalu sajikan bersama kopi hangat khas Malang.',
                    ],
                ],
                'recommended' => [
                    ['name' => 'Sourdough Country Boule', 'price' => 'Rp 45.000', 'tag' => 'Artisan Favorite'],
                    ['name' => 'Donat Kentang Gula Halus', 'price' => 'Rp 2.500', 'tag' => 'Best Seller'],
                ],
            ],
            'suhu-mentega-dan-serat-roti' => [
                'slug' => 'suhu-mentega-dan-serat-roti',
                'title' => 'Mengapa Suhu Mentega Mengubah Seluruh Hasil Panggangan Roti',
                'category' => 'BAKING CRAFT',
                'date' => '10 April 2026',
                'author' => 'Bu Erni Lestari',
                'role' => 'Founder & Head Baker',
                'read_time' => '5 menit baca',
                'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1000&q=85',
                'excerpt' => 'Eksplorasi teknik memasukkan mentega bersuhu sejuk, titik leleh lemak susu murni, dan pengaruhnya terhadap kelembutan serat roti rumahan.',
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Di dapur Erles Bakery, mentega bukan sekadar pelengkap rasa, melainkan penentu utama apakah sepotong roti akan memiliki serat halus yang lembut saat disobek atau justru kering dan mudah remuk.',
                    ],
                    [
                        'type' => 'heading',
                        'text' => 'Titik Kritis Emulsi Lemak dan Jalinan Gluten',
                    ],
                    [
                        'type' => 'paragraph',
                        'text' => 'Kami selalu menguleni adonan hingga setengah kalis terlebih dahulu sebelum memasukkan mentega murni bersuhu 16°C–18°C secara bertahap. Teknik ini menjaga jalinan gluten tetap kuat sekaligus mengunci kelembapan alami di dalam setiap serat roti.',
                    ],
                    [
                        'type' => 'tip',
                        'title' => 'Rahasia Dapur Rumahan',
                        'text' => 'Gunakan mentega murni berkualitas baik agar roti melepaskan aroma susu karamel alami yang bersih tanpa meninggalkan rasa licin di langit-langit mulut.',
                    ],
                ],
                'recommended' => [
                    ['name' => 'Roti Abon Sapi Spesial', 'price' => 'Rp 7.500', 'tag' => 'Lembut Berlapis'],
                    ['name' => 'Olive & Rosemary Ciabatta', 'price' => 'Rp 32.000', 'tag' => 'High Hydration'],
                ],
            ],
            'ritual-roti-akhir-pekan-sourdough' => [
                'slug' => 'ritual-roti-akhir-pekan-sourdough',
                'title' => 'Roti Akhir Pekan: Ritual Panggangan Lambat Penuh Makna',
                'category' => 'STORIES & RECIPES',
                'date' => '02 April 2026',
                'author' => 'Bu Erni Lestari',
                'role' => 'Founder & Head Baker',
                'read_time' => '4 menit baca',
                'image' => 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=1000&q=85',
                'excerpt' => 'Bagaimana tradisi menikmati sepotong roti hangat bersama keluarga di akhir pekan mengajarkan kita tentang kesabaran dan kebersamaan.',
                'blocks' => [
                    [
                        'type' => 'paragraph',
                        'text' => 'Akhir pekan memiliki ritme yang lebih hangat. Saat hari kerja berjalan serba cepat, Sabtu dan Minggu pagi menjadi momen berkumpul keluarga di meja makan ditemani aroma roti segar yang baru tiba dari dapur kami.',
                    ],
                    [
                        'type' => 'heading',
                        'text' => 'Membawa Kehangatan ke Rumah Kerabat',
                    ],
                    [
                        'type' => 'paragraph',
                        'text' => 'Banyak warga Malang mengirimkan bingkisan donat kentang dan hampers kue kering kami kepada orang tua maupun sahabat. Kartu ucapan bertulis tangan selalu kami sertakan karena sepotong roti adalah wujud perhatian yang tulus.',
                    ],
                    [
                        'type' => 'tip',
                        'title' => 'Saran Penyajian Akhir Pekan',
                        'text' => 'Sajikan potongan ciabatta atau sourdough hangat dengan sedikit minyak zaitun, sejumput garam laut, atau olesan mentega tawar di pagi hari.',
                    ],
                ],
                'recommended' => [
                    ['name' => 'Donat Coklat Almond Panggang', 'price' => 'Rp 7.500', 'tag' => 'Weekend Treat'],
                    ['name' => 'Hampers Deluxe Kue & Roti', 'price' => 'Rp 350.000', 'tag' => 'Gift Box'],
                ],
            ],
        ];
    }

    /**
     * Ambil satu cerita berdasarkan slug atau null jika tidak ditemukan.
     *
     * @return array<string, mixed>|null
     */
    public static function findStory(string $slug): ?array
    {
        $stories = self::stories();

        return $stories[$slug] ?? null;
    }

    /**
     * Daftar pertanyaan umum (FAQ) seputar profil dan layanan Erles Bakery.
     *
     * @return array<int, array{q: string, a: string}>
     */
    public static function faqs(): array
    {
        return [
            [
                'q' => 'Kapan jadwal panggangan roti dan donat di Erles Bakery?',
                'a' => 'Seluruh panggangan dimulai setiap subuh pukul 04.00 WIB oleh Bu Erni Lestari di dapur Lowokwaru, Kota Malang. Batch pertama siap diambil atau dikirim mulai pukul 06.30 WIB dalam kondisi hangat segar.',
            ],
            [
                'q' => 'Apakah produk Erles Bakery menggunakan bahan pengawet?',
                'a' => 'Tidak. Seluruh roti manis, donat kentang lokal, sourdough, dan kue kering kami dibuat 100% tanpa bahan pengawet sintetis maupun pelembut kimiawi.',
            ],
            [
                'q' => 'Apakah melayani kunjungan langsung dan pengiriman area Malang?',
                'a' => 'Ya, dapur kami berlokasi di Jl. Ikan Gurami Gg. II No.7e, Tunjungsekar, Lowokwaru, Kota Malang (buka 07.00 – 21.00 WIB) serta melayani pengiriman kurir instan ke seluruh Malang Raya.',
            ],
            [
                'q' => 'Berapa lama daya tahan roti sourdough dan donat kentang?',
                'a' => 'Donat kentang paling nikmat disantap dalam 1–2 hari pada suhu ruang. Roti sourdough bertahan 3–4 hari di wadah tertutup atau hingga 3–4 minggu apabila disimpan rapat di dalam freezer.',
            ],
        ];
    }
}
