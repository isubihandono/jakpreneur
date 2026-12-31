<template>
  <div>
    <b-form @submit.prevent="onSave">
      <b-row>
        <b-col xl="12">
          <b-card>
            <b-row class="my-3">
              <b-col>
                <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <b-table
                  ref="datatable"
                  striped
                  bordered
                  show-empty
                  responsive
                  no-local-sorting
                  :empty-text="$t('labels.datatables.no_results')"
                  :empty-filtered-text="$t('labels.datatables.no_matched_results')"
                  :fields="fields"
                  :items="loadDataPeserta"
                >
                  <template slot="nomor" slot-scope="row">
                    <span>{{ row.index + 1 }}.</span>
                  </template>
                  <template slot="peserta" slot-scope="row">
                    <ul>
                      <li v-for="item in row.value" :key="item.nama">{{ item.peserta.nama }} (NIK: {{ item.peserta.nik }})</li>
                    </ul>
                  </template>
                  <template slot="pelatihan" slot-scope="row">
                    <span class="font-weight-bold" v-text="row.value.nama"></span>
                    <p class="my-0 small">Penyelenggara: <span class="font-weight-bold">{{ row.value.skpd.nama }}</span></p>
                    <p class="my-0 small">Lokasi Pelatihan: <span class="font-weight-bold">{{ row.value.lokasi }}</span></p>
                  </template>
                  <template slot="jadwal" slot-scope="row">
                    <b-form-radio-group
                      :id="'jadwal'+row.index"
                      v-if="adaJadwal(row.value)"
                      v-model="model[row.index].pelatihan_angkatan_id"
                      stacked
                      required
                      @change="cekKuotaAngkatan(row.value,row.index,$event)"
                    >
                      <b-form-radio
                        v-for="item in row.value"
                        :key="item.nama"
                        :value="item.id"
                      >{{ item.nama }} ({{ item.mulai }} s/d {{ item.selesai }}) <small class="font-weight-bold">Tersedia {{ item.sisa_kuota }} dari total kuota {{ item.kuota }}</small></b-form-radio>
                    </b-form-radio-group>
                    <b-form-group v-else>
                      <b-input class="hide-me" :required="!model[row.index].pelatihan_angkatan_id"></b-input>
                      Tidak ada jadwal pelatihan yang aktif <small class="font-italic">--yaitu jadwal pelatihan sudah terlewati dan belum ada jadwal pelatihan berikutnya</small>
                    </b-form-group>
                  </template>
                  <template slot="pendamping" slot-scope="row">
                    <b-form-radio-group
                      :id="'pendamping'+row.index"
                      v-model="model[row.index].pendamping_id"
                      stacked
                      required
                    >
                      <b-form-radio
                        v-for="item in row.value"
                        :key="item.nama"
                        :value="item.id"
                        :disabled="item.sisa_kuota <= 0"
                      >{{ item.nama }} <small class="font-weight-bold">(Tersedia {{ item.sisa_kuota }} dari total kuota {{ item.kuota_peserta }})</small></b-form-radio>
                    </b-form-radio-group>
                  </template>
                </b-table>
              </b-col>
            </b-row>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                >Simpan</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </b-form>
  </div>
</template>

<script>
export default {
  name: 'JadwalPendampingPesertaForm',
  props: {
    action: {
      type: String,
      default: null
    },
    ids: {
      type: Array,
      default: () => {}
    }
  },
  data() {
    return {
      pending: false,
      model: [],
      fields: [
        { key: 'nomor', label: 'No', class: 'text-right' },
        {
          key: 'peserta',
          label: 'Peserta',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'pelatihan',
          label: 'Pelatihan',
          sortable: true
        },
        {
          key: 'jadwal',
          label: 'Jadwal Pelatihan',
          class: 'text-left',
          sortable: true
        },
        // {
        //   key: 'pendamping',
        //   label: 'Petugas Pendamping',
        //   class: 'text-left',
        //   sortable: false
        // }
      ]
    }
  },
  methods: {
    loadDataPeserta(ctx) {
      let vm = this
      vm.pending = true
      try {
        let formData = this.$app.objectToFormData({ ids: this.ids })
        let promise = this.$http.post(
          this.$app.route('admin.pemberkasan-verified.peserta_pelatihan'),
          formData
        )

        return promise
          .then(data => {
            vm.pending = false
            vm.model = data.data.map(itm => {
              return {
                pelatihan_id: itm.pelatihan.id,
                peserta: itm.peserta.map(p => { return p.id }),
                pelatihan_angkatan_id: null,
                pendamping_id: null
              }
            })
            return data.data
          })
          .catch(error => {
            vm.pending = false
            vm.$app.error(error)
            return []
          })
      } catch (error) {
        vm.pending = false
      }
    },
    async onSave() {
      this.pending = true
      let router = this.$router
      let action = this.$app.route('admin.pemberkasan-verified.store')
      let formData = this.$app.objectToFormData(this.model)

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false

        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
        }
      } catch (e) {
        this.pending = false

        // Validation errors
        if (e.response.status === 422) {
          this.validation = e.response.data
          return
        }

        // session expire errors
        if (e.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          window.location.href = '/login'
          return
        }

        this.$app.error(e)
      }
    },
    adaJadwal(jadwal) {
      if (jadwal === null) return false
      return jadwal.length > 0
    },
    cekKuotaAngkatan(data,idx,value) {
      let vm = this
      let jumlah_peserta = this.model[idx].peserta.length
      let jadwal = data.filter(item => {
        return item.id == value
      })

      if (jadwal.length > 0 && jumlah_peserta > jadwal[0].sisa_kuota) {
        vm.$app.alert.warning('Kuota peserta di jadwal pelatihan tersebut tidak mencukupi!')
        vm.$nextTick(()=>{
          vm.model[idx].pelatihan_angkatan_id = null
        })
      }
    },
    cekKuotaPendamping(data,idx,value) {
      let vm = this
      let jumlah_peserta = this.model[idx].peserta.length
      let pendamping = data.filter(item => {
        return item.id == value
      })

      if (pendamping.length > 0 && jumlah_peserta > pendamping[0].sisa_kuota) {
        vm.$app.alert.warning('Kuota peserta di pendamping tersebut tidak mencukupi!')
        vm.$nextTick(()=>{
          vm.model[idx].pendamping_id = null
        })
      }
    }
  }
}
</script>

<style scoped>
.hide-me {
  position: relative;
  width: 0;
  height: 0;
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}
</style>
