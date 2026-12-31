<template>
  <div class="settings bg-white p-4">
    <div class="profile">
      <b-card>
        <b-row no-gutters class="info align-item-center">
          <b-col cols="2">
            <img ref="photoHeader" :src="$app.user.avatar" class="img-avatar" style="width: 55px; height: 55px;object-fit:cover;object-position:top;" :alt="$t('labels.user.avatar')">
          </b-col>
          <b-col cols="10" class="pl-2 pr-2">
            <div class="mb-1">{{ $app.user.name }}</div>
            <div class="small text-muted mt-1 mb-3">{{ $app.user.email }}</div>
          </b-col>
        </b-row>
        <!-- <div class="text-center mb-3">
        </div> -->
        <b-button pill block variant="light" class="mt-3 p-2" @click="showQr">
          <fa-icon
            icon="qrcode"
            class="m-t-10"
            transform="grow-5 left-4">
          </fa-icon>
          Kode QR
        </b-button>
      </b-card>
    </div>
    <div class="menu">
      <b-card>
        <h5 class="mb-4">Pengaturan Akun</h5>
        <b-list-group class="ml-n1 mr-n1">
          <b-list-group-item
            :to="{name: 'pengajuan_ganti_skpd_form'}"
            class="pl-2 pr-2 border-0"
          >
            <i class="fe fe-repeat mr-1"></i> Pindah SKPD
            <i class="fe fe-chevron-right float-right"></i>
          </b-list-group-item>
          <b-list-group-item
            :to="{name: 'my_account',params: {id: $app.user.slug_path}}"
            class="pl-2 pr-2 border-0"
          >
            <i class="fe fe-user mr-1"></i> Ubah Profil
            <i class="fe fe-chevron-right float-right"></i>
          </b-list-group-item>
          <b-list-group-item
            @click="showChangePassword"
            class="pl-2 pr-2 border-0"
          >
            <i class="fe fe-lock mr-1"></i> Ganti Password
            <i class="fe fe-chevron-right float-right"></i>
          </b-list-group-item>
          <b-list-group-item
            :to="{name: 'about'}"
            class="pl-2 pr-2 border-0"
          >
            <i class="fe fe-info mr-1"></i> Tentang
            <i class="fe fe-chevron-right float-right"></i>
          </b-list-group-item>
          <b-list-group-item
            class="pl-2 pr-2 border-0"
            v-b-toggle.collapse-petunjuk
          >
            <i class="fe fe-book mr-1"></i> Petunjuk Penggunaan
            <i class="fe fe-chevron-right float-right"></i>
            <b-collapse id="collapse-petunjuk">
              <b-list-group class="p-2">
                <b-list-group-item class="border-0">Buku Manual</b-list-group-item>
                <b-list-group-item class="border-0">Pergub</b-list-group-item>
              </b-list-group>
            </b-collapse>
          </b-list-group-item>
        </b-list-group>
      </b-card>
    </div>
    <b-button class="btn-logout" pill block variant="light" :href="$app.route('auth.admin.logout')">
      <i class="fe fe-log-out"></i> Logout
    </b-button>

    <vue-bottom-sheet ref="qrCode">
      <qr-code :peserta="$app.user.profil" :qr-only="true"></qr-code>
    </vue-bottom-sheet>
    <vue-bottom-sheet ref="changePassword" class="ganti-password-mobile">
      <ganti-password :peserta="$app.user.profil" :qr-only="true"></ganti-password>
    </vue-bottom-sheet>
  </div>
</template>

<script>
export default {
  name: 'MyProfile',
  components: {
    QrCode: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/QrCode'),
    GantiPassword: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/GantiPassword'),
  },
  data() {
    return {

    }
  },
  methods: {
    showQr() {
      this.$refs.qrCode.open();
    },
    showChangePassword() {
      this.$refs.changePassword.open();
    }
  }
}
</script>

<style lang="scss">
  .settings {
    height: 100vh;

    .profile {

    }
    .menu {
      background-color: var(--white);
      .badge-animate {
        padding: 4px 6px;
        animation: shake-animation 4.72s ease infinite;
        transform-origin: 50% 50%;
      }
    }
    .btn-logout {
      font-weight: 500;
      // border:1px solid #FF7755;
      color: #FF7755;
      background-color: rgba(255, 119, 85, .14);
      position: relative;
      &:before {
        content: "";
        position: absolute;
        z-index: -1;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: white;
      }
    }
  }

  .ganti-password-mobile {
    .card {
      box-shadow: none;
    }
  }
</style>
