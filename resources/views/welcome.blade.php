<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiara Art - Modern Gallery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap');

        :root {
            --primary: #C08261;
            --primary-light: #E2C7B8;
            --bg-light: #FFFFFF;
            --bg-soft: #FDF8F5;
            --text-dark: #42322A;
            --text-muted: #8E7A70;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background-color: var(--bg-soft);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(192, 130, 97, 0.1);
        }

        .modern-button {
            background: var(--primary);
            box-shadow: 0 10px 20px -5px rgba(192, 130, 97, 0.4);
        }

        .hide-scrollbar::-webkit-scrollbar { display: none; }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-up { animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        @keyframes scaleOut {
            from { transform: scale(1.1); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        .animate-scale { animation: scaleOut 1s ease-out forwards; }
    </style>
</head>
<body class="max-w-md mx-auto min-h-screen relative">

    <!-- 1. MODERN SPLASH SCREEN -->
    <div id="splash-screen" class="fixed inset-0 z-[100] bg-white flex flex-col items-center justify-center transition-opacity duration-700">
        <div class="text-center animate-scale">
            <h1 class="text-4xl font-bold tracking-tighter text-[#C08261] mb-2">KIARA<span class="text-[#42322A]">ART</span></h1>
            <div class="w-12 h-1 bg-[#C08261] mx-auto rounded-full"></div>
            <p class="text-xs text-slate-400 mt-6 tracking-[0.3em] font-light uppercase">Seni & Kreativitas</p>
        </div>
    </div>

    <!-- 2. MODERN AUTH SCREEN -->
    <div id="auth-screen" class="hidden min-h-screen flex flex-col justify-end p-6 bg-[#FDF8F5]">
        <div class="mb-10 animate-up">
            <h2 class="text-4xl font-bold leading-tight mb-2 text-[#42322A]">Jelajahi<br>Dunia Visual.</h2>
            <p class="text-[#8E7A70]">Masuk untuk melihat koleksi pilihan.</p>
        </div>

        <div id="login-form" class="space-y-4 animate-up" style="animation-delay: 0.2s;">
            <div class="space-y-3">
                <input type="email" placeholder="Email" class="w-full bg-white border border-[#C08261]/20 rounded-2xl py-5 px-6 focus:border-[#C08261] transition-all outline-none text-[#42322A] font-medium shadow-sm">
                <input type="password" placeholder="Kata Sandi" class="w-full bg-white border border-[#C08261]/20 rounded-2xl py-5 px-6 focus:border-[#C08261] transition-all outline-none text-[#42322A] font-medium shadow-sm">
            </div>

            <button onclick="navigateTo('dashboard')" class="w-full modern-button text-white font-bold py-5 rounded-2xl transition-transform active:scale-95 text-lg shadow-lg">
                Masuk Sekarang
            </button>

            <div class="flex items-center justify-between py-4">
                <p class="text-sm text-[#8E7A70]">Belum punya akun?</p>
                <button onclick="toggleAuth('register')" class="text-[#C08261] font-bold text-sm">Daftar Akun</button>
            </div>
        </div>

        <div id="register-form" class="hidden space-y-4 animate-up">
            <div class="space-y-3">
                <input type="text" placeholder="Nama Lengkap" class="w-full bg-white border border-[#C08261]/20 rounded-2xl py-5 px-6 focus:border-[#C08261] outline-none shadow-sm">
                <input type="email" placeholder="Email" class="w-full bg-white border border-[#C08261]/20 rounded-2xl py-5 px-6 focus:border-[#C08261] outline-none shadow-sm">
                <input type="password" placeholder="Buat Kata Sandi" class="w-full bg-white border border-[#C08261]/20 rounded-2xl py-5 px-6 focus:border-[#C08261] outline-none shadow-sm">
            </div>
            <button onclick="navigateTo('dashboard')" class="w-full modern-button text-white font-bold py-5 rounded-2xl active:scale-95 text-lg shadow-lg">
                Buat Akun Baru
            </button>
            <button onclick="toggleAuth('login')" class="text-[#8E7A70] font-medium py-2 text-sm w-full text-center">Kembali ke Login</button>
        </div>
    </div>

    <!-- 3. BOLD DASHBOARD SCREEN -->
    <div id="dashboard-screen" class="hidden animate-up pb-32">
        <!-- Header -->
        <header class="p-6 flex justify-between items-center sticky top-0 z-50 bg-white/90 backdrop-blur-lg rounded-b-3xl border-b border-[#C08261]/10">
            <div>
                <p class="text-[10px] text-[#C08261] font-bold tracking-[0.2em] uppercase">Siang, Agung</p>
                <h1 class="text-xl font-bold text-[#42322A]">Inspirasi Baru</h1>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#C08261] flex items-center justify-center border border-[#C08261]/20 shadow-md">
                <i class="fa-solid fa-user text-white text-lg"></i>
            </div>
        </header>

        <!-- Search Bar -->
        <div class="px-6 mt-6">
            <div class="relative">
                <i class="fa-solid fa-search absolute left-5 top-1/2 -translate-y-1/2 text-[#C08261]/50"></i>
                <input type="text" placeholder="Cari lukisan atau seniman..." class="w-full bg-white rounded-2xl py-4 pl-14 pr-6 border border-[#C08261]/10 outline-none focus:ring-2 focus:ring-[#C08261]/30 text-sm text-[#42322A] shadow-sm">
            </div>
        </div>

        <!-- Featured Card Lukisan Utama -->
        <section class="px-6 mt-8">
            <div class="relative w-full h-80 rounded-[2.5rem] overflow-hidden group border border-white shadow-xl">
                <img src="https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Oil Painting Abstract">
                <div class="absolute inset-0 bg-gradient-to-t from-[#42322A]/90 via-[#42322A]/20 to-transparent p-8 flex flex-col justify-end">
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="px-3 py-1 bg-white text-[#C08261] text-[10px] font-black rounded-full uppercase italic shadow-sm">Karya Pilihan</span>
                    </div>
                    <h2 class="text-3xl font-bold mb-1 text-white leading-tight">Lukisan Bunga Sederhana</h2>
                    <p class="text-white/80 text-sm">Oleh Agung Rahayu</p>
                </div>
            </div>
        </section>

        <!-- Stats -->
        <section class="px-6 mt-8 flex space-x-4">
            <div class="flex-1 bg-white p-5 rounded-3xl border border-[#C08261]/10 shadow-sm">
                <p class="text-[#8E7A70] text-[10px] uppercase font-bold mb-1 tracking-widest">Koleksi Seni</p>
                <p class="text-2xl font-bold text-[#42322A]">1.2k</p>
            </div>
            <div class="flex-1 bg-white p-5 rounded-3xl border border-[#C08261]/10 shadow-sm">
                <p class="text-[#8E7A70] text-[10px] uppercase font-bold mb-1 tracking-widest">Pembuat</p>
                <p class="text-2xl font-bold text-[#42322A]">480</p>
            </div>
        </section>

        <!-- Gallery Grid - Koleksi Lukisan & Seni -->
        <section class="px-6 mt-10">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-[#42322A]">Karya Terbaru</h3>
                <i class="fa-solid fa-arrow-right-long text-[#C08261]"></i>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <!-- Column 1 -->
                <div class="space-y-4">
                    <div class="rounded-3xl overflow-hidden bg-white h-64 relative group border border-[#C08261]/10 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1547826039-bfc35e0f1ea8?q=80&w=600&auto=format&fit=crop" class="w-full h-full object-cover" alt="Watercolor Painting">
                        <button class="absolute top-4 right-4 w-10 h-10 bg-white/60 backdrop-blur-md rounded-full flex items-center justify-center text-[#C08261]">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    <div class="rounded-3xl overflow-hidden bg-white h-48 relative group border border-[#C08261]/10 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?q=80&w=600&auto=format&fit=crop" class="w-full h-full object-cover" alt="Modern Canvas Art">
                    </div>
                </div>
                <!-- Column 2 -->
                <div class="space-y-4 pt-8">
                    <div class="rounded-3xl overflow-hidden bg-white h-48 relative group border border-[#C08261]/10 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?q=80&w=600&auto=format&fit=crop" class="w-full h-full object-cover" alt="Classic Sculpture">
                    </div>
                    <div class="rounded-3xl overflow-hidden bg-white h-64 relative group border border-[#C08261]/10 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1579783901586-d88db74b4fe1?q=80&w=600&auto=format&fit=crop" class="w-full h-full object-cover" alt="Neo-Expressionism">
                    </div>
                </div>
            </div>
        </section>

        <!-- Navigation -->
        <nav class="fixed bottom-0 left-0 right-0 p-6 z-50">
            <div class="bg-white/90 backdrop-blur-2xl rounded-[2.5rem] h-20 flex items-center justify-around px-4 border border-[#C08261]/10 shadow-2xl">
                <button class="w-12 h-12 flex items-center justify-center text-[#C08261]">
                    <i class="fa-solid fa-house text-xl"></i>
                </button>
                <button class="w-12 h-12 flex items-center justify-center text-[#8E7A70]">
                    <i class="fa-solid fa-compass text-xl"></i>
                </button>
                <button class="w-14 h-14 modern-button rounded-2xl flex items-center justify-center text-white -mt-10 border-4 border-[#FDF8F5] shadow-lg">
                    <i class="fa-solid fa-palette text-xl"></i>
                </button>
                <button class="w-12 h-12 flex items-center justify-center text-[#8E7A70]">
                    <i class="fa-solid fa-bookmark text-xl"></i>
                </button>
                <button onclick="navigateTo('auth')" class="w-12 h-12 flex items-center justify-center text-[#8E7A70]">
                    <i class="fa-solid fa-circle-user text-xl"></i>
                </button>
            </div>
        </nav>
    </div>

    <!-- Notification -->
    <div id="toast" class="hidden fixed top-10 left-6 right-6 bg-[#C08261] text-white p-4 rounded-2xl flex items-center space-x-4 shadow-2xl z-[200] animate-up">
        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
            <i class="fa-solid fa-check-circle text-white"></i>
        </div>
        <div>
            <p class="text-xs font-bold uppercase tracking-wider">Berhasil</p>
            <p class="text-sm opacity-90" id="toast-msg">Katalog diperbarui.</p>
        </div>
    </div>

    <script>
        const splash = document.getElementById('splash-screen');
        const auth = document.getElementById('auth-screen');
        const dashboard = document.getElementById('dashboard-screen');

        window.addEventListener('load', () => {
            setTimeout(() => {
                splash.classList.add('opacity-0');
                setTimeout(() => {
                    splash.classList.add('hidden');
                    auth.classList.remove('hidden');
                }, 700);
            }, 2500);
        });

        function navigateTo(page) {
            auth.classList.add('hidden');
            dashboard.classList.add('hidden');

            if(page === 'dashboard') {
                dashboard.classList.remove('hidden');
                showToast("Koleksi Seni Siap Dilihat");
            } else {
                auth.classList.remove('hidden');
            }
        }

        function toggleAuth(type) {
            const login = document.getElementById('login-form');
            const register = document.getElementById('register-form');
            if(type === 'register') {
                login.classList.add('hidden');
                register.classList.remove('hidden');
            } else {
                register.classList.add('hidden');
                login.classList.remove('hidden');
            }
        }

        function showToast(msg) {
            const toast = document.getElementById('toast');
            const toastMsg = document.getElementById('toast-msg');
            toastMsg.innerText = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3000);
        }
    </script>
</body>
</html>
