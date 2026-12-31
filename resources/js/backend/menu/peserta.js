// import download from './download'

export default app => {
  let pks_slug_path = app.profil.pks !== null ? app.profil.pks.slug_path : ''
  let ktp_jakarta = app.profil.ktp_jakarta == 1

  return [
    {
      name: 'Beranda',
      url: '/peserta/beranda',
      icon: 'fe fe-home',
      access: true
    },

    {
      name: 'Dokumen',
      url: '/peserta-dokumen',
      icon: 'fe fe-folder',
      access: true
    },
    // {
    //   name: 'Dashboard',
    //   url: '/dashboard',
    //   icon: 'fe fe-trending-up',
    //   access: app.user.can('Dashboard View Sendiri')
    // },

    // {
    //   name: 'Tahapan',
    //   icon: 'fe fe-grid',
    //   access: false,
    //   children: [
    //     // {
    //     //   name: 'Pendaftaran',
    //     //   url: '/peserta-pendaftaran',
    //     //   icon: 'fe fe-list',
    //     //   access: true
    //     // },
    //     {
    //       name: 'Pelatihan APBD',
    //       url: '/peserta-pelatihan',
    //       icon: 'fe fe-activity',
    //       access: ktp_jakarta //@fix dan sudah mendaftar disalah satu program/kelompok sasaran
    //     },
    //     {
    //       name: 'Pendampingan',
    //       url: '/peserta-pendampingan',
    //       icon: 'fe fe-users',
    //       access: ktp_jakarta //@fix cek level aktif saat ini
    //     },
    //     {
    //       name: 'Perizinan',
    //       url: '/peserta-perizinan',
    //       icon: 'fe fe-check-circle',
    //       access: app.user.can('Input Aktifitas Tahapan Sendiri')
    //     },
    //     {
    //       name: 'Pemasaran',
    //       url: '/peserta-pemasaran',
    //       icon: 'fe fe-shopping-cart',
    //       access: ktp_jakarta
    //     },
    //     {
    //       name: 'Pelaporan Keuangan',
    //       url: '/peserta-pelaporan',
    //       icon: 'fe fe-book',
    //       access: app.user.can('Input Aktifitas Tahapan Sendiri')
    //     },
    //     {
    //       name: 'Permodalan',
    //       url: '/peserta-pemodalan',
    //       icon: 'fe fe-credit-card',
    //       access: app.user.can('Input Aktifitas Tahapan Sendiri')
    //     },
    //   ]
    // },
    {
      name: 'Menu Peserta Jakpreneur',
      icon: 'fe fe-folder-plus',
      // access: app.profil.pks !== null,
      access: true,
      children: [
        {
          name: 'Profil Usaha',
          url: '/profil-usaha',
          icon: 'fe fe-shopping-bag',
          access: true
        },
        {
          name: 'Pelatihan',
          url: '/peserta-pelatihan',
          icon: 'fe fe-activity',
          access: true // ktp_jakarta untuk pelatihan apbd
        },
        // {
        //   name: 'Pelatihan Kolaborasi',
        //   url: '/pelatihan-kolaborators',
        //   icon: 'fe fe-activity',
        //   access: true
        // },
        {
          name: 'Pendampingan',
          url: '/peserta-pendampingan',
          icon: 'fe fe-users',
          access: true
        },
        {
          name: 'Indikator Keberhasilan',
          url: '/peserta/' + app.user.profil.slug_path + '/update-indikator',
          icon: 'fe fe-list',
          access: true
        },
        {
          name: 'Perizinan',
          url: '/peserta-perizinan',
          // url: '/perizinan-usaha/' + pks_slug_path + '/list',
          icon: 'fe fe-check-circle',
          access: true
        },
        {
          name: 'Pemasaran',
          url: '/peserta-pemasaran',
          // url: '/pemasaran-usaha/' + pks_slug_path + '/list',
          icon: 'fe fe-shopping-cart',
          access: true
        },
        // {
        //   name: 'Pemasaran Usaha',
        //   url: '/pemasaran-usaha/' + pks_slug_path + '/list',
        //   icon: 'fe fe-shopping-cart',
        //   access: true
        // },
        {
          name: 'Pelaporan Keuangan',
          url: '/peserta-pelaporan',
          // url: '/laporan-keuangan/' + pks_slug_path + '/list',
          icon: 'fe fe-book',
          access: true
        },
        {
          name: 'Pemodalan',
          // url: '/pemodalan-usaha/' + pks_slug_path + '/list',
          // url: '/pengajuan-pemodalan/' + pks_slug_path + '/list',
          url: '/peserta-pemodalan',
          icon: 'fe fe-credit-card',
          access: true
        },
        {
          name: 'Kurasi',
          // url: '/pemodalan-usaha/' + pks_slug_path + '/list',
          // url: '/pengajuan-pemodalan/' + pks_slug_path + '/list',
          url: '/ikut-kurasi',
          icon: 'fe fe-credit-card',
          access: true
        },
        // {
        //   name: 'Pengajuan Pemodalan',
        //   url: '/pengajuan-pemodalan/' + pks_slug_path + '/list',
        //   icon: 'fe fe-credit-card',
        //   access: app.user.can('Input Aktifitas Tahapan Sendiri')
        // },
        {
          name: 'Pengajuan Pindah SKPD',
          url: '/pengajuan-pindah-skpd',
          icon: 'fe fe-shuffle',
          access: app.user.can('Pengajuan Pindah Skpd')
          // access: app.user.can('Pengajuan Pindah Skpd') && app.profil.pendamping == null
        },
        {
          name: 'QRIS',
          url: '/peserta-qris',
          icon: 'fe fe-credit-card',
          access: true
          // access: app.user.can('Pengajuan Pindah Skpd') && app.profil.pendamping == null
        },
        {
          name: 'Pelatihan WUIB',
          url: '/peserta-pelatihan-wuib',
          icon: 'fe fe-book-open',
          access: true
          // access: app.user.can('Pengajuan Pindah Skpd') && app.profil.pendamping == null
        },
        {
          name: 'Perizinan Sertifikasi',
          url: '/perizinan-sertifikasi',
          icon: 'fe fe-check-circle',
          access: true
        },
        {
          name: 'E-Order',
          url: '/peserta-eorder',
          icon: 'fe fe-shopping-cart',
          access: true
        },
        {
          name: 'List Transaksi QRIS',
          url: '/list-transaksi-qris',
          icon: 'fe fe-pocket',
          access: true
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Rekrutmen Pendamping',
      icon: 'fe fe-user-check',
      access:
        app.user.can('Manage Rekrutmen Pendamping Sendiri') &&
        app.user.ikut_rekrutmen,
      children: [
        {
          name: 'Pengumuman Seleksi',
          url: '/rekrutmen-seleksi/list-buka',
          access: true
        },
        {
          name: 'Seleksi Saya Ikuti',
          url: '/rekrutmen-seleksi/list-saya',
          access: true
        },
        {
          name: 'Dokumen Saya',
          url: '/peserta-dokumen',
          access: app.user.can('Upload Dokumen Sendiri')
        },
        {
          name: 'Format Surat Lamaran',
          url: '/pedoman/rekrutmen/format_surat_lamaran_rekrutmen.docx',
          // icon: 'fe fe-download',
          access: true
        },
        {
          name: 'Format Surat Keterangan',
          url:
            '/pedoman/rekrutmen/surat-keterangan-pengalaman-kewirausahaan.doc',
          // icon: 'fe fe-download',
          access: true
        }
      ]
    },
    { divider: true, access: true },
    {
      name: 'Pedoman',
      icon: 'fe fe-download',
      access: true,
      children: [
        {
          name: 'Pergub PKT',
          url: '/pedoman/pergub_102_2018.pdf',
          access: false
        },
        {
          name: 'Buku Manual',
          url: '/pedoman/peserta.pdf',
          access: true
        }
      ]
    }
  ]
}
