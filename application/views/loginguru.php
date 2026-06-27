<!DOCTYPE html>
<html lang="id">
<head>
    <?php $res = $data_profil[0]; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guru Login | <?php echo $res->nama_lembaga; ?></title>
    <link rel="shortcut icon" href="<?php echo base_url() ?>upload/<?php echo $res->logo; ?>">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3d5ee1',
                        secondary: '#f0f3ff',
                    },
                    borderRadius: {
                        'pill': '50px',
                        'custom': '2rem',
                    }
                }
            }
        }
    </script>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .bg-login { background: linear-gradient(135deg, #1e293b 0%, #334155 100%); }
    </style>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-6xl w-full bg-white rounded-[2.5rem] shadow-2xl shadow-primary/10 overflow-hidden flex flex-col md:flex-row min-h-[700px]">
        
        <!-- Welcome Section (Left) -->
        <div class="hidden md:flex md:w-1/2 bg-login relative p-12 flex-col justify-between text-white overflow-hidden">
            <!-- Decorations -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/5 rounded-full -ml-32 -mb-32"></div>
            
            <div class="relative z-10">
                <a href="<?php echo base_url() ?>" class="flex items-center gap-3 mb-12">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center">
                        <img src="<?php echo base_url() ?>upload/<?php echo $res->logo; ?>" alt="Logo" class="w-8 h-8 object-contain">
                    </div>
                    <span class="text-xl font-bold"><?php echo $res->nama_lembaga; ?></span>
                </a>
                
                <h1 class="text-4xl lg:text-5xl font-bold mb-6 leading-tight">Portal Guru & Karyawan</h1>
                <p class="text-white/70 text-lg leading-relaxed">Kelola pembelajaran, absensi, dan administrasi sekolah dengan efisien melalui sistem terintegrasi Smartschool.</p>
            </div>

            <div class="relative z-10 p-8 bg-white/5 backdrop-blur-sm rounded-3xl border border-white/10 mt-8">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center">
                         <i data-lucide="check-circle" class="w-6 h-6 text-white"></i>
                    </div>
                    <span class="font-bold">Akses Terverifikasi</span>
                </div>
                <p class="text-sm text-white/60">Gunakan akun resmi yang telah diberikan oleh operator sekolah untuk menjaga keamanan data.</p>
            </div>

            <!-- Footer Image -->
            <div class="absolute bottom-0 right-0 w-3/4 opacity-10 transform translate-x-12 translate-y-12 rotate-12">
                <i data-lucide="briefcase" class="w-64 h-64 text-white"></i>
            </div>
        </div>

        <!-- Login Form Section (Right) -->
        <div class="w-full md:w-1/2 p-8 md:p-16 lg:p-24 flex flex-col justify-center">
            <div class="mb-12">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-100 rounded-lg mb-4 text-slate-600 font-bold text-xs uppercase tracking-widest">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    Teacher Portal
                </div>
                <h2 class="text-3xl font-bold text-slate-800 mb-2">Masuk Akun Guru</h2>
                <p class="text-slate-500">Gunakan kredensial Anda untuk mengakses panel guru.</p>
            </div>

            <form action="<?php echo base_url() ?>loginguru" method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Username / Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary transition-colors">
                            <i data-lucide="user-check" class="w-5 h-5"></i>
                        </div>
                        <input type="text" name="username" placeholder="Masukkan username" class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-slate-700" required>
                    </div>
                    <?php if(form_error('username')): ?>
                        <p class="mt-2 text-xs text-red-500 font-medium"><?php echo strip_tags(form_error('username')); ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary transition-colors">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                        </div>
                        <input type="password" name="password" placeholder="••••••••" class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all text-slate-700" required>
                    </div>
                    <?php if(form_error('password')): ?>
                        <p class="mt-2 text-xs text-red-500 font-medium"><?php echo strip_tags(form_error('password')); ?></p>
                    <?php endif; ?>
                </div>

                <?php if(isset($error)): ?>
                    <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-xl">
                        <p class="text-sm text-red-700 font-medium"><?php echo is_array($error) ? implode(' ', $error) : $error; ?></p>
                    </div>
                <?php endif; ?>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" class="w-5 h-5 border-2 border-slate-300 rounded text-primary focus:ring-primary">
                        <span class="text-sm text-slate-600 group-hover:text-slate-800">Sesi Panjang</span>
                    </label>
                    <a href="#" class="text-sm font-bold text-primary hover:underline">Butuh Bantuan?</a>
                </div>

                <button type="submit" class="w-full py-4 bg-slate-800 text-white rounded-2xl font-bold text-lg shadow-xl hover:bg-slate-900 hover:-translate-y-1 transition-all active:scale-95 flex items-center justify-center gap-3">
                    Masuk Ke Panel
                    <i data-lucide="log-in" class="w-5 h-5"></i>
                </button>
            </form>

            <div class="mt-12 text-center">
                <p class="text-slate-500 text-sm">Kembali ke <a href="<?php echo base_url() ?>" class="text-primary font-bold hover:underline text-sm uppercase tracking-wider">Halaman Utama</a></p>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>