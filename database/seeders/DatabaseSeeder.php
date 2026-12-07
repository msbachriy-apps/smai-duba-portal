<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\AlumniTracer;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Facility;
use App\Models\Faq;
use App\Models\Program;
use App\Models\SchoolProfile;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin
        User::updateOrCreate(
            ['email' => 'admin@smai.sch.id'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => User::ROLE_SUPER_ADMIN,
                'is_active' => true,
            ]
        );

        // 2. School Profiles (identitas, sambutan, sejarah, visi, misi)
        $profiles = [
            [
                'key' => 'identitas',
                'title' => [
                    'id' => 'Membentuk Generasi Unggul, Berwawasan Global & Berkarakter Pesantren.',
                    'en' => 'Shaping an Excellent Generation with Global Insight & Pesantren Character.',
                    'ar' => 'نُعِدّ جيلاً متميزاً ذا رؤية عالمية وشخصية نابعة من قيم المعهد.',
                ],
                'subtitle' => [
                    'id' => 'Pendidikan menengah atas berbasis integrasi kurikulum nasional dan nilai-nilai kepesantrenan di lingkungan Pondok Pesantren Banyuanyar, Pamekasan.',
                    'en' => 'Senior high school education integrating the national curriculum with pesantren values at Pondok Pesantren Banyuanyar, Pamekasan.',
                    'ar' => 'تعليم ثانوي يدمج المنهج الوطني مع قيم المعهد الإسلامي في رحاب معهد بانيوانيار الإسلامي في باميكاسان.',
                ],
                'content' => [
                    'id' => '<p>SMA Al-Itsbatiyah Darul Ulum Banyuanyar merupakan lembaga pendidikan menengah atas berbasis pesantren di Pamekasan, Madura, yang memadukan kurikulum nasional dengan nilai-nilai keislaman, sains, dan adab.</p>',
                    'en' => '<p>SMA Al-Itsbatiyah Darul Ulum Banyuanyar is a pesantren-based senior high school in Pamekasan, Madura, integrating the national curriculum with Islamic values, science, and noble character.</p>',
                    'ar' => '<p>مدرسة الإثباتية الثانوية دار العلوم بانيوانيار مؤسسة تعليمية ثانوية قائمة على المعهد الإسلامي في باميكاسان، مادورا، تجمع بين المنهج الوطني والقيم الإسلامية والعلوم والأدب.</p>',
                ],
                'meta' => [
                    'npsn' => '69774631',
                    'akreditasi' => 'B',
                    'alamat' => 'Jl. Raya Banyuanyar, Palengaan, Pamekasan, Jawa Timur 69362',
                    'telepon' => '(0324) 321-xxx',
                    'email' => 'info@smai-banyuanyar.sch.id',
                ],
            ],
            [
                'key' => 'sambutan',
                'title' => [
                    'id' => 'Sambutan Kepala Sekolah',
                    'en' => 'Principal\'s Welcome',
                    'ar' => 'كلمة مدير المدرسة',
                ],
                'subtitle' => [
                    'id' => 'Membangun Generasi Intelektual Berakhlak Mulia',
                    'en' => 'Building an Intellectual Generation with Noble Character',
                    'ar' => 'بناء جيل مثقف ذي أخلاق كريمة',
                ],
                'content' => [
                    'id' => '<p>Assalamu\'alaikum Warahmatullahi Wabarakatuh. Selamat datang di portal resmi SMA Al-Itsbatiyah Darul Ulum Banyuanyar. Kami berkomitmen mencetak lulusan yang unggul dalam ilmu pengetahuan, fasih berbahasa Arab dan Inggris, serta teguh memegang nilai-nilai kepesantrenan.</p>',
                    'en' => '<p>Assalamu\'alaikum Warahmatullahi Wabarakatuh. Welcome to the official portal of SMA Al-Itsbatiyah Darul Ulum Banyuanyar. We are committed to nurturing graduates who excel in science, master Arabic and English, and uphold pesantren values.</p>',
                    'ar' => '<p>السلام عليكم ورحمة الله وبركاته. أهلاً بكم في البوابة الرسمية لمدرسة الإثباتية الثانوية دار العلوم بانيوانيار. نلتزم بإعداد خريجين متميزين في العلوم ومتقنين للغتين العربية والإنجليزية ومتمسكين بقيم المعهد.</p>',
                ],
                'meta' => null,
            ],
            [
                'key' => 'sejarah',
                'title' => [
                    'id' => 'Sejarah Singkat',
                    'en' => 'Brief History',
                    'ar' => 'نبذة تاريخية',
                ],
                'subtitle' => [
                    'id' => 'Berakar dari Tradisi Keilmuan Pondok Pesantren Banyuanyar',
                    'en' => 'Rooted in the Scholarly Tradition of Banyuanyar Islamic Boarding School',
                    'ar' => 'متجذرة في التقاليد العلمية لمعهد بانيوانيار الإسلامي',
                ],
                'content' => [
                    'id' => '<p>Didirikan di lingkungan Pondok Pesantren Darul Ulum Banyuanyar, SMA Al-Itsbatiyah hadir untuk menjawab tantangan zaman dengan mengintegrasikan pendidikan formal menengah atas dan tradisi keilmuan pesantren klasik serta modern.</p>',
                    'en' => '<p>Established within Pondok Pesantren Darul Ulum Banyuanyar, SMA Al-Itsbatiyah answers modern challenges by integrating formal senior high education with classical and contemporary pesantren scholarship.</p>',
                    'ar' => '<p>تأسست مدرسة الإثباتية الثانوية في رحاب معهد دار العلوم بانيوانيار استجابةً لتحديات العصر من خلال دمج التعليم الثانوي الرسمي بالتراث العلمي الإسلامي الأصيل والمعاصر.</p>',
                ],
                'meta' => null,
            ],
            [
                'key' => 'visi',
                'title' => [
                    'id' => 'Visi Sekolah',
                    'en' => 'School Vision',
                    'ar' => 'رؤية المدرسة',
                ],
                'subtitle' => null,
                'content' => [
                    'id' => '<p>Terwujudnya generasi muslim yang berakhlakul karimah, unggul dalam prestasi akademik, berwawasan global, dan berlandaskan nilai-nilai kepesantrenan.</p>',
                    'en' => '<p>To realize a Muslim generation of noble character, excelling in academic achievement, globally minded, and grounded in pesantren values.</p>',
                    'ar' => '<p>تحقيق جيل مسلم ذي أخلاق كريمة، متفوق في التحصيل العلمي، ذي رؤية عالمية، ومرتكز على قيم المعهد الإسلامي.</p>',
                ],
                'meta' => null,
            ],
            [
                'key' => 'misi',
                'title' => [
                    'id' => 'Misi Sekolah',
                    'en' => 'School Mission',
                    'ar' => 'رسالة المدرسة',
                ],
                'subtitle' => null,
                'content' => [
                    'id' => '<ul><li>Menyelenggarakan pendidikan berbasis integrasi kurikulum nasional dan kepesantrenan.</li><li>Mengembangkan budaya riset, literasi, dan karya ilmiah melalui sidang makalah akhir tahun.</li><li>Membina penguasaan bahasa Arab, bahasa Inggris, serta ilmu falak dan sains modern.</li></ul>',
                    'en' => '<ul><li>Delivering education integrating the national curriculum and pesantren tradition.</li><li>Cultivating research, literacy, and scientific writing through final-year paper defense.</li><li>Developing proficiency in Arabic, English, astronomy (Ilmu Falak), and modern science.</li></ul>',
                    'ar' => '<ul><li>تقديم تعليم يدمج بين المنهج الوطني ومنهج المعهد الإسلامي.</li><li>تنمية ثقافة البحث العلمي والقراءة والكتابة من خلال مناقشة الأوراق البحثية السنوية.</li><li>تطوير إتقان اللغتين العربية والإنجليزية وعلم الفلك والعلوم الحديثة.</li></ul>',
                ],
                'meta' => null,
            ],
        ];

        foreach ($profiles as $profile) {
            SchoolProfile::updateOrCreate(['key' => $profile['key']], $profile);
        }

        // 3. Staff (6 roles)
        $staffs = [
            [
                'name' => 'KH. Ahmad Fauzi, M.Pd.I.',
                'nip_nuptk' => '197805122005011001',
                'position' => ['id' => 'Kepala Sekolah', 'en' => 'Principal', 'ar' => 'مدير المدرسة'],
                'subject' => ['id' => 'Manajemen Pendidikan Islam', 'en' => 'Islamic Education Management', 'ar' => 'إدارة التعليم الإسلامي'],
                'category' => 'pimpinan',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Ust. Muhammad Holil, M.Pd.',
                'nip_nuptk' => '198403152010011002',
                'position' => ['id' => 'Wakasek Kurikulum', 'en' => 'Vice Principal of Curriculum', 'ar' => 'نائب المدير لشؤون المناهج'],
                'subject' => ['id' => 'Matematika & Riset', 'en' => 'Mathematics & Research', 'ar' => 'الرياضيات والبحث العلمي'],
                'category' => 'pimpinan',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Ust. Abdurrahman, S.Pd.I.',
                'nip_nuptk' => '198607202012011003',
                'position' => ['id' => 'Wakasek Kesiswaan', 'en' => 'Vice Principal of Student Affairs', 'ar' => 'نائب المدير لشؤون الطلاب'],
                'subject' => ['id' => 'Pendidikan Agama Islam', 'en' => 'Islamic Studies', 'ar' => 'التربية الإسلامية'],
                'category' => 'pimpinan',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Ust. Zainal Abidin, Lc., M.A.',
                'nip_nuptk' => '198911042015011004',
                'position' => ['id' => 'Guru Bahasa Arab', 'en' => 'Arabic Language Teacher', 'ar' => 'معلم اللغة العربية'],
                'subject' => ['id' => 'Bahasa Arab & Balaghah', 'en' => 'Arabic & Rhetoric', 'ar' => 'اللغة العربية والبلاغة'],
                'category' => 'guru',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Ust. Fathorrahman, S.Si.',
                'nip_nuptk' => '199102182018011005',
                'position' => ['id' => 'Guru Ilmu Falak & Astronomi', 'en' => 'Astronomy & Ilmu Falak Teacher', 'ar' => 'معلم علم الفلك'],
                'subject' => ['id' => 'Fisika & Ilmu Falak', 'en' => 'Physics & Ilmu Falak', 'ar' => 'الفيزياء وعلم الفلك'],
                'category' => 'guru',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Moh. Syafiuddin, S.Kom.',
                'nip_nuptk' => '199308252020011006',
                'position' => ['id' => 'Kepala Tata Usaha', 'en' => 'Head of Administration', 'ar' => 'رئيس الشؤون الإدارية'],
                'subject' => ['id' => 'Administrasi & Sistem Informasi', 'en' => 'Administration & Information Systems', 'ar' => 'الإدارة ونظم المعلومات'],
                'category' => 'tendik',
                'order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Hj. Siti Nurhayati, S.E., M.Pd.',
                'nip_nuptk' => '198506142011012007',
                'position' => ['id' => 'Koordinator Riset IPS', 'en' => 'Social Studies Research Coordinator', 'ar' => 'منسقة أبحاث العلوم الاجتماعية'],
                'subject' => ['id' => 'Ekonomi & Sosiologi', 'en' => 'Economics & Sociology', 'ar' => 'الاقتصاد وعلم الاجتماع'],
                'category' => 'guru',
                'order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Nadia Rahmawati, S.Pd.',
                'nip_nuptk' => '199404102019012008',
                'position' => ['id' => 'Guru Bahasa Inggris', 'en' => 'English Language Teacher', 'ar' => 'معلمة اللغة الإنجليزية'],
                'subject' => ['id' => 'Bahasa Inggris & TOEFL Prep', 'en' => 'English & TOEFL Prep', 'ar' => 'اللغة الإنجليزية'],
                'category' => 'guru',
                'order' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Ust. Ahmad Muzakki, S.Pd.I.',
                'nip_nuptk' => '198809122014011009',
                'position' => ['id' => 'Pembina Tahfidzul Qur\'an', 'en' => 'Quran Memorization Mentor', 'ar' => 'مشرف تحفيظ القرآن الكريم'],
                'subject' => ['id' => 'Tahfidz & Ulumul Qur\'an', 'en' => 'Tahfidz & Quranic Sciences', 'ar' => 'تحفيظ القرآن وعلومه'],
                'category' => 'guru',
                'order' => 9,
                'is_active' => true,
            ],
            [
                'name' => 'Drs. H. Moh. Nasir',
                'nip_nuptk' => '197612032003011010',
                'position' => ['id' => 'Wakasek Sarpras', 'en' => 'Vice Principal of Facilities', 'ar' => 'نائب المدير لشؤون المرافق'],
                'subject' => ['id' => 'Pendidikan Kewarganegaraan', 'en' => 'Civic Education', 'ar' => 'التربية المدنية'],
                'category' => 'pimpinan',
                'order' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Dewi Kartika Sari, M.Si.',
                'nip_nuptk' => '199005212016012011',
                'position' => ['id' => 'Kepala Laboratorium Sains', 'en' => 'Head of Science Laboratory', 'ar' => 'رئيسة مختبر العلوم'],
                'subject' => ['id' => 'Kimia & Biologi', 'en' => 'Chemistry & Biology', 'ar' => 'الكيمياء والأحياء'],
                'category' => 'guru',
                'order' => 11,
                'is_active' => true,
            ],
            [
                'name' => 'Ust. Abdul Halim, Lc.',
                'nip_nuptk' => '198702082013011012',
                'position' => ['id' => 'Guru Fiqih & Ushul Fiqih', 'en' => 'Islamic Jurisprudence Teacher', 'ar' => 'معلم الفقه وأصوله'],
                'subject' => ['id' => 'Kitab Kuning & Fiqih', 'en' => 'Classical Texts & Fiqh', 'ar' => 'الكتب التراثية والفقه'],
                'category' => 'guru',
                'order' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Rizki Kurniawan, S.Pd.',
                'nip_nuptk' => '199501172021011013',
                'position' => ['id' => 'Guru Penjasorkes & Panahan', 'en' => 'Physical Education & Archery Teacher', 'ar' => 'معلم التربية البدنية والرماية'],
                'subject' => ['id' => 'Olahraga & Kepanduan', 'en' => 'Sports & Scouting', 'ar' => 'الرياضة والكشافة'],
                'category' => 'guru',
                'order' => 13,
                'is_active' => true,
            ],
            [
                'name' => 'Siti Aminah, S.Pust.',
                'nip_nuptk' => '199207302019012014',
                'position' => ['id' => 'Pustakawan Sekolah', 'en' => 'School Librarian', 'ar' => 'أمينة مكتبة المدرسة'],
                'subject' => ['id' => 'Perpustakaan & Literasi', 'en' => 'Library & Literacy', 'ar' => 'المكتبة والقراءة'],
                'category' => 'tendik',
                'order' => 14,
                'is_active' => true,
            ],
            [
                'name' => 'Hendra Wijaya, S.Ak.',
                'nip_nuptk' => '199411092022011015',
                'position' => ['id' => 'Staf Keuangan & Operator', 'en' => 'Finance & Data Operator', 'ar' => 'موظف المالية والبيانات'],
                'subject' => ['id' => 'Keuangan & Dapodik', 'en' => 'Finance & School Data', 'ar' => 'المالية وبيانات المدرسة'],
                'category' => 'tendik',
                'order' => 15,
                'is_active' => true,
            ],
        ];

        foreach ($staffs as $staff) {
            Staff::updateOrCreate(['nip_nuptk' => $staff['nip_nuptk']], $staff);
        }

        // 4. Facilities (6 items)
        $facilities = [
            [
                'name' => ['id' => 'Ruang Kelas Nyaman', 'en' => 'Comfortable Classrooms', 'ar' => 'فصول دراسية مريحة'],
                'description' => ['id' => '6 ruang kelas representatif dengan ventilasi baik dan perangkat multimedia pembelajaran.', 'en' => '6 representative classrooms with good ventilation and multimedia learning equipment.', 'ar' => '6 فصول دراسية مجهزة بتهوية جيدة ووسائل تعليمية متعددة الوسائط.'],
                'category' => 'akademik',
                'quantity' => 6,
                'order' => 1,
            ],
            [
                'name' => ['id' => 'Laboratorium Komputer & Sains', 'en' => 'Computer & Science Laboratory', 'ar' => 'مختبر الحاسوب والعلوم'],
                'description' => ['id' => 'Fasilitas praktikum komputer, fisika, kimia, dan biologi untuk menunjang riset siswa.', 'en' => 'Computer, physics, chemistry, and biology practicum facilities supporting student research.', 'ar' => 'مرافق تطبيقية للحاسوب والفيزياء والكيمياء والأحياء لدعم أبحاث الطلاب.'],
                'category' => 'akademik',
                'quantity' => 2,
                'order' => 2,
            ],
            [
                'name' => ['id' => 'Perpustakaan Literasi', 'en' => 'Literacy Library', 'ar' => 'مكتبة القراءة والبحث'],
                'description' => ['id' => 'Koleksi kitab kuning, literatur sains modern, dan ruang baca tenang untuk penyusunan makalah.', 'en' => 'Collection of classical Islamic texts, modern science literature, and quiet reading space.', 'ar' => 'مجموعة من كتب التراث والعلوم الحديثة وقاعة مطالعة هادئة لإعداد الأبحاث.'],
                'category' => 'akademik',
                'quantity' => 1,
                'order' => 3,
            ],
            [
                'name' => ['id' => 'Masjid Pondok Pesantren Banyuanyar', 'en' => 'Banyuanyar Pesantren Mosque', 'ar' => 'مسجد معهد بانيوانيار'],
                'description' => ['id' => 'Pusat ibadah berjamaah, kajian kitab, dan pembinaan karakter spiritual santri.', 'en' => 'Center for congregational worship, classical text studies, and spiritual character building.', 'ar' => 'مركز للعبادة الجماعية ودراسة الكتب التراثية وبناء الشخصية الروحية.'],
                'category' => 'ibadah',
                'quantity' => 1,
                'order' => 4,
            ],
            [
                'name' => ['id' => 'Ruang Sidang Makalah', 'en' => 'Paper Defense Hall', 'ar' => 'قاعة مناقشة الأبحاث'],
                'description' => ['id' => 'Aula khusus untuk presentasi dan sidang karya tulis ilmiah akhir tahun siswa.', 'en' => 'Dedicated hall for final-year scientific paper presentations and defenses.', 'ar' => 'قاعة مخصصة لعرض ومناقشة الأوراق البحثية العلمية لطلاب السنة النهائية.'],
                'category' => 'akademik',
                'quantity' => 1,
                'order' => 5,
            ],
            [
                'name' => ['id' => 'Area Olahraga', 'en' => 'Sports Area', 'ar' => 'الساحة الرياضية'],
                'description' => ['id' => 'Lapangan multifungsi untuk futsal, voli, panahan, dan kegiatan kebugaran santri.', 'en' => 'Multipurpose court for futsal, volleyball, archery, and student fitness activities.', 'ar' => 'ملعب متعدد الأغراض لكرة القدم والطائرة والرماية والأنشطة البدنية.'],
                'category' => 'olahraga',
                'quantity' => 1,
                'order' => 6,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(['order' => $facility['order']], $facility);
        }

        // 5. Programs (3 featured + 4 extracurriculars)
        $programs = [
            [
                'slug' => 'sinergi-kurikulum-pesantren',
                'title' => ['id' => 'Sinergi Kurikulum & Kepesantrenan', 'en' => 'Curriculum & Pesantren Synergy', 'ar' => 'التكامل بين المنهج الوطني والمعهد'],
                'type' => 'unggulan',
                'category' => 'akademik',
                'description' => ['id' => 'Integrasi Kurikulum Merdeka dengan kajian kitab kuning, tahfidz, dan pembentukan adab santri.', 'en' => 'Integration of the National Curriculum with classical Islamic texts, Quran memorization, and character building.', 'ar' => 'دمج المنهج الوطني مع دراسة الكتب التراثية وتحفيظ القرآن وبناء الأخلاق.'],
                'icon' => 'academic-cap',
                'is_featured' => true,
                'order' => 1,
            ],
            [
                'slug' => 'sidang-makalah-akhir-tahun',
                'title' => ['id' => 'Sidang Makalah Akhir Tahun', 'en' => 'Final-Year Paper Defense', 'ar' => 'مناقشة البحث العلمي السنوي'],
                'type' => 'unggulan',
                'category' => 'riset',
                'description' => ['id' => 'Program wajib penulisan dan presentasi karya tulis ilmiah di hadapan dewan penguji sebagai syarat kelulusan.', 'en' => 'Mandatory scientific paper writing and oral defense before an examination panel for graduation.', 'ar' => 'برنامج إلزامي لكتابة ومناقشة البحث العلمي أمام لجنة التحكيم كشرط للتخرج.'],
                'icon' => 'document-text',
                'is_featured' => true,
                'order' => 2,
            ],
            [
                'slug' => 'penguatan-bahasa-arab-inggris',
                'title' => ['id' => 'Penguatan Bahasa Arab & Inggris', 'en' => 'Arabic & English Intensive', 'ar' => 'تعزيز اللغتين العربية والإنجليزية'],
                'type' => 'unggulan',
                'category' => 'bahasa',
                'description' => ['id' => 'Pembiasaan komunikasi bilingual harian, debat ilmiah, dan persiapan studi lanjut ke Timur Tengah maupun universitas global.', 'en' => 'Daily bilingual communication, academic debate, and preparation for Middle Eastern and global universities.', 'ar' => 'ممارسة يومية ثنائية اللغة، ومناظرات علمية، وإعداد للدراسة في الشرق الأوسط والجامعات العالمية.'],
                'icon' => 'language',
                'is_featured' => true,
                'order' => 3,
            ],
            [
                'slug' => 'peta-adab-astronomi-falak',
                'title' => ['id' => 'PETA ADAB (Astronomi & Ilmu Falak)', 'en' => 'PETA ADAB (Astronomy & Ilmu Falak)', 'ar' => 'نادي علم الفلك والرصد'],
                'type' => 'ekstrakurikuler',
                'category' => 'sains',
                'description' => ['id' => 'Klub observasi hilal, hisab astronomi Islam, dan pengamatan benda langit menggunakan teleskop.', 'en' => 'Crescent observation club, Islamic astronomical calculation, and celestial observation using telescopes.', 'ar' => 'نادي رصد الهلال والحساب الفلكي الإسلامي ومراقبة الأجرام السماوية بالتلسكوب.'],
                'icon' => 'sparkles',
                'is_featured' => false,
                'order' => 4,
            ],
            [
                'slug' => 'jurnalistik-literasi-santri',
                'title' => ['id' => 'Jurnalistik & Literasi Santri', 'en' => 'Student Journalism & Literacy', 'ar' => 'الصحافة والأدب الطلابي'],
                'type' => 'ekstrakurikuler',
                'category' => 'literasi',
                'description' => ['id' => 'Pengembangan kemampuan menulis esai, buletin sekolah, dan fotografi dokumentasi kegiatan.', 'en' => 'Developing essay writing, school bulletin publishing, and event documentary photography.', 'ar' => 'تطوير مهارات كتابة المقالات وإصدار النشرة المدرسية والتصوير الوثائقي.'],
                'icon' => 'newspaper',
                'is_featured' => false,
                'order' => 5,
            ],
            [
                'slug' => 'pramuka-pandega-santri',
                'title' => ['id' => 'Pramuka Santri', 'en' => 'Pesantren Scouts', 'ar' => 'الكشافة الطلابية'],
                'type' => 'ekstrakurikuler',
                'category' => 'kepemimpinan',
                'description' => ['id' => 'Pembinaan kemandirian, kepemimpinan lapangan, dan kepedulian sosial.', 'en' => 'Building self-reliance, field leadership, and social responsibility.', 'ar' => 'بناء الاعتماد على النفس والقيادة الميدانية والمسؤولية الاجتماعية.'],
                'icon' => 'flag',
                'is_featured' => false,
                'order' => 6,
            ],
            [
                'slug' => 'panahan-sunnah-olahraga',
                'title' => ['id' => 'Panahan & Olahraga Prestasi', 'en' => 'Archery & Competitive Sports', 'ar' => 'الرماية والرياضة'],
                'type' => 'ekstrakurikuler',
                'category' => 'olahraga',
                'description' => ['id' => 'Latihan panahan tradisional, futsal, dan bela diri untuk menjaga kesehatan jasmani santri.', 'en' => 'Traditional archery, futsal, and martial arts training for student physical fitness.', 'ar' => 'تدريبات الرماية التقليدية وكرة القدم والفنون القتالية للياقة الطلاب.'],
                'icon' => 'trophy',
                'is_featured' => false,
                'order' => 7,
            ],
        ];

        foreach ($programs as $program) {
            Program::updateOrCreate(['slug' => $program['slug']], $program);
        }

        // 6. Achievements (4 items)
        $achievements = [
            [
                'title' => ['id' => 'Juara 1 Olimpiade Bahasa Arab (OBA)', 'en' => '1st Place Arabic Language Olympiad', 'ar' => 'المركز الأول في أولمبياد اللغة العربية'],
                'student_name' => 'Ahmad Zaki Mubarok',
                'student_class' => 'XII IPA',
                'category' => 'akademik',
                'level' => 'provinsi',
                'rank' => 'Juara 1',
                'year' => 2025,
                'description' => ['id' => 'Meraih peringkat pertama Olimpiade Bahasa Arab tingkat Provinsi Jawa Timur.', 'en' => 'Achieved first place in the East Java Provincial Arabic Language Olympiad.', 'ar' => 'حصل على المركز الأول في أولمبياد اللغة العربية على مستوى مقاطعة جاوة الشرقية.'],
                'is_featured' => true,
            ],
            [
                'title' => ['id' => 'Finalis Karya Tulis Ilmiah Remaja Nasional', 'en' => 'National Youth Scientific Paper Finalist', 'ar' => 'المتأهل للنهائيات في مسابقة البحث العلمي الوطنية'],
                'student_name' => 'Siti Aisyah & Tim Riset',
                'student_class' => 'XI IPA',
                'category' => 'akademik',
                'level' => 'nasional',
                'rank' => 'Finalis Nasional',
                'year' => 2025,
                'description' => ['id' => 'Penelitian tentang metode hisab awal bulan qamariyah berbasis aplikasi sederhana.', 'en' => 'Research on lunar month calculation methods using a lightweight application.', 'ar' => 'بحث حول طرق حساب بداية الأشهر القمرية باستخدام تطبيق بسيط.'],
                'is_featured' => true,
            ],
            [
                'title' => ['id' => 'Juara 2 Musabaqah Qiraatil Kutub (MQK)', 'en' => '2nd Place Classical Islamic Text Competition', 'ar' => 'المركز الثاني في مسابقة قراءة الكتب التراثية'],
                'student_name' => 'Moh. Ridwan',
                'student_class' => 'XII Agama',
                'category' => 'akademik',
                'level' => 'kabupaten',
                'rank' => 'Juara 2',
                'year' => 2025,
                'description' => ['id' => 'Kompetisi membaca dan memahami kitab kuning tingkat Kabupaten Pamekasan.', 'en' => 'Pamekasan Regency classical Islamic text reading and comprehension competition.', 'ar' => 'مسابقة قراءة وفهم الكتب التراثية على مستوى محافظة باميكاسان.'],
                'is_featured' => true,
            ],
            [
                'title' => ['id' => 'Juara 1 Panahan Tradisional Pelajar', 'en' => '1st Place Student Traditional Archery', 'ar' => 'المركز الأول في الرماية التقليدية للطلاب'],
                'student_name' => 'Lukman Hakim',
                'student_class' => 'XI IPS',
                'category' => 'non_akademik',
                'level' => 'kabupaten',
                'rank' => 'Juara 1',
                'year' => 2026,
                'description' => ['id' => 'Meraih medali emas kategori panahan tradisional tingkat pelajar se-Madura.', 'en' => 'Won gold medal in the Madura-wide student traditional archery category.', 'ar' => 'حصل على الميدالية الذهبية في فئة الرماية التقليدية للطلاب على مستوى مادورا.'],
                'is_featured' => true,
            ],
        ];

        foreach ($achievements as $achievement) {
            Achievement::updateOrCreate(
                ['student_name' => $achievement['student_name'], 'year' => $achievement['year']],
                $achievement
            );
        }

        // 7. Article Categories (4) & Articles (4)
        $categoriesData = [
            ['slug' => 'berita-kegiatan', 'name' => ['id' => 'Berita Kegiatan', 'en' => 'School Activities', 'ar' => 'أخبار الأنشطة']],
            ['slug' => 'kepesantrenan', 'name' => ['id' => 'Kepesantrenan', 'en' => 'Pesantren Life', 'ar' => 'حياة المعهد']],
            ['slug' => 'riset-karya-ilmiah', 'name' => ['id' => 'Riset & Karya Ilmiah', 'en' => 'Research & Papers', 'ar' => 'الأبحاث العلمية']],
            ['slug' => 'pengumuman', 'name' => ['id' => 'Pengumuman', 'en' => 'Announcements', 'ar' => 'الإعلانات']],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = ArticleCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $articles = [
            [
                'slug' => 'sidang-makalah-akhir-tahun-angkatan-2026',
                'article_category_id' => $categories['riset-karya-ilmiah']->id,
                'title' => [
                    'id' => 'Siswa Kelas XII Sukses Jalani Sidang Makalah Akhir Tahun 2026',
                    'en' => 'Grade XII Students Successfully Complete 2026 Final-Year Paper Defense',
                    'ar' => 'طلاب الصف الثاني عشر ينهون بنجاح مناقشة الأبحاث السنوية 2026',
                ],
                'excerpt' => [
                    'id' => 'Sebanyak 85 siswa kelas akhir mempresentasikan hasil riset ilmiah mereka di hadapan dewan penguji.',
                    'en' => '85 final-year students presented their scientific research papers before the examination panel.',
                    'ar' => 'قدم 85 طالباً من السنة النهائية أبحاثهم العلمية أمام لجنة التحكيم.',
                ],
                'content' => [
                    'id' => '<p>Tradisi akademik tahunan SMA Al-Itsbatiyah kembali digelar dengan penuh khidmat. Setiap siswa diwajibkan menyusun karya tulis ilmiah dalam bidang sains, sosial, atau keislaman dan mempertahankannya dalam sidang terbuka.</p>',
                    'en' => '<p>SMA Al-Itsbatiyah\'s annual academic tradition was held with great solemnity. Every student is required to write a scientific paper in science, social studies, or Islamic studies and defend it in an open session.</p>',
                    'ar' => '<p>أقيمت التقاليد الأكاديمية السنوية لمدرسة الإثباتية الثانوية بنجاح باهر، حيث يُلزم كل طالب بكتابة بحث علمي ومناقشته أمام لجنة التحكيم.</p>',
                ],
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'slug' => 'observasi-hilal-ekstrakurikuler-peta-adab',
                'article_category_id' => $categories['berita-kegiatan']->id,
                'title' => [
                    'id' => 'Ekstrakurikuler PETA ADAB Gelar Rukyatul Hilal Bersama Santri',
                    'en' => 'PETA ADAB Club Holds Crescent Moon Observation with Students',
                    'ar' => 'نادي علم الفلك ينظم رصد الهلال بمشاركة الطلاب',
                ],
                'excerpt' => [
                    'id' => 'Kegiatan praktik ilmu falak menggunakan teleskop astronomi di halaman Pondok Pesantren Banyuanyar.',
                    'en' => 'Practical astronomy session using telescopes at Banyuanyar Islamic Boarding School.',
                    'ar' => 'جلسة تطبيقية لعلم الفلك باستخدام التلسكوبات في رحاب معهد بانيوانيار.',
                ],
                'content' => [
                    'id' => '<p>Anggota ekstrakurikuler PETA ADAB mempraktikkan perhitungan hisab kontemporer dan pengamatan langsung menggunakan teleskop terkomputerisasi.</p>',
                    'en' => '<p>Members of PETA ADAB practiced contemporary astronomical calculations and direct observation using computerized telescopes.</p>',
                    'ar' => '<p>مارس أعضاء نادي علم الفلك الحسابات الفلكية المعاصرة والرصد المباشر باستخدام التلسكوبات الحديثة.</p>',
                ],
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'slug' => 'kajian-kitab-kuning-dan-penguatan-adab',
                'article_category_id' => $categories['kepesantrenan']->id,
                'title' => [
                    'id' => 'Sinergi Kajian Kitab Kuning dan Pembentukan Adab Santri',
                    'en' => 'Synergy of Classical Text Studies and Student Character Building',
                    'ar' => 'تكامل دراسة الكتب التراثية وبناء أخلاق الطلاب',
                ],
                'excerpt' => [
                    'id' => 'Membentuk keseimbangan antara kecerdasan intelektual dan kedalaman spiritual di lingkungan pesantren.',
                    'en' => 'Balancing intellectual intelligence and spiritual depth within the pesantren environment.',
                    'ar' => 'تحقيق التوازن بين الذكاء الفكري والعمق الروحي في بيئة المعهد.',
                ],
                'content' => [
                    'id' => '<p>Setiap pagi sebelum pembelajaran formal dimulai, santri mengikuti halaqah kajian kitab adab dan fiqih bersama para asatidz.</p>',
                    'en' => '<p>Every morning before formal classes begin, students attend classical text study circles on ethics and jurisprudence with their teachers.</p>',
                    'ar' => '<p>كل صباح قبل بدء الدروس الرسمية، يشارك الطلاب في حلقات دراسة كتب الأخلاق والفقه مع الأساتذة.</p>',
                ],
                'is_published' => true,
                'published_at' => now()->subDays(9),
            ],
            [
                'slug' => 'penerimaan-peserta-didik-baru-2026-2027',
                'article_category_id' => $categories['pengumuman']->id,
                'title' => [
                    'id' => 'Informasi Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027',
                    'en' => 'New Student Admissions (PPDB) Information for 2026/2027 Academic Year',
                    'ar' => 'معلومات قبول الطلاب الجدد للعام الدراسي 2026/2027',
                ],
                'excerpt' => [
                    'id' => 'Pendaftaran santri baru SMA Al-Itsbatiyah Darul Ulum Banyuanyar telah dibuka secara bertahap.',
                    'en' => 'Registration for new students at SMA Al-Itsbatiyah Darul Ulum Banyuanyar is now open.',
                    'ar' => 'تم فتح باب التسجيل للطلاب الجدد في مدرسة الإثباتية الثانوية دار العلوم بانيوانيار.',
                ],
                'content' => [
                    'id' => '<p>Calon peserta didik baru dapat mendaftar melalui sekretariat Pondok Pesantren Darul Ulum Banyuanyar dengan membawa berkas administrasi yang telah ditentukan.</p>',
                    'en' => '<p>Prospective students can register through the Pondok Pesantren Darul Ulum Banyuanyar secretariat with the required administrative documents.</p>',
                    'ar' => '<p>يمكن للطلاب الجدد التسجيل عبر أمانة معهد دار العلوم بانيوانيار مع إحضار المستندات الإدارية المطلوبة.</p>',
                ],
                'is_published' => true,
                'published_at' => now()->subDays(12),
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(['slug' => $article['slug']], $article);
        }

        // 8. Alumni Tracers (4 featured & approved)
        $alumniList = [
            [
                'full_name' => 'Ahmad Fawaid, Lc.',
                'graduation_year' => 2020,
                'current_status' => 'kuliah',
                'institution_name' => 'Universitas Al-Azhar, Kairo, Mesir',
                'major_or_role' => 'Fakultas Ushuluddin',
                'testimonial' => [
                    'id' => 'Pembiasaan bahasa Arab dan tradisi riset di SMA Al-Itsbatiyah sangat membantu saya beradaptasi di Al-Azhar.',
                    'en' => 'Arabic immersion and research culture at SMA Al-Itsbatiyah greatly helped me adapt at Al-Azhar.',
                    'ar' => 'إن الممارسة اليومية للغة العربية وثقافة البحث العلمي في مدرسة الإثباتية ساعدتني كثيراً في التأقلم بجامعة الأزهر.',
                ],
                'is_featured' => true,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Nurul Hidayah, S.Si.',
                'graduation_year' => 2021,
                'current_status' => 'kuliah',
                'institution_name' => 'Institut Teknologi Sepuluh Nopember (ITS)',
                'major_or_role' => 'Fisika / Astronomi',
                'testimonial' => [
                    'id' => 'Ekstrakurikuler PETA ADAB menumbuhkan kecintaan saya pada sains dan astronomi sejak bangku SMA.',
                    'en' => 'The PETA ADAB club sparked my passion for science and astronomy since high school.',
                    'ar' => 'أيقظ نادي علم الفلك شغفي بالعلوم والفلك منذ المرحلة الثانوية.',
                ],
                'is_featured' => true,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Moh. Khoirul Anam, S.Pd.',
                'graduation_year' => 2019,
                'current_status' => 'bekerja',
                'institution_name' => 'UIN Sunan Ampel Surabaya',
                'major_or_role' => 'Asisten Peneliti & Pendidik',
                'testimonial' => [
                    'id' => 'Sidang makalah akhir tahun melatih mentalitas akademik dan kemampuan menulis ilmiah saya.',
                    'en' => 'The final-year paper defense trained my academic mindset and scientific writing skills.',
                    'ar' => 'دربتني مناقشة البحث السنوي على المنهجية الأكاديمية والكتابة العلمية.',
                ],
                'is_featured' => true,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Zainab Al-Munawwarah',
                'graduation_year' => 2022,
                'current_status' => 'kuliah',
                'institution_name' => 'Universitas Airlangga (UNAIR)',
                'major_or_role' => 'Kesehatan Masyarakat',
                'testimonial' => [
                    'id' => 'Lingkungan pesantren mengajarkan kedisiplinan dan adab yang menjadi bekal utama di dunia kampus.',
                    'en' => 'The pesantren environment taught discipline and noble character that became my foundation in university.',
                    'ar' => 'علمتني بيئة المعهد الانضباط والأخلاق التي أصبحت زادي الأساسي في الجامعة.',
                ],
                'is_featured' => true,
                'is_approved' => true,
            ],
        ];

        foreach ($alumniList as $alumni) {
            AlumniTracer::updateOrCreate(
                ['full_name' => $alumni['full_name'], 'graduation_year' => $alumni['graduation_year']],
                $alumni
            );
        }

        // 9. FAQs (4 items)
        $faqs = [
            [
                'category' => 'ppdb',
                'question' => [
                    'id' => 'Bagaimana alur pendaftaran santri baru di SMA Al-Itsbatiyah?',
                    'en' => 'How is the registration process for new students at SMA Al-Itsbatiyah?',
                    'ar' => 'ما هي إجراءات تسجيل الطلاب الجدد في مدرسة الإثباتية الثانوية؟',
                ],
                'answer' => [
                    'id' => 'Pendaftaran dilakukan terintegrasi dengan Pondok Pesantren Darul Ulum Banyuanyar melalui sekretariat resmi pesantren atau portal informasi sekolah.',
                    'en' => 'Registration is integrated with Pondok Pesantren Darul Ulum Banyuanyar through the official pesantren secretariat or school information portal.',
                    'ar' => 'يتم التسجيل بشكل متكامل مع معهد دار العلوم بانيوانيار عبر الأمانة الرسمية للمعهد أو بوابة المدرسة.',
                ],
                'order' => 1,
                'is_active' => true,
            ],
            [
                'category' => 'kepesantrenan',
                'question' => [
                    'id' => 'Apakah siswa wajib tinggal di asrama pesantren?',
                    'en' => 'Are students required to live in the pesantren dormitory?',
                    'ar' => 'هل يُلزم الطلاب بالإقامة في سكن المعهد؟',
                ],
                'answer' => [
                    'id' => 'Ya, seluruh siswa SMA Al-Itsbatiyah merupakan santri mukim di Pondok Pesantren Darul Ulum Banyuanyar untuk menjaga kesinambungan pembinaan adab dan kurikulum.',
                    'en' => 'Yes, all SMA Al-Itsbatiyah students reside in the Pondok Pesantren Darul Ulum Banyuanyar dormitory to ensure continuous character and curriculum development.',
                    'ar' => 'نعم، يقيم جميع طلاب مدرسة الإثباتية في سكن معهد دار العلوم بانيوانيار لضمان استمرارية التربية والمنهج.',
                ],
                'order' => 2,
                'is_active' => true,
            ],
            [
                'category' => 'akademik',
                'question' => [
                    'id' => 'Apa saja program unggulan yang membedakan SMA Al-Itsbatiyah?',
                    'en' => 'What are the flagship programs that distinguish SMA Al-Itsbatiyah?',
                    'ar' => 'ما هي البرامج المميزة التي تنفرد بها مدرسة الإثباتية؟',
                ],
                'answer' => [
                    'id' => 'Kami memiliki program Sinergi Kurikulum & Kepesantrenan, Sidang Makalah Akhir Tahun sebagai syarat kelulusan, Penguatan Bahasa Arab & Inggris, serta klub Astronomi/Ilmu Falak (PETA ADAB).',
                    'en' => 'We offer Curriculum & Pesantren Synergy, Final-Year Paper Defense as a graduation requirement, Arabic & English Intensive, and the Astronomy/Ilmu Falak club (PETA ADAB).',
                    'ar' => 'لدينا برنامج التكامل بين المنهج الوطني والمعهد، ومناقشة البحث العلمي السنوي كشرط للتخرج، وتعزيز اللغتين العربية والإنجليزية، ونادي علم الفلك.',
                ],
                'order' => 3,
                'is_active' => true,
            ],
            [
                'category' => 'akademik',
                'question' => [
                    'id' => 'Bagaimana peluang studi lanjut bagi lulusan SMA Al-Itsbatiyah?',
                    'en' => 'What are the higher education prospects for SMA Al-Itsbatiyah graduates?',
                    'ar' => 'ما هي فرص مواصلة الدراسة الجامعية لخريجي مدرسة الإثباتية؟',
                ],
                'answer' => [
                    'id' => 'Lulusan kami banyak diterima di perguruan tinggi negeri ternama (ITS, UNAIR, UIN) maupun universitas di Timur Tengah seperti Universitas Al-Azhar Kairo.',
                    'en' => 'Our graduates are widely accepted at leading state universities (ITS, UNAIR, UIN) as well as Middle Eastern universities such as Al-Azhar University Cairo.',
                    'ar' => 'يُقبل خريجونا في أبرز الجامعات الحكومية الإندونيسية وكذلك في جامعات الشرق الأوسط مثل جامعة الأزهر بالقاهرة.',
                ],
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['order' => $faq['order']], $faq);
        }

        $this->assignSeederImages();
    }

    /**
     * Point every seeded record at the real photos stored in storage/app/public/seeders/.
     */
    private function assignSeederImages(): void
    {
        SchoolProfile::where('key', 'identitas')->update(['image' => 'seeders/hero-building.jpg']);
        SchoolProfile::where('key', 'sambutan')->update(['image' => 'seeders/principal.jpg']);
        SchoolProfile::where('key', 'sejarah')->update(['image' => 'seeders/hero-building.jpg']);

        $staffPhotos = [
            1 => 'seeders/principal.jpg',
            2 => 'seeders/staff-male.jpg',
            3 => 'seeders/staff-male.jpg',
            4 => 'seeders/staff-male.jpg',
            5 => 'seeders/staff-male.jpg',
            6 => 'seeders/staff-male.jpg',
            7 => 'seeders/staff-female.jpg',
            8 => 'seeders/staff-female.jpg',
            9 => 'seeders/staff-male.jpg',
            10 => 'seeders/principal.jpg',
            11 => 'seeders/staff-female.jpg',
            12 => 'seeders/staff-male.jpg',
            13 => 'seeders/staff-male.jpg',
            14 => 'seeders/staff-female.jpg',
            15 => 'seeders/staff-male.jpg',
        ];
        foreach ($staffPhotos as $order => $photo) {
            Staff::where('order', $order)->update(['photo' => $photo]);
        }

        $facilityImages = [
            1 => 'seeders/facility-kelas.jpg',
            2 => 'seeders/facility-lab.jpg',
            3 => 'seeders/facility-perpus.jpg',
            4 => 'seeders/program-pesantren.jpg',
            5 => 'seeders/program-makalah.jpg',
            6 => 'seeders/prestasi-olahraga.jpg',
        ];
        foreach ($facilityImages as $order => $image) {
            Facility::where('order', $order)->update(['image' => $image]);
        }

        $programImages = [
            'sinergi-kurikulum-pesantren' => 'seeders/program-pesantren.jpg',
            'sidang-makalah-akhir-tahun' => 'seeders/program-makalah.jpg',
            'penguatan-bahasa-arab-inggris' => 'seeders/artikel-kegiatan.jpg',
            'peta-adab-astronomi-falak' => 'seeders/program-falak.jpg',
            'jurnalistik-literasi-santri' => 'seeders/facility-perpus.jpg',
            'pramuka-pandega-santri' => 'seeders/artikel-kegiatan.jpg',
            'panahan-sunnah-olahraga' => 'seeders/prestasi-olahraga.jpg',
        ];
        foreach ($programImages as $slug => $image) {
            Program::where('slug', $slug)->update(['image' => $image]);
        }

        foreach (Achievement::orderBy('id')->get() as $achievement) {
            $img = $achievement->category === 'non_akademik'
                ? 'seeders/prestasi-olahraga.jpg'
                : 'seeders/prestasi-akademik.jpg';
            $achievement->update(['image' => $img]);
        }

        $articleImages = [
            'sidang-makalah-akhir-tahun-angkatan-2026' => 'seeders/program-makalah.jpg',
            'observasi-hilal-ekstrakurikuler-peta-adab' => 'seeders/program-falak.jpg',
            'kajian-kitab-kuning-dan-penguatan-adab' => 'seeders/program-pesantren.jpg',
            'penerimaan-peserta-didik-baru-2026-2027' => 'seeders/hero-building.jpg',
        ];
        foreach ($articleImages as $slug => $image) {
            Article::where('slug', $slug)->update(['thumbnail' => $image]);
        }

        $alumniPhotos = [
            'Ahmad Fawaid, Lc.' => 'seeders/alumni-male.jpg',
            'Nurul Hidayah, S.Si.' => 'seeders/alumni-female.jpg',
            'Moh. Khoirul Anam, S.Pd.' => 'seeders/alumni-male.jpg',
            'Zainab Al-Munawwarah' => 'seeders/alumni-female.jpg',
        ];
        foreach ($alumniPhotos as $name => $photo) {
            AlumniTracer::where('full_name', $name)->update(['photo' => $photo]);
        }

        // 13. Artikel Tambahan dengan Ilustrasi Kustom
        $risetCat = ArticleCategory::where('slug', 'riset-karya-ilmiah')->first() ?? ArticleCategory::first();
        Article::updateOrCreate(
            ['slug' => 'integrasi-literasi-digital-dan-kajian-kitab-kuning'],
            [
                'article_category_id' => $risetCat?->id,
                'title' => [
                    'id' => 'Integrasi Literasi Digital dan Kajian Kitab Kuning di SMA Al-Itsbatiyah',
                    'en' => 'Integrating Digital Literacy and Classical Kitab Studies at SMA Al-Itsbatiyah',
                    'ar' => 'تكامل الثقافة الرقمية ودراسة الكتب التراثية في مدرسة الإثباتية الثانوية',
                ],
                'excerpt' => [
                    'id' => 'Siswa SMA Al-Itsbatiyah Darul Ulum Banyuanyar memadukan metode bahtsul masail klasik dengan riset digital berbasis literatur ilmiah.',
                    'en' => 'Students at SMA Al-Itsbatiyah Darul Ulum Banyuanyar combine classical bahtsul masail methods with digital academic literature research.',
                    'ar' => 'يدمج طلاب مدرسة الإثباتية الثانوية دار العلوم بانيوانيار بين منهجية بحث المسائل التراثية والبحث العلمي الرقمي الحديث.',
                ],
                'content' => [
                    'id' => '<p>Di tengah pesatnya perkembangan teknologi informasi, SMA Al-Itsbatiyah Darul Ulum Banyuanyar terus berinovasi dalam menyatukan tradisi keilmuan pesantren dengan kecakapan literasi digital abad ke-21.</p><p>Melalui program bimbingan riset dan kajian literatur terpadu, para siswa dilatih untuk menelaah referensi kitab kuning klasik secara mendalam sekaligus memverifikasi data dan menyusun karya tulis ilmiah menggunakan perangkat digital secara bertanggung jawab.</p><h2>Menjaga Sanad Keilmuan di Era Informasi</h2><p>Kepala program akademik menekankan bahwa penguasaan teknologi bukanlah pengganti adab menuntut ilmu, melainkan sarana untuk memperluas kebermanfaatan karya santri. Siswa didorong menghasilkan artikel populer, makalah ilmiah, serta infografis edukatif yang bersumber dari rujukan otoritatif.</p><blockquote><p>Teknologi adalah alat, sedangkan adab dan ketelitian sanad keilmuan tetap menjadi kompas utama setiap santri dalam berkarya.</p></blockquote><p>Dengan pendekatan ini, lulusan diharapkan tidak hanya cakap membaca khazanah klasik, tetapi juga siap bersaing di perguruan tinggi dan ruang publik digital dengan argumen yang jernih serta berkarakter pesantren.</p>',
                    'en' => '<p>Amid rapid advancements in information technology, SMA Al-Itsbatiyah Darul Ulum Banyuanyar continues to innovate by uniting pesantren scholarly traditions with 21st-century digital literacy skills.</p><p>Through integrated research mentoring and literature study programs, students are trained to examine classical Islamic texts in depth while verifying data and composing academic papers using digital tools responsibly.</p><h2>Preserving Scholarly Traditions in the Digital Age</h2><p>Academic coordinators emphasize that mastering technology does not replace noble learning etiquette, but rather serves as a medium to broaden the impact of students’ scholarship.</p><blockquote><p>Technology is a tool, while noble character and scholarly rigor remain the primary compass for every student.</p></blockquote>',
                    'ar' => '<p>في ظل التطور المتسارع لتكنولوجيا المعلومات، تواصل مدرسة الإثباتية الثانوية دار العلوم بانيوانيار ابتكارها في الجمع بين التقاليد العلمية المعهدية ومهارات الثقافة الرقمية الحديثة.</p><p>من خلال برامج الإرشاد البحثي ودراسة المصادر التراثية، يتدرب الطلاب على قراءة الكتب الكلاسيكية بعمق مع توظيف الأدوات الرقمية في البحث العلمي وإعداد الأوراق الأكاديمية بمسؤولية.</p>',
                ],
                'thumbnail' => 'articles/ilustrasi-literasi-santri.svg',
                'author_name' => 'Redaksi SMAI DUBA',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now(),
            ]
        );

        // 14. Prestasi Tambahan dengan Ilustrasi Kustom
        $extraAchievements = [
            [
                'title' => [
                    'id' => 'Medali Emas Olimpiade Matematika & Ilmu Falak Santri',
                    'en' => 'Gold Medal in Santri Mathematics & Islamic Astronomy Olympiad',
                    'ar' => 'الميدالية الذهبية في أولمبياد الرياضيات وعلم الفلك للطلاب',
                ],
                'student_name' => 'Moh. Syahrul Ramadhan',
                'student_class' => 'XII IPA 1',
                'category' => 'akademik',
                'level' => 'nasional',
                'rank' => 'Juara 1',
                'year' => 2026,
                'description' => [
                    'id' => 'Meraih peringkat pertama pada kompetisi nasional Matematika Terapan dan Hisab Falak antar-SMA/MA berbasis pesantren.',
                    'en' => 'Won first place in the national Applied Mathematics and Islamic Astronomy competition among pesantren high schools.',
                    'ar' => 'حقق المركز الأول في المسابقة الوطنية للرياضيات التطبيقية وعلم الفلك بين المدارس الثانوية المعهدية.',
                ],
                'image' => 'achievements/ilustrasi-olim-matematika.svg',
                'is_featured' => true,
            ],
            [
                'title' => [
                    'id' => 'Juara 1 Lomba Karya Tulis Ilmiah Remaja (LKTI) Nasional',
                    'en' => '1st Place National Youth Scientific Paper Competition',
                    'ar' => 'المركز الأول في المسابقة الوطنية للبحوث العلمية للشباب',
                ],
                'student_name' => 'Siti Fatimatuz Zahro',
                'student_class' => 'XI IPA 2',
                'category' => 'akademik',
                'level' => 'nasional',
                'rank' => 'Juara 1',
                'year' => 2026,
                'description' => [
                    'id' => 'Menyajikan riset inovatif tentang pengelolaan lingkungan pesantren berkelanjutan berbasis ekoteologi.',
                    'en' => 'Presented innovative research on sustainable pesantren environmental management based on ecotheology.',
                    'ar' => 'قدمت بحثاً مبتكراً حول الإدارة البيئية المستدامة في المعاهد الإسلامية.',
                ],
                'image' => 'achievements/ilustrasi-karya-tulis.svg',
                'is_featured' => true,
            ],
            [
                'title' => [
                    'id' => 'Juara 2 Musabaqah Hifdzil Qur’an 10 Juz Tingkat Provinsi',
                    'en' => '2nd Place Provincial 10-Juz Quran Memorization Competition',
                    'ar' => 'المركز الثاني في مسابقة حفظ القرآن الكريم (10 أجزاء) على مستوى المحافظة',
                ],
                'student_name' => 'Ahmad Luthfi Al-Hafidz',
                'student_class' => 'XII Agama',
                'category' => 'non_akademik',
                'level' => 'provinsi',
                'rank' => 'Juara 2',
                'year' => 2025,
                'description' => [
                    'id' => 'Menorehkan prestasi membanggakan pada cabang hafalan Al-Qur’an 10 Juz dengan ketepatan tajwid dan fashahah terbaik.',
                    'en' => 'Achieved an honorable second place in the 10-Juz Quran memorization category with exemplary tajweed and fluency.',
                    'ar' => 'أحرز المركز الثاني في فرع حفظ عشرة أجزاء من القرآن الكريم بإتقان التجويد والفصاحة.',
                ],
                'image' => 'achievements/ilustrasi-tahfidz-quran.svg',
                'is_featured' => true,
            ],
            [
                'title' => [
                    'id' => 'Juara 1 Debat Bahasa Arab & Inggris Tingkat Provinsi Jawa Timur',
                    'en' => '1st Place East Java Provincial Arabic & English Debate',
                    'ar' => 'المركز الأول في مناظرة اللغة العربية والإنجليزية على مستوى محافظة جاوة الشرقية',
                ],
                'student_name' => 'Nayla Wardatul Jannah',
                'student_class' => 'XI Bahasa',
                'category' => 'akademik',
                'level' => 'provinsi',
                'rank' => 'Juara 1',
                'year' => 2026,
                'description' => [
                    'id' => 'Tampil sebagai pembicara terbaik dan membawa tim SMA Al-Itsbatiyah menjuarai kompetisi debat dwibahasa tingkat Jawa Timur.',
                    'en' => 'Named Best Speaker and led the SMA Al-Itsbatiyah team to victory in the East Java bilingual debate championship.',
                    'ar' => 'توجت بلقب أفضل متحدثة وقادت فريق المدرسة للفوز ببطولة المناظرات ثنائية اللغة في جاوة الشرقية.',
                ],
                'image' => 'achievements/ilustrasi-debat-bahasa.svg',
                'is_featured' => false,
            ],
        ];
        foreach ($extraAchievements as $ach) {
            Achievement::updateOrCreate(
                ['student_name' => $ach['student_name'], 'year' => $ach['year']],
                $ach
            );
        }

        // 15. Data Alumni Tambahan (Kuliah S1-S2, Kerja + S1-S3, Wirausaha, Pesantren)
        $extraAlumni = [
            [
                'full_name' => 'Dr. H. Ahmad Muzakki, M.Fil.I.',
                'graduation_year' => 2015,
                'current_status' => 'kerja',
                'education_level' => 'S1, S2, S3',
                'education_institution' => 'UIN Sunan Ampel Surabaya & UIN Sunan Kalijaga Yogyakarta',
                'education_major' => 'Ilmu Aqidah & Filsafat Islam',
                'institution_name' => 'Institut Darul Ulum Banyuanyar (IDB)',
                'major_or_role' => 'Dosen Filsafat',
                'address' => 'Kec. Palengaan, Kab. Pamekasan, Jawa Timur',
                'testimonial' => 'Pondasi keilmuan pesantren di SMA Al-Itsbatiyah menjadi bekal utama menempuh jenjang S1 hingga S3 dan mengabdi sebagai dosen di IDB.',
                'photo' => 'seeders/alumni-male.jpg',
                'is_featured' => true,
                'is_approved' => true,
            ],
            [
                'full_name' => 'M. Fikri Haikal, S.Kom.',
                'graduation_year' => 2020,
                'current_status' => 'kerja',
                'education_level' => 'S1',
                'education_institution' => 'Institut Teknologi Sepuluh Nopember (ITS)',
                'education_major' => 'Teknik Informatika',
                'institution_name' => 'PT Telkom Indonesia, Surabaya',
                'major_or_role' => 'Backend Software Engineer',
                'address' => 'Kec. Gubeng, Kota Surabaya, Jawa Timur',
                'testimonial' => 'Disiplin belajar di pesantren dan kelas teknologi SMA Al-Itsbatiyah menjadi modal kuat saat berkarier di industri IT.',
                'photo' => 'seeders/alumni-male.jpg',
                'is_featured' => true,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Aisyah Humaira, M.Pd.',
                'graduation_year' => 2018,
                'current_status' => 'kerja',
                'education_level' => 'S2',
                'education_institution' => 'UIN Maulana Malik Ibrahim Malang',
                'education_major' => 'Pendidikan Agama Islam',
                'institution_name' => 'UIN Sunan Ampel Surabaya',
                'major_or_role' => 'Dosen & Peneliti Pendidikan Islam',
                'address' => 'Kec. Wonocolo, Kota Surabaya, Jawa Timur',
                'testimonial' => 'Tradisi literasi kitab dan riset ilmiah sejak SMA membentuk kebiasaan akademik hingga jenjang magister.',
                'photo' => 'seeders/alumni-female.jpg',
                'is_featured' => true,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Dewi Sartika Rahmawati, M.Ak.',
                'graduation_year' => 2017,
                'current_status' => 'kerja',
                'education_level' => 'S2',
                'education_institution' => 'Universitas Indonesia & UIN Syarif Hidayatullah',
                'education_major' => 'Akuntansi Syariah',
                'institution_name' => 'Bank Syariah Indonesia (BSI), Jakarta',
                'major_or_role' => 'Senior Sharia Risk Analyst',
                'address' => 'Kec. Tebet, Jakarta Selatan, DKI Jakarta',
                'testimonial' => 'Nilai amanah dan integritas yang ditanamkan di SMA Al-Itsbatiyah menjadi pegangan utama dalam karier perbankan syariah.',
                'photo' => 'seeders/alumni-female.jpg',
                'is_featured' => true,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Ahmad Fauzan, S.T.',
                'graduation_year' => 2019,
                'current_status' => 'kerja',
                'education_level' => 'S1',
                'education_institution' => 'Institut Teknologi Sepuluh Nopember (ITS)',
                'education_major' => 'Teknik Kimia',
                'institution_name' => 'PT Semen Indonesia (Persero) Tbk, Gresik',
                'major_or_role' => 'Process & Quality Engineer',
                'address' => 'Kec. Kebomas, Kab. Gresik, Jawa Timur',
                'testimonial' => 'Bekal ilmu eksakta dan ketekunan selama mondok sangat membantu saat kuliah teknik hingga masuk dunia industri.',
                'photo' => 'seeders/alumni-male.jpg',
                'is_featured' => false,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Ubaidillah Hakim, S.H.',
                'graduation_year' => 2020,
                'current_status' => 'kerja',
                'education_level' => 'S1',
                'education_institution' => 'Universitas Airlangga, Surabaya',
                'education_major' => 'Ilmu Hukum',
                'institution_name' => 'Kantor Hukum & Konsultan Syariah Surabaya',
                'major_or_role' => 'Advokat & Konsultan Hukum Bisnis',
                'address' => 'Kec. Gayungan, Kota Surabaya, Jawa Timur',
                'testimonial' => 'Kebiasaan berdiskusi dan bahtsul masail di pesantren melatih ketajaman logika hukum hingga praktik profesi.',
                'photo' => 'seeders/alumni-male.jpg',
                'is_featured' => false,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Siti Marwah, S.Farm.',
                'graduation_year' => 2020,
                'current_status' => 'kerja',
                'education_level' => 'S1',
                'education_institution' => 'Universitas Airlangga, Surabaya',
                'education_major' => 'Farmasi Klinis',
                'institution_name' => 'RSUD dr. H. Slamet Martodirdjo Pamekasan',
                'major_or_role' => 'Staf Farmasi Klinis',
                'address' => 'Kec. Kota Pamekasan, Kab. Pamekasan, Jawa Timur',
                'testimonial' => 'Ilmu sains dan etika pelayanan yang ditanamkan guru sangat berarti dalam profesi kesehatan.',
                'photo' => 'seeders/alumni-female.jpg',
                'is_featured' => false,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Rizky Maulana',
                'graduation_year' => 2023,
                'current_status' => 'kuliah',
                'education_level' => 'S1',
                'institution_name' => 'Institut Teknologi Sepuluh Nopember (ITS)',
                'major_or_role' => 'Teknik Informatika',
                'address' => 'Kec. Sukolilo, Kota Surabaya, Jawa Timur',
                'testimonial' => 'Pembinaan olimpiade sains dan bahasa di SMAI DUBA memacu kepercayaan diri menembus kampus teknik terbaik.',
                'photo' => 'seeders/alumni-male.jpg',
                'is_featured' => false,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Ustadzah Nafisah Azzahra, S.Ag.',
                'graduation_year' => 2019,
                'current_status' => 'kuliah',
                'education_level' => 'S2',
                'institution_name' => 'UIN Maulana Malik Ibrahim Malang',
                'major_or_role' => 'Magister Pendidikan Bahasa Arab',
                'address' => 'Kec. Lowokwaru, Kota Malang, Jawa Timur',
                'testimonial' => 'Pembiasaan percakapan bahasa Arab di lingkungan pesantren memudahkan saya melanjutkan studi S2 Bahasa Arab.',
                'photo' => 'seeders/alumni-female.jpg',
                'is_featured' => false,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Abdul Aziz Al-Faruq',
                'graduation_year' => 2024,
                'current_status' => 'kuliah',
                'education_level' => 'S1',
                'institution_name' => 'Universitas Brawijaya, Malang',
                'major_or_role' => 'Ekonomi Islam',
                'address' => 'Kec. Klojen, Kota Malang, Jawa Timur',
                'testimonial' => 'Perpaduan kurikulum nasional dan ekonomi syariah memberi wawasan luas sejak bangku SMA.',
                'photo' => 'seeders/alumni-male.jpg',
                'is_featured' => false,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Farhan Abdillah',
                'graduation_year' => 2022,
                'current_status' => 'kerja',
                'education_level' => null,
                'institution_name' => 'Banyuanyar Network & Media',
                'major_or_role' => 'Teknisi Jaringan & Multimedia',
                'address' => 'Kec. Palengaan, Kab. Pamekasan, Jawa Timur',
                'testimonial' => 'Keterampilan praktik lapangan di sekolah membuat saya langsung siap bekerja dan mengabdi di bidang teknologi.',
                'photo' => 'seeders/alumni-male.jpg',
                'is_featured' => false,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Hilya Kamila, S.E.',
                'graduation_year' => 2019,
                'current_status' => 'wirausaha',
                'education_level' => 'S1',
                'education_institution' => 'Universitas Brawijaya, Malang',
                'education_major' => 'Ekonomi & Bisnis',
                'institution_name' => 'Kamila Modest Wear',
                'major_or_role' => 'Founder & Creative Director',
                'address' => 'Kec. Pademawu, Kab. Pamekasan, Jawa Timur',
                'testimonial' => 'Kemandirian santri melatih mental wirausaha dan manajemen tim sejak usia muda.',
                'photo' => 'seeders/alumni-female.jpg',
                'is_featured' => false,
                'is_approved' => true,
            ],
            [
                'full_name' => 'M. Iqbal Maulana',
                'graduation_year' => 2021,
                'current_status' => 'wirausaha',
                'education_level' => null,
                'institution_name' => 'Barokah Agro Hidroponik Madura',
                'major_or_role' => 'Pemilik Usaha Agribisnis',
                'address' => 'Kec. Proppo, Kab. Pamekasan, Jawa Timur',
                'testimonial' => 'Nilai kejujuran dan amanah dari pesantren menjadi pondasi utama dalam membangun usaha.',
                'photo' => 'seeders/alumni-male.jpg',
                'is_featured' => false,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Zaidan Al-Mubarok',
                'graduation_year' => 2023,
                'current_status' => 'pesantren',
                'education_level' => 'S1',
                'institution_name' => 'Ma’had Aly Darul Ulum Banyuanyar',
                'major_or_role' => 'Mahasantri Fiqih & Ushul Fiqih',
                'address' => 'Kec. Palengaan, Kab. Pamekasan, Jawa Timur',
                'testimonial' => 'Kajian kitab kuning di SMA Al-Itsbatiyah memantapkan langkah saya mendalami tafaqquh fiddin.',
                'photo' => 'seeders/alumni-male.jpg',
                'is_featured' => false,
                'is_approved' => true,
            ],
            [
                'full_name' => 'Lailatul Qadriyah, M.Si.',
                'graduation_year' => 2017,
                'current_status' => 'kerja',
                'education_level' => 'S2',
                'education_institution' => 'Universitas Airlangga, Surabaya',
                'education_major' => 'Bioteknologi',
                'institution_name' => 'Universitas Airlangga, Surabaya',
                'major_or_role' => 'Peneliti Bioteknologi',
                'address' => 'Kec. Mulyorejo, Kota Surabaya, Jawa Timur',
                'testimonial' => 'Semangat riset dan karya tulis ilmiah akhir tahun di SMAI DUBA mengantarkan saya hingga jenjang S2.',
                'photo' => 'seeders/alumni-female.jpg',
                'is_featured' => true,
                'is_approved' => true,
            ],
        ];
        foreach ($extraAlumni as $al) {
            AlumniTracer::updateOrCreate(
                ['full_name' => $al['full_name'], 'graduation_year' => $al['graduation_year']],
                $al
            );
        }
    }
}
