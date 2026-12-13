# REST API Penerbit (mengikuti tutorial W11)
Isi folder tahap1, tahap2, tahap3 disalin ke proyek BERURUTAN, uji dulu tiap tahap.
Cmder, di folder proyek (C:\laragon\www\tubes-penerbit):
  xcopy penerbit-api\tahap1 . /E /Y /I
  php artisan route:list --path=api      (harus 5 route)
Tahap 2: php artisan install:api -> tambah HasApiTokens di app/Models/User.php
  xcopy penerbit-api\tahap2 . /E /Y /I   (route:list harus 7 route)
Tahap 3: xcopy penerbit-api\tahap3 . /E /Y /I
Middleware 'role' (RoleMiddleware) dan PenerbitPolicy sudah ada dari tugas Pekan 9, dipakai ulang.
