<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Required
 -  PHP ^8.1 > < 8.2
 - Postgresql / mariadb / mysql
 - composer

## Cara Replikasi
```bash
$ composer install
$ composer run post-root-package-install
$ composer run post-create-project-cmd
$
$ # sesuai data di .env seperti ORG_NAME , ORG_TYPE , ORG_REGION_CODE , ORG_LOGO_URL
$ # pastikan settingan DB sudah benar dan jalankan perintah berikut
$ php artisan migrate
$ # input data module perencanaa-data untuk region jateng ( only this available for now )
$ php artisan region:init jateng --module=perencanaan-data
$ # jalankan aplikasi
$ php artisan serve
```