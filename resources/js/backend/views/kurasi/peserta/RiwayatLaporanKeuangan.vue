<template>
    <div>
      <b-card>
        <template slot="header">
              </template>
              <b-datatables
                ref="datasource"
                @context-changed="onContextChanged"
                search-route="admin.peserta-kurasi.riwayat-pelaporan-keuangan-peserta"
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
                <template slot="title" slot-scope="row">
            <div class="mb-0">
              <span>Pariode : </span>
              {{ row.item.bulan | namaBulan }} {{ row.item.tahun }}
            </div>
          </template>
          <template slot="detail" slot-scope="row">
            <div class="small">
              <strong class="small d-block">Aset</strong>
              {{ row.item.aset | numeral('0,0') }}
            </div>
            <div class="small">
              <strong class="small d-block">Kewajiban</strong>
              {{ row.item.kewajiban | numeral('0,0') }}
            </div>
            <div class="small">
              <strong class="small d-block">Laba</strong>
              {{ row.item.laba | numeral('0,0') }}
            </div>
            <div class="small">
              <strong class="small d-block">Modal</strong>
              {{ row.item.modal | numeral('0,0') }}
            </div>
            <div class="small">
              <strong class="small d-block">Status</strong>
              <b-badge
                pill
                v-if="row.item.status == 'menunggu'"
                variant="secondary"
                class="text-uppercase p-2 shadow btn-bitbucket"
              >
                Menunggu
              </b-badge>
              <b-badge
                pill
                v-if="row.item.status == 'tervalidasi'"
                variant="success"
                class="text-uppercase p-2 shadow btn-green"
              >
                Tervalidasi
              </b-badge>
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
        { key: 'no', label: '#', class: 'text-right' },
        {
          key: 'periode',
          label: 'Periode',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'aset',
          label: 'Aset',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'kewajiban',
          label: 'Kewajiban/Hutang',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'modal',
          label: 'Modal',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'laba',
          label: 'Saldo Laba',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'status',
          label: 'Status Approval',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal Input',
          class: 'text-center',
          sortable: false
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
  