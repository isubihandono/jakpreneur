<template>
  <div>
    <b-card no-body>
      <b-card-body class="tabs-mobile">
        <b-tabs>
          <b-tab v-if="isKtpJakarta" title="Pelatihan APBD" active>
            <template v-if="isMobile">
              <b-tabs align="right">
                <b-tab v-if="isKtpJakarta" title="Akan" active>
                  <pelatihan-apbd-akan
                    @mendaftar="mendaftarPelatihanApbd"
                  ></pelatihan-apbd-akan>
                  <hr />
                </b-tab>
                <b-tab v-if="isKtpJakarta" title="Diikuti" title-item-class="mr-8">
                  <pelatihan-apbd-sudah
                    :key="showApbdSudahKey"
                  ></pelatihan-apbd-sudah>
                </b-tab>
              </b-tabs>
            </template>
            <template v-else>
              <pelatihan-apbd-akan
                @mendaftar="mendaftarPelatihanApbd"
              ></pelatihan-apbd-akan>
              <hr />
              <pelatihan-apbd-sudah
                :key="showApbdSudahKey"
              ></pelatihan-apbd-sudah>
            </template>
          </b-tab>
          <b-tab title="Pelatihan Kolaborasi">
            <template v-if="isMobile">
              <b-tabs align="right">
                <b-tab title="Akan" active>
                  <pelatihan-kolaborator-akan
                    @mendaftar="mendaftarPelatihanKolaborator"
                  ></pelatihan-kolaborator-akan>
                  <hr />
                </b-tab>
                <b-tab title="Diikuti" title-item-class="mr-8">
                  <pelatihan-kolaborator-sudah
                    :key="showKolaboratorSudahKey"
                  ></pelatihan-kolaborator-sudah>
                </b-tab>
              </b-tabs>
            </template>
            <template v-else>
              <pelatihan-kolaborator-akan
                @mendaftar="mendaftarPelatihanKolaborator"
              ></pelatihan-kolaborator-akan>
              <hr />
              <pelatihan-kolaborator-sudah
                :key="showKolaboratorSudahKey"
              ></pelatihan-kolaborator-sudah>
            </template>
          </b-tab>

          <!-- pelatihan wuib -->
          <b-tab title="Pelatihan WUIB">
            <template v-if="isMobile">
              <b-tabs align="right">
                <b-tab title="Akan" active>
                  <pelatihan-wuib-akan
                    @mendaftar="mendaftarPelatihanWuib"
                  ></pelatihan-wuib-akan>
                  <hr />
                </b-tab>
                <b-tab title="Diikuti" title-item-class="mr-8">
                  <pelatihan-wuib-sudah
                    :key="showWuibSudahKey"
                  ></pelatihan-wuib-sudah>
                </b-tab>
              </b-tabs>
            </template>
            <template v-else>
              <pelatihan-wuib-akan
                @mendaftar="mendaftarPelatihanWuib"
              ></pelatihan-wuib-akan>
              <hr />
              <pelatihan-wuib-sudah
                :key="showWuibSudahKey"
              ></pelatihan-wuib-sudah>
            </template>
          </b-tab>
          <!-- pelatihan digital -->
          <b-tab title="Pelatihan Digital">
            <template v-if="isMobile">
              <b-tabs align="right">
                <b-tab title="Akan" active>
                  <pelatihan-digital-akan
                    @mendaftar="mendaftarPelatihanDigital"
                  ></pelatihan-digital-akan>
                  <hr />
                </b-tab>
                <!-- <b-tab title="Diikuti" title-item-class="mr-8">
                  <pelatihan-digital-sudah
                    :key="showDigitalSudahKey"
                  ></pelatihan-digital-sudah>
                </b-tab> -->
              </b-tabs>
            </template>
            <template v-else>
              <pelatihan-digital-akan
                @mendaftar="mendaftarPelatihanDigital"
              ></pelatihan-digital-akan>
              <!-- <pelatihan-digital-sudah
                :key="showDigitalSudahKey"
              ></pelatihan-digital-sudah> -->
            </template>
          </b-tab>

        </b-tabs>
      </b-card-body>
    </b-card>
  </div>
</template>

<script>
export default {
  name: 'PesertaPelatihan',
  components: {
    PelatihanApbdAkan: () =>
      import(/* webpackChunkName: "backend-peserta" */ './PelatihanApbdAkan'),
    PelatihanApbdSudah: () =>
      import(/* webpackChunkName: "backend-peserta" */ './PelatihanApbdSudah'),
    PelatihanKolaboratorAkan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ './PelatihanKolaboratorAkan'
      ),
    PelatihanKolaboratorSudah: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ './PelatihanKolaboratorSudah'
      ),
    PelatihanWuibAkan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ './PelatihanWuibAkan'
      ),
    PelatihanWuibSudah: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ './PelatihanWuibSudah'
      ),
      PelatihanDigitalAkan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ './PelatihanDigitalAkan'
      ),
      // PelatihanDigitalSudah: () =>
      // import(
      //   /* webpackChunkName: "backend-peserta" */ './PelatihanDigitalSudah'
      // )
  },
  data() {
    return {
      showApbdSudahKey: 0,
      showKolaboratorSudahKey: 0,
      showWuibSudahKey: 0,
      showDigitalKey: 0
    }
  },
  computed: {
    isKtpJakarta() {
      return _.get(this.$app.user, 'profil.ktp_jakarta') == 1
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },

  methods: {
    mendaftarPelatihanApbd() {
      this.showApbdSudahKey += 1
    },
    mendaftarPelatihanKolaborator() {
      this.showKolaboratorSudahKey += 1
    },
    mendaftarPelatihanWuib() {
      this.showWuibSudahKey += 1
    },
    mendaftarPelatihanDigital() {
      this.showDigitalSudahKey += 1
    },
  }
}
</script>

<style lang="scss" scoped></style>
