<template>
  <div>
    <ve-loading
    :active="loading"
    :is-full-screen="false"
    spinner="spinner"
    color="#f46a46"
    size="65"
    ></ve-loading>
    <b-datatables
    ref="datasource"
    @context-changed="onContextChanged"
    search-route="admin.dashboard.details_event_qris"
    :args-route="{ jadwal_mulai: jadwal_mulai, jadwal_selesai: jadwal_selesai, event_id:event_id }"
    :length-change="true"
    :paging="true"
    :infos="false"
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
    :stacked="stacked"
    :empty-text="$t('labels.datatables.no_results')"
    :empty-filtered-text="$t('labels.datatables.no_matched_results')"
    :fields="fields"
    :items="dataLoadProvider"
    :sort-desc="true"
    :export-data="true"
    v-model="showedItems"
    >
    <!-- bug fix -->
    <template slot="nomor" slot-scope="row">
      <span>{{ getRowNumber(row.index) }}</span>
    </template>
    <template slot="jml_trx" slot-scope="row">
      <span>{{ formatRupiah(row.item.jml_trx) }}</span>
    </template> 
    <template slot="jml_amount" slot-scope="row">
      <span>{{ formatRupiah(row.item.jml_amount) }}</span>
    </template> 
  </b-table>
</b-datatables>

</div>
</template>

<script>
import table from '@/backend/mixins/table'
// import moment from 'moment'

export default {
  name: 'ModalEventQrisDetails',
  mixins: [table],
  props: {
    jadwal_mulai: {
      type: String,
      default: null
    },
    jadwal_selesai: {
      type: String,
      default: null
    },
    event_id: {
      type: String,
      default: null
    }
  },
  data() {
    return {
      model: {
      },
      loading: false,
      loadingValidasi: false,
      slugPath: null,
      resPertemuan: [],
      cekPertemuan: [],
      fields: [
      { key: 'nomor', label: '#' },
      {
        key: 'nik',
        label: 'NIK',
        class: '',
        sortable : true
      },
      {
        key: 'nama_peserta',
        label: 'Nama Peserta',
        class: '',
        sortable : false
      },
      {
        key: 'nama_komersil',
        label: 'Nama Usaha',
        class: '',
        sortable : false
      },
      {
        key: 'skpd_pengampu',
        label: 'SKPD Pengampu',
        class: '',
        sortable : false
      },
      {
        key: 'skpd_penyelenggara',
        label: 'SKPD Penyelenggara',
        class: '',
        sortable : false
      },
      {
        key: 'jml_trx',
        label: 'Jumlah Transaksi',
        class: 'text-right',
        sortable : false
      },
      {
        key: 'jml_amount',
        label: 'Jumlah Amount',
        class: 'text-right',
        sortable : false
      }
      ],
    }
  },

  methods: {
    formatRupiah(angka, prefix) {
      let number_string = angka.replace(/[^,\d]/g, '').toString(),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi),
        separator = sisa

      // tambahkan titik jika yang di input sudah menjadi angka ribuan
      if (ribuan) {
        separator = sisa ? '.' : ''
        rupiah += separator + ribuan.join('.')
      }

      rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah
      return prefix == undefined
        ? ` ${rupiah}`
        : rupiah
        ? ` ${rupiah}`
        : ``
    }
  }
}
</script>

<style></style>
