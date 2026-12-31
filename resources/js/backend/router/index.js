import Vue from 'vue'
import Router from 'vue-router'

// Containers
import Full from '../containers/Full'

// Views

import Dashboard from '../views/Dashboard'
import Dashboard2 from '../views/Dashboard2.vue'
import DashboardFasilitas from '../components/dashboard/DashboardFasilitas.vue'
import DashboardEvent from '../components/dashboard/DashboardEvent.vue'
import DashboardEorder from '../components/dashboard/DashboardEorder.vue'
import DashboardIndikator from '../components/dashboard/DashboardIndikator.vue'
import DashboardIdentifikasi from '../components/dashboard/DashboardIdentifikasi.vue'
import DashboardProfilUsaha from '../components/dashboard/DashboardProfilUsaha.vue'
import DashboardCloseLoop from '../components/dashboard/DashboardCloseLoop.vue'
import PesertaKurasiNonJakpre from '../views/pesertakurasinonjakpre/PesertaKurasiNonJakpreList.vue'
import WelcomePage from '../views/WelcomePage'
import MyAccount from '../views/MyAccount'
import MyAccountMobile from '../views/mobile/MyAccountMobile.vue'
import Forbidden from '../../components/error/403Forbidden.vue'
const DashboardVerifikasi = () =>
  import(
    /* webpackChunkName: "admin-dashboard" */ '../components/dashboard/DashboardVerifikasi'
  )
const Katalog = () =>
  import(
    /* webpackChunkName: "admin-katalog" */ '@/backend/views/admin/katalog/Katalog'
  )
const KatalogShow = () =>
  import(
    /* webpackChunkName: "admin-katalog" */ '@/backend/views/admin/katalog/_Show'
  )
import PesertaByUmur from '@/backend/components/dashboard/parts/details/PesertaByUmur'
import DashboardReaktivasi from '../components/dashboard/DashboardReaktivasi.vue'
import PenerimaBantuan from '../components/dashboard/PenerimaBantuan.vue'
import DataKurasi from '../components/dashboard/DataKurasi.vue'
import DashboardKurasi from '../components/dashboard/DashboardKurasi.vue'
import DashboardKurasi2 from '../components/dashboard/DashboardKurasi2.vue'
import DashboardProfilKurasi from '../components/dashboard/DashboardProfilKurasi.vue'
import InstagramSetup from '@/backend/views/admin/InstagramSetup'
import DashboardPemodalanDKI from '../components/dashboard/DashboardPemodalanDKI.vue'
import DashboardPesertaHalal from '../components/dashboard/DashboardPesertaHalal.vue'
import PesertaPusdiklat from '../components/dashboard/PesertaPusdiklat.vue'
import KurasiHistory from '@/backend/views/kurator/KurasiHistory'
import DashboardQrisPeserta from '../components/dashboard/DashboardQris.vue'
import DashboardMonitoringPeserta from '../components/dashboard/DashboardMonitoring.vue'
import DashboardMonitoringWuib from '../components/dashboard/DashboardMonitoringWuib.vue'
import DashboardKlasterisasi from '../components/dashboard/DashboardKlasterisasi.vue'
import sertifikasi from './sertifikasi'
import kpi from './kpi'
import fasilitas from './Fasilitas'
import cms from './cms'
import um from './um'
import peserta from './peserta'
import referensi from './referensi'
import skpd from './skpd'
import kasatpel from './kasatpel'
import pendamping from './pendamping'
import aktivitas from './aktivitas'
import pedoman from './pedoman'
import userLoggedIn from '../../libs/general-helper.js'
import qris from './qris'

Vue.use(Router)

export function createRouter(base, i18n, home) {
  const router = new Router({
    // return new Router({
    mode: 'history',
    base: base,
    linkActiveClass: 'open active text-danger',
    scrollBehavior: () => ({ y: 0, x: 0 }),
    routes: [
      {
        path: '/',
        redirect: home,
        name: 'home',
        component: Full,
        meta: {
          label: i18n.t('labels.frontend.titles.administration')
        },
        children: [
          // {
          //   path: 'search',
          //   name: 'search',
          //   component: Search,
          //   meta: {
          //     label: i18n.t('labels.search')
          //   }
          // },
          {
            path: 'welcome',
            name: 'welcome',
            component: WelcomePage,
            meta: {
              label: 'Welcome',
              access: true
            }
          },
          {
            path: 'dashboard',
            name: 'dashboard',
            component: Dashboard,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access:
                userLoggedIn.can('Dashboard View') ||
                userLoggedIn.can('Dashboard View SKPD') ||
                userLoggedIn.can('Dashboard View Pendamping') ||
                userLoggedIn.can('Dashboard View Sendiri')
            }
          },
          {
            path: 'dashboard2',
            component: {
              render(c) {
                return c('router-view')
              }
            },
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard V2 View')
            },
            children: [
              {
                path: '/',
                name: 'dashboard2',
                component: Dashboard2,
                meta: {
                  label: i18n.t('labels.backend.titles.dashboard'),
                  access: userLoggedIn.can('Dashboard V2 View')
                }
              },
              {
                path: ':umur/klasifikasi-umur',
                name: 'dashboard_umur_detail',
                component: PesertaByUmur,
                props: true,
                meta: {
                  label: 'Detail Klasifikasi Umur',
                  access: userLoggedIn.can('Dashboard V2 View')
                }
              },
              {
                path: ':urutan/details',
                name: 'dashboard_fasilitas',
                component: DashboardFasilitas,
                props: true,
                meta: {
                  label: 'Detail Fasilitas',
                  access: userLoggedIn.can('Dashboard V2 View')
                }
              }
            ]
          },
          {
            path: 'dashboard-indikator',
            name: 'dashboard_indikator',
            component: DashboardIndikator,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard Indikator')
            }
          },
          {
            path: 'dashboard-identifikasi',
            name: 'dashboard_identifikasi',
            component: DashboardIdentifikasi,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard Identifikasi')
            }
          },
          {
            path: 'dashboard-event',
            name: 'dashboard_event',
            component: DashboardEvent,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard Event')
            }
          },
          {
            path: 'dashboard-peserta-halal',
            name: 'dashboard_peserta_halal',
            component: DashboardPesertaHalal,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Manage Dasboard Peserta Halal')
            }
          },
          {
            path: 'peserta-pusdiklat',
            name: 'peserta_pusdiklat',
            component: PesertaPusdiklat,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Manage Pusdiklat')
            }
          },
          {
            path: 'dashboard-eorder',
            name: 'dashboard_eorder',
            component: DashboardEorder,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard E-Order')
            }
          },
          {
            path: 'dashboard-profil-usaha',
            name: 'dashboard_profil_usaha',
            component: DashboardProfilUsaha,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard Profil Usaha')
            }
          },
          {
            path: 'dashboard-profil-kurasi',
            name: 'dashboard_profil-kurasi',
            component: DashboardProfilKurasi,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: true
            }
          },
                   {
            path: 'dashboard-verifikasi',
            name: 'dashboard_verifikasi',
            component: DashboardVerifikasi,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard Verifikasi')
            }
          },
          {
            path: 'dashboard-closeloop',
            name: 'dashboard_closeloop',
            component: DashboardCloseLoop,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard Close Loop')
            }
          },
          {
            path: 'dashboard-kurasi',
            name: 'dashboard_kurasi',
            component: DashboardKurasi,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard Kurasi')
            }
          },
          {
            path: 'dashboard-profil-kurasi2',
            name: 'dashboard_profil-kurasi2',
            component: DashboardKurasi2,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard Kurasi')
            }
          },
          
          {
            path: 'dashboard-reaktivasi',
            name: 'dashboard_reaktivasi',
            component: DashboardReaktivasi,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard Reaktivasi')
            }
          },

          {
            path: 'penerimabantuan',
            name: 'penerimabantuan',
            component: PenerimaBantuan,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard Bantuan')
            }
          },
          {
            path: 'datakurasi',
            name: 'datakurasi',
            component: DataKurasi,
            meta: {
              label: 'Data Kurasi',
              access: true
            }
          },
          {
            path: 'pesertakurasinonjakpre',
            name: 'pesertakurasinonjakpre',
            component: PesertaKurasiNonJakpre,
            meta: {
              label: 'Peserta Kurasi non jakpre',
              access: true
            }
          },
          {
            path: 'history-kurasi',
            name: 'history-kurasi',
            component: KurasiHistory,
            meta: {
              label: 'History Kurasi',
              access: userLoggedIn.can('Kurasi Peserta')
            }
          },
          {
            path: 'pemodalan-dki',
            name: 'pemodalan_dki',
            component: DashboardPemodalanDKI,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard Pemodalan')
            }
          },
          {
            path: 'dataqris',
            name: 'data-qris',
            component: DashboardQrisPeserta,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: true
            }
          },
          {
            path: 'datamonitoring',
            name: 'data-monitoring',
            component: DashboardMonitoringPeserta,
            meta: {
              label: 'Data Monitoring',
              access: true
            }
          },
          {
            path: 'dashboard-monitoring-wuib',
            name: 'dashboard_monitoring_wuib',
            component: DashboardMonitoringWuib,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: true
            }
          },
          {
            path: 'dashboard-klasterisasi',
            name: 'dashboard_klasterisasi',
            component: DashboardKlasterisasi,
            meta: {
              label: i18n.t('labels.backend.titles.dashboard'),
              access: userLoggedIn.can('Dashboard klasterisasi')
            }
          },
          {
            path: ':id/my',
            name: 'my_account',
            component: MyAccount,
            props: true,
            meta: {
              label: 'My Account',
              access: true
            }
          },
          {
            path: ':id/my-acc',
            name: 'my_acc_mobile',
            component: MyAccountMobile,
            props: true,
            meta: {
              label: 'My Account'
            }
          },
          {
            path: 'katalog',
            component: {
              render(c) {
                return c('router-view')
              }
            },
            meta: {
              label: 'Katalog',
              access: userLoggedIn.can('Manage Katalog')
            },
            children: [
              {
                path: '/',
                name: 'katalog',
                component: Katalog,
                meta: {
                  label: 'Katalog',
                  access: userLoggedIn.can('Manage Katalog')
                }
              },
              {
                path: ':id/detail',
                name: '_katalog_produk_show',
                props: true,
                component: KatalogShow,
                meta: {
                  label: 'Detail Katalog',
                  access: userLoggedIn.can('Manage Katalog')
                }
              }
            ]
          },
          {
            path: 'setup-instagram',
            component: {
              render(c) {
                return c('router-view')
              }
            },
            meta: {
              label: 'Setup Instagram',
              access: userLoggedIn.can('Manage User')
            },
            children: [
              {
                path: '/',
                name: 'setup_instagram',
                component: InstagramSetup,
                meta: {
                  label: 'Setup Instagram',
                  access: userLoggedIn.can('Manage User')
                }
              }
            ]
          },
          {
            path: '/#',
            name: 'forbidden',
            component: Forbidden,
            meta: {
              label: 'Akses ditolak',
              access: true
            }
          },
          ...sertifikasi,
          ...fasilitas,
          ...kpi,
          ...um,
          ...cms,
          ...peserta,
          ...referensi,
          ...skpd,
          ...kasatpel,
          ...pendamping,
          ...aktivitas,
          ...pedoman,
          ...qris
        ]
      }
    ]
  })

  router.beforeEach((to, from, next) => {
    document.title = to.meta.label
      ? `${to.meta.label} | ${Vue.prototype.$app.appname}`
      : Vue.prototype.$app.appname

    const destination = [to].find(route => route.path == to.path)
    const hasAccess = userLoggedIn.is_super_admin
      ? true
      : destination.meta.access
    if (!hasAccess) {
      next({ name: 'forbidden' })
    } else {
      next()
    }
  })

  return router
}
