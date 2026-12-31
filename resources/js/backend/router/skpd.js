const MutasiKasatpelForm = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/MutasiKasatpelForm')
const MutasiPendampingForm = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/MutasiPendampingForm')
const KasatpelPltList = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/KasatpelPltList')
const KasatpelPltForm = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/KasatpelPltForm')
const SeleksiList = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/rekrutmen/SeleksiList')
const SeleksiForm = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/rekrutmen/SeleksiForm')
const SeleksiPublishForm = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/rekrutmen/SeleksiPublishForm'
  )
const TahapanList = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/rekrutmen/TahapanList')
const TahapanForm = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/rekrutmen/TahapanForm')
const PendaftarList = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/rekrutmen/PendaftarList')
const PendaftarShow = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/rekrutmen/PendaftarShow')

const EventList = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/event/EventList')
const EventForm = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/event/EventForm')
const EventStakeholder = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/event/EventStakeholder')
const EventPesertaList = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/event/EventPesertaList')
const PesertaInputProfilUsaha = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/PesertaInputProfilUsahaList'
  )

const pengumumanList = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/PengumumanList.vue'
  )
const pengumumanForm = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/PengumumanForm'
  )

const wuibList = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/bantuanusaha/WuibList.vue'
  )
const wuibForm = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/bantuanusaha/WuibForm'
  )

const pertanyaanFasilitasCreate = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/RefPertanyaanFasilitasForm.vue'
  )
const listPertanyaanFasilitas = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/ListPertanyaanFasilitas.vue'
  )
const pertanyaanFasilitasDetail = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/RefPertanyaanDetail.vue'
  )

const barangBantuanUsahaCreate = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/bantuanusaha/barangForm.vue'
  )
const barangBantuanUsahaList = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/bantuanusaha/barangList.vue'
  )

const listBantuanUsaha = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/bantuanusaha/bantuanUsahaList.vue'
  )

const bantuanUsahaPesertaAdd = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/bantuanusaha/bantuanUsahaPesertaAdd.vue'
  )
const bantuanUsahaPesertaDetail = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/bantuanusaha/bantuanUsahaPesertaDetail.vue'
  )

const monitoringBantuanUsaha = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/bantuanusaha/monitoring/monitoringBantuanUsaha.vue'
  )
const formMonitoring = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/bantuanusaha/monitoring/formMonitoringBantuanUsaha.vue'
  )
const listMonitoring = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/sertifikasi/bantuanusaha/monitoring/ListMonitoring.vue'
  )

const ResetPasswordPesertaList = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/rekrutmen/ResetPasswordPesertaList'
  )
const PesertaIndikatorList = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/adminskpd/PesertaIndikatorList'
  )
const PesertaIndikator2018List = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/adminskpd/PesertaIndikator2018List'
  )
const CancelIndikator = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/adminskpd/CancelIndikator'
  )
const KurasiList = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/kurasi/KurasiList')
const KurasiForm = () =>
  import(/* webpackChunkName: "admin-ref" */ '../views/kurasi/KurasiForm')
const PesertaKurasiList = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/kurasi/peserta/PesertaKurasiList'
  )
  const DaftarPesertaTerkurasi = () =>
  import(
    /* webpackChunkName: "admin-ref" */ '../views/kurasi/peserta/DaftarPesertaTerkurasi'
  )

import userLoggedIn from '../../libs/general-helper.js'
export default [
  {
    path: 'mutasi-kasatpel',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Penggantian Tetap (Mutasi) Kasatpel'
    },
    children: [
      {
        path: '/',
        name: 'mutasi_kasatpel',
        component: MutasiKasatpelForm,
        meta: {
          label: 'Penggantian Tetap (Mutasi) Kasatpel',
          access: userLoggedIn.can('Manage Mutasi Kasatpel')
        }
      }
    ]
  },
  {
    path: 'kasatpel-plt',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Penggantian Sementara (Plt) Kasatpel'
    },
    children: [
      {
        path: '/',
        name: 'kasatpel_plt_list',
        component: KasatpelPltList,
        meta: {
          label: 'Penggantian Sementara (Plt) Kasatpel',
          access: userLoggedIn.can('Manage Mutasi Kasatpel')
        }
      },
      {
        path: 'create',
        name: 'kasatpel_plt_form',
        component: KasatpelPltForm,
        meta: {
          label: 'Input Penggantian Sementara (Plt) Kasatpel',
          access: userLoggedIn.can('Manage Mutasi Kasatpel')
        }
      },
      {
        path: ':id/edit',
        name: 'kasatpel_plt_edit',
        component: KasatpelPltForm,
        props: true,
        meta: {
          label: 'Edit Penggantian Sementara (Plt) Kasatpel',
          access: userLoggedIn.can('Manage Mutasi Kasatpel')
        }
      }
    ]
  },
  {
    path: 'mutasi-pendamping',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Penggantian Tetap (Mutasi) Pendamping'
    },
    children: [
      {
        path: '/',
        name: 'mutasi_pendamping',
        component: MutasiPendampingForm,
        meta: {
          label: 'Penggantian Tetap (Mutasi) Pendamping',
          access: userLoggedIn.can('Manage Mutasi Pendamping')
        }
      }
    ]
  },
  {
    path: 'rekrutmen-seleksi',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Rekrutmen Pendamping'
    },
    children: [
      {
        path: '/',
        name: 'seleksi_list',
        component: SeleksiList,
        meta: {
          label: 'Daftar Pengumuman Rekrutmen Pendamping',
          access: userLoggedIn.can('Manage Rekrutmen Pendamping SKPD')
        }
      },
      {
        path: 'create',
        name: 'seleksi_create',
        component: SeleksiForm,
        meta: {
          label: 'Input Pengumuman Rekrutmen Pendamping',
          access: userLoggedIn.can('Manage Rekrutmen Pendamping SKPD')
        }
      },
      {
        path: ':id/edit',
        name: 'seleksi_edit',
        component: SeleksiForm,
        props: true,
        meta: {
          label: 'Edit Pengumuman Rekrutmen Pendamping',
          access: userLoggedIn.can('Manage Rekrutmen Pendamping SKPD')
        }
      },
      {
        path: ':id/reqpublish',
        name: 'seleksi_request_publish',
        component: SeleksiPublishForm,
        props: true,
        meta: {
          label: 'Request Publish Pengumuman Rekrutmen',
          access: userLoggedIn.can('Manage Rekrutmen Pendamping SKPD')
        }
      }
    ]
  },
  {
    path: 'rekrutmen-tahapan',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Tahapan Rekrutmen Pendamping'
    },
    children: [
      {
        path: ':sid/list',
        name: 'seleksi_tahapan_list',
        component: TahapanList,
        props: true,
        meta: {
          label: 'Daftar Tahapan Rekrutmen Pendamping',
          access: userLoggedIn.can('Manage Rekrutmen Pendamping SKPD')
        }
      },
      {
        path: ':sid/create',
        name: 'seleksi_tahapan_create',
        component: TahapanForm,
        props: true,
        meta: {
          label: 'Input Tahapan Rekrutmen Pendamping',
          access: userLoggedIn.can('Manage Rekrutmen Pendamping SKPD')
        }
      },
      {
        path: ':id/edit',
        name: 'seleksi_tahapan_edit',
        component: TahapanForm,
        props: true,
        meta: {
          label: 'Edit Tahapan Rekrutmen Pendamping',
          access: userLoggedIn.can('Manage Rekrutmen Pendamping SKPD')
        }
      }
    ]
  },
  {
    path: 'rekrutmen-pendaftar',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Partisipan Rekrutmen Pendamping'
    },
    children: [
      {
        path: ':id/list',
        name: 'seleksi_pendaftar_list',
        component: PendaftarList,
        props: true,
        meta: {
          label: 'Daftar Partisipan Rekrutmen Pendamping',
          access: userLoggedIn.can('Manage Rekrutmen Pendamping SKPD')
        }
      },
      {
        path: ':id/show',
        name: 'seleksi_pendaftar_show',
        component: PendaftarShow,
        props: true,
        meta: {
          label: 'Detail Partisipan Rekrutmen Pendamping',
          access: userLoggedIn.can('Manage Rekrutmen Pendamping SKPD')
        }
      }
    ]
  },
  {
    path: 'reset-password-peserta',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Reset Password Peserta'
    },
    children: [
      {
        path: '/',
        name: 'reset_password_peserta_list',
        component: ResetPasswordPesertaList,
        meta: {
          label: 'Daftar Peserta Rekrutmen',
          access: userLoggedIn.can('Manage Rekrutmen Pendamping SKPD')
        }
      }
    ]
  },
  {
    path: 'pengumuman',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Pengumuman'
    },
    children: [
      {
        path: '/',
        name: 'pengumuman',
        component: pengumumanList,
        meta: {
          label: 'List Pengumuman',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      },
      {
        path: 'create',
        name: 'pengumuman_create',
        component: pengumumanForm,
        meta: {
          label: 'Form Pengumuman Fasilitas',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      },
      {
        path: ':id/edit',
        name: 'sertifikasi_edit',
        component: pengumumanForm,
        props: true,
        meta: {
          label: 'Edit Pengumuman Fasilitas',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      }
    ]
  },
  {
    path: 'wuib',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Pelatihan WUIB'
    },
    children: [
      {
        path: '/',
        name: 'wuib',
        component: wuibList,
        meta: {
          label: 'List Pelatihan Wuib',
          access: userLoggedIn.can('Manage WUIB')
        }
      },
      {
        path: 'create',
        name: 'wuib_create',
        component: wuibForm,
        meta: {
          label: 'Form Pelatihan WUIB',
          access: userLoggedIn.can('Manage WUIB')
        }
      },
      {
        path: ':id/edit',
        name: 'wuib_edit',
        component: wuibForm,
        props: true,
        meta: {
          label: 'Edit Pelatihan WUIB',
          access: userLoggedIn.can('Manage WUIB')
        }
      }
    ]
  },
  {
    path: 'ref-pertanyaan-fasilitas',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Referensi Pertanyaan Fasilitas '
    },
    children: [
      {
        path: '/',
        name: 'pertanyaan_fasilitas_create',
        component: pertanyaanFasilitasCreate,
        meta: {
          label: 'Tambah Daftar Pertanyaan',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      },
      {
        path: 'list-pertanyaan',
        name: 'pertanyaan_fasilitas_list',
        component: listPertanyaanFasilitas,
        meta: {
          label: 'List Pertanyaan Fasilitas',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      },
      {
        path: ':id/edit',
        name: 'pertanyaan_fasilitas_edit',
        component: pertanyaanFasilitasCreate,
        props: true,
        meta: {
          label: 'Edit Pertanyaan Fasilitas',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      },
      {
        path: ':id/detail',
        name: 'pertanyaan_fasilitas_detail',
        component: pertanyaanFasilitasDetail,
        props: true,
        meta: {
          label: 'Detail Pertanyaan Fasilitas',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      }
    ]
  },

  {
    path: 'barang-bantuan-usaha',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Barang Bantuan Usaha '
    },
    children: [
      {
        path: '/',
        name: 'barang_bantuan_usaha_list',
        component: barangBantuanUsahaList,
        meta: {
          label: 'List Barang Bantuan Usaha',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      },
      {
        path: 'create',
        name: 'barang_bantuan_usaha_create',
        component: barangBantuanUsahaCreate,
        meta: {
          label: 'Tambah Barang Bantuan Usaha',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      },
      {
        path: ':id/edit',
        name: 'barang_bantuan_usaha_edit',
        component: barangBantuanUsahaCreate,
        props: true,
        meta: {
          label: 'Edit Daftar Barang',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      }
    ]
  },
  {
    path: 'bantuan-usaha',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Bantuan Usaha '
    },
    children: [
      {
        path: '/',
        name: 'bantuan_usaha_list',
        component: listBantuanUsaha,
        meta: {
          label: 'List Bantuan Usaha',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      },
      {
        path: ':id/add-peserta',
        name: 'bantuan_usaha_peserta_add',
        component: bantuanUsahaPesertaAdd,
        props: true,
        meta: {
          label: 'Tambah Peserta Bantuan',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      },
      {
        path: ':id/detail-peserta',
        name: 'bantuan_usaha_peserta_detail',
        component: bantuanUsahaPesertaDetail,
        props: true,
        meta: {
          label: 'Detail Peserta Bantuan',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      }
      // {
      //   path: '/',
      //   name: 'barang_bantuan_usaha_create',
      //   component: barangBantuanUsahaCreate,
      //   meta: {
      //     label: 'Tambah Daftar Barang',
      //     access: userLoggedIn.can('Manage Fasilitas')
      //   }
      // },
    ]
  },
  {
    path: 'monitoring-bantuan-usaha-peserta',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Monitoring Bantuan Usaha '
    },
    children: [
      {
        path: '/',
        name: 'monitoring_bantuan_usaha',
        component: monitoringBantuanUsaha,
        meta: {
          label: 'Monitoring Bantuan Usaha',
          access: userLoggedIn.can('Manage Monitoring Bantuan Usaha')
        }
      },
      {
        path: ':kodeBantuan/:kodeBarang/form',
        name: 'form_monitoring',
        component: formMonitoring,
        meta: {
          label: 'Form Monitoring Peserta',
          access: userLoggedIn.can('Manage Monitoring Bantuan Usaha'),
          props: true
        }
      },
      {
        path: '/list',
        name: 'list_monitoring',
        component: listMonitoring,
        meta: {
          label: 'List Monitoring Peserta',
          access: userLoggedIn.can('Manage Monitoring Bantuan Usaha'),
          props: true
        }
      }
    ]
  },
  {
    path: 'event',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Event'
    },
    children: [
      {
        path: '/',
        name: 'event_list',
        component: EventList,
        meta: {
          label: 'List Event',
          access: userLoggedIn.can('Manage Event SKPD')
        }
      },
      {
        path: 'create',
        name: 'event_create',
        component: EventForm,
        meta: {
          label: 'Form Pendaftaran Event',
          access: userLoggedIn.can('Manage Event SKPD')
        }
      },
      {
        path: 'create',
        name: 'sertifikasi_create',
        component: pengumumanForm,
        meta: {
          label: 'Form Pendaftaran Sertifikasi',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      },
      {
        path: ':id/edit',
        name: 'event_edit',
        component: EventForm,
        props: true,
        meta: {
          label: 'Edit Event',
          access: userLoggedIn.can('Manage Event SKPD')
        }
      },
      {
        path: ':id/stakeholder',
        name: 'event_stakeholder',
        component: EventStakeholder,
        props: true,
        meta: {
          label: 'Add Event Stakeholder',
          access: userLoggedIn.can('Manage Event SKPD')
        }
      },
      {
        path: ':id/peserta',
        name: 'event_peserta',
        component: EventPesertaList,
        props: true,
        meta: {
          label: 'Add Event Peserta',
          access: userLoggedIn.can('Manage Event SKPD')
        }
      }
    ]
  },
  {
    path: 'peserta-input-profil-usaha',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Profil Usaha'
    },
    children: [
      {
        path: '/',
        name: 'peserta_input_profil_usaha_list',
        component: PesertaInputProfilUsaha,
        meta: {
          label: 'List Peserta Profil Usaha',
          access:
            userLoggedIn.can('Manage Peserta SKPD') ||
            userLoggedIn.can('Manage Propil Usaha')
        }
      }
    ]
  },
  {
    path: 'indikator-keberhasilan',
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
        name: 'list_peserta_indikator',
        component: PesertaIndikatorList,
        meta: {
          label: 'Indikator Keberhasilan',
          access: userLoggedIn.can('Manage Indikator Kasatpel')
        }
      },
      {
        path: ':id/:pkt/cancel',
        name: 'cancel_indikator',
        component: CancelIndikator,
        meta: {
          label: 'Lihat Indikator Keberhasilan',
          access: userLoggedIn.can('Manage Indikator Kasatpel')
        }
      }
    ]
  },
  {
    path: 'indikator-keberhasilan-2018',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Indikator Keberhasilan (2018)'
    },
    children: [
      {
        path: '/',
        name: 'list_peserta_indikator_2018',
        component: PesertaIndikator2018List,
        meta: {
          label: 'Indikator Keberhasilan (2018)',
          access: userLoggedIn.can('Manage Indikator Kasatpel')
        }
      },
      {
        path: ':id/:pkt/cancel',
        name: 'cancel_validasi_indikator_2018',
        component: CancelIndikator,
        meta: {
          label: 'Lihat Indikator Keberhasilan (2018)',
          access: userLoggedIn.can('Manage Indikator Kasatpel')
        }
      }
    ]
  },
  {
    path: 'kurasi',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Kurasi'
    },
    children: [
      {
        path: '/',
        name: 'kurasi_list',
        component: KurasiList,
        meta: {
          label: 'Kurasi List',
          // access: userLoggedIn.can('Manage Kurasi'),
          access: true
        }
      },
      {
        path: 'create',
        name: 'kurasi_create',
        component: KurasiForm,
        meta: {
          label: 'Kurasi Tambah',
          // access: userLoggedIn.can('Manage Kurasi')
          access: true
        }
      },
      {
        path: ':id/edit',
        name: 'kurasi_edit',
        component: KurasiForm,
        props: true,
        meta: {
          label: 'Kurasi Edit',
          // access: userLoggedIn.can('Manage Kurasi')
          access: true
        }
      }
    ]
  },
  {
    path: 'peserta-kurasi',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Peserta Kurasi'
    },
    children: [
      {
        path: ':kurasi/list',
        name: 'kurasi_peserta',
        component: PesertaKurasiList,
        props: true,
        meta: {
          label: 'Peserta Kurasi List',
          // access: userLoggedIn.can('Manage Kurasi'),
          access: true
        }
      },
      {
        path: ':dashboardkurasi',
        name: 'daftar_peserta_terkurasi',
        component: DaftarPesertaTerkurasi,
        props: true,
        meta: {
          label: 'Daftar Peserta Terkurasi',
          // access: userLoggedIn.can('Manage Kurasi'),
          access: true
        }
      }
    ]
  }
]
