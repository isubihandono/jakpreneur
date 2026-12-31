<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="sort-numeric-up"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">List Active Merchant QRIS</div>
      </div>

    </div>

    <div class="gender d-flex flex-column mt-4">
      <b-datatables
      ref="datasource"
      @context-changed="onContextChanged"
      :args-route="{ filter_message: filter_message }"
      search-route="admin.dashboard.list_statistik_total_peserta_qris"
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
      <template slot="jml_transaksi" slot-scope="row">
      <p class="m-0">{{ formatRupiah(row.item.jml_transaksi) }}</p>
    </template>
    <template slot="total_value" slot-scope="row">
      <p class="m-0">{{ formatRupiah(row.item.total_value) }}</p>
    </template>
    </b-table>
  </b-datatables>

</div>


</div>
</template>

<script>

import table from '@/backend/mixins/table'
import moment from 'moment'

export default {
  name: 'EventQris',
  components: {
    modalEventQris: () =>
    import('@/backend/components/dashboard/parts/qris/ModalEventQrisDetails.vue'),
    Loading: () => import('@/backend/components/Loading.vue')
  },
  props: {
    filter_message: {
      type: String,
      default: null
    }
  },
  mixins: [table],
  data() {
    return {
      loading: false,
      fields: [
      { key: 'nomor', label: '#' },
      {
        key: 'nama_merchant',
        label: 'Nama Merchant',
        sortable: true,
        class: ''
      },
      {
        key: 'owner_name',
        label: 'Nama Owner',
        sortable: true,
        class: ''
      },
      {
        key: 'owner_nik',
        label: 'NIK Owner',
        sortable: true,
        class: ''
      },
      {
        key: 'jml_transaksi',
        label: 'Jumlah Transaksi',
        sortable: true,
        class: 'text-right'
      },
      {
        key: 'total_value',
        label: 'Total Value',
        sortable: true,
        class: 'text-right'
      },
      ],
      items: []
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

<style lang="scss">
.w-25 {
  width: 25%;
}

.centering-label {
  position: relative;
  top: -22px;
}
</style>
