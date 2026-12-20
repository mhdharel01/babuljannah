<?php
// syarat-ketentuan.php - Syarat, Ketentuan & Kebijakan Privasi PSB Pondok Pesantren Babul Jannah
require_once 'config/db.php';

$page_title = 'Syarat, Ketentuan & Kebijakan Privasi - Pondok Pesantren Babul Jannah';
$meta_desc = 'Syarat dan ketentuan pendaftaran santri baru (PSB) serta kebijakan privasi perlindungan data di Pondok Pesantren Babul Jannah Dumai.';
require_once 'includes/header.php';
?>

<section class="relative bg-primary pt-36 pb-20 overflow-hidden text-center text-white" data-aos="fade-down">
    <div class="absolute inset-0 bg-[url('assets/images/smp.webp')] bg-cover bg-center opacity-10 mix-blend-overlay"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-primary/30 to-primary/95"></div>
    <div class="relative max-w-4xl mx-auto px-4 space-y-4">
        <span class="inline-block bg-secondary/20 text-secondary border border-secondary/30 text-[10px] font-extrabold uppercase tracking-widest px-3 py-1 rounded-full">Dokumen Legal &amp; Tata Tertib PSB</span>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight font-sans">Syarat, Ketentuan &amp; Kebijakan Privasi</h1>
        <p class="text-xs md:text-sm text-gray-300 leading-relaxed max-w-2xl mx-auto">
            Ketentuan resmi pendaftaran santri baru dan komitmen perlindungan data calon santri serta orang tua/wali di Pondok Pesantren Babul Jannah.
        </p>
    </div>
</section>

<section class="py-16 bg-accent flex-grow">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div id="syarat" class="bg-white rounded-3xl p-8 shadow-sm border border-gray-150 space-y-5">
            <h2 class="text-xl font-extrabold text-primary border-b border-gray-100 pb-3">1. Syarat &amp; Ketentuan Pendaftaran (Terms of Service)</h2>
            <ul class="space-y-3 text-xs md:text-sm text-gray-600 leading-relaxed list-disc pl-5">
                <li>Calon santri dan orang tua/wali wajib mengisi formulir pendaftaran online secara jujur, lengkap, dan sesuai dengan dokumen resmi kependudukan (Kartu Keluarga, Akta Kelahiran, dan NISN).</li>
                <li>Biaya pendaftaran dan ujian seleksi dibayarkan hanya melalui rekening resmi <strong>Bank Syariah Indonesia (BSI) 7300750308 a.n. Pesantren Babul Jannah</strong> dan diunggah buktinya melalui portal Cek Status.</li>
                <li>Calon santri yang telah dinyatakan <strong>Lulus Seleksi</strong> wajib melakukan konfirmasi daftar ulang sesuai jadwal yang ditentukan oleh panitia PSB.</li>
                <li>Calon santri yang dinyatakan <strong>Tidak Lulus</strong> pada suatu gelombang diperkenankan mendaftar kembali pada gelombang pendaftaran berikutnya sesuai ketersediaan kuota.</li>
                <li>Seluruh santri aktif wajib menaati tata tertib kepondokan, termasuk larangan membawa gawai/smartphone ke lingkungan asrama.</li>
            </ul>
        </div>

        <div id="privasi" class="bg-white rounded-3xl p-8 shadow-sm border border-gray-150 space-y-5">
            <h2 class="text-xl font-extrabold text-primary border-b border-gray-100 pb-3">2. Kebijakan Privasi (Privacy Policy)</h2>
            <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                Pondok Pesantren Babul Jannah menghormati dan melindungi privasi data pribadi calon santri serta orang tua/wali yang dikumpulkan melalui portal PSB Online.
            </p>
            <ul class="space-y-3 text-xs md:text-sm text-gray-600 leading-relaxed list-disc pl-5">
                <li><strong>Data yang Dikumpulkan:</strong> Identitas calon santri (nama, NIK, NISN, tempat/tanggal lahir, alamat, riwayat sekolah dan kesehatan), identitas orang tua/wali, nomor WhatsApp, alamat email, serta bukti transfer pembayaran.</li>
                <li><strong>Penggunaan Data:</strong> Data hanya digunakan untuk keperluan administrasi penerimaan santri baru, verifikasi pembayaran, penerbitan kartu ujian, pelaporan Dapodik/EMIS, dan komunikasi resmi panitia dengan wali santri.</li>
                <li><strong>Kerahasiaan &amp; Keamanan:</strong> Kami tidak menjual, menyewakan, atau membagikan data pribadi pendaftar kepada pihak ketiga di luar keperluan resmi pendidikan dan instansi berwenang.</li>
                <li><strong>Permintaan Perubahan/Penghapusan Data:</strong> Orang tua/wali dapat mengajukan perbaikan data melalui portal Cek Status (sebelum verifikasi lunas) atau menghubungi sekretariat PSB di <a href="mailto:pondokpesantrenbabuljannah2023@gmail.com" class="text-primary font-bold underline">pondokpesantrenbabuljannah2023@gmail.com</a>.</li>
            </ul>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
