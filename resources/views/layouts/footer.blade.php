<footer class="bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 text-slate-300 py-8 mt-auto border-t border-slate-800/60 relative overflow-hidden">
    <div class="absolute top-0 right-1/4 w-72 h-72 bg-blue-500/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-y-6 md:gap-x-8 mb-6">
            
            <div class="space-y-3 md:col-span-5">
                <div class="flex items-center gap-2 group">
                    <div class="bg-gradient-to-tr from-blue-600 to-indigo-600 p-1.5 rounded-lg shadow-md shadow-blue-500/10">
                        <i class="fas fa-key text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-black tracking-tight text-white">
                        Sumekar<span class="bg-gradient-to-r from-blue-400 to-indigo-400 bg-clip-text text-transparent">Kunci</span>
                    </span>
                </div>
                <p class="text-slate-400 text-xs leading-relaxed max-w-sm">
                    Penyedia layanan duplikat kunci profesional dengan teknologi terkini untuk memastikan keamanan Anda secara presisi.
                </p>
            </div>

            <div class="md:col-span-3">
                <h4 class="font-semibold text-white tracking-wide mb-3 text-xs uppercase border-l-2 border-blue-500 pl-2">Tautan Cepat</h4>
                <ul class="space-y-2 text-xs">
                    <li>
                        <a href="/" class="inline-flex items-center text-slate-400 hover:text-blue-400 hover:translate-x-1 transition duration-300">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('info') }}" class="inline-flex items-center text-slate-400 hover:text-blue-400 hover:translate-x-1 transition duration-300">
                            Informasi Kunci
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('tentang.kami') }}" class="inline-flex items-center text-slate-400 hover:text-blue-400 hover:translate-x-1 transition duration-300">
                            Tentang Kami
                        </a>
                    </li>
                </ul>
            </div>

            <div class="md:col-span-4">
                <h4 class="font-semibold text-white tracking-wide mb-3 text-xs uppercase border-l-2 border-blue-500 pl-2">Kontak</h4>
                <ul class="space-y-2 text-xs text-slate-400">
                    <li class="flex items-start gap-2">
                        <i class="fas fa-map-marker-alt text-blue-400 mt-0.5 shrink-0 w-3 text-center"></i>
                        <span class="leading-tight">Jl. Ps. 17 Agustus, Pajagalan, Sumenep</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-phone-alt text-blue-400 shrink-0 w-3 text-center"></i>
                        <a href="tel:+6285953827558" class="hover:text-blue-400 transition">+62 859-5382-7558</a>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="border-slate-800/70 mb-4">

        <div class="flex flex-col sm:flex-row justify-between items-center gap-2 text-slate-500 text-[11px] tracking-wide">
            <p class="text-center sm:text-left">
                &copy; 2026 <span class="text-slate-400 font-medium">ICB25</span> <span class="mx-1">|</span> <span class="hover:text-blue-400 transition cursor-pointer">AnggaSyafiq</span>
            </p>
            <div class="flex gap-4">
                <a href="#" class="hover:text-slate-300 transition-colors duration-300">Kebijakan Privasi</a>
                <a href="#" class="hover:text-slate-300 transition-colors duration-300">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>