<template>
  <Header fixed>
    <SidebarToggler :class="`${$app.user.is_peserta ? 'd-sm-down-none' : ''} d-lg-none`" display="md" mobile></SidebarToggler>
    <a class="navbar-brand" :href="$app.homePath">
      <img
        class="navbar-brand-full"
        src="/assets/pkt/logo-jakpreneur.png"
        height="40"
        alt="Jakpreneur"
      >
      <img
        class="navbar-brand-minimized"
        src="/assets/pkt/logo_icon_only.png"
        width="30"
        height="30"
        alt="Jakpreneur"
      >
    </a>
    <SidebarToggler class="d-md-down-none" display="lg"></SidebarToggler>
    <b-navbar-nav :class="`ml-auto ${$app.user.is_peserta ? 'd-md-down-none' : ''}`">
      <span
        class="text-white icon-qr"
        v-if="$app.user.is_peserta"
        @click="showQrCode()"
      >
        <fa-icon
          icon="qrcode"
          pull="left"
          class="m-t-10"
          v-b-popover.hover.bottom="'QR Code'"
          transform="grow-6 left-4">
        </fa-icon>
      </span>
      <HeaderDropdown right class="px-3">
        <template slot="header">
          <img ref="photoHeader" :src="$app.user.avatar" class="img-avatar" style="width: 35px; height: 35px;object-fit:cover;object-position:top;" :alt="$t('labels.user.avatar')">
          <span class="d-md-down-none">{{ $app.user.name }}</span>
        </template>
        <template slot="dropdown">
          <b-dropdown-item :to="{name: 'my_account',params: {id: $app.user.slug_path}}">
            <i class="fe fe-user"></i>
            &nbsp;&nbsp; My Profil
          </b-dropdown-item>
          <b-dropdown-item :to="{name: 'my_ganti_password'}">
            <i class="fe fe-lock"></i>
            &nbsp;&nbsp; Ganti Password
          </b-dropdown-item>
          <b-dropdown-divider></b-dropdown-divider>
          <b-dropdown-item :href="$app.route('auth.admin.logout')">
            <i class="fe fe-log-out"></i>
            &nbsp;&nbsp;{{ $t('labels.user.logout') }}
          </b-dropdown-item>
        </template>
      </HeaderDropdown>
    </b-navbar-nav>
    <AsideToggler class="d-none d-lg-block aside-toggler"></AsideToggler>
    <b-modal
      id="modal-qr"
      v-model="showQr"
      title="Qr Code Anda"
      hide-footer
      centered
      size="md"
    >
      <qr-code v-if="showQr" :peserta="$app.user.profil"></qr-code>
    </b-modal>
  </Header>
</template>

<script>
export default {
  name: 'AppHeader',
  components: {
    QrCode: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/QrCode'),
  },
  data() {
    return {
      showQr: false,
    }
  },
  methods: {
    showQrCode(peserta) {
      this.showQr = true
    }
  }
}
</script>

<style>
header.app-header.navbar {
  background-color: rgb(244, 106, 70)
}

@media (max-width: 991.98px) {
  header.app-header.navbar {
    background-color: #fff;
    color: #666;
  }
}

@media (min-width: 992px) {
  .brand-minimized header.app-header.navbar .navbar-brand {
    width: 50px;
    /* background-color: transparent; */
  }
}

header.app-header {
  border-bottom: 0;
}

header.app-header.navbar ul.navbar-nav .nav-link {
  color: #fff;
}

header.app-header.navbar .navbar-brand {
  width: 240px;
  background-color: #fff;
}

header.app-header.navbar .navbar-toggler {
  background-color: #fff;
  height: 55px;
  padding: 0;
  border-radius: 0;
  border-color: #fff;
}

button.d-none.d-lg-block.aside-toggler.navbar-toggler {
  background-color: rgb(244, 106, 70);
  border-color: rgb(244, 106, 70);
}

button.d-none.d-lg-block.aside-toggler.navbar-toggler i {
  color: #fff;
}

#modal-qr .modal-header {
  border-bottom: none;
}

.icon-qr {
  cursor: pointer;
}

</style>
