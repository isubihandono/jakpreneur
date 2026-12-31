<template>
  <div>
    <template v-if="!isMobile">
      <b-card no-body>
        <b-card-body>
          <pemasaran-akan @mendaftar="mendaftarPemasaran"></pemasaran-akan>
          <hr />
          <pemasaran-sudah :force-reload="reload" :key="showSudahKey"></pemasaran-sudah>
        </b-card-body>
      </b-card>
    </template>
    <template v-if="isMobile">
      <div class="p-3 pt-4 pb-4 bg-white tabs-mobile">
        <b-tabs content-class="mt-3">
          <b-tab title="Event Akan Datang" active>
            <pemasaran-akan-mobile @mendaftar="mendaftarPemasaran"></pemasaran-akan-mobile>
          </b-tab>
          <b-tab title="Event Yang Di Ikuti">
            <pemasaran-sudah-mobile :force-reload="reload" :key="showSudahKey"></pemasaran-sudah-mobile>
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
    PemasaranAkan: () =>
      import(/* webpackChunkName: "backend-peserta" */ './PemasaranAkan'),
    PemasaranSudah: () =>
      import(/* webpackChunkName: "backend-peserta" */ './PemasaranSudah'),
    PemasaranAkanMobile: () =>
      import(/* webpackChunkName: "backend-peserta" */ '../mobile/PemasaranAkan'),
    PemasaranSudahMobile: () =>
      import(/* webpackChunkName: "backend-peserta" */ '../mobile/PemasaranSudah')
  },
  data() {
    return {
      showSudahKey: 0,
      reload: false,
    }
  },
  computed: {
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  methods: {
    mendaftarPemasaran(){
      this.reload = true
      this.showSudahKey += 1
    }
  }
}
</script>
