<template>
  <div class="kurasi-list">
    <template v-if="requirement.status">
      <b-card>
        <b-tabs
          nav-class="font-weight-bold text-uppercase"
          pills
          active-nav-item-class="font-weight-bold text-uppercase btn-google"
          lazy
        >
          <b-tab title="Daftar Kurasi" active>
            <div>
              <kurasi-akan @mendaftar="mendaftarKurasi"></kurasi-akan>
              <!-- <hr /> -->
              <kurasi-verifikasi-keikutsertaan :force-reload="reload" :key="showSudahKey"></kurasi-verifikasi-keikutsertaan>
            </div>
          </b-tab>
          <b-tab title="Riwayat Kurasi">
            <div>
              <kurasi-history></kurasi-history>
            </div>
          </b-tab>
        </b-tabs>
      </b-card>
    </template>
    <template v-else>
      <b-card>
        <ve-loading
          :active="loading"
          :is-full-screen="false"
          spinner="spinner"
          color="#f46a46"
          size="36"
        ></ve-loading>
        <template v-if="!loading">
          <div class="text-center p-3 mb-5">
            <h5>Requirement Peserta Untuk Kurasi</h5>
            <div class="d-flex justify-content-center">
              <div class="w-25 text-left">
                <template v-for="(req, key) in requirement.data">
                  <div class="p-1" :key="key">
                    <span :class="`circle-round ${req.status ? 'bg-success' : 'bg-danger'}`"><i :class="`fe fe-${req.status ? 'check-circle' : 'x-circle'}`"></i></span>
                    <span class="pl-2">{{ req.nama }}</span>
                  </div>
                </template>
              </div>
            </div>
          </div>
          <b-row class="justify-content-center text-center">
            <b-col lg="12" md="12" sm="12" class="mb-4">
              <b-img src="/assets/icons/forbidden.svg" width="245" alt="Forbidden"></b-img>
            </b-col>
            <b-col lg="12" md="12" sm="12" class="mt-4">
              <div class="h3">Anda belum diperkenankan mengakses halaman ini!</div>
            </b-col>
          </b-row>
        </template>
      </b-card>
    </template>
  </div>
</template>

<script>
export default {
  name: 'KurasiList',
  components: {
    KurasiAkan: () =>
      import(/* webpackChunkName: "backend-peserta" */ './KurasiAkan'),
    KurasiVerifikasiKeikutsertaan: () =>
      import(/* webpackChunkName: "backend-peserta" */ './KurasiVerifikasiKeikutsertaan'),
    KurasiHistory: () =>
      import(/* webpackChunkName: "backend-peserta" */ './KurasiHistory'),
  },
  data() {
    return {
      showSudahKey: 0,
      reload: false,
      loading: false,
      requirement: {
        status: false,
        data: []
      }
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
  created() {
    this.checkRequirement()
  },
  methods: {
    mendaftarKurasi(){
      this.reload = true
      this.showSudahKey += 1
    },
    checkRequirement() {
      let vm = this
      this.loading = true
      this.$http.get(
        route('admin.kurasi.requirement')
      ).then(result => {
        let {data} = result
        vm.requirement = data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loading = false)
    }
  }
}
</script>

<style lang="scss">
.kurasi-list {
  .circle-round {
    width: 23px;
    height: 23px;
    padding: .1rem;
    border-radius: 50%;
    display: inline-block;
    text-align: center;
  }
}
</style>
