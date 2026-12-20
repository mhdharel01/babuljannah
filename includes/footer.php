<?php
// includes/footer.php
?>
    </main>

    <!-- Footer Area (Premium Dark Palette) -->
    <footer class="bg-dark text-accent border-t border-gray-800/80 pt-20 pb-12 px-4 sm:px-6 lg:px-8 no-print mt-auto">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-12">
            
            <!-- Column 1: Brand & Socials (span 4) -->
            <div class="md:col-span-4 space-y-6">
                <div class="flex items-center space-x-3">
                    <img src="assets/images/DESAIG LOGO BABUL JANNAH.webp" alt="Logo Babul Jannah" class="h-16 w-auto bg-white p-1 rounded-xl shadow-md">
                    <div>
                        <span class="block text-md font-extrabold text-white tracking-wider leading-none">BABUL JANNAH</span>
                        <span class="block text-[9px] text-secondary font-bold tracking-wider uppercase mt-1">Pondok Pesantren</span>
                    </div>
                </div>
                <p class="text-xs text-gray-400 leading-relaxed font-normal">
                    Pondok Pesantren Babul Jannah berdedikasi mendidik santri berakhlakul karimah, berwawasan luas, mandiri, dan mutqin dalam hafalan Al-Qur'an 30 Juz.
                </p>
                <!-- Social Media Buttons -->
                <div class="flex items-center space-x-3 pt-2">
                    <a href="https://instagram.com/ponpes_babuljannah" target="_blank" aria-label="Instagram Babul Jannah" class="w-8 h-8 rounded-xl bg-gray-800 hover:bg-secondary text-white flex items-center justify-center text-xs transition duration-350">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#" target="_blank" aria-label="Facebook Babul Jannah" class="w-8 h-8 rounded-xl bg-gray-800 hover:bg-secondary text-white flex items-center justify-center text-xs transition duration-350" title="Pon-Pes Babul Jannah">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="#" target="_blank" aria-label="YouTube Babul Jannah" class="w-8 h-8 rounded-xl bg-gray-800 hover:bg-secondary text-white flex items-center justify-center text-xs transition duration-350" title="pondok pesantren babul jannah">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                    <a href="#" target="_blank" aria-label="TikTok Babul Jannah" class="w-8 h-8 rounded-xl bg-gray-800 hover:bg-secondary text-white flex items-center justify-center text-xs transition duration-350" title="@ponpes_babuljannah">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                    <a href="https://wa.me/6281170789988" target="_blank" aria-label="WhatsApp Babul Jannah" class="w-8 h-8 rounded-xl bg-gray-800 hover:bg-emerald-600 text-white flex items-center justify-center text-xs transition duration-350">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- Column 2: Quick Links (span 2) -->
            <div class="md:col-span-2 space-y-4">
                <h3 class="text-sm font-extrabold text-white uppercase tracking-wider border-b border-gray-800 pb-2">Menu</h3>
                <ul class="space-y-2.5 text-xs text-gray-400 font-medium">
                    <li><a href="index.php" class="hover:text-secondary hover:translate-x-1 inline-block transition duration-200">Beranda</a></li>
                    <li><a href="about" class="hover:text-secondary hover:translate-x-1 inline-block transition duration-200">Tentang Kami (About)</a></li>
                    <li><a href="berita.php" class="hover:text-secondary hover:translate-x-1 inline-block transition duration-200">Berita &amp; Artikel</a></li>
                    <li><a href="status.php" class="hover:text-secondary hover:translate-x-1 inline-block transition duration-200">Cek Status PSB</a></li>
                    <li><a href="daftar.php" class="hover:text-secondary hover:translate-x-1 inline-block transition duration-200">Form Pendaftaran</a></li>
                    <li><a href="contact" class="hover:text-secondary hover:translate-x-1 inline-block transition duration-200">Kontak Kami (Contact)</a></li>
                    <li><a href="terms" class="hover:text-secondary hover:translate-x-1 inline-block transition duration-200">Syarat &amp; Ketentuan (Terms)</a></li>
                </ul>
            </div>

            <!-- Column 3: Operational & Admissions (span 3) -->
            <div class="md:col-span-3 space-y-4">
                <h3 class="text-sm font-extrabold text-white uppercase tracking-wider border-b border-gray-800 pb-2">Layanan Informasi</h3>
                <div class="space-y-3 text-xs text-gray-400 font-normal">
                    <p class="leading-relaxed">
                        Pusat layanan informasi PSB Online melayani konsultasi dan tanya jawab pada jam kerja:
                    </p>
                    <div class="bg-gray-900/40 p-3 rounded-xl border border-gray-800 text-[11px] space-y-1">
                        <div class="flex justify-between text-gray-300">
                            <span>Senin - Sabtu:</span>
                            <span class="font-bold">08.00 - 15.00 WIB</span>
                        </div>
                        <div class="flex justify-between text-red-400">
                            <span>Ahad / Tgl Merah:</span>
                            <span>Tutup Layanan</span>
                        </div>
                    </div>
                    <form action="status.php" method="GET" toolname="check_registration_status" tooldescription="Check santri admission and payment status using registration number and parent WhatsApp number." class="pt-1 space-y-2">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-300">Cek Cepat Status PSB</span>
                        <div class="flex gap-1.5">
                            <input type="text" name="no_reg" required placeholder="No. Reg (PPBJ-...)" aria-label="Nomor Registrasi" class="w-1/2 bg-gray-900/70 border border-gray-700 rounded-lg px-2.5 py-1.5 text-[11px] text-white placeholder-gray-500 focus:outline-none focus:border-secondary">
                            <input type="text" name="phone" required placeholder="No. WA Wali" aria-label="Nomor WhatsApp Orang Tua" class="w-1/2 bg-gray-900/70 border border-gray-700 rounded-lg px-2.5 py-1.5 text-[11px] text-white placeholder-gray-500 focus:outline-none focus:border-secondary">
                        </div>
                        <button type="submit" class="w-full bg-secondary hover:bg-secondary/90 text-white font-bold py-1.5 rounded-lg text-[11px] transition">Periksa Status</button>
                    </form>
                </div>
            </div>

            <!-- Column 4: Address & Contact (span 3) -->
            <div class="md:col-span-3 space-y-4">
                <h3 class="text-sm font-extrabold text-white uppercase tracking-wider border-b border-gray-800 pb-2">Kontak Kami</h3>
                <ul class="space-y-3 text-xs text-gray-400 font-normal">
                    <li class="flex items-start">
                        <i class="fa-solid fa-location-dot mt-0.5 text-secondary mr-2.5 text-xs"></i>
                        <span class="leading-relaxed">
                            <strong>Putra:</strong> Jl. Sidorejo No.02, Ratu Sima, Dumai Selatan, Kota Dumai, Riau<br>
                            <strong>Putri:</strong> Jl. Sidorejo No.22, Ratu Sima, Dumai Selatan, Kota Dumai, Riau
                        </span>
                    </li>
                    <li class="flex items-center">
                        <i class="fa-solid fa-phone text-secondary mr-2.5 text-xs"></i>
                        <span>0811-7078-9988</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fa-solid fa-envelope text-secondary mr-2.5 text-xs"></i>
                        <span>pondokpesantrenbabuljannah2023@gmail.com</span>
                    </li>
                </ul>
                <div class="pt-2">
                    <a href="https://wa.me/6281170789988" target="_blank" class="inline-flex items-center space-x-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl shadow w-full justify-center text-xs transition duration-200">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Hubungi WhatsApp Panitia</span>
                    </a>
                </div>
            </div>
            
        </div>

        <!-- Copyright Line -->
        <div class="max-w-7xl mx-auto border-t border-gray-800/80 mt-16 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-gray-550 font-medium">
            <p>&copy; <?php echo date('Y'); ?> Pondok Pesantren Babul Jannah. Hak Cipta Dilindungi.</p>
            <div class="flex flex-wrap gap-x-4 gap-y-1 text-gray-500">
                <a href="admin/login.php" class="hover:text-secondary transition">Login Panitia PSB</a>
                <span>&bull;</span>
                <a href="about" class="hover:text-secondary transition">About</a>
                <span>&bull;</span>
                <a href="contact" class="hover:text-secondary transition">Contact</a>
                <span>&bull;</span>
                <a href="terms" class="hover:text-secondary transition">Terms</a>
                <span>&bull;</span>
                <a href="privacy" class="hover:text-secondary transition">Privacy Policy</a>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Widget (No Print) -->
    <div class="fixed bottom-6 right-4 sm:right-6 z-50 no-print flex flex-col items-end space-y-2 group">
        <!-- Text Badge (Shows on hover/always on desktop slightly fading in) -->
        <div class="absolute right-16 top-1/2 -translate-y-1/2 px-4 py-2 bg-white text-emerald-700 text-xs font-extrabold rounded-xl shadow-lg border border-gray-100 opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-300 whitespace-nowrap transform translate-x-2 group-hover:translate-x-0 hidden sm:block">
            Tanya Panitia PSB
        </div>
        
        <!-- Main Circular Button -->
        <a href="https://wa.me/6281170789988?text=Assalamu%27alaikum%2C%20saya%20ingin%20bertanya%20seputar%20pendaftaran%20santri%20baru%20Babul%20Jannah..." target="_blank" aria-label="Chat WhatsApp" class="relative flex items-center justify-center w-14 h-14 bg-gradient-to-tr from-emerald-600 to-emerald-400 hover:from-emerald-500 hover:to-emerald-300 text-white rounded-full shadow-[0_8px_30px_rgb(16,185,129,0.3)] hover:shadow-[0_8px_30px_rgb(16,185,129,0.5)] transition-all duration-300 transform hover:-translate-y-1 border-2 border-white/80">
            <i class="fa-brands fa-whatsapp text-[32px]"></i>
            <!-- Notification Dot -->
            <span class="absolute top-0 right-0 flex h-3.5 w-3.5">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-200 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-red-500 border-2 border-white"></span>
            </span>
        </a>
    </div>

    <!-- AOS (Animate On Scroll) JS (Lokal) -->
    <script src="assets/vendor/aos/aos.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 800,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 50
                });
            }
        });
    </script>
    
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    
    <!-- Main JavaScript File -->
    <script src="assets/js/main.js" defer></script>

    <!-- WebMCP Tool Registration for In-Browser AI Agents -->
    <script>
        (function registerBabulJannahWebMCP() {
            var registered = false;
            var register = function () {
                if (registered) return;
                if (typeof navigator === 'undefined' || !navigator.modelContext || typeof navigator.modelContext.registerTool !== 'function') {
                    return;
                }
                registered = true;
                try {
                    navigator.modelContext.registerTool({
                        name: 'get_admissions_info',
                        description: 'Get Pondok Pesantren Babul Jannah Dumai admissions info, programs (SMP IT, SMA IT, Takhasus), bank account, and contact details.',
                        inputSchema: {
                            type: 'object',
                            properties: {}
                        },
                        execute: async function () {
                            return {
                                content: [{
                                    type: 'text',
                                    text: JSON.stringify({
                                        institution: 'Pondok Pesantren Babul Jannah',
                                        city: 'Dumai, Riau, Indonesia',
                                        programs: ['SMP IT (Terakreditasi A)', 'SMA IT', 'Takhasus Al-Qur\'an'],
                                        registration_url: 'https://ponpesbabuljannah.com/formulir.php',
                                        status_check_url: 'https://ponpesbabuljannah.com/status.php',
                                        contact_whatsapp: '+6281170789988',
                                        contact_email: 'pondokpesantrenbabuljannah2023@gmail.com'
                                    })
                                }]
                            };
                        }
                    });

                    navigator.modelContext.registerTool({
                        name: 'check_registration_status',
                        description: 'Open or build the PSB registration status check URL using registration number and parent WhatsApp number.',
                        inputSchema: {
                            type: 'object',
                            properties: {
                                no_reg: {
                                    type: 'string',
                                    description: 'Santri registration number, e.g. PPBJ-2026-001'
                                },
                                phone: {
                                    type: 'string',
                                    description: 'Parent WhatsApp number, e.g. 081234567890'
                                }
                            },
                            required: ['no_reg', 'phone']
                        },
                        execute: async function (args) {
                            var url = 'status.php?no_reg=' + encodeURIComponent(args.no_reg || '') + '&phone=' + encodeURIComponent(args.phone || '');
                            return {
                                content: [{
                                    type: 'text',
                                    text: JSON.stringify({ status_url: new URL(url, window.location.href).href })
                                }]
                            };
                        }
                    });
                } catch (e) {}
            };
            register();
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', register);
            }
            window.addEventListener('load', register);
        })();
    </script>
</body>
</html>
