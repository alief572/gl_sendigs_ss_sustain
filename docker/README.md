# Docker lokal

Stack: Apache + PHP 7.4 dengan database remote `206.84.97.107:3306`, database `db_sendigs_ss_stm`, user `alief`. Docker Desktop dengan Linux containers dan Docker Compose v2 diperlukan.

Simpan password database remote pada `DB_PASSWORD` di file `.env` lokal. File ini diabaikan Git dan tidak disalin ke image Docker. Service `web` tidak lagi menunggu database lokal; koneksi `default` dan `accounting` memakai database remote yang sama.

Untuk menerapkan perubahan koneksi pada aplikasi yang sudah berjalan:

```powershell
docker compose up -d --build web
```

Service `db` di bawah tetap tersedia sebagai database lokal opsional. Instruksi import berikut hanya untuk database lokal tersebut, bukan database remote aplikasi.

Jalankan dari root project:

```powershell
docker compose config --quiet
docker compose build --pull
docker compose up -d
docker compose ps
```

Aplikasi: http://localhost:8080/index.php. MySQL dari host: `127.0.0.1:3307`, database `db_sendigs_ss_sustain`, user `sendigs`, password `sendigs_local`. Password root lokal: `root`. Kredensial ini khusus pengembangan lokal.

Konfigurasi dalam `application/config/docker` disalin ke direktori konfigurasi `development` hanya di dalam image, karena bootstrap project menerima environment `development`, `testing`, dan `production`. File development di host tetap utuh. Kedua koneksi (`default` dan `accounting`) mengarah ke service `db`. Source disalin ke image; setelah mengubah source, jalankan `docker compose up -d --build`.

Database baru masih kosong. Import dump SQL project yang sesuai (ganti path contoh):

```powershell
docker compose cp ./backup.sql db:/tmp/backup.sql
docker compose exec db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysql -u"$MYSQL_USER" "$MYSQL_DATABASE" < /tmp/backup.sql'
docker compose exec db rm /tmp/backup.sql
```

Data disimpan pada volume `db_data`. `docker compose down` mempertahankan data; `docker compose down -v` menghapusnya. Jika volume sudah pernah diinisialisasi, perubahan MYSQL_USER/MYSQL_PASSWORD tidak otomatis memperbarui akun di dalamnya; buat akun yang sesuai secara manual sebelum menjalankan aplikasi.

Periksa log dengan `docker compose logs web db`. PHP 7.4 merupakan versi lama; setup ini ditujukan untuk menjalankan project legacy secara lokal.
