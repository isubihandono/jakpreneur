const fasilitasPerizinanList = () =>
  import(/* webpackChunkName: "admin-fasilitas-perizinan" */ '../views/fasilitas/perizinanList.vue')
const fasilitasPerizinanForm = () =>
  import(/* webpackChunkName: "admin-fasilitas-perizinan" */ '../views/fasilitas/perizinanForm.vue')
const fasilitasLaporanKeuanganList = () =>
  import(/* webpackChunkName: "admin-fasilitas-laporan-keuangan" */ '../views/fasilitas/laporanKeuangan.vue')
const fasilitasLaporanKeuanganForm = () =>
  import(/* webpackChunkName: "admin-fasilitas-laporan-keuangan" */ '../views/fasilitas/laporanKeuanganForm.vue')

const PassportClients = () =>
import( /* webpackChunkName: "admin-fasilitas/perizinan" */ '../../components/passport/Clients')
// import(/* webpackChunkName: "admin-perizinan" */ '../views/passport/Clients')
const PassportAuthorizedClients = () =>
  import( /* webpackChunkName: "admin-perizinan" */ '../../components/passport/AuthorizedClients')
// import(/* webpackChunkName: "admin-perizinan" */ '../views/passport/AuthorizedClients')
const PassportPAT = () =>
  import( /* webpackChunkName: "admin-perizinan" */ '../../components/passport/PersonalAccessTokens')
// import(/* webpackChunkName: "admin-perizinan" */ '../views/passport/PersonalAccessToken')
import userLoggedIn from '../../libs/general-helper.js'

const canManagePerizinan = () => {
  if (userLoggedIn.is_admin_skpd)
    return (
      userLoggedIn.can('Manage Content') &&
      userLoggedIn.can('Manage Content')
      )
  if (userLoggedIn.is_kasatpel) return userLoggedIn.can('Manage Content')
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
  path: 'fasilitas-perizinan',
  component: {
  render(c) {
      return c('router-view')
    }
  },
  meta: {
    label: 'Pengaturan Fasilitas Perizinan',
    access: userLoggedIn.can('Manage Content')
  },
  children: [
    {
      path: '/',
      name: 'fasilitas-perizinan',
      component: fasilitasPerizinanList,
      meta: {
        label: 'Daftar Fasilitas Perizinan',
        access: userLoggedIn.can('Manage Content')
      }
    },
    {
      path: 'create',
      name: 'fasilitas_perizinan_create',
      component: fasilitasPerizinanForm,
      meta: {
        label: 'Create Fasilitas Perizinan'
      }
    },
    {
      path: ':id/edit',
      name: 'fasilitas_perizinan_edit',
      component: fasilitasPerizinanForm,
      props: true,
      meta: {
        label: 'Edit Fasilitas Perizinan'
      }
    },
    ]
  },
{
  path: 'fasilitas-laporan-keuangan',
  component: {
  render(c) {
      return c('router-view')
    }
  },
  meta: {
    label: 'Pengaturan Fasilitas Laporan Keuangan',
    access: userLoggedIn.can('Manage Content')
  },
  children: [
    {
      path: '/',
      name: 'fasilitas-laporan-keuangan',
      component: fasilitasLaporanKeuanganList,
      meta: {
        label: 'Daftar Fasilitas Laporan Keuangan',
        access: userLoggedIn.can('Manage Content')
      }
    },
    {
      path: 'create',
      name: 'fasilitas_laporan_keuangan_create',
      component: fasilitasLaporanKeuanganForm,
      meta: {
        label: 'Create Fasilitas Laporan Keuangan'
      }
    },
    {
      path: ':id/edit',
      name: 'fasilitas_laporan_keuangan_edit',
      component: fasilitasLaporanKeuanganForm,
      props: true,
      meta: {
        label: 'Edit Fasilitas Laporan Keuangan'
      }
    },
    ]
  }
]
