# WordPress Multisite - Aceh Besar

Proyek ini merupakan implementasi WordPress Multisite berbasis subfolder untuk menampilkan informasi beberapa kecamatan di Kabupaten Aceh Besar.

## Instalasi Lokal

1. Clone repository:
   ```
   git clone https://github.com/username/wordpress-multisite-aceh.git
   ```

2. Pindahkan ke folder htdocs atau www:
   ```
   mv wordpress-multisite-aceh ke htdocs/
   ```

3. Buat database baru di phpMyAdmin (nama bebas, contoh: wp_multisite)

4. Import file database:
   - Buka phpMyAdmin → pilih database baru
   - Klik Import → pilih file database/wordpress-multisite.sql

5. Ubah file wp-config-sample.php jadi wp-config.php dan atur:
   - DB_NAME, DB_USER, DB_PASSWORD

6. Jalankan melalui browser:
   http://localhost/wordpress-multisite-aceh/

## Catatan
- Multisite ini menggunakan mode subdomain
- Pastikan file .htaccess aktif
# WordPress-Multisite
