<template>
  <div id="omset-table" class="text-left">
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
      <template v-if="multipleYear">
        <b-tabs>
          <b-tab v-for="(item, key) in items" :key="key" :title="key" active>
            <b-table
              id="table-omset"
              striped
              hover
              outlined
              show-empty
              empty-text="Belum ada peserta yang mengisi indikator keberhasilan"
              bordered
              responsive
              no-footer-sorting
              :items="items[key]"
              :fields="fields"
              v-model="visibleRows"
            >
              <template slot="skpd" slot-scope="row">
                <template v-if="row.item.is_skpd && canExpand">
                  <b-link @click="row.toggleDetails" class="font-weight-normal">{{ row.item.skpd }}</b-link>
                </template>
                <template v-else>
                  {{ row.item.skpd }}
                </template>
              </template>
              <template slot="row-details" slot-scope="row">
                <table-per-year
                  :route-url="routeUrl"
                  :tahun="key"
                  :skpd="row.item.kode_skpd"
                  :can-expand="false"
                  :multiple-year="false"
                  :mini-loading="true"
                ></table-per-year>
              </template>
            </b-table>
          </b-tab>
        </b-tabs>
      </template>
      <template v-else>
        <b-table
          id="table-omset"
          striped
          hover
          outlined
          show-empty
          empty-text="Belum ada peserta yang mengisi indikator keberhasilan"
          bordered
          responsive
          no-footer-sorting
          :items="items[tahun]"
          :fields="fields"
          v-model="visibleRows"
        >
          <template slot="skpd" slot-scope="row">
            <template v-if="row.item.is_skpd && canExpand">
              <b-link @click="row.toggleDetails" class="font-weight-normal">{{ row.item.skpd }}</b-link>
            </template>
            <template v-else>
              {{ row.item.skpd }}
            </template>
          </template>
          <template slot="row-details" slot-scope="row">
            <table-per-year
              :route-url="routeUrl"
              :tahun="tahun"
              :skpd="row.item.kode_skpd"
              :can-expand="false"
              :mini-loading="true"
            ></table-per-year>
          </template>
        </b-table>
      </template>
    </template>
  </div>
</template>

<script>
import moment from 'moment'
export default {
  name: 'DetailTablePerYear',
  components: {
    Loading: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/Loading'),
    TablePerYear: () => import('@/backend/components/dashboard/parts/details/_DetailTablePerYear'),
  },
  props: {
    routeUrl: {
      type: String,
      default: null,
      required: true
    },
    skpd: {
      type: String,
      default: null
    },
    tahun: {
      type: [Number,String],
      default: null
    },
    miniLoading: {
      type: Boolean,
      default: false
    },
    multipleYear: {
      type: Boolean,
      default: true
    },
    canExpand: {
      type: Boolean,
      default: true,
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
          key: 'total',
          label: 'Total',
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
    this.getMonth()
  },
  methods: {
    getMonth() {
      // let months = moment.monthsShort()
      // let result = _.map(months, function(month, key) {
      //   let monthEn = moment().month(month).locale('en').format('MMMM')
      //   let monthID = moment().month(month).locale('id').format('MMMM')
      //   return {
      //     key: monthEn.toLowerCase(),
      //     label: monthID,
      //     sortable: true,
      //     class: 'small text-right fw-bold align-middle',
      //   };
      // }
      // )
      // this.fields.push(...result)
      this.$nextTick(() => {
        this.fetchData()
      })
    },
    async fetchData() {
      let vm = this
      this.loading = true
      let params = {}
      if(!_.isEmpty(this.skpd)) {
        params = {...{skpd:this.skpd}, ...params}
      }
      if(!_.isEmpty(this.tahun)) {
        params = {...{tahun:this.tahun}, ...params}
      }
      this.$http.get(
        route(this.routeUrl, params)
      ).then(items => {
        vm.items = items.data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loading = false)
    }
  }
}
</script>

<style lang="scss">
#table-omset {
  thead, tfoot {
    tr {
      th {
        font-weight: 600;
      }
    }
  }
}
</style>
