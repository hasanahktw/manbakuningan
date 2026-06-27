<!DOCTYPE html>
<html lang="id">
<head>
    <?php $res = $data_profil[0]; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sarpras Login | <?php echo $res->nama_lembaga; ?></title>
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
        .bg-login { background: linear-gradient(135deg, #10b981 0%, #047857 100%); }
    </style>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-6xl w-full bg-white rounded-[2.5rem] shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[700px]">
        
        <!-- Left Section -->
        <div class="hidden md:flex md:w-1/2 bg-login relative p-12 flex-col justify-between text-white overflow-hidden">
            <div class="relative z-10">
                <a href="<?php echo base_url() ?>" class="flex items-center gap-3 mb-12">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center">
                        <img src="<?php echo base_url() ?>upload/<?php echo $res->logo; ?>" alt="Logo" class="w-8 h-8 object-contain">
                    </div>
                    <span class="text-xl font-bold"><?php echo $res->nama_lembaga; ?></span>
                </a>
                <h1 class="text-4xl lg:text-5xl font-bold mb-6 leading-tight">Manajemen Sarana & Prasarana</h1>
                <p class="text-white/80 text-lg leading-relaxed">Kelola aset, fasilitas, dan inventaris sekolah dengan sistem pencatatan digital yang akurat.</p>
            </div>
            <div class="absolute bottom-0 right-0 w-3/4 opacity-10 transform translate-x-12 translate-y-12">
                <i data-lucide="building-2" class="w-64 h-64 text-white"></i>
            </div>
        </div>

        <!-- Right Section -->
        <div class="w-full md:w-1/2 p-8 md:p-16 lg:p-24 flex flex-col justify-center">
            <div class="mb-12">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-teal-50 text-teal-600 rounded-lg mb-4 font-bold text-xs uppercase tracking-widest">
                    <i data-lucide="package" class="w-4 h-4"></i>
                    Asset Management
                </div>
                <h2 class="text-3xl font-bold text-slate-800 mb-2">Login Sarpras</h2>
                <p class="text-slate-500">Silakan masuk untuk mengelola fasilitas sekolah.</p>
            </div>

            <form action="<?php echo base_url() ?>loginsarpras" method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Username</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-teal-600 transition-colors">
                            <i data-lucide="user" class="w-5 h-5"></i>
                        </div>
                        <input type="text" name="username" placeholder="Masukkan username" class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all text-slate-700" required>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-teal-600 transition-colors">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                        </div>
                        <input type="password" name="password" placeholder="••••••••" class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all text-slate-700" required>
                    </div>
                </div>

                <?php if(isset($error)): ?>
                    <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-xl">
                        <p class="text-sm text-red-700 font-medium"><?php echo is_array($error) ? implode(' ', $error) : $error; ?></p>
                    </div>
                <?php endif; ?>

                <button type="submit" class="w-full py-4 bg-teal-600 text-white rounded-2xl font-bold text-lg shadow-xl shadow-teal-500/20 hover:bg-teal-700 transition-all active:scale-95 flex items-center justify-center gap-3">
                    Akses Sistem
                    <i data-lucide="database" class="w-5 h-5"></i>
                </button>
            </form>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>