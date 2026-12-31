<template>
  <div id="omset-table">
    <loading
      v-if="loading"
      :loading="loading"
      :counts="1"
      class="mt-n5"
      width="700"
      :height="miniLoading ? 50 : 425"
      :type="miniLoading ? 'single-mini-full' : 'single-full2'">
    </loading>
    <template v-else>
      <b-table
        id="table-aset"
        striped
        hover
        outlined
        show-empty
        empty-text="Belum ada peserta yang mengisi indikator keberhasilan"
        bordered
        responsive
        no-footer-sorting
        :items="items"
        :fields="fields"
        v-model="visibleRows"
      >
        <template slot="total_peserta" slot-scope="row">
          <template v-if="canExport">
            <b-link @click="exportData(row.item.kode_skpd, 'aset')" class="font-weight-bold">{{ row.item.total_peserta }}</b-link>
          </template>
          <template v-else>
            {{ row.item.total_peserta }}
          </template>
        </template>
        <template slot="semester1" slot-scope="row">
          <template v-if="filterNumber">
            {{ row.item.semester1 | numeral('0.0a') }}
          </template>
          <template v-else>
            {{ row.item.semester1 }}
          </template>
        </template>
        <template slot="semester2" slot-scope="row">
          <template v-if="filterNumber">
            {{ row.item.semester2 | numeral('0.0a') }}
          </template>
          <template v-else>
            {{ row.item.semester2 }}
          </template>
        </template>
        <template slot="skpd" slot-scope="row">
          <template v-if="row.item.is_skpd && canExpand">
            <b-link @click="row.toggleDetails" class="font-weight-normal">{{ row.item.skpd }}</b-link>
          </template>
          <template v-else>
            {{ row.item.skpd }}
          </template>
        </template>
        <template slot="row-details" slot-scope="row">
          <aset-table
            :tahun="tahun"
            :url="url"
            :skpd="row.item.kode_skpd"
            :can-expand="false"
            :can-export="true"
            :mini-loading="true"
            :filter-number="filterNumber"
          ></aset-table>
        </template>
      </b-table>
    </template>
  </div>
</template>

<script>
import enc from '@/backend/mixins/enc'

export default {
  name: 'AsetTable',
  components: {
    Loading: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/Loading'),
    OmsetTable: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/dashboard/_indikator/_OmsetTable.vue'),
  },
  mixins: [enc],
  props: {
    tahun: {
      type: [Number,String],
      default: null
    },
    url: {
      type: String,
      default: null
    },
    skpd: {
      type: String,
      default: null
    },
    miniLoading: {
      type: Boolean,
      default: false
    },
    canExpand: {
      type: Boolean,
      default: true
    },
    canExport: {
      type: Boolean,
      default: false
    },
    filterNumber: {
      type: Boolean,
      default: false
    },
  },
  data() {
    return {
      loading: false,
      visibleRows: null,
      fields: [
        {
          key: 'skpd',
          label: 'SKPD',
          sortable: true,
          class: 'small nowrap'
        },
        {
          key: 'total_peserta',
          label: 'Jumlah',
          sortable: true,
          class: 'small text-right fw-bold align-middle',
        },
        {
          key: 'semester1',
          label: 'Semester 1',
          sortable: true,
          class: 'small text-right fw-bold align-middle',
        },
        {
          key: 'semester2',
          label: 'Semester 2',
          sortable: true,
          class: 'small text-right fw-bold align-middle',
        },
      ],
      items: []
    }
  },
  watch: {
    tahun(newVal) {
      this.fetchData()
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      let vm = this
      this.loading = true
      let params = {tahun:this.tahun}
      if(!_.isEmpty(this.skpd)) {
        params = {...{skpd:this.skpd}, ...params}
      }
      this.$http.get(
        route(this.url, params)
      ).then(items => {
        vm.items = items.data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loading = false)
    },
    async exportData(skpd, type) {
      const params = {
        tahun:this.tahun,
        kode_skpd:skpd,
        type:type
      }
      const encParam = this.encryptParams(JSON.stringify(params))
      this.loadingExport=true
      window.location = this.$app.route('admin.dashboard.export.indikator', {params:encParam})
      setTimeout(() => {
        this.loadingExport=false
      }, 3500);
    },
  }
}
</script>

<style lang="scss">
#table-aset {
  thead, tfoot {
    tr {
      th {
        font-weight: bold;
      }
    }
  }
}
</style>
