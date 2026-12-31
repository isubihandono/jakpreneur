<template>
  <div>
    <div id="dashboard-verifikasi" class="dashboard-jakpreneur">
      <b-row>
        <b-col lg="3" md="3" sm="12">
          <b-card class="card--orange" @click="FilterStatus('all')">
            <div
              class="
                d-flex
                justify-content-start
                align-content-center align-items-center
              "
            >
              <div
                :class="`dashb-icon dashb-icon--orange`"
                @click="FilterStatus('all')"
              >
                <fa-icon icon="user"></fa-icon>
              </div>

              <div class="pl-3 align-self-center flex-grow-1">
                <div class="content-dashboard">
                  <div class="total-peserta mb-0">
                    {{ statistikData.total_peserta }}
                    <span class="title-suffix">Orang</span>
                  </div>
                </div>

                <div class="title small text-white">Jumlah Peserta</div>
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
                <b-button
                  variant="outline-secondary w-75 p-3 mb-1 success"
                  @click="FilterStatus('satu')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon text-info">
                      <fa-icon icon="store-alt"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData.peserta_sudah_punya_usaha }}
                          <span class="title-suffix">Punya Usaha</span>
                        </div>
                      </div>
                      <div class="title small">Total</div>
                    </div>
                  </div>
                </b-button>
              </b-col>
              <b-col lg="4" md="4" sm="6">
                <b-button
                  variant="outline-secondary w-75 p-3 mb-1 success"
                  @click="FilterStatus('dua')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon dashb-icon--gray">
                      <fa-icon icon="check"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData.peserta_terverifikasi }}
                          <span class="title-suffix">Punya Usaha</span>
                        </div>
                      </div>
                      <div class="title small">Sudah Terverifikasi</div>
                    </div>
                  </div>
                </b-button>
              </b-col>
              <b-col lg="4" md="4" sm="6">
                <b-button
                  variant="outline-secondary w-75 p-3 mb-1 success"
                  @click="FilterStatus('tiga')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon dashb-icon--gray">
                      <fa-icon icon="times"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData.peserta_belum_verifikasi }}
                          <span class="title-suffix">Punya Usaha</span>
                        </div>
                      </div>
                      <div class="title small">Belum Terverifikasi</div>
                    </div>
                  </div>
                </b-button>
              </b-col>
            </b-row>
            <hr />
            <b-row no-gutters class="mt-5">
              <b-col lg="4" md="4" sm="6">
                <b-button
                  variant="outline-secondary w-75 p-3 mb-1 success"
                  @click="FilterStatus('empat')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon dashb-icon--gray">
                      <fa-icon icon="store-alt"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData.peserta_tidak_punya_usaha }}
                          <span class="title-suffix">Tidak Punya Usaha</span>
                        </div>
                      </div>
                      <div class="title small">Total</div>
                    </div>
                  </div>
                </b-button>
              </b-col>
              <b-col lg="4" md="4" sm="6">
                <b-button
                  variant="outline-secondary w-75 p-3 mb-1 success"
                  @click="FilterStatus('lima')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon dashb-icon--gray">
                      <fa-icon icon="check"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData.sudah_rekomendasi }}
                          <span class="title-suffix">Sudah direkomendasi</span>
                        </div>
                      </div>
                      <div class="title small">&nbsp;</div>
                    </div>
                  </div>
                </b-button>
              </b-col>
              <b-col lg="4" md="4" sm="6">
                <b-button
                  variant="outline-secondary w-75 p-3 mb-1 success"
                  @click="FilterStatus('enam')"
                >
                  <div
                    class="d-flex justify-content-start align-content-center"
                  >
                    <div class="dashb-icon dashb-icon--gray">
                      <fa-icon icon="times"></fa-icon>
                    </div>
                    <div class="pl-3 align-self-center flex-grow-1">
                      <div class="content-dashboard">
                        <div class="total-peserta mb-0">
                          {{ statistikData.belum_rekomendasi }}
                          <span class="title-suffix">Belum direkomendasi</span>
                        </div>
                      </div>
                      <div class="title small">&nbsp;</div>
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
      <template slot="header">
        <h3 class="card-title">List Peserta Reaktivasi</h3>
        <div class="card-options"></div>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        :args-route="args"
        search-route="admin.dashboard.list-reaktivasi"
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
          sort-by="user_id"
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
          <template slot="actions" slot-scope="row">
            <template v-if="row.item.id">

              <a
                :href="urlDownload(row.item)"
                target="_blank"
                class="btn btn-sm btn-success mr-1"
                title="Download PDF"
              >
                <i class="fe fe-file"></i>
              </a>
            </template>
            <small v-else>

              <a
                :href="urlDownloadProfil(row.item)"
                target="_blank"
                class="btn btn-sm btn-success mr-1"
                title="Download PDF"
              >
                <i class="fe fe-file"></i>
              </a>
            </small>

            <b-button
              size="sm"
              variant="info"
              @click="onRiwayatDetail(row.item.id, row.item.user_id)"
            >
              <i class="fe fe-eye"></i>
            </b-button>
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
  name: 'DashboardReaktivasi',
  components: {},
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
      args: {},
      fields: [
        { key: 'actions', label: 'Act', class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true,
          class: ''
        },
        {
          key: 'nama_peserta',
          label: 'Nama Peserta',
          sortable: false,
          class: ''
        },
        {
          key: 'nomor_whatsapp',
          label: 'Ponsel',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'email',
          label: 'Email',
          sortable: false,
          class: ''
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kategori_pelatihan',
          label: 'Rekomendasi Peserta',
          class: 'text-left',
          sortable: true
        }
      ]
    }
  },
  created() {
    this.fetchDataStatistik()
  },
  methods: {
    async fetchDataStatistik() {
      this.loading = true
      this.$http
        .get(route('admin.dashboard.statistik-reaktivasi'))
        .then(data => {
          this.statistikData = data.data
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
      window.location = this.$app.route('admin.dashboard.export-reaktivasi')
    },
    urlDownload(row) {
      return `${this.$app.frontend}/download/rekomendasi-peserta/${row.user_id}`
    },
    urlDownloadProfil(row) {
      return `${this.$app.frontend}/download/profil-peserta/${row.user_id}`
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
