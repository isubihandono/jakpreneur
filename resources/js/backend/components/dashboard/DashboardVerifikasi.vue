<template>
  <div id="dashboard-verifikasi" class="dashboard-jakpreneur">
    <b-row>
      <b-col lg="3" md="3" sm="12">
        <b-card class="card--orange">
          <div class="d-flex justify-content-start align-content-center align-items-center">
            <div :class="`dashb-icon dashb-icon--orange`">
              <fa-icon icon="user"></fa-icon>
            </div>
            <div class="pl-3 align-self-center flex-grow-1">
              <div class="content-dashboard">
                <div class="total-peserta mb-0">{{ seriesTotalPeserta.total_peserta | numeral('0,0.') }} <span class="title-suffix">Orang</span></div>
              </div>
              <div class="title small text-white">Total Peserta</div>
            </div>
            <h3 class="mb-0">
              <i class="fe fe-arrow-right"></i>
            </h3>
          </div>
        </b-card>
      </b-col>
      <b-col lg="9" md="9" sm="12">
        <b-card>
          <b-row no-gutters>
            <b-col lg="4" md="4" sm="6">
              <div class="d-flex justify-content-start align-content-center">
                <div class="dashb-icon text-info">
                  <fa-icon icon="store-alt"></fa-icon>
                </div>
                <div class="pl-3 align-self-center flex-grow-1">
                  <div class="content-dashboard">
                    <div class="total-peserta mb-0">{{ seriesVerifikasi.beroperasi | numeral('0,0.') }} <span class="title-suffix">Usaha</span></div>
                  </div>
                  <div class="title small">Beroperasi</div>
                </div>
              </div>
            </b-col>
            <b-col lg="4" md="4" sm="6">
              <div class="d-flex justify-content-start align-content-center">
                <div class="dashb-icon dashb-icon--gray">
                  <fa-icon icon="store"></fa-icon>
                </div>
                <div class="pl-3 align-self-center flex-grow-1">
                  <div class="content-dashboard">
                    <div class="total-peserta mb-0">{{ seriesVerifikasi.tidak_beroperasi | numeral('0,0.') }} <span class="title-suffix">Usaha</span></div>
                  </div>
                  <div class="title small">Tidak Beroperasi</div>
                </div>
              </div>
            </b-col>
            <b-col lg="4" md="4" sm="6">
              <div class="d-flex justify-content-start align-content-center">
                <div class="dashb-icon dashb-icon--gray">
                  <fa-icon icon="square"></fa-icon>
                </div>
                <div class="pl-3 align-self-center flex-grow-1">
                  <div class="content-dashboard">
                    <div class="total-peserta mb-0">{{ seriesVerifikasi.belum_punya | numeral('0,0.') }} <span class="title-suffix">Orang</span></div>
                  </div>
                  <div class="title small">Belum Memiliki Usaha</div>
                </div>
              </div>
            </b-col>
            <div class="ml-auto" style="margin-top: -50px; z-index: 1;">
              <b-button
                size="sm"
                variant="light"
                v-b-tooltip.hover
                title="Export Data Peserta Berdasarkan Profil Usaha Yang Sudah Terverifikasi Oleh Kasatpel"
                @click.prevent="exportData"
              >
                <i class="fe fe-download"></i>
              </b-button>
            </div>
          </b-row>
        </b-card>
      </b-col>
      <b-col lg="12">
        <b-card body-class="p-4">
          <h6><i class="fe fe-file-text"></i> Note</h6>
          <div class="small mb-1">
            <small class="font-weight-bold mb-0">Export Info Statistik</small>
            <div class="small text-muted">
              List Export Berikut Adalah Data Peserta Berdasarkan Profil Usaha Yang Sudah Terverifikasi Oleh Kasatpel
            </div>
          </div>
          <div class="small">
            <small class="font-weight-bold mb-0">Export Info Grafik Pie</small>
            <div class="small text-muted">
              List Export Berikut Adalah Data Peserta Perorang Berdasarkan Status Verifikasinya
            </div>
          </div>
        </b-card>
      </b-col>
      <b-col lg="8" md="8" sm="12">
        <b-card>
          <peserta-verified></peserta-verified>
        </b-card>
      </b-col>
      <b-col lg="4" md="4" sm="12">
        <nomor-ganda @showDetail="showDetail"></nomor-ganda>
      </b-col>
      <b-col lg="6" md="6" sm="12">
        <email-ganda @showDetail="showDetail"></email-ganda>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import Hashids from 'hashids'

export default {
  name: 'DashboardVerifikasi',
  components: {
    PesertaVerified: () => import('@/backend/components/dashboard/parts/verifikasi/PesertaVerified'),
    NomorGanda: () => import('@/backend/components/dashboard/parts/verifikasi/NomorGanda'),
    EmailGanda: () => import('@/backend/components/dashboard/parts/verifikasi/EmailGanda'),
  },
  data() {
    return {
      loading: false,
      seriesVerifikasi: {},
      seriesTotalPeserta: {}
    }
  },
  created() {
    this.fetchData()
    this.totalPeserta()
  },
  methods: {
    async fetchData() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.statistik_verifikasi')
      ).then(data => {
        this.seriesVerifikasi = data.data
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async totalPeserta() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.statistik_total_peserta')
      ).then(data => {
        this.seriesTotalPeserta = data.data
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async showDetail(param) {
      const params = this.encryptParams(JSON.stringify(param))
      this.$router.push({name: 'peserta_duplicate_detail', params: {args: params}})
    },
    async exportData() {
      window.location = this.$app.route('admin.dashboard.export_peserta_profil_usaha')
    },
    encryptParams(str){
      let salt = btoa(this.$app.appName);
      const hashids = new Hashids(salt, 5) // pad to length 10
      var hex = Buffer(str).toString('hex');
      let encoded = hashids.encodeHex(hex)
      return encoded
    },
  }
}
</script>

<style lang="scss">
.dashboard-jakpreneur {
  .dashb-icon {
    position: relative;
    overflow: hidden;
    &.slashed-right {
      &::before {
        position: absolute;
        bottom: 0;
        left: -18px;
        content: '';
        height: 100%;
        width: 100%;
        border-right: 5.5px solid rgb(220, 220, 220);
        transform: skew(45deg);
      }
    }
    &.slashed-left {
      &::after {
        position: absolute;
        bottom: 0;
        left: -18px;
        content: '';
        height: 100%;
        width: 100%;
        border-right: 5.5px solid rgb(220, 220, 220);
        transform: skew(-45deg);
      }
    }

    &--gray {
      color: rgb(195, 195, 195);
    }
    &--gray-light {
      color: rgb(220, 220, 220);
    }
  }
}
#dashboard-verifikasi {
  .card {
    &--orange {
      color: var(--white);
      background: rgba(var(--brand-color), .85);
    }
  }

  .dashboard-content {
    margin-top: .8rem;

    .data-group {
      padding: .4rem 0;
      font-size: .9rem;
      .can-detail {
        color: var(--primary);
        &:hover {
          // text-decoration: underline;
          font-weight: 500;
          cursor: pointer;
        }
      }
      .total {
        font-weight: 600;
      }
    }
  }
}
</style>
