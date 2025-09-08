## Fatal
  - di model App\Models\PerencanaanData ada penambahan field status dan migrasi db tidak ditambahkan untuk update table didatabase , sehingga ini akan memeberikan fatal error filed unknown. solusi nya tambahkan migrasi baru untuk update field table di database

## Optional
 - Response api tidak di format json , misal jika ada error api yg not found akan memberikan response html . di FE ini akan membingunkan yg konsum api ny karna format tidak jelas. solusi ny handle/catch semua error dari endpoint api dan selalu berikan response json & log error ke server log
 - bukan bug, tapi repo ny harus ny ada beberapa folder yg jika memang content ny di generate oleh applikasi, seharus ny ditambahkan kedalam .gitignore untuk menghindari push ke remote git data yg tidak perlu seperti isi dari -> public/kuisioner 