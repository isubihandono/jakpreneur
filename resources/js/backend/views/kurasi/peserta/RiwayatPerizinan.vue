<template>
    <div>
      <b-card>
        <template slot="header">
              </template>
              <b-datatables
                ref="datasource"
                @context-changed="onContextChanged"
                search-route="admin.peserta-kurasi.riwayat-perizinan-peserta"
                :args-route="{ peserta_id: pesertaId }"
                :length-change="true"
                :paging="false"
                :infos="false"
                :search="false"
                :export-data="false"
                :selected.sync="selected"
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
                <template slot="no" slot-scope="row">
                  <span>{{ row.index + 1 }}.</span>
                </template>
                <template slot="jenis_usaha" slot-scope="row">
                  <div class="small">
                    <strong class="small d-block">Jenis Perizinan</strong>{{ row.item.jenis_perizinan }}
                  </div>
                </template>
                </b-table>
              </b-datatables>
      </b-card>
    </div>
  </template>
  
  <script>
  import table from '@/backend/mixins/table'
  import _ from 'lodash'
  
  export default {
    name: 'RiwayatPembinaan',
    mixins: [table],
    props: {
        pesertaId: {
          type: [Number, String],
            default: null
    }
  },
    data() {
      return {
        loading: false,
        fields: [
        // { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        { key: 'no', label: '#' },
        {
          key: 'nomor',
          label: 'Nomor Izin Usaha',
          sortable: false
        },
        {
          key: 'tanggal_sk',
          label: 'Tanggal Perizinan',
          sortable: false
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          sortable: true
        },
        {
          key: 'jenis_perizinan.nama',
          label: 'Jenis Perizinan',
          sortable: true
        },
        {
          key: 'alamat_usaha',
          label: 'Alamat Usaha',
          sortable: true
        }
      ]
      }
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
  