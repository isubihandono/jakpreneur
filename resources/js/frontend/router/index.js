import Vue from 'vue'
import Router from 'vue-router'
// import Index from '../views/Index'
import Index from '../views/IndexJakPreneur'
import Container from '../views/Container'
import NotFoundPage from '../views/NotFoundPage'
import LoginShow from '../views/LoginShow'
import DaftarShow from '../views/DaftarShow'
import ReaktivasiShow from '../views/ReaktivasiShow'
import MendaftarSeleksiPendampingShow from '../views/MendaftarSeleksiPendampingShow'
import ProgramShow from '../views/ProgramShow'
// import AboutShow from '../views/AboutShow'
import FaqShow from '../views/FaqShow'
import Berita from '../views/Berita'
import BeritaShow from '../views/BeritaShow'
import RekrutmenList from '../views/RekrutmenList'
import RekrutmenLogin from '../views/RekrutmenLogin'
import RekrutmenDetail from '../views/RekrutmenDetail'
import PesertaShowQr from '../views/PesertaShowQr'
import PesertaShowQrKurasi from '../views/PesertaShowQrKurasi'
import KatalogProduk from '../views/KatalogProduk'
import KatalogProdukShow from '../views/KatalogProdukShow'
import ContactUs from '../views/ContactUs'
import PrivacyPolicy from '../views/PrivacyPolicy'
import Kolaborator from '../views/Kolaborator'
import PesertaProdukShow from '../views/PesertaProdukShow'
import KatalogBarang from '../views/KatalogBarang'
import KatalogBarangShow from '../views/KatalogBarangShow'
import eLearning from '../views/eLearning'
import ElearningShow from '../views/ElearningShow'
import kasi from '../views/Kasi'
import KasiShow from '../views/KasiShow'
import caraDaftar from '../views/caraDaftar'
import Pelatihan from '../views/Pelatihan'
import PelatihanDetail from '../views/PelatihanDetail'
// import Acara from '../views/Acara'
import AcaraNew from '../views/AcaraNew'
import Acara from '../views/AcaraView'
import AcaraShow from '../views/AcaraShow'
import PelatihanShow from '../views/PelatihanShow'
import UnsubscribeMe from '../views/UnsubscribeMe'
import KatalogSkpd from '../views/KatalogSkpd'
import KeuanganBankDki from '../views/KeuanganBankDki'
import KeuanganKoinWorks from '../views/KeuanganKoinWorks'
import KeuanganPegadaian from '../views/KeuanganPegadaian'
import EdukasiKeuangan from '../views/EdukasiKeuangan'
import InformasiKeuangan from '../views/InformasiKeuangan'
import RiwayatKredit from '../views/CekRiwayatKredit'
import PreRegister from '../views/register/PreRegister'
import FormResetPassword from '../views/FormResetPassword'
import AjukanUsaha from '../views/register/AjukanUsaha'
import RegisterKurasi from '../views/kurasi/RegisterKurasi'
//Project V2
  //menampilkan kataloglist usaha
  // import Kataloglistusaha from '../views/V2/V2KataloglistUsaha'
  // //menampilkan Daftar
  // import NewRegister from '../views/V2/NewRegister.vue'
  // //menampilkan Form Hubungi Kami
  // import FormHubungiKami from '../views/V2/V2FormHubungiKami.vue'
  // import OTP from '../views/V2_x/V2Otp.vue'
  // import VerifikasiOTP from '../views/V2_x/V2OtpVerifikasi.vue'
  // import GaleriJenisUsahaShow from '../views/V2/V2GaleriJenisUsaha.vue'
  // import PilihJenisUsaha from '../views/V2/V2PilihJenisUsaha.vue'
  // import PilihWilayahPendamping from '../views/V2/V2PilihWilayahPendamping.vue'
  // import PilihWilayahPengampu from '../views/V2/V2PilihWilayahPengampu.vue'


// const LoginShow = () =>
//   import(/* webpackChunkName: "auth-login" */ '../views/LoginShow')
const ForgotPassword = () =>
  import(/* webpackChunkName: "auth-password" */ '../views/ForgotPassword')
const ResetPassword = () =>
  import(/* webpackChunkName: "auth-password" */ '../views/ResetPassword')
const DashboardShow = () =>
  import(/* webpackChunkName: "auth-password" */ '../views/DashboardShow')

// infos
const Pendampingan = () =>
  import(
    /* webpackChunkName: "auth-password" */ '@/frontend/views/infos/Pendampingan'
  )
const Perizinan = () =>
  import(
    /* webpackChunkName: "auth-password" */ '@/frontend/views/infos/Perizinan'
  )
const Pemodalan = () =>
  import(
    /* webpackChunkName: "auth-password" */ '@/frontend/views/infos/Pemodalan'
  )
const KatalogPeserta = () =>
  import(
    /* webpackChunkName: "auth-password" */ '@/frontend/views/KatalogPeserta'
  )
const StoreDetail = () =>
  import(
    /* webpackChunkName: "auth-password" */ '@/frontend/views/StoreDetail'
  )

// Fasilitas
const FPelatihan = () => import(/* webpackChunkName: "homepage" */ '@/frontend/views/homepage/fasilitas/Pelatihan')
const FPendampingan = () => import(/* webpackChunkName: "homepage" */ '@/frontend/views/homepage/fasilitas/Pendampingan')
const FPerizinan = () => import(/* webpackChunkName: "homepage" */ '@/frontend/views/homepage/fasilitas/Perizinan')
const FPerizinanDetail = () => import(/* webpackChunkName: "homepage" */ '@/frontend/views/homepage/fasilitas/PerizinanDetail')
const FPemasaran = () => import(/* webpackChunkName: "homepage" */ '@/frontend/views/homepage/fasilitas/Pemasaran')
const FPelaporanKeuangan = () => import(/* webpackChunkName: "homepage" */ '@/frontend/views/homepage/fasilitas/PelaporanKeuangan')
const FPermodalan = () => import(/* webpackChunkName: "homepage" */ '@/frontend/views/homepage/fasilitas/Permodalan')

const TestimonialPage = () => import(/* webpackChunkName: "homepage" */ '@/frontend/views/homepage/detail/TestimonialPage')
const KisahInspiratifPage = () => import(/* webpackChunkName: "homepage" */ '@/frontend/views/homepage/detail/KisahInspiratifPage')
const VideoPemasaranPage = () => import(/* webpackChunkName: "homepage" */ '@/frontend/views/homepage/detail/VideoPemasaranPage')
const _KatalogProduk = () => import(/* webpackChunkName: "homepage" */ '@/frontend/views/homepage/detail/_KatalogProduk')
const SingleProduk = () => import(/* webpackChunkName: "homepage" */ '@/frontend/views/homepage/detail/SingleProduk')

Vue.use(Router)

export function createRouter(base) {
  return new Router({
    mode: 'history',
    base: base,
    linkActiveClass: 'open active',
    scrollBehavior: () => ({
      x: 0,
      y: 0
    }),
    routes: [
      {
        path: '/',
        redirect: '/index',
        name: 'web',
        component: Container,
        meta: {
          showLoginShow: false
        },
        children: [
          {
            path: '/index',
            name: 'index',
            component: Index
          },
          {
            path: '/login',
            name: 'login',
            component: LoginShow
          },
          {
            path: '/daftar',
            name: 'daftar',
            component: PreRegister
          },
          {
            path: '/daftar-kurasi',
            name: 'daftarKurasi',
            component: RegisterKurasi
          },
          // {
          //   path: '/oldaftar',
          //   name: 'oldaftar',
          //   component: DaftarShow
          // },
          {
            path: '/program',
            name: 'program',
            component: ProgramShow
          },
          // {
          //   path: '/about',
          //   name: 'about',
          //   component: AboutShow
          // },
          {
            path: '/berita/index',
            name: 'beritaIndex',
            component: Berita
          },
          {
            path: '/cara-daftar',
            name: 'caraDaftar',
            component: caraDaftar
          },
          {
            path: '/acara',
            name: 'acara',
            component: AcaraNew
          },
          {
            path: '/acara/:page',
            name: 'acaraPage',
            component: Acara,
            props: route => ({
              page: parseInt(route.params.page)
            })
          },
          {
            path: '/acara/:id/show',
            name: 'acaraShow',
            component: AcaraShow,
            props: true
          },
          {
            path: '/pelatihan/:id/detail',
            name: 'pelatihanDetail',
            component: PelatihanDetail,
            props: true
          },
          {
            path: '/elearning/:id/show',
            name: 'elearningShow',
            component: ElearningShow,
            props: true
          },
          {
            path: '/kasi/:id/show',
            name: 'kasiShow',
            component: KasiShow,
            props: true
          },
          {
            path: '/berita/index/:page',
            name: 'beritaIndexPage',
            component: Berita,
            props: route => ({
              page: parseInt(route.params.page)
            })
          },
          {
            path: '/berita/tag/:tag',
            name: 'beritaIndexTag',
            component: Berita,
            props: route => ({
              page: 1,
              tag: route.params.tag
            })
          },
          {
            path: '/berita/tag/:tag/:page',
            name: 'beritaIndexTagPage',
            component: Berita,
            props: route => ({
              page: parseInt(route.params.page),
              tag: route.params.tag
            })
          },
          {
            path: '/berita/show/:id',
            name: 'beritaShow',
            component: BeritaShow,
            props: true
          },
          {
            path: '/FAQ',
            name: 'faq',
            component: FaqShow
          },
          {
            path: '/contact-us',
            name: 'contact_us',
            component: ContactUs
          },
          {
            path: '/ajukan-usaha',
            name: 'ajukan_usaha',
            component: AjukanUsaha
          },
          {
            path: '/privacy-policy',
            name: 'privacy_policy',
            component: PrivacyPolicy
          },
          {
            path: '/rekrutmen/pengumuman',
            name: 'rekrutmen_pengumuman',
            component: RekrutmenList
          },
          {
            path: '/rekrutmen/login',
            name: 'rekrutmen_login',
            component: RekrutmenLogin
          },
          {
            path: '/rekrutmen/mendaftar/:sid',
            name: 'rekrutmen_register',
            component: MendaftarSeleksiPendampingShow,
            props: true
          },
          {
            path: '/rekrutmen/detai/:id',
            name: 'rekrutmen_detail',
            component: RekrutmenDetail,
            props: true
          },
          {
            path: '/password',
            name: 'forgotPassword',
            component: ForgotPassword
          },
          {
            path: '/reset-password', //path new reset password
            name: 'formResetPassword',
            component: FormResetPassword
          },
          {
            path: '/password/reset/:token',
            name: 'resetPassword',
            component: ResetPassword,
            props: true
          },
          {
            path: '/dashboard',
            name: 'dashboard',
            component: DashboardShow
          },
          {
            path: '/peserta-detail/:id',
            name: 'pesertaShowQR',
            component: PesertaShowQr,
            props: true
          },
          {
            path: '/peserta-detail/kurasi/:id',
            name: 'PesertaShowQrKurasi',
            component: PesertaShowQrKurasi,
            props: true
          },
          {
            path: '/katalog-produk/index',
            name: 'katalogProdukIndex',
            component: KatalogProduk
          },
          {
            path: '/katalog-barang/index',
            name: 'katalogBarangIndex',
            component: KatalogBarang
          },
          {
            path: '/katalog-produk/index/:page',
            name: 'katalogProdukPage',
            component: KatalogProduk,
            props: route => ({
              page: parseInt(route.params.page)
            })
          },
          {
            path: '/katalog-produk/tag/:tag',
            name: 'KatalogProdukTag',
            component: KatalogProduk,
            props: route => ({
              page: 1,
              tag: route.params.tag
            })
          },
          {
            path: '/katalog-produk/tag/:tag/:page',
            name: 'katalogProdukTagPage',
            component: KatalogProduk,
            props: route => ({
              page: parseInt(route.params.page),
              tag: route.params.tag
            })
          },
          {
            path: '/katalog-produk/show/:id',
            name: 'katalogProdukShow',
            component: KatalogProdukShow,
            props: true
          },
          {
            path: '/kolaborator',
            name: 'kolaborator',
            component: Kolaborator,
            props: true
          },
          {
            path: '/katalog-peserta',
            name: 'peserta',
            component: KatalogPeserta,
            props: true
          },
          {
            path: '/katalog/:skpd',
            name: 'katalog_skpd',
            component: KatalogSkpd,
            props: true
          },
          {
            path: '/katalog-peserta/:page',
            name: 'pesertaPage',
            component: KatalogPeserta,
            props: route => ({
              page: parseInt(route.params.page)
            })
          },
          {
            path: '/katalog-peserta-produk/show/:id',
            name: 'pesertaProdukShow',
            component: PesertaProdukShow,
            props: true
          },
          // {
          //   path: '/katalog-barang/show/:id',
          //   name: 'katalogBarangShow',
          //   component: KatalogBarangShow,
          //   props: true
          // },
          // /* wbs 2022-05-19 */
          {
              path: '/elearning',
              name: 'elearning',
              component: eLearning
          },
          {
            path: '/kasi',
            name: 'kasi',
            component: kasi
        },
         {
            path: '/pelatihan',
            name: 'pelatihan',
            component: Pelatihan
          },
          {
            path: '/pelatihan/:id/detail',
            name: 'pelatihan_detail',
            component: PelatihanDetail
          },
          {
            path: '/info-keuangan-bank-dki',
            name: 'keuangan_bank_dki',
            component: KeuanganBankDki
          },
          {
            path: '/info-keuangan-koin-works',
            name: 'keuangan_koin_works',
            component: KeuanganKoinWorks
          },
          {
            path: '/info-keuangan-pegadaian',
            name: 'keuangan_pegadaian',
            component: KeuanganPegadaian
          },
          {
            path: '/cek-riwayat-kredit',
            name: 'riwayat_kredit',
            component: RiwayatKredit
          },
          {
            path: '/edukasi-keuangan',
            name: 'edukasi_keuangan',
            component: EdukasiKeuangan
          },
          {
            path: '/informasi-keuangan',
            name: 'informasi-keuangan',
            component: InformasiKeuangan
          },
          {
            path: '/unsubscribe-me',
            name: 'unsubscribe_me',
            component: UnsubscribeMe
          },
          {
            path: 'i/pendampingan',
            name: 'info_pendampingan',
            component: Pendampingan
          },
          {
            path: 'i/perizinan',
            name: 'info_perizinan',
            component: Perizinan
          },
          {
            path: 'i/pemodalan',
            name: 'info_pemodalan',
            component: Pemodalan
          },
          {
            path: 'store/:id',
            name: 'show_store',
            props: true,
            component: StoreDetail
          },

          //Project V2
          // {
          //   path: '/galeri-jenis-usaha',
          //   name: 'GaleriJenisUsaha',
          //   component: GaleriJenisUsahaShow
          // },
          // {
          //   path: '/katalog-list-usaha',
          //   name: 'kataloglistusaha',
          //   component: Kataloglistusaha
          // },
          // {
          //   path: '/pilih-jenis-usaha',
          //   name: 'PilihJenisUsaha',
          //   component: PilihJenisUsaha
          // },
          // {
          //   path: '/pilih-wilayah-pendamping',
          //   name: 'PilihWilayahPendamping',
          //   component: PilihWilayahPendamping
          // },
          // {
          //   path: '/pilih-wilayah-pengampu',
          //   name: 'PilihWilayahPengampu',
          //   component: PilihWilayahPengampu
          // },
          // {
          //   path: '/new-register',
          //   name: 'newregister',
          //   component: NewRegister
          // },
          // {
          //   path: '/formhubungikami',
          //   name: 'formhubungikami',
          //   component: FormHubungiKami
          // },
          // {
          //   path: '/otp',
          //   name: 'otp',
          //   component: OTP
          // },
          // {
          //   path: '/verifikasi-otp',
          //   name: 'verifikasi-otp',
          //   component: VerifikasiOTP
          // },
          {
            path: '/reaktivasi',
            name: 'reaktivasi',
            component: ReaktivasiShow
          },

          //fasilitas on home
          {
            path: 'f/pelatihan',
            name: 'fpelatihan',
            component: FPelatihan
          },
          {
            path: 'f/pendampingan',
            name: 'fpendampingan',
            component: FPendampingan
          },
          {
            path: 'f/perizinan',
            name: 'fperizinan',
            component: FPerizinan
          },
          {
            path: ':id/f/perizinan',
            name: 'f_perizinan_detail',
            component: FPerizinanDetail,
            props: true
          },
          {
            path: 'f/pemasaran',
            name: 'fpemasaran',
            component: FPemasaran
          },
          {
            path: 'f/pelaporankeuangan',
            name: 'fpelaporan-keuangan',
            component: FPelaporanKeuangan
          },
          {
            path: 'f/permodalan',
            name: 'fpermodalan',
            component: FPermodalan
          },


          {
            path: 'testimonial',
            name: 'testimonial-show',
            component: TestimonialPage
          },
          {
            path: 'video-pemasaran',
            name: 'video-pemasaran-show',
            component: VideoPemasaranPage
          },

          {
            path: 'kisah-inspiratif',
            name: 'kisah-inspiratif-show',
            component: KisahInspiratifPage
          },
          {
            path: 'katalog-produk',
            name: 'katalog-produk-all',
            component: _KatalogProduk
          },
          {
            path: 'show-produk/:id',
            props: true,
            name: 'katalog-produk-single',
            component: SingleProduk
          },
        ]
      },
      {
        path: '*',
        name: 'error404',
        component: NotFoundPage
      }
    ]
  })
}
