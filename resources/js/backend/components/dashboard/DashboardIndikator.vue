<template>
  <section class="width-max">
    <b-row>
      <b-col lg="12">
        <b-card>
          <div class="d-flex align-items-center">
            <div class="mr-3 small">
              Filter Tahun :
            </div>
            <b-form-select
              v-model="selectedFilter"
              :options="filters"
              value-field="value"
              class="w-25"
              text-field="name"
            ></b-form-select>
          </div>
        </b-card>
      </b-col>
      <b-col lg="12" v-if="false">
        <b-card ref="indikatorKeberhasilan" v-if="!pivotActive">
          <b-card-body>
            <ve-loading :active="loadingPivotSkpd" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <b-card-title class="text-center text-uppercase pb-2 mb-4">
              <h4>Capaian Inputan Indikator Keberhasilan Tiap SKPD</h4>
            </b-card-title>
            <b-table
              striped
              hover
              outlined
              show-empty
              empty-text="Belum ada peserta yang mengisi indikator keberhasilan"
              bordered
              responsive
              foot-clone
              no-footer-sorting
              :items="asyncDataSkpd"
              :fields="fieldsIndikator"
              v-model="visibleRows"
            >
              <template slot="thead-top">
                <tr>
                  <th></th>
                  <th colspan="2" class="text-center">Peserta</th>
                  <th colspan="6" class="text-center">Capaian Penginputan</th>
                </tr>
              </template>
              <template slot="total_peserta" slot-scope="row">
                <b-link @click.stop="detailPeserta({skpd:row.item.kode_skpd, jenis:'semua', status:1})">{{ row.item.total_peserta }}</b-link>
              </template>
              <template slot="belum_input" slot-scope="row">
                <b-link @click.stop="detailPeserta({skpd:row.item.kode_skpd, jenis:'belum', status:0})">{{ belumInput(row.item.sudah_input, row.item.total_peserta) }}</b-link>
              </template>
              <template slot="omset" slot-scope="row">
                <div class="mb-1">
                  <small class="d-block text-dark">Sudah</small>
                  <b-link @click.stop="detailPeserta({skpd:row.item.kode_skpd, jenis:'omset', status:1})">{{ row.item.omset }}</b-link>
                </div>
                <div class="line-divider"></div>
                <div>
                  <small class="d-block text-dark">Belum</small>
                  <b-link @click.stop="detailPeserta({skpd:row.item.kode_skpd, jenis:'omset', status:0})">{{ belumInput(row.item.omset, row.item.total_peserta) }}</b-link>
                </div>
              </template>
              <template slot="persentase_omset" slot-scope="row">
                <div class="mb-1">
                  <small class="d-block text-dark">Sudah</small>
                  {{ toPercent(row.item.omset, row.item.total_peserta) }}
                </div>
                <div class="line-divider"></div>
                <div>
                  <small class="d-block text-dark">Belum</small>
                  {{ toPercent(belumInput(row.item.omset, row.item.total_peserta), row.item.total_peserta) }}
                </div>
              </template>
              <template slot="aset" slot-scope="row">
                <div class="mb-1">
                  <small class="d-block text-dark">Sudah</small>
                  <b-link @click.stop="detailPeserta({skpd:row.item.kode_skpd, jenis:'aset', status:1})">{{ row.item.aset }}</b-link>
                </div>
                <div class="line-divider"></div>
                <div>
                  <small class="d-block text-dark">Belum</small>
                  <b-link @click.stop="detailPeserta({skpd:row.item.kode_skpd, jenis:'aset', status:0})">{{ belumInput(row.item.aset, row.item.total_peserta) }}</b-link>
                </div>
              </template>
              <template slot="persentase_aset" slot-scope="row">
                <div class="mb-1">
                  <small class="d-block text-dark">Sudah</small>
                  {{ toPercent(row.item.aset, row.item.total_peserta) }}
                </div>
                <div class="line-divider"></div>
                <div>
                  <small class="d-block text-dark">Belum</small>
                  {{ toPercent(belumInput(row.item.aset, row.item.total_peserta), row.item.total_peserta) }}
                </div>
              </template>
              <template slot="tenaga_kerja" slot-scope="row">
                <div class="mb-1">
                  <small class="d-block text-dark">Sudah</small>
                  <b-link @click.stop="detailPeserta({skpd:row.item.kode_skpd, jenis:'tenaga_kerja', status:1})">{{ row.item.tenaga_kerja }}</b-link>
                </div>
                <div class="line-divider"></div>
                <div>
                  <small class="d-block text-dark">Belum</small>
                  <b-link @click.stop="detailPeserta({skpd:row.item.kode_skpd, jenis:'tenaga_kerja', status:0})">{{ belumInput(row.item.tenaga_kerja, row.item.total_peserta) }}</b-link>
                </div>
              </template>
              <template slot="persentase_tenaga_kerja" slot-scope="row">
                <div class="mb-1">
                  <small class="d-block text-dark">Sudah</small>
                  {{ toPercent(row.item.tenaga_kerja, row.item.total_peserta) }}
                </div>
                <div class="line-divider"></div>
                <div>
                  <small class="d-block text-dark">Belum</small>
                  {{ toPercent(belumInput(row.item.tenaga_kerja, row.item.total_peserta), row.item.total_peserta) }}
                </div>
              </template>
              <template slot="FOOT_skpd" slot-scope="scope">TOTAL</template>
              <template slot="FOOT_total_peserta" slot-scope="scope">
                {{ totalPeserta }}
              </template>
              <template slot="FOOT_belum_input" slot-scope="scope">
                {{ totalBelumInput }}
              </template>
              <template slot="FOOT_omset" slot-scope="scope">&nbsp;</template>
              <template slot="FOOT_aset" slot-scope="scope">&nbsp;</template>
              <template slot="FOOT_tenaga_kerja" slot-scope="scope">&nbsp;</template>
              <template slot="FOOT_persentase_omset" slot-scope="scope">&nbsp;</template>
              <template slot="FOOT_persentase_aset" slot-scope="scope">&nbsp;</template>
              <template slot="FOOT_persentase_tenaga_kerja" slot-scope="scope">&nbsp;</template>
            </b-table>
            <div class="w-75 text-center mx-auto mt-4">
              <b-alert variant="info" class="pulse mb-0" show>
                <div class="d-flex">
                  <div class="p-1"><i class="fe fe-info"></i></div>
                  <div class="small p-1">
                    <div>Capaian input indikator keberhasilan didapatkan dari peserta yang memiliki <strong>profil usaha</strong> dan pendaftaran sudah tervalidasi</div>
                  </div>
                </div>
              </b-alert>
            </div>
          </b-card-body>
        </b-card>
      </b-col>
      <b-col lg="12">
        <omset-indikator :tahun="tahun"></omset-indikator>
      </b-col>
      <b-col lg="12">
        <aset-indikator :tahun="tahun"></aset-indikator>
      </b-col>
      <b-col lg="8">
        <tenaga-kerja-indikator :tahun="tahun"></tenaga-kerja-indikator>
      </b-col>
      <b-col lg="4">
        <b-card ref="chartIndikatorPersentase">
          <b-card-title><h5 class="text-center">CAPAIAN INPUT</h5></b-card-title>
          <ve-loading :active="loadingSeriesIndikatorPersentase" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <figure>
            <chart
              :options="series_indikator_persentase"
              :init-options="initOptions"
              ref="piePersentase"
              :theme="theme"
              autoresize
            ></chart>
          </figure>
        </b-card>
      </b-col>
    </b-row>
    <section ref="pivotSkpd" v-if="pivotActive">
      <b-row class="mt-3">
        <b-col>
          <b-card>
            <pivot
              ref="pvtSkpd"
              table-id="tablePivotSkpd"
              :data="asyncDataSkpd"
              :fields="fieldSkpd"
              :row-fields="rowFieldSkpd"
              :col-fields="colFieldSkpd"
              :reducer="reducerSkpd"
              :default-show-settings="defaultShowSettings"
              :is-data-loading="loadingPivotSkpd"
              :show-total="showTotalSkpd"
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
              <template slot="skpd_HEADER" slot-scope="{ value }">
                <b-link @click.stop="pilihSkpd(value)" :disabled="linkStatus">{{ getNama(value) }}</b-link>
              </template>
              <template slot="kelompok_sasaran_HEADER" slot-scope="{ value }">
                {{ getNama(value) }}
              </template>
              <template slot="indikator_HEADER" slot-scope="{ value }">
                {{ getNama(value) }}
              </template>
              <template slot="totalHEADER" slot-scope="{ value }">
                {{ value }}
              </template>
              <template slot="totalFOOTER" slot-scope="{ value }">
                {{ value }}
              </template>
              <template slot="rowTOTAL" slot-scope="{ value }">
                {{ value.value }}
              </template>
              <template slot="colTOTAL" slot-scope="{ value }">
                {{ value.value }}
              </template>
              <template slot="tahapan_HEADER" slot-scope="{ value }">
                {{ getNama(value) }}
              </template>
              <template slot="value" slot-scope="{ value }">
                <b-link @click.stop="lihatPeserta(value)">{{ value.value.toLocaleString() }}</b-link>
              </template>
            </pivot>
            <div v-if="showUkpd">
              <b-button @click.stop="tampilkanSkpd">&lt;&lt; Tampilkan SKPD</b-button>
            </div>
          </b-card>
        </b-col>
      </b-row>
    </section>
  </section>
</template>

<script>
import ECharts from 'vue-echarts'
import 'echarts/lib/chart/pie'
import 'echarts/theme/macarons'
import * as series from '@/frontend/data/indikator'
import moment from 'moment'

import Pivot from '../Plugins/PivotTable/Pivot'
import PivotTable from '../Plugins/PivotTable/PivotTable'
import Hashids from 'hashids'
import OmsetIndikator from '@/backend/components/dashboard/_indikator/OmsetIndikator.vue'
import AsetIndikator from '@/backend/components/dashboard/_indikator/AsetIndikator.vue'
import TenagaKerjaIndikator from '@/backend/components/dashboard/_indikator/TenagaKerjaIndikator.vue'

export default {
  name: 'DashboardIndikator',
  components: {
    chart: ECharts,
    Pivot,
    PivotTable,
    OmsetIndikator,
    AsetIndikator,
    TenagaKerjaIndikator,
  },
  data() {
    return {
      theme: 'shine',
      tahun: null,
      initOptions: {
        renderer: 'canvas'
      },
      loadingSeriesIK: false,
      loadingSeriesIndikatorPersentase: false,
      loadingPivotSkpd: false,
      series_by_ik: {}, //ik
      series_indikator_persentase: {}, //persentase,

      pivotActive: false,
      showTotalSkpd: true,
      showUkpd: false,
      asyncDataSkpd: [],
      linkStatus:false,

      fieldsIndikator: [
        {
          key: 'skpd',
          label: 'SKPD',
          sortable: true
        },
        {
          key: 'total_peserta',
          label: 'Jumlah',
          sortable: true,
          class: 'text-right fw-bold align-middle',
        },
        {
          key: 'belum_input',
          label: 'Belum Input',
          sortable: true,
          class: 'text-right fw-bold align-middle',
        },
        {
          key: 'omset',
          label: 'Omset',
          sortable: true,
          class: 'text-right text-danger',
        },
        {
          key: 'persentase_omset',
          label: 'Persentase',
          sortable: true,
          class: 'text-right text-danger',
        },
        {
          key: 'aset',
          label: 'Aset',
          sortable: true,
          class: 'text-right text-primary',
        },
        {
          key: 'persentase_aset',
          label: 'Persentase',
          sortable: true,
          class: 'text-right text-primary',
        },
        {
          key: 'tenaga_kerja',
          label: 'Tenaga kerja',
          sortable: true,
          class: 'text-right text-success',
        },
        {
          key: 'persentase_tenaga_kerja',
          label: 'Persentase',
          sortable: true,
          class: 'text-right text-success',
        },
      ],
      visibleRows: [],
      filters: [],
      selectedFilter: null,
      filterStatus: true,
      fieldSkpd: [
        {
          getter: item =>{
            let jumlah = 'Jumlah'
            return JSON.stringify({ tipe:'jumlah', kode: item.jumlah, nama: jumlah })
          },
          label: 'Jumlah',
          headerSlotName: 'jumlah_HEADER'
        },
        {
          getter: item =>{
            let jk = item.gender == 'L' || item.gender == 1 ? 'Laki-laki' : 'Perempuan'
            return JSON.stringify({ tipe:'gender', kode: item.gender, nama: jk })
          },
          label: 'Jenis Kelamin',
          headerSlotName: 'gender_HEADER'
        },
        {
          getter: item =>{
            let nama = item.kelompok_sasaran_urutan + '. ' + item.kelompok_sasaran
            return JSON.stringify({ tipe:'kelompok_sasaran', kode: item.kelompok_sasaran_urutan, nama: nama })
          },
          label: 'Harapan Bergabung',
          headerSlotName: 'kelompok_sasaran_HEADER'
        }
      ],
      rowFieldSkpd: [
        {
          getter: item => {
            return JSON.stringify({ tipe:'skpd', kode: item.kode_skpd, nama: item.skpd })
          },
          label: 'SKPD',
          showHeader: true,
          headerSlotName: 'skpd_HEADER'
        }
      ],
      colFieldSkpd: [
        {
          getter: item =>{
            let indikator = item.gender == 'L' || item.gender == 1 ? 'Laki-laki' : 'Perempuan'
            return JSON.stringify({ tipe:'gender', kode: item.gender, nama: indikator })
          },
          label: 'Jenis Kelamin',
          headerSlotName: 'gender_HEADER'
        },
        {
          getter: item => {
            let nama = item.urutan_tahapan + '.' + item.tahapan
            return JSON.stringify({ tipe:'tahapan', kode: item.urutan_tahapan, nama: nama })
          },
          label: 'Tahapan PKT',
          headerSlotName: 'tahapan_HEADER'
        }
      ],
      defaultShowSettings: false,
      reducerSkpd: (sum, item) => {
        return sum + item.jumlah
      },
      layout:{
        footer:true
      }
    }
  },
  computed: {
    totalPeserta: function() {
      return this.visibleRows.reduce((accum, item) => {
        return accum + parseFloat(item.total_peserta)
      }, 0.00)
    },
    totalBelumInput: function() {
      return this.visibleRows.reduce((accum, item) => {
        let belum = parseFloat(item.total_peserta) - parseFloat(item.sudah_input)
        return accum + parseFloat(belum)
      }, 0.00)
    }
  },
  watch: {
    selectedFilter(newVal) {
      this.tahun = this.selectedFilter
      this.loadIndikator(true)
    }
  },
  created() {
    this.getFilters()
    this.loadIndikator()
  },
  methods: {
    onSubmit() {
      this.loadIndikator(true)
    },
    onFilter() {
      this.tahun = this.selectedFilter
      this.loadIndikator(true)
    },
    detailPeserta(item) {
      const tahun = { tahun:this.tahun }
      const param = { ...item, ...tahun }

      const encParam = this.encryptParams(JSON.stringify(param))

      this.$router.push({name: 'peserta_capaian_indikator', params: {args: encParam}})
    },
    toPercent(value, total_peserta) {
      let count = Math.floor(value/total_peserta*100)
      let percent = !isNaN(count) ? count.toFixed(0) : 0;
      return !isNaN(percent) ? percent + " %" : parseFloat(percent) + " %";
    },
    belumInput(value, total_peserta) {
      return !isNaN(total_peserta - value) ? total_peserta-value : 0
    },
    getNama(item) {
      var data = JSON.parse(item)
      return data.nama
    },
    loadIndikator(submit=false) {
      let vm = this
      if (submit == false) {
        this.tahun = this.filterSelected=='all' ? this.filterSelected : moment().format('YYYY')
      }

    //persentase
      this.loadingSeriesIndikatorPersentase = true
      this.$http.get(
        route('admin.dashboard.indikator_keberhasilan_persentase', {
          tahun: this.tahun
        })
      ).then(persentase => {
        vm.series_indikator_persentase = series.getIndikatorPersentase(persentase.data, this.tahun)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesIndikatorPersentase = false)

      // pivot
      if(this.pivotActive) {
        if(this.$app.user.is_admin_skpd && !this.$app.user.is_admin_umkm){
          this.loadingPivotSkpd = true
          this.$http.get(
            route('admin.dashboard.pivot_indikator_keberhasilan_ukpd', [this.$app.user.profil.skpd.kode, this.tahun])
          ).then(pivot_skpd => {
            vm.asyncDataSkpd = pivot_skpd.data
            if(!this.$app.user.profil.skpd.is_skpd){
              vm.linkStatus = true
            }
          }).catch(error => {
            vm.$app.error(error)
          }).finally(()=> vm.loadingPivotSkpd = false)
        }
        else {
          this.loadingPivotSkpd = true
          this.$http.get(
            route('admin.dashboard.pivot_indikator_keberhasilan_skpd', this.tahun)
          ).then(pivot_skpd => {
            vm.asyncDataSkpd = pivot_skpd.data
          }).catch(error => {
            vm.$app.error(error)
          }).finally(()=> vm.loadingPivotSkpd = false)
        }
      }

      //tempPivot
      if(this.$app.user.is_admin_skpd && !this.$app.user.is_admin_umkm){
        this.loadingPivotSkpd = true
        this.$http.get(
          route('admin.dashboard.pivot_indikator_keberhasilan_ukpd', [this.$app.user.profil.skpd.kode, this.tahun])
        ).then(pivot_skpd => {
          vm.asyncDataSkpd = pivot_skpd.data
          if(!this.$app.user.profil.skpd.is_skpd){
            vm.linkStatus = true
          }
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingPivotSkpd = false)
      }
      else {
        this.loadingPivotSkpd = true
        this.$http.get(
          route('admin.dashboard.pivot_indikator_keberhasilan_skpd', {tahun:this.tahun})
        ).then(pivot_skpd => {
          vm.asyncDataSkpd = pivot_skpd.data
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingPivotSkpd = false)
      }
    },
    encryptParams(str){
      let salt = btoa(this.$app.appName);
      const hashids = new Hashids(salt, 5) // pad to length 10
      var hex = Buffer(str).toString('hex');
      let encoded = hashids.encodeHex(hex)
      return encoded
    },
    async getFilters(){
      let { data } = await this.$http.get(
        this.$app.route(`admin.filters`)
      )

      this.filters = data
      let cy = _.filter(data, { 'cy': true }).map(v => v.value)
      this.selectedFilter = cy?.pop()
      this.tahun = cy?.pop()
    },
  }
}
</script>

<style>
.echarts {
  width: auto !important;
  height: 380px;
}
a.disabled:hover {
  text-decoration: none;
}
.rounded-card {
  border-radius: 1rem;
}
.width-max{
  max-width: 100% !important;
}
</style>
