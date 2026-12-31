<template>
  <div id="closeloop-table">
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
        id="table-closeloop"
        striped
        hover
        outlined
        show-empty
        empty-text="=============================================="
        bordered
        responsive
        no-footer-sorting
        :items="items"
        :fields="fields"
        v-model="visibleRows"
      >
        <template slot="total_trx" slot-scope="row">
          <template v-if="canExport">
            <b-link @click="exportData(row.item.kode_skpd)" class="font-weight-bold">{{ row.item.total_trx }}</b-link>
          </template>
          <template v-else>
            {{ row.item.total_trx }}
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
          <trx-table
            :tahun="tahun"
            :url="url"
            :skpd="row.item.kode_skpd"
            :can-expand="false"
            :can-export="true"
            :mini-loading="true"
            :filter-number="filterNumber"
          ></trx-table>
        </template>
        <template v-for="(month) in months" :slot="month" slot-scope="row">
          <template v-if="filterNumber">
            {{ row.item[month] | numeral('0,0[.]00') }}
          </template>
          <template v-else>
            {{ row.item[month] }}
          </template>
        </template>
      </b-table>
    </template>
  </div>
</template>

<script>
import moment from 'moment'
import enc from '@/backend/mixins/enc'

export default {
  name: 'TrxTable',
  components: {
    Loading: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/Loading'),
    TrxTable: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/dashboard/_closeloop/_TrxTable.vue'),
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
      loadingExport: false,
      visibleRows: null,
      fields: [
        {
          key: 'skpd',
          label: 'SKPD',
          sortable: true,
          class: 'small nowrap',
        },
        {
          key: 'total_trx',
          label: 'Total',
          sortable: true,
          class: 'small text-right fw-bold align-middle',
        },
      ],
      items: [],
      months: []
    }
  },
  watch: {
    tahun(newVal) {
      this.fetchData()
    }
  },
  created() {
    this.getMonth()
  },
  methods: {
    getMonth() {
      let vm = this
      let months = moment.monthsShort()
      let result = _.map(months, function(month, key) {
        let monthEn = moment().month(month).locale('en').format('MMMM')
        let monthID = moment().month(month).locale('id').format('MMMM')
        vm.months.push(monthEn.toLowerCase())
        return {
          key: monthEn.toLowerCase(),
          label: monthID,
          sortable: true,
          class: 'small text-right fw-bold align-middle',
        };
      })
      this.fields.push(...result)
      this.$nextTick(() => {
        this.fetchData()
      })
    },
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
    async exportData(skpd) {
      const params = {
        tahun:this.tahun,
        kode_skpd:skpd,
      }
      const encParam = this.encryptParams(JSON.stringify(params))
      this.loadingExport=true
      window.location = this.$app.route('admin.dashboard.export.closeloop', {params:encParam})
      setTimeout(() => {
        this.loadingExport=false
      }, 3500);
    },
  }
}
</script>

<style lang="scss">
#table-closloop {
  thead, tfoot {
    tr {
      th {
        font-weight: 600;
      }
    }
  }
}
.w-25 {
  width: 45% !important;
}
</style>
