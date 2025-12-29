<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Devabas | Solusi Transformasi Digital</title>
        
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,800&display=swap" rel="stylesheet" />
        
        <script src="https://cdn.tailwindcss.com"></script>
        
        <style>
            body { font-family: 'Figtree', sans-serif; scroll-behavior: smooth; }
            .glass { background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(12px); }
        </style>
    </head>
    <body class="bg-[#0f172a] text-slate-300">

        <nav class="fixed w-full z-50 glass border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <div class="text-2xl font-extrabold text-white tracking-tighter">
                    DEVA<span class="text-blue-500">BAS.</span>
                </div>
                <div class="hidden md:flex space-x-8 font-medium text-xs uppercase tracking-[0.2em]">
                    <a href="#hero" class="hover:text-blue-400 transition">Beranda</a>
                    <a href="#about" class="hover:text-blue-400 transition">Founder</a>
                    <a href="#services" class="hover:text-blue-400 transition">Layanan</a>
                    <a href="#contact" class="hover:text-blue-400 transition">Kontak</a>
                    <a href="#" class="bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700 transition shadow-lg shadow-blue-500/20">Mulai Proyek</a>
                </div>
            </div>
        </nav>

        <section id="hero" class="relative pt-40 pb-20 px-6 overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-blue-500/10 via-transparent to-transparent -z-10"></div>
            
            <div class="max-w-7xl mx-auto flex flex-col items-center text-center">
                <span class="px-4 py-1 rounded-full border border-blue-500/30 bg-blue-500/10 text-blue-400 text-[10px] font-bold uppercase tracking-widest mb-6">
                    Informatics Engineering Lab Project
                </span>
                <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6 leading-[1.1] tracking-tight">
                    Membangun Masa Depan <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-400 to-emerald-400">Lewat Baris Kode.</span>
                </h1>
                <p class="max-w-2xl text-lg text-slate-400 mb-10 leading-relaxed mx-auto">
                    <strong class="text-white">Devabas</strong> adalah mitra teknologi yang berfokus pada pengembangan perangkat lunak inovatif, membantu transformasi digital bisnis Anda menjadi lebih cepat dan aman.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#services" class="px-8 py-4 bg-white text-slate-900 font-bold rounded-xl hover:scale-105 transition-all duration-300">Eksplorasi Layanan</a>
                    <a href="#contact" class="px-8 py-4 border border-slate-700 font-bold rounded-xl hover:bg-slate-800 transition">Konsultasi Gratis</a>
                </div>
            </div>
        </section>

        <section id="tech" class="py-12 border-y border-slate-800/50 bg-slate-900/30">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <p class="text-xs font-bold text-slate-500 uppercase tracking-[0.3em] mb-8">Teknologi yang kami gunakan</p>
                <div class="flex flex-wrap justify-center gap-8 md:gap-16 opacity-50 grayscale hover:grayscale-0 transition-all duration-500">
                    <span class="text-xl font-bold italic">Laravel</span>
                    <span class="text-xl font-bold italic">TailwindCSS</span>
                    <span class="text-xl font-bold italic">React JS</span>
                    <span class="text-xl font-bold italic">MySQL</span>
                    <span class="text-xl font-bold italic">Docker</span>
                </div>
            </div>
        </section>

        <section id="about" class="py-24 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div class="relative group mx-auto lg:mx-0">
                        <div class="absolute -inset-4 bg-gradient-to-tr from-blue-600 to-emerald-600 opacity-20 blur-2xl rounded-[3rem] -z-10 group-hover:opacity-40 transition duration-500"></div>
                        <img src="{{ asset('images/fotosaya1.jpg') }}" 
                             alt="Founder Devabas" 
                             class="w-full max-w-md h-[500px] object-cover rounded-[2.5rem] border-2 border-slate-800/50 shadow-2xl relative z-10 grayscale hover:grayscale-0 transition-all duration-500">
                        <div class="absolute bottom-8 right-8 bg-blue-600/90 backdrop-blur-md text-white p-4 rounded-2xl shadow-lg z-20 border border-blue-400/30 hidden md:block">
                            <p class="text-xl font-extrabold leading-none italic">FOUNDER</p>
                            <p class="text-[10px] uppercase tracking-widest opacity-80 mt-1">Devabas Agency</p>
                        </div>
                    </div>

                    <div>
                        <span class="text-blue-500 font-bold uppercase tracking-widest text-xs mb-4 block">The Visionary</span>
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-8 leading-tight">
                            Mengubah Ide Menjadi <span class="text-blue-500 italic">Kenyataan Digital.</span>
                        </h2>
                        <div class="space-y-6 text-slate-400 text-lg">
                            <p>Halo! Saya adalah mahasiswa Teknik Informatika di balik <strong>Devabas</strong>. Saya percaya bahwa setiap masalah bisnis memiliki solusi digital yang elegan jika dibangun dengan logika yang tepat.</p>
                            <p>Melalui agensi ini, saya berkomitmen untuk menghadirkan teknologi yang dapat membantu UMKM maupun perusahaan besar bersaing di era digital.</p>
                        </div>
                        <div class="mt-10 flex space-x-6 items-center">
                            <div class="border-l-4 border-blue-600 pl-4">
                                <h4 class="text-white font-bold text-xl">MUHAMAD SAEF MUBHAUL ABAS</h4>
                                <p class="text-slate-500 text-sm">Lead Developer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="py-24 bg-slate-900/20">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <h2 class="text-3xl font-bold text-white mb-16">Layanan Kami</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                    <div class="p-8 bg-slate-900 border border-slate-800 rounded-3xl hover:border-blue-500/50 transition">
                        <div class="w-12 h-12 bg-blue-500/10 text-blue-500 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-4 italic">Web Dev</h3>
                        <p class="text-slate-400 text-sm">Website responsif dengan performa tinggi untuk kebutuhan bisnis modern.</p>
                    </div>
                    <div class="p-8 bg-slate-900 border border-slate-800 rounded-3xl hover:border-emerald-500/50 transition">
                        <div class="w-12 h-12 bg-emerald-500/10 text-emerald-500 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-4 italic">Mobile Dev</h3>
                        <p class="text-slate-400 text-sm">Solusi aplikasi Android dan iOS yang elegan dengan pengalaman pengguna terbaik.</p>
                    </div>
                    <div class="p-8 bg-slate-900 border border-slate-800 rounded-3xl hover:border-purple-500/50 transition">
                        <div class="w-12 h-12 bg-purple-500/10 text-purple-500 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-4 italic">IT Security</h3>
                        <p class="text-slate-400 text-sm">Audit dan perlindungan sistem informasi untuk menjamin keamanan data digital.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="py-24">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                    <div>
                        <h2 class="text-4xl font-extrabold text-white mb-8">Hubungi Kami.</h2>
                        <div class="space-y-8">
                            <div class="flex items-center space-x-6">
                                <div class="text-blue-500"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></div>
                                <div><p class="text-white font-bold">Email</p><p class="text-slate-400">nahmubhan31@gmail.com</p></div>
                            </div>
                            <div class="flex items-center space-x-6">
                                <div class="text-emerald-500"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg></div>
                                <div><p class="text-white font-bold">WhatsApp</p><p class="text-slate-400">+62 857-1969-6451</p></div>
                            </div>
                            <div class="flex items-center space-x-6">
                                <div class="text-purple-500"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg></div>
                                <div><p class="text-white font-bold">Social Media</p><p class="text-slate-400">@nahmubhan_</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-900 p-8 rounded-[2rem] border border-slate-800">
                        <div class="space-y-4">
                            <input type="text" placeholder="Nama Anda" class="w-full bg-[#0f172a] border border-slate-800 p-4 rounded-xl text-white">
                            <input type="email" placeholder="Email Anda" class="w-full bg-[#0f172a] border border-slate-800 p-4 rounded-xl text-white">
                            <textarea placeholder="Pesan" rows="4" class="w-full bg-[#0f172a] border border-slate-800 p-4 rounded-xl text-white"></textarea>
                            <button class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 transition">Kirim Pesan</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="py-12 border-t border-slate-800 bg-[#070b14]">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6 text-center lg:text-left">
                <div class="text-2xl font-extrabold text-white">DEVA<span class="text-blue-500">BAS.</span></div>
                <div class="text-slate-500 text-xs tracking-widest uppercase">&copy; 2025 Devabas Team. Informatics Engineering Project.</div>
            </div>
        </footer>

    </body>
</html>