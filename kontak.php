<?php
// kontak.php - Halaman Kontak Resmi Pondok Pesantren Babul Jannah
require_once 'config/db.php';

$page_title = 'Kontak Kami - Pondok Pesantren Babul Jannah';
$meta_desc = 'Hubungi Panitia Penerimaan Santri Baru (PSB) Pondok Pesantren Babul Jannah Dumai melalui WhatsApp, email, atau kunjungi kampus putra dan putri.';
require_once 'includes/header.php';
?>

<section class="relative bg-primary pt-36 pb-20 overflow-hidden text-center text-white" data-aos="fade-down">
    <div class="absolute inset-0 bg-[url('assets/images/smp.webp')] bg-cover bg-center opacity-10 mix-blend-overlay"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-primary/30 to-primary/95"></div>
    <div class="relative max-w-4xl mx-auto px-4 space-y-4">
        <span class="inline-block bg-secondary/20 text-secondary border border-secondary/30 text-[10px] font-extrabold uppercase tracking-widest px-3 py-1 rounded-full">Layanan Informasi &amp; Humas</span>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight font-sans">Kontak Pondok Pesantren Babul Jannah</h1>
        <p class="text-xs md:text-sm text-gray-300 leading-relaxed max-w-2xl mx-auto">
            Silakan hubungi Panitia Penerimaan Santri Baru (PSB) atau kunjungi langsung sekretariat pondok pada jam operasional layanan.
        </p>
    </div>
</section>

<section class="py-16 bg-accent flex-grow">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-3xl p-7 shadow-sm border border-gray-150 space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-xl border border-emerald-200">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <h2 class="font-extrabold text-primary text-lg">WhatsApp &amp; Telepon</h2>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Layanan konsultasi pendaftaran, verifikasi pembayaran, dan informasi seleksi masuk.
                </p>
                <p class="font-mono font-extrabold text-primary text-sm">+62 811-7078-9988</p>
                <a href="https://wa.me/6281170789988" target="_blank" class="inline-flex items-center space-x-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>Chat Panitia PSB</span>
                </a>
            </div>

            <div class="bg-white rounded-3xl p-7 shadow-sm border border-gray-150 space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center text-xl border border-amber-200">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <h2 class="font-extrabold text-primary text-lg">Email Resmi</h2>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Untuk korespondensi resmi lembaga, kerja sama, dan administrasi dokumen pendaftaran.
                </p>
                <p class="font-mono font-bold text-primary text-xs break-all">pondokpesantrenbabuljannah2023@gmail.com</p>
                <a href="mailto:pondokpesantrenbabuljannah2023@gmail.com" class="inline-flex items-center space-x-2 bg-primary hover:bg-secondary text-white font-bold px-4 py-2.5 rounded-xl text-xs transition">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Kirim Email</span>
                </a>
            </div>

            <div class="bg-white rounded-3xl p-7 shadow-sm border border-gray-150 space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-stone-100 text-primary flex items-center justify-center text-xl border border-stone-200">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <h2 class="font-extrabold text-primary text-lg">Jam Operasional</h2>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Kunjungan langsung ke sekretariat PSB dilayani pada jadwal berikut:
                </p>
                <div class="text-xs space-y-1.5 text-gray-700 bg-gray-50 p-3.5 rounded-xl border border-gray-100">
                    <div class="flex justify-between">
                        <span>Senin – Sabtu</span>
                        <span class="font-bold text-primary">08.00 – 15.00 WIB</span>
                    </div>
                    <div class="flex justify-between text-red-600">
                        <span>Ahad / Hari Libur</span>
                        <span class="font-bold">Tutup</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-150 space-y-6">
            <h2 class="font-extrabold text-primary text-xl">Alamat Kampus Pondok Pesantren</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm text-gray-600">
                <div class="p-5 rounded-2xl bg-accent/60 border border-gray-200 space-y-2">
                    <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-primary text-white">Kampus Putra</span>
                    <p class="font-bold text-primary pt-1">Pondok Pesantren Babul Jannah (Putra)</p>
                    <p class="text-xs leading-relaxed">Jl. Sidorejo No.02, Kelurahan Ratu Sima, Kecamatan Dumai Selatan, Kota Dumai, Provinsi Riau 28826.</p>
                </div>
                <div class="p-5 rounded-2xl bg-accent/60 border border-gray-200 space-y-2">
                    <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg bg-secondary text-white">Kampus Putri</span>
                    <p class="font-bold text-primary pt-1">Pondok Pesantren Babul Jannah (Putri)</p>
                    <p class="text-xs leading-relaxed">Jl. Sidorejo No.22, Kelurahan Ratu Sima, Kecamatan Dumai Selatan, Kota Dumai, Provinsi Riau 28826.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
