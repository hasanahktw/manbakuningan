<!DOCTYPE html>
<html lang="id">
<head>
    <?php $res = $data_profil[0]; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | <?php echo $res->nama_lembaga; ?></title>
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
        .bg-login { background: linear-gradient(135deg, #475569 0%, #1e293b 100%); }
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
                
                <h1 class="text-4xl lg:text-5xl font-bold mb-6 leading-tight">Control Center Administrator</h1>
                <p class="text-white/70 text-lg leading-relaxed">Manajemen terpusat untuk seluruh ekosistem Smartschool. Kendalikan data dan pengaturan sekolah Anda di sini.</p>
            </div>

            <div class="relative z-10 p-8 bg-white/5 backdrop-blur-md rounded-3xl border border-white/10 mt-8">
                <div class="flex items-center gap-4 mb-2">
                    <i data-lucide="shield-alert" class="w-6 h-6 text-amber-400"></i>
                    <span class="font-bold underline decoration-amber-400/50">Akses Terbatas</span>
                </div>
                <p class="text-xs text-white/50 leading-relaxed uppercase tracking-tighter">Hanya untuk petugas resmi dengan otorisasi khusus.</p>
            </div>

            <div class="absolute bottom-0 right-0 w-3/4 opacity-10 transform translate-x-12 translate-y-12">
                <i data-lucide="settings" class="w-64 h-64 text-white"></i>
            </div>
        </div>

        <!-- Login Form Section (Right) -->
        <div class="w-full md:w-1/2 p-8 md:p-16 lg:p-24 flex flex-col justify-center">
            <div class="mb-12">
                <h2 class="text-3xl font-bold text-slate-800 mb-2 font-mono uppercase tracking-tighter">Admin Auth</h2>
                <p class="text-slate-500">Sistem keamanan tingkat tinggi Smartschool.</p>
            </div>

            <form action="<?php echo base_url() ?>login" method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Admin Username</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-slate-900 transition-colors">
                            <i data-lucide="user-cog" class="w-5 h-5"></i>
                        </div>
                        <input type="text" name="username" placeholder="Masukkan ID admin" class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-slate-900/5 focus:border-slate-900 transition-all text-slate-700 font-medium" required>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Security Key / Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-slate-900 transition-colors">
                            <i data-lucide="key" class="w-5 h-5"></i>
                        </div>
                        <input type="password" name="password" placeholder="••••••••" class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-slate-900/5 focus:border-slate-900 transition-all text-slate-700 font-medium" required>
                    </div>
                </div>

                <?php if(isset($error)): ?>
                    <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-xl">
                        <p class="text-sm text-red-700 font-medium"><?php echo is_array($error) ? implode(' ', $error) : $error; ?></p>
                    </div>
                <?php endif; ?>

                <button type="submit" class="w-full py-4 bg-slate-900 text-white rounded-2xl font-bold text-lg shadow-2xl hover:bg-black hover:-translate-y-1 transition-all active:scale-95 flex items-center justify-center gap-3">
                    Buka Panel Admin
                    <i data-lucide="unlock" class="w-5 h-5"></i>
                </button>
            </form>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>