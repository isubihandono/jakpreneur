<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="sort-numeric-up"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Event QRIS</div>
      </div>

    </div>

    <div class="gender d-flex flex-column mt-4">
      <b-datatables
      ref="datasource"
      @context-changed="onContextChanged"
      :args-route="args"
      search-route="admin.dashboard.statistik_event_qris"
      :length-change="true"
      :paging="true"
      :infos="true"
      :search="true"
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

      <template slot="jml_omset" slot-scope="row">
            <p class="m-0">{{ row.item.jml_omset!=null ? formatRupiah(row.item.jml_omset):0 }}</p>
      </template>

      <template slot="jml_transaksi" slot-scope="row">
            <p class="m-0">{{ formatRupiah(row.item.jml_transaksi) }}</p>
      </template>

      <template slot="actions" slot-scope="row">

        <b-button
        type="button"
        size="sm"
        variant="info"
        @click="showModalEventDetails(row.item.jadwal_mulai, row.item.jadwal_selesai, row.item.event_id)"
        v-b-tooltip.hover
        title="Details Event"
        class="mr-1"
        >
        <i class="fe fe-info"></i>
      </b-button>
    </template>

  </b-table>
</b-datatables>

</div>

<!-- modal event detaiils -->
<!-- bug fix -->
<b-modal
v-model="modalEventQrisDetails"
size="xl"
hide-footer
hide-header
centered
>
<modal-event-qris :jadwal_mulai="jadwal_mulai" :jadwal_selesai="jadwal_selesai" :event_id="event_id"></modal-event-qris>
</b-modal>

</div>
</template>

<script>
// import enc from '@/backend/mixins/enc'
import table from '@/backend/mixins/table'
import moment from 'moment'

export default {
  name: 'EventQris',
  components: {
    modalEventQris: () =>
    import('@/backend/components/dashboard/parts/qris/ModalEventQrisDetails.vue'),
    Loading: () => import('@/backend/components/Loading.vue')
  },
  mixins: [table],
  data() {
    return {
      loading: false,
      filters: [],
      filterYears : null,
      tahun: null,
      modalEventQrisDetails: false,
      slug: null,
      loadingValidasi: false,
      jadwal_mulai: null,
      jadwal_selesai: null,
      event_id: null,
      args: {},
      fields: [
      { key: 'nomor', label: '#' },
      { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
      {
        key: 'tanggal_pelaksanaan',
        label: 'Tanggal Pelaksanaan',
        class: '',
        sortable : true
      },
      {
        key: 'nama_event',
        label: 'Nama Event',
        class: '',
        sortable : true
      },
      {
        key: 'skpd',
        label: 'SKPD Penyelenggara',
        class: '',
        sortable : false
      },
      {
        key: 'jml_merchant',
        label: 'Jumlah Merchant',
        class: 'text-center',
        sortable : false
      },
      {
        key: 'jml_transaksi',
        label: 'Jumlah Transaksi',
        class: 'text-right',
        sortable : false
      },
      {
        key: 'jml_omset',
        label: 'Jumlah Omset',
        class: 'text-right',
        sortable : false
      },
      // {
      //   key: 'status',
      //   label: 'Status',
      //   class: 'text-center',
      //   sortable : false
      // }
      ],
      items: []
    }
  },
  watch: {
    filterYears: {
      handler(data){
        this.onFiltersMonth(data);
        // this.fetchData(true)
      }
    }
  },
  // created() {
  //   this.getFilters()
  //   // this.fetchData()
  // },
  methods: {
    dateNow(date) {
      return moment(date).format('DD/MM/YYYY')
    },

    // onFiltersMonth(data){
    //   this.filtersMonth = data
    // },

    showModalEventDetails(jadwal_mulai, jadwal_selesai, event_id) {
      this.modalEventQrisDetails = true
      this.jadwal_mulai = jadwal_mulai
      this.jadwal_selesai = jadwal_selesai
      this.event_id = event_id
    },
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

      // async getFilters() {
      //   let { data } = await this.$http.get(this.$app.route(`admin.filters`))
      //   // let { data } = await this.$http.get(this.$app.route(`admin.dashboard.transaction_years`))

      //   this.filter = data
      //   let cy = _.filter(data).map((v) => v.value)
      //   this.filters = cy
      //   this.filters.unshift({
      //     'name' : 'Semua Tahun',
      //     'value' : 'all'
      //   })
      // },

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
