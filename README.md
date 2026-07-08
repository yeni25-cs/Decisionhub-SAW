# DecisionHub-SAW

DecisionHub-SAW adalah aplikasi Sistem Pendukung Keputusan (SPK) berbasis web yang dibangun menggunakan Laravel 13 dengan metode Simple Additive Weighting (SAW). Aplikasi ini dirancang agar dapat digunakan untuk berbagai kasus pengambilan keputusan, seperti pemilihan laptop, penerima beasiswa, penilaian karyawan terbaik, pemilihan smartphone, dan kasus lainnya.

## Teknologi

- Laravel 13
- PHP 8.3
- MySQL
- AdminLTE 3
- Bootstrap 5

## Fitur

- Login & Authentication
- Manajemen Kasus
- Manajemen Kriteria
- Manajemen Alternatif
- Penilaian Alternatif
- Perhitungan Metode SAW
- Normalisasi Matriks
- Perankingan
- Laporan Hasil

## Instalasi

```bash
git clone https://github.com/yeni25-cs/Decisionhub-SAW.git

cd Decisionhub-SAW

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan serve
```

## Lisensi

Project ini dibuat untuk keperluan pembelajaran dan pengembangan Sistem Pendukung Keputusan menggunakan metode SAW.