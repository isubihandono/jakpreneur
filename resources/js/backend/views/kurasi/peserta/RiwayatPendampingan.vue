<template>
    <div>
      <b-card>
        <template slot="header">
              </template>
              <b-datatables
                ref="datasource"
                @context-changed="onContextChanged"
                search-route="admin.peserta-kurasi.riwayat-pendampingan-peserta"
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
                <template slot="nomor" slot-scope="row">
                <span>{{ row.index + 1 }}.</span>
              </template>
              <template slot="created_at" slot-scope="row">
                {{ _.get(row, 'item.created_at') }}
              </template>
              <template slot="jenis" slot-scope="row">
                <span>
                  {{ _.get(row, 'item.jenis.nama') }}
                </span>
              </template>
              <template slot="status" slot-scope="row">
                <b-badge
                  pill
                  v-if="row.value == 'menunggu'"
                  class="text-uppercase p-2 shadow btn-bitbucket"
                >
                  {{ row.value }}
                </b-badge>
                <b-badge
                  pill
                  v-if="row.value == 'ditindaklanjuti'"
                  class="text-uppercase p-2 shadow btn-green"
                >
                  Sudah ditindaklanjuti
                </b-badge>
                <b-badge
                  pill
                  v-if="row.value == 'selesai'"
                  class="text-uppercase p-2 shadow btn-grey"
                >
                  Selesai
                </b-badge>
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
        { key: 'nomor', label: '#', sortable: false },
        { key: 'deskripsi', label: 'Deskripsi', class: 'text-left' },
        {
          key: 'created_at',
          label: 'Tanggal Permohonan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'jenis_pengajuan',
          label: 'Jenis Pengajuan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-center',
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
  