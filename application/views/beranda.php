<?php 
$res = !empty($data_profil) ? $data_profil[0] : new stdClass();
$data_lembaga = $res;
// Provide defaults for missing properties to avoid warnings
if (!isset($res->logo)) $res->logo = '';
if (!isset($res->nama_lembaga)) $res->nama_lembaga = 'SmartSchool';
if (!isset($res->alamat_lembaga)) $res->alamat_lembaga = '';
if (!isset($res->notelp)) $res->notelp = '';
if (!isset($res->email)) $res->email = '';

// Fallback logo URL if not set
$school_logo = (!empty($res->logo)) ? base_url() . 'upload/' . $res->logo : 'https://api.dicebear.com/7.x/initials/svg?seed=SS&backgroundColor=3d5ee1';
?>
<!doctype html><!--[if lt IE 7]> 
    <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang="id" > <![endif]--><!--[if IE 7]>    
    <html class="no-js lt-ie9 lt-ie8" lang="id" >        <![endif]--><!--[if IE 8]>    
    <html class="no-js lt-ie9" lang="id" >               <![endif]--><!--[if gt IE 8]><!-->
    <html class="no-js" lang="id"><!--<![endif]--><head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="author" content="EXAMPREMIUM">
    <meta name="description" content="Aplikasi sekolah berbasis digital">
    <meta name="generator" content="HubSpot">
    <title><?php echo $data_lembaga->nama_lembaga; ?></title>
    <link rel="shortcut icon" href="<?php echo $school_logo; ?>">
    <meta property="og:description" content="Aplikasi sekolah berbasis digital">
    <meta property="og:title" content="Smartschool Application exampremium">
    <meta name="twitter:description" content="Aplikasi sekolah berbasis digital">
    <meta name="twitter:title" content="Smartschool Application exampremium">

    <style>
        a.cta_button{-moz-box-sizing:content-box !important;-webkit-box-sizing:content-box !important;box-sizing:content-box !important;vertical-align:middle}
        .hs-breadcrumb-menu{list-style-type:none;margin:0px 0px 0px 0px;padding:0px 0px 0px 0px}
        .hs-breadcrumb-menu-item{float:left;padding:10px 0px 10px 10px}
        .hs-breadcrumb-menu-divider:before{content:'›';padding-left:10px}
        .hs-featured-image-link{border:0}
        .hs-featured-image{float:right;margin:0 0 20px 20px;max-width:50%}@media (max-width: 568px){.hs-featured-image{float:none;margin:0;width:100%;max-width:100%}}
        .hs-screen-reader-text{clip:rect(1px, 1px, 1px, 1px);height:1px;overflow:hidden;position:absolute !important;width:1px}
    </style>

    <link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/module_39227318886_header-homepage.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/module_70765523749_Module_Banner_Paket_-_RG_Homepage_2022_AB_Test.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/module_70765523748_Module_Section_Kejar_Cita2mu_Testimoni_Pengguna_-_RG_Homepage_2022_AB_Test.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/module_70765523755_Module_Section_Benefit_-_RG_Homepage_2022_AB_Test.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/module_70765523744_Module_Section_Perbandingan_Paket_-_RG_Homepage_2022_AB_Test.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/module_71394810234_content_homepage_RG_2021_for_2022_AB_Test_versi_B.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/module_71418200646_Module_Promo_Yang_Seru_-_RG_Homepage_2022_AB_Test.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/module_71421712188_Module_Paling_Baru_-_RG_Homepage_2022_AB_Test.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/module_62919019934_Module_SEO_Box_Opsi_2_2022.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/module_70869092503_Module_popup_-_Ruangguru_Homepage_AB_Test.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/module_39981680119_Footer-ruangguru-2021-v2.min.css">
    <meta name="publisher" content="EXAMPREMIUM">
    <meta property="og:url" content="https://www.exampremium.co.id">
    <meta name="twitter:card" content="summary">
    <meta http-equiv="content-language" content="id">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/layout.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/SOP_Style.min.css">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3d5ee1',
                        secondary: '#f0f3ff',
                        success: '#22c55e',
                    },
                    borderRadius: {
                        'pill': '50px',
                    }
                }
            }
        }
    </script>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

        /* Custom responsive classes to resolve legacy stylesheet conflicts */
        @media (min-width: 1024px) {
            .desktop-nav {
                display: flex !important;
            }
            .mobile-menu-toggle {
                display: none !important;
            }
        }
        @media (max-width: 1023px) {
            .desktop-nav {
                display: none !important;
            }
            .mobile-menu-toggle {
                display: block !important;
            }
        }
        @media (min-width: 640px) {
            .desktop-actions {
                display: flex !important;
            }
        }
        @media (max-width: 639px) {
            .desktop-actions {
                display: none !important;
            }
        }
    </style>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-white text-slate-800">
    <!-- Top Bar -->
    <div class="bg-primary py-2 px-4 sm:px-6 lg:px-8 hidden lg:block">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-6 text-white/90 text-xs">
                <a href="tel:<?php echo $res->notelp ?>" class="flex items-center gap-2 hover:text-white transition-colors">
                    <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                    <?php echo $res->notelp ?>
                </a>
                <a href="mailto:<?php echo $res->email ?>" class="flex items-center gap-2 hover:text-white transition-colors">
                    <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                    <?php echo $res->email ?>
                </a>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-3 border-r border-white/20 pr-4 mr-1">
                    <a href="#" class="text-white/80 hover:text-white transition-colors"><i data-lucide="facebook" class="w-3.5 h-3.5"></i></a>
                    <a href="#" class="text-white/80 hover:text-white transition-colors"><i data-lucide="instagram" class="w-3.5 h-3.5"></i></a>
                    <a href="#" class="text-white/80 hover:text-white transition-colors"><i data-lucide="twitter" class="w-3.5 h-3.5"></i></a>
                </div>
                <div class="flex items-center gap-2">
                    <i data-lucide="languages" class="w-3.5 h-3.5 text-white/60"></i>
                    <span class="text-white font-bold text-[10px] uppercase tracking-wider">Indonesia</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="sticky top-0 left-0 w-full bg-white/90 backdrop-blur-md z-50 border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo Section -->
                <div class="flex items-center gap-3">
                    <a href="<?php echo base_url() ?>" class="flex items-center gap-2 group">
                        <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center group-hover:rotate-6 transition-transform shadow-inner">
                            <img src="<?php echo $school_logo; ?>" alt="Logo" class="w-8 h-8 object-contain">
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xl font-black tracking-tight text-slate-900 leading-none"><?php echo $res->nama_lembaga; ?></span>
                            <span class="text-[10px] font-bold text-primary tracking-[0.2em] uppercase mt-1">Smart Ecosystem</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <nav class="desktop-nav items-center gap-8">
                    <a href="<?php echo base_url() ?>" class="text-sm font-bold text-primary relative py-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-primary after:rounded-full">Home</a>

                    <!-- Profil Dropdown -->
                    <div class="relative group py-2 flex items-center">
                        <button class="flex items-center gap-1 text-sm font-bold text-slate-600 hover:text-primary transition-colors group-hover:text-primary">
                            Profil
                            <i data-lucide="chevron-down" class="w-4 h-4 group-hover:rotate-180 transition-transform"></i>
                        </button>
                        <div class="absolute top-full left-0 w-64 bg-white rounded-2xl shadow-2xl border border-slate-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 py-4 overflow-hidden -ml-4 mt-2">
                            <a href="#" class="flex items-center gap-3 px-6 py-3 text-sm font-bold text-slate-600 hover:text-primary hover:bg-slate-50 transition-all">
                                <i data-lucide="info" class="w-4 h-4 text-primary"></i> Tentang Kami
                            </a>
                            <a href="#" class="flex items-center gap-3 px-6 py-3 text-sm font-bold text-slate-600 hover:text-primary hover:bg-slate-50 transition-all">
                                <i data-lucide="target" class="w-4 h-4 text-primary"></i> Visi & Misi
                            </a>
                            <a href="#" class="flex items-center gap-3 px-6 py-3 text-sm font-bold text-slate-600 hover:text-primary hover:bg-slate-50 transition-all">
                                <i data-lucide="users" class="w-4 h-4 text-primary"></i> Struktur Organisasi
                            </a>
                        </div>
                    </div>
                    
                    <!-- Layanan Dropdown -->
                    <div class="relative group py-2 flex items-center">
                        <button class="flex items-center gap-1 text-sm font-bold text-slate-600 hover:text-primary transition-colors group-hover:text-primary">
                            Layanan Siswa
                            <i data-lucide="chevron-down" class="w-4 h-4 group-hover:rotate-180 transition-transform"></i>
                        </button>
                        <div class="absolute top-full left-0 w-72 bg-white rounded-2xl shadow-2xl border border-slate-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 py-4 overflow-hidden -ml-4 mt-2">
                            <div class="px-4 pb-3 mb-2 border-b border-slate-50">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Portal Akademik</p>
                            </div>
                            <?php foreach($datamenusiswa as $menu){ ?>
                            <a href="<?php echo base_url() ?><?php echo $menu->url ?>" class="flex items-start gap-4 px-4 py-3 hover:bg-slate-50 transition-colors group/item">
                                <div class="w-10 h-10 bg-primary/5 rounded-xl flex items-center justify-center group-hover/item:bg-primary group-hover/item:text-white transition-all">
                                    <i data-lucide="arrow-right-circle" class="w-5 h-5 text-primary group-hover/item:text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900 group-hover/item:text-primary transition-colors"><?php echo $menu->nama_menu ?></p>
                                    <p class="text-xs text-slate-500 line-clamp-1"><?php echo $menu->deskripsi ?></p>
                                </div>
                            </a>
                            <?php } ?>
                        </div>
                    </div>

                    <!-- Administrasi Dropdown -->
                    <div class="relative group py-2 flex items-center">
                        <button class="flex items-center gap-1 text-sm font-bold text-slate-600 hover:text-primary transition-colors group-hover:text-primary">
                            Pegawai & Staff
                            <i data-lucide="chevron-down" class="w-4 h-4 group-hover:rotate-180 transition-transform"></i>
                        </button>
                        <div class="absolute top-full right-0 w-80 bg-white rounded-2xl shadow-2xl border border-slate-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 overflow-hidden -mr-4 mt-2">
                            <div class="p-6 bg-slate-50 flex items-center gap-4">
                                <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-sm">
                                    <i data-lucide="shield-check" class="w-6 h-6 text-primary"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900 leading-tight">Admin & Management</p>
                                    <p class="text-xs text-slate-500">Pusat kendali operasional sekolah</p>
                                </div>
                            </div>
                            <div class="p-4 grid grid-cols-1 gap-2">
                                <a href="<?php echo base_url() ?>login" class="flex items-center gap-3 px-4 py-2 text-sm font-bold text-slate-600 hover:text-primary hover:bg-primary/5 rounded-xl transition-all"><i data-lucide="settings" class="w-4 h-4"></i> Admin Utama</a>
                                <a href="<?php echo base_url() ?>loginbendahara" class="flex items-center gap-3 px-4 py-2 text-sm font-bold text-slate-600 hover:text-primary hover:bg-primary/5 rounded-xl transition-all"><i data-lucide="credit-card" class="w-4 h-4"></i> Bendahara</a>
                                <a href="<?php echo base_url() ?>loginbk" class="flex items-center gap-3 px-4 py-2 text-sm font-bold text-slate-600 hover:text-primary hover:bg-primary/5 rounded-xl transition-all"><i data-lucide="user-check" class="w-4 h-4"></i> Guru BK</a>
                                <a href="<?php echo base_url() ?>loginsarpras" class="flex items-center gap-3 px-4 py-2 text-sm font-bold text-slate-600 hover:text-primary hover:bg-primary/5 rounded-xl transition-all"><i data-lucide="package" class="w-4 h-4"></i> Sarana Prasarana</a>
                                <a href="<?php echo base_url() ?>loginrest" class="flex items-center gap-3 px-4 py-2 text-sm font-bold text-slate-600 hover:text-primary hover:bg-primary/5 rounded-xl transition-all"><i data-lucide="tv" class="w-4 h-4"></i> Resepsionis</a>
                                <a href="<?php echo base_url() ?>loginekinerja" class="flex items-center gap-3 px-4 py-2 text-sm font-bold text-slate-600 hover:text-primary hover:bg-primary/5 rounded-xl transition-all"><i data-lucide="activity" class="w-4 h-4"></i> E-Kinerja</a>
                            </div>
                        </div>
                    </div>

                    <a href="<?php echo base_url() ?>beranda/bukutamu" class="text-sm font-bold text-slate-600 hover:text-primary transition-colors py-2">Buku Tamu</a>
                </nav>

                <!-- Action Buttons -->
                <div class="desktop-actions items-center gap-3">
                    <a href="<?php echo base_url() ?>ppdb" class="px-7 py-3 text-sm font-extrabold text-white bg-amber-500 hover:bg-amber-600 rounded-pill shadow-xl shadow-amber-500/30 transform hover:-translate-y-0.5 transition-all flex items-center gap-2 uppercase tracking-wider">
                        PPDB Online
                        <i data-lucide="send" class="w-4 h-4"></i>
                    </a>
                    <a href="<?php echo base_url() ?>loginguru" class="px-7 py-3 text-sm font-extrabold text-white bg-primary hover:bg-blue-700 rounded-pill shadow-xl shadow-primary/30 transform hover:-translate-y-0.5 transition-all flex items-center gap-2 uppercase tracking-wider">
                        Login Guru
                        <i data-lucide="user-check" class="w-4 h-4"></i>
                    </a>
                </div>

                <!-- Mobile Menu Toggle -->
                <button id="mobile-menu-toggle" class="mobile-menu-toggle p-2 text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>

        <div class="bg-slate-50 py-2.5 overflow-hidden border-t border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center gap-6">
                <div class="shrink-0 bg-primary px-3 py-1 rounded-lg text-white text-[10px] font-extrabold uppercase tracking-wider shadow-sm shadow-primary/20 flex items-center gap-1.5">
                    <i data-lucide="bell" class="w-3.5 h-3.5"></i>
                    Informasi
                </div>
                <div class="flex-1 min-w-0 overflow-hidden">
                    <marquee class="text-sm font-semibold text-slate-600" scrollamount="4"><?php echo $res->pesanberjalan; ?></marquee>
                </div>
            </div>
        </div>
    </header>

    <div class="pt-0"> <!-- Removd extra spacer, using sticky header -->
    <div class="spacer-rg h-2 bg-primary/5"></div>

<div class="body-container-wrapper">
    <div class="body-container container-fluid">

<div class="row-fluid-wrapper row-depth-1 row-number-1 ">
<div class="row-fluid ">
<div class="span12 widget-span widget-type-custom_widget " style="" data-widget-type="custom_widget" data-x="0" data-w="12">
<div id="hs_cos_wrapper_module_1649750487057153" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_module" style="" data-hs-cos-general-type="widget" data-hs-cos-type="module"><link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/beranda/slick.css">
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/beranda/slick-theme.css">
<script src="<?php echo base_url() ?>assets/beranda/jquery.min.js"></script>
<script src="<?php echo base_url() ?>assets/beranda/slick.min.js"></script>
<script src="<?php echo base_url() ?>assets/beranda/axios.min.js"></script>
<div class="spacer-rg"></div>
    <!-- Hero Section -->
    <section class="relative bg-white pt-12 pb-24 overflow-hidden">
        <!-- Decorative Background elements -->
        <div class="absolute top-40 -left-20 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>
        <div class="absolute top-20 right-0 w-96 h-96 bg-primary/10 rounded-full blur-3xl opacity-50"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <!-- Hero Left: Text Content -->
                <div class="flex-1 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-primary/5 rounded-pill mb-6">
                        <i data-lucide="sparkles" class="w-4 h-4 text-primary"></i>
                        <span class="text-sm font-bold text-primary tracking-wide">SMARTSCHOOL ECOSYSTEM</span>
                    </div>
                    
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-8">
                        Platform <span class="text-gradient">Smartschool</span> Layanan <span class="text-slate-900 leading-normal">Go Digital</span>
                    </h1>
                    
                    <p class="text-lg text-slate-500 mb-10 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Aplikasi Database Pendidikan untuk mewujudkan gerbang data terpusat yang dapat dikontrol, dimonitoring, serta memvalidasi kebenaran data dalam proses pengambilan keputusan di lingkungan sekolah.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                        <a href="<?php echo base_url() ?>loginsiswa" class="w-full sm:w-auto px-8 py-4 bg-primary text-white font-bold rounded-pill shadow-xl shadow-primary/20 hover:bg-primary/90 transition-all flex items-center justify-center gap-2 group">
                            Login Akun Siswa
                            <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                        <a href="<?php echo base_url() ?>loginguru" class="w-full sm:w-auto px-8 py-4 bg-white text-primary font-bold rounded-pill border-2 border-primary/10 hover:border-primary transition-all flex items-center justify-center">
                            Login Akun Guru
                        </a>
                    </div>

                    <!-- Social Proof / Stats -->
                    <div class="mt-12 flex flex-wrap items-center justify-center lg:justify-start gap-8">
                        <div class="flex -space-x-3">
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-slate-200"></div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-slate-300"></div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-slate-400 flex items-center justify-center text-[10px] font-bold text-white">+</div>
                        </div>
                        <p class="text-sm font-medium text-slate-600">
                            Join <span class="text-primary font-bold">1000+</span> Guru & Siswa yang telah Go Digital
                        </p>
                    </div>
                </div>

                <!-- Hero Right: Visuals -->
                <div class="flex-1 relative">
                    <div class="relative z-10 w-full max-w-lg mx-auto lg:max-w-none">
                        <div class="rounded-[2.5rem] overflow-hidden shadow-2xl relative border-8 border-slate-50">
                            <?php 
                            $hero_banner_img = base_url() . 'assets/beranda/image/banner-right-hires.png';
                            if (!empty($banner)) {
                                $last_banner = end($banner);
                                if (!empty($last_banner->gambarbanner)) {
                                    $hero_banner_img = base_url() . 'upload/' . $last_banner->gambarbanner;
                                }
                            }
                            ?>
                            <img src="<?php echo $hero_banner_img; ?>" alt="Hero Banner" class="w-full h-auto object-cover min-h-[400px]">
                        </div>
                        
                        <!-- Floating Cards -->
                        <div class="absolute -top-10 -right-10 bg-white p-4 rounded-2xl shadow-xl border border-slate-100 hidden sm:block animate-bounce-slow">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-success/10 rounded-lg flex items-center justify-center">
                                    <i data-lucide="check-circle" class="w-5 h-5 text-success"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider leading-none mb-1">Status</p>
                                    <p class="text-sm font-bold text-slate-800">Sistem Online</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Decorative back elements -->
                    <div class="absolute -bottom-10 -left-10 w-40 h-40 border-8 border-primary/10 rounded-full -z-0"></div>
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[120%] h-[120%] bg-primary/5 rounded-full -z-10 blur-2xl"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi Section -->
    <section id="visi-misi" class="py-24 bg-slate-50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="relative">
                    <div class="bg-primary/10 w-full h-[450px] rounded-[3rem] overflow-hidden border-8 border-white shadow-2xl">
                         <img src="<?php echo base_url() ?>assets/beranda/image/banner-right-hires.png" class="w-full h-full object-cover opacity-90" alt="Visi Misi">
                    </div>
                    <div class="absolute -bottom-6 -right-6 bg-white p-8 rounded-3xl shadow-xl max-w-xs border border-slate-100">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 bg-success/10 rounded-lg flex items-center justify-center text-success">
                                <i data-lucide="award" class="w-5 h-5"></i>
                            </div>
                            <p class="text-slate-900 font-bold leading-tight">Pendidikan Berkualitas</p>
                        </div>
                        <p class="text-slate-500 text-xs leading-relaxed">Menghasilkan lulusan yang kompeten, berkarakter, dan siap menghadapi tantangan masa depan.</p>
                    </div>
                </div>
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/5 rounded-lg mb-4">
                        <span class="text-xs font-bold text-primary uppercase tracking-wider">Membangun Masa Depan</span>
                    </div>
                    <h2 class="text-4xl font-bold text-slate-900 mb-8">Visi & Misi Sekolah</h2>
                    
                    <div class="space-y-6">
                        <div class="flex gap-6 p-6 bg-white rounded-2xl shadow-sm border border-slate-100 group hover:border-primary transition-all">
                            <div class="shrink-0 w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-primary/20">V</div>
                            <div>
                                <h3 class="font-bold text-slate-900 mb-2">Visi Kami</h3>
                                <p class="text-slate-600 text-sm leading-relaxed"><?php echo !empty($res->visi) ? $res->visi : 'Menjadi lembaga pendidikan terdepan dalam mencetak sumber daya manusia yang unggul, berkarakter, dan menguasai teknologi.' ?></p>
                            </div>
                        </div>
                        
                        <div class="flex gap-6 p-6 bg-white rounded-2xl shadow-sm border border-slate-100 group hover:border-primary transition-all">
                            <div class="shrink-0 w-12 h-12 bg-amber-500 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-amber-500/20">M</div>
                            <div>
                                <h3 class="font-bold text-slate-900 mb-2">Misi Utama</h3>
                                <ul class="text-slate-600 text-sm leading-relaxed space-y-2 list-disc ml-4">
                                    <li>Menyelenggarakan pendidikan formal yang berbasis pada nilai-nilai moral dan akhlak.</li>
                                    <li>Mendorong inovasi dan penguasaan teknologi informasi di lingkungan sekolah.</li>
                                    <li>Menjalin kerjasama dengan dunia industri untuk keterserapan lulusan yang optimal.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-10 flex items-center gap-6">
                        <div class="flex flex-col">
                            <span class="text-2xl font-bold text-slate-900">15+</span>
                            <span class="text-xs text-slate-500 uppercase font-bold tracking-widest">Tahun Pengalaman</span>
                        </div>
                        <div class="w-px h-10 bg-slate-200"></div>
                        <div class="flex flex-col">
                            <span class="text-2xl font-bold text-slate-900">50+</span>
                            <span class="text-xs text-slate-500 uppercase font-bold tracking-widest">Partner Industri</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Categories Section -->
    <section class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/5 rounded-lg mb-4">
                    <span class="text-xs font-bold text-primary uppercase tracking-wider">Layanan Portal</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Layanan Peserta Didik</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">Akses berbagai layanan digital untuk mendukung proses belajar mengajar yang lebih efektif dan terintegrasi.</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php foreach($datamenusiswa as $menu){ ?>
                <a href="<?php echo base_url() ?><?php echo $menu->url ?>" class="group p-8 rounded-[2rem] bg-slate-50 hover:bg-primary transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-primary/20">
                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform shadow-sm">
                        <i data-lucide="layers" class="w-8 h-8 text-primary group-hover:text-primary transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-slate-900 group-hover:text-white transition-colors"><?php echo $menu->nama_menu ?></h3>
                    <p class="text-slate-500 group-hover:text-white/80 text-sm leading-relaxed transition-colors line-clamp-3"><?php echo $menu->deskripsi ?></p>
                    
                    <div class="mt-6 flex items-center gap-2 text-primary group-hover:text-white font-bold text-sm">
                        Buka Layanan
                        <i data-lucide="move-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- About & Video Section -->
    <section class="py-24 bg-secondary/50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-center gap-16 mb-24">
                <div class="flex-1">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/10 rounded-lg mb-4">
                        <span class="text-xs font-bold text-primary uppercase tracking-wider">Tentang Kami</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-6 leading-tight">Membangun Masa Depan Pendidikan Digital</h2>
                    <p class="text-slate-600 mb-8 leading-relaxed italic text-lg">
                        "Aplikasi Database Pendidikan, mewujudkan gerbang data terpusat yang dapat dikontrol dan dimonitoring serta memvalidasi kebenaran data dalam proses pengambilan keputusan di lingkungan Sekolah."
                    </p>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div class="p-6 bg-white rounded-2xl shadow-sm border border-slate-100">
                            <p class="text-3xl font-bold text-primary mb-1 scVal">0</p>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Peserta Didik</p>
                        </div>
                        <div class="p-6 bg-white rounded-2xl shadow-sm border border-slate-100">
                            <p class="text-3xl font-bold text-primary mb-1 fpVal">0</p>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Guru & Tendik</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex-1 w-full">
                    <div class="relative group">
                        <div class="aspect-video rounded-[2.5rem] overflow-hidden shadow-2xl relative shadow-primary/10 border-4 border-white">
                            <?php foreach($data_profil as $data_lembaga){ ?> <?php } ?>
                            <iframe class="w-full h-full" src="<?php echo $data_lembaga->video_profil ?>" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                        </div>
                        <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-primary rounded-full flex items-center justify-center p-6 shadow-xl shadow-primary/30 text-white animate-pulse">
                            <i data-lucide="play" class="w-10 h-10 fill-current"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Teachers Section -->
    <section class="py-24 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/5 rounded-lg mb-4">
                        <span class="text-xs font-bold text-primary uppercase tracking-wider">Expert Educators</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-slate-900">Data Guru & Tenaga Kependidikan</h2>
                </div>
                <div class="flex gap-4">
                    <button class="w-12 h-12 rounded-full border border-slate-200 flex items-center justify-center hover:bg-primary hover:text-white transition-all">
                        <i data-lucide="chevron-left" class="w-5 h-5"></i>
                    </button>
                    <button class="w-12 h-12 rounded-full border border-slate-200 flex items-center justify-center hover:bg-primary hover:text-white transition-all">
                        <i data-lucide="chevron-right" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php foreach($dataguru as $guru){ ?>
                <div class="group relative bg-white rounded-[2rem] overflow-hidden border border-slate-100 hover:shadow-2xl transition-all duration-500">
                    <div class="aspect-[3/4] overflow-hidden relative">
                        <img src="<?php echo base_url() ?>upload/fotoguru/<?php echo $guru->foto_guru ?>" alt="<?php echo $guru->nama_guru ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-6">
                            <div class="flex gap-3 mb-2">
                                <a href="#" class="w-8 h-8 bg-white/20 backdrop-blur-md rounded-lg flex items-center justify-center hover:bg-primary transition-colors">
                                    <i data-lucide="facebook" class="w-4 h-4 text-white"></i>
                                </a>
                                <a href="#" class="w-8 h-8 bg-white/20 backdrop-blur-md rounded-lg flex items-center justify-center hover:bg-primary transition-colors">
                                    <i data-lucide="twitter" class="w-4 h-4 text-white"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <p class="text-xs font-bold text-primary uppercase tracking-widest mb-1 italic">Guru <?php echo $guru->namamapel ?></p>
                        <h3 class="text-lg font-bold text-slate-900"><?php echo $guru->nama_guru ?></h3>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <script>
        // Smooth counter simulation for scVal and fpVal
        $(document).ready(function() {
            function animateCount(selector, endValue) {
                $({ count: 0 }).animate({ count: endValue }, {
                    duration: 2000,
                    easing: 'swing',
                    step: function() {
                        $(selector).text(Math.ceil(this.count));
                    }
                });
            }
            // Trigger animation (values from DB)
            animateCount('.scVal', <?php echo $this->db->count_all_results('pendaftar'); ?>);
            animateCount('.fpVal', <?php echo $this->db->count_all_results('guru'); ?>);
        });
    </script>

</div><!--end widget-span -->
</div><!--end row-->
</div><!--end row-wrapper -->

<!-- LEGACY DUPLICATE VIDEO SECTION HIDDEN TO IMPROVE RESPONSIVENESS AND PERFORMANCE -->
<!--
<div class="row-fluid-wrapper row-depth-1 row-number-4 ">
<div class="row-fluid ">
<div class="span12 widget-span widget-type-custom_widget " style="" data-widget-type="custom_widget" data-x="0" data-w="12">
<div id="hs_cos_wrapper_module_1649651718954246" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_module" style="" data-hs-cos-general-type="widget" data-hs-cos-type="module"><link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/beranda/slick.css">
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/beranda/slick-theme.css">
<link rel="stylesheet" href="<?php echo base_url() ?>assets/beranda/modal-video-min.min.css">

<div class="banding-container" id="bandingkan-paket">
  <div class="page-center-banding">
    <div class="banding normalize-css">
      <div class="banding-content">
        <div class="banding-content_top">
          <div class="banding-content_title">
            <h2 class="font-title-banding">Video Pembelajaran Digital</h2>
          </div>
        </div>
        <div class="banding-content_cards">
        <?php foreach($video as $v){ ?>
          <div class="banding-card card-bao">
            <div class="tag-card tag-super">
              <img src="<?php echo base_url() ?>assets/beranda/image/ic-super.svg" alt="Icon Thumbs Up" load="lazy">
              <p class="font-tag">Video Belajar</p>
            </div>
            <div class="banding-card_top">
              <div class="img-logo">
                <img src="<?php echo base_url() ?>/assets/images/logokelulusan.png" alt="Logo Brain Academy">
              </div>
              <div class="banding-card_sub">
                <p class="font-sub-banding"><b>Kumpulan Video Pembelajaran</b><br> Belajar Secara Daring Dimana Saja Dengan SmartBook</p>
              </div>
            </div>
            <div class="banding-card_middle">
              <div class="banding-card_video">
                <a href="#" class="js-video-button" data-channel="video" data-video-url="https://www.youtube.com/embed/<?php echo $v->file_video ?>?autoplay=1" rel=" noopener">
                  <div class="video-box">
                    <iframe src="https://www.youtube.com/embed/<?php echo $v->file_video ?>" alt="Thumbnail Video" load="lazy"></iframe>
                  </div>
                </a>
              </div>
              <div class="banding-card_info">
                <div class="banding-info_paket">
                  <p class="font-sub-banding"><b style="color:black;"><?php echo $v->nama_video ?></b></p>
                </div>
                <div class="banding-info_cta">
                  <a href="https://www.youtube.com/embed/<?php echo $v->file_video ?>" target="_blank">
                    <button class="cta-paket">Tonton Video</button>
                  </a>
                </div>
                <div class="banding-info_notes">
                  <div class="banding-notes">
                    <div class="banding-notes_img">
                      <img src="<?php echo base_url() ?>assets/beranda/image/ic-check-red.svg" alt="Icon Check Red" load="lazy">
                    </div>
                    <div class="banding-notes_text">
                      <p class="font-notes-banding"><?php echo $v->kategori ?></p>
                      <p class="font-notes-banding"><b><?php echo $v->kelas_video ?></b></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
          </div>
          <?php } ?>

         
        </div>
       
       
      </div>
    </div>
  </div>
</div>

<script src="<?php echo base_url() ?>assets/beranda/jquery.min.js"></script>
<script src="https://www.ruangguru.com/hs-fs/hub/2828691/hub_generated/template_assets/10729457848/1615619794843/Templates/Custom/Page/Fadhli/All_Template_for_Marketing_Engineer/Source_Modal_Video/modal-video.js">
</script>
<script src="https://www.ruangguru.com/hs-fs/hub/2828691/hub_generated/template_assets/10729457994/1615619961343/Templates/Custom/Page/Fadhli/All_Template_for_Marketing_Engineer/Source_Modal_Video/jquery-modal-video-min.js">
</script>
<script src="<?php echo base_url() ?>assets/beranda/slick.min.js"></script>
</div>

</div><!--end widget-span -->
</div><!--end row-->
</div><!--end row-wrapper -->
-->

<div class="row-fluid-wrapper row-depth-1 row-number-5 ">
<div class="row-fluid ">
<div class="span12 widget-span widget-type-custom_widget " style="" data-widget-type="custom_widget" data-x="0" data-w="12">
<div id="hs_cos_wrapper_module_165059896303580" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_module" style="" data-hs-cos-general-type="widget" data-hs-cos-type="module"><link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/beranda/slick.css">
<link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/beranda/slick-theme.css">
<link href="<?php echo base_url() ?>assets/beranda/aos.css" rel="stylesheet">

<!--
<div class="spacer-rg"></div>
<div class="alert alert-rg fade show text-center web" role="alert">
    <div class="page-center">
        <a href="https://www.ruangguru.com/download-for-desktop">
            Mulai belajar dengan install Ruangguru for Desktop di sini
        </a>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&timeFs;</span>
        </button>
    </div>
</div>
<div class="super-app">
    <div class="page-center">
        <div class="container-super">
            <div class="super__left">
                <p class="title-superapp">Ruangguru Super App:</p>
                <div class="d-flex">
                    <p class="mx-0 text-left">
                        Belajar&nbsp;
                    </p>
                    <p id="changerificwordspanid" class="mx-0">Super Lengkap</p>
                </div>
                <img loading="lazy" src="https://f.hubspotusercontent40.net/hubfs/2828691/1%20Homepage%20RG/asset_lines_herotext%20(1).svg" alt="Ruangguru Asset lines">
                <h1>Aplikasi Bimbel Online Terbaik dan Terbesar di Indonesia</h1>
                <div class="super-app__whatsapp">
                    <img class="ic-whatsapp" src="https://f.hubspotusercontent40.net/hubfs/2828691/1%20Homepage%20RG/ic_whatsapp_L.svg" alt="Icon Whatsapp Ruangguru">
                    <p class="coba-app">Coba Aplikasi Ruangguru. <b>GRATIS!</b></p>
                    <img loading="lazy" src="https://f.hubspotusercontent40.net/hubfs/2828691/1%20Homepage%20RG/btn.svg" alt="Icon Arrow Ruangguru">
                </div>
            </div>
            <div class="super__right">
                <div class="img-banner">
                    <img loading="lazy" src="https://www.ruangguru.com/hubfs/1%20Homepage%20RG/Card/hero-illust%20(1).png" alt="Ilustrasi Ruangguru Dekstop">
                </div>
            </div>
        </div>
    </div>
</div>
<div class="info-app" id="explore">
    <div class="page-center">
        <div class="scrollmenu">
            <div>
                <p class="stats">22.000.000+</p>
                <p>Pengguna Ruangguru</p>
            </div>
            <div>
                <p class="stats">300.000+</p>
                <p>Pengajar di Ruangguru</p>
            </div>
            <div>
                <p class="stats">69%</p>
                <p>Pengguna Ruangguru diterima PTN</p>
            </div>
            <div>
                <p class="stats">9.3/10</p>
                <p>Tingkat kepuasan Pengguna Ruangguru</p>
            </div>
        </div>
        <div class="info-app__explore--content scrollToTop" id="sticky-anchor">
            <a class="d-flex" href="#explore" id="sticky-anchor">
                <p>Explore Produk Ruangguru</p>
                <img loading="lazy" src="https://f.hubspotusercontent40.net/hubfs/2828691/1%20Homepage%20RG/ic_scrolldown.svg" alt="Icon Scroll Down Ruangguru">
            </a>
        </div>
    </div>
</div>
-->
<!-- Breadcrumb -->

    <!-- Digital Library Section -->
    <section class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/5 rounded-lg mb-4">
                    <span class="text-xs font-bold text-primary uppercase tracking-wider">E-Library</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Kumpulan Buku Digital</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">Akses ribuan literatur dan buku teks pelajaran dalam bentuk digital untuk mendukung minat baca siswa.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                <?php foreach($buku as $res_buku){ ?>
                <div class="flex gap-6 group">
                    <div class="w-24 h-32 md:w-32 md:h-44 bg-slate-100 rounded-xl overflow-hidden shadow-lg group-hover:scale-105 transition-transform shrink-0">
                        <img src="<?php echo base_url() ?>file/filecoverbuku/<?php echo $res_buku->foto_buku ?>" alt="<?php echo $res_buku->nama_buku ?>" class="w-full h-full object-cover">
                    </div>
                    <div class="flex flex-col justify-center">
                        <div class="flex items-center gap-2 mb-2">
                             <span class="px-2 py-0.5 bg-primary/10 text-primary rounded text-[10px] font-bold"><?php echo $res_buku->kategori ?></span>
                             <span class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded text-[10px] font-bold">Kelas <?php echo $res_buku->kelas_buku ?></span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-primary transition-colors"><?php echo $res_buku->nama_buku ?></h3>
                        <p class="text-slate-500 text-xs mb-4 line-clamp-2">Buku digital interaktif untuk menunjang proses pembelajaran mandiri.</p>
                        <a href="<?php echo base_url() ?>file/filebuku/<?php echo $res_buku->file_buku ?>" target="_blank" class="flex items-center gap-2 text-primary font-bold text-sm hover:gap-3 transition-all">
                            Baca Buku
                            <i data-lucide="book-open" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>




<script src="<?php echo base_url() ?>assets/beranda/jquery.min.js"></script>
<script src="<?php echo base_url() ?>assets/beranda/slick.min.js"></script>
<script src="<?php echo base_url() ?>assets/beranda/aos.js"></script>
<script>
    $j3C = jQuery.noConflict();
</script></div>

</div><!--end widget-span -->
</div><!--end row-->
</div><!--end row-wrapper -->




<div class="row-fluid-wrapper row-depth-1 row-number-11 ">
<div class="row-fluid ">
<div class="span12 widget-span widget-type-custom_widget " style="" data-widget-type="custom_widget" data-x="0" data-w="12">
<div id="hs_cos_wrapper_module_164974872991380" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_module" style="" data-hs-cos-general-type="widget" data-hs-cos-type="module"><!-- Modal -->

<!--end of Modal-->
<script src="<?php echo base_url() ?>assets/beranda/351jquery.min.js"></script>
<script src="<?php echo base_url() ?>assets/beranda/461bootstrap.min.js"></script>
<script>
   $('.modal-custom').modal({
       show: true,
       backdrop: true,
       keyboard: true
   });
</script></div>

</div><!--end widget-span -->
</div><!--end row-->
</div><!--end row-wrapper -->

    </div><!--end body -->
</div><!--end body wrapper -->

    <!-- Video Learning Section -->
    <section class="py-24 bg-slate-50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/5 rounded-lg mb-4">
                    <span class="text-xs font-bold text-primary uppercase tracking-wider">Video Learning</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Video Pembelajaran Digital</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">Kumpulan materi video belajar secara daring yang dapat diakses kapan saja untuk mendukung pemahaman siswa.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach($video as $res_video){ ?>
                <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm border border-slate-100 hover:shadow-2xl transition-all duration-500 group">
                    <div class="aspect-video relative overflow-hidden">
                        <iframe src="https://www.youtube.com/embed/<?php echo $res_video->file_video ?>" class="w-full h-full" allowfullscreen></iframe>
                        <div class="absolute inset-0 bg-slate-900/40 group-hover:bg-transparent transition-all pointer-events-none"></div>
                    </div>
                    <div class="p-8">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="px-3 py-1 bg-primary/10 text-primary rounded-full text-[10px] font-bold uppercase tracking-wider"><?php echo $res_video->kategori ?></span>
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-[10px] font-bold uppercase tracking-wider">Kelas <?php echo $res_video->kelas_video ?></span>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3 line-clamp-1"><?php echo $res_video->nama_video ?></h3>
                        <p class="text-slate-500 text-sm mb-6 line-clamp-2 italic">Belajar secara daring melalui video konsep dari guru terbaik kami.</p>
                        <a href="https://www.youtube.com/watch?v=<?php echo $res_video->file_video ?>" target="_blank" class="flex items-center gap-2 text-primary font-bold text-sm hover:gap-3 transition-all">
                            Tonton di YouTube
                            <i data-lucide="external-link" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Alumni Success Section -->
    <section class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/5 rounded-lg mb-4">
                    <span class="text-xs font-bold text-primary uppercase tracking-wider">Testimoni Alumni</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">Jejak Langkah Lulusan</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">Kami bangga dengan apa yang telah dicapai oleh para lulusan kami di berbagai bidang industri dan akademik.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php 
                $limit_alumni = 0; 
                if(!empty($dataalumni)) {
                    foreach($dataalumni as $alumni){ 
                        if($limit_alumni++ >= 3) break; 
                ?>
                <div class="bg-slate-50 p-8 rounded-[2.5rem] border border-slate-100 hover:shadow-2xl transition-all duration-500 relative group">
                    <div class="absolute top-6 right-8 text-primary/10">
                        <i data-lucide="quote" class="w-12 h-12"></i>
                    </div>
                    <div class="flex items-center gap-4 mb-6 relative z-10">
                        <div class="w-14 h-14 bg-primary text-white rounded-2xl flex items-center justify-center font-bold text-xl shadow-lg shadow-primary/20">
                            <?php echo substr($alumni->nama_alumni, 0, 1) ?>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 group-hover:text-primary transition-colors"><?php echo $alumni->nama_alumni ?></h4>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Alumni <?php echo $alumni->thn_lulus ?></p>
                        </div>
                    </div>
                    <p class="text-slate-600 text-sm italic mb-8 leading-relaxed relative z-10">
                        "Terima kasih untuk bimbingan para bapak/ibu guru. Kini saya telah aktif bekerja di <strong><?php echo $alumni->namaperusahaan ?></strong> sebagai <strong><?php echo $alumni->pekerjaan ?></strong>."
                    </p>
                    <div class="flex items-center gap-2 text-[10px] font-bold text-primary uppercase tracking-widest bg-white w-fit px-4 py-2 rounded-lg shadow-sm">
                        <i data-lucide="external-link" class="w-3 h-3"></i>
                        Active Professional
                    </div>
                </div>
                <?php 
                    }
                } else {
                    // Show placeholders if no alumni data
                    for($i=0; $i<3; $i++) {
                ?>
                <div class="bg-slate-50 p-8 rounded-[2.5rem] border border-slate-100">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 bg-slate-200 rounded-2xl animate-pulse"></div>
                        <div class="space-y-2">
                            <div class="w-24 h-4 bg-slate-200 rounded animate-pulse"></div>
                            <div class="w-16 h-3 bg-slate-200 rounded animate-pulse"></div>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="w-full h-3 bg-slate-200 rounded animate-pulse"></div>
                        <div class="w-full h-3 bg-slate-200 rounded animate-pulse"></div>
                        <div class="w-2/3 h-3 bg-slate-200 rounded animate-pulse"></div>
                    </div>
                </div>
                <?php } } ?>
            </div>
        </div>
    </section>

    <!-- Location & Contact Section -->
    <section id="kontak" class="py-24 bg-slate-900 relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-primary/20 rounded-full blur-[100px]"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-amber-500/10 rounded-full blur-[100px]"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/5 rounded-lg mb-6 border border-white/10">
                        <span class="text-xs font-bold text-primary uppercase tracking-wider">Hubungi Kami</span>
                    </div>
                    <h2 class="text-4xl sm:text-5xl font-bold text-white mb-8">Mari Bergabung Bersama Kami</h2>
                    <p class="text-slate-400 mb-12 text-lg leading-relaxed">Punya pertanyaan mengenai pendaftaran atau program sekolah? Tim kami siap memberikan informasi lengkap untuk Anda.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                        <div class="space-y-8">
                            <div class="flex items-start gap-4 group">
                                <div class="w-12 h-12 bg-primary/20 rounded-xl flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all duration-300">
                                    <i data-lucide="map-pin" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Lokasi Sekolah</p>
                                    <p class="text-white text-sm font-medium leading-relaxed"><?php echo !empty($data_lembaga->alamat_lembaga) ? $data_lembaga->alamat_lembaga : 'Alamat sekolah belum diatur.' ?></p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4 group">
                                <div class="w-12 h-12 bg-primary/20 rounded-xl flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all duration-300">
                                    <i data-lucide="phone" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Layanan Telepon</p>
                                    <p class="text-white text-lg font-bold"><?php echo !empty($data_lembaga->notelp) ? $data_lembaga->notelp : '-' ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-8">
                            <div class="flex items-start gap-4 group">
                                <div class="w-12 h-12 bg-primary/20 rounded-xl flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all duration-300">
                                    <i data-lucide="mail" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Email Resmi</p>
                                    <p class="text-white text-sm font-medium"><?php echo !empty($data_lembaga->email) ? $data_lembaga->email : '-' ?></p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4 group">
                                <div class="w-12 h-12 bg-primary/20 rounded-xl flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all duration-300">
                                    <i data-lucide="clock" class="w-6 h-6"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Jam Kerja</p>
                                    <p class="text-white text-sm font-medium">Senin - Jumat, 07:00 - 15:00</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="relative group">
                    <div class="absolute -inset-4 bg-primary/20 rounded-[3rem] blur-2xl opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                    <div class="relative rounded-[2.5rem] overflow-hidden border-4 border-white/5 shadow-2xl h-[450px]">
                        <!-- Google Maps Interactive Placeholder -->
                        <div class="w-full h-full bg-slate-800 flex items-center justify-center relative">
                            <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&q=80" class="w-full h-full object-cover opacity-40 grayscale group-hover:grayscale-0 transition-all duration-700" alt="Map Preview">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
                            <div class="absolute text-center p-8 w-full">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl animate-bounce">
                                    <i data-lucide="map" class="w-8 h-8 text-primary"></i>
                                </div>
                                <p class="text-white font-bold text-xl mb-6">Lokasi Kampus Utama</p>
                                <a href="https://www.google.com/maps/search/<?php echo urlencode($data_lembaga->alamat_lembaga) ?>" target="_blank" class="px-10 py-4 bg-primary text-white font-bold rounded-pill hover:bg-white hover:text-primary transition-all duration-300 shadow-xl shadow-primary/20">
                                    Petunjuk Arah (GPS)
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 pt-24 pb-12 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl -mr-48 -mt-48"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl -ml-32 -mb-32"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 lg:gap-16 mb-16">
                <!-- Column 1: Brand & Contact -->
                <div class="space-y-10">
                    <div>
                        <div class="flex items-center gap-3 mb-8 group">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center group-hover:rotate-12 transition-transform shadow-lg shadow-white/5">
                                <img src="<?php echo $school_logo; ?>" alt="Logo" class="w-8 h-8 object-contain">
                            </div>
                            <div class="flex flex-col">
                                <span class="text-xl font-black text-white leading-tight uppercase tracking-wider"><?php echo isset($data_lembaga->nama_lembaga) ? $data_lembaga->nama_lembaga : 'Smart School'; ?></span>
                                <span class="text-[10px] font-bold text-primary tracking-[0.3em] uppercase">Smart Ecosystem</span>
                            </div>
                        </div>
                        <p class="text-slate-400 text-sm leading-relaxed max-w-sm">
                            <?php echo $data_lembaga->alamat_lembaga ?>, <?php echo $data_lembaga->kota_lembaga ?>, <?php echo $data_lembaga->provinsi_lembaga ?>
                        </p>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-center gap-4 group">
                            <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center group-hover:bg-primary transition-all">
                                <i data-lucide="phone" class="w-5 h-5 text-slate-400 group-hover:text-white transition-colors"></i>
                            </div>
                            <a href="tel:<?php echo $data_lembaga->notelp ?>" class="text-slate-300 font-bold hover:text-primary transition-colors"><?php echo $data_lembaga->notelp ?></a>
                        </div>
                        <div class="flex items-center gap-4 group">
                            <div class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center group-hover:bg-primary transition-all">
                                <i data-lucide="mail" class="w-5 h-5 text-slate-400 group-hover:text-white transition-colors"></i>
                            </div>
                            <a href="mailto:<?php echo $data_lembaga->email ?>" class="text-slate-300 font-bold hover:text-primary transition-colors"><?php echo $data_lembaga->email ?></a>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-white hover:bg-primary transition-all border border-white/5">
                            <i data-lucide="instagram" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-white hover:bg-primary transition-all border border-white/5">
                            <i data-lucide="facebook" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/5 rounded-xl flex items-center justify-center text-white hover:bg-primary transition-all border border-white/5">
                            <i data-lucide="youtube" class="w-5 h-5"></i>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Akses Siswa -->
                <div>
                    <h4 class="text-white font-black text-lg mb-10 relative inline-block">
                        Layanan Siswa
                        <span class="absolute -bottom-2 left-0 w-8 h-1 bg-primary rounded-full"></span>
                    </h4>
                    <ul class="space-y-4">
                        <li><a href="<?php echo base_url() ?>loginsiswa" class="text-slate-400 hover:text-white hover:translate-x-2 transition-all flex items-center gap-3 text-sm font-medium group"><i data-lucide="arrow-right" class="w-4 h-4 text-primary opacity-0 group-hover:opacity-100 transition-all -ml-6 group-hover:ml-0"></i> Portal Siswa Digital</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white hover:translate-x-2 transition-all flex items-center gap-3 text-sm font-medium group"><i data-lucide="arrow-right" class="w-4 h-4 text-primary opacity-0 group-hover:opacity-100 transition-all -ml-6 group-hover:ml-0"></i> Perpustakaan Elektronik</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white hover:translate-x-2 transition-all flex items-center gap-3 text-sm font-medium group"><i data-lucide="arrow-right" class="w-4 h-4 text-primary opacity-0 group-hover:opacity-100 transition-all -ml-6 group-hover:ml-0"></i> Bank Soal & Smartbook</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white hover:translate-x-2 transition-all flex items-center gap-3 text-sm font-medium group"><i data-lucide="arrow-right" class="w-4 h-4 text-primary opacity-0 group-hover:opacity-100 transition-all -ml-6 group-hover:ml-0"></i> Pengumuman Kelulusan</a></li>
                    </ul>
                </div>

                <!-- Column 3: Akses Staff -->
                <div>
                    <h4 class="text-white font-black text-lg mb-10 relative inline-block">
                        Portal Pegawai
                        <span class="absolute -bottom-2 left-0 w-8 h-1 bg-primary rounded-full"></span>
                    </h4>
                    <ul class="space-y-4">
                        <li><a href="<?php echo base_url() ?>loginguru" class="text-slate-400 hover:text-white hover:translate-x-2 transition-all flex items-center gap-3 text-sm font-medium group"><i data-lucide="arrow-right" class="w-4 h-4 text-primary opacity-0 group-hover:opacity-100 transition-all -ml-6 group-hover:ml-0"></i> Dashboard Guru</a></li>
                        <li><a href="<?php echo base_url() ?>login" class="text-slate-400 hover:text-white hover:translate-x-2 transition-all flex items-center gap-3 text-sm font-medium group"><i data-lucide="arrow-right" class="w-4 h-4 text-primary opacity-0 group-hover:opacity-100 transition-all -ml-6 group-hover:ml-0"></i> Admin Management</a></li>
                        <li><a href="<?php echo base_url() ?>loginbk" class="text-slate-400 hover:text-white hover:translate-x-2 transition-all flex items-center gap-3 text-sm font-medium group"><i data-lucide="arrow-right" class="w-4 h-4 text-primary opacity-0 group-hover:opacity-100 transition-all -ml-6 group-hover:ml-0"></i> Bimbingan Konseling</a></li>
                        <li><a href="<?php echo base_url() ?>loginekinerja" class="text-slate-400 hover:text-white hover:translate-x-2 transition-all flex items-center gap-3 text-sm font-medium group"><i data-lucide="arrow-right" class="w-4 h-4 text-primary opacity-0 group-hover:opacity-100 transition-all -ml-6 group-hover:ml-0"></i> E-Kinerja Pegawai</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="pt-12 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-slate-500 text-xs font-medium">
                    &copy; <?php echo date('Y') ?> <span class="text-slate-300 font-bold"><?php echo $data_lembaga->nama_lembaga; ?></span>. Built with <i data-lucide="heart" class="w-3 h-3 inline text-red-500 fill-red-500"></i> by Smart Ecosystem.
                </p>
                <div class="flex gap-8">
                    <a href="#" class="text-slate-500 hover:text-white text-xs font-bold transition-all uppercase tracking-widest">Privacy Policy</a>
                    <a href="#" class="text-slate-500 hover:text-white text-xs font-bold transition-all uppercase tracking-widest">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="<?php echo base_url() ?>assets/beranda/jquery.min.js"></script>
    <!-- <script src="<?php echo base_url() ?>assets/beranda/jquery-migrate-1.2.1.js"></script> -->
<script>hsjQuery = window['jQuery'];</script>
<script>
// Commented out HubSpot performance telemetry
/*
(function () {
    window.addEventListener('load', function () {
        setTimeout(function () {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', '/_hcms/perf', true);
            xhr.setRequestHeader("Content-type", "application/json");
            xhr.onreadystatechange = function () {
                // do nothing.
            };
            var connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
            function populateNetworkInfo(name, connection, info) {
                if (name in connection) {
                    info[name] = connection[name];
                }
            }
            var networkInfo = {};
            if (connection) {
                ['type', 'effectiveType', 'downlink', 'rtt'].forEach(function(name) {
                    populateNetworkInfo(name, connection, networkInfo);
                });
            }
            var perfData = {
                url: location.href,
                portal: 2828691,
                content: 39403979750,
                group: -1,
                connection: networkInfo,
                timing: performance.timing
            };
            xhr.send(JSON.stringify(perfData));
        }, 3000);  // Execute this 3 seconds after onload.
    });
})();
*/
</script>

<script>
var hsVars = hsVars || {}; hsVars['language'] = 'id';
</script>

<!-- HubSpot Scripts Commented Out -->
<!-- <script src="/hs/hsstatic/cos-i18n/static-1.53/bundles/project.js"></script> -->
<!-- <script src="https://www.ruangguru.com/hs-fs/hub/2828691/hub_generated/module_assets/39227318886/1648451980917/module_39227318886_header-homepage-ruangguru-2021.min.js"></script> -->
<!-- <script src="https://www.ruangguru.com/hs-fs/hub/2828691/hub_generated/module_assets/70765523748/1649657479255/module_70765523748_Module_Section_Kejar_Cita2mu_Testimoni_Pengguna_-_RG_Homepage_2022_AB_Test.min.js"></script> -->
<!-- <script src="https://www.ruangguru.com/hs-fs/hub/2828691/hub_generated/module_assets/71394810234/1650617129284/module_71394810234_content_homepage_RG_2021_for_2022_AB_Test_versi_B.min.js"></script> -->
<!-- <script src="https://www.ruangguru.com/hs-fs/hub/2828691/hub_generated/module_assets/71418200646/1650948576673/module_71418200646_Module_Promo_Yang_Seru_-_RG_Homepage_2022_AB_Test.min.js"></script> -->
<!-- <script src="https://www.ruangguru.com/hs-fs/hub/2828691/hub_generated/module_assets/62919019934/1646711963265/module_62919019934_Module_SEO_Box_Opsi_2_2022.min.js"></script> -->
<!-- <script src="https://www.ruangguru.com/hs-fs/hub/2828691/hub_generated/module_assets/39981680119/1649300055142/module_39981680119_Footer-ruangguru-2021-v2.min.js"></script> -->

<!-- Start of HubSpot Analytics Code -->
<script type="text/javascript">
var _hsq = _hsq || [];
</script>

<!-- <script type="text/javascript" id="hs-script-loader" async defer src="/hs/scriptloader/2828691.js?businessUnitId=0"></script> -->
<!-- End of HubSpot Analytics Code -->

<script type="text/javascript">
var hsVars = {
    ticks: 1651005035727,
    page_id: 39403979750,
    
    content_group_id: 0,
    portal_id: 2828691,
    app_hs_base_url: "https://app.hubspot.com",
    cp_hs_base_url: "https://cp.hubspot.com",
    language: "en",
    analytics_page_type: "landing-page",
    analytics_page_id: "39403979750",
    category_id: 1,
    folder_id: 0,
    is_hubspot_user: false
}
</script>


<!-- <script defer src="/hs/hsstatic/HubspotToolsMenu/static-1.128/js/index.js"></script> -->

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PVNLZFT" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

    <script>
        // Initialize Lucide Icons with a safety check
        function initIcons() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            } else {
                console.error('Lucide icons library not loaded');
            }
        }
        
        // Run on load and as early as possible
        document.addEventListener('DOMContentLoaded', initIcons);
        window.addEventListener('load', initIcons);
		var maxScVal = <?php echo $this->db->count_all_results('pendaftar'); ?>;
		var isc = parseInt($('.scVal').text());
		var tim;
		function run() {
			tim = setInterval(function() {
				if (isc >= maxScVal) {
					clearInterval(tim);
					return;
				}
				$('.scVal').text(++isc);
			}, 20);
		}
		run();
		//Counters
		// counter finished Projects
		var maxfPVal = <?php echo $this->db->count_all_results('guru'); ?>;
		var ifP = parseInt($('.fpVal').text());
		var timfP;
		function runfP() {
			timfP = setInterval(function() {

				if (ifP >= maxfPVal) {
					clearInterval(timfP);
					return;
				}
				$('.fpVal').text(++ifP);

			}, 250);
		}
		runfP();
		//finished Projects

		//counter Team Members
		var maxtMVal = <?php echo $this->db->count_all_results('rapormapel'); ?>;
		var itm = parseInt($('.tMVal').text());
		var timtM;
		function runtM() {
			timtM = setInterval(function() {
				if (itm >= maxtMVal) {
					clearInterval(timtM);
					return;
				}
				$('.tMVal').text(++itm);
			}, 600);
		}
		runtM();
		//Team Members

		//counter blog post
		var maxbPVal = <?php echo $this->db->count_all_results('alumni'); ?>;
		var ibP = parseInt($('.bPVal').text());
		var timbP;
		function runbP() {
			timbP = setInterval(function() {
				if (ibP >= maxbPVal) {
					clearInterval(timbP);
					return;
				}
				$('.bPVal').text(++ibP);

			}, 300);
		}
		runbP();
		//blog post
		</script>

    <!-- ========================================== -->
    <!--          MOBILE MENU DRAWER SYSTEM         -->
    <!-- ========================================== -->
    <!-- Mobile Menu Drawer Backdrop -->
    <div id="mobile-menu-backdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[9998] opacity-0 pointer-events-none transition-opacity duration-300"></div>

    <!-- Mobile Menu Drawer Content -->
    <div id="mobile-menu-drawer" class="fixed top-0 right-0 w-full max-w-sm h-full bg-white z-[9999] shadow-2xl border-l border-slate-100 transform translate-x-full transition-transform duration-300 flex flex-col">
        <!-- Drawer Header -->
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center shadow-inner">
                    <img src="<?php echo $school_logo; ?>" alt="Logo" class="w-6 h-6 object-contain">
                </div>
                <div class="flex flex-col">
                    <span class="text-base font-black text-slate-900 leading-none"><?php echo $res->nama_lembaga; ?></span>
                    <span class="text-[9px] font-bold text-primary tracking-widest mt-1 uppercase">SMART ECOSYSTEM</span>
                </div>
            </div>
            <button id="mobile-menu-close" class="p-2 text-slate-500 hover:bg-slate-100 rounded-xl transition-colors">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Drawer Content (Scrollable) -->
        <div class="flex-1 overflow-y-auto px-6 py-6 space-y-6">
            <!-- Nav Links -->
            <div class="space-y-3">
                <a href="<?php echo base_url() ?>" class="flex items-center gap-3 text-sm font-bold text-primary p-3 bg-primary/5 rounded-xl transition-colors">
                    <i data-lucide="home" class="w-4 h-4 text-primary"></i> Home
                </a>

                <!-- Profil Accordion -->
                <div class="space-y-1">
                    <button class="w-full flex items-center justify-between text-sm font-bold text-slate-700 p-3 hover:bg-slate-50 rounded-xl transition-colors mobile-accordion-toggle">
                        <span class="flex items-center gap-3">
                            <i data-lucide="info" class="w-4 h-4 text-slate-400"></i> Profil
                        </span>
                        <i data-lucide="chevron-down" class="w-4 h-4 transform transition-transform duration-200"></i>
                    </button>
                    <div class="hidden pl-10 pr-2 space-y-1 bg-slate-50/50 rounded-xl py-1">
                        <a href="#" class="block py-2 text-xs font-bold text-slate-600 hover:text-primary transition-colors">Tentang Kami</a>
                        <a href="#" class="block py-2 text-xs font-bold text-slate-600 hover:text-primary transition-colors">Visi & Misi</a>
                        <a href="#" class="block py-2 text-xs font-bold text-slate-600 hover:text-primary transition-colors">Struktur Organisasi</a>
                    </div>
                </div>

                <!-- Layanan Siswa Accordion -->
                <div class="space-y-1">
                    <button class="w-full flex items-center justify-between text-sm font-bold text-slate-700 p-3 hover:bg-slate-50 rounded-xl transition-colors mobile-accordion-toggle">
                        <span class="flex items-center gap-3">
                            <i data-lucide="layers" class="w-4 h-4 text-slate-400"></i> Layanan Siswa
                        </span>
                        <i data-lucide="chevron-down" class="w-4 h-4 transform transition-transform duration-200"></i>
                    </button>
                    <div class="hidden pl-10 pr-2 space-y-1 bg-slate-50/50 rounded-xl py-1">
                        <?php foreach($datamenusiswa as $menu){ ?>
                        <a href="<?php echo base_url() ?><?php echo $menu->url ?>" class="block py-2 text-xs font-bold text-slate-600 hover:text-primary transition-colors">
                            <?php echo $menu->nama_menu ?>
                        </a>
                        <?php } ?>
                    </div>
                </div>

                <!-- Pegawai & Staff Accordion -->
                <div class="space-y-1">
                    <button class="w-full flex items-center justify-between text-sm font-bold text-slate-700 p-3 hover:bg-slate-50 rounded-xl transition-colors mobile-accordion-toggle">
                        <span class="flex items-center gap-3">
                            <i data-lucide="shield-check" class="w-4 h-4 text-slate-400"></i> Pegawai & Staff
                        </span>
                        <i data-lucide="chevron-down" class="w-4 h-4 transform transition-transform duration-200"></i>
                    </button>
                    <div class="hidden pl-10 pr-2 space-y-1 bg-slate-50/50 rounded-xl py-1">
                        <a href="<?php echo base_url() ?>login" class="block py-2 text-xs font-bold text-slate-600 hover:text-primary transition-colors">Admin Utama</a>
                        <a href="<?php echo base_url() ?>loginbendahara" class="block py-2 text-xs font-bold text-slate-600 hover:text-primary transition-colors">Bendahara</a>
                        <a href="<?php echo base_url() ?>loginbk" class="block py-2 text-xs font-bold text-slate-600 hover:text-primary transition-colors">Guru BK</a>
                        <a href="<?php echo base_url() ?>loginsarpras" class="block py-2 text-xs font-bold text-slate-600 hover:text-primary transition-colors">Sarana Prasarana</a>
                        <a href="<?php echo base_url() ?>loginrest" class="block py-2 text-xs font-bold text-slate-600 hover:text-primary transition-colors">Resepsionis</a>
                        <a href="<?php echo base_url() ?>loginekinerja" class="block py-2 text-xs font-bold text-slate-600 hover:text-primary transition-colors">E-Kinerja</a>
                    </div>
                </div>

                <a href="<?php echo base_url() ?>beranda/bukutamu" class="flex items-center gap-3 text-sm font-bold text-slate-700 p-3 hover:bg-slate-50 rounded-xl transition-colors">
                    <i data-lucide="book-open" class="w-4 h-4 text-slate-400"></i> Buku Tamu
                </a>
            </div>

            <!-- Action Buttons inside Drawer -->
            <div class="pt-6 border-t border-slate-100 space-y-3">
                <a href="<?php echo base_url() ?>ppdb" class="w-full py-3.5 text-center text-sm font-extrabold text-white bg-amber-500 hover:bg-amber-600 rounded-xl shadow-lg shadow-amber-500/20 block uppercase tracking-wider transition-all">
                    PPDB Online
                </a>
                <a href="<?php echo base_url() ?>loginguru" class="w-full py-3.5 text-center text-sm font-extrabold text-white bg-primary hover:bg-blue-700 rounded-xl shadow-lg shadow-primary/20 block uppercase tracking-wider transition-all">
                    Login Guru
                </a>
            </div>
        </div>

        <!-- Drawer Footer -->
        <div class="p-6 border-t border-slate-100 bg-slate-50 text-center">
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">&copy; <?php echo date('Y') ?> <?php echo $res->nama_lembaga; ?></p>
        </div>
    </div>

    <!-- Mobile Drawer Event Handlers Script -->
    <script>
        $(document).ready(function() {
            // Initialize Lucide Icons for the entire page
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // Toggle Mobile Menu Drawer
            const $backdrop = $('#mobile-menu-backdrop');
            const $drawer = $('#mobile-menu-drawer');
            const $toggle = $('#mobile-menu-toggle');
            const $close = $('#mobile-menu-close');

            function openDrawer() {
                $backdrop.removeClass('opacity-0 pointer-events-none').addClass('opacity-100');
                $drawer.removeClass('translate-x-full');
                $('body').addClass('overflow-hidden');
                // Ensure icons are loaded inside the drawer
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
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
                e.preventDefault();
                closeDrawer();
            });

            // Toggle Mobile Accordions
            $('.mobile-accordion-toggle').on('click', function(e) {
                e.preventDefault();
                const $button = $(this);
                const $content = $button.next();
                const $chevron = $button.find('.lucide-chevron-down');

                // Toggle visibility with slide transition
                $content.slideToggle(200);
                
                // Rotate chevron icon
                $chevron.toggleClass('rotate-180');
            });
        });
    </script>
    
    <!-- Generated by the HubSpot Template Builder - template version 1.03 -->

</body></html>