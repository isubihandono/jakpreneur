<template>
  <div>
    <info-kurasi :id="kurasi" @kurasi="setKurasiId"></info-kurasi>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>

    <b-card>
      <b-tabs content-class="border-0" active-tab-class="p-0 mt-4">
        <b-tab title="Peserta" lazy active>
          <b-card>
            <template slot="header">
              <h3 class="card-title">Daftar Peserta Kurasi</h3>
              <div class="card-options">
                <b-button
                  @click="showModal = !showModal"
                  v-if="$app.user.can('Manage Kurasi Pendamping')"
                  variant="success"
                  class="btn-pill mr-1"
                  size="sm"
                  v-b-tooltip.hover
                  title="Tambah Peserta"
                >
                  <i class="fe fe-plus-circle"></i>
                </b-button>
                <b-button
                  size="sm"
                  variant="success"
                  class="btn-pill"
                  v-b-tooltip.hover
                  title="Refresh Data"
                  @click.stop="onContextChanged"
                >
                  <i class="fe fe-refresh-cw"></i>
                  
                </b-button>
                <b-col lg="2" md="2" sm="2">
        <template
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
        <!-- <b-button @click.prevent="exportDataKurasi()">
           <small>Export</small>
        </b-button> -->
      </template>
    </b-col>
              </div>
            </template>
            <b-datatables
              ref="datasource"
              @context-changed="onContextChanged"
              search-route="admin.peserta-kurasi.search"
              :args-route="{
                kurasi,
              }"
              :length-change="true"
              :paging="true"
              :infos="true"
              :search="true"
              :export-data="true"
              :selected.sync="selected"
              :sort-by="order.column"
              :sort-desc="order.selected"
            >
              <slot>
                <div class="d-flex flex-row-reverse align-items-center mt-n6 mb-2">
                  <div class="p-2">
                    <b-form-select v-model="order.selected" :options="order.options"></b-form-select>
                  </div>
                  <div class="p-2">
                    Urutkan Berdasarkan
                  </div>
                </div>
              </slot>
              <b-table
                ref="datatable"
                striped
                bordered
                show-empty
                responsive
                no-local-sorting
                :empty-text="$t('labels.datatables.no_results')"
                :empty-filtered-text="$t('labels.datatables.no_matched_results')"
                :fields="fields"
                :items="dataLoadProvider"
                sort-by="peserta_kurasi.created_at"
                :sort-desc="true"
                v-model="showedItems"
              >
                <template slot="HEAD_checkbox" slot-scope>
                  <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
                </template>
                <template slot="checkbox" slot-scope="row">
                  <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
                </template>
                <template slot="nomor" slot-scope="row">
                  <span>{{ getRowNumber(row.index) }}</span>
                </template>
                <template slot="status_produk" slot-scope="row">
                  <template v-if="row.item.status_produk_kurasi == 0">
                    <b-badge variant="info">Produk Baru</b-badge>
                  </template>
                  <template v-if="row.item.status_produk_kurasi == 1">
                    <b-badge variant="info">Produk Validasi Kasatpel Kecamatan</b-badge>
                  </template>
                  <template v-if="row.item.status_produk_kurasi == 3">
                    <b-badge variant="info">Produk Validasi Kasatpel Dinas</b-badge>
                  </template>
                  <template v-if="row.item.status_produk_kurasi == 5">
                    <b-badge variant="info">Produk Selesai Kurasi</b-badge>
                  </template>
                  <template v-if="row.item.status_produk_kurasi == 7">
                    <b-badge variant="info">Produk Validasi Sudin</b-badge>
                  </template>
                </template>
                <template slot="kategori" slot-scope="row">
                  <b-list-group>
                  <template v-for="(kat, key) in row.item.kategori_name">
                    <b-list-group-item style="border: transparent;" :key="key">
                      <h5 :key="key">
                        
                          <b-badge variant="info">{{ kat.nama }}</b-badge>
                      </h5>
                    </b-list-group-item>
                  </template>
                </b-list-group>
                </template>
                <template slot="actions" slot-scope="row">
                  <b-button
                    size="sm"
                    variant="info"
                    @click="showDetailPeserta(row.item)"
                    v-b-tooltip.hover
                    title="Lihat Peserta"
                    class="mr-1"
                  >
                    <i class="fe fe-box"></i>
                  </b-button>
                  <b-button
                    size="sm"
                    variant="info"
                    @click="showPembinaanPeserta(row.item.peserta_id)"
                    v-b-tooltip.hover
                    title="Lihat Riwayat Pembinaan"
                    class="mr-1"
                  >
                  <i class="fe fe-eye"></i>
                  </b-button>
                </template>
              </b-table>
            </b-datatables>
          </b-card>
        </b-tab>
        <b-tab title="Validasi Pendamping" lazy>
          <validasi-pendamping :kurasi="kurasi"></validasi-pendamping>
        </b-tab>
        <b-tab title="Validasi Kecamatan" lazy>
          <validasi-kecamatan :kurasi="kurasi"></validasi-kecamatan>
        </b-tab>
        <b-tab title="Validasi Suku Dinas" lazy>
          <validasi-sudin :kurasi="kurasi"></validasi-sudin>
        </b-tab>
        <b-tab title="Validasi Dinas" lazy>
          <validasi-dinas :kurasi="kurasi"></validasi-dinas>
        </b-tab>
        <b-tab title="Sudah Kurasi" lazy>
          <sudah-kurasi :kurasi="kurasi"></sudah-kurasi>
        </b-tab>
        <!-- <b-tab title="Waiting List" lazy>
          <waiting-list :kurasi="kurasi"></waiting-list>
        </b-tab> -->
      </b-tabs>
    </b-card>

    <b-modal
      size="xl"
      id="list-of-peserta"
      hide-footer
      centered
      body-class="p-0"
      v-model="showModal"
      no-enforce-focus
      no-close-on-backdrop
      no-close-on-esc
    >
      <peserta-list :kurasi="kurasiId"></peserta-list>
    </b-modal>

    <b-modal
      size="xl"
      id="lihat-peserta"
      hide-footer
      centered
      body-class="p-0"
      v-model="showModalDetail"
      no-enforce-focus
      no-close-on-backdrop
      no-close-on-esc
    >
      <lihat-peserta :user-slug="peserta.slug_peserta" :kurasi="kurasiDetail" :kurasi-id="kurasi" :detail-kurasi-id="peserta.peserta_kurasi_detail_id" @close-modal="onCloseModal"></lihat-peserta>
    </b-modal>
    <b-modal
      size="xl"
      id="lihat-peserta-pembinaan"
      hide-footer
      centered
      body-class="p-0"
      v-model="showModalPembinaan"
      no-enforce-focus
      no-close-on-backdrop
      no-close-on-esc
    >
      <lihat-peserta-pembinaan :id="pesertaku" @close-modal="onCloseModal"></lihat-peserta-pembinaan>
    </b-modal>
  </div>
</template>

<script>
import table from '@/backend/mixins/table'
import _ from 'lodash'
import PesertaList from '@/backend/views/kurasi/peserta/PesertaList'
import LihatPeserta from '@/backend/views/kurasi/peserta/LihatPeserta'
import LihatPesertaPembinaan from '@/backend/views/kurasi/peserta/LihatPesertaPembinaan'

export default {
  name: 'PesertaKurasiList',
  components: {
    InfoKurasi: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/InfoKurasi'),
    WaitingList: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/peserta/WaitingList'),
    ValidasiPendamping: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/peserta/ValidasiPendamping'),
    ValidasiKecamatan: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/peserta/ValidasiSatpelKecamatan'),
    ValidasiSudin: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/peserta/ValidasiSudin'),
    ValidasiDinas: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/peserta/ValidasiSatpelDinas'),
    SudahKurasi: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/peserta/SudahKurasi'),
    PesertaList,
    LihatPeserta,
    LihatPesertaPembinaan
  },
  mixins: [table],
  props: {
    kurasi: {
      type: [String, Number],
      default: null
    }
  },
  data() {
    return {
      kurasiId: null,
      loading: false,
      modelName: 'event',
      resourceRoute: 'event',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'status_produk',
          label: 'Status Produk',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'nama_produk',
          label: 'Nama Produk Kurasi',
          sortable: false
        },
        {
          key: 'kategori',
          label: 'Kategori',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'kabupaten',
          label: 'Kabupaten',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'email',
          label: 'Email',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'ponsel',
          label: 'Telepon',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'tgl_daftar',
          label: 'Tanggal Daftar',
          class: 'text-center',
          sortable: true
        },
      ],
      actions: null,
      showModal: false,
      showModalDetail: false,
      showModalPembinaan:false,
      peserta: {},
      pesertaku:null,
      order: {
        options: [
          { value: 'desc', column: 'tgl_daftar', text: 'Pendaftar Terbaru' },
          { value: 'asc', column: 'tgl_daftar', text: 'Pendaftar Terlama' },
        ],
        selected: 'desc',
        column: null
      },
      kurasiDetail: null
    }
  },
  watch: {
    'order.selected': {
      handler(n) {
        if (n) {
          this.order.column = _.find(this.order.options, {value:n}).column

          this.onContextChanged()
        }
      },
      immediate: true
    },
  },
  methods: {
    setKurasiId(kurasi) {
      this.kurasiId = kurasi.id
      this.kurasiDetail = {
        mulai: kurasi.jadwal_pelaksanaan_mulai,
        selesai: kurasi.jadwal_pelaksanaan_selesai,
        lokasi: kurasi.lokasi
      }
    },
    showDetailPeserta(item) {
      this.peserta = item
      this.showModalDetail = true
    },
    showPembinaanPeserta(item) {
      this.pesertaku = item
      this.showModalPembinaan = true
    },
    onCloseModal() {
      this.showModalDetail = false
    }
    // exportDataKurasi() {
    //     //alert('asddas')
    //     // window.location = this.$app.route('admin.peserta-kurasi.export-kurasi-daftar')
    //   },
  }
}
</script>

<style scoped>
  .card .card {
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    -webkit-box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    margin: 0;
  }

  .card .card .card-body{
    padding: 0.75rem 0.75rem;
  }
  .b-radius {
    border-radius: 1rem;
  }
  .btn, .btn:hover {
    color: white !important;
  }
  .people-label {
    font-size: .7rem;
    font-weight: bold;
  }
  .skpd-small {
    font-size: .66rem;
  }
</style>
<style lang="scss">
  .collapse-pendamping {
    .list-group-item {
      padding: .4rem .5rem;
    }
  }
</style>
