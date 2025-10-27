<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the blog posts.
     */
    public function index()
    {
        $posts = [
            [
                'id' => 1,
                'slug' => 'acara-di-jcc-pusat-event-bergengsi',
                'title' => 'Acara di JCC: Pusat Event Bergengsi di Jakarta yang Selalu Jadi Sorotan',
                'excerpt' => 'Ketika berbicara tentang pusat acara besar di Jakarta, nama Jakarta Convention Center (JCC) hampir selalu muncul di urutan teratas...',
                'category' => 'Event Organizer',
                'image' => 'https://cms.disway.id/uploads/6d7eb3569c3bb7850bfb9439a07b5c28.png',
                'views' => 5,
                'comments_count' => 2,
                'author' => 'Admin',
                'published_at' => '10-14',
                'read_time' => 4
            ],
            [
                'id' => 2,
                'slug' => 'roadman-adalah-mengenal-lebih-dalam-peran-penting-di-dunia-event-dan-produksi',
                'title' => 'Roadman Adalah: Mengenal Lebih Dalam Peran Penting di Dunia Event dan Produksi',
                'excerpt' => 'Pernahkah Anda menghadiri sebuah konser besar, festival musik, atau acara pameran yang berjalan begitu rapi dari awal hingga akhir?...',
                'category' => 'Event Organizer',
                'image' => 'https://diexpo.com/wp-content/uploads/2023/01/01-Produksi-Event-12.jpg.webp',
                'views' => 3,
                'comments_count' => 1,
                'author' => 'Admin',
                'published_at' => '10-04',
                'read_time' => 4
            ],
            [
                'id' => 3,
                'slug' => 'event-organization-software-solusi-pintar-untuk-event-yang-lebih-sukses',
                'title' => 'Event Organization Software: Solusi Pintar untuk Event yang Lebih Sukses',
                'excerpt' => 'Menyelenggarakan sebuah event, baik itu konser, konferensi, hingga launching produk, bukanlah hal yang mudah. Banyak faktor yang harus...',
                'category' => 'Event Organizer',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRInlm-OYTtao-YxL-roRKhNIxmVHw3Ud0zYCuU5k6A&s',
                'author' => 'Admin',
                'published_at' => '08-18',
                'read_time' => 4
            ],
            [
                'id' => 4,
                'slug' => 'sosial-branding-adalah-strategi-jitu-bangun-citra-lewat-event-yang-berkesan',
                'title' => 'Sosial Branding Adalah: Strategi Jitu Bangun Citra Lewat Event yang Berkesan',
                'excerpt' => 'Di era digital sekarang, branding tidak hanya bicara soal logo, tagline, atau desain visual. Ada elemen yang sering kali dilupakan tapi...',
                'category' => 'Event Organizer',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSQWai2kUbDxI9PX_Ld8Oo3Q8T__vwvo7cEfGfMo0IjBA&s',
                'views' => 8,
                'comments_count' => 3,
                'author' => 'Admin',
                'published_at' => '08-28',
                'read_time' => 4
            ],
            [
                'id' => 5,
                'slug' => 'event-spaces-solusi-tepat-untuk-acara-yang-berkesan',
                'title' => 'Event Spaces: Solusi Tepat untuk Acara yang Berkesan',
                'excerpt' => 'Dalam dunia event, pemilihan lokasi bukan hanya soal tempat, tapi juga pengalaman. Ruang acara atau event spaces menjadi elemen penting...',
                'category' => 'Event Organizer',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRpkWXPKgh6hrSHoi3LSU09dFWJHwM7RqpFpxAfOYhHMQ&s',
                'views' => 8,
                'comments_count' => 3,
                'author' => 'Admin',
                'published_at' => '08-15',
                'read_time' => 4
            ],
            [
                'id' => 6,
                'slug' => 'macro-influencer-cara-cerdas-meningkatkan-exposure-brand-lewat-event',
                'title' => 'Macro Influencer: Cara Cerdas Meningkatkan Exposure Brand Lewat Event',
                'excerpt' => 'Di era digital sekarang, promosi nggak bisa lagi mengandalkan cara lama. Audiens semakin pintar memilih, mereka lebih percaya pada sosok...',
                'category' => 'Event Organizer',
                'image' => 'data:image/jpeg;base64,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',
                'views' => 8,
                'comments_count' => 3,
                'author' => 'Admin',
                'published_at' => '08-22',
                'read_time' => 4
            ],
            [
                'id' => 7,
                'slug' => 'event-management-kunci-sukses-di-balik-setiap-acara-spektakuler',
                'title' => 'Event Management: Kunci Sukses di Balik Setiap Acara Spektakuler',
                'excerpt' => 'Pernahkah Anda menghadiri sebuah acara yang terasa begitu rapi, mengesankan, dan meninggalkan kesan mendalam? Di balik kesuksesan setiap...',
                'category' => 'Event Organizer',
                'image' => 'data:image/jpeg;base64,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',
                'views' => 8,
                'comments_count' => 3,
                'author' => 'Admin',
                'published_at' => '08-22',
                'read_time' => 4
            ],
            [
                'id' => 8,
                'slug' => 'kontraktor-booth-pameran-solusi-kreatif-untuk-event-yang-sukses',
                'title' => 'Kontraktor Booth Pameran: Solusi Kreatif untuk Event yang Sukses',
                'excerpt' => 'Mengikuti pameran bukan sekadar hadir, tetapi bagaimana brand Anda bisa menarik perhatian pengunjung di tengah banyaknya kompetitor. Di...',
                'category' => 'Event Organizer',
                'image' => 'https://i.pinimg.com/1200x/49/f1/96/49f1962122ffca5bba84b14271370eb3.jpg',
                'views' => 8,
                'comments_count' => 3,
                'author' => 'Admin',
                'published_at' => '08-22',
                'read_time' => 4
            ],
            [
                'id' => 9,
                'slug' => 'media-planning-strategi-cerdas-untuk-maksimalkan-kesuksesa-event-anda',
                'title' => 'Media Planning: Strategi Cerdas untuk Maksimalkan Kesuksesan Event Anda',
                'excerpt' => 'Dalam dunia pemasaran, terutama di industri event organizer, ada satu hal yang sering menjadi pembeda antara event yang sukses besar...',
                'category' => 'Event Organizer',
                'image' => 'data:image/jpeg;base64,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',
                'views' => 8,
                'comments_count' => 3,
                'author' => 'Admin',
                'published_at' => '08-22',
                'read_time' => 4
            ]
        ];

        return view('blog', compact('posts'));
    }

    /**
     * Display the specified blog post.
     */
    public function show($slug)
    {
        $posts = [
            'acara-di-jcc-pusat-event-bergengsi' => [
                'id' => 1,
                'slug' => 'acara-di-jcc-pusat-event-bergengsi',
                'title' => 'Acara di JCC: Pusat Event Bergengsi di Jakarta yang Selalu Jadi Sorotan',
                'category' => 'Event Organizer',
                'tag' => 'VENUE',
                'image' => 'https://cms.disway.id/uploads/6d7eb3569c3bb7850bfb9439a07b5c28.png',
                'views' => 5,
                'comments_count' => 2,
                'author' => 'Admin',
                'published_at' => '10-14',
                'read_time' => 4,
                'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => 'Ketika berbicara tentang pusat acara besar di Jakarta, nama Jakarta Convention Center (JCC) hampir selalu muncul di urutan teratas. Gedung yang berlokasi di kawasan Gelora Bung Karno (GBK), Senayan, ini sudah puluhan tahun menjadi tuan rumah berbagai acara penting, mulai dari pameran internasional, konser musik, konferensi bisnis, hingga acara pernikahan mewah. Bisa dibilang, acara di JCC bukan hanya sekadar event biasa, tetapi juga bagian dari simbol prestise dan profesionalitas penyelenggaraannya.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Lalu, apa yang membuat JCC begitu istimewa hingga selalu menjadi pilihan utama penyelenggara acara? Mari kita bahas lebih detail.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Kenapa JCC Jadi Lokasi Favorit untuk Berbagai Acara?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Ada banyak alasan mengapa penyelenggara acara memilih JCC. Beberapa di antaranya adalah:'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Lokasi Strategis'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Terletak di jantung kota Jakarta, tepat di kawasan Senayan, JCC sangat mudah diakses dari berbagai arah. Baik tamu dari dalam kota maupun luar daerah tidak akan kesulitan menemukan lokasi ini. Ditambah lagi, akses transportasi umum seperti MRT, TransJakarta, hingga taksi online tersedia dengan sangat mudah.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Fasilitas Lengkap'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'JCC memiliki beragam ruang serbaguna dengan kapasitas bervariasi. Mulai dari Plenary Hall untuk konser atau seminar besar, hingga Assembly Hall dan ruang-ruang kecil untuk pertemuan bisnis atau workshop. Semua ruangan sudah didukung teknologi modern, sistem audio-visual yang canggih, serta tata lampu profesional.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Fleksibilitas Acara'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Salah satu keunggulan JCC adalah kemampuannya menyesuaikan kebutuhan event. Apapun jenis acaranya, mulai dari pameran otomotif, pernikahan megah, konser internasional, rapat tahunan perusahaan, hingga bazar kuliner, semua bisa diwujudkan di sini.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Prestise dan Reputasi'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mengadakan acara di JCC sering dianggap sebagai bentuk peningkatan citra. Banyak perusahaan besar maupun instansi pemerintah menjadikan JCC sebagai pilihan karena reputasinya yang sudah mendunia. Tamu undangan pun biasanya lebih terkesan jika acara berlangsung di tempat bergengsi ini.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Jenis-Jenis Acara yang Sering Digelar di JCC'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Agar lebih jelas, mari kita lihat jenis acara yang paling sering memanfaatkan fasilitas JCC:'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Pameran dan Expo'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Pameran internasional seperti Indonesia International Motor Show (IIMS) atau Jakarta International Handicraft Trade Fair (INACRAFT) rutin digelar di JCC. Area luas dan fasilitas memadai membuat ribuan pengunjung dapat hadir setiap harinya.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Konferensi dan Seminar'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Banyak konferensi berskala nasional maupun internasional diadakan di sini. Mulai dari forum ekonomi, teknologi, kesehatan, hingga pendidikan, semuanya bisa berjalan lancar karena JCC memiliki ruang rapat dengan sistem audio-visual mumpuni.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Konser Musik dan Pertunjukan Seni'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Konser artis internasional maupun nasional sering menggunakan Plenary Hall JCC. Akustik ruangan yang baik serta kapasitas ribuan penonton membuat pengalaman konser semakin berkesan.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Acara Pernikahan Megah'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Bagi pasangan yang menginginkan pesta pernikahan mewah dengan ribuan tamu, JCC sering menjadi lokasi impian. Dekorasi mewah dan fasilitas modern membuat acara pernikahan di sini terasa lebih eksklusif.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Corporate Event'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Perusahaan sering mengadakan annual gathering, peluncuran produk, hingga rapat akbar di JCC. Lokasi yang prestisius ini membantu memperkuat branding perusahaan.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Tantangan Mengadakan Acara di JCC'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Walaupun JCC menawarkan banyak kelebihan, mengadakan acara di tempat sebesar ini tentu punya tantangan. Beberapa hal yang sering dihadapi antara lain:'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Persiapan Teknis yang Rumit: Semakin besar acara, semakin detail pula kebutuhan teknis seperti sound system, pencahayaan, hingga tata panggung.',
                            'Koordinasi dengan Vendor: Karena melibatkan banyak pihak, penyelenggara acara harus mampu mengatur vendor dekorasi, catering, dokumentasi, hingga keamanan.',
                            'Budget yang Lebih Besar: Acara di JCC biasanya membutuhkan biaya yang tidak kecil, sehingga perencanaan finansial harus benar-benar matang.'
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Di sinilah peran Event Organizer (EO) menjadi sangat penting. Dengan bantuan EO berpengalaman, tantangan tersebut bisa diatasi dengan lebih mudah.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Pentingnya Event Organizer untuk Acara di JCC'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mengatur acara di JCC bukan hanya soal sewa ruangan, tetapi juga bagaimana menciptakan pengalaman berkesan bagi tamu. Event Organizer (EO) memiliki peran vital untuk:'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Membuat Konsep Kreatif: EO akan membantu merancang tema dan konsep acara agar lebih menarik dan sesuai tujuan.',
                            'Mengelola Teknis Acara: Mulai dari tata panggung, lighting, audio, hingga alur acara, semuanya diurus secara profesional.',
                            'Efisiensi Waktu dan Biaya: Dengan pengalaman, EO bisa menekan biaya tanpa mengurangi kualitas acara.',
                            'Koordinasi Vendor: EO memiliki jaringan vendor terpercaya sehingga penyelenggara tidak perlu pusing mencari satu per satu.'
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Dengan kata lain, jika Anda ingin acara di JCC berjalan lancar, bekerja sama dengan EO berpengalaman adalah langkah yang tepat.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Bintang Kreasi Multivision: Event Organizer Jakarta untuk Acara Sukses di JCC'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Sebagai Event Organizer profesional, Bintang Kreasi Multivision memiliki pengalaman luas dalam mengelola berbagai jenis event di JCC. Dengan tim profesional, Bintang Kreasi Multivision sudah terbiasa mengelola berbagai jenis event mulai dari konferensi, pameran, corporate gathering, konser musik, hingga pernikahan mewah.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Mengapa harus Bintang Kreasi Multivision?'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Pengalaman luas dalam mengelola acara di lokasi bergengsi seperti JCC.',
                            'Kreativitas tinggi dalam membuat konsep acara yang unik dan berkesan.',
                            'Jaringan vendor terpercaya sehingga semua kebutuhan acara dapat dipenuhi dengan standar terbaik.',
                            'Pendekatan profesional dan fleksibel, menyesuaikan dengan anggaran serta kebutuhan klien.'
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Dengan Bintang Kreasi Multivision, Anda tidak hanya menyelenggarakan acara, tetapi juga menghadirkan pengalaman tak terlupakan bagi setiap tamu yang hadir.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Kesimpulan'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mengadakan acara di JCC bukan sekadar soal memilih lokasi, tetapi juga soal bagaimana acara tersebut direncanakan, dikelola, dan dieksekusi dengan sempurna. Reputasi JCC sebagai pusat event bergengsi di Jakarta menjadikannya pilihan utama bagi banyak perusahaan, instansi, maupun individu. Namun, agar acara berjalan mulus, kehadiran Event Organizer profesional sangatlah penting.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Jika Anda sedang merencanakan acara di JCC, percayakan kepada Bintang Kreasi Multivision – Event Organizer Jakarta yang siap membantu mewujudkan acara sukses, berkelas, dan berkesan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Hubungi Bintang Kreasi Multivision sekarang juga untuk konsultasi dan wujudkan acara impian Anda di JCC!'
                    ]
                ],
            ],
            'roadman-adalah-mengenal-lebih-dalam-peran-penting-di-dunia-event-dan-produksi' => [
                'id' => 2,
                'slug' => 'roadman-adalah-mengenal-lebih-dalam-peran-penting-di-dunia-event-dan-produksi',
                'title' => 'Roadman Adalah: Mengenal Lebih Dalam Peran Penting di Dunia Event dan Produksi',
                'category' => 'Event Organizer',
                'tag' => 'PRODUCTION',
                'image' => 'https://diexpo.com/wp-content/uploads/2023/01/01-Produksi-Event-12.jpg.webp',
                'views' => 3,
                'comments_count' => 1,
                'author' => 'Admin',
                'published_at' => '10-04',
                'read_time' => 4,
                'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => 'Pernahkah Anda menghadiri sebuah konser besar, festival musik, atau acara pameran yang berjalan begitu rapi dari awal hingga akhir? Panggung berdiri megah, sound system terdengar jernih, pencahayaan yang tepat menciptakan suasana dramatis, hingga pergerakan barang-barang produksi yang tertata. Di balik semua itu, ada satu peran penting yang sering kali tidak terlihat oleh mata penonton: roadman.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Banyak orang masih asing dengan istilah ini. Beberapa bahkan mengira bahwa roadman hanyalah orang yang mengangkat barang. Padahal, tugas roadman jauh lebih kompleks dan vital bagi keberlangsungan sebuah acara. Mari kita bahas lebih dalam.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Roadman Adalah…'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Secara sederhana, roadman adalah tenaga kerja yang bertugas menangani logistik, transportasi, serta instalasi peralatan dalam sebuah acara atau event. Mereka adalah orang-orang yang memastikan segala sesuatu yang berhubungan dengan peralatan produksi—mulai dari panggung, lighting, sound system, hingga dekorasi—tersedia di tempat, terpasang dengan benar, dan berfungsi optimal.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Bisa dibilang, roadman adalah "tulang punggung" di balik suksesnya sebuah acara. Tanpa mereka, peralatan tidak akan sampai tepat waktu, panggung tidak akan berdiri kokoh, bahkan acara bisa terhambat sebelum dimulai.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Tugas dan Tanggung Jawab Roadman'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Meski sering dianggap sebagai pekerjaan teknis, peran roadman sebenarnya cukup luas dan penfull tanggung jawab. Berikut beberapa tugas utama seorang roadman:'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Transportasi dan Distribusi Peralatan'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Roadman memastikan semua peralatan event diangkut dengan aman dari gudang menuju lokasi acara. Mereka juga bertugas menata barang di dalam truk agar tidak rusak selama perjalanan.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Loading dan Unloading'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Setibanya di lokasi, roadman bertugas membongkar barang dengan hati-hati, lalu memindahkannya ke area yang tepat sesuai instruksi tim produksi.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Instalasi Peralatan'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Bukan sekadar memindahkan, roadman juga membantu pemasangan panggung, lighting rig, kabel-kabel sound system, hingga dekorasi yang membutuhkan tenaga ekstra.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Pemeliharaan Selama Acara'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Saat acara berlangsung, roadman juga sering stand by untuk memastikan tidak ada peralatan yang bermasalah. Jika ada kerusakan kecil, mereka bisa membantu memperbaikinya bersama tim teknis.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Pembongkaran dan Pengembalian'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Setelah acara selesai, roadman bertugas merapikan, membongkar, dan mengembalikan semua peralatan ke tempat semula agar bisa digunakan kembali di event berikutnya.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Skill yang Dibutuhkan Seorang Roadman'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Menjadi roadman tidak bisa dianggap remeh. Ada beberapa keterampilan penting yang harus dimiliki, antara lain:'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Kekuatan fisik dan stamina tinggi, karena pekerjaan ini sering melibatkan pengangkatan barang berat.',
                            'Kemampuan kerja sama tim, karena roadman selalu bekerja dalam kelompok besar.',
                            'Disiplin waktu, karena keterlambatan sedikit saja bisa berpengaruh besar pada keseluruhan acara.',
                            'Pemahaman teknis dasar, seperti cara memasang kabel, mengunci rigging, atau menata panggung.',
                            'Fleksibilitas dan adaptasi, karena setiap event memiliki kebutuhan yang berbeda.'
                        ]
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Roadman dalam Industri Event Organizer'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Di industri event organizer, roadman adalah salah satu elemen penting yang sering disepelekan. Penonton mungkin lebih mengenal MC, artis, atau lighting designer, tetapi tanpa roadman, semua konsep acara sulit diwujudkan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Bayangkan jika sebuah konser musik tanpa roadman:'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Sound system mungkin tidak pernah terpasang.',
                            'Panggung bisa saja roboh karena pemasangan yang tidak tepat.',
                            'Proses loading-in dan loading-out akan berantakan.'
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Itulah mengapa dalam dunia event organizer profesional, roadman selalu menjadi bagian dari tim inti.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Tantangan yang Dihadapi Roadman'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Bekerja sebagai roadman bukan tanpa risiko. Beberapa tantangan yang sering mereka hadapi antara lain:'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Jam kerja panjang: sering kali harus bekerja sejak dini hari hingga tengah malam.',
                            'Lingkungan kerja berat: mulai dari panas terik, hujan deras, hingga area outdoor yang penuh lumpur.',
                            'Resiko cedera: karena berhubungan dengan peralatan besar dan berat.'
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Namun, bagi banyak roadman, kepuasan terbesar adalah melihat sebuah acara berjalan sukses, meriah, dan mendapat apresiasi dari penonton.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Mengapa Roadman Penting bagi Klien?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Bagi perusahaan atau individu yang mengadakan event, keberadaan roadman berarti jaminan kelancaran operasional. Mereka tidak perlu pusing memikirkan bagaimana caranya memasang rigging, mengangkat sound system, atau mengatur logistik. Semua sudah di-handle oleh tim roadman profesional.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Dengan begitu, klien bisa lebih fokus pada hal-hal strategis seperti branding, promosi, atau interaksi dengan audiens.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Roadman vs Crew Event Lainnya'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mungkin Anda bertanya-tanya: apa bedanya roadman dengan crew event lainnya?'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Roadman fokus pada transportasi, logistik, dan instalasi peralatan.',
                            'Stage crew lebih fokus pada koordinasi teknis saat acara berlangsung.',
                            'Lighting & sound crew bertugas mengoperasikan peralatan pencahayaan dan audio.'
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Meski berbeda, semua crew ini saling melengkapi untuk menciptakan event yang sukses.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Bintang Kreasi Multivision: Event Organizer Bogor yang Siap Membantu Anda'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Roadman adalah sosok pekerja keras yang menjadi pondasi utama keberhasilan sebuah event. Tanpa mereka, tidak ada panggung yang berdiri, tidak ada sound system yang berbunyi, dan tidak ada suasana meriah yang bisa dinikmati penonton.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Jika Anda berencana menggelar event berskala besar di Bogor, mulai dari konser, festival, seminar hingga pameran, pastikan Anda bekerja sama dengan event organizer yang memiliki tim roadman berpengalaman.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mengadakan acara tidak hanya soal ide kreatif, tetapi juga tentang eksekusi di lapangan. Di sinilah Bintang Kreasi Multivision, sebagai event organizer Bogor, hadir untuk membantu Anda. Dengan tim profesional yang berpengalaman, termasuk roadman yang terlatih, setiap detail acara akan ditangani secara rapi, aman, dan efisien.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Apapun jenis acara Anda dari konser musik, corporate event, exhibition, hingga private gathering—XOEO Indonesia siap menjadi partner terpercaya yang memastikan acara berjalan lancar dari awal hingga akhir.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Apapun jenis acara Anda, mulai dari konser musik, corporate event, exhibition hingga private gathering, Bintang Kreasi Multivision siap menjadi partner terpercaya yang memastikan acara berjalan lancar dari awal hingga akhir.'
                    ]
                ],
            ],
            'event-organization-software-solusi-pintar-untuk-event-yang-lebih-sukses' => [
                'id' => 3,
                'slug' => 'event-organization-software-solusi-pintar-untuk-event-yang-lebih-sukses',
                'title' => 'Event Organization Software: Solusi Pintar untuk Event yang Lebih Sukses',
                'category' => 'Event Organizer',
                'tag' => 'TECHNOLOGY',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRInlm-OYTtao-YxL-roRKhNIxmVHw3Ud0zYCuU5k6A&s',
                'views' => 8,
                'comments_count' => 3,
                'author' => 'Admin',
                'published_at' => '08-18',
                'read_time' => 4,
                'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => 'Menyelenggarakan sebuah event, baik itu konser, konferensi, hingga launching produk, bukanlah hal yang mudah. Banyak faktor yang harus diperhatikan—mulai dari perencanaan, koordinasi tim, manajemen tamu, hingga evaluasi setelah acara selesai. Satu kesalahan kecil saja bisa memengaruhi jalannya acara. Nah, di era digital seperti sekarang, banyak event organizer profesional mulai beralih menggunakan event organization software untuk meminimalkan risiko tersebut.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Lalu, apa sih sebenarnya event organization software itu? Mengapa software ini jadi solusi penting dalam dunia event management modern? Yuk, kita bahas lebih dalam!'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Apa Itu Event Organization Software?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Secara sederhana, event organization software adalah aplikasi atau platform digital yang dirancang khusus untuk membantu event organizer dalam merencanakan, mengelola, dan memantau seluruh proses acara. Mulai dari registrasi peserta, penjualan tiket, penjadwalan rundown, hingga pelaporan data event bisa dilakukan hanya dengan satu software.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Dengan software ini, kerja tim event organizer menjadi lebih efisien karena semua informasi terintegrasi dalam satu sistem. Tidak perlu lagi repot dengan spreadsheet manual atau chat yang tercecer di berbagai platform.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => '15 Event Organization Software Terbaik untuk Memudahkan Manajemen Acara'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mengatur sebuah acara, apalagi yang skalanya besar, bukanlah pekerjaan ringan. Ada banyak hal yang harus diurus: mulai dari registrasi peserta, manajemen vendor, promosi, hingga evaluasi acara. Untungnya, saat ini ada banyak event organization software yang bisa membantu event organizer mengelola acara dengan lebih efisien dan profesional.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Software ini tidak hanya mempermudah koordinasi tim, tapi juga meningkatkan pengalaman peserta. Nah, berikut ini 15 event organization software terbaik yang bisa Anda gunakan untuk mengoptimalkan setiap acara yang Anda gelar.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Eventbrite',
                        'p' => 'Eventbrite sudah dikenal luas sebagai platform pengelolaan acara yang praktis. Anda bisa membuat halaman acara, mengatur tiket, menerima pembayaran online, hingga menganalisis data kehadiran peserta. Cocok untuk event skala kecil sampai besar.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Cvent',
                        'p' => 'Software ini menjadi andalan banyak perusahaan besar. Cvent memiliki fitur lengkap mulai dari perencanaan, registrasi, marketing event, hingga laporan analisis yang detail. Cocok untuk event korporat atau konferensi besar.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3. Bizzabo',
                        'p' => 'Bizzabo dikenal dengan interface yang user-friendly dan fitur networking untuk peserta. Event organizer bisa memanfaatkannya untuk meningkatkan engagement peserta sebelum, saat, dan setelah acara.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4. Whova',
                        'p' => 'Whova membantu mengatur acara hybrid maupun online dengan mudah. Fitur unggulannya adalah event app yang memudahkan peserta berinteraksi, mencari agenda, hingga terhubung dengan sesama peserta.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5. Eventzilla',
                        'p' => 'Eventzilla menawarkan harga yang kompetitif dengan fitur lengkap, mulai dari pembuatan event page, registrasi online, sampai integrasi dengan platform pembayaran. Cocok untuk seminar, workshop, hingga konser.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '6. Splash',
                        'p' => 'Software ini dirancang untuk event marketing. Dengan Splash, Anda bisa membuat halaman acara yang menarik, mengelola RSVP, hingga menganalisis performa event. Cocok untuk event promosi brand.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '7. Monday.com',
                        'p' => 'Meski bukan software event khusus, Monday.com sering dipakai event organizer untuk mengatur timeline, tugas tim, dan koordinasi vendor. Sangat fleksibel dan mudah disesuaikan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '8. Asana',
                        'p' => 'Seperti Monday, Asana lebih dikenal sebagai project management tool, tapi sangat berguna untuk event planning. Dengan fitur task assignment, tracking progress, dan integrasi berbagai aplikasi, event jadi lebih terorganisir.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '9. Zoho Backstage',
                        'p' => 'Software ini dikhususkan untuk mengelola event konferensi. Zoho Backstage mendukung pembuatan agenda, registrasi, live streaming, hingga engagement peserta.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '10. Hubilo',
                        'p' => 'Hubilo fokus pada event virtual dan hybrid. Software ini memberikan pengalaman interaktif dengan fitur networking, gamification, hingga sponsorship digital.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '11. Attendify',
                        'p' => 'Attendify sangat berguna untuk menciptakan pengalaman event yang personal. Dengan aplikasi mobile-nya, peserta bisa mengikuti update, membuat koneksi, hingga berinteraksi dengan brand penyelenggara.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '12. EventMobi',
                        'p' => 'EventMobi cocok untuk event skala besar yang butuh personalisasi. Anda bisa membuat aplikasi event khusus, lengkap dengan jadwal, peta lokasi, hingga fitur gamification untuk meningkatkan engagement.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '13. Wrike',
                        'p' => 'Wrike membantu tim event organizer dalam hal kolaborasi dan manajemen tugas. Dengan visualisasi timeline dan fitur komunikasi real-time, proses persiapan event jadi lebih cepat.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '14. Hopin',
                        'p' => 'Hopin sangat populer untuk event online berskala besar. Dengan fitur networking, breakout room, dan booth virtual, software ini memberikan pengalaman layaknya event offline.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '15. Airmeet',
                        'p' => 'Airmeet adalah platform event virtual yang fokus pada interaksi peserta. Cocok untuk webinar, konferensi, hingga pameran online dengan pengalaman yang interaktif.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Manfaat Event Organization Software untuk Event Organizer'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Menggunakan event organization software bukan hanya soal mengikuti tren teknologi. Ada banyak manfaat nyata yang bisa dirasakan, terutama bagi event organizer yang ingin memberikan pelayanan terbaik kepada kliennya.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Efisiensi Waktu dan Tenaga',
                        'p' => 'Dengan fitur otomatisasi, banyak tugas yang sebelumnya memakan waktu lama bisa diselesaikan lebih cepat. Contohnya, pendaftaran peserta bisa dilakukan secara online dengan data yang langsung tersimpan di sistem.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Meminimalisir Human Error',
                        'p' => 'Data event yang terpusat mengurangi risiko kesalahan dalam pengelolaan informasi. Jadwal, data peserta, hingga kebutuhan teknis bisa diakses oleh semua anggota tim tanpa tumpang tindih.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3. Pengalaman Peserta Lebih Maksimal',
                        'p' => 'Software ini juga sering dilengkapi dengan fitur untuk peserta, seperti e-ticket, reminder acara, hingga feedback setelah event. Pengalaman yang lebih mulus membuat peserta merasa puas.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4. Data Event Lebih Mudah Dianalisis',
                        'p' => 'Setelah event selesai, software bisa memberikan laporan lengkap, mulai dari jumlah peserta hingga tingkat kepuasan mereka. Data ini sangat berguna untuk evaluasi event berikutnya.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5. Koordinasi Tim Lebih Rapi',
                        'p' => 'Dengan satu platform yang terintegrasi, seluruh tim event organizer bisa berkoordinasi dengan lebih mudah. Tidak ada lagi informasi yang tercecer di email atau chat.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Kenapa Event Organizer Perlu Mulai Menggunakan Software Ini?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Di tengah persaingan industri event yang semakin ketat, event organizer dituntut untuk memberikan pelayanan yang lebih cepat, tepat, dan profesional. Mengandalkan cara manual sudah tidak lagi cukup. Event organization software membantu EO beradaptasi dengan kebutuhan zaman—memberikan pengalaman yang lebih baik, baik bagi penyelenggara maupun peserta.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Selain itu, penggunaan teknologi ini juga bisa menjadi nilai jual tambahan bagi event organizer di mata klien. Klien akan melihat bahwa EO tersebut serius dalam memberikan layanan terbaik dengan dukungan teknologi modern.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Bintang Kreasi Multivision: Event Organizer Jakarta yang Siap Membawa Acara Anda ke Level Berikutnya'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mencari event organizer Bogor yang kreatif, profesional, dan memanfaatkan teknologi terkini? Bintang Kreasi Multivision hadir untuk mewujudkan acara Anda dengan sempurna. Dengan pengalaman bertahun-tahun di dunia event dan dukungan teknologi modern, setiap detail acara dapat berjalan lancar, terstruktur, dan meninggalkan kesan mendalam.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Dari acara corporate, pameran, hingga konser besar, Bintang Kreasi Multivision siap menghadirkan pengalaman acara yang unik dan berkesan bagi semua peserta.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Saatnya Mengangkat Acara Anda ke Level Selanjutnya'
                    ],
                       [
                        'type' => 'paragraph',
                        'content' => 'Dengan tim ahli dan sistem event organization software yang canggih, kami memastikan setiap aspek acara Anda ditangani dengan tepat dan profesional.'
                    ],
                       [
                        'type' => 'paragraph',
                        'content' => 'Hubungi Bintang Kreasi Multivision sekarang dan wujudkan acara impian Anda bersama event organizer Bogor yang selalu mengutamakan inovasi, kualitas, dan kepuasan klien.'
                    ],
                ],
            ],
            'sosial-branding-adalah-strategi-jitu-bangun-citra-lewat-event-yang-berkesan' => [
                'id' => 4,
                'slug' => 'sosial-branding-adalah-strategi-jitu-bangun-citra-lewat-event-yang-berkesan',
                'title' => 'Sosial Branding Adalah: Strategi Jitu Bangun Citra Lewat Event yang Berkesan',
                'category' => 'Event Organizer',
                'tag' => 'PRODUCTION',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSQWai2kUbDxI9PX_Ld8Oo3Q8T__vwvo7cEfGfMo0IjBA&s',
                'views' => 3,
                'comments_count' => 1,
                'author' => 'Admin',
                'published_at' => '08-28',
                'read_time' => 4,
                'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => 'Di era digital sekarang, branding tidak hanya bicara soal logo, tagline, atau desain visual. Ada elemen yang sering kali dilupakan tapi sebenarnya sangat kuat dalam membentuk persepsi publik, yaitu sosial branding. Strategi ini bukan sekadar promosi, tapi bagaimana sebuah brand hadir, berinteraksi, dan memberikan dampak sosial di mata audiensnya.
                        Lalu, apa itu sosial branding? Bagaimana cara menerapkannya? Dan kenapa event bisa jadi senjata rahasia untuk membangun sosial branding yang kuat? Yuk, kita bahas tuntas di artikel ini.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Apa Itu Sosial Branding?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Sosial branding adalah strategi pemasaran yang fokus pada hubungan emosional antara brand dengan masyarakat. Tujuannya bukan hanya untuk menjual produk, tapi membentuk persepsi positif dan meningkatkan kedekatan dengan target audiens.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Contoh sederhananya, saat sebuah brand mengadakan kegiatan sosial, kampanye lingkungan, atau mendukung gerakan tertentu, hal itu akan meningkatkan citra mereka di mata publik. Audiens tidak hanya melihat brand dari sisi produk, tapi juga dari nilai yang mereka bawa.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Jenis-Jenis Sosial Branding'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Sosial branding hadir dalam berbagai bentuk. Berikut beberapa jenis yang sering digunakan brand besar hingga bisnis lokal:'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Branding Sosial Melalui Media Digital'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Menggunakan platform media sosial untuk membangun kedekatan dengan audiens. Contohnya kampanye Instagram yang mengangkat isu sosial, atau challenge TikTok yang membawa pesan positif.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Branding Sosial Lewat CSR (Corporate Social Responsibility)'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Program tanggung jawab sosial seperti donasi, edukasi, atau kegiatan lingkungan. Ini efektif meningkatkan trust dan loyalitas pelanggan.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Branding Sosial Lewat Event'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mengadakan event yang tidak hanya promosi tapi juga memberikan value pada masyarakat. Misalnya event musik untuk penggalangan dana atau festival dengan tema keberlanjutan.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Branding Sosial Melalui Kolaborasi'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Bekerja sama dengan influencer, komunitas, atau organisasi tertentu untuk menyebarkan pesan brand.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Tujuan Sosial Branding'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Kenapa sosial branding penting untuk bisnis? Berikut alasannya:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Meningkatkan Awareness',
                        'p' => 'Brand lebih dikenal karena pesan sosial yang mereka bawa.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Membangun Citra Positif',
                        'p' => 'Audiens melihat brand sebagai sesuatu yang peduli, bukan hanya mencari keuntungan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3. Menciptakan Kedekatan dengan Audiens',
                        'p' => 'Orang cenderung loyal terhadap brand yang memiliki nilai yang sama dengan mereka.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4. Membedakan dari Kompetitor',
                        'p' => 'Di tengah persaingan ketat, brand yang memiliki value sosial akan lebih menonjol.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Tips Menerapkan Sosial Branding yang Efektif'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Supaya strategi ini berjalan maksimal, ada beberapa tips yang bisa Anda terapkan:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Kenali Value Brand Anda',
                        'p' => 'Apa nilai utama yang ingin Anda sampaikan? Jangan asal ikut tren.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Gunakan Storytelling yang Kuat',
                        'p' => 'Cerita yang menyentuh emosi akan lebih mudah diingat audiens.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3. Libatkan Komunitas',
                        'p' => 'Ajak komunitas atau audiens untuk ikut serta dalam kampanye sosial brand Anda.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4. Konsisten dengan Pesan Sosial',
                        'p' => 'Jangan hanya sekali, tapi jadikan bagian dari identitas brand.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5. Gunakan Event Sebagai Media Interaksi',
                        'p' => 'Event adalah momen tepat untuk memperlihatkan nilai brand secara nyata.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Sosial Branding dalam Event'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Event adalah salah satu cara paling efektif untuk memperkuat sosial branding. Kenapa? Karena event memungkinkan brand bertemu langsung dengan audiens, menciptakan pengalaman, dan meninggalkan kesan yang sulit dilupakan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Bayangkan sebuah event yang tidak hanya seru, tapi juga membawa pesan positif. Misalnya:'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Festival musik yang mengkampanyekan gaya hidup sehat.',
                            'Pameran seni dengan tujuan sosial.',
                            'Konferensi bisnis yang mengangkat isu keberlanjutan.',
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Dengan event, brand tidak hanya “bicara” tapi benar-benar menunjukkan komitmen mereka terhadap nilai yang diusung.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Wujudkan Sosial Branding Anda Bersama Bintang Kreasi Multivision'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Merancang event yang mampu memperkuat sosial branding bukanlah hal yang mudah. Dibutuhkan ide kreatif, eksekusi yang rapi, serta pengalaman dalam mengelola acara agar pesan brand tersampaikan dengan maksimal.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Di sinilah Bintang Kreasi Multivision, event organizer Bogor yang berpengalaman, siap membantu Anda. Bintang Kreasi Multivision bukan hanya penyelenggara event, tetapi juga partner strategis dalam menciptakan pengalaman yang berdampak bagi brand Anda.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Di sinilah Bintang Kreasi Multivision, event organizer Bogor yang berpengalaman, siap membantu Anda. Bintang Kreasi Multivision bukan hanya penyelenggara event, tetapi juga partner strategis dalam menciptakan pengalaman yang berdampak bagi brand Anda.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Ingin sosial branding perusahaan Anda meningkat ke level berikutnya?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Hubungi Bintang Kreasi Multivision sekarang dan bersama kita wujudkan event yang tidak hanya meriah, tetapi juga menginspirasi.'
                    ],
                ],
            ],
            'event-spaces-solusi-tepat-untuk-acara-yang-berkesan' => [
                'id' => 5,
                'slug' => 'event-spaces-solusi-tepat-untuk-acara-yang-berkesan',
                'title' => 'Event Spaces: Solusi Tepat untuk Acara yang Berkesan',
                'category' => 'Event Organizer',
                'tag' => 'PRODUCTION',
                'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRpkWXPKgh6hrSHoi3LSU09dFWJHwM7RqpFpxAfOYhHMQ&s',
                'views' => 3,
                'comments_count' => 1,
                'author' => 'Admin',
                'published_at' => '08-15',
                'read_time' => 4,
                'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => 'Dalam dunia event, pemilihan lokasi bukan hanya soal tempat, tapi juga pengalaman. Ruang acara atau event spaces menjadi elemen penting yang menentukan sukses tidaknya sebuah event. Mulai dari seminar, peluncuran produk, hingga pesta pernikahan, semua membutuhkan event space yang tepat agar acara berjalan lancar dan meninggalkan kesan mendalam bagi para tamu.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Lalu, sebenarnya apa itu event spaces, apa saja jenisnya, dan bagaimana memilih yang sesuai? Mari kita bahas satu per satu.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Apa Itu Event Spaces?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Event spaces adalah ruang atau tempat yang disewakan khusus untuk menggelar berbagai jenis acara, baik formal maupun informal. Ruang ini bisa berupa ballroom hotel, rooftop dengan city view, studio kreatif, hingga ruang outdoor yang menawarkan suasana lebih santai.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Peran event spaces tidak hanya sebagai tempat berkumpul, tetapi juga menciptakan atmosfer yang mendukung konsep acara Anda. Dengan penataan yang tepat, event space dapat membantu menyampaikan pesan yang ingin dibawa oleh acara tersebut.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Kenapa sosial branding penting untuk bisnis? Berikut alasannya:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Ballroom Hotel',
                        'p' => 'Cocok untuk acara formal seperti gala dinner, wedding, hingga konferensi besar. Ballroom biasanya sudah dilengkapi dengan fasilitas lengkap mulai dari sound system hingga lighting profesional.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Rooftop Venue',
                        'p' => 'Untuk Anda yang ingin menghadirkan suasana santai namun tetap eksklusif, rooftop event space bisa jadi pilihan. Pemandangan kota pada malam hari akan memberikan kesan mewah yang sulit dilupakan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3. Studio Kreatif',
                        'p' => 'Event seperti workshop, peluncuran produk, atau private gathering sering menggunakan studio kreatif karena fleksibilitas ruangnya. Dekorasi bisa di-custom sesuai tema acara.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4. Outdoor Space',
                        'p' => 'Cocok untuk festival, pesta kebun, atau acara dengan konsep natural. Event outdoor memberikan kebebasan lebih dalam penataan, tapi harus disiapkan antisipasi cuaca.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5. Outdoor Space',
                        'p' => 'Cocok untuk festival, pesta kebun, atau acara dengan konsep natural. Event outdoor memberikan kebebasan lebih dalam penataan, tapi harus disiapkan antisipasi cuaca.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '6. Co-working & Meeting Room.',
                        'p' => 'Untuk event skala kecil seperti rapat, presentasi, atau diskusi bisnis, ruang meeting di co-working space bisa menjadi opsi praktis dan ekonomis.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 4,
                        'content' => 'Kenapa Event Spaces Itu Penting?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Event spaces bukan sekadar tempat. Ia adalah wajah pertama yang dilihat tamu ketika mereka datang. Atmosfer, lokasi, hingga fasilitas yang tersedia dapat mempengaruhi kenyamanan, kesan, dan bahkan keberhasilan event itu sendiri.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Beberapa alasan mengapa event spaces punya peran besar:'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Menciptakan Kesan Pertama - Venue yang tepat akan meningkatkan citra brand atau acara.',
                            'Mendukung Konsep Event - Setiap event memiliki tema; venue yang sesuai akan memperkuat storytelling.',
                            'Mempengaruhi Flow Acara - Penataan ruang yang efisien memudahkan mobilitas tamu dan jalannya kegiatan.',
                            'Menentukan Mood Peserta - Pencahayaan, akustik, hingga sirkulasi udara semua berkontribusi pada pengalaman.',
                        ]
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Faktor-Faktor yang Harus Diperhatikan Saat Memilih Event Spaces'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Tidak semua event spaces cocok untuk setiap acara. Sebelum memutuskan, ada beberapa faktor penting yang wajib Anda cek:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Lokasi Strategis',
                        'p' => 'Pilihlah lokasi yang mudah diakses, dekat dengan transportasi umum, dan memiliki area parkir memadai. Lokasi yang strategis membuat tamu tidak kesulitan menemukan venue.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Kapasitas Ruangan',
                        'p' => 'Pastikan venue mampu menampung jumlah tamu dengan nyaman. Terlalu penuh akan membuat peserta tidak betah, terlalu luas justru bisa terasa kosong.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3. Fasilitas Lengkap',
                        'p' => 'Periksa apakah event spaces dilengkapi fasilitas seperti sound system, lighting, Wi-Fi, dan peralatan pendukung lainnya. Venue dengan fasilitas lengkap akan meminimalkan biaya tambahan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4. Desain dan Layout Ruang',
                        'p' => 'Apakah layout ruang fleksibel untuk kebutuhan Anda? Desain venue harus bisa mendukung tema acara sekaligus memudahkan dekorasi.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5. Budget dan Value for Money',
                        'p' => 'Harga sewa harus sesuai dengan apa yang ditawarkan. Tidak selalu harus mahal, yang penting memberikan value dan sesuai dengan kebutuhan event.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '6. Layanan Tambahan',
                        'p' => 'Beberapa venue menawarkan layanan tambahan seperti catering, dekorasi, hingga tim teknis. Ini bisa jadi nilai tambah agar penyelenggara tidak repot mencari vendor lain.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Tips Memaksimalkan Penggunaan Event Spaces'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Memilih ruang yang tepat baru langkah pertama. Agar event berjalan sukses, Anda juga harus tahu bagaimana cara memaksimalkan penggunaannya:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Sesuaikan dengan Tema Event',
                        'p' => 'Dekorasi, pencahayaan, hingga penempatan booth harus mendukung tema acara.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Optimalkan Flow Tamu',
                        'p' => 'Atur alur masuk-keluar, registrasi, hingga area interaksi agar tamu merasa nyaman.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3. Gunakan Teknologi Pendukung',
                        'p' => 'Manfaatkan layar LED, proyektor, atau sistem audiovisual untuk meningkatkan kualitas acara.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4. Buat Ruang Multifungsi',
                        'p' => 'Jika memungkinkan, pilih event spaces yang bisa dikonversi menjadi beberapa area (misalnya area networking, stage, dan break-out room).'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5. Kolaborasi dengan Event Organizer Profesional',
                        'p' => 'EO yang berpengalaman tahu cara memanfaatkan setiap sudut venue untuk mendukung kesuksesan acara.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Event Spaces vs Venue Biasa: Apa Bedanya?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Banyak orang menganggap event spaces dan venue biasa itu sama, padahal tidak selalu. Event spaces biasanya dirancang khusus untuk mendukung berbagai jenis acara, lengkap dengan fasilitas dan fleksibilitas layout. Sementara venue biasa mungkin memerlukan banyak penyesuaian dan tambahan biaya agar sesuai dengan kebutuhan event.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Manfaat Memilih Event Spaces yang Tepat'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Menggunakan event space yang sesuai dengan kebutuhan memberikan banyak keuntungan, di antaranya:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Meningkatkan Citra Acara',
                        'p' => 'Lokasi yang strategis dan desain ruang yang mendukung akan memberikan kesan positif kepada tamu maupun klien.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Mendukung Konsep Event',
                        'p' => 'Setiap event punya tema, dan event space yang tepat akan memperkuat konsep tersebut, membuat acara lebih hidup.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3. Fasilitas Lengkap',
                        'p' => 'Sebagian besar event spaces sudah menyediakan fasilitas standar seperti sound system, proyektor, hingga catering, sehingga memudahkan penyelenggara.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4. Pengalaman Tak Terlupakan',
                        'p' => 'Tempat yang nyaman dengan ambience yang pas akan membuat acara Anda diingat lebih lama oleh para peserta.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Bintang Kreasi Multivision: Event Organizer Bogor yang Siap Membantu Anda'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Memilih event space yang tepat memang penting, tetapi mengelola seluruh detail acara juga tidak kalah penting. Di sinilah peran Bintang Kreasi Multivision sebagai event organizer Bogor hadir untuk membantu Anda.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Bintang Kreasi Multivision bukan hanya penyedia jasa event, tetapi juga partner yang siap mengubah ide menjadi pengalaman nyata. Dengan jaringan event space yang luas dan tim kreatif berpengalaman, setiap acara Anda akan ditangani secara profesional dari awal hingga akhir.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Jika Anda sedang mencari event space di Bogor dan membutuhkan bantuan profesional dalam merancang acara, Bintang Kreasi Multivision adalah pilihan yang tepat.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Hubungi kami sekarang, konsultasikan kebutuhan Anda, dan biarkan kami menciptakan acara yang berkesan bagi Anda dan para tamu.'
                    ],
                ],
            ],
            'macro-influencer-cara-cerdas-meningkatkan-exposure-brand-lewat-event' => [
                'id' => 6,
                'slug' => 'macro-influencer-cara-cerdas-meningkatkan-exposure-brand-lewat-event',
                'title' => 'Macro Influencer: Cara Cerdas Meningkatkan Exposure Brand Lewat Event',
                'category' => 'Event Organizer',
                'tag' => 'PRODUCTION',
                'image' => 'data:image/jpeg;base64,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',
                'views' => 3,
                'comments_count' => 1,
                'author' => 'Admin',
                'published_at' => '08-28',
                'read_time' => 4,
                'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => 'Di era digital sekarang, promosi nggak bisa lagi mengandalkan cara lama. Audiens semakin pintar memilih, mereka lebih percaya pada sosok yang mereka kenal di media sosial ketimbang iklan biasa. Nah, di sinilah peran macro influencer jadi kunci untuk bikin event atau campaign kamu meledak.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Apa Itu Macro Influencer?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Macro influencer adalah influencer dengan jumlah followers cukup besar, biasanya di kisaran 100 ribu hingga 1 juta pengikut. Mereka sering dikenal luas di niche tertentu, entah itu fashion, beauty, teknologi, atau bahkan event-event lifestyle. Dengan reach yang luas, mereka mampu membawa brand kamu menjangkau audiens yang lebih besar dalam waktu singkat.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Tidak hanya soal angka followers, macro influencer biasanya punya engagement yang solid, konten yang konsisten, serta citra yang kuat di mata audiensnya. Mereka bukan hanya "selebgram", tapi sering juga dikenal sebagai figur publik yang opininya diperhitungkan.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Kenapa Macro Influencer Penting untuk Event Marketing?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Dalam sebuah event, exposure adalah segalanya. Kehadiran macro influencer bisa memberikan:'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Boost Awareness: Mereka bisa menarik perhatian ribuan hingga ratusan ribu orang hanya dengan satu postingan.',
                            'Citra Brand Naik Level: Brand kamu terlihat lebih kredibel karena dikaitkan dengan influencer yang punya reputasi.',
                            'Konten Berkualitas: Macro influencer biasanya punya tim atau kemampuan sendiri untuk bikin konten yang estetik dan engaging.',                       
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Bayangkan, event kamu tidak hanya ramai di venue, tapi juga viral di media sosial. Itulah kekuatan mereka.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Macro Influencer vs Micro Influencer: Mana yang Tepat?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Banyak brand bingung, lebih baik pilih macro influencer atau micro influencer?'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Macro Influencer'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Jangkauan luas (100K - 1M followers)',
                            'Cocok untuk event besar atau campaign nasional',
                            'Cocok untuk meningkatkan brand awareness dengan cepat',                       
                        ]
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Macro Influencer'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Followers lebih sedikit (10K - 100K), tapi engagement rate lebih tinggi',
                            'Audiens lebih niche dan loyal',
                            'Cocok untuk campaign yang butuh interaksi intens atau target yang sangat spesifik',                       
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Kesimpulannya, jika tujuanmu ingin menciptakan buzz besar dalam waktu singkat, macro influencer adalah pilihan tepat.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Tips Memilih Macro Influencer yang Tepat untuk Event Kamu'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Jangan asal pilih cuma karena followers-nya banyak. Ada beberapa hal penting yang harus kamu perhatikan biar campaign kamu nggak sia-sia:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Cocok dengan Niche Event',
                        'p' => 'Kalau kamu bikin event fashion, pastikan influencer-nya memang aktif di dunia fashion. Kalau event kamu soal makanan atau kuliner, pilih yang sering review makanan atau datang ke event kuliner. Relevansi lebih penting daripada jumlah followers.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Lihat Engagement Rate, Bukan Cuma Follower',
                        'p' => 'Follower bisa dibeli, tapi engagement nggak bisa bohong. Cek rasio like, comment, atau share. Influencer dengan 200K followers tapi engagement tinggi akan jauh lebih efektif dibanding yang punya 1 juta followers tapi interaksinya sepi.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3.  Perhatikan Gaya Komunikasi',
                        'p' => 'Coba tonton video mereka atau scroll caption-nya. Apakah gaya bahasanya sesuai dengan tone event kamu? Profesional, santai, lucu, atau storytelling? Pilih yang cocok, biar campaign kamu terasa natural.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4.  cek Portofolio Campaign Sebelumnya',
                        'p' => 'Pernah kerja sama dengan brand besar atau event serupa? Hasilnya gimana? Testimoni brand sebelumnya bisa jadi pertimbangan tambahan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5.   Pastikan Audience Mereka Sesuai Target Event Kamu',
                        'p' => 'Gunakan tools seperti Noxinfluencer, Social Blade, atau minta insight langsung dari si influencer. Lihat demografi followers-nya: usia, lokasi, gender. Kalau target kamu Gen Z Jakarta, pastikan mayoritas audiens dia juga begitu.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Kelebihan Menggunakan Macro Influencer'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Jangkauan Lebih Luas',
                        'p' => 'Dengan followers ratusan ribu, sekali posting bisa menjangkau banyak audiens dalam waktu cepat. Cocok buat event dengan target pengunjung besar.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Citra Lebih Profesional',
                        'p' => 'Macro influencer biasanya punya personal branding yang lebih rapi dan media kit yang solid. Ini bikin campaign kamu juga ikut terlihat lebih kredibel dan profesional.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3.  Engagement Masih Terjaga',
                        'p' => 'Berbeda dengan mega influencer atau selebriti yang engagement-nya udah mulai turun, macro influencer masih punya komunitas yang aktif dan loyal.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Kekurangan Menggunakan Macro Influencer'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Biaya Lebih Tinggi Dibanding Micro Influencer',
                        'p' => 'Ya, ini soal budget. Kalau kamu butuh banyak influencer sekaligus, budget bisa cepat membengkak.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Kurang Spesifik',
                        'p' => 'Karena audiens mereka cukup luas, kadang nggak se-spesifik micro influencer. Jadi bisa saja pesan promosi kamu “nyasar” ke audiens yang nggak relevan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3.  Risiko Overpromosi ',
                        'p' => 'Beberapa macro influencer menerima terlalu banyak endorsement. Ini bisa bikin trust followers mereka menurun. Jadi pastikan influencer yang kamu pilih masih “segar” dan nggak terlalu sering jualan.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Strategi Menggunakan Macro Influencer di Event'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Supaya nggak asal pilih, berikut tips biar kolaborasi dengan macro influencer maksimal: Pilih yang sesuai niche dengan event kamu.'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Lihat engagement, bukan hanya followers.',
                            'Brief dengan jelas supaya konten yang dibuat sesuai branding event.',
                            'Gunakan momen event untuk memaksimalkan exposure, misalnya live update, IG stories, atau TikTok challenge.',                       
                        ]
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Ingin Eventmu Jadi Sorotan?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Promosi dengan macro influencer tanpa konsep event yang kuat sering kali tidak menghasilkan dampak maksimal. Karena itu, kehadiran event organizer berpengalaman sangat penting untuk menciptakan acara yang berkonsep jelas dan berkesan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Bintang Kreasi Multivision, event organizer Bogor terpercaya, siap membantu kamu merancang dan menjalankan event yang tidak hanya sukses di lokasi, tetapi juga ramai diperbincangkan di media sosial.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Dari penyusunan konsep kreatif, pengelolaan acara, hingga strategi kolaborasi dengan macro influencer, semua akan ditangani oleh tim profesional kami dengan perhatian pada setiap detail.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Siap membuat event kamu viral dan meninggalkan kesan kuat bagi audiens?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Hubungi Bintang Kreasi Multivision sekarang dan biarkan kami membantu menjadikan event kamu pusat perhatian!'
                    ],
                 ],
            ],
            'event-management-kunci-sukses-di-balik-setiap-acara-spektakuler' => [
                'id' => 7,
                'slug' => 'event-management-kunci-sukses-di-balik-setiap-acara-spektakuler',
                'title' => 'Event Management: Kunci Sukses di Balik Setiap Acara Spektakuler',
                'category' => 'Event Organizer',
                'tag' => 'PRODUCTION',
                'image' => 'data:image/jpeg;base64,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',
                'views' => 3,
                'comments_count' => 1,
                'author' => 'Admin',
                'published_at' => '08-28',
                'read_time' => 4,
                'content' => [
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Event Management: Kunci Sukses di Balik Setiap Acara Spektakuler'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Pernahkah Anda menghadiri sebuah acara yang terasa begitu rapi, mengesankan, dan meninggalkan kesan mendalam? Di balik kesuksesan setiap acara, ada satu hal penting yang menjadi pondasinya: event management. Mulai dari konser musik, peluncuran produk, hingga seminar skala besar, semua membutuhkan pengelolaan yang tepat agar berjalan lancar.',
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Apa Itu Event Management?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Secara sederhana, event management adalah proses perencanaan, pengorganisasian, dan pelaksanaan sebuah acara. Tidak hanya soal memesan tempat atau menyediakan konsumsi, event management mencakup strategi menyeluruh untuk memastikan setiap detail berjalan sempurna.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mulai dari menentukan konsep, mengatur anggaran, koordinasi vendor, hingga memastikan kepuasan peserta semuanya masuk dalam cakupan event management. Dengan kata lain, event management adalah seni sekaligus ilmu dalam menciptakan pengalaman yang berkesan.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Jenis-Jenis Event Management yang Perlu Anda Tahu'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Event management punya banyak jenis, tergantung tujuan dan konsep acaranya. Berikut beberapa yang paling umum:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Corporate Event',
                        'p' => 'Termasuk seminar, workshop, gala dinner, hingga team building. Tujuannya biasanya untuk membangun hubungan internal maupun eksternal perusahaan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Brand Activation',
                        'p' => 'Digunakan untuk memperkenalkan produk atau layanan baru agar lebih dikenal publik.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3.  Exhibition & Trade Show',
                        'p' => 'Cocok untuk memperluas jaringan bisnis dan menarik perhatian calon pelanggan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4.  Concert & Festival',
                        'p' => 'Skala besar dengan fokus pada hiburan, melibatkan banyak pihak dan persiapan ekstra.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5.   Private Event',
                        'p' => 'Seperti pernikahan, ulang tahun, atau acara keluarga yang membutuhkan sentuhan personal.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Dengan mengetahui jenis-jenis ini, Anda bisa menentukan pendekatan yang tepat sesuai kebutuhan acara.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Tujuan Event Management'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Event management bukan hanya sekadar membuat acara terlihat meriah, tetapi juga memiliki beberapa tujuan penting, seperti:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mencapai Tujuan Acara - Setiap acara pasti memiliki tujuan, baik itu meningkatkan brand awareness, merayakan momen spesial, atau membangun jaringan bisnis. Event management memastikan tujuan tersebut tercapai.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Memberikan Pengalaman Berkesan - Pengalaman peserta menjadi kunci. Event yang dikelola dengan baik akan meninggalkan kesan positif bagi semua yang hadir.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Efisiensi Waktu dan Biaya - Dengan manajemen yang tepat, acara bisa berjalan sesuai anggaran tanpa mengorbankan kualitas.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Meningkatkan Citra Brand atau Organisasi - Event yang sukses dapat memperkuat reputasi dan memberikan dampak positif jangka panjang bagi brand Anda.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Perencanaan Strategis',
                        'p' => 'Kemampuan menyusun rencana dari awal hingga akhir dengan mempertimbangkan semua aspek, mulai dari konsep hingga evaluasi acara.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Komunikasi dan Negosiasi',
                        'p' => 'Mengelola acara berarti berhubungan dengan banyak pihak: klien, vendor, sponsor, hingga peserta. Komunikasi yang baik adalah kuncinya.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3.  Manajemen Waktu dan Organisasi',
                        'p' => 'Setiap detail harus diatur dengan timeline yang ketat. Seorang event manager harus mampu mengatur prioritas agar tidak ada yang terlewat.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4.  Problem Solving',
                        'p' => 'Tidak jarang ada kendala mendadak saat acara berlangsung. Kreativitas dalam mencari solusi cepat sangat diperlukan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5.   Kreativitas dan Inovasi',
                        'p' => 'Agar acara tidak monoton, ide-ide segar harus selalu hadir. Kreativitas membantu menciptakan event yang unik dan berkesan.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Tools Event Management yang Wajib Dicoba'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Untuk mempermudah pekerjaan, gunakan tools yang bisa meningkatkan efisiensi tim. Beberapa rekomendasinya:'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Trello atau Asana: Membantu mengatur timeline dan task list secara kolaboratif.',
                            'Eventbrite: Cocok untuk manajemen tiket dan registrasi peserta.',
                            'Slack: Untuk komunikasi internal tim agar lebih cepat dan terorganisir.',
                            'Canva: Membuat materi promosi acara jadi lebih mudah dan cepat.',
                            'Google Workspace: Untuk mengelola dokumen, spreadsheet, dan koordinasi jadwal.',                      
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Menggunakan tools ini tidak hanya menghemat waktu, tapi juga meminimalkan risiko miskomunikasi.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Tips Event Management agar Acara Berjalan Sempurna'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mengelola acara bisa jadi menantang, apalagi jika melibatkan banyak pihak. Berikut beberapa tips yang bisa membantu:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Rencanakan dari jauh-jauh hari',
                        'p' => 'Buat timeline yang jelas, mulai dari persiapan, pemasaran, hingga evaluasi pasca acara. Dengan begitu, risiko kesalahan bisa diminimalkan.',
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Tentukan tujuan yang jelas',
                        'p' => 'Apakah acara ini untuk branding, penjualan, networking, atau sekadar hiburan? Tujuan yang jelas membantu merancang konsep acara dengan lebih tepat.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3.  Susun anggaran dengan detail',
                        'p' => 'Budget adalah nyawa acara. Catat semua biaya, termasuk biaya cadangan untuk hal-hal tak terduga.',
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4.  Pilih vendor dan tim yang terpercaya',
                        'p' => 'Kerjasama dengan pihak yang sudah berpengalaman membuat proses lebih efisien dan minim drama.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5.   Gunakan teknologi',
                        'p' => 'Saat ini banyak tools event management yang bisa mempermudah pekerjaan, seperti software registrasi online, sistem tiket digital, hingga aplikasi untuk koordinasi tim.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '6.   Siapkan rencana cadangan',
                        'p' => 'Tidak semua berjalan sesuai rencana. Selalu siapkan plan B untuk mengantisipasi kendala di lapangan.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Tips Memilih Event Management yang Tepat'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Agar tidak salah langkah, berikut beberapa hal yang perlu Anda perhatikan:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Cek Portofolio dan Pengalaman',
                        'p' => 'Lihat proyek-proyek yang pernah mereka tangani. Apakah mereka punya pengalaman di jenis acara yang Anda rencanakan? Misalnya, untuk acara korporat, pilih yang sudah terbiasa menangani event bisnis, bukan hanya wedding atau konser.',
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Layanan yang Ditawarkan',
                        'p' => ' Pastikan mereka menyediakan layanan lengkap: mulai dari konsep, perizinan, logistik, hingga dokumentasi. Event management yang baik biasanya menawarkan solusi end-to-end.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3.  Testimoni dan Reputasi',
                        'p' => 'Cari tahu ulasan dari klien sebelumnya. Reputasi yang baik adalah indikator bahwa mereka bisa dipercaya.',
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4.  Transparansi Biaya',
                        'p' => 'Mintalah penawaran yang jelas dan terperinci. Hindari penyedia yang memberikan harga murah tanpa rincian, karena bisa saja ada biaya tambahan di belakang.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5.   Komunikasi yang Responsif',
                        'p' => 'Komunikasi adalah kunci. Pilih event management yang cepat merespon, terbuka terhadap ide Anda, dan mampu memberikan solusi saat ada kendala.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Mengapa Harus Menggunakan Event Organizer Profesional?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mengelola acara tanpa bantuan profesional bisa menjadi tantangan besar. Mulai dari perencanaan hingga pelaksanaan, banyak hal yang perlu diperhatikan. Dengan menggunakan jasa event organizer (EO) yang berpengalaman, Anda bisa:'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Menghemat waktu dan energi',
                            'Mendapatkan ide kreatif yang sesuai dengan konsep acara',
                            'Mengurangi risiko kegagalan teknis atau miskomunikasi',     
                            'Fokus pada tujuan acara tanpa terbebani hal teknis'                  
                        ]
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Butuh Event Organizer Bogor yang Berpengalaman?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Jika Anda mencari event organizer Bogor yang profesional, kreatif, dan mampu mewujudkan acara impian Anda, Bintang Kreasi Multivision adalah pilihan tepat. Dengan tim yang berpengalaman di dunia event management, kami siap membantu Anda menciptakan acara yang tidak hanya berjalan sukses, tetapi juga meninggalkan kesan mendalam bagi setiap peserta.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mulai dari perencanaan konsep, proses produksi, hingga pelaksanaan di lapangan, semuanya ditangani dengan teliti dan penuh dedikasi. Apa pun jenis acara Anda, baik corporate event, wedding, exhibition, maupun konser, percayakan kepada Bintang Kreasi Multivision—partner andal untuk setiap momen berharga Anda.'
                    ],
                 ],
            ],
            'kontraktor-booth-pameran-solusi-kreatif-untuk-event-yang-sukses' => [
                'id' => 8,
                'slug' => 'kontraktor-booth-pameran-solusi-kreatif-untuk-event-yang-sukses',
                'title' => 'Kontraktor Booth Pameran: Solusi Kreatif untuk Event yang Sukses',
                'category' => 'Event Organizer',
                'tag' => 'PRODUCTION',
                'image' => 'https://i.pinimg.com/1200x/49/f1/96/49f1962122ffca5bba84b14271370eb3.jpg',
                'views' => 3,
                'comments_count' => 1,
                'author' => 'Admin',
                'published_at' => '08-28',
                'read_time' => 4,
                'content' => [
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Kontraktor Booth Pameran: Solusi Kreatif untuk Event yang Sukses'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mengikuti pameran bukan sekadar hadir, tetapi bagaimana brand Anda bisa menarik perhatian pengunjung di tengah banyaknya kompetitor. Di sinilah peran kontraktor booth pameran menjadi sangat penting. Mereka tidak hanya membangun stand, tetapi juga menciptakan pengalaman visual yang mampu meninggalkan kesan mendalam pada calon pelanggan Anda.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Lalu, sebenarnya apa itu kontraktor booth pameran? Jenis booth apa yang cocok untuk bisnis Anda? Bagaimana cara memilih kontraktor yang tepat? Mari kita bahas secara lengkap di artikel ini.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Apa Itu Kontraktor Booth Pameran?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Kontraktor booth pameran adalah perusahaan atau penyedia jasa yang bertugas merancang, memproduksi, hingga memasang booth sesuai dengan kebutuhan peserta pameran. Mereka bekerja mulai dari konsep desain, pemilihan material, hingga finishing agar booth terlihat profesional dan mampu mencerminkan identitas brand.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Berbeda dengan jasa desain biasa, kontraktor booth biasanya memiliki tim lengkap mulai dari desainer, teknisi, hingga tenaga produksi. Dengan begitu, seluruh proses bisa berjalan lebih cepat, efisien, dan hasilnya sesuai ekspektasi klien.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Jenis-Jenis Booth Pameran'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Setiap event memiliki karakteristiknya sendiri. Begitu juga dengan booth pameran, ada berbagai jenis yang bisa dipilih sesuai kebutuhan dan budget:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Booth Standard',
                        'p' => 'Biasanya berbentuk sederhana dengan ukuran yang sudah ditentukan oleh penyelenggara pameran. Cocok untuk brand yang baru memulai atau memiliki budget terbatas, namun tetap ingin tampil profesional.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Booth Modular',
                        'p' => 'Jenis booth ini terbuat dari material ringan seperti alumunium dan panel yang dapat dibongkar-pasang. Keuntungannya, booth modular bisa digunakan kembali di berbagai event dengan sedikit modifikasi.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3. Booth Custom',
                        'p' => 'Booth custom adalah pilihan terbaik untuk brand yang ingin tampil berbeda. Desainnya dibuat eksklusif sesuai identitas perusahaan, menggunakan material premium, dan memberikan kesan mewah. Walau biayanya lebih tinggi, efek branding yang dihasilkan juga jauh lebih maksimal.',
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4.  Booth Interactive',
                        'p' => 'Booth jenis ini memadukan teknologi seperti layar sentuh, VR, atau AR untuk memberikan pengalaman interaktif kepada pengunjung. Sangat cocok untuk perusahaan yang ingin memberikan kesan inovatif dan futuristik.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Manfaat Menggunakan Booth Pameran'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mengapa booth pameran begitu penting dalam sebuah event? Berikut beberapa manfaat yang bisa Anda dapatkan:'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Meningkatkan Branding - Booth yang menarik akan membuat pengunjung mengingat brand Anda lebih lama.',
                            'Menarik Lebih Banyak Leads - Desain yang kreatif bisa memancing orang untuk datang, bertanya, hingga berpotensi menjadi pelanggan.',
                            'Mencerminkan Profesionalisme - Booth yang rapi dan terkonsep menunjukkan keseriusan perusahaan dalam mengikuti event.',
                            'Membedakan dari Kompetitor - Di pameran, Anda bersaing dengan banyak brand. Booth yang standout menjadi cara ampuh untuk menonjol.'
                        ]
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Tips Memilih dan Mendesain Booth Pameran'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Agar tidak salah langkah, berikut beberapa tips yang bisa Anda terapkan saat merancang booth pameran:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Pahami Target Audience Anda',
                        'p' => 'Sebelum mendesain booth, ketahui siapa yang akan datang ke event tersebut. Desain booth untuk anak muda tentu berbeda dengan untuk kalangan profesional.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Utamakan Branding',
                        'p' => 'Pastikan booth menonjolkan identitas brand melalui logo, warna, dan pesan yang ingin disampaikan. Jangan sampai booth terlihat generik tanpa ciri khas.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3.  Gunakan Desain yang Mengundang',
                        'p' => 'Buatlah area yang terbuka, ramah, dan mengundang pengunjung untuk masuk. Hindari booth yang terlalu tertutup sehingga orang enggan mendekat.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4. Tambahkan Elemen Interaktif',
                        'p' => 'Jika memungkinkan, sediakan demo produk, games, atau teknologi interaktif yang membuat pengunjung betah berlama-lama.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5. Kerja Sama dengan Kontraktor Berpengalaman',
                        'p' => 'Ini poin paling penting. Pilih kontraktor booth yang sudah terbukti berpengalaman dalam menangani berbagai event. Mereka akan membantu Anda mulai dari desain hingga eksekusi dengan hasil yang memuaskan.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Bintang Kreasi Multivision: Event Organizer Bogor dengan Layanan Booth Pameran Profesional'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Sedang mencari kontraktor booth pameran yang tidak hanya mampu membangun stand, tetapi juga memahami strategi branding dan pemasaran acara? Bintang Kreasi Multivision siap menjadi partner terbaik Anda.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Sebagai event organizer Bogor berpengalaman, kami menyediakan layanan terpadu mulai dari perencanaan acara, desain booth yang kreatif, hingga pelaksanaan yang rapi dan tepat waktu. Tim kami telah bekerja sama dengan berbagai brand ternama dan terbukti mampu menciptakan booth yang menarik, fungsional, serta mencerminkan karakter setiap brand secara maksimal.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Ingin Booth Anda Menjadi Pusat Perhatian?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Jangan biarkan brand Anda tersisih di antara banyak peserta pameran. Wujudkan booth yang memikat dan berkarakter bersama Bintang Kreasi Multivision. Hubungi kami sekarang dan temukan solusi booth pameran yang inovatif, efektif, dan siap membawa acara Anda ke tingkat yang lebih tinggi.'
                    ],
                 ],
            ],
            'media-planning-strategi-cerdas-untuk-maksimalkan-kesuksesa-event-anda' => [
                'id' => 9,
                'slug' => 'media-planning-strategi-cerdas-untuk-maksimalkan-kesuksesa-event-anda',
                'title' => 'Media Planning: Strategi Cerdas untuk Maksimalkan Kesuksesan Event Anda',
                'category' => 'Event Organizer',
                'tag' => 'PRODUCTION',
                'image' => 'data:image/jpeg;base64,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',
                'views' => 3,
                'comments_count' => 1,
                'author' => 'Admin',
                'published_at' => '08-28',
                'read_time' => 4,
                'content' => [
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Media Planning: Strategi Cerdas untuk Maksimalkan Kesuksesan Event Anda'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Dalam dunia pemasaran, terutama di industri event organizer, ada satu hal yang sering menjadi pembeda antara event yang sukses besar dengan event yang “biasa saja” — yaitu bagaimana strategi promosinya dijalankan. Anda mungkin sudah memiliki ide event yang keren, tim yang solid, bahkan lokasi yang strategis. Tapi tanpa perencanaan media yang matang, promosi Anda bisa meleset dari target.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Inilah mengapa media planning sangat penting. Bukan sekadar menentukan di mana Anda akan memasang iklan, tetapi bagaimana cara pesan Anda menjangkau audiens yang tepat, di waktu yang tepat, dengan biaya yang efektif.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Coba bayangkan: Anda sedang merencanakan konser musik di Jakarta untuk audiens berusia 18 - 30 tahun. Jika Anda hanya mengandalkan brosur dan poster di mall, kemungkinan besar jangkauannya tidak maksimal. Sebaliknya, dengan strategi media yang tepat, misalnya menggunakan TikTok Ads, Instagram Reels, dan influencer lokal, promosi event bisa meledak di kalangan target Anda.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Nah, semua itu tidak terjadi secara kebetulan, tapi lewat proses media planning yang benar.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Apa Itu Media Planning?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Secara sederhana, media planning adalah proses merencanakan penggunaan media (baik online maupun offline) untuk mempromosikan event atau brand agar pesan sampai ke audiens secara optimal.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Dalam praktiknya, media planning melibatkan:'
                    ],
                    [
                        'type' => 'list',
                        'content' => 'Dalam praktiknya, media planning melibatkan:',
                        'items' => [
                            'Riset audiens: Siapa yang akan menjadi target event Anda?',
                            'Pemilihan media: Platform apa yang paling efektif untuk menjangkau mereka?',
                            'Strategi penempatan: Kapan dan bagaimana pesan disampaikan agar lebih berdampak?',                       
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Di dunia event organizer, media planning ibarat GPS yang memandu promosi Anda agar tidak tersesat dan tetap berada di jalur menuju kesuksesan. Tanpanya, promosi event bisa saja boros biaya tanpa hasil yang signifikan.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Jenis-Jenis Media Planning'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Dalam penerapannya, media planning terbagi menjadi beberapa jenis. Setiap jenis memiliki karakteristik dan kegunaan masing-masing:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1.  Media Planning Tradisional',
                        'p' => 'Jenis ini menggunakan media konvensional seperti TV, radio, surat kabar, majalah, hingga billboard.'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Kelebihan: Jangkauan luas, cocok untuk event besar dengan target audiens yang heterogen.',
                            'Kekurangan: Biaya relatif mahal dan sulit diukur efektivitasnya secara detail.',
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2.  Media Planning Digital',
                        'p' => 'Mengandalkan platform online seperti media sosial, Google Ads, email marketing, hingga website.'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Kelebihan: Bisa ditargetkan secara spesifik (usia, lokasi, minat), biaya lebih efisien, dan hasil mudah diukur.',
                            'KKekurangan: Persaingan ketat, butuh konten kreatif agar tidak tenggelam di tengah banjir informasi.',
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3.  Media Planning Hybrid',
                        'p' => 'Menggabungkan media tradisional dengan digital.'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Kelebihan: Menjangkau audiens lebih luas dan meningkatkan awareness secara signifikan.',
                            'Kekurangan: Butuh budget dan koordinasi yang lebih besar.',
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4.  Media Planning Berbasis Influencer',
                        'p' => 'Memanfaatkan figur publik atau influencer yang relevan dengan event.'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Kelebihan: Pesan lebih cepat diterima karena adanya trust dari audiens influencer.',
                            'Kekurangan: Pemilihan influencer yang salah bisa membuat pesan tidak efektif.',
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Dengan memahami jenis-jenis ini, Anda bisa menentukan strategi yang sesuai dengan kebutuhan event Anda.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Manfaat Media Planning untuk Event Organizer'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mengapa event organizer tidak boleh mengabaikan media planning? Berikut adalah beberapa manfaat yang akan Anda rasakan:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1. Efisiensi Anggaran Promosi',
                        'p' => 'Media planning membantu Anda memilih saluran yang memberikan ROI (Return on Investment) terbaik, sehingga biaya promosi tidak terbuang percuma.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Tepat Sasaran',
                        'p' => 'Anda bisa memastikan promosi menjangkau audiens yang benar-benar potensial, bukan hanya sekadar banyak orang.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3.  Peningkatan Awareness dan Engagement',
                        'p' => 'Dengan media yang tepat, event Anda bukan hanya dikenal, tapi juga diperbincangkan.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4.  Evaluasi yang Terukur',
                        'p' => 'Hasil kampanye bisa dianalisis untuk mengetahui apa yang berhasil dan apa yang harus diperbaiki di event berikutnya.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5.   Meningkatkan Kepercayaan Brand',
                        'p' => 'Strategi media yang konsisten membantu memperkuat citra brand event organizer Anda di mata audiens.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Tips Media Planning yang Efektif'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Agar media planning Anda benar-benar memberikan hasil maksimal, ada beberapa tips yang bisa diterapkan:'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '1.  Kenali Audiens Anda dengan Mendalam',
                        'p' => 'Pelajari siapa yang akan datang ke event Anda. Apa minat mereka? Di media apa mereka aktif? Informasi ini akan menentukan channel yang tepat.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '2. Tentukan Tujuan yang Jelas',
                        'p' => 'Apakah tujuan Anda meningkatkan awareness, menjual tiket, atau menggaet sponsor? Tujuan akan memengaruhi cara Anda memilih media.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '3.  Gunakan Media yang Tepat, Jangan Semua Media',
                        'p' => 'Tidak semua media cocok untuk semua event. Pilih media yang benar-benar relevan dengan target Anda.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '4.  Buat Konten Kreatif dan Konsisten',
                        'p' => 'Konten yang menarik adalah kunci. Jangan hanya beriklan, tapi buat pesan yang bisa engage audiens secara emosional.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => '5.  Lakukan Monitoring dan Evaluasi',
                        'p' => 'Pantau performa kampanye Anda. Data dari setiap platform bisa memberikan insight berharga untuk event berikutnya.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Studi Kasus: Bagaimana Media Planning Mengubah Event Biasa Menjadi Spektakuler'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Bayangkan sebuah perusahaan startup teknologi ingin mengadakan product launching di Bogor. Mereka memiliki produk yang menarik, namun dengan anggaran promosi yang terbatas. Melalui strategi media planning yang tepat, mengombinasikan kampanye digital di Instagram, kolaborasi dengan tech influencer, serta publikasi di media online—acara tersebut berhasil viral dan tiketnya terjual habis.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Tanpa perencanaan media yang matang, promosi mungkin hanya berhenti pada undangan email atau posting sederhana di media sosial. Akibatnya, event berpotensi sepi pengunjung dan kehilangan momentum.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Mengapa Bintang Kreasi Multivision Pilihan Tepat untuk Media Planning Event Anda?'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Mengelola media planning membutuhkan lebih dari sekadar pengalaman. Diperlukan pemahaman mendalam tentang tren, data, dan perilaku audiens agar strategi promosi benar-benar efektif.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Di sinilah Bintang Kreasi Multivision, sebagai event organizer Bogor yang profesional, hadir untuk memberikan lebih dari sekadar pelaksanaan acara. Kami membantu Anda merancang strategi media planning yang terarah, kreatif, dan hasilnya dapat diukur.'
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Layanan Media Planning dari Bintang Kreasi Multivision:'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Strategi media yang disesuaikan dengan kebutuhan event Anda',
                            'Optimalisasi media digital dan konvensional',
                            'Konten promosi kreatif yang menarik audiens',    
                            'Evaluasi dan analisis kampanye untuk event berikutnya'                   
                        ]
                    ],
                    [
                        'type' => 'heading',
                        'level' => 3,
                        'content' => 'Media Planning: Kunci di Balik Kesuksesan Setiap Event'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Event yang berhasil bukan hanya soal ide atau konsep yang menarik, tetapi juga bagaimana pesan promosi menjangkau audiens yang tepat. Dengan strategi media planning yang solid, Anda bisa:'
                    ],
                    [
                        'type' => 'list',
                        'items' => [
                            'Menghemat anggaran promosi',
                            'Menjangkau target audiens yang relevan',
                            'Meningkatkan engagement dan brand awareness',    
                            'Membawa event Anda ke level berikutnya'                   
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Jika Anda mencari event organizer di Bogor yang mampu membantu mengoptimalkan strategi media planning untuk acara Anda, Bintang Kreasi Multivision siap menjadi partner terpercaya.'
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => 'Hubungi kami sekarang dan wujudkan event spektakuler dengan strategi media planning yang efektif dan berdampak!'
                    ],
                 ],
            ],
        ];

        if (!array_key_exists($slug, $posts)) {
            abort(404);
        }

        $post = $posts[$slug];

        // Buat array recent posts tanpa detail komentar
        $recentPosts = [
            [
                'slug' => 'acara-di-jcc-pusat-event-bergengsi',
                'title' => 'Acara di JCC: Pusat Event Bergengsi di Jakarta yang Selalu Jadi Sorotan',
            ],
            [
                'slug' => 'roadman-adalah-mengenal-lebih-dalam-peran-penting-di-dunia-event-dan-produksi',
                'title' => 'Roadman Adalah: Mengenal Lebih Dalam Peran Penting di Dunia Event dan Produksi',
            ],
            [
                'slug' => 'event-organization-software-solusi-pintar-untuk-event-yang-lebih-sukses',
                'title' => 'Event Organization Software: Solusi Pintar untuk Event yang Lebih Sukses',
            ],
            [
                'slug' => 'sosial-branding-adalah-strategi-jitu-bangun-citra-lewat-event-yang-berkesan',
                'title' => 'Sosial Branding Adalah: Strategi Jitu Bangun Citra Lewat Event yang Berkesan',
            ],
            [
                'slug' => 'event-spaces-solusi-tepat-untuk-acara-yang-berkesan',
                'title' => 'Event Spaces: Solusi Tepat untuk Acara yang Berkesan',
            ],
            [
                'slug' => 'macro-influencer-cara-cerdas-meningkatkan-exposure-brand-lewat-event',
                'title' => 'Macro Influencer: Cara Cerdas Meningkatkan Exposure Brand Lewat Event',
            ],
            [
                'slug' => 'event-management-kunci-sukses-di-balik-setiap-acara-spektakuler',
                'title' => 'Event Management: Kunci Sukses di Balik Setiap Acara Spektakuler',
            ],
            [
                'slug' => 'kontraktor-booth-pameran-solusi-kreatif-untuk-event-yang-sukses',
                'title' => 'Kontraktor Booth Pameran: Solusi Kreatif untuk Event yang Sukses',
            ],
            [
                'slug' => 'media-planning-strategi-cerdas-untuk-maksimalkan-kesuksesa-event-anda',
                'title' => 'Media Planning: Strategi Cerdas untuk Maksimalkan Kesuksesan Event Anda',
            ],
        ];

        return view('blog-detail', compact('post', 'recentPosts'));
    }

    /**
     * Store a newly created comment.
     */
    public function storeComment(Request $request, $slug)
    {
        $request->validate([
            'comment' => 'required|string|max:1000'
        ]);

        // Here you would typically save the comment to the database
        // For now, we'll just return a success message

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    /**
     * Get blog posts by category.
     */
    public function byCategory($category)
    {
        // Logic to filter posts by category
        $posts = []; // Your filtered posts logic here

        return view('blog', compact('posts', 'category'));
    }
}
