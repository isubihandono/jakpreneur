function KpiValidasi() {
  return import(/* webpackChunkName: "admin-kpi" */ '../views/kpi/KpiValidasi')
}
function KpiPenilaian() {
  return import(/* webpackChunkName: "admin-kpi" */ '../views/kpi/KpiPenilaian')
}
function KpiPertanyaanList() {
  return import(/* webpackChunkName: "admin-kpi" */ '../views/kpi/KpiPertanyaanList')
}

function KpiPertanyaanForm() {
  return import(/* webpackChunkName: "admin-kpi" */ '../views/kpi/KpiPertanyaanForm')
}

function KpiShowPertanyaan() {
  return import(/* webpackChunkName: "admin-kpi" */ '../views/kpi/KpiShowPertanyaan')
}

function KpiEditPertanyaan() {
  return import(/* webpackChunkName: "admin-kpi" */ '../views/kpi/KpiEditPertanyaan')
}

function KpiPenilaianDetail() {
  return import(/* webpackChunkName: "admin-kpi" */ '../views/kpi/KpiShowPenilaian')
}

function KpiShowPenilaianDetail() {
  return import(/* webpackChunkName: "admin-kpi" */ '../views/kpi/KpiPenilaianDetail')
}

function KpiEditPenilaian() {
  return import(/* webpackChunkName: "admin-kpi" */ '../views/kpi/KpiPenilaianEdit')
}

function KpiTargetList(){
  return import(/* webpackChunkName: "admin-kpi" */ '../views/kpi/KpiTargetList')
}

function KpiTargetPendamping() {
  return import(/* webpackChunkName: "admin-kpi" */ '../views/kpi/KpiTargetPendamping')
}

function KpiRealisasiList(){
  return import(/* webpackChunkName: "admin-kpi" */ '../views/kpi/KpiRealisasi')
}

function KpiRealisasiDetail(){
  return import(/* webpackChunkName: "admin-kpi" */ '../views/kpi/KpiRealisasiDetail')
}

const PassportClients = () =>
  import( /* webpackChunkName: "admin-kpi" */ '../../components/passport/Clients')
// import(/* webpackChunkName: "admin-kpi" */ '../views/passport/Clients')
const PassportAuthorizedClients = () =>
  import( /* webpackChunkName: "admin-kpi" */ '../../components/passport/AuthorizedClients')
// import(/* webpackChunkName: "admin-kpi" */ '../views/passport/AuthorizedClients')
const PassportPAT = () =>
  import( /* webpackChunkName: "admin-kpi" */ '../../components/passport/PersonalAccessTokens')
// import(/* webpackChunkName: "admin-kpi" */ '../views/passport/PersonalAccessToken')
import userLoggedIn from '../../libs/general-helper.js'

const canManagePelatihan = () => {
  if (userLoggedIn.is_admin_skpd)
    return (
      userLoggedIn.can('Manage Kpi') &&
      userLoggedIn.can('Manage Kpi')
    )
  if (userLoggedIn.is_kasatpel) return userLoggedIn.can('Manage Kpi')
  return false
}

export default [{
  path: 'passport-admin',
  component
  : {
    render(c) {
      return c('router-view')
    }
  },
  meta: {
    label: 'API Passport'
  },
  children: [{
    path: 'clients',
    name: 'passport_clients',
    component: PassportClients,
    meta: {
      label: 'Daftar Passport API Client'
    }
  },
  {
    path: 'authorized',
    name: 'passport_authorized_clients',
    component: PassportAuthorizedClients,
    meta: {
      label: 'Daftar Passport API Authorized Client'
    }
  },
  {
    path: 'pat',
    name: 'passport_pat',
    component: PassportPAT,
    meta: {
      label: 'Daftar Passport API Personal Access Token'
    }
  }
  ]
},
{
  path: 'kpi-validasi',
  component: {
    render(c) {
      return c('router-view')
    }
  },
  meta: {
    label: 'Kpi Validasi'
  },
  children: [{
    path: '/',
    name: 'kpi_validasi',
    component: KpiValidasi,
    meta: {
      label: 'KPI Validasi',
      access: userLoggedIn.can('Manage Kpi')
    }
  },


  {
    path: ':id/penilaian-detail',
    name: 'kpi_penilaianDetail',
    component: KpiPenilaianDetail,
    props: true,
    meta: {
      label: 'Detail Penilaian KPI',
      access: userLoggedIn.can('Manage Kpi'),
    }
  },
  {
    path: ':id/show-penilaian-detail',
    name: 'kpi_penilaianPendamping_Detail',
    component: KpiShowPenilaianDetail,
    props: true,
    meta: {
      label: 'Detail Penilaian Pendamping'
    }
  },
  {
    path: ':id/edit-penilaian-pendamping',
    name: 'kpi_edit_penilaian',
    component: KpiEditPenilaian,
    props: true,
    meta: {
      label: 'Edit Penilaian Penilaian Pendamping'
    }
  },
  ]
},


{
  path: 'kpi-pertanyaan',
  component: {
    render(c) {
      return c('router-view')
    }
  },
  meta: {
    label: 'Kpi Pertanyaan'
  },
  children: [{
    path: '/',
    name: 'kpi_pertanyaan_list',
    component: KpiPertanyaanList,
    meta: {
      label: 'KPI Pertanyaan',
      access: userLoggedIn.can('Manage Kpi')
    }
  },
  {
    path: 'create',
    name: 'kpi_pertanyaan_create',
    component: KpiPertanyaanForm,
    meta: {
      label: 'Tambah KPI Pertanyaan'
    }
  },
  {
    path: ':id/edit',
    name: 'kpi_pertanyaan_edit',
    component: KpiPertanyaanForm,
    props: true,
    meta: {
      label: 'Edit KPI Pertanyaan'
    }
  },
  {
    path: ':id/view',
    name: 'kpiPertanyaan_show',
    component: KpiShowPertanyaan,
    props: true,
    meta: {
      label: 'Show Indikator Pertanyaan'
    }
  },
  {
    path: ':id/edit-detail',
    name: 'kpi_pertanyaan_edit_detail',
    component: KpiEditPertanyaan,
    props: true,
    meta: {
      label: 'Edit KPI Pertanyaan Detail'
    }
  },

  ]
},

{
  path: 'kpi-target',
  component: {
    render(c) {
      return c('router-view')
    }
  },
  meta: {
    label: 'Kpi Target'
  },
  children: [{
    path: '/',
    name: 'kpi_target_list',
    component: KpiTargetList,
    meta: {
      label: 'KPI Target',
      access: userLoggedIn.can('Manage Kpi Target')
    }
  },
  {
    path: '/kpi-target/pendamping',
    name: 'kpi_target_pendamping',
    component: KpiTargetPendamping,
    props: true,
    meta: {
      label: 'Tambah KPI Target',
      access: userLoggedIn.can('Manage Kpi Target')
    }
  },

  ]
},

{
  path: 'realisasi-kpi',
  component: {
    render(c) {
      return c('router-view')
    }
  },
  meta: {
    label: 'Kpi Realisasi'
  },
  children: [{
    path: '/',
    name: 'kpi_realisasi_list',
    component: KpiRealisasiList,
    meta: {
      label: 'KPI Realisasi',
      access: userLoggedIn.can('Manage Kpi Realisasi')
    }
  },
  {
    path: ':id/realisasi-detail',
    name: 'kpi_realisasi_detail',
    component: KpiRealisasiDetail,
    props: true,
    meta: {
      label: 'Detail Realisasi',
      access: userLoggedIn.can('Manage Kpi Realisasi')
    }
  },
  ]
},
]
