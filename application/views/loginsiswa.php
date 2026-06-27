<!DOCTYPE html>
<html lang="id">
<head>
    <?php $res = $data_profil[0]; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Login | <?php echo $res->nama_lembaga; ?></title>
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
        .glass { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .bg-login { background: linear-gradient(135deg, #3d5ee1 0%, #113B9C 100%); }
    </style>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-6xl w-full bg-white rounded-[2.5rem] shadow-2xl shadow-primary/10 overflow-hidden flex flex-col md:flex-row min-h-[700px]">
        
        <!-- Welcome Section (Left) -->
        <div class="hidden md:flex md:w-1/2 bg-login relative p-12 flex-col justify-between text-white overflow-hidden">
            <!-- Decorations -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/10 rounded-full -ml-32 -mb-32"></div>
            
            <div class="relative z-10">
                <a href="<?php echo base_url() ?>" class="flex items-center gap-3 mb-12">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center">
                        <img src="<?php echo base_url() ?>upload/<?php echo $res->logo; ?>" alt="Logo" class="w-8 h-8 object-contain">
                    </div>
                    <span class="text-xl font-bold transition-all hover:tracking-wider"><?php echo $res->nama_lembaga; ?></span>
                </a>
                
                <h1 class="text-4xl lg:text-5xl font-bold mb-6 leading-tight">Selamat Datang di Portal Peserta Didik</h1>
                <p class="text-white/80 text-lg leading-relaxed">Akses semua layanan digital sekolah, mulai dari materi pembelajaran hingga hasil evaluasi dalam satu genggaman.</p>
            </div>

            <div class="relative z-10 animate-bounce mt-8">
                <div class="flex items-center gap-4">
                    <div class="flex -space-x-3">
                        <img src="https://i.pravatar.cc/40?u=1" class="w-10 h-10 rounded-full border-2 border-white" alt="">
                        <img src="https://i.pravatar.cc/40?u=2" class="w-10 h-10 rounded-full border-2 border-white" alt="">
                        <img src="https://i.pravatar.cc/40?u=3" class="w-10 h-10 rounded-full border-2 border-white" alt="">
                    </div>
                    <p class="text-xs font-medium">Bergabung dengan +500 siswa lainnya</p>
                </div>
            </div>

            <!-- Footer Image -->
            <div class="absolute bottom-0 right-0 w-3/4 opacity-20 transform translate-x-12 translate-y-12">
                <i data-lucide="graduation-cap" class="w-64 h-64 text-white"></i>
            </div>
        </div>

        <!-- Login Form Section (Right) -->
        <div class="w-full md:w-1/2 p-8 md:p-16 lg:p-24 flex flex-col justify-center">
            <div class="mb-12">
                <h2 class="text-3xl font-bold text-slate-800 mb-2">Masuk Akun</h2>
                <p class="text-slate-500">Silakan masukkan akun Anda untuk melanjutkan.</p>
            </div>

            <form action="<?php echo base_url() ?>loginsiswa" method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Username / NISN</label>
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
                        <p class="text-sm text-red-700 font-medium"><?php echo $error; ?></p>
                    </div>
                <?php endif; ?>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" class="w-5 h-5 border-2 border-slate-300 rounded text-primary focus:ring-primary">
                        <span class="text-sm text-slate-600 group-hover:text-slate-800">Ingat Saya</span>
                    </label>
                    <a href="#" class="text-sm font-bold text-primary hover:underline">Lupa Password?</a>
                </div>

                <button type="submit" class="w-full py-4 bg-primary text-white rounded-2xl font-bold text-lg shadow-xl shadow-primary/20 hover:bg-primary/90 hover:-translate-y-1 transition-all active:scale-95 flex items-center justify-center gap-3">
                    Masuk Sekarang
                    <i data-lucide="move-right" class="w-5 h-5"></i>
                </button>
            </form>

            <div class="mt-12 text-center">
                <p class="text-slate-500 text-sm">Perlu bantuan akses? <a href="#" class="text-primary font-bold hover:underline">Hubungi Tim IT Sekolah</a></p>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>