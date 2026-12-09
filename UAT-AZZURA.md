# UAT — Azzura Tour & Travel
Tanggal pembukaan UAT: 9 Desember 2026 (WIB)
Release kandidat staging: bdc12b9f2ab5f623bd01aea0e829e7a7d2a3f0e7
URL: https://azzuratour.up.railway.app/
Status: **Menunggu penerimaan klien.** Deployment Railway SUCCESS; bukan persetujuan produksi.
Bukti otomatis sebelumnya: https://github.com/PebisnisDigital/azzuratour/actions/runs/48216474815 (35 skenario sistem, 81 kombinasi responsive, 10 lebar desktop tambahan, CTA, gambar, SEO staging dan simulasi produksi lulus).

## Aturan pengujian
- Pengujian staging publik hanya GET, tanpa pengiriman WhatsApp, tanpa perubahan akun, data jamaah, komisi atau transaksi.
- Skenario admin dan Duta yang mengubah data hanya pada database terisolasi dengan akun dan transaksi fiktif. Bukti CI sebelumnya dapat digunakan untuk verifikasi teknis; penerimaan manusia masih diperlukan.
- Klien menggunakan akun sah yang disampaikan secara privat. Jangan menyimpan password, magic link, data jamaah atau rekening di laporan.
- Catat perangkat/browser, waktu, langkah, hasil aktual, bukti (screenshot yang disamarkan), penanggung jawab dan status PASS/FAIL/BLOCKED. P0 = kehilangan data/keamanan/keuangan; P1 = alur utama terhalang; P2 = minor. P0/P1 wajib ditutup sebelum go-live.

## Matriks penerimaan
| ID | Peran / langkah | Hasil yang diharapkan | Bukti teknis sebelumnya | Penerimaan klien |
|---|---|---|---|---|
| U01 | Publik: buka beranda di HP & desktop, periksa logo, warna, hero | Identitas sesuai aset yang disetujui, tidak terpotong | Responsive Chromium lulus | Pending |
| U02 | Publik: buka sembilan menu, termasuk HALALOVE, Umroh Privé dan Galeri | Navigasi dan section yang dituju benar | Navigasi browser lulus | Pending |
| U03 | Publik: Program, filter jadwal mendatang/arsip, detail kedua paket aktif | Jadwal, harga, hotel, fasilitas dan ketentuan cocok dengan brosur resmi; arsip bukan penawaran aktif | HTTP/SEO lulus; akurasi materi perlu klien | Pending |
| U04 | Publik: buka CTA konsultasi dari beranda dan detail | Nomor 081361377520, pesan program sesuai; jangan kirim | CTA diuji | Pending |
| U05 | Publik: Tentang Kami dan Kontak | Nama direktur, alamat, nomor PPIU 91204112005570002 dan kontak benar; status izin diverifikasi klien | Nomor tampil di CI | Pending |
| U06 | Publik: Artikel, pencarian, kategori, Galeri | Artikel terbit saja; foto/video disetujui dan tampil sesuai sumber | Artikel/HTTP lulus pada fixture; konten live perlu klien | Pending |
| U07 | Publik: Daftar Duta | CTA hero dan bawah ke 08131502025, pesan pendaftaran tepat; jangan kirim | CRO lulus | Pending |
| U08 | Admin: login/logout, navigasi | Akses hanya bagi admin sah; tanpa akses anonim | HTTP dan keyboard lulus | Pending |
| U09 | Admin terisolasi: buat draft, preview, publish, edit dan hapus artikel uji | Draft tidak publik; artikel terbit dapat dibuka; perubahan valid | Draft/publish lulus; edit/hapus perlu pemeriksaan penerimaan | Pending |
| U10 | Admin terisolasi: buat/aktifkan Duta dan buat magic link | Link sekali pakai, kedaluwarsa 24 jam, akun terpisah | Regression lulus | Pending |
| U11 | Duta terisolasi: masuk, salin/bagikan tautan, pilih paket | Link sesuai akun, data orang lain tidak muncul | Regression lulus; clipboard/share manusia perlu diperiksa | Pending |
| U12 | Admin/Duta terisolasi: rujukan first/last, lock, tolak cookie | Atribusi sesuai kebijakan; pilihan privasi dihormati | Regression lulus | Pending |
| U13 | Admin terisolasi: checkout manual, DP, pelunasan, pembatalan/refund | Harga server benar; komisi hanya sesuai transaksi dan aturan; duplikasi ditolak | Regression lulus | Pending |
| U14 | Admin/Duta terisolasi: ajukan, approve, verifikasi pencairan manual | Saldo tidak minus karena pengajuan ganda; status dan riwayat sesuai; tidak ada transfer bank nyata | Regression/concurrency lulus | Pending |
| U15 | Publik: perangkat fisik Android/iPhone dan jaringan seluler | Menu, teks, CTA, gambar dan scroll mudah digunakan | Chromium emulasi saja | Pending |
| U16 | Tim teknis: robots, canonical, sitemap dan autentikasi | Staging noindex; simulasi produksi valid; dashboard tidak terindeks | SEO lulus | Pending |

## Rekonsiliasi scope terhadap PRD v2
PRD awal menetapkan Next.js/TypeScript/Tailwind/Supabase, CRUD program termasuk jadwal, harga, fasilitas, upload gambar/status, autentikasi dan peran admin, RLS, serta indikator konversi. Implementasi kandidat aktual Laravel/PHP + MySQL pada Railway dengan rencana Hostinger, berdasarkan keputusan berikutnya. Admin saat ini memiliki CMS artikel dan fitur operasional Duta/komisi/program affiliate, bukan CRUD penuh konten paket publik. Konfirmasi tertulis apakah perubahan stack dan batas CMS ini diterima; jika klien tetap meminta CRUD program publik, perlakukan sebagai gap wajib sebelum go-live. Jangan samakan pengaturan eligibility/komisi paket dengan CRUD paket publik. RLS Supabase tidak berlaku pada stack ini; pengendalian server-side perlu dinilai menurut arsitektur aktual. Belum ada baseline analitik/konversi. Feed Instagram otomatis belum disetujui sebagai integrasi berfungsi; materi galeri/izin aset dan status PPIU perlu konfirmasi. Pembayaran dan pencairan manual, tidak ada transfer otomatis.

## Persetujuan sebelum produksi
- Klien menyetujui cakupan akhir, konten, aset, kontak, PPIU, aturan komisi/pencairan/refund, privasi dan penerimaan seluruh skenario utama.
- Verifikasi ulang tanggal/durasi I'tikaf terhadap brosur resmi dan jadwal keberangkatan.
- Backup database terenkripsi dan uji restore pada database terpisah; verifikasi Hostinger PHP/MySQL dan document root Laravel public/.
- Uji autentikasi, migrasi, HTTPS dan kesiapan rollback; jangan menjalankan transaksi uji pada pembukuan live.
- DNS dan indexing hanya sesudah persetujuan. Search Console dan pengukuran CWV/konversi aktual dilakukan setelah cutover yang disetujui.

## Sign-off (diisi oleh pihak berwenang)
Nama/peran:
Tanggal:
Keputusan: Diterima / Diterima dengan catatan / Perlu revisi
ID temuan dan catatan:
Persetujuan migrasi: Belum / Ya

## Technical public UAT result — 9 Dec 2026
Run 48232914712 SUCCESS: 12 public/login routes HTTP 200, 2 protected route redirects, 6 WebP assets, both WhatsApp destinations, PPIU text, homepage anchors and staging noindex/robots/sitemap protection verified. GET only. Client acceptance remains pending. https://github.com/PebisnisDigital/azzuratour/actions/runs/48232914712

## Migration rehearsal
Added separate CI workflow using isolated MySQL fixture records, encrypted temporary SQL dump, restore to azzura_restore, exact logical dump comparison, migrations, PHP platform requirements and restored public HTTP smoke. Pending result; no live backups, DNS or production write performed.

## Staging domain rename
Railway service domain renamed to azzuratour.up.railway.app on 9 Dec 2026. APP_URL updated and indexing remains disabled. Previous hostname is replaced, not an alias. Reverify public routes and canonical on new host; existing old-host links require replacement. No production migration or DNS cutover.
