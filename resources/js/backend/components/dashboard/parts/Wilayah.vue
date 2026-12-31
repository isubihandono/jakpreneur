<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="map-marker-alt"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Persebaran Peserta Berdasarkan Alamat KTP</div>
      </div>
    </div>
    <b-container ref="pivotWilayah" class="mb-4 mt-4">
      <loading
        v-if="loadingPivotWilayah"
        :loading="loadingPivotWilayah"
        :counts="8"
        width="400"
        height="295"
        type="dashboard-wilayah">
      </loading>
      <template v-else>
        <b-row class="mt-5">
          <b-col class="with-scroll">
            <pivot
              table-id="tablePivotWilayah"
              :data="asyncDataWilayah"
              :fields="fieldWilayah"
              :row-fields="rowFieldWilayah"
              :col-fields="colFieldWilayah"
              :reducer="reducerWilayah"
              :default-show-settings="defaultShowSettings"
              :is-data-loading="loadingPivotWilayah"
              :show-total="showTotalWilayah"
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
                <b-link v-if="getKode(value) != null" @click.stop="pilihWilayah(value)">{{ getNama(value) }}</b-link>
                <span v-else>{{ getNama(value) }}</span>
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
              <template slot="value" slot-scope="{ value }">
                <span>{{ value.value.toLocaleString('id-ID') }}</span>
              </template>
            </pivot>
            <div v-if="showWilayah">
              <b-button size="sm" variant="outline-secondary" @click.stop="tampilkanWilayah">&lt;&lt; Tampilkan Semua Wilayah</b-button>
            </div>
          </b-col>
        </b-row>
      </template>
    </b-container>
  </div>
</template>

<script>
import Pivot from '@/backend/components/Plugins/PivotTable/Pivot'
import PivotTable from '@/backend/components/Plugins/PivotTable/PivotTable'
import Loading from "@/backend/components/Loading"

export default {
  name: 'Wilayah',
  components: {
    Pivot,
    PivotTable,
    Loading
  },
  data() {
    return {
      asyncDataWilayah: [],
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
      colFieldWilayah: [],
      reducerWilayah: (sum, item) => sum + parseInt(item.jumlah),
      defaultShowSettings: false,
      loadingPivotWilayah: false,
      showTotalWilayah: false,
      showWilayah: false,
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      let vm = this
      this.loadingPivotWilayah = true
      this.$http.get(
        route('admin.dashboard.peserta_address', ['prop'])
      ).then(wilayah => {
        vm.asyncDataWilayah = wilayah.data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingPivotWilayah = false )
    },
    getKode(item) {
      var data = JSON.parse(item)
      return data.kode
    },
    getNama(item) {
      var data = JSON.parse(item)
      return data.nama
    },
    async pilihWilayah(item) {
      var wilayah = JSON.parse(item)
      this.loadingPivotWilayah = true

      let { data } = await this.$http.get(
        route('admin.dashboard.peserta_address', {
          jenis: wilayah.kode,
          filter: wilayah.nama,
        })
      )

      this.asyncDataWilayah = data
      this.loadingPivotWilayah = false
      this.showWilayah = true
      if (wilayah.kode == '') this.showWilayah = false
    },
    async tampilkanWilayah() {
      this.loadingPivotWilayah = true

      let url = '';
      if(this.$app.user.is_admin_skpd){
        url =
          route('admin.dashboard.peserta_address', {
            kode: this.$app.user.profil.skpd.kode,
            jenis: 'prop'
          })
      }
      else {
        url =
          route('admin.dashboard.peserta_address', {
            jenis: 'prop'
          })
      }

      let { data } = await this.$http.get(url)

      this.asyncDataWilayah = data
      this.loadingPivotWilayah = false
      this.showWilayah = false
    },
    scrollHandle(evt) {},
  }
}
</script>

<style lang="scss">
  .with-scroll {
    position: relative;
    margin: auto;
    width: 98%;
    max-height: 26.5rem;
    overflow-y: auto;

    &:hover {
      &::-webkit-scrollbar{
        background-color: rgba(230, 230, 230, .8);
        &:hover {
          background-color: rgba(230, 230, 230, 1);
        }
      }
      &::-webkit-scrollbar-track {
        box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.1);
        background-color: rgba(230, 230, 230, .8);

        &:hover {
          background-color: rgba(230, 230, 230, 1);
        }
      }
      &::-webkit-scrollbar-thumb {
        box-shadow: inset 0 0 6px rgba(0, 0, 0, .1);
        background-color: rgba(115, 115, 115, .3);

        &:hover {
          background-color: rgba(115, 115, 115, .5);
        }
      }
    }

    &::-webkit-scrollbar {
      width: .6rem;
      background-color: rgba(230, 230, 230, 0);

      &:hover {
        background-color: rgba(230, 230, 230, 0);
      }
    }

    &::-webkit-scrollbar-track {
      border-radius: 1.5rem;
      background-color: rgba(230, 230, 230, 0);

      &:hover {
        background-color: rgba(230, 230, 230, 0);
      }
    }

    &::-webkit-scrollbar-thumb {
      border-radius: 1.5rem;
      background-color: rgba(115, 115, 115, 0);

      &:hover {
        background-color: rgba(115, 115, 115, 0);
      }
    }
  }
</style>
