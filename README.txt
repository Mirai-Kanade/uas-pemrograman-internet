UAS Pemrograman Internet
Ahmad Khalfi Ramadhan - 24101020

isinya:
- index.php = halaman form (bootstrap)
- proses_simpan.php = buat nyimpen data form ke db
- koneksi.php = buat konek ke database, ada di folder includes
- lihat_data.php = buat liat data yg udah masuk ke tabel (jaga2 buat ss tabel)
- sponsor.sql = tinggal import ke phpmyadmin, otomatis kebuat db sponsor & tabel profil

cara jalanin:
1. copy folder ke htdocs (xampp)
2. import sponsor.sql di phpmyadmin
3. cek dulu koneksi.php, kalo password mysql nya beda dari default ubah disitu
4. buka localhost/uas_pi/index.php

tabel profil:
id, nama_bisnis, nama_depan, nama_belakang, email, kode_area, nomor_telepon, created_at

note: kalo mau cek datanya udah masuk apa belum tinggal buka lihat_data.php
