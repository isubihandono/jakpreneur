<template>
    <div>
      <b-card>
        <template slot="header">
          <h3 class="card-title">Daftar Peserta Yang Sudah Validasi Kasatpel Kecamatan</h3>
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
            kecamatan:true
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
            
            <template slot="status_produk" slot-scope="row">
                <b-badge variant="info">Validasi Kecamatan</b-badge>
            </template>
          </b-table>
        </b-datatables>
      </b-card>
    </div>
      
      
    </template>
    
    <script>
    import table from '@/backend/mixins/table'
    export default {
      name: 'ValidasiKecamatan',
      components: {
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
    