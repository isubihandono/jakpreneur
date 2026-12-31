<template>
  <section>
    <b-card>
      <b-container ref="pivotSkpdRealisasi">
        <h2>PIVOT (ALPHA)</h2>
        <b-row class="mt-3 mb-3">
          <b-col>
            <pivot
              ref="pvtSkpdRealisasi"
              table-id="tablePivotSkpdRealisasi"
              :data="asyncDataSkpdRealisasi"
              :fields="fieldSkpd"
              :row-fields="rowFieldSkpd"
              :col-fields="colFieldSkpd"
              :reducer="reducerSkpd"
              :default-show-settings="defaultShowSettings"
              :is-data-loading="loadingPivotSkpdRealisasi"
              :show-total="showTotalSkpdRealisasi"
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
              <template slot="gender_HEADER" slot-scope="{ value }">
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
                <b-link @click.stop="lihatPesertaRealisasi(value)">{{ value.value.toLocaleString() }}</b-link>
              </template>
            </pivot>
            <div v-if="showUkpdRealisasi">
              <b-button @click.stop="tampilkanSkpdRealisasi">&lt;&lt; Tampilkan SKPD</b-button>
            </div>
          </b-col>
        </b-row>
      </b-container>
      <b-container ref="pivotWilayahRealisasi" class="mb-4">
        <b-row class="mt-3">
          <b-col>
            <pivot
              table-id="tablePivotWilayahRealisasi"
              :data="asyncDataWilayahRealisasi"
              :fields="fieldWilayah"
              :row-fields="rowFieldWilayah"
              :col-fields="colFieldWilayah"
              :reducer="reducerWilayah"
              :default-show-settings="defaultShowSettings"
              :is-data-loading="loadingPivotWilayahRealisasi"
              :show-total="showTotalWilayahRealisasi"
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
              <template slot="wilayah_HEADER" slot-scope="{ value }">
                <b-link @click.stop="pilihWilayahRealisasi(value)">{{ getNama(value) }}</b-link>
              </template>
              <template slot="kelompok_sasaran_HEADER" slot-scope="{ value }">
                {{ getNama(value) }}
              </template>
              <template slot="gender_HEADER" slot-scope="{ value }">
                {{ getNama(value) }}
              </template>
              <template slot="tahapan_HEADER" slot-scope="{ value }">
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
              <template slot="value" slot-scope="{ value }">
                <b-link v-if="value.value > 0" @click.stop="lihatPesertaRealisasi(value)">{{ value.value.toLocaleString() }}</b-link>
                <span v-else>{{ value.value.toLocaleString() }}</span>
              </template>
            </pivot>
            <div v-if="showWilayahRealisasi">
              <b-button @click.stop="tampilkanWilayahRealisasi">&lt;&lt; Tampilkan Wilayah</b-button>
            </div>
          </b-col>
        </b-row>
      </b-container>
    </b-card>
  </section>
</template>

<script>
import Pivot from '../Plugins/PivotTable/Pivot'
import PivotTable from '../Plugins/PivotTable/PivotTable'
import { log } from 'util';
import moment from 'moment'

export default {
  name: 'DashboardPivot',
  components: {
    Pivot,
    PivotTable
  },
  props: [ 'tahun', 'proses'],
  data() {
    return {
      loadingPivotSkpdRealisasi: false,
      loadingPivotWilayahRealisasi: false,
      showTotalSkpdRealisasi: true,
      showTotalWilayahRealisasi: true,
      asyncDataSkpdRealisasi: [],
      asyncDataWilayahRealisasi: [],
      showUkpdRealisasi: false,
      showWilayahRealisasi: false,
      linkStatus:false,
      fieldSkpd: [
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
          getter: item => {
            let nama = item.urutan_tahapan + '.' + item.tahapan
            return JSON.stringify({ tipe:'tahapan', kode: item.urutan_tahapan, nama: nama })
          },
          label: 'Tahapan PKT',
          headerSlotName: 'tahapan_HEADER'
        }
      ],
      reducerSkpd: (sum, item) => {
        return sum + item.jumlah
      },
      fieldWilayah: [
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
      rowFieldWilayah: [
        {
          getter: item => {
            return JSON.stringify({ tipe:'lokasi', kode: item.sub_lokasi, nama: item.lokasi })
          },
          label: 'Wilayah',
          showHeader: true,
          headerSlotName: 'wilayah_HEADER'
        }
      ],
      colFieldWilayah: [
        {
          getter: item => {
            let nama = item.urutan_tahapan + '.' + item.tahapan
            return JSON.stringify({ tipe:'tahapan', kode: item.urutan_tahapan, nama: nama })
          },
          label: 'Tahapan PKT',
          headerSlotName: 'tahapan_HEADER'
        }
      ],
      reducerWilayah: (sum, item) => sum + item.jumlah,
      defaultShowSettings: false,
      layout:{
        footer:true
      }
    }
  },
  computed:{
    isProses() {
      return this.proses
    }
  },
  created(){
    this.loadData()
  },
  methods: {
    loadData(){
      let vm = this

      if(this.$app.user.is_admin_skpd && !this.$app.user.is_admin_umkm){
        this.loadingPivotSkpdRealisasi = true
        this.$http.get(
          route('admin.dashboard.peserta_pivot_ukpd_realisasi', [this.$app.user.profil.skpd.kode, this.tahun])
        ).then(pivot_skpd => {
          vm.asyncDataSkpdRealisasi = pivot_skpd.data
          if(!this.$app.user.profil.skpd.is_skpd){
            vm.linkStatus = true
          }
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingPivotSkpdRealisasi = false)
      }
      else {
        this.loadingPivotSkpdRealisasi = true
        this.$http.get(
          route('admin.dashboard.peserta_pivot_skpd_realisasi', this.tahun)
        ).then(pivot_skpd => {
          vm.asyncDataSkpdRealisasi = pivot_skpd.data
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingPivotSkpdRealisasi = false)
      }

      this.loadingPivotWilayahRealisasi = true
      this.$http.get(
        route('admin.dashboard.peserta_pivot_wilayah_realisasi', ['prop', this.tahun])
      ).then(wilayah => {
        vm.asyncDataWilayahRealisasi = wilayah.data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingPivotWilayahRealisasi = false)
    },
    getNama(item) {
      var data = JSON.parse(item)
      return data.nama
    },
    async tampilkanSkpdRealisasi() {
      this.loadingPivotSkpdRealisasi = true

      let { data } = await this.$http.get(
        route('admin.dashboard.peserta_pivot_skpd_realisasi', this.tahun)
      )

      this.asyncDataSkpdRealisasi = data
      this.loadingPivotSkpdRealisasiRealisasi = false
      this.showUkpd = false
    },
    async pilihWilayahRealisasi(item) {
      var wilayah = JSON.parse(item)
      this.loadingPivotWilayahRealisasi = true

      let { data } = await this.$http.get(
        route('admin.dashboard.peserta_pivot_wilayah_realisasi', {
          jenis: wilayah.kode,
          filter: wilayah.nama,
          tahun: this.tahun
        })
      )

      this.asyncDataWilayahRealisasi = data
      this.loadingPivotWilayahRealisasi = false
      this.showWilayah = true
      if (wilayah.kode == '') this.showWilayahRealisasi = false
    },
    async tampilkanWilayahRealisasi() {
      this.loadingPivotWilayahRealisasi = true

      let url = '';
      if(this.$app.user.is_admin_skpd){
        url =
          route('admin.dashboard.peserta_pivot_wilayah_realisasi', {
            kode: this.$app.user.profil.skpd.kode,
            jenis: 'prop',
            tahun: this.tahun
          })
      }
      else {
        url =
          route('admin.dashboard.peserta_pivot_wilayah_realisasi', {
            jenis: 'prop',
            tahun: this.tahun
          })
      }

      let { data } = await this.$http.get(url)

      this.asyncDataWilayahRealisasi = data
      this.loadingPivotWilayahRealisasi = false
      this.showWilayahRealisasi = false
    }
  }

}
</script>

<style>

</style>
