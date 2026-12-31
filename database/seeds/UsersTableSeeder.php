<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run()
  {
        // Default password
        // $defaultPassword = app()->environment('production') ? str_random() : 'rahasia';
    $defaultPassword = app()->environment('production') ? 'jakarta' : 'rahasia';
    $this->command->getOutput()->writeln("<info>Default password:</info> $defaultPassword");

        // Create super admin user
    $user = new User();
    $role = new Role();

    try {
      /** @var Role $administratorRole */
      $administratorRole = $role->firstOrNew([
        'name' => 'superadmin',
      ]);
      $administratorRole->fill([
        'display_name' => 'Administrator',
        'description' => 'Akses semua fitur',
        'order' => 0,
        'menu' => 'admin',
        'home' => 'dashboard',
        'dashboard' => 'admin',
      ]);
      $administratorRole->save();
    } catch (\Exception $e) {
      // $this->command->info($e->getMessage());
    }

    try {
      $superadmin = $user->create([
        'username' => 'superadmin',
        'name' => 'Super admin',
        'alamat' => 'Jl. Buntu No. 123',
        'ponsel' => '081234358567',
        'email' => 'superadmin@pkt.jakarta.go.id',
        'email_verified_at' => now(),
        'password' => bcrypt($defaultPassword),
        'active' => true,
        'locale' => app()->getLocale(),
        'timezone' => config('app.timezone'),
      ]);
      // $superadmin->save();
      $superadmin->roles()->save($administratorRole);

    } catch (\Exception $e) {
      // $this->command->info($e->getMessage());
    }

    foreach ([
      'Manage Content',
      'Manage User',
      'Manage Aktifitas Tahapan',
      'Manage Referensi',
      'Manage Pelatihan',
      'Manage Pendamping',
      'Manage Kasatpel',
      'Manage Peserta',
      'Manage Katalog',
      'Manage Pemodalan',
      'Manage Pemasaran',
      'Manage Laporan Keuangan',
      'Manage Rekrutmen Pendamping',
      'Dashboard View',
      'Download Report',
      'Ganti Pendamping',
      'Tracking Peserta',
      'Lihat Peserta',
      'Edit Profil',
      'Cek Perizinan PTSP',
      'Verifikasi Tahapan',
      'Validasi Tahapan',
      'Input Aktifitas Tahapan',
      'Cek Pemberkasan',
      'Upload Dokumen',
      'Register Pelatihan',
      'Ganti Pelatihan',
      'Toggle Registrasi Pelatihan',
    ] as $name) {
      try {
        $administratorRole->permissions()->create(['name' => $name]);
      } catch (\Exception $e) {
        // $this->command->info($e->getMessage());
      }
    }

    try {
      /** @var Role $pimpinanPemprovRole */
      $pimpinanPemprovRole = $role->firstOrNew([
        'name' => 'pimpinan',
      ]);
      $pimpinanPemprovRole->fill([
        'display_name' => 'Pimpinan Pemprov',
        'description' => 'Akses fitur selain manajemen akses',
        'order' => 1,
        'menu' => 'pimpinan',
        'home' => 'dashboard',
        'dashboard' => 'pimpinan',
      ]);
      $pimpinanPemprovRole->save();
    } catch (\Exception $e) {
      // $this->command->info($e->getMessage());
    }

    foreach ([
      'Dashboard View',
      'Tracking Peserta',
      'Lihat Peserta',
      'Download Report',
    ] as $name) {
      try {
        $pimpinanPemprovRole->permissions()->create(['name' => $name]);
      } catch (\Exception $e) {
        // $this->command->info($e->getMessage());
      }
    }

    try {
      /** @var Role $pimpinanSkpdRole */
      $pimpinanSkpdRole = $role->firstOrNew([
        'name' => 'kepala',
      ]);
      $pimpinanSkpdRole->fill([
        'display_name' => 'Kepala SKPD',
        'description' => 'Akses fitur selain manajemen akses di SKPD',
        'order' => 2,
        'menu' => 'pimpinan',
        'home' => 'dashboard',
        'dashboard' => 'pimpinan',
      ]);
      $pimpinanSkpdRole->save();
    } catch (\Exception $e) {
      // $this->command->info($e->getMessage());
    }

    foreach ([
      'Dashboard View SKPD',
      'Tracking Peserta SKPD',
      'Lihat Peserta SKPD',
      'Download Report SKPD',
    ] as $name) {
      try {
        $pimpinanSkpdRole->permissions()->create(['name' => $name]);
      } catch (\Exception $e) {
        // $this->command->info($e->getMessage());
      }
    }

    try {
      /** @var Role $adminSkpdRole */
      $adminSkpdRole = $role->firstOrNew([
        'name' => 'admin',
      ]);
      $adminSkpdRole->fill([
        'display_name' => 'Admin SKPD',
        'description' => 'Mengelola peserta dibawah SKPD tersebut',
        'order' => 3,
        'menu' => 'skpd',
        'home' => 'dashboard',
        'dashboard' => 'skpd',
      ]);
      $adminSkpdRole->save();
    } catch (\Exception $e) {
      // $this->command->info($e->getMessage());
    }

    foreach ([
      'Dashboard View SKPD',
      'Tracking Peserta SKPD',
      'Manage Pelatihan SKPD',
      'Manage Pendamping SKPD',
      'Manage Kasatpel SKPD',
      'Manage Referensi SKPD',
      'Manage Rekrutmen Pendamping SKPD',
    ] as $name) {
      try {
        $adminSkpdRole->permissions()->create(['name' => $name]);
      } catch (\Exception $e) {
        // $this->command->info($e->getMessage());
      }
    }

    try {
      /** @var Role $kasatpelSkpdRole */
      $kasatpelSkpdRole = $role->firstOrNew([
        'name' => 'kasatpel',
      ]);
      $kasatpelSkpdRole->fill([
        'display_name' => 'Kasatpel SKPD',
        'description' => 'Mengelola Peserta dibawah SKPD tersebut',
        'order' => 4,
        'menu' => 'kasatpel',
        'home' => 'dashboard',
        'dashboard' => 'kasatpel',
      ]);
      $kasatpelSkpdRole->save();

    } catch (\Exception $e) {
      // $this->command->info($e->getMessage());
    }

    foreach ([
      'Manage Pemodalan SKPD',
      'Manage Pemasaran SKPD',
      'Manage Laporan Keuangan SKPD',
      'Dashboard View SKPD',
      'Tracking Peserta SKPD',
      'Toggle Registrasi Pelatihan SKPD',
      'Manage Pendamping SKPD',
      'Ganti Pendamping SKPD',
      'Manage Peserta SKPD',
      'Validasi Tahapan SKPD',
      'Cek Pemberkasan SKPD',
      'Manage Pelatihan SKPD',
    ] as $name) {
      try {
        $kasatpelSkpdRole->permissions()->create(['name' => $name]);
      } catch (\Exception $e) {
        // $this->command->info($e->getMessage());
      }
    }

    try {
      /** @var Role $pendampingSkpdRole */
      $pendampingSkpdRole = $role->firstOrNew([
        'name' => 'pendamping',
      ]);
      $pendampingSkpdRole->fill([
        'display_name' => 'Pendamping',
        'description' => 'Mengelola peserta yang didampinginya',
        'order' => 5,
        'menu' => 'pendamping',
        'home' => 'dashboard',
        'dashboard' => 'pendamping',
      ]);
      $pendampingSkpdRole->save();

    } catch (\Exception $e) {
      // $this->command->info($e->getMessage());
    }

    foreach ([
      'Manage Peserta Pendamping',
      'Manage Pemodalan Pendamping',
      'Manage Pemasaran Pendamping',
      'Manage Laporan Keuangan Pendamping',
      'Manage Katalog Pendamping',
      'Dashboard View Pendamping',
      'Tracking Peserta Pendamping',
      'Lihat Peserta Pendamping',
      'Verifikasi Tahapan Pendamping',
      // 'Validasi Tahapan Pendamping',
      'Input Aktifitas Tahapan Pendamping',
      'Cek Pemberkasan Pendamping',
      'Upload Dokumen Pendamping',
      'Register Pelatihan Pendamping',
      'Ganti Pelatihan Pendamping',
      'Edit Profil Pendamping',
      'Cek Perizinan PTSP Pendamping',
    ] as $name) {
      try {
        $pendampingSkpdRole->permissions()->create(['name' => $name]);
      } catch (\Exception $e) {
        // $this->command->info($e->getMessage());
      }
    }

    try {
      /** @var Role $masyarakatRole */
      $masyarakatRole = $role->firstOrNew([
        'name' => 'masyarakat',
      ]);
      $masyarakatRole->fill([
        'display_name' => 'Masyarakat',
        'description' => 'Mengelola kepesertaan sendiri',
        'order' => 6,
        'menu' => 'peserta',
        'home' => 'peserta-pendaftaran/create',
        'dashboard' => 'peserta',
      ]);
      $masyarakatRole->save();
    } catch (\Exception $e) {
      // $this->command->info($e->getMessage());
    }

    foreach ([
      'Manage Pemodalan Sendiri',
      'Manage Pemasaran Sendiri',
      'Manage Laporan Keuangan Sendiri',
      'Dashboard View Sendiri',
      'Edit Profil Sendiri',
      'Upload Dokumen Sendiri',
      'Register Pelatihan Sendiri',
      'Ganti Pelatihan Sendiri',
      'Input Aktifitas Tahapan Sendiri',
      'Tracking Peserta Sendiri',
      'Manage Katalog Sendiri',
      'Cek Perizinan PTSP Sendiri',
    ] as $name) {
      try {
        $masyarakatRole->permissions()->create(['name' => $name]);
      } catch (\Exception $e) {
        // $this->command->info($e->getMessage());
      }
    }

    //@fix tambahkan profil untuk jenis peserta, kasatpel, dan pendamping
    try {
        // 1 administrator
      /** @var User $administrator */
      $administrator = $user->create([
        'username' => 'admin',
        'name' => 'Administrator',
        'alamat' => 'DKI Jakarta',
        'ponsel' => '012345678',
        'email' => 'admin@pkt.jakarta.go.id',
        'email_verified_at' => now(),
        'password' => bcrypt($defaultPassword),
        'active' => true,
        'locale' => app()->getLocale(),
        'timezone' => config('app.timezone'),
      ]);

      $administrator->roles()->save($administratorRole);
    } catch (\Exception $e) {
      // $this->command->info($e->getMessage());
    }


    // try {
    //   $pimpinanPemprov = $user->create([
    //     'username' => 'pimpinan',
    //     'name' => 'Pimpinan',
    //     'alamat' => 'Jl. Simpang 3 No. 21',
    //     'ponsel' => '081112324242',
    //     'email' => 'pimpinan@pkt.id',
    //     'email_verified_at' => now(),
    //     'password' => bcrypt($defaultPassword),
    //     'active' => true,
    //     'locale' => app()->getLocale(),
    //     'timezone' => config('app.timezone'),
    //   ]);

    //   $pimpinanPemprov->roles()->save($pimpinanPemprovRole);
    // } catch (\Exception $e) {
    //   $this->command->info($e->getMessage());
    // }



    // try {
    //   $adminSkpd = $user->create([
    //     'username' => 'admin.skpd',
    //     'name' => 'Admin SKPD Test',
    //     'alamat' => 'Jl. Untung No. 12',
    //     'ponsel' => '0817344183843',
    //     'email' => 'admin.skpd@pkt.id',
    //     'email_verified_at' => now(),
    //     'password' => bcrypt($defaultPassword),
    //     'active' => true,
    //     'locale' => app()->getLocale(),
    //     'timezone' => config('app.timezone'),
    //   ]);

    //   $adminSkpd->roles()->save($adminSkpdRole);
    // } catch (\Exception $e) {
    //   $this->command->info($e->getMessage());
    // }




    // try {
    //   $kasatpel = $user->create([
    //     'username' => 'kasatpel',
    //     'name' => 'Kasatpel SKPD test',
    //     'alamat' => 'Jl. Simpel No. 33',
    //     'ponsel' => '084736234343',
    //     'email' => 'kasatpel@pkt.id',
    //     'email_verified_at' => now(),
    //     'password' => bcrypt($defaultPassword),
    //     'active' => true,
    //     'locale' => app()->getLocale(),
    //     'timezone' => config('app.timezone'),
    //   ]);

    //   $kasatpel->roles()->save($kasatpelSkpdRole);
    // } catch (\Exception $e) {
    //   $this->command->info($e->getMessage());
    // }




    // try {
    //   $pendamping = $user->create([
    //     'username' => 'pendamping',
    //     'name' => 'Pendamping SKPD test',
    //     'alamat' => 'Jl. Kelapa 2 No. 11',
    //     'ponsel' => '0823432455',
    //     'email' => 'pendamping@pkt.id',
    //     'email_verified_at' => now(),
    //     'password' => bcrypt($defaultPassword),
    //     'active' => true,
    //     'locale' => app()->getLocale(),
    //     'timezone' => config('app.timezone'),
    //   ]);

    //   $pendamping->roles()->save($pendampingSkpdRole);
    // } catch (\Exception $e) {
    //   $this->command->info($e->getMessage());
    // }


    //     // 5 masyarakat
    // for ($i = 1; $i <= 5; $i++) {
    //   try {
    //     $masyarakat = $user->create([
    //       'username' => "peserta$i",
    //       'name' => "Peserta $i test",
    //       'alamat' => 'Jl. Biasa No. 1' . $i,
    //       'ponsel' => '08134532434' . $i,
    //       'email' => "peserta$i@pkt.id",
    //       'email_verified_at' => now(),
    //       'password' => bcrypt($defaultPassword),
    //       'active' => true,
    //       'locale' => app()->getLocale(),
    //       'timezone' => config('app.timezone'),
    //     ]);

    //     $masyarakat->roles()->save($masyarakatRole);
    //   } catch (\Exception $e) {
    //     $this->command->info($e->getMessage());
    //   }

    // }

        // 10 random client users
        // factory(User::class)->times(10)->create();

    $this->command->info('User data seeded');
  }
}
