// import download from './download'
// restu
export default app => {
  // console.log(app.profil);
  // console.log("ukpd"+app.profil.skpd.is_ukpd);
  return [
    {
      name: 'Dashboard',
      icon: 'fe fe-trending-up',
      access: true,
      children: [
        {
          name: 'Dashboard',
          url: '/dashboard',
          access:
            app.user.can('Dashboard View') ||
            app.user.can('Dashboard View SKPD') ||
            app.user.can('Dashboard View Pendamping') ||
            app.user.can('Dashboard View Sendiri')
        },
        {
          name: 'Dashboard',
          url: '/dashboard2',
          access: app.user.can('Dashboard V2 View')
        },
        {
          name: 'Dashboard Indikator',
          url: '/dashboard-indikator',
          access: true
        },
        {
          name: 'Dashboard Profil Usaha',
          url: '/dashboard-profil-usaha',
          access: app.user.can('Dashboard Profil Usaha')
        },
        {
          name: 'Dashboard Profil Kurasi',
          url: '/dashboard-profil-kurasi',
          access: true
        },
        {
          name: 'Dashboard E-Order',
          url: '/dashboard-eorder',
          access: true
        },
        // {
        //   name: 'Dashboard Identifikasi',
        //   url: '/dashboard-identifikasi',
        //   access: true
        // },
        // {
        //   name: 'Dashboard Verifikasi',
        //   url: '/dashboard-verifikasi',
        //   access: true
        // },
        {
          name: 'Dashboard Close Loop',
          url: '/dashboard-CloseLoop',
          access: true
        },

        {
          name: 'Dashboard Reaktivasi',
          url: '/dashboard-reaktivasi',
          access: true
        },
        {
          name: 'Dashboard Bantuan',
          url: '/penerimabantuan',
          access: app.user.can('Dashboard Bantuan')
        },
        {
          name: 'Data Kurasi',
          url: '/datakurasi',
          access: true
        },
        {
          name: 'Dashboard Qris',
          url: '/dataqris/',
          access: true
        },
        {
          name: 'Dashboard Monitoring WUIB',
          url: '/dashboard-monitoring-wuib/',
          access: true
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Tracking Status',
      url: '/tracking-status',
      icon: 'fe fe-hash',
      access: true
    },
    {
      name: 'Cek Perizinan',
      url: '/cek-perizinan',
      icon: 'fe fe-copy',
      access: app.user.can('Cek Perizinan')
    },
    {
      name: 'Kurasi',
      url: '/kurasi',
      icon: 'fe fe-pocket',
      access: true
    },
    {
      name: 'Verifikasi Katalog',
      url: '/katalog-verifikasi',
      icon: 'fe fe-box',
      access: app.user.can('Verifikasi Katalog Peserta')
    },
    { divider: true, access: true },
    {
      name: 'Pengaturan Pengguna',
      icon: 'fe fe-users',
      access:
        app.user.can('Manage Peserta SKPD') ||
        app.user.can('Manage Kasatpel SKPD') ||
        app.user.can('Manage Pendamping SKPD'),
      children: [
        {
          name: 'Validasi Peserta Non DKI',
          url: '/registrasi-nondki',
          access: app.user.can('Manage Peserta SKPD')
        },
        {
          name: 'Peserta',
          url: '/peserta',
          access: app.user.can('Manage Peserta SKPD')
        },
        {
          name: 'Peserta Pra PKT',
          url: '/peserta-prapkt',
          access: app.user.can('Manage Peserta SKPD')
        },
        {
          name: 'Kasatpel',
          url: '/kasatpel',
          access: app.user.can('Manage Kasatpel SKPD')
        },
        {
          name: 'Pendamping',
          url: '/pendamping',
          access: app.user.can('Manage Pendamping SKPD')
        },
        // {
        //   name: 'Mutasi Kasatpel',
        //   url: '/mutasi-kasatpel',
        //   access: app.user.can('Manage Kasatpel SKPD')
        // },
        {
          name: 'Mutasi Kasatpel',
          url: '/kasatpel-plt',
          access: app.user.can('Manage Mutasi Kasatpel')
        },
        {
          name: 'Mutasi Pendamping',
          url: '/mutasi-pendamping',
          access: app.user.can('Manage Mutasi Pendamping')
        },
        {
          name: 'Ganti SKPD Peserta',
          url: '/ganti-skpd',
          access: true
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Profil Usaha',
      icon: 'fe fe-trending-up',
      access: app.user.can('Manage Peserta SKPD'),
      children: [
        {
          name: 'Profil Usaha',
          url: '/peserta-input-profil-usaha',
          access: true
        },
        {
          name: 'Profil Usaha Peserta (2018)',
          url: '/profil-usaha-peserta-2018/',
          access: true
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Pengaturan KPI',
      icon: 'fe fe-edit',
      access: app.user.can('Manage Kpi Target'),
      children: [
        {
          name: 'KPI Target',
          url: '/kpi-target',
          access: app.user.can('Manage Kpi Target')
        },
        {
          name: 'KPI Validasi Realisasi',
          url: '/kpi-validasi',
          access: app.user.can('Manage Kpi')
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Pengaturan Indikator',
      icon: 'fe fe-trending-up',
      access: app.user.can('Manage Indikator Kasatpel'),
      children: [
        {
          name: 'Indikator Keberhasilan',
          url: '/indikator-keberhasilan/',
          access: true
        },
        {
          name: 'Indikator (2018)',
          url: '/indikator-keberhasilan-2018/',
          access: true
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Pengaturan Referensi',
      icon: 'fe fe-layers',
      access:
        app.user.can('Manage Referensi SKPD') ||
        app.user.can('Manage Pelatihan SKPD'),
      children: [
        {
          name: 'Pelatihan Kolaborasi',
          url: '/pelatihan-kolaborator',
          access: app.user.can('Manage Referensi SKPD')
        },
        // {
        //   name: 'Jenis Pelatihan',
        //   url: '/jenis-pelatihan',
        //   access: app.user.can('Manage Pelatihan SKPD')
        // },
        {
          name: 'Pelatihan APBD',
          url: '/pelatihan',
          access: app.user.can('Manage Pelatihan SKPD')
        },
        {
          name: 'Pendampingan',
          url: '/pendampingan',
          access: true
        },
        {
          name: 'Event Pemasaran',
          url: '/event/',
          access: true
        },
        {
          name: 'Pelatihan Mundur',
          url: '/pelatihan-mundur',
          access: app.user.can('Manage Pelatihan Mundur')
        },
        {
          name: 'Tahapan Mundur',
          url: '/tahapan-mundur',
          access: app.user.can('Manage Tahapan Mundur')
        },
        {
          name: 'Target',
          url: '/target',
          access: app.user.can('Manage Target')
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Fasilitas',
      icon: 'fe fe-book',
      access:
        app.user.can('Manage Fasilitas') ||
        app.user.can('Monitoring Fasilitas'),
      children: [
        {
          name: 'Pengumuman',
          url: '/pengumuman',
          access: app.user.can('Manage Fasilitas')
        },
        {
          name: 'Referensi Pertanyaan',
          url: '/ref-pertanyaan-fasilitas',
          access: app.user.can('Manage Fasilitas')
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Bantuan Usaha',
      icon: 'fe fe-book',
      access:
        app.user.can('Manage Fasilitas') ||
        app.user.can('Monitoring Fasilitas') ||
        app.user.can('Manage WUIB'),
      children: [
        // {
        //   name: 'Referensi Pertanyaan',
        //   url: '/ref-pertanyaan-fasilitas',
        //   access: app.user.can('Manage Fasilitas')
        // },
        {
          name: 'Barang',
          url: '/barang-bantuan-usaha',
          access: app.user.can('Manage Fasilitas')
        },
        {
          name: 'Pelatihan WUIB',
          url: '/wuib',
          access: app.user.can('Manage WUIB')
        },
        {
          name: 'Bantuan Usaha',
          url: '/bantuan-usaha',
          access: app.user.can('Manage Fasilitas')
        },
        {
          name: 'Monitoring',
          url: '/monitoring-bantuan-usaha-peserta',
          access: app.user.can('Manage Monitoring Bantuan Usaha')
        },
        {
          name: 'Kasi',
          url: '/kasi',
          access: app.user.can('Manage Kasi')
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Pengaturan Rekrutmen',
      icon: 'fe fe-users',
      access: app.user.can('Manage Rekrutmen Pendamping SKPD'),
      children: [
        {
          name: 'Pengumuman Seleksi',
          url: '/rekrutmen-seleksi',
          access: true
        },
        {
          name: 'Peserta Seleksi',
          url: '/pengumuman-seleksi/peserta',
          access: true
        },
        {
          name: 'Reset Password Peserta',
          url: '/reset-password-peserta',
          access: true
        }
      ]
    },
    // { divider: true, access: true },
    // {
    //   name: 'Pengaturan Event Pemasaran',
    //   icon: 'fe fe-calendar',
    //   access: app.user.can('Manage Event SKPD'),
    //   children: [{
    //     name: 'Pendaftaran Event',
    //     url: '/event/',
    //     access: true
    //   },]
    // },
    { divider: true, access: true },
    {
      name: 'Pedoman',
      icon: 'fe fe-download',
      access: true,
      children: [
        {
          name: 'Pergub PKT',
          url: '/pedoman/pergub_102_2018.pdf',
          access: true
        },
        {
          name: 'Buku Manual',
          url: '/pedoman/Buku_Manual_ePKT.pdf',
          access: true
        },
        {
          name: 'Indikator Keberhasilan',
          url: '/pedoman/indikatorkeberhasilan.pdf',
          access: true
        },
        {
          name: 'Rekrutmen',
          url: '/pedoman/rekrutmen/rekrutmen.pdf',
          access: true
        },
        {
          name: 'Event',
          url: '/pedoman/buku_manual_modul_event.pdf',
          access: true
        },
        {
          name: 'Paparan Aplikasi PKT',
          url: '/pedoman/paparan_no_2.pdf',
          access: true
        }
      ]
    }
  ]
}
