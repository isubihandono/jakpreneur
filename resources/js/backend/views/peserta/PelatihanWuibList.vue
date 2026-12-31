<template>
  <div>
    <template v-if="!isMobile">
      <b-card no-body>
        <b-card-body>
          <pelatihan-wuib-akan
            @mendaftar="mendaftarPelatihanWuib"
          ></pelatihan-wuib-akan>
          <hr />
          <pelatihan-wuib-sudah
            :force-reload="reload"
            :key="showSudahKey"
          ></pelatihan-wuib-sudah>
        </b-card-body>
      </b-card>
    </template>
    <template v-if="isMobile">
      <div class="p-3 pt-4 pb-4 bg-white tabs-mobile">
        <b-tabs content-class="mt-3">
          <b-tab title="Event Akan Datang" active>
            <pelatihan-wuib-akan-mobile
              @mendaftar="mendaftarPelatihanWuib"
            ></pelatihan-wuib-akan-mobile>
          </b-tab>
          <b-tab title="Event Yang Di Ikuti">
            <pelatihan-wuib-sudah-mobile
              :force-reload="reload"
              :key="showSudahKey"
            ></pelatihan-wuib-sudah-mobile>
          </b-tab>
        </b-tabs>
      </div>
    </template>
  </div>
</template>

<script>
// import RealisasiCard from '../tahapan/RealisasiCard'

export default {
  name: 'PemasaranList',
  components: {
    PelatihanWuibAkan: () =>
      import(/* webpackChunkName: "backend-peserta" */ './PelatihanWuibAkan'),
    PelatihanWuibSudah: () =>
      import(/* webpackChunkName: "backend-peserta" */ './PelatihanWuibSudah'),
    PelatihanWuibAkanMobile: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '../mobile/PelatihanWuibAkan'
      ),
    PelatihanWuibSudahMobile: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '../mobile/PelatihanWuibSudah'
      ),
  },
  data() {
    return {
      showSudahKey: 0,
      reload: false,
    }
  },
  computed: {
    isMobile() {
      if (this.$mq == 'tablet' || this.$mq == 'mobile') {
        return true
      }
      return false
    },
  },
  methods: {
    mendaftarPelatihanWuib() {
      this.reload = true
      this.showSudahKey += 1
    },
  },
}
</script>
