const pengumumanList = () =>
  import(
    /* webpackChunkName: "admin-fasilitas" */ '../views/sertifikasi/PengumumanList.vue'
  )
const sertifikasiForm = () =>
  import(
    /* webpackChunkName: "admin-fasilitas" */ '../views/sertifikasi/PengumumanForm.vue'
  )

const pertanyaanFasilitasCreate = () =>
  import(
    /* webpackChunkName: "admin-fasilitas" */ '../views/sertifikasi/RefPertanyaanFasilitasForm.vue'
  )

const PassportClients = () =>
  import(
    /* webpackChunkName: "admin-fasilitas" */ '../../components/passport/Clients'
  )
// import(/* webpackChunkName: "admin-fasilitas" */ '../views/passport/Clients')
const PassportAuthorizedClients = () =>
  import(
    /* webpackChunkName: "admin-fasilitas" */ '../../components/passport/AuthorizedClients'
  )
// import(/* webpackChunkName: "admin-fasilitas" */ '../views/passport/AuthorizedClients')
const PassportPAT = () =>
  import(
    /* webpackChunkName: "admin-fasilitas" */ '../../components/passport/PersonalAccessTokens'
  )
// import(/* webpackChunkName: "admin-fasilitas" */ '../views/passport/PersonalAccessToken')
import userLoggedIn from '../../libs/general-helper.js'

const canManageSertifikiasi = () => {
  if (userLoggedIn.is_admin_skpd)
    return (
      userLoggedIn.can('Manage Fasilitas') &&
      userLoggedIn.can('Manage Fasilitas')
    )
  if (userLoggedIn.is_kasatpel) return userLoggedIn.can('Manage Fasilitas')
  return false
}

export default [
  {
    path: 'passport-admin',
    comment: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'API Passport'
    },
    children: [
      {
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
    path: 'fasilitas',
    component: {
      render(c) {
        return c('router-view')
      }
    },
    meta: {
      label: 'Fasilitas'
    },
    children: [
      {
        path: '/',
        name: 'Pengumuman',
        component: pengumumanList,
        meta: {
          label: 'List Pengumuman ',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      },
      {
        path: 'create',
        name: 'sertifikasi_create',
        component: sertifikasiForm,
        mete: {
          label: 'Create Sertifikasi',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      },
      {
        path: 'create-pertanyaan-fasilitas',
        name: 'PertanyaanFasilitasCreate',
        component: pertanyaanFasilitasCreate,
        mete: {
          label: 'Tambah Pertanyaan',
          access: userLoggedIn.can('Manage Fasilitas')
        }
      }
    ]
  }
]
