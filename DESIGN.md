# DESIGN.md — Magang DIKP

Arah: **tenang, tegas, mudah dibaca**. Aplikasi dipakai pemerintah daerah, jadi biru profesional dengan kontras tinggi, kartu putih datar, dan hierarki jelas. Tidak ada glass, blur, atau gradien dekoratif.

Dasar keputusan: rekomendasi data lokal `ui-ux-pro-max` (Government/Public Service → *Professional blue + high contrast*, Minimalism/Swiss, dashboard padat data) dan identitas yang sudah ada (biru, Plus Jakarta Sans). Tidak dibandingkan dengan situs nyata karena UXKIN tidak terhubung.

Token ada di `public/css/app.css` (`:root`). Halaman memakai nama token atau kelas, bukan nilai mentah.

## Warna (peran)
| Token | Nilai | Dipakai untuk |
|---|---|---|
| `--bg` | #F4F7FB | latar halaman |
| `--surface` | #FFFFFF | kartu, input, sidebar |
| `--line` / `--line-soft` | #D9E2EF / #E8EEF7 | border, pemisah baris |
| `--ink` / `--ink-2` / `--muted` | #0F172A / #334155 / #475569 | teks utama / label / teks pendukung (≥ 7:1 di atas putih) |
| `--primary` | #1D4ED8 | tombol utama, link aktif, bar progres (putih di atasnya 6,7:1) |
| `--primary-hover` | #1E40AF | hover, teks aksen |
| `--primary-tint` | #EAF1FF | menu aktif, item terpilih, callout |
| `--ok` `--warn` `--info` `--bad` (+ `-bg`) | hijau, kuning, biru, merah | status hadir/selesai, terlambat/revisi, review/dikerjakan, alpa/tinggi |

Status selalu memakai teks, bukan warna saja. Satu warna utama, tanpa warna aksen kedua.

## Tipografi
Plus Jakarta Sans (400/500/600/700). Badan 16px, tabel dan keterangan 14–15px, label 14px/600, judul halaman 28px (24px di ponsel), judul kartu 18px, angka statistik 30px dengan `tabular-nums`. Tinggi baris 1,5 untuk badan.

## Spasi, bentuk, bayangan
Skala 4/8/12/16/24/32 (`--s1`…`--s6`). Radius: 8 (kecil), 12 (tombol, input), 16 (kartu); pil hanya untuk status dan chip. Satu bayangan tipis untuk kartu.

## Komponen
- **Tombol**: tinggi minimal 44px (56px untuk aksi utama di ponsel). Utama = biru solid; sekunder = putih berborder biru; bahaya = border merah. Ada hover, fokus, dan nonaktif; setelah dikirim tombol otomatis nonaktif agar tidak dobel.
- **Fokus**: cincin biru 3px untuk semua elemen interaktif; ada tautan "Lewati ke konten".
- **Input**: 16px (mencegah zoom iOS), label di atas, tinggi 44px.
- **Tabel**: header lengket, baris hover, geser horizontal di layar sempit.
- **Navigasi**: panel = sidebar kiri (jadi baris geser di ponsel); anak magang = tab bawah (Beranda, Riwayat, Profil).
- **Keadaan kosong**: kotak putus-putus dengan petunjuk tindakan berikutnya.
- **Absen**: indikator GPS hidup (kuning mencari, merah di luar area, hijau siap) dengan jarak ke titik absen; tombol aktif hanya jika akurasi dan jarak memenuhi.

## Citra dan ikon
Avatar foto atau inisial. Belum memakai ikon; kalau ditambah, satu set (Lucide) SVG, bukan emoji.

## Hindari
Gradien ungu-biru, glassmorphism, kartu seragam tanpa hierarki, teks abu terang di atas putih, tombol di bawah 44px.
