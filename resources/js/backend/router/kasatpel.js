const PendampingPesertaList = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/PendampingPesertaList')
const ValidasiTahapanForm = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/ValidasiTahapanForm')
const PendaftaranValidate = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/PendaftaranValidate')
const PelatihanValidate = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/PelatihanValidate')
const PendampinganValidate = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/PendampinganValidate')
const PerizinanValidate = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/PerizinanValidate')
const PemasaranValidate = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/PemasaranValidate')
const PelatihanWuibValidate = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/PelatihanWuibValidate')
const PelaporanValidate = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/PelaporanValidate')
const PemodalanValidate = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/PemodalanValidate')
const PemberkasanVerifiedList = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/PemberkasanVerifiedList')
const JadwalPendampingPesertaForm = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/JadwalPendampingPesertaForm')
const GantiKelompokSasaranList = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/GantiKelompokSasaranList')
const ValidasiTahapanPencariKerjaForm = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/ValidasiTahapanPencariKerjaForm')
const EventValidasi = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/event/kasatpel/EventValidasi')
const EventValidasiPeserta = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/event/kasatpel/EventValidasiPeserta')
const PendampingHistoriList = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/PendampingHistoriList')
const PenilaianPendampingForm = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/PenilaianPendampingForm')
const PenilaianPendampingShow = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/PenilaianPendampingShow')
const ValidasiIndikator = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/ValidasiIndikator')
const ValidasiIndikator2018 = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/ValidasiIndikator2018')
const ConfirmValidasiIndikator = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/ConfirmValidasiIndikator')
const SetPendampingPesertaNonDkiList = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/SetPendampingPesertaNonDkiList')
const SetPendampingPesertaNonDkiForm = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/SetPendampingPesertaNonDkiForm')
const ValidasiPelatihanKolaboratorList = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/ValidasiPelatihanKolaboratorList')
const VerifikasiKatalog = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/pendamping/VerifikasiKatalog')
const SetRekomendasiPelatihan = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/kasatpel/SetRekomendasiPelatihan')
  const SertifikasiValidate = () =>
  import(/* webpackChunkName: "backend-kasatpel" */ '../views/sertifikasi/SertifikasiValidate')

import userLoggedIn from '../../libs/general-helper.js'

const canManagePendamping = () => {
  if (userLoggedIn.is_admin_skpd) return userLoggedIn.can('Manage Kasatpel SKPD')
  if (userLoggedIn.is_admin_umkm) return userLoggedIn.can('Manage Pendamping')
  if (userLoggedIn.is_kasatpel) return userLoggedIn.can('Manage Pendamping SKPD')
  return false
}

export default [
  {
    path: 'pendamping-peserta/:id',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Peserta',
      name: 'peserta_pendamping_list',
      access: canManagePendamping()
    },
    children: [
      {
        path: 'list',
        name: 'peserta_pendamping_list',
        component: PendampingPesertaList,
        props: true,
        meta: {
          label: 'Daftar Peserta',
          access: canManagePendamping()
        }
      }
    ]
  },
  {
    path: 'setpendamping-peserta',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Peserta',
      access: userLoggedIn.can('Manage Peserta SKPD')
    },
    children: [
      {
        path: '/',
        name: 'setpendamping_peserta_nondki_list',
        component: SetPendampingPesertaNonDkiList,
        meta: {
          label: 'Daftar Peserta Belum Memiliki Pendamping',
          access: userLoggedIn.can('Manage Peserta SKPD')
        }
      },
      {
        path: ':id/set',
        name: 'setpendamping_peserta_nondki_form',
        component: SetPendampingPesertaNonDkiForm,
        props: true,
        meta: {
          label: 'Set Pendamping Peserta',
          access: userLoggedIn.can('Manage Peserta SKPD')
        }
      }
    ]
  },
  {
    path: 'validasi-tahapan',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi'
    },
    children: [
      {
        path: ':id/create',
        name: 'validasi_tahapan_create',
        component: ValidasiTahapanForm,
        props: true,
        meta: {
          label: 'Validasi Tahapan',
          access: userLoggedIn.can('Validasi Tahapan SKPD')
        }
      },
      {
        path: ':id/pencari-kerja',
        name: 'validasi_tahapan_pencari_kerja_create',
        component: ValidasiTahapanPencariKerjaForm,
        props: true,
        meta: {
          label: 'Validasi Tahapan',
          access: userLoggedIn.can('Validasi Tahapan SKPD')
        }
      }
    ]
  },
  {
    path: 'validasi-pendaftaran',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi'
    },
    children: [
      {
        path: '/',
        name: 'validasi_pendaftaran_show',
        component: PendaftaranValidate,
        meta: {
          label: 'Status Tahapan Pendaftaran'
        }
      }
    ]
  },
  {
    path: 'validasi-pelatihan',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi',
      access: userLoggedIn.can('Validasi Tahapan SKPD')
    },
    children: [
      {
        path: '/',
        name: 'validasi_pelatihan_show',
        component: PelatihanValidate,
        meta: {
          label: 'Status Tahapan Pelatihan',
          access: userLoggedIn.can('Validasi Tahapan SKPD')
        }
      }
    ]
  },
  {
    path: 'validasi-pendampingan',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi'
    },
    children: [
      {
        path: '/',
        name: 'validasi_pendampingan_show',
        component: PendampinganValidate,
        meta: {
          label: 'Status Tahapan Pendampingan',
          access: userLoggedIn.can('Validasi Tahapan SKPD')
        }
      }
    ]
  },
  {
    path: 'validasi-perizinan',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi'
    },
    children: [
      {
        path: '/',
        name: 'validasi_perizinan_show',
        component: PerizinanValidate,
        meta: {
          label: 'Status Tahapan Perizinan',
          access: userLoggedIn.can('Validasi Tahapan SKPD')
        }
      }
    ]
  },
  {
    path: 'validasi-pemasaran',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi'
    },
    children: [
      {
        path: '/',
        name: 'validasi_pemasaran_show',
        component: PemasaranValidate,
        meta: {
          label: 'Status Tahapan Pemasaran',
          access: userLoggedIn.can('Validasi Tahapan SKPD')
        }
      }
    ]
  },
  {
    path: 'validasi-pelatihan-wuib',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi'
    },
    children: [
      {
        path: '/',
        name: 'validasi_pelatihan_wuib_show',
        component: PelatihanWuibValidate,
        meta: {
          label: 'Status Tahapan Pelatihan Wuib',
          access: userLoggedIn.can('Validasi Tahapan SKPD')
        }
      }
    ]
  },
  {
    path: 'validasi-sertifikasi',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi'
    },
    children: [
      {
        path: '/',
        name: 'validasi_sertifikasi_show',
        component: SertifikasiValidate,
        meta: {
          label: 'Status Tahapan Perizinan Sertifikasi',
          access: userLoggedIn.can('Validasi Tahapan SKPD')
        }
      }
    ]
  },
  {
    path: 'validasi-pelaporan',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi'
    },
    children: [
      {
        path: '/',
        name: 'validasi_pelaporan_show',
        component: PelaporanValidate,
        meta: {
          label: 'Status Tahapan Pelaporan',
          access: userLoggedIn.can('Validasi Tahapan SKPD')
        }
      }
    ]
  },
  {
    path: 'validasi-pemodalan',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi'
    },
    children: [
      {
        path: '/',
        name: 'validasi_pemodalan_show',
        component: PemodalanValidate,
        meta: {
          label: 'Status Tahapan Pemodalan',
          access: userLoggedIn.can('Validasi Tahapan SKPD')
        }
      }
    ]
  },
  {
    path: 'setrekomendasi-pelatihan',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Rekomendasi Peserta'
    },
    children: [
      {
        path: '/',
        name: 'set_rekomendasi_pelatihan',
        component: SetRekomendasiPelatihan,
        meta: {
          label: 'List Data',
          access: userLoggedIn.can('Set Rekomendasi Pelatihan')
        }
      }
    ]
  },
  {
    path: 'kolaborator-validasi',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi Pelatihan Kolaborasi'
    },
    children: [
      {
        path: '/',
        name: 'validasi_pelatihan_kolaborator',
        component: ValidasiPelatihanKolaboratorList,
        meta: {
          label: 'Validasi Pelatihan Kolaborasi',
          access: userLoggedIn.can('Validasi Pelatihan Kolaborator')
        }
      }
    ]
  },
  {
    path: 'pemberkasan-verified',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Peserta Pelatihan'
    },
    children: [
      {
        path: '/',
        name: 'pemberkasan_verified',
        component: PemberkasanVerifiedList,
        meta: {
          label: 'Daftar Peserta Pelatihan'
        }
      },
      {
        path: ':pelatihan/list',
        name: 'pemberkasan_verified_list',
        component: PemberkasanVerifiedList,
        props: true,
        meta: {
          label: 'Daftar Peserta Pelatihan'
        }
      },
      {
        path: ':action/jadwal-pendamping/:ids',
        name: 'jadwal_pendamping_peserta',
        component: JadwalPendampingPesertaForm,
        props(route) {
          const ids = route.params.ids || ''
          const action = route.params.action || ''

          return {
            ids: ids === '' ? [] : ids.split(','),
            action: action
          }
        },
        meta: {
          label: 'Set Jadwal dan Pendamping Peserta',
          access: userLoggedIn.can('Manage Pelatihan SKPD')
        }
      }
    ]
  },
  {
    path: 'validasi-ganti-sasaran',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi Ganti Kelompok Sasaran',
      access: userLoggedIn.can('Validasi Ganti Kelompok Sasaran')
    },
    children: [
      {
        path: '/',
        name: 'validasi_ganti_kelompok_sasaran',
        component: GantiKelompokSasaranList,
        meta: {
          label: 'Daftar Permohonan Penggantian Kelompok Sasaran',
          access: userLoggedIn.can('Validasi Ganti Kelompok Sasaran')
        }
      }
    ]
  },
  {
    path: 'pendamping-histori/:id',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Riwayat Pendampingan',
      name: 'pendamping_histori_list',
      access: canManagePendamping()
    },
    children: [
      {
        path: 'list',
        name: 'pendamping_histori_list',
        component: PendampingHistoriList,
        props: true,
        meta: {
          label: 'Daftar Riwayat Pendampingan',
          access: canManagePendamping()
        }
      }
    ]
  },
  {
    path: 'penilaian-pendamping',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Penilaian Pendamping'
    },
    children: [
      {
        path: ':id/form',
        name: 'penilaian_pendamping_form',
        component: PenilaianPendampingForm,
        props: true,
        meta: {
          label: 'Penilaian Pendamping',
          access: canManagePendamping()
        }
      },
      {
        path: ':id/show',
        name: 'penilaian_pendamping_show',
        component: PenilaianPendampingShow,
        props: true,
        meta: {
          label: 'Lihat Penilaian Pendamping',
          access: canManagePendamping()
        }
      }
    ]
  },
  {
    path: 'event-validasi',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi event'
    },
    children: [
      {
        path: '/',
        name: 'validasi_event',
        component: EventValidasi,
        meta: {
          label: 'Validasi Event',
          access: userLoggedIn.can('Manage Event Kasatpel')
        }
      },
      {
        path: ':id/peserta',
        name: 'validasi_event_peserta',
        component: EventValidasiPeserta,
        meta: {
          label: 'Validasi Event Peserta',
          access: userLoggedIn.can('Manage Event Kasatpel')
        }
      }
    ]
  },
  {
    path: 'indikator-validasi',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Indikator Keberhasilan'
    },
    children: [
      {
        path: '/',
        name: 'validasi_indikator',
        component: ValidasiIndikator,
        meta: {
          label: 'Validasi Indikator',
          access: userLoggedIn.can('Manage Indikator Kasatpel')
        }
      },
      {
        path: ':id/:pkt/confirm',
        name: 'confirm_validasi_indikator',
        component: ConfirmValidasiIndikator,
        meta: {
          label: 'Confirm Validasi Indikator',
          access: userLoggedIn.can('Manage Indikator Kasatpel')
        }
      }
    ]
  },
  {
    path: 'indikator-validasi-2018',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Validasi Indikator (2018)'
    },
    children: [
      {
        path: '/',
        name: 'validasi_indikator_2018',
        component: ValidasiIndikator2018,
        meta: {
          label: 'Validasi Indikator (2018)',
          access: userLoggedIn.can('Manage Indikator Kasatpel')
        }
      },
      {
        path: ':id/:pkt/confirm',
        name: 'confirm_validasi_indikator_2018',
        component: ConfirmValidasiIndikator,
        meta: {
          label: 'Confirm Validasi Indikator (2018)',
          access: userLoggedIn.can('Manage Indikator Kasatpel')
        }
      }
    ]
  },
]
