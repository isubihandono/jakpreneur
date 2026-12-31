<template>
  <div>
    <div id="dashboard-klasterisasi" class="dashboard-jakpreneur">
      <b-row>
        <b-col lg="4" sm="12">
          <b-card class="data-group bg-gradient-success card-img-holder text-white" @click="FilterStatus('mapan')">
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
              <h4 class="font-weight-normal mb-3">Total Peserta Mapan</h4>
              <h1>
                <fa-icon icon="user-check" class="float-right"></fa-icon>
              </h1>
              <h2 class="mb-5">{{ statistikData.mapan | numeral('0,0.') }} Orang</h2>
              <h6 class="card-text">Data peserta yang sudah di identifikasi sebagai mapan</h6>
            </div>
          </b-card>
        </b-col>


        <b-col lg="4" sm="12">
          <b-card class="data-group bg-gradient-danger card-img-holder text-white" @click="FilterStatus('menengah')">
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
              <h4 class="font-weight-normal mb-3">Total Peserta Menengah</h4>
              <h1>
                <fa-icon icon="user-times" class="float-right"></fa-icon>
              </h1>
              <h2 class="mb-5">{{ statistikData.menengah | numeral('0,0.') }} Orang</h2>
              <h6 class="card-text">Data peserta yang sudah di identifikasi sebagai Menengah</h6>
            </div>
          </b-card>
        </b-col>


        <b-col lg="4" sm="12">
          <b-card class="data-group bg-gradient-primary card-img-holder text-white" @click="FilterStatus('pemula')">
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
              <h4 class="font-weight-normal mb-3">Total Peserta Pemula</h4>
              <h1>
                <fa-icon icon="user-times" class="float-right"></fa-icon>
              </h1>
              <h2 class="mb-5">{{ statistikData.pemula | numeral('0,0.') }} Orang</h2>
              <h6 class="card-text">Data peserta yang sudah di identifikasi sebagai Pemula</h6>
            </div>
          </b-card>
        </b-col>




      </b-row>


    </div>



    <b-card>
      <template slot="header">
        <h3 class="card-title">List Peserta Klasterisasi</h3>
        <div class="card-options"></div>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        :args-route="args"
        search-route="admin.dashboard.list-klasterisasi"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
      >
        <b-table
          ref="datatable"
          striped
          bordered
          show-empty
          responsive
          no-local-sorting
          :stacked="stacked"
          @context-changed="onContextChanged"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          :export-data="true"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="status" slot-scope="row">
            <template v-if="row.item.is_cetak_bast == 1">
              <b-badge pill variant="success"> Termonitoring</b-badge>
            </template>
            <template v-else-if="row.item.id && row.item.verifikasi == 2">
              <b-badge pill variant="danger">Ditolak</b-badge>
            </template>
            <template v-else-if="row.item.id && row.item.verifikasi == null">
              <b-badge pill variant="secondary">Belum Diverifikasi</b-badge>
            </template>
            <template v-else-if="row.item.is_cetak_bast == 0">
              <b-badge pill variant="warning">Belum Termonitoring</b-badge>
            </template>
          </template>
          <template slot="peserta" slot-scope="row">
            <template v-if="row.item.peserta">
              <div class="small font-weight-bold">
                {{ row.item.peserta.nama }}
              </div>
              <div class="small">
                {{ row.item.peserta.nik }}
              </div>
            </template>
          </template>
          <template slot="created_at" slot-scope="row">
            <div class="small">
              {{ row.value }}
            </div>
          </template>

          <template slot="kategori_pelatihan" slot-scope="row">
            <div class="small" v-if="row.item.rekomendasi">
              <ol>
                <li
                  v-for="(rekomendasi, index) in row.item.rekomendasi"
                  :key="index"
                >
                  {{ rekomendasi.kategori_pelatihan }} -
                  {{ rekomendasi.nama_pelatihan }}
                </li>
              </ol>
            </div>
            <b-badge v-else pill variant="secondary"
              >Belum Termonitoring</b-badge
            >
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'DashboardMonitoringWuib',
  components: {
    Sudin: () => import('@/backend/components/dashboard/parts/wuib/Allskpd')
  },
  mixins: [table],
  data() {
    return {
      loading: false,
      statistikData: {
        total_peserta: 0,
        peserta_sudah_punya_usaha: 0,
        peserta_tidak_punya_usaha: 0,
        peserta_terverifikasi: 0,
        peserta_belum_verifikasi: 0,
        sudah_rekomendasi: 0,
        belum_rekomendasi: 0
      },
      statistikData2: [],
      args: {},
      fields: [
        // { key: 'actions', label: 'Act', class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true,
          class: ''
        },

        {
          key: 'nama',
          label: 'Nama',
          sortable: false,
          class: ''
        },
        {
          key: 'alamat',
          label: 'Alamat',
          sortable: true,
          class: ''
        },
        {
          key: 'email',
          label: 'Email',
          sortable: true,
          class: ''
        },
        {
          key: 'ponsel',
          label: 'Ponsel',
          sortable: false,
          class: 'text-center'
        }
      ]
    }
  },
  created() {
    this.fetchDataStatistik()
    this.fetchDataStatistik2()
  },
  methods: {
    async fetchDataStatistik() {
      this.loading = true
      this.$http
        .get(route('admin.dashboard.statistik-klasterisasi'))
        .then(data => {
          this.statistikData = data.data
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => (this.loading = false))
    },

    async fetchDataStatistik2() {
      this.loading = true
      this.$http
        .get(route('admin.dashboard.statistik-klasterisasi2'))
        .then(data => {
          this.statistikData2 = data.data
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => (this.loading = false))
    },

    async FilterStatus(message) {

      this.args = { status: message }
      this.onContextChanged()
    },

    async exportData() {
      window.location = this.$app.route(
        'admin.dashboard.export-klasterisasi'
      )
    },

    async onRiwayatDetail(id, detail, profil) {
      this.$router.push({
        name: 'detail_profil_usaha',
        params: {
          id: id,
          detail: detail
        }
      })
    }
  }
}
</script>

<style lang="scss">
.dashboard-jakpreneur {
  .bg-gradient-success{
      background: linear-gradient(to right, #84d9d2, #07cdae) !important;    }
  .bg-gradient-danger{
      background: linear-gradient(to right, #ffbf96, #fe7096) !important;
    }
    .bg-gradient-primary{
      background: linear-gradient(to right, #96b7ff, #7970fe) !important;
    }

    .data-group {
      &:hover {
          // text-decoration: underline;
          font-weight: 500;
          cursor: pointer;
          background: #141616;
          padding: 5px;
        }
      padding: 0.4rem 0;
      font-size: 0.9rem;
      .can-detail {
        color: var(--primary);

      }
      .total {
        font-weight: 600;
      }
    }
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
#dashboard-klasterisasi {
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
</style>
