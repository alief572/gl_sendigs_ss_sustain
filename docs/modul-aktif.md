# Katalog Modul Aktif GL Sendigs

Sumber: tabel `dk_menu` + `dk_menu_akses` di `db_sendigs_ss_stm` (dibaca read-only, 2026-12-03).
Aktif = `tampil='Y'` (menu dan induknya) serta ada akses `r='Y'`. Total 45 menu yang bisa diklik.
Angka dalam kurung = `pn_jabatan` yang punya akses. Semua URL punya file controller dan method yang cocok.

| Modul | Menu (URL) | Controller (baris, pemanggilan PDF) |
|---|---|---|
| Dashboard | `dashboard` (0,1,6) | Dashboard (72) |
| Pilih Cabang | `login/bekasi`, `login/pemalang` (0,6) | Login (200) |
| Master | `Gl_laporan/master_coa` (0,6), `Gl_laporan/master_cabang` (0,6), `Gl_laporan/saldoawal` (0,1), `master/jurnal_header` (0) | Gl_laporan (2225, 15), Master (1482) |
| Jurnal | `jurnal/dana_keluar`, `jurnal/dana_masuk` (0,1,6), `jurnal/jvcost` (0,6), `jurnal/list_jv` (0,1), `Multi_bum` (0,1,6), `Multi_buk` (0,6) | Jurnal (1404, 5), Multi_bum (120, 3), Multi_buk (99, 2) |
| Posting | `posting_new` (0,1) | Posting_new (606) |
| Laporan Keuangan | `report/jurnal`, `labarugi`, `neraca`, `ledger`, `trial_balance` (0,1,6), `query_jurnal` (0,6) | Report (1575, 4) |
| Laporan Keuangan | `latihan/Trend_Account` (0,1), `latihan/list_ledger_control` (0,1,6) | Latihan (1031, 4) |
| Laporan Keuangan | `Ledger_in_query/list_liq3` (0,1) | Ledger_in_query (268) |
| Kartu Hutang | `kartu_hutang/`: kartu, rekap, umur, rekap umur (0) | Kartu_hutang (206) |
| Kartu Piutang | `kartu_piutang/`: kartu, rekap, umur, rekap umur, detail invoice (0) | Kartu_piutang (256) |
| Laporan Konsolidasi | `report/konsolidasi_neraca` (0,1,6), `konsolidasi_labarugi`, `konsolidasi_trial_balance` (0,6) | Report |
| Tutup Buku | `report/tutup_bulan`, `report/refresh_periode` (0,1,6), `report/tutup_tahun` (0,6) | Report |
| Utility | `latihan/JV`, `latihan/no_buk_setup` (0,1), `latihan/no_bum_setup` (0), `Gl_laporan/repleace_coa` (0,1) | Latihan, Gl_laporan |
| Setup | `setup/setup_menu`, `setup/setup_akses`, `setup/user_login` (0,1,6) | Setup (274) |

## Modul nonaktif

Tidak ikut di-upgrade dan tidak dihapus: Proses Marketing, Invoicing, Request, Pembayaran/Komisi, In/Out Barang,
Daftar Approval, Jurnal JV (menu induk), dan sebagian besar submenu Master lama.

File di luar menu aktif: `*_lama`, `Latihan2`, `tesemail`, `Email*`, `contoh`, `Konsolidasi`, `Report2`, `Posting`, dan lainnya.
Halaman aktif masih bisa memanggil sebagian file ini (contoh: Dashboard memuat `order_model` dan `invoice_model`,
Jurnal memuat `Model_latihan2`). File yang terpanggil ikut masuk scope upgrade.

## Jumlah user per jabatan (`dk_user`)

| pn_jabatan | User | Catatan |
|---|---|---|
| 0 | 6 | |
| 1 | 2 | |
| 2 | 5 | hanya melihat induk Master tanpa submenu aktif |
| 5 | 2 | tidak melihat menu aktif |
| 6 | 6 | |

## Status upgrade PHP 8.5.12 (2026-12-03)

Framework tetap CodeIgniter 3.1.13; folder `system/` tidak diubah.

| Perubahan | Alasan |
|---|---|
| `docker/Dockerfile`: `php:8.5.12-apache` + `mysqli pdo_mysql mbstring gd` | target upgrade; `gd` dan `mbstring` dibutuhkan mpdf |
| `composer.json`, `vendor/`: `mpdf/mpdf` 8.3.2; `application/libraries/M_pdf.php` | `MPDF57` fatal (juga di PHP 7.4) |
| `index.php` dan view: `E_DEPRECATED` disembunyikan; view yang sudah menyembunyikan Notice kini juga menyembunyikan Warning | di PHP 8 banyak Notice naik menjadi Warning dan tercetak di halaman/Excel |
| `views/latihan/ledger_control.php` | konstanta `All` fatal di PHP 8 |
| `controllers/Jurnal.php` (print_request_buk/bum) | `count()` pada string fatal di PHP 8 |
| `models/Piutang_cabang_m.php` | spasi setelah tag penutup membuat PDF Gl_laporan gagal |
| `views/Multi_bum/print_jv.php`, `views/jurnal/v_print*.php` | nama tabel `COA` menjadi `coa` agar cetak PDF jalan di MySQL Linux |

## Bug lama yang belum diperbaiki (juga terjadi di PHP 7.4 atau tidak bergantung versi PHP)

- `Ledger_in_query/list_liq3` error: query ke tabel `COA` (yang ada `coa`).
- Query `COA` huruf besar masih ada di file aktif lain: `Gl_laporan.php`, `Latihan.php`, `Liq_model.php`, `Master_model.php`, `views/jurnal/view_excel*.php`, `v_input_dana_masuk_edit.php`, `v_edit_master_jurnal2.php`.
- Kartu Hutang, Umur Kartu Hutang, Kartu Piutang, Umur Kartu Piutang, Detail Invoice: butuh `db_sendigs_gl_ss.ms_vendor` / `ms_customer` yang tidak ditemukan di server.
- Tombol cetak yang memanggil method yang tidak ada di model: sebagian besar `Gl_laporan/print_piutang_*`, `print_penjualan`, `proses_print_bln_mobil`, `print_all_jv` (Gl_laporan dan Latihan).
- Pesan notice/warning: `jurnal/dana_masuk`, `latihan/Trend_Account`, `report/refresh_periode`, Excel konsolidasi laba/rugi dan trial balance.
- `Login::bekasi` / `Login::pemalang` tidak men-set `logged_in`; menu "Pilih Cabang" tampaknya tidak berfungsi.
- Password hardcoded di `Login::pemalang_data` dan config database; SQL memakai interpolasi string; login memakai MD5.
- `phpinfo.php`, `tes.php`, `proses.php` ada di root web.
- `system/libraries/Mpdf.php`, kedua `Flasher.php`, dan `views/invoicing/v_detail.php` gagal lint; tiga yang pertama tidak ditemukan pemakainya, yang terakhir milik menu nonaktif.
