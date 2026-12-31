<template>
  <div class="app">
    <AppHeader></AppHeader>
    <div class="app-body">
      <Sidebar fixed class="left-side">
        <div
          class="sidebar-header text-dark text-center bg-white pb-1"
        >
          <router-link :to="{name: 'my_account',params: {id: $app.user.slug_path}}">
            <img
              ref="photoSidebar"
              :src="this.$app.user.avatar"
              class="img-avatar"
              style="margin-top: 0; width: 42px; height: 42px;object-fit:cover;object-position:top;"
              :alt="$t('labels.user.avatar')"
            />
          </router-link>
          <p class="mb-1">
            <small class="font-weight-bold d-block">&nbsp;&nbsp;{{ $app.user.name }}</small>
            <b-badge :hidden="isTugas()" variant="secondary" class="jakpreneur-bg">{{ $app.user.roles[0].display_name }}</b-badge>
            <!-- Status kasatpel pendamping dinas dan kepala seksi start -->
            <b-badge
              v-if="isKepalaSeksi()"
              variant="secondary"
              class="badge-secondary"
            >{{ labelKepalaSeksi }}</b-badge>
            <!-- Status kasatpel pendamping dinas dan kepala seksi End-->
            <b-badge variant="secondary" class="jakpreneur-bg" v-if="$app.user.is_admin_skpd">{{ $app.user.roles[0].display_name }}</b-badge>
            <b-badge variant="secondary" class="jakpreneur-bg" v-if="$app.user.is_peserta">{{ $app.user.roles[0].display_name }}</b-badge>
            <b-badge variant="secondary" class="jakpreneur-bg" v-if="$app.user.is_pendamping">{{ $app.user.roles[0].display_name }}</b-badge>
            <b-badge variant="secondary" class="jakpreneur-bg" v-if="$app.user.is_pimpinan">{{ $app.user.roles[0].display_name }}</b-badge>
            <b-badge variant="secondary" class="jakpreneur-bg" v-if="$app.user.is_staff_admin">{{ $app.user.roles[0].display_name }}</b-badge>
            <b-badge variant="info" v-if="$app.user.is_peserta">{{ tahunPeserta }}</b-badge>
            <small
              v-if="hasSkpd && !$app.user.is_admin_umkm"
              class="text-dark font-weight-600 bg-transparent d-block mt-2"
              style="line-height:1.2;font-size:.75rem"
            >{{ getNamaSkpd }}</small>
          </p>
        </div>
        <div class="pr-4 pl-4">
          <div class="line-divider"></div>
        </div>
        <SidebarNav :nav-items="nav"></SidebarNav>
        <SidebarFooter></SidebarFooter>
        <SidebarMinimizer></SidebarMinimizer>
      </Sidebar>
      <main class="main">
        <b-alert :show="$app.showAppMessage" variant="danger">
          <span class="blinking h4">{{ $app.appMessage }}</span>
        </b-alert>
        <b-alert variant="warning" class="alert-top mb-0" :show="$app.isImpersonation">
          <span
            v-html="$t('labels.alerts.login_as', {'name': $app.user.name, 'route': $app.route('auth.admin.logout'), 'admin': $app.usurperName})"
          ></span>
        </b-alert>
        <breadcrumb :list="$route.matched"></breadcrumb>
        <div class="container-fluid">
          <router-view :key="$route.name"></router-view>
        </div>
      </main>
      <Aside fixed></Aside>
    </div>
    <AppFooter
      :name="$app.appName"
      :editor-name="$app.editorName"
      :editor-site-url="$app.editorSiteUrl"
    ></AppFooter>

    <MobileNav
      v-if="$app.user.is_peserta"
    ></MobileNav>
  </div>
</template>

<script>
import nav from '../_nav'

import AppFooter from '../components/Footer'
import AppHeader from '../components/Header'
import MobileNav from '../components/MobileNav'

export default {
  name: 'Full',
  components: {
    AppHeader,
    AppFooter,
    MobileNav
  },
  data() {
    return {
      nav: []
    }
  },
  computed: {
    getNamaSkpd: function() {
      try {
        let skpd = this.$app.profil.skpd
        let nama_skpd = skpd.nama

        if(skpd.skpd_baru) { //jika punya skpd baru maka ambil yg baru
          nama_skpd = skpd.skpd_baru.nama
        }

        return nama_skpd
      } catch (error) {}

      return ''
    },
    tahunPeserta: function() {
      if (!this.$app.user.is_peserta && !this.$app.profil.pks) return false
      try {
        if(this.$app.profil.pks) {
          return this.$app.profil.pks.periode
        }
      } catch (error) {}

      return ''
    },
    labelKepalaSeksi() {
      return this.isKepalaSeksi() ? _.startCase(this.isKepalaSeksi()) : null
    }
  },
  watch: {
    $route: 'fetchData',
  },
  created() {
    // if(this.$app.user.is_kasatpel) {
    //   this.getCountPeserta()
    // }
    this.initNav()
    this.fetchData()
  },
  methods: {
    async initNav() {
      this.nav = nav(this.$app)
    },
    async fetchData() {
      this.initNav()
    },
    isKepalaSeksi() {
      // let isSkpd = this.$app.profil?.skpd?.is_skpd == 1
      let isKepSeksi = this.$app?.profil?.is_tugas == 1
      let isPenDin = this.$app?.profil?.is_tugas == 2

      // if (!this.$app.user.is_super_admin && isSkpd) {
      //   return this.$app.profil.is_tugas == 1
      //     ? 'kepala-seksi'
      //     : 'pendamping-dinas'
      // }
      // return null
      if (!this.$app.user.is_super_admin && isKepSeksi) {
        return 'kasatpel-dinas'
      } if (!this.$app.user.is_super_admin && isPenDin) {
        return 'pendamping-dinas'
      } else {
        return false
      }
    },
    hasSkpd() {
      if (
        this.$app.profil !== null &&
        (this.$app.profil.skpd !== null ||
          typeof this.$app.profil.skpd !== 'undefined')
      ) {
        return true
      }
      return false
    },
    isTugas(){
      let isTugas = !this.$app?.profil?.is_tugas !== null

      if (!this.$app.user.is_super_admin && isTugas) {
      //   &&
      // (this.$app.user.is_peserta && !this.$app.profil.pks)
        return true
      // } if (this.$app.user.is_peserta ) {
      //   return false
      }
      return false
    }
    // async getCountPeserta() {
    //   let set_jadwal = await this.$http.get(
    //     this.$app.route('admin.pemberkasan-verified.count')
    //   )
    //   let set_pendamping = await this.$http.get(
    //     this.$app.route('admin.peserta.count')
    //   )
    //   this.$app.peserta = {
    //     set_pendamping : set_pendamping.data,
    //     set_jadwal : set_jadwal.data
    //   }
    // }
  }
}
</script>

<style>
.sidebar.left-side {
  background-color: #ffffff;
  box-shadow: 1px 0px 20px rgba(0, 0, 0, 0.08);
}
.blinking {
  animation: blinkingText 1.8s infinite;
}
@keyframes blinkingText {
  0% {
    color: #000;
  }
  49% {
    color: transparent;
  }
  50% {
    color: transparent;
  }
  99% {
    color: transparent;
  }
  100% {
    color: #000;
  }
}
@media (max-width: 991px) {
  .container-fluid {
    padding: 0 !important;
  }
  .breadcrumb {
    margin-bottom: 0 !important;
    display: none !important;
  }
}
</style>
