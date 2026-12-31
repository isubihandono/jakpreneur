const PesertaPerizinanForm = () =>
  import(/* webpackChunkName: "backend-peserta" */ '../views/aktivitas/PesertaPerizinanForm')
const PesertaPerizinanList = () =>
  import(/* webpackChunkName: "backend-peserta" */ '../views/aktivitas/PesertaPerizinanList')
const KatalogUsahaForm = () =>
  import(/* webpackChunkName: "backend-peserta" */ '../views/aktivitas/KatalogUsahaForm')
const KatalogUsahaList = () =>
  import(/* webpackChunkName: "backend-peserta" */ '../views/aktivitas/KatalogUsahaList')
const LaporanKeuanganForm = () =>
  import(/* webpackChunkName: "backend-peserta" */ '../views/aktivitas/LaporanKeuanganForm')
const LaporanKeuanganList = () =>
  import(/* webpackChunkName: "backend-peserta" */ '../views/aktivitas/LaporanKeuanganList')
const PemodalanUsahaForm = () =>
  import(/* webpackChunkName: "backend-peserta" */ '../views/aktivitas/PemodalanUsahaForm')
const PemodalanUsahaList = () =>
  import(/* webpackChunkName: "backend-peserta" */ '../views/aktivitas/PemodalanUsahaList')
const PemasaranForm = () =>
  import(/* webpackChunkName: "backend-peserta" */ '../views/aktivitas/PemasaranForm')
const PemasaranList = () =>
  import(/* webpackChunkName: "backend-peserta" */ '../views/aktivitas/PemasaranList')
const PengajuanPemodalanUsahaForm = () =>
  import(/* webpackChunkName: "backend-peserta" */ '../views/aktivitas/PengajuanPemodalanUsahaForm')
const PengajuanPemodalanUsahaList = () =>
  import(/* webpackChunkName: "backend-peserta" */ '../views/aktivitas/PengajuanPemodalanUsahaList')

import userLoggedIn from '../../libs/general-helper.js'

export default [
  {
    path: 'perizinan-usaha',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Pengaturan Perizinan Usaha'
    },
    children: [
      {
        path: ':pks/list', //peserta kelompok sasaran id dalam format slug_path
        name: 'perizinan_usaha_list',
        component: PesertaPerizinanList,
        props: true,
        // props: (route) => ({  //pass peserta kelompok sasaran perizinan
        //   ...route.params
        // }),
        meta: {
          label: 'Daftar Perizinan Usaha'
        }
      },
      {
        path: ':pks/create', //peserta kelompok sasaran id dalam format slug_path
        name: 'perizinan_usaha_create',
        component: PesertaPerizinanForm,
        props: true,
        // props: (route) => ({  //pass peserta kelompok sasaran perizinan
        //   ...route.params
        // }),
        meta: {
          label: 'Tambah Perizinan Usaha'
        }
      },
      {
        path: ':id/edit', //peserta perizinan id dalam format slug_path
        name: 'perizinan_usaha_edit',
        component: PesertaPerizinanForm,
        props: true,
        meta: {
          label: 'Edit Perizinan Usaha'
        }
      }
    ]
  },
  {
    path: 'pemasaran-usaha',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Pengaturan Pemasaran Usaha'
    },
    children: [
      {
        path: ':pks/list', //peserta kelompok sasaran id dalam format slug_path
        name: 'pemasaran_usaha_list',
        component: PemasaranList,
        props: true,
        // props: (route) => ({  //pass peserta kelompok sasaran pemasaran
        //   ...route.params
        // }),
        meta: {
          label: 'Daftar Pemasaran Usaha'
        }
      },
      {
        path: ':pks/create', //peserta kelompok sasaran id dalam format slug_path
        name: 'pemasaran_usaha_create',
        component: PemasaranForm,
        props: true,
        // props: (route) => ({  //pass peserta kelompok sasaran pemasaran
        //   ...route.params
        // }),
        meta: {
          label: 'Tambah Pemasaran Usaha'
        }
      },
      {
        path: ':id/edit', //peserta pemasaran id dalam format slug_path
        name: 'pemasaran_usaha_edit',
        component: PemasaranForm,
        props: true,
        meta: {
          label: 'Edit Pemasaran Usaha'
        }
      }
    ]
  },
  {
    path: 'katalog-usaha',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Pengaturan Katalog Usaha'
    },
    children: [
      {
        path: ':pks/list',
        name: 'katalog_usaha_list',
        component: KatalogUsahaList,
        props: true,
        meta: {
          label: 'Daftar Katalog Usaha'
        }
      },
      {
        path: ':pks/create',
        name: 'katalog_usaha_create',
        component: KatalogUsahaForm,
        props: true,
        meta: {
          label: 'Tambah Katalog Usaha'
        }
      },
      {
        path: ':id/edit',
        name: 'katalog_usaha_edit',
        component: KatalogUsahaForm,
        props: true,
        meta: {
          label: 'Edit Katalog Usaha'
        }
      }
    ]
  },
  {
    path: 'laporan-keuangan',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Pengaturan Laporan Keuangan',
      access: userLoggedIn.can('Manage Pelaporan Keuangan Sendiri')
    },
    children: [
      {
        path: ':pks/list',
        name: 'laporan_keuangan_list',
        component: LaporanKeuanganList,
        props: true,
        meta: {
          label: 'Daftar Laporan Keuangan',
          access: userLoggedIn.can('Manage Pelaporan Keuangan Sendiri')
        }
      },
      {
        path: ':pks/create',
        name: 'laporan_keuangan_create',
        component: LaporanKeuanganForm,
        props: true,
        meta: {
          label: 'Tambah Laporan Keuangan',
          access: userLoggedIn.can('Manage Pelaporan Keuangan Sendiri')
        }
      },
      {
        path: ':id/edit',
        name: 'laporan_keuangan_edit',
        component: LaporanKeuanganForm,
        props: true,
        meta: {
          label: 'Edit Laporan Keuangan',
          access: userLoggedIn.can('Manage Pelaporan Keuangan Sendiri')
        }
      }
    ]
  },
  {
    path: 'pemodalan-usaha',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Pengaturan Pemodalan',
      access: userLoggedIn.can('Manage Pemodalan Sendiri')
    },
    children: [
      {
        path: ':pks/list',
        name: 'pemodalan_usaha_list',
        component: PemodalanUsahaList,
        props: true,
        meta: {
          label: 'Daftar Pemodalan Usaha',
          access: userLoggedIn.can('Manage Pemodalan Sendiri')
        }
      },
      {
        path: ':pks/create',
        name: 'pemodalan_usaha_create',
        component: PemodalanUsahaForm,
        props: true,
        meta: {
          label: 'Tambah Pemodalan Usaha',
          access: userLoggedIn.can('Manage Pemodalan Sendiri')
        }
      },
      {
        path: ':id/edit',
        name: 'pemodalan_usaha_edit',
        component: PemodalanUsahaForm,
        props: true,
        meta: {
          label: 'Edit Pemodalan Usaha',
          access: userLoggedIn.can('Manage Pemodalan Sendiri')
        }
      }
    ]
  },
  {
    path: 'pengajuan-pemodalan',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Pengajuan Pemodalan',
      access: userLoggedIn.can('Manage Pemodalan Sendiri')
    },
    children: [
      {
        path: ':pks/list',
        name: 'pengajuan_pemodalan_usaha_list',
        component: PengajuanPemodalanUsahaList,
        props: true,
        meta: {
          label: 'Daftar Pemodalan Usaha',
          access: userLoggedIn.can('Manage Pemodalan Sendiri')
        }
      },
      {
        path: ':pks/create',
        name: 'pengajuan_pemodalan_usaha_create',
        component: PengajuanPemodalanUsahaForm,
        props: true,
        meta: {
          label: 'Tambah Pemodalan Usaha',
          access: userLoggedIn.can('Manage Pemodalan Sendiri')
        }
      },
      {
        path: ':id/edit',
        name: 'pengajuan_pemodalan_usaha_edit',
        component: PengajuanPemodalanUsahaForm,
        props: true,
        meta: {
          label: 'Edit Pemodalan Usaha',
          access: userLoggedIn.can('Manage Pemodalan Sendiri')
        }
      }
    ]
  }
]
