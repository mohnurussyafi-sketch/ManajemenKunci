<footer class="bg-slate-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid md:grid-cols-3 gap-12 mb-8">
            <!-- Brand & Tagline -->
            <div class="space-y-4">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 p-2 rounded-lg">
                        <i class="fas fa-key text-white"></i>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-white">Sumekar<span class="text-blue-400">Kunci</span></span>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Penyedia layanan duplikat kunci profesional dengan teknologi terkini untuk memastikan keamanan dan kenyamanan Anda.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-bold mb-6 text-lg">Tautan Cepat</h4>
                <ul class="space-y-4 text-slate-400 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition">Beranda</a></li>
                    <li><a href="{{ route('info') }}" class="hover:text-blue-400 transition">Informasi Kunci</a></li>
                    <li><<a href="{{ route('tentang.kami') }}" class="hover:text-blue-600 transition">Tentang Kami</a></li>
                    <li><a href="https://wa.me/6285953827558" class="hover:text-blue-400 transition">Hubungi Kami</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="font-bold mb-6 text-lg">Kontak</h4>
                <ul class="space-y-4 text-slate-400 text-sm">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt text-blue-400 mt-1"></i>
                        <span>Jl. Raya Madura No. 123, Indonesia</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-phone-alt text-blue-400"></i>
                        <span>+62 859-5382-7558<span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-envelope text-blue-400"></i>
                        <span>support@kuncimaster.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="border-slate-800 mb-8">

        <div class="flex flex-col md:row justify-between items-center gap-4 text-slate-500 text-xs">
            <p>© 2026 ICB25 | AnggaSyafiq</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-white transition">Kebijakan Privasi</a>
                <a href="#" class="hover:text-white transition">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>