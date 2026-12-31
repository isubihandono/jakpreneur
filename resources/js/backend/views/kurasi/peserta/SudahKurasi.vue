<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta Yang Sudah Kurasi</h3>
        <div class="card-options">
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
        </div>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.peserta-kurasi.search"
        :args-route="{
          kurasi,
          sudah:true
        }"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
      >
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
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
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
          </template>
          <template slot="status_produk" slot-scope="row">
                <b-badge variant="info">Sudah Terkurasi</b-badge>
            </template>
        </b-table>
      </b-datatables>
    </b-card>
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
      <kurasi-peserta :peserta_kurasi="peserta"  @close-modal="onCloseModal"></kurasi-peserta>
    </b-modal>
  </div>
    
    
  </template>
  
  <script>
  import table from '@/backend/mixins/table'
  import KurasiPeserta from '@/backend/views/kurasi/peserta/DetailPenilaianKurasi'
  export default {
    name: 'SudahKurasi',
    components: {
    KurasiPeserta
  },
    mixins: [table],
    props: {
      kurasi: {
        type: [Number, String],
        default: null
      }
    },
    data() {
      return {
        showModalDetail: false,
        peserta:{},
        fields: [
          { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
          { key: 'nomor', label: '#' },
          {
            key: 'nama',
            label: 'Nama Lengkap',
            sortable: true
          },
          {
            key: 'status_produk',
            label: 'Status Produk Kurasi',
            class: 'text-center',
            sortable: false
          },
          {
            key: 'nama_produk',
            label: 'Nama Produk Kurasi',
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
      }
    },
    methods:{
      showDetailPeserta(item) {
        // this.$app.swal({
        //     type: 'warning',
        //     title: 'Sedang dalam maintenance',
        //     text: 'Maaf atas tidak kenyamanan ini'
        //   })
      this.peserta = item
      this.showModalDetail = true
    },
    onCloseModal() {
      this.showModalDetail = false
    }
    }
  }
  </script>
  
  <style>
  
  </style>
  