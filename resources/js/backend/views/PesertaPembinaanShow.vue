<template>
  <div>
    <ve-loading
      v-model="loading"
      :is-full-screen="true"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-card id="my-account">
      <b-row class="justify-content-center">
        <b-col lg="12" md="12" sm="12">
          <div id="wrapper">
            <b-tabs content-class="my-0" id="tabs-myprofile">
              <b-tab no-body title="Blok IV">
                <template slot="title">
                  <i class="fe fe-clock"></i> Riwayat Pembinaan
                </template>
                <div class="content-riwayat-pembinaan">
                  <div class="pelatihan mb-n3">
                    <div class="jakpreneur-color h4 mb-4">Pelatihan</div>
                    <riwayat-pelatihan :pesertaId="id"></riwayat-pelatihan>
                  </div>
                  <div class="pendampingan mb-n3">
                    <div class="jakpreneur-color h4 mb-4">Pendampingan</div>
                    <riwayat-pendampingan :pesertaId="id"></riwayat-pendampingan>
                  </div>
                  <div class="perizinan mb-n3">
                    <div class="jakpreneur-color h4 mb-4">Perizinan</div>
                    <riwayat-perizinan :pesertaId="id"></riwayat-perizinan>
                  </div>
                  <div class="pemasaran mb-5">
                    <div class="jakpreneur-color h4 mb-4">Pemasaran</div>
                    <riwayat-pemasaran :pesertaId="id"></riwayat-pemasaran>
                  </div>
                  <div class="laporan-keuangan">
                    <div class="jakpreneur-color h4 mb-4">
                      Pelaporan Keuangan
                    </div>
                    <riwayat-laporan-keuangan :pesertaId="id"></riwayat-laporan-keuangan>
                  </div>
                  <div class="pemodalan">
                    <div class="jakpreneur-color h4 mb-4">Pemodalan</div>
                    <riwayat-pemodalan :pesertaId="id"></riwayat-pemodalan>
                  </div>
                </div>
              </b-tab>
            </b-tabs>
          </div>
        </b-col>
      </b-row>
    </b-card>
  </div>
</template>
<script>
export default {
  name: 'PesertaPembinaan',
  components: {
    RiwayatPelatihan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPelatihan'
      ),
      RiwayatPendampingan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPendampingan'
      ),
      RiwayatPerizinan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPerizinan'
      ),
      RiwayatPemasaran: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPemasaran'
      ),
    RiwayatLaporanKeuangan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatLaporanKeuangan'
      ),
    RiwayatPemodalan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPemodalan'
      )
  },
  props: ['id'],
  data() {
    return {}
  },
  created() {
    this.fetchDataPeserta()
  },
  methods: {
    async fetchDataPeserta() {
      try {
        let { data } = await this.$http.get(
          this.$app.route(`api.profilpeserta.get`, {
            user_id: this.id
          })
        )
        var dataModel = data.data
        Object.keys(dataModel).forEach(key => {
          if (key in this.model.identitasPengusaha) {
            this.model.identitasPengusaha[key] = dataModel[key]
          }
        })
      } catch (error) {
        //this.$app.error(error)
      }
    }
  }
}
</script>
