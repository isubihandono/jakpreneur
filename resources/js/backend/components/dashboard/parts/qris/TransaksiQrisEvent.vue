<template>
  <div id="omset-table" class="text-left">
    <loading
      v-if="loading"
      :loading="loading"
      :counts="1"
      class="mt-n5"
      width="700"
      :height="miniLoading ? 50 : 425"
      :type="miniLoading ? 'single-mini-full' : 'single-full2'"
    >
    </loading>
    <template v-else>
      <template>
        <!-- <b-tabs>
          <b-tab v-for="(item, key) in items" :key="key" :title="key" active> -->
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
              :items="items"
              :fields="fields"
              v-model="visibleRows"
            >
              <template slot="skpd" slot-scope="row">
                <template v-if="row.item.is_skpd && canExpand">
                  <b-link
                    @click="row.toggleDetails"
                    class="font-weight-normal"
                    >{{ row.item.skpd }}</b-link
                  >
                </template>
                <template v-else>
                  {{ row.item.skpd }}
                </template>
              </template>
              <template slot="row-details" slot-scope="row">
                <table-per-month
                  :tahun="tahun"
                  :route-url="routeUrl"
                  :skpd="row.item.kode_skpd"
                  :can-expand="false"
                  :mini-loading="true"
                ></table-per-month>
              </template>

              <template slot="total" slot-scope="row">
                {{ row.item.total | numeral('0,0.') }}
              </template>

              <template slot="january" slot-scope="row">
                {{ row.item.january | numeral('0,0.') }}
              </template>
              <template slot="february" slot-scope="row">
                {{ row.item.february | numeral('0,0.') }}
              </template>
              <template slot="march" slot-scope="row">
                {{ row.item.march | numeral('0,0.') }}
              </template>
              <template slot="april" slot-scope="row">
                {{ row.item.april | numeral('0,0.') }}
              </template>
              <template slot="may" slot-scope="row">
                {{ row.item.may | numeral('0,0.') }}
              </template>
              <template slot="june" slot-scope="row">
                {{ row.item.june | numeral('0,0.') }}
              </template>
              <template slot="july" slot-scope="row">
                {{ row.item.july | numeral('0,0.') }}
              </template>
              <template slot="august" slot-scope="row">
                {{ row.item.august | numeral('0,0.') }}
              </template>
              <template slot="september" slot-scope="row">
                {{ row.item.september | numeral('0,0.') }}
              </template>
              <template slot="october" slot-scope="row">
                {{ row.item.october | numeral('0,0.') }}
              </template>
              <template slot="november" slot-scope="row">
                {{ row.item.november | numeral('0,0.') }}
              </template>
              <template slot="december" slot-scope="row">
                {{ row.item.december | numeral('0,0.') }}
              </template>
            </b-table>
          <!-- </b-tab>
        </b-tabs> -->
      </template>

    </template>
  </div>
</template>

<script>
import moment from 'moment'
export default {
  name: 'DetailTablePerMonth',
  components: {
    Loading: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/components/Loading'
      ),
    TablePerMonth: () =>
      import('@/backend/components/dashboard/parts/qris/JumlahSudinQris')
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
      type: [Number, String],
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
      default: true
    }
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
          class: 'small text-right fw-bold align-middle'
        }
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
      let months = moment.monthsShort()
      let result = _.map(months, function(month, key) {
        let monthEn = moment()
          .month(month)
          .locale('en')
          .format('MMMM')
        let monthID = moment()
          .month(month)
          .locale('id')
          .format('MMMM')
        return {
          key: monthEn.toLowerCase(),
          label: monthID,
          sortable: true,
          class: 'small text-right fw-bold align-middle'
        }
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
      if (!_.isEmpty(this.skpd)) {
        params = { ...{ skpd: this.skpd }, ...params }
      }
      if (!_.isEmpty(this.tahun)) {
        params = { ...{ tahun: this.tahun }, ...params }
      }
      this.$http
        .get(route(this.routeUrl, params))
        .then(items => {
          vm.items = items.data
        })
        .catch(error => {
          vm.$app.error(error)
        })
        .finally(() => (vm.loading = false))
    }
  }
}
</script>

<style lang="scss">
#table-omset {
  thead,
  tfoot {
    tr {
      th {
        font-weight: 600;
      }
    }
  }
}
</style>
