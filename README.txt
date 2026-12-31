LCBI ONLINE RECRUITMENT & BARCODE MANAGEMENT SYSTEM

INSTALLASI XAMPP
1. Copy folder recruitment_barcode ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin
4. Import file database.sql.
5. Buka http://localhost/recruitment_barcode/login.php

LOGIN DEFAULT
Username: admin
Password: password

FITUR
- Login administrator HRD
- Dashboard ringkasan pelamar dan lowongan
- Buat lowongan dan QR Code khusus per posisi
- Form lamaran online via scan QR Code
- Upload CV PDF/DOC/DOCX maksimal 5 MB
- Nomor registrasi otomatis dan QR Code registrasi
- Pencarian pelamar dan update tahapan seleksi
- Export rekap pelamar ke CSV (dapat dibuka di Excel)

CATATAN
- QR Code menggunakan library qrcodejs dari CDN; browser memerlukan koneksi internet saat membuat QR.
- Untuk akses pelamar dari HP, komputer server harus dapat dijangkau melalui jaringan dan gunakan alamat IP/domain server. Jangan gunakan localhost pada QR bila pelamar memakai HP lain.
- Ganti password default sebelum dipakai operasional. Implementasi ini merupakan starter MVP; tambahkan HTTPS, backup, pembatasan akses upload, audit log, dan kebijakan privasi sebelum produksi.
