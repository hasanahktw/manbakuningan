<!DOCTYPE html>
<html lang="id">
<head>
    <?php foreach($data_profil as $res){ ?> <?php } ?>
    <?php foreach($data_profilppdb as $profilppdb){ ?> <?php } ?>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>PPDB Online <?php echo $res->nama_lembaga ?></title>
    <link rel="icon" href="<?php echo base_url() ?>upload/<?php echo $res->logo; ?>" type="image/x-icon" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3d5ee1',
                        success: '#2ec4b6',
                        warning: '#ff9f1c',
                        secondary: '#f1f5f9',
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        html, body {
            overflow-x: hidden;
            width: 100%;
        }
        body { font-family: 'Outfit', sans-serif; }
        .text-gradient {
            background: linear-gradient(90deg, #3d5ee1 0%, #113B9C 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        /* Custom scroll behavior */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="bg-white text-slate-800 font-sans">

    <!-- Top Bar -->
    <div class="bg-primary py-2.5 px-4 sm:px-6 lg:px-8 hidden lg:block">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-6 text-white/90 text-xs">
                <span class="flex items-center gap-2">
                    <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                    <?php echo $res->notelp ?>
                </span>
                <span class="flex items-center gap-2">
                    <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                    <?php echo $res->email ?>
                </span>
            </div>
            <div class="flex items-center gap-2 text-white font-bold text-[10px] uppercase tracking-wider">
                <i data-lucide="info" class="w-3.5 h-3.5 text-white/60"></i>
                Portal Penerimaan Peserta Didik Baru
            </div>
        </div>
    </div>

    <!-- Main Header / Sticky Nav -->
    <header class="sticky top-0 left-0 w-full bg-white/90 backdrop-blur-md z-40 border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo Section -->
                <div class="flex items-center gap-3">
                    <a href="<?php echo base_url() ?>" class="flex items-center gap-2 group">
                        <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center group-hover:rotate-6 transition-transform shadow-inner shadow-primary/5">
                            <img src="<?php echo base_url() ?>upload/<?php echo $res->logo; ?>" alt="Logo" class="w-8 h-8 object-contain">
                        </div>
                        <div class="flex flex-col">
                            <span class="text-lg font-black tracking-tight text-slate-900 leading-none">PPDB ONLINE</span>
                            <span class="text-[9px] font-bold text-primary tracking-[0.15em] uppercase mt-1">Smart System</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden lg:flex items-center gap-8">
                    <a href="<?php echo base_url() ?>" class="text-sm font-bold text-slate-600 hover:text-primary transition-colors">Beranda</a>
                    <a href="ppdb#portfolio" class="text-sm font-bold text-slate-600 hover:text-primary transition-colors">Tentang Sekolah</a>
                    <a href="ppdb#about" class="text-sm font-bold text-slate-600 hover:text-primary transition-colors">Informasi</a>
                    <a href="ppdb#prosedur" class="text-sm font-bold text-slate-600 hover:text-primary transition-colors">Prosedur</a>
                    <a href="ppdb#contact" class="text-sm font-bold text-slate-600 hover:text-primary transition-colors">Kontak</a>
                </nav>

                <!-- Actions / Button -->
                <div class="hidden lg:flex items-center gap-3">
                    <a href="<?php echo base_url() ?>logcs" class="px-6 py-3 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl shadow-md transition-all flex items-center gap-2">
                        <i data-lucide="user-check" class="w-4 h-4"></i>
                        Login Calon Siswa
                    </a>
                </div>

                <!-- Mobile Menu Toggle -->
                <div class="lg:hidden">
                    <button id="mobile-menu-toggle" class="p-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 transition-colors">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative bg-white pt-16 pb-24 overflow-hidden">
        <!-- Background graphics -->
        <div class="absolute top-40 -left-20 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>
        <div class="absolute top-20 right-0 w-96 h-96 bg-primary/10 rounded-full blur-3xl opacity-50"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                
                <!-- Left Content -->
                <div class="flex-1 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-primary/5 rounded-full mb-6">
                        <i data-lucide="sparkles" class="w-4 h-4 text-primary"></i>
                        <span class="text-xs font-bold text-primary tracking-wider uppercase">Penerimaan Siswa Baru</span>
                    </div>
                    
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black leading-tight mb-8">
                        Portal <span class="text-gradient">PPDB Online</span> <span class="text-slate-900 leading-normal block text-3xl sm:text-4xl lg:text-5xl mt-2"><?php echo $res->nama_lembaga ?></span>
                    </h1>
                    
                    <p class="text-base text-slate-500 mb-10 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Selamat datang di media pendaftaran dan informasi Penerimaan Peserta Didik Baru (PPDB) Tahun Pelajaran <?php echo date('Y') ?>/<?php echo date('Y')+1 ?>. Silakan ikuti prosedur pendaftaran dan unduh panduan di bawah ini.
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start mb-12">
                        <a href="files/037e6b30e368f296ed269ccbce6b8bd0.pdf" target="_blank" class="w-full sm:w-auto px-8 py-4 bg-warning text-slate-900 font-extrabold rounded-xl shadow-lg shadow-warning/20 hover:scale-105 transition-all flex items-center justify-center gap-2">
                            <i data-lucide="file-text" class="w-5 h-5"></i>
                            Download Panduan PPDB
                        </a>
                        <a href="<?php echo base_url() ?>logcs" class="w-full sm:w-auto px-8 py-4 bg-slate-950 text-white font-bold rounded-xl border border-slate-900 hover:bg-slate-900 transition-all flex items-center justify-center gap-2">
                            <i data-lucide="log-in" class="w-5 h-5"></i>
                            Masuk Calon Siswa
                        </a>
                    </div>

                    <!-- Dynamic Registration Tracks / Cards Grid -->
                    <div>
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 text-center lg:text-left">Jalur Pendaftaran Tersedia:</h4>
                        <div class="flex flex-wrap gap-4 justify-center lg:justify-start">
                            <?php foreach($data_jalurppdb as $jalurppdb){ ?>
                                <a href="<?php echo base_url() ?>ppdb/pmpa" class="flex items-center gap-4 p-5 bg-white border border-slate-100 hover:border-primary hover:shadow-xl rounded-2xl transition-all group relative overflow-hidden w-full sm:w-[320px]">
                                    <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-colors shrink-0">
                                        <i data-lucide="clipboard-list" class="w-6 h-6"></i>
                                    </div>
                                    <div class="flex flex-col text-left">
                                        <span class="text-[9px] font-black text-primary uppercase tracking-widest"><?php echo $jalurppdb->kode_jalur ?></span>
                                        <span class="text-sm font-extrabold text-slate-800 line-clamp-1"><?php echo $jalurppdb->nama_jalur ?></span>
                                        <span class="text-[11px] text-slate-500 font-medium mt-0.5">Buka Form Pendaftaran</span>
                                    </div>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                
                <!-- Right Content (Logo Grid / Graphics) -->
                <div class="flex-1 relative hidden lg:block text-center">
                    <div class="relative inline-block">
                        <div class="absolute inset-0 bg-gradient-to-r from-primary/10 to-primary/5 rounded-full blur-3xl opacity-60 scale-125"></div>
                        <div class="w-80 h-80 bg-slate-50 rounded-[3rem] border border-slate-100 flex items-center justify-center p-12 shadow-2xl relative z-10 group hover:rotate-2 transition-transform duration-500">
                            <img src="<?php echo base_url() ?>upload/<?php echo $res->logo; ?>" alt="Logo Sekolah" class="w-full h-full object-contain filter drop-shadow-lg">
                        </div>
                        
                        <!-- Floating items decoration -->
                        <div class="absolute -top-6 -right-6 bg-white p-4 rounded-2xl shadow-xl border border-slate-50 flex items-center gap-2.5 animate-bounce" style="animation-duration: 4s;">
                            <span class="w-3.5 h-3.5 bg-success rounded-full flex items-center justify-center"><i data-lucide="check" class="w-2.5 h-2.5 text-white"></i></span>
                            <span class="text-xs font-bold text-slate-800">Verifikasi Berkas</span>
                        </div>
                        <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-2xl shadow-xl border border-slate-50 flex items-center gap-2.5 animate-bounce" style="animation-duration: 5s; animation-delay: 1.5s;">
                            <span class="w-3.5 h-3.5 bg-primary rounded-full flex items-center justify-center"><i data-lucide="edit-3" class="w-2.5 h-2.5 text-white"></i></span>
                            <span class="text-xs font-bold text-slate-800">Ujian Tulis</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Tentang Sekolah Section -->
    <section id="portfolio" class="py-24 bg-slate-50 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/5 rounded-lg mb-4">
                    <span class="text-xs font-bold text-primary uppercase tracking-wider">Institution Profile</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Tentang Sekolah</h2>
                <div class="w-16 h-1 bg-primary mx-auto rounded-full"></div>
            </div>

            <div class="max-w-4xl mx-auto bg-white rounded-[2rem] sm:rounded-[2.5rem] p-6 sm:p-8 md:p-12 shadow-sm border border-slate-100 flex flex-col md:flex-row items-center gap-8 md:gap-12">
                <div class="w-28 h-28 sm:w-36 sm:h-36 bg-slate-50 rounded-2xl flex items-center justify-center p-4 sm:p-6 border border-slate-100 shrink-0">
                    <img src="<?php echo base_url() ?>upload/<?php echo $res->logo; ?>" alt="Logo" class="w-full h-full object-contain filter drop-shadow-md">
                </div>
                <div class="flex-1 text-center md:text-left">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4"><?php echo $res->nama_lembaga ?></h3>
                    <p class="text-slate-500 text-sm leading-relaxed mb-6">
                        Merupakan lembaga pendidikan yang terakreditasi, berdedikasi tinggi untuk memberikan ekosistem pendidikan cerdas digital demi mencetak generasi emas masa depan yang unggul, berakhlak mulia, dan inovatif.
                    </p>
                    <a href="<?php echo $res->alamatwebsite ?>" target="_blank" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white text-xs font-bold rounded-xl shadow-md shadow-primary/10 hover:bg-primary/95 transition-all">
                        <i data-lucide="globe" class="w-4 h-4"></i>
                        Kunjungi Website Sekolah
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Informasi Section -->
    <section id="about" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/5 rounded-lg mb-4">
                    <span class="text-xs font-bold text-primary uppercase tracking-wider">Requirements & News</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Informasi PPDB Online</h2>
                <div class="w-16 h-1 bg-primary mx-auto rounded-full"></div>
            </div>

            <div class="max-w-4xl mx-auto bg-slate-50 rounded-[2rem] sm:rounded-[2.5rem] p-6 sm:p-8 md:p-12 border border-slate-100 shadow-inner relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-primary/5 rounded-full blur-2xl"></div>
                
                <div class="relative z-10 text-center md:text-left">
                    <div class="flex items-center gap-3 justify-center md:justify-start mb-6">
                        <span class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary"><i data-lucide="info" class="w-5 h-5"></i></span>
                        <span class="text-base font-extrabold text-slate-900">Pemberitahuan Resmi</span>
                    </div>
                    <div class="text-slate-600 text-sm leading-relaxed space-y-4 text-left md:text-justify font-medium">
                        <?php echo $profilppdb->informasi ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Prosedur Section -->
    <section id="prosedur" class="py-24 bg-slate-50 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/5 rounded-lg mb-4">
                    <span class="text-xs font-bold text-primary uppercase tracking-wider">Registration Steps</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Prosedur & Alur Pendaftaran</h2>
                <div class="w-16 h-1 bg-primary mx-auto rounded-full"></div>
            </div>

            <!-- Flow Visual Diagram Banner (from original) -->
            <div class="max-w-4xl mx-auto bg-white rounded-3xl p-6 border border-slate-100 shadow-sm mb-16 text-center">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-primary/5 rounded-lg mb-6">
                    <i data-lucide="map" class="w-3.5 h-3.5 text-primary"></i>
                    <span class="text-xs font-bold text-primary uppercase">Bagan Alur Prosedur</span>
                </div>
                <div class="rounded-2xl overflow-hidden border border-slate-50 shadow-inner flex justify-center bg-slate-50/50 p-4">
                    <img src="img/alur_ppdb_online_new.jpg" alt="Alur Prosedur PPDB" class="max-w-full h-auto rounded-xl drop-shadow-md">
                </div>
            </div>

            <!-- Detailed Explanation Grid -->
            <div class="max-w-4xl mx-auto">
                <h3 class="text-lg font-black text-slate-800 text-center mb-8 uppercase tracking-wider">Penjelasan Detil Prosedur</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="flex gap-4 p-5 bg-white rounded-2xl border border-slate-100 hover:shadow-md transition-all">
                        <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center font-extrabold text-primary shrink-0">1</div>
                        <p class="text-xs font-semibold text-slate-600 leading-relaxed">
                            Calon Siswa mendaftarkan diri secara mandiri melalui tombol <b class="text-slate-800">Pendaftaran PPDB Online</b> di halaman web resmi.
                        </p>
                    </div>

                    <div class="flex gap-4 p-5 bg-white rounded-2xl border border-slate-100 hover:shadow-md transition-all">
                        <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center font-extrabold text-primary shrink-0">2</div>
                        <p class="text-xs font-semibold text-slate-600 leading-relaxed">
                            Setelah berhasil mendaftar, lakukan <b class="text-slate-800">Print Out Bukti Pendaftaran</b> dan persiapkan kelengkapan berkas fisik yang diminta.
                        </p>
                    </div>

                    <div class="flex gap-4 p-5 bg-white rounded-2xl border border-slate-100 hover:shadow-md transition-all">
                        <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center font-extrabold text-primary shrink-0">3</div>
                        <p class="text-xs font-semibold text-slate-600 leading-relaxed">
                            Calon siswa datang langsung ke <b class="text-slate-800"><?php echo $res->nama_lembaga ?></b> untuk menyerahkan berkas dan bukti pendaftaran.
                        </p>
                    </div>

                    <div class="flex gap-4 p-5 bg-white rounded-2xl border border-slate-100 hover:shadow-md transition-all">
                        <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center font-extrabold text-primary shrink-0">4</div>
                        <p class="text-xs font-semibold text-slate-600 leading-relaxed">
                            Panitia pelaksana PPDB akan melakukan <b class="text-slate-800">Verifikasi dan Validasi Kelengkapan Berkas Pendaftaran</b> Anda secara digital.
                        </p>
                    </div>

                    <div class="flex gap-4 p-5 bg-white rounded-2xl border border-slate-100 hover:shadow-md transition-all">
                        <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center font-extrabold text-primary shrink-0">5</div>
                        <p class="text-xs font-semibold text-slate-600 leading-relaxed">
                            Calon Siswa menerima tanda terima fisik resmi berupa <b class="text-slate-800">Tanda Bukti Verifikasi Berkas</b> dari Panitia.
                        </p>
                    </div>

                    <div class="flex gap-4 p-5 bg-white rounded-2xl border border-slate-100 hover:shadow-md transition-all">
                        <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center font-extrabold text-primary shrink-0">6</div>
                        <p class="text-xs font-semibold text-slate-600 leading-relaxed">
                            Calon Siswa melakukan <b class="text-slate-800">Pengambilan Nomor Test Ujian</b> serta pengecekan ruang lokasi pelaksanaan tes tertulis.
                        </p>
                    </div>

                    <div class="flex gap-4 p-5 bg-white rounded-2xl border border-slate-100 hover:shadow-md transition-all col-span-1 md:col-span-2">
                        <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center font-extrabold text-primary shrink-0">7</div>
                        <p class="text-xs font-semibold text-slate-600 leading-relaxed">
                            Calon Siswa wajib mengikuti <b class="text-slate-800">Tes Ujian Tertulis Potensi Akademik</b> sesuai dengan jadwal dan lokasi ruang yang telah ditetapkan.
                        </p>
                    </div>

                    <div class="flex gap-4 p-5 bg-white rounded-2xl border border-slate-100 hover:shadow-md transition-all col-span-1 md:col-span-2">
                        <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center font-extrabold text-primary shrink-0">8</div>
                        <p class="text-xs font-semibold text-slate-600 leading-relaxed">
                            Pengumuman kelulusan dapat dipantau di web ini. Masukkan <b class="text-slate-800">Nomor Pendaftaran</b> dan gunakan <b class="text-slate-800">NISN</b> Anda sebagai kata sandi (*password*).
                        </p>
                    </div>

                    <div class="flex gap-4 p-5 bg-white rounded-2xl border border-slate-100 hover:shadow-md transition-all col-span-1 md:col-span-2 bg-emerald-50/50 border-emerald-100">
                        <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center font-extrabold text-emerald-600 shrink-0">9</div>
                        <p class="text-xs font-semibold text-emerald-800 leading-relaxed">
                            Apabila calon siswa dinyatakan <b class="text-emerald-950 font-black">LULUS SELEKSI</b>, wajib segera datang ke sekolah untuk melakukan <b class="text-emerald-950 font-black">Registrasi / Daftar Ulang Administratif</b>.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Contact & Map Section -->
    <section id="contact" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/5 rounded-lg mb-4">
                    <span class="text-xs font-bold text-primary uppercase tracking-wider">Get in Touch</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Kontak & Lokasi Kami</h2>
                <div class="w-16 h-1 bg-primary mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 max-w-6xl mx-auto items-center">
                
                <!-- Contact Card -->
                <div class="bg-slate-50 rounded-[2rem] sm:rounded-[2.5rem] p-6 sm:p-8 md:p-10 border border-slate-100 shadow-inner h-full flex flex-col justify-center">
                    <h3 class="text-xl font-bold text-slate-900 mb-6">Sekretariat Panitia</h3>
                    
                    <div class="space-y-6">
                        <div class="flex gap-4 items-start">
                            <span class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary shrink-0"><i data-lucide="map-pin" class="w-5 h-5"></i></span>
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Alamat Lembaga</span>
                                <span class="text-xs font-bold text-slate-700 leading-relaxed"><?php echo $res->alamat_lembaga ?></span>
                            </div>
                        </div>

                        <div class="flex gap-4 items-start">
                            <span class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary shrink-0"><i data-lucide="phone-call" class="w-5 h-5"></i></span>
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Telepon / Fax</span>
                                <span class="text-xs font-bold text-slate-700"><?php echo $res->notelp ?></span>
                            </div>
                        </div>

                        <div class="flex gap-4 items-start">
                            <span class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary shrink-0"><i data-lucide="mail" class="w-5 h-5"></i></span>
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Alamat Email</span>
                                <span class="text-xs font-bold text-slate-700"><?php echo $res->email ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Google Maps Frame -->
                <div class="lg:col-span-2 rounded-[2rem] sm:rounded-[2.5rem] overflow-hidden border border-slate-100 shadow-2xl aspect-video relative">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3979.5604594676006!2d104.63630021402506!3d-4.109439246377554!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e391817019a7369%3A0xecde8ed3fd88fb53!2sSMA+Negeri+1+Belitang!5e0!3m2!1sid!2sid!4v1523170424262" width="100%" height="100%" frameborder="0" style="border:0; min-height: 380px;" allowfullscreen load="lazy"></iframe>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 text-white border-t border-slate-900 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs font-bold text-slate-500 uppercase tracking-widest">
            <p>&copy; <?php echo date('Y') ?> <a href="<?php echo base_url() ?>" class="text-white hover:text-primary transition-colors"><?php echo $res->nama_lembaga ?></a> | All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Premium Announcement Modal -->
    <div id="inbox-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm opacity-0 pointer-events-none transition-all duration-300">
        <div id="inbox-modal-content" class="bg-white rounded-[2rem] sm:rounded-[2.5rem] border border-slate-100 shadow-2xl max-w-xl w-full overflow-hidden transform scale-95 transition-all duration-300">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-red-500 to-rose-600 p-6 flex justify-between items-center text-white">
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-white animate-pulse"></i>
                    <h3 class="font-extrabold uppercase tracking-wider text-sm">PENGUMUMAN PENTING!!!</h3>
                </div>
                <button id="close-inbox-modal" class="text-white/80 hover:text-white hover:rotate-90 transition-all p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <!-- Modal Body -->
            <div class="p-6 sm:p-8 bg-slate-50 text-center flex flex-col items-center">
                <div class="w-16 h-16 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center mb-4">
                    <i data-lucide="megaphone" class="w-8 h-8"></i>
                </div>
                
                <h4 class="text-lg font-black text-slate-900 leading-normal mb-2">
                    Selamat Datang di Website Penerimaan Calon Siswa Baru (PPDB Online)
                </h4>
                <p class="text-xs font-bold text-red-500 tracking-widest uppercase mb-6">
                    <?php echo $res->nama_lembaga ?>
                </p>

                <div class="bg-white p-5 rounded-2xl border border-slate-100 text-xs text-slate-600 font-semibold leading-relaxed mb-6 space-y-3 text-justify">
                    <p class="text-center font-bold text-slate-800 text-sm">
                        Tahun Pelajaran <?php echo date('Y') ?>/<?php echo date('Y')+1 ?>
                    </p>
                    <p class="text-red-600 font-bold text-center italic">
                        * PENTING & SANGAT DISARANKAN *
                    </p>
                    <p class="text-center text-[11px]">
                        Sangat disarankan untuk melakukan pengisian formulir pendaftaran menggunakan <b class="text-slate-800">Laptop, Komputer, atau PC</b> dengan peramban <b class="text-slate-800">Google Chrome</b> yang stabil. Kurang disarankan melakukan pengisian berkas pendaftaran via Handphone/HP demi kenyamanan input data NISN & Upload berkas.
                    </p>
                </div>

                <button id="close-inbox-modal-btn" class="px-8 py-3.5 bg-slate-900 hover:bg-slate-800 text-white font-black text-xs rounded-xl shadow-lg transition-all uppercase tracking-widest w-full">
                    Saya Mengerti, Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu-backdrop" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-50 opacity-0 pointer-events-none transition-opacity duration-300"></div>
    <div id="mobile-menu-drawer" class="fixed top-0 right-0 h-full w-80 max-w-[85vw] bg-white z-50 shadow-2xl border-l border-slate-100 flex flex-col justify-between transform translate-x-full transition-transform duration-300 ease-out">
        <!-- Drawer Header -->
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <img src="<?php echo base_url() ?>upload/<?php echo $res->logo; ?>" alt="Logo" class="w-8 h-8 object-contain">
                <span class="text-sm font-black tracking-tight text-slate-900 uppercase">Menu PPDB</span>
            </div>
            <button id="mobile-menu-close" class="p-2 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-500 transition-all">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Drawer Links -->
        <div class="flex-1 py-8 px-6 overflow-y-auto">
            <nav class="flex flex-col gap-5">
                <a href="<?php echo base_url() ?>" class="flex items-center gap-3 py-3 px-4 rounded-xl text-slate-700 hover:bg-primary/5 hover:text-primary font-bold text-sm transition-all">
                    <i data-lucide="home" class="w-4 h-4"></i> Beranda Utama
                </a>
                <a href="ppdb#portfolio" class="mobile-drawer-link flex items-center gap-3 py-3 px-4 rounded-xl text-slate-700 hover:bg-primary/5 hover:text-primary font-bold text-sm transition-all">
                    <i data-lucide="school" class="w-4 h-4"></i> Tentang Sekolah
                </a>
                <a href="ppdb#about" class="mobile-drawer-link flex items-center gap-3 py-3 px-4 rounded-xl text-slate-700 hover:bg-primary/5 hover:text-primary font-bold text-sm transition-all">
                    <i data-lucide="info" class="w-4 h-4"></i> Informasi Pendaftaran
                </a>
                <a href="ppdb#prosedur" class="mobile-drawer-link flex items-center gap-3 py-3 px-4 rounded-xl text-slate-700 hover:bg-primary/5 hover:text-primary font-bold text-sm transition-all">
                    <i data-lucide="clipboard-list" class="w-4 h-4"></i> Alur Prosedur
                </a>
                <a href="ppdb#contact" class="mobile-drawer-link flex items-center gap-3 py-3 px-4 rounded-xl text-slate-700 hover:bg-primary/5 hover:text-primary font-bold text-sm transition-all">
                    <i data-lucide="phone" class="w-4 h-4"></i> Hubungi Kami
                </a>
            </nav>

            <div class="mt-8 border-t border-slate-100 pt-8 flex flex-col gap-4">
                <a href="<?php echo base_url() ?>logcs" class="w-full py-3.5 text-center text-xs font-bold text-white bg-slate-900 hover:bg-slate-800 rounded-xl shadow-md block transition-all">
                    Login Calon Siswa
                </a>
                <a href="files/037e6b30e368f296ed269ccbce6b8bd0.pdf" target="_blank" class="w-full py-3.5 text-center text-xs font-bold text-slate-800 bg-warning hover:bg-warning/90 rounded-xl block transition-all">
                    Unduh Panduan PDF
                </a>
            </div>
        </div>

        <!-- Drawer Footer -->
        <div class="p-6 border-t border-slate-100 bg-slate-50 text-center">
            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">&copy; <?php echo date('Y') ?> <?php echo $res->nama_lembaga; ?></p>
        </div>
    </div>

    <!-- Core Scripts -->
    <script src="<?php echo base_url() ?>assets/ppdb/js/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize Lucide Icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // Auto Toggle Inbox Announcement Modal on Window Load
            $(window).on('load', function() {
                setTimeout(function() {
                    $('#inbox-modal').removeClass('opacity-0 pointer-events-none').addClass('opacity-100');
                    $('#inbox-modal-content').removeClass('scale-95').addClass('scale-100');
                }, 300);
            });

            // Close Inbox Modal
            $('#close-inbox-modal, #close-inbox-modal-btn').on('click', function(e) {
                e.preventDefault();
                $('#inbox-modal').addClass('opacity-0 pointer-events-none').removeClass('opacity-100');
                $('#inbox-modal-content').addClass('scale-95').removeClass('scale-100');
            });

            // Mobile Menu Drawer Toggles
            const $backdrop = $('#mobile-menu-backdrop');
            const $drawer = $('#mobile-menu-drawer');
            const $toggle = $('#mobile-menu-toggle');
            const $close = $('#mobile-menu-close');
            const $drawerLinks = $('.mobile-drawer-link');

            function openDrawer() {
                $backdrop.removeClass('opacity-0 pointer-events-none').addClass('opacity-100');
                $drawer.removeClass('translate-x-full');
                $('body').addClass('overflow-hidden');
            }

            function closeDrawer() {
                $backdrop.removeClass('opacity-100').addClass('opacity-0 pointer-events-none');
                $drawer.addClass('translate-x-full');
                $('body').removeClass('overflow-hidden');
            }

            $toggle.on('click', function(e) {
                e.preventDefault();
                openDrawer();
            });

            $close.on('click', function(e) {
                e.preventDefault();
                closeDrawer();
            });

            $backdrop.on('click', function(e) {
                closeDrawer();
            });

            $drawerLinks.on('click', function() {
                closeDrawer();
            });
        });
    </script>
</body>
</html>
