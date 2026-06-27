<!DOCTYPE html>
<html lang="id">
<head>
    <?php $res = $data_profil[0]; $data_lembaga = $res; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Library Login | <?php echo $res->nama_lembaga; ?></title>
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
                    }
                }
            }
        }
    </script>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .bg-login { background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%); }
    </style>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-6xl w-full bg-white rounded-[2.5rem] shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[700px]">
        
        <!-- Welcome Section (Left) -->
        <div class="hidden md:flex md:w-1/2 bg-login relative p-12 flex-col justify-between text-white overflow-hidden">
            <div class="relative z-10">
                <a href="<?php echo base_url() ?>" class="flex items-center gap-3 mb-12">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center">
                        <img src="<?php echo base_url() ?>upload/<?php echo $res->logo; ?>" alt="Logo" class="w-8 h-8 object-contain">
                    </div>
                    <span class="text-xl font-bold"><?php echo $res->nama_lembaga; ?></span>
                </a>
                
                <h1 class="text-4xl lg:text-5xl font-bold mb-6 leading-tight">Digital Library System</h1>
                <p class="text-white/70 text-lg leading-relaxed">Akses ribuan koleksi buku digital, literasi, dan referensi akademik dalam satu platform modern.</p>
            </div>

            <div class="relative z-10 p-8 bg-blue-900/50 backdrop-blur-md rounded-3xl border border-white/10 mt-8">
                <div class="flex items-center gap-4 mb-3">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center">
                        <i data-lucide="book-open" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="font-bold">E-Library Portal</span>
                </div>
                <p class="text-sm text-white/60">Gunakan akun pengelola untuk manajemen koleksi dan sirkulasi buku.</p>
            </div>

            <div class="absolute bottom-0 right-0 w-3/4 opacity-10 transform translate-x-12 translate-y-12 rotate-12">
                <i data-lucide="library" class="w-64 h-64 text-white"></i>
            </div>
        </div>

        <!-- Login Form Section (Right) -->
        <div class="w-full md:w-1/2 p-8 md:p-16 lg:p-24 flex flex-col justify-center">
            <div class="mb-12">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-blue-50 text-blue-600 rounded-lg mb-4 font-bold text-xs uppercase tracking-widest">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                    Management Access
                </div>
                <h2 class="text-3xl font-bold text-slate-800 mb-2">Login Pengelola</h2>
                <p class="text-slate-500">Akses panel kontrol perpustakaan sekolah.</p>
            </div>

            <form action="<?php echo base_url() ?>loginperpustakaan" method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Username</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary transition-colors">
                            <i data-lucide="user" class="w-5 h-5"></i>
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
                            <i data-lucide="key" class="w-5 h-5"></i>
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

                <button type="submit" class="w-full py-4 bg-blue-700 text-white rounded-2xl font-bold text-lg shadow-xl hover:bg-blue-800 transition-all active:scale-95 flex items-center justify-center gap-3">
                    Masuk Ke Panel
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </button>
            </form>

            <div class="mt-12 grid grid-cols-2 gap-4">
                <a href="<?php echo base_url() ?>kunjunganperpustakaan" class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-white hover:shadow-lg transition-all text-center">
                    <i data-lucide="book-open-check" class="w-6 h-6 text-primary mx-auto mb-2"></i>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Buku Kunjungan</span>
                </a>
                <a href="<?php echo base_url() ?>" class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-white hover:shadow-lg transition-all text-center">
                    <i data-lucide="home" class="w-6 h-6 text-slate-400 mx-auto mb-2"></i>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Branda Utama</span>
                </a>
            </div>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>