<template>
  <div>
    <section
      id="page-title"
      class="dark page-title-classic"
      style="background: url(/images/pattern/pattern10.png)"
    >
      <div class="container">
        <div class="page-title" style="width: 100%;">
          <h2>Dashboard PKT Provinsi DKI Jakarta</h2>
        </div>
      </div>
    </section>
    <section>
      <b-container>
        <b-row>
          <b-col cols="8">
            <b-card>
              <figure>
                <chart
                  :options="series_by_tahapan"
                  :init-options="initOptions"
                  ref="bar"
                  :theme="theme"
                  autoresize
                ></chart>
              </figure>
            </b-card>
          </b-col>
          <b-col>
            <b-card>
              <figure>
                <chart
                  :options="series_by_sasaran"
                  :init-options="initOptions"
                  ref="pie"
                  :theme="theme"
                  autoresize
                ></chart>
              </figure>
            </b-card>
          </b-col>
        </b-row>
        <hr>
        <b-row class="mt-3">
          <b-col>
            <pivot
              :data="asyncDataSkpd"
              :fields="fieldSkpd"
              :row-fields="rowFieldSkpd"
              :col-fields="colFieldSkpd"
              :reducer="reducerSkpd"
              :default-show-settings="defaultShowSettings"
              :is-data-loading="loadingPivotSkpd"
              available-fields-label-text="Daftar Dimensi"
              rows-label-text="Baris"
              cols-label-text="Kolom"
              hide-settings-text="Tutup Setting"
              show-settings-text="Tampilkan Setting SKPD"
            >
              <template slot="loading" slot-scope="loading">
                <div class="d-flex justify-content-center overflow-hidden">
                  <div class="spinner-border jakpreneur-color m-5" style="width: 3rem; height: 3rem;" role="status">
                    <span class="sr-only">Loading...</span>
                  </div>
                </div>
              </template>
              <template slot="skpd_HEADER" slot-scope="item">
                <b-link @click.stop="pilihSkpd(item.value)">{{ getNama(item.value) }}</b-link>
              </template>
              <!-- <template slot="value" slot-scope="{ value }">{{ value.toLocaleString() }}</template> -->
            </pivot>
            <div v-if="showUkpd">
              <b-button @click.stop="tampilkanSkpd">&lt;&lt; Tampilkan SKPD</b-button>
            </div>
          </b-col>
        </b-row>
        <hr>
        <b-row class="mt-3">
          <b-col>
            <pivot
              :data="asyncDataWilayah"
              :fields="fieldWilayah"
              :row-fields="rowFieldWilayah"
              :col-fields="colFieldWilayah"
              :reducer="reducerWilayah"
              :default-show-settings="defaultShowSettings"
              :is-data-loading="loadingPivotWilayah"
              available-fields-label-text="Daftar Dimensi"
              rows-label-text="Baris"
              cols-label-text="Kolom"
              hide-settings-text="Tutup Setting"
              show-settings-text="Tampilkan Setting Wilayah"
            >
              <template slot="loading" slot-scope="loading">
                <div class="d-flex justify-content-center overflow-hidden">
                  <div class="spinner-border jakpreneur-color m-5" style="width: 3rem; height: 3rem;" role="status">
                    <span class="sr-only">Loading...</span>
                  </div>
                </div>
              </template>
              <template slot="wilayah_HEADER" slot-scope="item">
                <b-link @click.stop="pilihWilayah(item.value)">{{ getNama(item.value) }}</b-link>
              </template>
              <!-- <template slot="value" slot-scope="{ value }">{{ value.toLocaleString() }}</template> -->
            </pivot>
            <div v-if="showWilayah">
              <b-button @click.stop="tampilkanWilayah">&lt;&lt; Tampilkan Wilayah</b-button>
            </div>
          </b-col>
        </b-row>
      </b-container>
    </section>
  </div>
</template>

<script>
import ECharts from 'vue-echarts'
// import Echarts modules manually to reduce buidle size
// import 'echarts';
import 'echarts/lib/chart/bar'
import 'echarts/lib/chart/line'
import 'echarts/lib/chart/pie'
// echarts component
import 'echarts/lib/component/tooltip'
import 'echarts/lib/component/legend'
import 'echarts/lib/component/title'
import 'echarts/lib/component/dataset'

// built-in theme
import 'echarts/theme/dark'
import 'echarts/theme/infographic'
import 'echarts/theme/macarons'
import 'echarts/theme/roma'
import 'echarts/theme/shine'
import 'echarts/theme/vintage'

// custom theme
// import theme from '../themes/echarts/orange.json'

// registering custom theme
// ECharts.registerTheme('orange', theme)

import { getTahapan, getKelompokSasaran } from '../data/pkt'

import Pivot from '@marketconnect/vue-pivot-table'
import PivotTable from '@marketconnect/vue-pivot-table'

export default {
  name: 'DashboardShow',
  components: {
    chart: ECharts,
    Pivot,
    PivotTable
  },
  data() {
    return {
      theme: 'shine',
      showUkpd: false,
      showWilayah: false,
      loadingPivotSkpd: false,
      loadingPivotWilayah: false,
      series_by_tahapan: {}, //tahapan kelompok sasaran
      series_by_sasaran: {}, //kelompok sasaran
      series_by_gender: {},
      series_by_skpd: {},
      initOptions: {
        renderer: 'canvas'
      },
      asyncDataSkpd: [],
      asyncDataWilayah: [],
      fieldSkpd: [
        {
          getter: item =>
            item.gender == 'L' || item.gender == 1 ? 'Laki-laki' : 'Perempuan',
          label: 'Jenis Kelamin'
        },
        {
          getter: item => item.urutan_tahapan + '.' + item.tahapan,
          label: 'Tahapan PKT'
        }
      ],
      rowFieldSkpd: [
        {
          getter: item => {
            return JSON.stringify({kode:item.kode_skpd, nama:item.skpd})
          },
          label: 'SKPD',
          showHeader: true,
          headerSlotName: 'skpd_HEADER'
        }
      ],
      colFieldSkpd: [
        {
          getter: item =>
            item.kelompok_sasaran_urutan + '. ' + item.kelompok_sasaran,
          label: 'Harapan Bergabung'
        }
      ],
      reducerSkpd: (sum, item) => sum + item.jumlah,
      fieldWilayah: [
        {
          getter: item =>
            item.gender == 'L' || item.gender == 1 ? 'Laki-laki' : 'Perempuan',
          label: 'Jenis Kelamin'
        },
        {
          getter: item => item.urutan_tahapan + '.' + item.tahapan,
          label: 'Tahapan PKT'
        }
      ],
      rowFieldWilayah: [
        {
          getter: item => {
            return JSON.stringify({kode:item.sub_lokasi, nama:item.lokasi})
          },
          label: 'Wilayah',
          showHeader: true,
          headerSlotName: 'wilayah_HEADER'
        }
      ],
      colFieldWilayah: [
        {
          getter: item =>
            item.kelompok_sasaran_urutan + '. ' + item.kelompok_sasaran,
          label: 'Harapan Bergabung'
        }
      ],
      reducerWilayah: (sum, item) => sum + item.jumlah,
      defaultShowSettings: false
    }
  },
  created: async function() {
    let tahapan = await this.$http.get(
      route('api.dashboard.peserta_by_tahapan')
    )
    this.series_by_tahapan = getTahapan(tahapan.data)

    let sasaran = await this.$http.get(
      route('api.dashboard.peserta_by_kelompok_sasaran')
    )
    this.series_by_sasaran = getKelompokSasaran(sasaran.data)

    this.loadingPivotSkpd = true
    let skpd = await this.$http.get(route('api.dashboard.peserta_pivot_skpd'))
    this.asyncDataSkpd = skpd.data
    this.loadingPivotSkpd = false

    this.loadingPivotWilayah = true
    let wilayah = await this.$http.get(
      route('api.dashboard.peserta_pivot_wilayah')
    )
    this.asyncDataWilayah = wilayah.data
    this.loadingPivotWilayah = false
  },
  methods: {
    async pilihSkpd(item) {
      var skpd = JSON.parse(item)
      this.loadingPivotSkpd = true

      let { data } = await this.$http.get(
        route('api.dashboard.peserta_pivot_ukpd', { skpd: skpd.kode })
      )

      this.asyncDataSkpd = data
      this.loadingPivotSkpd = false
      this.showUkpd = true
    },
    getNama(item) {
      var data = JSON.parse(item)
      return data.nama
    },
    async tampilkanSkpd() {
      this.loadingPivotSkpd = true

      let { data } = await this.$http.get(
        route('api.dashboard.peserta_pivot_skpd')
      )

      this.asyncDataSkpd = data
      this.loadingPivotSkpd = false
      this.showUkpd = false
    },
    async pilihWilayah(item) {
      var wilayah = JSON.parse(item)
      this.loadingPivotWilayah = true

      let { data } = await this.$http.get(
        route('api.dashboard.peserta_pivot_wilayah', { jenis: wilayah.kode, filter: wilayah.nama })
      )

      this.asyncDataWilayah = data
      this.loadingPivotWilayah = false
      this.showWilayah = true
      if (wilayah.kode=='') this.showWilayah = false
    },
    async tampilkanWilayah() {
      this.loadingPivotWilayah = true

      let { data } = await this.$http.get(
        route('api.dashboard.peserta_pivot_wilayah')
      )

      this.asyncDataWilayah = data
      this.loadingPivotWilayah = false
      this.showUkpd = false
    },
  }
}
</script>

<style scoped>
.echarts {
  width: auto;
  height: 380px;
}
</style>
