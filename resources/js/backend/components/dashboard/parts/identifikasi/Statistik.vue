<template>
  <div>
    <b-row class="statistik">
      <template>
        <b-col lg="6" sm="12">
          <b-card class="bg-gradient-success card-img-holder text-white">
            <loading
              v-if="loading"
              :loading="loading"
              :counts="1"
              width="80"
              height="30"
              type="statistik-identifikasi"
            >
            </loading>
            <div v-else>
              <h4 class="font-weight-normal mb-3">Statistik Identifikasi</h4>
              <h1>
                <fa-icon icon="user-check" class="float-right"></fa-icon>
              </h1>
              <h2 class="mb-5">{{ sudahIdentifikasi | numeral('0,0.') }} Orang</h2>
              <h6 class="card-text">Data peserta yang sudah di identifikasi</h6>
            </div>
          </b-card>
        </b-col>
      </template>
      <template>
        <b-col lg="6" sm="12">
          <b-card class="bg-gradient-danger card-img-holder text-white">
            <loading
              v-if="loading"
              :loading="loading"
              :counts="1"
              width="80"
              height="30"
              type="statistik-identifikasi"
            >
            </loading>
            <div v-else>
              <h4 class="font-weight-normal mb-3">Statistik Identifikasi</h4>
              <h1>
                <fa-icon icon="user-times" class="float-right"></fa-icon>
              </h1>
              <h2 class="mb-5">{{ belumIdentifikasi | numeral('0,0.') }} Orang</h2>
              <h6 class="card-text">Data peserta yang belum di identifikasi</h6>
            </div>
          </b-card>
        </b-col>
      </template>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'StatistikIdentifikasi',
  components: {
    Loading: () => import('@/backend/components/Loading.vue')
  },
  data() {
    return {
      loading: false,
      sudahIdentifikasi: null,
      belumIdentifikasi: null,
    }
  },
  created() {
    this.fetchIdentifikasiSudah()
    this.fetchIdentifikasiBelum()
  },
  methods: {
    async fetchIdentifikasiSudah() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.dashboard-identifikasi.sudah`)
        )
        this.sudahIdentifikasi = data.sudah_identifikasi.sudah_identifikasi
        this.loading = false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
    },
    async fetchIdentifikasiBelum() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.dashboard-identifikasi.belum`)
        )
        this.belumIdentifikasi = data.belum_identifikasi.belum_identifikasi
        this.loading = false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
    },
  }
}
</script>

<style lang="scss">
.dashboard-jakpreneur{
  .statistik{
    .card .card-body { padding: 2rem 5rem; }
    .bg-gradient-danger{
      background: linear-gradient(to right, #ffbf96, #fe7096) !important;
    }
    .bg-gradient-success{
      background: linear-gradient(to right, #84d9d2, #07cdae) !important;    }
    .card-img-holder{
      position: relative;
      overflow: hidden;
      &::after {
        content: '';
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        position: absolute;
        bottom: -150px;
        right: 70px;
      }
      &::before {
        content: '';
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        position: absolute;
        top: -150px;
        right: 0;
      }
    }
    .text-white{
      color: #ffffff !important;
    }
  }
}

</style>
