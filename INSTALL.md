# LANGKAH-LANGKAH INSTALLASI APLIKASI PKT

## PERSIAPAN SOURCE CODE

* DOWNLOAD SOURCE CODE DARI GIT REPO

```shell
git clone git@10.15.34.82:egov/pkt.git pktprod
cd pktprod
git merge development
git push origin master
```

* DOWNLOAD LARAVEL VENDOR DEPENDENCIES
> jalankan perintah berikut didalam folder pktprod dan tunggu hingga selesai

```shell
composer update
```

* SET FOLDER PERMISSION
> folder storage dan bootstrap/cache harus dapat ditulis oleh user webserver (www-data atau nginx)

```shell
chmod 777 -R storage/
chmod 777 -R bootstrap/cache/
```

* SET .env CONFIG FILE
> copy file .env dari pktdev lalu modifikasi database connection ke database baru untuk production
> pastikan APP_ENV=production dan DB_* sudah diupdate sesuai settingan untuk database baru untuk production
> ganti juga APP_URL dengan alamat url yang baru

* SETUP DATABASE PKT
> buat database baru dengan default character set utf8mb4 dan default collation utf8mb4_general_ci
> pastikan file .env sudah diupdate dengan konfigurasi yang sesuai untuk database production
> jalankan perintah berikut untuk migrasi database dan menambahkan data awal

```shell
php artisan migrate --force
php artisan db:seed --force
```

> username awal untuk login hanya admin dan superadmin dengan password jakarta
