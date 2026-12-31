<template>
  <div>
    <div id="dashboard-verifikasi" class="dashboard-jakpreneur">
      <b-card>
        <b-col sm="12" md="12" lg="12">
          <b-row no-gutters>

            <b-col lg="6" md="6" sm="12" v-if="$app.user.is_super_admin">
              <!-- Filter Start -->
              <div class="d-flex align-items-center">
                <div class="mr-3">
                  Filter SKPD :
                </div>
                <b-form-select
                v-model="filtersSkpd"
                :options="filtersOptSkpd"
                value-field="skpd"
                class="w-50"
                text-field="text"
                ></b-form-select>
              </div>
            </b-col>

            <b-col lg="6" md="6" sm="12" v-if="$app.user.is_admin_skpd && $app.user.profil.skpd.id_induk == '0' || $app.user.is_super_admin">
              <div class="d-flex align-items-center">
                <div class="mr-3">
                  Filter SUDIN :
                </div>
                <b-form-select
                v-model="filtersSudin"
                :options="filtersOptSudin"
                value-field="kode"
                class="w-55"
                text-field="nama"
                ></b-form-select>
              </div>
            </b-col>

          </b-row>
        </b-col>
      </b-card>


      <b-row>
        <b-col lg="3" class="d-flex align-items-stretch">
          <b-card bg-variant="info" class="card2">
            <ve-loading
            :active="loading"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
            ></ve-loading>
            <b-card-header class="h7 text-center"
            > Jumlah Kuota Peserta WUIB</b-card-header
            >
            <b-card-body class="text-center">
              <span class="text-nowrap font-weight-bold h3 text-margin">{{
                statistikData.kuota_peserta | numeral('0,0.')
              }}</span>
              <br />
              <span class="text-nowrap font-weight-bold h3 text-center"
              >Kuota</span
              >
            </b-card-body>
          </b-card>
        </b-col>
        <b-col lg="9" md="9" sm="12">
          <b-card>
            <b-row no-gutters>
              <b-col lg="3" md="3" sm="6">
                <b-button
                variant="outline-primary w-75 p-3 mb-1 success"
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
                      {{ statistikData.tervalidasi_pedamping }}
                    </div>
                  </div>
                  <div class="title small">Tervalidasi Pedamping</div>
                </div>
              </div>
            </b-button>
          </b-col>
          <b-col lg="3" md="3" sm="6">
            <b-button
            variant="outline-primary w-75 p-3 mb-1 success"
            @click="FilterStatus('dua')"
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
                  {{ statistikData.tervalidasi_kasatpel }}
                </div>
              </div>
              <div class="title small">Tervalidasi Kasatpel</div>
            </div>
          </div>
        </b-button>
      </b-col>
      <b-col lg="3" md="3" sm="6">
        <b-button
        variant="outline-primary w-75 p-3 mb-1 success"
        @click="FilterStatus('tiga')"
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
              {{ statistikData.peserta_absensi }}
            </div>
          </div>
          <div class="title small">Mengikuti Pelatihan</div>
        </div>
      </div>
    </b-button>
  </b-col>

  <b-col lg="3" md="3" sm="6">
    <b-button
    variant="outline-primary w-75 p-3 mb-1 success"
    @click="FilterStatus('empat')"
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
          {{ statistikData.peserta_bantuan }}
        </div>
      </div>
      <div class="title small">Penerima Bantuan</div>
    </div>
  </div>
</b-button>
</b-col>
</b-row>
<hr />
<!-- <b-row no-gutters class="mt-5">


  <b-col lg="3" md="3" sm="6">
    <b-button
    variant="outline-primary w-75 p-3 mb-1 success"
    @click="FilterStatus('empat')"
    >
    <div
    class="d-flex justify-content-start align-content-center"
    >
    <div class="dashb-icon dashb-icon--gray">
      <fa-icon icon="check"></fa-icon>
    </div>
    <div class="pl-3 align-self-center flex-grow-1">
      <b-card-header class="text-center small"> Penerima Bantuan</b-card-header>

      <div class="content-dashboard">
        <div class="total-peserta mb-0">
          {{ statistikData.peserta_bantuan }}

        </div>
      </div>
      <div class="title small">&nbsp;</div>
    </div>
  </div>
</b-button>
</b-col>
</b-row> -->
</b-card>
</b-col>
</b-row>
<!-- Head Monitoring WUIB -->

<!-- End Head Monitoring WUIB -->

<!-- Pelatihan wuib Monitoring-->
<b-row>
  <b-col lg="3" class="d-flex align-items-stretch">
    <b-card bg-variant="success" class="card2">
      <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
      ></ve-loading>
      <b-card-header class="h7 text-center"
      >Jumlah Monitoring WUIB</b-card-header
      >
      <b-card-body class="text-center">
        <span class="text-nowrap font-weight-bold h3 text-margin"
        >{{ statistikData2.jml_peserta_monitoring | numeral('0,0.') }}
      </span>
      <br />
      <span class="text-nowrap font-weight-bold h3 text-center"
      >Peserta</span
      >
    </b-card-body>
  </b-card>
</b-col>

<b-col lg="9" md="9" sm="12">
  <b-card>
    <b-row no-gutters>
      <b-col lg="3" md="3" sm="6">
        <b-button
        variant="outline-success w-75 p-3 mb-1 success"
        @click="FilterStatus('lima')"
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
              {{ statistikData2.after_monitoring }}
            </div>
          </div>
          <div class="title small">Peserta Termonitoring</div>
        </div>
      </div>
    </b-button>
  </b-col>
  <b-col lg="3" md="3" sm="6">
    <b-button
    variant="outline-success w-75 p-3 mb-1 success"
    @click="FilterStatus('enam')"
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
          {{ statistikData2.before_monitoring }}
        </div>
      </div>
      <div class="title small">Belum termonitoring</div>
    </div>
  </div>
</b-button>
</b-col>
<b-col lg="3" md="3" sm="6">
  <b-button
  variant="outline-success w-75 p-3 mb-1 success"
  @click="FilterStatus('tujuh')"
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
        {{ statistikData2.barang_tersedia }}
      </div>
    </div>
    <div class="title small">Barang tersedia</div>
  </div>
</div>
</b-button>
</b-col>
<b-col lg="3" md="3" sm="6">
  <b-button
  variant="outline-success w-75 p-3 mb-1 success"
  @click="FilterStatus('delapan')"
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
        {{ statistikData2.barang_tidak_tersedia }}
      </div>
    </div>
    <div class="title small">Barang tidak tersedia</div>
  </div>
</div>
</b-button>
</b-col>
</b-row>
<hr />
</b-card>
</b-col>
</b-row>
</div>


<b-card>
  <template slot="header">
    <h3 class="card-title">List Peserta Wuib</h3>
    <div class="card-options"></div>
  </template>
  <b-datatables
  ref="datasource"
  @context-changed="onContextChanged"
  :args-route="{
    status: status,
    skpd: filtersSkpd,
    sudin : filtersSudin
  }"
  search-route="admin.dashboard.list-monitoring-wuib"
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
  <template slot="kecamatan_name" slot-scope="row">
    <div class="small" v-if="row.item.kecamatan_name">
      <template v-for="kecamatan in row.item.kecamatan_name">
      {{ kecamatan.nama }}
      </template>
    </div>
  </template>

  <template slot="kategori_pelatihan" slot-scope="row">
    <div class="small" v-if="row.item.rekomendasi">
      <ol>
        <li
        v-for="(rekomendasi, index) in row.item.rekomendasi" :key="index"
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
  // components: {
    //   Sudin: () => import('@/backend/components/dashboard/parts/wuib/Allskpd')
    // },
    mixins: [table],
    data() {
      return {
        filtersSkpd : 'all',
        filtersSudin : null,
        status : null,
        filtersOptSudin: [],
        filtersOptSkpd: [
        { skpd : 'all', text: "Semua"},
        { skpd : '20301000', text: "DINAS KETAHANAN PANGAN, KELAUTAN DAN PERTANIAN"},
        { skpd : '20101000', text: "DINAS TENAGA KERJA, TRANSMIGRASI, DAN ENERGI" },
        { skpd : '21101000', text: "DINAS PERINDUSTRIAN, PERDAGANGAN, KOPERASI, USAHA KECIL DAN MENENGAH" },
        { skpd : '30204000', text: "DINAS PARIWISATA DAN EKONOMI KREATIF" },
        { skpd : '10601000', text: "DINAS SOSIAL" },
        { skpd : '20201000', text: "DINAS PEMBERDAYAAN PERLINDUNGAN ANAK DAN PENGENDALIAN PENDUDUK" }
        ],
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
          label: 'Nama Peserta',
          sortable: false,
          class: ''
        },
        {
          key: 'skpd',
          label: 'SKPD',
          sortable: true,
          class: ''
        },
        {
          key: 'alamat',
          label: 'Alamat',
          sortable: true,
          class: ''
        },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
          sortable: true,
          class: ''
        },
        {
          key: 'kabupaten',
          label: 'Kota',
          sortable: true,
          class: ''
        },
        {
          key: 'ponsel',
          label: 'Ponsel',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'kasatpel',
          label: 'kasatpel',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'pendamping',
          label: 'pendamping',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'kecamatan_name',
          label: 'kec Binaan',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'nama_pelatihan',
          label: 'Nama Pelatihan',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'tgl_mulai_pelatihan',
          label: 'Tanggal Pelatihan',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'penyelenggara_pelatihan',
          label: 'Penyelenggara Pelatihan',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'nama_barang',
          label: 'Alat diterima',
          sortable: false,
          class: 'text-center'
        },
        // {
          //   key: 'email',
          //   label: 'Email',
          //   sortable: false,
          //   class: ''
          // },
          {
            key: 'nomor_bast',
            label: 'No BAST',
            class: 'text-center',
            sortable: true
          },
          {
            key: 'tgl_bast',
            label: 'Tgl BAST',
            class: 'text-center',
            sortable: true
          },
          {
            key: 'nominal',
            label: 'Nominal',
            class: 'text-center',
            sortable: true
          },

          {
            key: 'status',
            label: 'Status',
            class: 'text-left',
            sortable: true
          }
          ]
        }
      },

      watch : {
        filtersSkpd: {
          handler(data){
            this.onFiltersSkpd(data);
            this.fetchDataStatistik(true)
            this.fetchDataStatistik2(true)
          }
        },
        filtersSudin: {
          handler(data){
            this.onFiltersSudin(data);
            this.fetchDataStatistik(true)
            this.fetchDataStatistik2(true)
          }
        }
      },

      created() {
        this.fetchDataStatistik()
        this.fetchDataStatistik2()
        this.onFiltersSkpd()
      },

      methods: {
        onFiltersSkpd(data){
          if (this.$app.user.is_admin_skpd) {
            var skpd = this.$app.user.profil.kode_skpd
          }else{
            var skpd = this.filtersSkpd
          }
          // this.loading = true
          this.$http
          .get(route('admin.dashboard.filter-sudin', {skpd : skpd}))
          .then(data => {
            this.filtersOptSudin = data.data
          })
          .catch(error => {
            this.$app.error(error)
          })
          .finally(() => (this.loading = false))
          // this.onContextChanged()
        },

        onFiltersSudin(data){
          this.filtersSudin = data
        },

        async fetchDataStatistik() {
          this.loading = true
          this.$http
          .get(route('admin.dashboard.statistik-monitoring-wuib', {
            skpd : this.filtersSkpd ? this.filtersSkpd : '',
            sudin : this.filtersSudin ? this.filtersSudin : '',
          }))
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
          .get(route('admin.dashboard.statistik-monitoring-wuib2', {
            skpd : this.filtersSkpd ? this.filtersSkpd : '',
            sudin : this.filtersSudin ? this.filtersSudin : '',
          }))
          .then(data => {
            this.statistikData2 = data.data
          })
          .catch(error => {
            this.$app.error(error)
          })
          .finally(() => (this.loading = false))
        },


        // async filterSudin() {

          // },

          async FilterStatus(message) {
            this.status = message
            this.onContextChanged()
          },

          async exportData() {
            window.location = this.$app.route(
            'admin.dashboard.export-monitoring-wuib'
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
