<template>
  <div id="dashboard-verifikasi" class="dashboard-jakpreneur">
    <b-row>
      <!-- <b-col lg="12" md="12" sm="12">
        <b-card class="card--orange">
          <div
            class="d-flex justify-content-start align-content-center align-items-center"
          >
            <div class="dashb-icon dashb-icon--orange align-self-center">
              <fa-icon icon="user"></fa-icon>
            </div>
            <div class="pl-3 align-self-center flex-grow-1">
              <div class="content-dashboard">
                <div class="total-peserta mb-0">
                  {{ seriesTotalQris.total_qris | numeral('0,0.') }}

                  <span class="title-suffix">WUIB</span>
                </div>
              </div>
              <div class="title small text-white">Total Keseluruhan </div>
            </div>
          </div>
        </b-card>
      </b-col> -->
      <b-col lg="12" md="12" sm="12">
       
      </b-col>



      <b-col lg="12" md="12" sm="12">
        <b-card><sudin></sudin></b-card>
      </b-col>
     
     
      <b-col lg="12" md="12" sm="12">
        <b-card><transaksi-bazar></transaksi-bazar></b-card>
      </b-col>
      
      
    </b-row>
  </div>
</template>

<script>
import Hashids from 'hashids'

export default {
  name: 'DashboardMonitoring',
  components: {
    
    
    TransaksiBazar: () =>
    import('@/backend/components/dashboard/parts/wuib/TransaksiBazar'),
   
    Sudin: () => import('@/backend/components/dashboard/parts/wuib/Sudin')
   
  },
  data() {
    return {
      loading: false,
      seriesTotalpesertaQris: [],
      seriesTotalQris: []
    }
  },
  created() {
    this.totalPesertaQris()
    this.totalQris()
  },
  methods: {
    async totalQris() {
      this.loading = true
      this.$http
        .get(route('admin.dashboard.statistik_total_wuib'))
        .then(data => {
          this.seriesTotalQris = data.data
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => (this.loading = false))
    },
    async totalPesertaQris() {
      this.loading = true
      this.$http
        .get(route('admin.dashboard.statistik_total_peserta_wuib'))
        .then(data => {
          this.seriesTotalPesertaQris = data.data
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => (this.loading = false))
    }
    // async showDetail(param) {
    //   const params = this.encryptParams(JSON.stringify(param))
    //   this.$router.push({
    //     name: 'peserta_duplicate_detail',
    //     params: { args: params }
    //   })
    // },
    // async exportData() {
    //   window.location = this.$app.route(
    //     'admin.dashboard.export_peserta_profil_usaha'
    //   )
    // },
    // encryptParams(str) {
    //   let salt = btoa(this.$app.appName)
    //   const hashids = new Hashids(salt, 5) // pad to length 10
    //   var hex = Buffer(str).toString('hex')
    //   let encoded = hashids.encodeHex(hex)
    //   return encoded
    // }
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
      background: rgba(var(--brand-color), 0.85);
    }
  }

  .dashboard-content {
    margin-top: 0.8rem;

    .data-group {
      padding: 0.4rem 0;
      font-size: 0.9rem;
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

.dhsbrd-klasifikasi {
  .fasilitas-title {
    padding: 0.15rem 0;
    margin-bottom: 1.4rem;
    font-size: 0.85rem;
    color: var(--secondary);
  }
  &--item {
    position: relative;
    z-index: 1;
    overflow: hidden; /*if you want to crop the image*/
    padding: 0.8rem 0.9rem;
    margin-top: 0.9rem;
    border-radius: 10px;

    $colors: (
      'cls-1': #36d1dc,
      'cls-2': #00b09b,
      'cls-3': #f7b733,
      'cls-4': #777e87
    );
    @each $order, $color in $colors {
      &.#{$order} {
        background-color: $color;
      }
    }

    .title {
      font-size: 0.85rem;
      margin-bottom: 0.2rem;
      font-weight: lighter;
    }
    .value {
      font-size: 1.5rem;
      font-weight: 500;
    }
    .title,
    .value {
      color: rgb(255, 255, 255);
    }
    &::before {
      content: url('/assets/jakpreneur/bg-flow.png');
      z-index: -1;
      position: absolute;
      left: 13.5%;
      top: -187px;
      opacity: 0.3;
      transform: scale(0.3);
    }
  }
}
</style>
