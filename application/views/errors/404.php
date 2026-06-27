<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <link rel="icon" href="<?php echo base_url() ?>resources/images/mts1surakarta.png" type="image/x-icon">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    animation: {
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'spin-slow': 'spin 30s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-15px)' },
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        /* Custom styles for animations and glow effects */
        .neon-glow {
            text-shadow: 0 0 20px rgba(99, 102, 241, 0.4), 0 0 40px rgba(168, 85, 247, 0.2);
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center overflow-hidden relative font-sans">
    
    <!-- Interactive Background Stars Canvas -->
    <canvas id="stars-canvas" class="absolute inset-0 z-0 pointer-events-none"></canvas>
    
    <!-- Glow Background Blobs -->
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-[120px] -translate-x-1/2 -translate-y-1/2 animate-pulse-slow"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-purple-600/10 rounded-full blur-[120px] translate-x-1/2 translate-y-1/2 animate-pulse-slow" style="animation-delay: 2s;"></div>

    <!-- Main Container -->
    <div class="max-w-2xl w-full mx-auto px-6 relative z-10 text-center">
        <!-- Animated 404 and Compass Illustration -->
        <div class="relative inline-block mb-8 animate-float">
            <!-- Glowing background aura -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full blur-3xl opacity-20 scale-125"></div>
            
            <!-- Compass SVG -->
            <div class="relative z-10 w-48 h-48 mx-auto flex items-center justify-center">
                <svg class="w-full h-full text-indigo-400/70 animate-spin-slow" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Outer Ring -->
                    <circle cx="50" cy="50" r="45" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 3"/>
                    <circle cx="50" cy="50" r="40" stroke="currentColor" stroke-width="2"/>
                    <!-- Ticks -->
                    <line x1="50" y1="10" x2="50" y2="15" stroke="currentColor" stroke-width="2"/>
                    <line x1="50" y1="85" x2="50" y2="90" stroke="currentColor" stroke-width="2"/>
                    <line x1="10" y1="50" x2="15" y2="50" stroke="currentColor" stroke-width="2"/>
                    <line x1="85" y1="50" x2="90" y2="50" stroke="currentColor" stroke-width="2"/>
                    <!-- Cardinal Directions -->
                    <text x="50" y="24" fill="currentColor" font-size="8" font-weight="900" text-anchor="middle">N</text>
                    <text x="50" y="82" fill="currentColor" font-size="8" font-weight="900" text-anchor="middle">S</text>
                    <text x="78" y="53" fill="currentColor" font-size="8" font-weight="900" text-anchor="middle">E</text>
                    <text x="22" y="53" fill="currentColor" font-size="8" font-weight="900" text-anchor="middle">W</text>
                </svg>
                <!-- Static Compass Needle -->
                <div class="absolute z-20 inset-0 flex items-center justify-center">
                    <svg class="w-24 h-24 text-rose-500 drop-shadow-[0_0_8px_rgba(244,63,94,0.6)]" viewBox="0 0 100 100" fill="currentColor">
                        <polygon points="50,15 56,50 50,45" />
                        <polygon points="50,85 56,50 50,45" class="opacity-40" />
                        <polygon points="50,15 44,50 50,45" />
                        <polygon points="50,85 44,50 50,45" class="opacity-40" />
                        <circle cx="50" cy="50" r="4" class="text-white" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Glass Panel Content -->
        <div class="glass-panel p-8 md:p-12 rounded-[2.5rem] shadow-2xl relative overflow-hidden">
            <!-- Glow Accent line -->
            <div class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-transparent via-blue-500 to-transparent"></div>
            
            <h1 class="text-7xl md:text-8xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-400 to-purple-500 tracking-wider neon-glow mb-4">
                404
            </h1>
            
            <h2 class="text-2xl font-bold text-slate-100 mb-4">
                Oops! Halaman Tidak Ditemukan
            </h2>
            
            <p class="text-slate-400 text-sm md:text-base leading-relaxed mb-8 max-w-md mx-auto">
                Sepertinya Anda tersesat di ruang siber. Halaman yang Anda cari tidak tersedia atau telah dipindahkan ke alamat lain.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="<?php echo base_url() ?>" class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/20 hover:scale-105 transition-all flex items-center justify-center gap-2 group">
                    <i data-lucide="home" class="w-4 h-4"></i>
                    Kembali ke Beranda
                </a>
                <a href="javascript:history.back()" class="w-full sm:w-auto px-8 py-4 bg-slate-900 text-slate-300 font-bold rounded-xl border border-slate-800 hover:text-white hover:bg-slate-800 transition-all flex items-center justify-center gap-2">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali Sebelumnya
                </a>
            </div>
        </div>
        
        <!-- Info Footer -->
        <div class="mt-12 text-center text-xs text-slate-500 font-medium">
            <p class="uppercase tracking-widest">&copy; <?php echo date('Y') ?> <?php echo isset($res->nama_lembaga) ? $res->nama_lembaga : 'Smartschool'; ?>. All Rights Reserved.</p>
        </div>
    </div>

    <!-- Canvas Star Field script -->
    <script>
        const canvas = document.getElementById('stars-canvas');
        const ctx = canvas.getContext('2d');
        
        let width = canvas.width = window.innerWidth;
        let height = canvas.height = window.innerHeight;
        
        const stars = [];
        const numStars = 100;
        
        for (let i = 0; i < numStars; i++) {
            stars.push({
                x: Math.random() * width,
                y: Math.random() * height,
                r: Math.random() * 1.5 + 0.5,
                alpha: Math.random(),
                speed: Math.random() * 0.02 + 0.005
            });
        }
        
        function animate() {
            ctx.clearRect(0, 0, width, height);
            ctx.fillStyle = '#ffffff';
            
            for (let i = 0; i < numStars; i++) {
                const s = stars[i];
                ctx.beginPath();
                ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
                ctx.globalAlpha = Math.abs(Math.sin(s.alpha));
                ctx.fill();
                
                s.alpha += s.speed;
                
                // slow move up
                s.y -= s.speed * 10;
                if (s.y < 0) {
                    s.y = height;
                    s.x = Math.random() * width;
                }
            }
            
            requestAnimationFrame(animate);
        }
        
        animate();
        
        window.addEventListener('resize', () => {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        });

        // Initialize Lucide Icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</body>
</html>
