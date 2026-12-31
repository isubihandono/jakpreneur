<template>
  <div>
    <template v-if="!isMobile">
      <b-card no-body>
        <b-card-body>
          <sertifikasi-akan
            :force-reload="reload"
            :key="showSudahKey"
          ></sertifikasi-akan>
          <hr />
          <sertifikasi-sudah
            :force-reload="reload"
            :key="showSudahKey"
          ></sertifikasi-sudah>
        </b-card-body>
      </b-card>
    </template>
    <template v-if="isMobile">
      <div class="p-3 pt-4 pb-4 bg-white tabs-mobile">
        <b-tabs content-class="mt-3">
          <b-tab title="Sertifikasi Akan Datang" active>
            <sertifikasi-akan-mobile
              @mendaftar="mendaftarPemasaran"
            ></sertifikasi-akan-mobile>
          </b-tab>
          <b-tab title="Sertifikasi Yang Di Ikuti">
            <sertifikasi-sudah-mobile
              :force-reload="reload"
              :key="showSudahKey"
            ></sertifikasi-sudah-mobile>
          </b-tab>
        </b-tabs>
      </div>
    </template>
  </div>
</template>

<script>
// import RealisasiCard from '../tahapan/RealisasiCard'

export default {
  name: 'HalalList',
  components: {
    SertifikasiAkan: () =>
      import(/* webpackChunkName: "backend-peserta" */ './SertifikasiAkan'),
    SertifikasiSudah: () =>
      import(/* webpackChunkName: "backend-peserta" */ './SertifikasiSudah'),
    SertifikasiAkanMobile: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '../mobile/SertifikasiAkan'
      )
  },
  data() {
    return {
      showSudahKey: 0,
      reload: false
    }
  },
  computed: {
    isMobile() {
      if (this.$mq == 'tablet' || this.$mq == 'mobile') {
        return true
      }
      return false
    }
  },
  methods: {}
}
</script>
