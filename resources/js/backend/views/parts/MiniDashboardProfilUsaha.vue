<template>
  <div>
    <b-row>
      <b-col lg="6" class="d-flex align-items-stretch">
        <b-card class="card2">
          <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-card-header class="h5 justify-content-center">Jumlah Peserta Yang Didampingi:</b-card-header>
          <b-card-body class="text-center">
            <span
              class="text-nowrap font-weight-bold h2 text-margin"
            >{{ totalPeserta | numeral('0,0.') }} Orang</span>
          </b-card-body>
          <span class="small text-muted float-right">Data per:&nbsp;{{ today }} WIB</span>
        </b-card>
      </b-col>
      <b-col lg="6" class="d-flex align-items-stretch">
        <b-card class="card2">
          <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-card-header class="h5 justify-content-center">Jumlah Usaha Yang Dimiliki Peserta :</b-card-header>
          <b-card-body class="text-center">
            <span
              class="text-nowrap font-weight-bold h2 text-margin"
            >{{ totalUsaha | numeral('0,0.') }} Usaha</span>
          </b-card-body>
        </b-card>
      </b-col>
    </b-row>
    <b-row>
      <b-col lg="4" class="d-flex align-items-stretch">
        <b-card bg-variant="primary" class="card2">
          <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-card-header class="h5 text-center">Peserta Yang Sudah Input Profil Usaha:</b-card-header>
          <b-card-body class="text-center">
            <span
              class="text-nowrap font-weight-bold h2 text-margin"
            >{{ totalSudahInput | numeral('0,0.') }} Orang</span>
          </b-card-body>
        </b-card>
      </b-col>

      <b-col lg="4" class="d-flex align-items-stretch">
        <b-card bg-variant="danger" class="card2">
          <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-card-header class="h5 text-center">Peserta Yang Belum Memiliki Usaha:</b-card-header>
          <b-card-body class="text-center">
            <span
              class="text-nowrap font-weight-bold h2 text-margin"
            >{{ totalTidakPunya | numeral('0,0.') }} Orang</span>
          </b-card-body>
        </b-card>
      </b-col>

      <b-col lg="4" class="d-flex align-items-stretch">
        <b-card bg-variant="warning" class="card2">
          <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-card-header class="h5 text-center">Peserta Yang Belum Input Profil Usaha:</b-card-header>
          <b-card-body class="text-center">
            <span
              class="text-nowrap font-weight-bold h2 text-margin"
            >{{ totalBelumInput | numeral('0,0.') }} Orang</span>
          </b-card-body>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import moment from 'moment'

export default {
  name: 'MiniDashboardProfilUsaha',
  props: {
    data: {
      type: Object,
      default: () => {},
    },
    jenis: {
      type: String,
      default: null
    }
  },
  data() {
    return {
      loading: false,
      totalPeserta: null,
      totalUsaha: null,
      totalSudahInput: null,
      totalTidakPunya: null,
      totalBelumInput: null,
      today: null
    }
  },
  created() {
    this.getAllData()
    this.getServerTime()
  },
  methods: {
    reloadDashboard() {
      this.getServerTime()
      this.getAllData()
    },
    getAllData() {
      this.loading = true
      if (this.jenis == 'pra') {
       this.$http.get(
          route('admin.peserta-input-profil-usaha.all-peserta-pra')
        ).then(result => {
          let data = result.data

          this.totalPeserta = data.semua_peserta
          this.totalUsaha = data.semua_usaha
          this.totalSudahInput = data.sudah_input
          this.totalBelumInput = data.belum_input
          this.totalTidakPunya = data.tidak_punya
        }).catch(error => {
          this.$app.error(error)
        }).finally(()=> this.loading = false)
      } else {
        this.$http.get(
          route('admin.peserta-input-profil-usaha.all-peserta')
        ).then(result => {
          let data = result.data

          this.totalPeserta = data.semua_peserta
          this.totalUsaha = data.semua_usaha
          this.totalSudahInput = data.sudah_input
          this.totalBelumInput = data.belum_input
          this.totalTidakPunya = data.tidak_punya
        }).catch(error => {
          this.$app.error(error)
        }).finally(()=> this.loading = false)
      }

    },
    async getServerTime(){
      let { data } = await this.$http.get(
        this.$app.route(`admin.datetime`)
      )
      moment.locale('id')
      this.today = moment(data.date).format('DD MMMM YYYY, hh:mm')
    },
  }

}
</script>

<style lang="scss">
  .card2 {
    .card-body {
      padding: .8rem;
    }
  }
</style>
