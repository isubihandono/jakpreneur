<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="building"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Peserta Yang Sudah Di Identifikasi Tiap SKPD</div>
      </div>
    </div>
    <b-container ref="pivotSkpd" class="mb-4 mt-4">
      <loading
        v-if="loadingPivotSkpd"
        :loading="loadingPivotSkpd"
        :counts="8"
        width="400"
        height="295"
        type="dashboard-wilayah"
      >
      </loading>
      <template v-else>
        <b-row class="mt-5">
          <b-col class="no-scroll">
            <pivot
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
              show-settings-text="Tampilkan Setting Skpd"
            >
              <template slot="loading" slot-scope="loading">
                <div class="d-flex justify-content-center overflow-hidden">
                  <div
                    class="spinner-border jakpreneur-color m-5"
                    style="width: 3rem; height: 3rem;"
                    role="status"
                  >
                    <span class="sr-only">Loading...</span>
                  </div>
                </div>
              </template>
              <template slot="skpd_HEADER" slot-scope="{ value }">
                <b-link
                  v-if="!showSkpd"
                  @click.stop="pilihSkpd(value)"
                  :disabled="linkStatus"
                >{{ getNama(value) }}</b-link
                >
                <span v-else>{{ getNama(value) }}</span>
              </template>
              <template slot="totPesertaIden_HEADER" slot-scope="{ value }">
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
            <div v-if="showSkpd">
              <b-button
                size="sm"
                variant="outline-secondary"
                @click.stop="tampilkanSkpd"
              >&lt;&lt; Tampilkan Semua Skpd</b-button
              >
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
import Loading from '@/backend/components/Loading'

export default {
  name: 'PivotSkpd',
  components: {
    Pivot,
    PivotTable,
    Loading
  },
  data() {
    return {
      asyncDataSkpd: [],
      linkStatus: false,
      fieldSkpd: [],
      rowFieldSkpd: [
        {
          getter: item => {
            return JSON.stringify({
              tipe: 'skpd',
              kode: item.sid,
              nama: item.skpd
            })
          },
          label: 'Skpd',
          showHeader: true,
          headerSlotName: 'skpd_HEADER'
        }
      ],
      colFieldSkpd: [
        {
          getter: item => {
            let status = item.status
            return JSON.stringify({
              tipe: 'sudah_identifikasi',
              nama: status
            })
          },
          label: 'Peserta Identifikasi',
          headerSlotName: 'totPesertaIden_HEADER'
        }
      ],
      reducerSkpd: (sum, item) => sum + parseInt(item.jumlah),
      defaultShowSettings: false,
      loadingPivotSkpd: false,
      showTotalSkpd: false,
      showSkpd: false
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      let vm = this
      this.loadingPivotSkpd = true
      this.$http
        .get(route('admin.dashboard-identifikasi.identifikasi_pivot_skpd'))
        .then(skpd => {
          vm.asyncDataSkpd = skpd.data
        })
        .catch(error => {
          vm.$app.error(error)
        })
        .finally(() => (vm.loadingPivotSkpd = false))
    },
    getKode(item) {
      var data = JSON.parse(item)
      return data.sid
    },
    getNama(item) {
      var data = JSON.parse(item)
      return data.nama
    },
    async pilihSkpd(item) {
      var skpd = JSON.parse(item)
      this.loadingPivotSkpd = true

      let { data } = await this.$http.get(
        route('admin.dashboard-identifikasi.identifikasi_pivot_ukpd', {
          skpd: skpd.kode
        })
      )

      this.asyncDataSkpd = data
      this.loadingPivotSkpd = false
      this.showSkpd = true
      if (skpd.kode == '') this.showSkpd = false
    },
    async tampilkanSkpd() {
      this.loadingPivotSkpd = true

      let url = ''
      if (this.$app.user.is_super_admin) {
        url = route('admin.dashboard-identifikasi.identifikasi_pivot_skpd')
      } else {
        if (this.$app.user.is_admin_skpd) {
          url = route('admin.dashboard-identifikasi.identifikasi_pivot_skpd', {
            kode: this.$app.user.profil.skpd.kode
          })
        }
        else {
          url = route('admin.dashboard-identifikasi.identifikasi_pivot_skpd', {
            kode: this.$app.user.profil.skpd.kode
          })
        }
      }

      let { data } = await this.$http.get(url)
      if (this.$app.user.profil) {
        if (!this.$app.user.profil.skpd.is_skpd) {
          this.linkStatus = true
        }
      }

      this.asyncDataSkpd = data
      this.loadingPivotSkpd = false
      this.showSkpd = false
    },
    scrollHandle(evt) {}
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
    &::-webkit-scrollbar {
      background-color: rgba(230, 230, 230, 0.8);
      &:hover {
        background-color: rgba(230, 230, 230, 1);
      }
    }
    &::-webkit-scrollbar-track {
      box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.1);
      background-color: rgba(230, 230, 230, 0.8);

      &:hover {
        background-color: rgba(230, 230, 230, 1);
      }
    }
    &::-webkit-scrollbar-thumb {
      box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.1);
      background-color: rgba(115, 115, 115, 0.3);

      &:hover {
        background-color: rgba(115, 115, 115, 0.5);
      }
    }
  }

  &::-webkit-scrollbar {
    width: 0.6rem;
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
