<template>
  <b-card>
    <div class="d-flex mb-3">
      <div class="flex-grow-1 font-weight-normal h4">StatistikXX</div>
      <div class="ml-auto">
        <b-dropdown 
          size="sm" 
          class="mt-n1 mb-0" 
          right no-caret 
          variant="link" 
          toggle-class="text-decoration-none"
          v-if="!$app.user.is_admin_bpk"

        >
          <template slot="text">
            <i class="fe fe-more-vertical"></i>
          </template>
          <b-dropdown-item-button @click.prevent="exportData">
            <i class="fe fe-download"></i> Export
          </b-dropdown-item-button>
        </b-dropdown>
      </div>
    </div>
    <b-row class="dashb-statistik">
      <b-col cols="3" class="stat stat--first">
        <loading
          v-if="loading"
          :loading="loading"
          :counts="1"
          width="70"
          height="11"
          type="statistik">
        </loading>
        <template v-else>
          <total-peserta :jumlah="statistik.total_peserta"></total-peserta>
        </template>
      </b-col>
      <b-col cols="9" class="stat stat--second">
        <b-row class="stat-wrap">
          <b-col cols="4">
            <loading
              v-if="loading"
              :loading="loading"
              :counts="1"
              width="70"
              height="11"
              type="statistik">
            </loading>
            <template v-else>
              <pra-pkt :jumlah="statistik.pra_pkt"></pra-pkt>
            </template>
          </b-col>
          <b-col cols="4">
            <loading
              v-if="loading"
              :loading="loading"
              :counts="1"
              width="70"
              height="11"
              type="statistik">
            </loading>
            <template v-else>
              <peserta-aktif-nonaktif :jumlah="statistik.peserta_aktif"></peserta-aktif-nonaktif>
            </template>
          </b-col>
          <b-col cols="4">
            <loading
              v-if="loading"
              :loading="loading"
              :counts="1"
              width="70"
              height="11"
              type="statistik">
            </loading>
            <template v-else>
              <peserta-aktif-nonaktif :jumlah="statistik.peserta_nonaktif" :active="false"></peserta-aktif-nonaktif>
            </template>
          </b-col>
        </b-row>
      </b-col>
    </b-row>
  </b-card>
</template>

<script>
export default {
  name: 'Statistik',
  components: {
    TotalPeserta: () => import('@/backend/components/dashboard/parts/TotalPeserta.vue'),
    PesertaAktifNonaktif: () => import('@/backend/components/dashboard/parts/PesertaAktifNonAktif.vue'),
    PraPkt: () => import('@/backend/components/dashboard/parts/PraPkt.vue'),
    Loading: () => import('@/backend/components/Loading.vue'),
  },
  data() {
    return {
      loading: false,
      statistik: null
    }
  },
  created() {
    this.fetchRealisasi()
  },
  methods: {
    async fetchRealisasi() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.dashboard.peserta_statistik`)
        )
        this.statistik = data
        this.loading = false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
    },
    async exportData() {
      window.location = this.$app.route('admin.dashboard.export_peserta_statistik')
    },
  }
}
</script>

<style lang="scss">
@mixin dshbrd {
  padding: .8rem;
  border-radius: .5rem;
}

.dashb-statistik {
  .stat {
    padding: 0 1rem .2rem .8rem;
    &--first {
      .dashboard-components {
        @include dshbrd;
        background-color: rgba(255, 117, 72, .9);

        .content-dashboard, .title {
          color: rgba($color: #fff, $alpha: 1.0);
        }
        .dashb-icon {
          color: rgba(255, 117, 72, .9);
        }
      }
    }
    &--second {
      padding: 0 1.6rem .2rem 1rem;
      .stat-wrap {
        @include dshbrd;
        background-color: rgba(237, 239, 243, .55);
      }
    }
  }
}
</style>
