# Panduan operasional Azzura Tour & Travel
Versi 10 Desember 2026 — panduan awal tanpa data atau kredensial klien. Gunakan URL resmi setelah migrasi; untuk saat ini URL staging produksi Railway adalah https://azzuratour.up.railway.app.

## Mulai menggunakan admin
Buka /admin/login. Masuk dengan akun yang diberikan secara pribadi. Menu awal Superadmin adalah Artikel & Blog. Jangan membagikan password, kode aktivasi atau magic link di grup publik. Gunakan akun terpisah per staf dan logout dari perangkat bersama.
Superadmin mengelola akun/role, integrasi Google dan seluruh menu. Admin dapat mengelola operasional kecuali akun admin dan pengaturan Google. Editor mengelola artikel/SEO, Marketing melihat Analytics, Keuangan mengurus jamaah/checkout/pencairan, Pengelola Affiliate mengurus affiliate dan program promosi.

## Artikel & Blog
1. Buka Artikel & Blog > Buat Artikel Baru.
2. Isi judul, kategori, deskripsi, isi artikel dan poster. Gunakan editor untuk format teks, gambar dan tabel. Isi keyword fokus, judul SEO dan alt text jika relevan.
3. Periksa Content SEO Score dan rekomendasi. Skor internal bukan jaminan ranking Google.
4. Simpan draft terlebih dahulu, periksa preview dari editor artikel tersimpan, lalu centang Publikasikan dan simpan. Jaga slug artikel yang sudah terbit agar link tetap berfungsi.
5. Audit Lighthouse per artikel yang sudah publik jika API PageSpeed siap. Hasil dapat disimpan sementara dalam cache dan perlu diperbarui setelah revisi.

## SEO dan Analytics
SEO Dashboard menampilkan skor konten, audit teknis mobile/desktop, serta data klik, impresi, CTR, posisi dan inspeksi indeks jika Search Console terhubung. Pilih periode dan gunakan Ambil Data Google. Data kosong bukan berarti nol pengunjung. Cek Indeks membaca status yang diketahui Google, bukan meminta pengindeksan.
Superadmin mengatur kredensial pada SEO & Integrasi Google. Gunakan properti domain yang benar, test koneksi dan OAuth. Tidak perlu mengirim kredensial melalui chat.
Live Analytics memakai data internal. Admin dapat mengatur tracking internal atau satu integrasi eksternal GA4/GTM; hormati persetujuan cookie dan jangan memasukkan data pribadi ke event tracking.

## Affiliate / Duta Baitullah
1. Setelah calon Duta diverifikasi melalui WhatsApp, buka Affiliate > tambah affiliate. Isi identitas, kontak dan kode unik, lalu aktifkan sesuai persetujuan.
2. Buat magic link dan kirim secara pribadi kepada Duta. Link sekali pakai; membuat link baru dapat membatalkan link/sesi sebelumnya. Duta masuk di /duta/masuk.
3. Program Affiliate: aktifkan hanya paket yang memang boleh dipromosikan. Paket draft/kedaluwarsa tidak tersedia.
4. Pengaturan Komisi: tentukan komisi global atau per paket (persentase/nominal/tanpa komisi sesuai kebijakan), minimal pencairan, dan simpan. Aturan disalin ke transaksi ketika checkout; perubahan tidak otomatis menghitung ulang transaksi lama.
5. Lock & Cookie: atur atribusi dan masa berlaku sesuai kebijakan. Perubahan lock pelanggan wajib alasan dan konfirmasi. Jangan mengganti atribusi tanpa bukti.
6. Duta dapat menyalin link promosi, melihat data terkait akun, saldo dan riwayat pencairan, serta mengajukan pencairan dari dashboard. Link historis tetap terkait akun yang sama ketika kode berubah.

## Checkout & Data Jamaah
Buka Checkout Manual. Isi nama, WhatsApp, paket aktif, jenis kamar, jumlah peserta, affiliate jika ada dan pembayaran awal yang benar-benar sudah diterima. Periksa total yang dihitung sistem, lock affiliate dan referensi pembayaran unik sebelum konfirmasi. Jangan gunakan referensi yang sama dua kali.
Di Data Jamaah, buka detail transaksi untuk mencatat DP/cicilan, pelunasan atau refund. Verifikasi mutasi bank di luar aplikasi. Sistem hanya mencatat pembayaran manual; tidak otomatis menarik atau mentransfer uang. Untuk membatalkan transaksi, saldo pembayaran bersih harus nol dan alasan dicatat.
Komisi menjadi tersedia setelah transaksi lunas. Refund dapat mengurangi saldo komisi dan menimbulkan defisit yang harus direkonsiliasi.

## Komisi & Pencairan
Periksa pengajuan, nominal dan saldo; setujui atau tolak dengan alasan. Pengajuan yang belum diproses menahan saldo agar tidak dipakai dua kali. Lakukan transfer melalui bank sesuai prosedur perusahaan, kemudian catat referensi transfer yang unik setelah benar-benar berhasil. Jika saldo berubah karena refund, lakukan rekonsiliasi dengan catatan; jangan menandai pencairan palsu. Simpan bukti pembayaran di tempat resmi yang aksesnya dibatasi.

## SOP harian dan eskalasi
Setiap hari: cocokkan mutasi bank dengan pembayaran jamaah, cek pengajuan pencairan, periksa paket aktif dan keluhan akses. Setiap minggu: review role pengguna, SEO/Analytics, laporan rekonsiliasi serta keberhasilan backup. Jika terjadi error pembayaran, jangan klik berulang dengan referensi baru; simpan waktu/ID transaksi dan laporkan ke pengelola. Jangan sertakan password, token, nomor rekening lengkap atau data jamaah di tangkapan layar publik.

## Checklist penerimaan klien (UAT)
- [ ] Superadmin dan role staf dapat masuk; akses lintas role ditolak.
- [ ] Tampilan homepage, paket, gambar, artikel dan WA pada HP/desktop disetujui.
- [ ] Draft/publish dan editor SEO dicoba.
- [ ] Affiliate baru, magic link dan promosi dicoba dengan akun uji.
- [ ] Checkout, DP, pelunasan, refund dan payout dicoba pada data uji tanpa transfer aktual.
- [ ] Data asli dan saldo cocok dengan sumber setelah migrasi.
- [ ] Backup berhasil dan dapat direstore, domain dan SSL siap.
- [ ] Google API dan indexing pada domain resmi disetujui.
- [ ] Akses, panduan, kebijakan komisi, penanggung jawab dan berita acara diserahkan.

Dokumen ini belum merupakan persetujuan klien. Jangan menandai UAT selesai tanpa hasil tes dan konfirmasi pemilik.
