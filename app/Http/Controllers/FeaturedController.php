<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FeaturedController extends Controller
{
    public function index()
    {
        return view('featured');
    }
    public function gallery($event)
    {
        $galleries = [
            'epson' => [
                'title' => 'Galeri Foto - Seminar Nasional EPSON',
                'event_title' => 'Mendorong Penggunaan Produk TKDN Menuju Indonesia Emas 2045',
                'date' => 'Kamis, 26 September 2024',
                'location' => 'IPB International Convention Center Bogor',
                'organizers' => 'Aptiknas & EPSON',
                'images' => [
                    [
                        'url' => 'https://klikbogor.id/wp-content/uploads/2024/09/IMG-20240926-WA0080-1536x861.jpg',
                    ],
                    [
                        'url' => asset('image/epson/epson1.jpg'),
                    ],
                    [
                        'url' => 'https://static.promediateknologi.id/crop/0x0:0x0/750x500/webp/photo/p1/953/2024/09/26/IMG_20240926_184102-1208451116.jpg',
                    ],
                    [
                        'url' => asset('image/epson/epson2.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson3.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson4.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson5.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson6.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson7.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson8.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson9.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson10.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson11.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson12.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson13.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson14.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson15.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson16.jpg')
                    ],
                    [
                        'url' => asset('image/epson/epson17.jpg')
                    ]
                ]
            ],
            'fiberstar' => [
                'title' => 'Galeri Foto - Smart City Connection FiberStar',
                'event_title' => 'Pemerataan Infrastruktur Digitalisasi Data Kesehatan Menuju Indonesia Emas 2045',
                'date' => 'Kamis, 28 November 2024',
                'location' => 'IPB International Convention Center Bogor',
                'organizers' => 'DPD APTIKNAS Bogor & FiberStar',
                'images' => [
                    [
                        'url' => 'https://static.promediateknologi.id/crop/0x0:0x0/750x500/webp/photo/p1/953/2024/11/28/Aptiknas-Bogor-Gelar-Smart-City-Connection-Bahas-Pemerataan-1357455109.jpg',
                    ],
                    [
                        'url' => 'https://bogor-kita.com/wp-content/uploads/2024/11/IMG-20241128-WA0051-1536x1152.jpg',
                    ],
                    [
                        'url' => 'https://cloud.jpnn.com/photo/jatim/news/normal/2024/11/28/potret-kegiatan-smart-city-connection-yang-berlangsung-di-ip-afhx.jpg',
                    ],
                    [
                        'url' => 'https://i0.wp.com/bogor-today.com/wp-content/uploads/2024/11/WhatsApp-Image-2024-11-28-at-19.34.04.jpeg?resize=696%2C385&ssl=1',
                    ],
                    [
                        'url' => 'https://bogordaily.net/wp-content/uploads/2024/11/IMG-20241128-WA0131.jpg',
                    ],
                    [
                        'url' => 'https://klikbogor.id/wp-content/uploads/2024/11/IMG-20241128-WA0110-1536x1156.jpg',
                    ],
                ]
            ]
        ];

        if (!array_key_exists($event, $galleries)) {
            abort(404);
        }

        return view('featured-gallery', [
            'galleryData' => $galleries[$event],
            'eventSlug' => $event
        ]);
    }

    public function show($event)
    {
        $events = [
            'epson' => [
                'title' => 'Mendorong Penggunaan Produk TKDN Menuju Indonesia Emas 2045',
                'type' => 'Seminar Nasional',
                'date' => 'Kamis, 26 September 2024',
                'location' => 'IPB International Convention Center Bogor',
                'organizers' => 'Aptiknas & EPSON',
                'image' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80',
                'description' => 'Mendorong Penggunaan Produk TKDN Menuju Indonesia Emas 2045',
                'sections' => [
                    'about' => [
                        'title' => 'Tentang Acara',
                        'content' => [
                            'Asosiasi Pengusaha Teknologi Informasi dan Komunikasi Nasional Indonesia (Aptiknas) DPD Bogor bekerja sama dengan Epson menyelenggarakan seminar nasional dengan tema "Mendorong Penggunaan Produk TKDN Menuju Indonesia Emas 2045".',
                            'Seminar ini bertujuan membahas implementasi Tingkat Kandungan Dalam Negeri (TKDN) dalam perangkat industri teknologi informasi dan komunikasi, serta mendorong penggunaan produk dalam negeri di instansi pemerintah.'
                        ]
                    ],
                    'key_points' => [
                        'title' => 'Poin Penting Acara',
                        'points' => [
                            [
                                'icon' => 'bullseye',
                                'title' => 'Prioritas Produk TKDN Tinggi',
                                'description' => 'Menekankan pentingnya produk dalam negeri dengan TKDN tinggi sebagai prioritas dalam pengadaan instansi pemerintah'
                            ],
                            [
                                'icon' => 'handshake',
                                'title' => 'Kolaborasi Strategis',
                                'description' => 'Kerjasama antara Aptiknas, Epson, dan Pemerintah Kota Bogor untuk meningkatkan ekonomi lokal'
                            ],
                            [
                                'icon' => 'chart-line',
                                'title' => 'Peningkatan Kegiatan',
                                'description' => 'Epson meningkatkan kegiatan edukasi hingga tiga kali lipat dibandingkan tahun sebelumnya'
                            ],
                            [
                                'icon' => 'industry',
                                'title' => 'Dukungan Penuh TKDN',
                                'description' => 'Komitmen Epson dalam mendukung kebijakan TKDN pemerintah melalui produksi dan edukasi'
                            ]
                        ]
                    ],
                    'speakers' => [
                        'title' => 'Highlight Pembicara',
                        'speakers' => [
                            [
                                'name' => 'Azka Bazil Danish Rahmat',
                                'position' => 'Ketua Aptiknas DPD Bogor',
                                'quote' => '"Poin pentingnya adalah produk-produk dalam negeri dengan TKDN tinggi harus menjadi prioritas di pengadaan instansi pemerintah. Kolaborasi antara Aptiknas, Epson, dan Pemerintah Kota Bogor menunjukkan komitmen tidak hanya dalam memasarkan produk tetapi juga dalam peningkatan ekonomi dengan melibatkan sumber daya manusia dan sumber daya alam lokal."'
                            ],
                            [
                                'name' => 'Muhammad Husni Nurdin',
                                'position' => 'Head of Sales Epson',
                                'quote' => '"Kami mendukung penuh kebijakan TKDN pemerintah. Tahun ini, kami meningkatkan kegiatan hingga tiga kali lipat dibandingkan tahun lalu. Bukan hanya upaya untuk fokus di kegiatan produksinya, tapi kita juga melakukan komunikasi dan edukasi supaya pihak pemangku kepentingan mengerti."'
                            ]
                        ]
                    ],
                    'achievement' => [
                        'title' => 'Pencapaian Kota Bogor',
                        'stats' => [
                            ['value' => '93.8%', 'label' => 'Perencanaan'],
                            ['value' => '83.8%', 'label' => 'Realisasi']
                        ],
                        'description' => 'Kota Bogor telah mencapai komitmen perencanaan TKDN sebesar 93,8% dengan realisasi 83,8%, menunjukkan keseriusan dalam implementasi kebijakan TKDN.'
                    ]
                ]
            ],
            'fiberstar' => [
                'title' => 'Pemerataan Infrastruktur Digitalisasi Data Kesehatan Menuju Indonesia Emas 2045',
                'type' => 'Smart City Connection',
                'date' => 'Kamis, 28 November 2024',
                'location' => 'IPB International Convention Center, Botani Square Building, Kota Bogor, Jawa Barat',
                'organizers' => 'DPD APTIKNAS Bogor & FiberStar',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80',
                'description' => 'Smart City Connection: Pemerataan Infrastruktur Digitalisasi Data Kesehatan',
                'sections' => [
                    'about' => [
                        'title' => 'Tentang Acara',
                        'content' => [
                            'DPD APTIKNAS Bogor dan FiberStar sukses menyelenggarakan Smart City Connection dengan tema "Pemerataan Infrastruktur Digitalisasi Data Kesehatan Menuju Indonesia Emas 2045" di IPB International Convention Center, Botani Square Building, Kota Bogor, Jawa Barat.',
                            'Pada acara ini, materi utama yang dibahas adalah pentingnya integrasi data dalam mewujudkan smart city yang berkelanjutan. Selain itu dukungan teknologi seperti Internet of Things (IoT), Big Data, dan Artificial Intelligence (AI) menjadi topik paling hangat dibahas pada event ini.'
                        ]
                    ],
                    'objectives' => [
                        'title' => 'Tujuan dan Target Acara',
                        'content' => [
                            'Pihak penyelenggara menargetkan hasil pembahasannya ini memberi masukan positif bagi masyarakat dan pemerintah untuk memungkinkan pengelolaan data secara holistik, memfasilitasi kolaborasi antar sektor, dan mempercepat respon terhadap berbagai tantangan perkotaan seperti kemacetan, polusi, dan kebutuhan layanan publik yang efisien.'
                        ]
                    ],
                    'key_quotes' => [
                        'title' => 'Pernyataan Penting',
                        'quotes' => [
                            [
                                'name' => 'Azka Bazil Danish Rahmat, SE, MM',
                                'position' => 'Ketua DPD APTIKNAS Bogor',
                                'quote' => '"Melalui pendekatan ini, pengambilan keputusan dapat lebih akurat dan berbasis data, menciptakan kota yang cerdas dan tanggap terhadap kebutuhan Masyarakat."'
                            ],
                            [
                                'name' => 'Azka Bazil Danish Rahmat, SE, MM',
                                'position' => 'Ketua DPD APTIKNAS Bogor',
                                'quote' => '"Pelaksanaan kegiatan ini merupakan bagian dari dukungan DPD APTIKNAS Bogor untuk implementasi program nasional APTIKNAS khususnya di bidang Smart City."'
                            ]
                        ]
                    ],
                    'appreciation' => [
                        'title' => 'Apresiasi dari Ketum APTIKNAS',
                        'content' => [
                            'Pada kesempatan ini juga, Ketum APTIKNAS Ir. Soegiharto Santoso, SH memberikan apresiasi kepada jajaran DPD APTIKNAS Bogor atas terlaksananya kegiatan ini. Soegiharto menyatakan, APTIKNAS sangat mendukung program yang bertujuan untuk pemanfaatan TIK dan peningkatan akses informasi serta teknologi yang lebih merata di kalangan Masyarakat.',
                            '"Sebab pemanfaatan TIK merupakan sarana yang krusial untuk memajukan pendidikan, ekonomi, dan kesehatan serta interaksi sosial dalam masyarakat modern saat ini," kata Hoky sapaan akrabnya yang juga menjabat Penasihat Forum Masyarakat Indonesia Emas (FORMAS), Sekjen Perkumpulan Advokat Teknologi Informasi Indonesia (PERATIN), Waketum Serikat Pers Republik Indonesia, dan Pendiri dan Ketua Dewan Pengarah LSP Pers Indonesia.'
                        ]
                    ],
                    'keynote_speakers' => [
                        'title' => 'Keynote Speaker dan Pembicara Utama',
                        'speakers' => [
                            [
                                'name' => 'Setiaji, ST, M.Si',
                                'position' => 'Chief Digital Transformation Office, Kemenkes RI',
                                'role' => 'Keynote Speaker',
                                'quote' => '"Integrasi data kesehatan akan meningkatkan pelayanan kesehatan yang lebih efektif dan efisien, serta perlu ditunjang dengan Infrastruktur yang merata."'
                            ],
                            [
                                'name' => 'Sapto Jati Handoyo',
                                'position' => 'Government Account Director FiberStar',
                                'role' => 'Narasumber',
                                'quote' => '"Diperlukan Total Solution System yang terintegrasi untuk mendukung digitalisasi data kesehatan menuju Indonesia Emas 2045."'
                            ]
                        ]
                    ],
                    'other_speakers' => [
                        'title' => 'Narasumber Lainnya',
                        'description' => 'Para narasumber lainnya yang turut berkontribusi pemikiran dalam kesempatan ini:',
                        'speakers' => [
                            'Sekretaris Daerah Kabupaten Sukabumi H Ade Suryaman, SH, MM',
                            'Kadis Kominfo Kabupaten Sukabumi Mubtadi Latip',
                            'Kadis Kesehatan Kabupaten Sukabumi Agus Sanusi',
                            'Star Health FiberStar Alex Christian',
                            'VP of Product Tilaka Abdulloh Fahmi',
                            'Customer Service Assurance Division Head FiberStar Wisnu Wardhana',
                            'National Sales Division Head FiberStar Syaiful Rahmat'
                        ]
                    ],
                    'participants' => [
                        'title' => 'Peserta Acara',
                        'description' => 'Kegiatan ini dihadiri oleh berbagai kalangan termasuk:',
                        'groups' => [
                            'Para manajemen Rumah Sakit, Puskesmas dan Klinik',
                            'Para pelaku bisnis di sektor teknologi',
                            'Akademisi dan peneliti',
                            'Para mahasiswa, komunitas, dan masyarakat umum yang peduli pada transformasi digital'
                        ]
                    ],
                    'event_highlight' => [
                        'title' => 'Highlight Acara',
                        'content' => [
                            'Event ini menjadi meriah karena selain diselenggarakan secara offline di IPB International Convention Center (ICC) Botani Square, Bogor, ternyata dapat pula disaksikan oleh masyarakat umum melalui Live Streaming Online di kanal Zoom Meeting Youtube FiberStar ID dan Instagram @fiberstarid.'
                        ]
                    ]
                ]
            ]
        ];

        if (!array_key_exists($event, $events)) {
            abort(404);
        }

        return view('featured-detail', [
            'eventData' => $events[$event],
            'eventSlug' => $event
        ]);
    }
}
