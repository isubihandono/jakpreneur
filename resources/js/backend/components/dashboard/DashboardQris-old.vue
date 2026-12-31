<template>
  <div>
    <div id="dashboard-verifikasi" class="dashboard-jakpreneur">
      <b-row>
        <b-col lg="12" md="12" sm="12">
          <b-card>
            <b-row no-gutters>
              <b-col lg="4" md="4" sm="12">
                <b-button class="card--orange" variant="outline-secondary w-75 p-3 mb-1 success" @click.prevent="exportDataTransaksi">
                  <div class="d-flex justify-content-start align-content-center">
                    <div class="dashb-icon dashb-icon--orange align-self-center">
                      <fa-icon icon="user"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ seriesTotalQris.total_qris | numeral('0,0.') }}

                          <span class="title-suffix">Transaksi</span>
                        </div>
                      </div>
                      <div class="title small text-white">Keseluruhan Transaksi Qris</div>
                    </div>
                  </div>
                </b-button>
              </b-col>
              <b-col lg="4" md="4" sm="12">
                <b-button class="card--orange" variant="outline-secondary w-75 p-3 mb-1 success" @click.prevent="exportDataDaftar">
                  <div class="d-flex justify-content-start align-content-center">
                    <div class="dashb-icon dashb-icon--orange align-self-center">
                      <fa-icon icon="user"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{seriesTotalPesertaQris.total_peserta_qris | numeral('0,0.')}}
                          <span class="title-suffix">Orang</span>
                        </div>
                      </div>
                      <div class="title small text-white">
                        Peserta Terdaftar Qris
                      </div>
                    </div>
                  </div>
                </b-button>
              </b-col>
              <b-col lg="4" md="4" sm="12">
                <b-button class="card--orange" variant="outline-secondary w-75 p-3 mb-1 success" @click.prevent="exportDataBelum">
                  <div class="d-flex justify-content-start align-content-center">
                    <div class="dashb-icon dashb-icon--orange align-self-center">
                      <fa-icon icon="user"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ seriesTotalBelumQris.total_peserta_belumqris | numeral('0,0.') }}
                          <span class="title-suffix">Orang</span>
                        </div>
                      </div>
                      <div class="title small text-white">
                        Peserta Aktif Belum Menggunakan Qris
                      </div>
                    </div>
                  </div>
                </b-button>
              </b-col>

            </b-row>
          </b-card>
        </b-col>
      </b-row>

    </div>

    <b-card>
      <b-col lg="12" md="6" sm="12">
        <b-card>
          <top5-merchant route-url="admin.dashboard.statistik_top5_merchant"></top5-merchant>
        </b-card>
      </b-col>
    </b-card>


    <b-card>
      <b-col lg="12" md="6" sm="12">
        <b-card>
          <top5-transaksi route-url="admin.dashboard.statistik_top5_transaksi"></top5-transaksi>
        </b-card>
      </b-col>
    </b-card>

    <b-card>
      <b-col lg="12" md="6" sm="12">
        <b-card>
          <top5-event></top5-event>
        </b-card>
      </b-col>
    </b-card>
    <!-- bug fix -->
    <b-card>
      <b-col lg="12" md="6" sm="12">
        <b-card>
          <event-qris></event-qris>
        </b-card>
      </b-col>
    </b-card>

    <b-card>
      <b-col cols="12" lg="12" sm="12" class="text-center">
        <div class="mt-6 mb-6">
          <h6 class="text-left"><i class="fe fe-grid"></i>Jumlah Qris Sudin</h6>
          <jumlah-qris-sudin
          route-url="admin.dashboard.jumlah-qris-sudin"
          ></jumlah-qris-sudin>
        </div>
      </b-col>
    </b-card>

    <b-card>
      <b-col cols="12" lg="12" sm="12" class="text-center">
        <div class="mt-6 mb-6">
          <h6 class="text-left">
            <i class="fe fe-grid"></i>Jumlah Transaksi QRIS
          </h6>
          <transaksi-qris-event
          route-url="admin.dashboard.transaksi-qris-event"
          ></transaksi-qris-event>
        </div>
      </b-col>
    </b-card>

    <b-card>
      <template slot="header">
        <h3 class="card-title">List Peserta QRIS</h3>
        <div class="card-options"></div>
      </template>
      <b-datatables
      ref="datasource"
      @context-changed="onContextChanged"
      :args-route="args"
      search-route="admin.dashboard.list_statistik_total_peserta_qris"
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
        <template v-if="row.item.id && row.item.verifikasi == 1">
          <b-badge pill variant="success">Terverifikasi</b-badge>
        </template>
        <template v-else-if="row.item.id && row.item.verifikasi == 2">
          <b-badge pill variant="danger">Ditolak</b-badge>
        </template>
        <template v-else-if="row.item.id && row.item.verifikasi == null">
          <b-badge pill variant="secondary">Belum Diverifikasi</b-badge>
        </template>
        <template v-else-if="row.item.id == null">
          <b-badge pill variant="warning">Belum Punya Usaha</b-badge>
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
      >Belum Ada Rekomendasi</b-badge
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
  name: 'DashboardQris',
  components: {
    TransaksiSudin: () =>
    import('@/backend/components/dashboard/parts/qris/TransaksiSudin'),
    TransaksiGrafik: () =>
    import('@/backend/components/dashboard/parts/qris/TransaksiGrafik'),
    TransaksiEvent: () =>
    import('@/backend/components/dashboard/parts/qris/TransaksiEvent'),
    Sudin: () => import('@/backend/components/dashboard/parts/qris/Sudin'),
    SudinGrafik: () =>
    import('@/backend/components/dashboard/parts/qris/SudinGrafik'),
    JumlahQrisSudin: () =>
    import('@/backend/components/dashboard/parts/qris/JumlahSudinQris'),
    TransaksiQrisEvent: () =>
    import('@/backend/components/dashboard/parts/qris/TransaksiQrisEvent'),
    Top5Merchant: () =>
    import('@/backend/components/dashboard/parts/qris/Top5Merchant'),
    Top5Transaksi: () =>
    import('@/backend/components/dashboard/parts/qris/Top5Transaksi'),
    Top5Event: () =>
    import('@/backend/components/dashboard/parts/qris/Top5Event'),
    EventQris: () =>
    import('@/backend/components/dashboard/parts/qris/EventQris')
  },
  mixins: [table],
  data() {
    return {
      loading: false,
      seriesTotalPesertaQris: [],
      seriesTotalQris: [],
      seriesTotalBelumQris: [],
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
        label: 'Nama Lengkap',
        sortable: false,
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
        sortable: true,
        class: ''
      },
      // {
      //   key: 'kecamatan',
      //   label: 'Kecamatan',
      //   sortable: true,
      //   class: ''
      // }
      ]
    }
  },

  created() {
    this.totalPesertaQris()
    this.totalQris()
    this.totalBelumQris()
  },

  methods: {
    async FilterStatus(message) {
      this.args = { status: message }
      this.onContextChanged()
    },

    async totalQris() {
      this.loading = true
      this.$http
      .get(route('admin.dashboard.statistik_total_qris'))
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
      .get(route('admin.dashboard.statistik_total_peserta_qris'))
      .then(data => {
        this.seriesTotalPesertaQris = data.data
      })
      .catch(error => {
        this.$app.error(error)
      })
      .finally(() => (this.loading = false))
    },

    async totalBelumQris() {
      this.loading = true
      this.$http
      .get(route('admin.dashboard.statistik_total_belum_qris'))
      .then(data => {
        this.seriesTotalBelumQris = data.data
      })
      .catch(error => {
        this.$app.error(error)
      })
      .finally(() => (this.loading = false))
    },

     async exportDataTransaksi() {
       window.location = this.$app.route('admin.dashboard.export_total_qris')
     },
     async exportDataDaftar() {
       window.location = this.$app.route('admin.dashboard.export_total_peserta_qris')
     },
     async exportDataBelum() {
       window.location = this.$app.route('admin.dashboard.export_total_belum_qris')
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
