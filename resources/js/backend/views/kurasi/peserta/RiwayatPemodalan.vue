<template>
    <div>
      <b-card>
        <template slot="header">
              </template>
              <b-datatables
                ref="datasource"
                @context-changed="onContextChanged"
                search-route="admin.peserta-kurasi.riwayat-pemodalan-peserta"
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
          <span>{{ row.index + 1 }}</span>
        </template>
        
        <template slot="jangka_waktu" slot-scope="row">
          {{ row.item.bulan }} Bulan
        </template>
        <template slot="nilai_modal" slot-scope="row">
          {{ formatRupiah(row.item.nilai_modal) }}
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
        {
          key: 'status',
          label: 'Tahapan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'asal_modal',
          label: 'Asal Modal',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'nilai_modal',
          label: 'Nominal',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'jangka_waktu',
          label: 'Jangka Waktu',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal Pengajuan',
          class: 'text-left',
          sortable: true
        }
      ]
      }
    },
    methods:{
      formatRupiah(angka, prefix) {
        let number_string = angka.replace(/[^,\d]/g, "").toString(),
        split = number_string.split(","),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi),
        separator = sisa;

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
          separator = sisa ? "." : "";
          rupiah += separator + ribuan.join(".");
        }

        rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
        return prefix == undefined ? `Rp. ${rupiah}` : rupiah ? `Rp. ${rupiah}` : ``;
      },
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
  