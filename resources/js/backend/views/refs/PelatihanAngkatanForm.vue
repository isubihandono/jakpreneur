<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >{{ isNew ? 'Tambah Jadwal Pelatihan' : 'Edit Jadwal Pelatihan' }}</h3>
            <b-form-group
              v-if="model.pelatihan"
              label="Nama Pelatihan "
              label-for="pelatihan"
              :label-cols="3"
              :feedback="feedback('pelatihan')"
            >
              <p class="border rounded p-2">{{ model.pelatihan.nama }}</p>
            </b-form-group>
            <b-form-group
              label="Nama Angkatan"
              label-for="nama"
              :label-cols="3"
              :feedback="feedback('nama')"
            >
              <b-form-input
                id="nama"
                name="nama"
                ref="nama"
                required
                v-model="model.nama"
                :state="state('nama')"
              ></b-form-input>
            </b-form-group>
            <b-form-group label="Tanggal Mulai" label-for="mulai" :label-cols="3">
              <b-row>
                <b-col sm="6">
                  <b-input class="hide-me" :required="!model.mulai"></b-input>
                  <b-input-group>
                    <p-datetimepicker
                      id="mulai"
                      name="mulai"
                      :disabled="formatCreatedDate(model.pelatihan ? model.pelatihan.created_at : null) != currentYear ? true : false"
                      :required="true"
                      :config="configDate"
                      v-model="model.mulai"
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear @click.stop="clearMulai" v-if="formatCreatedDate(model.pelatihan ? model.pelatihan.created_at : null) === currentYear ? true : false">
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group label="Tanggal Selesai" label-for="selesai" :label-cols="3">
              <b-row>
                <b-col sm="6">
                  <b-input class="hide-me" :required="!model.selesai"></b-input>
                  <b-input-group>
                    <p-datetimepicker
                      id="selesai"
                      name="selesai"
                      :required="true"
                      :disabled="formatCreatedDate(model.pelatihan ? model.pelatihan.created_at : null) != currentYear ? true : false"
                      :config="configDateSelesai"
                      v-model="model.selesai"
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear @click.stop="clearSelesai" v-if="formatCreatedDate(model.pelatihan ? model.pelatihan.created_at : null) === currentYear ? true : false">
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Kuota Pelatihan"
              label-for="kuota"
              :label-cols="3"
              :feedback="feedback('kuota')"
            >
              <b-row>
                <b-col sm="2">
                  <b-form-input
                    id="kuota"
                    name="kuota"
                    type="number"
                    required
                    v-model="model.kuota"
                    :state="state('kuota')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Keterangan"
              label-for="keterangan"
              :label-cols="3"
              :feedback="feedback('keterangan')"
            >
              <b-form-textarea
                id="keterangan"
                name="keterangan"
                v-model="model.keterangan"
                :state="state('keterangan')"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <!-- <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-right"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Pelatihan SKPD')"
                >{{ isNew ? 'Save' : 'Update' }}</b-button>
              </b-col>-->
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-right mr-1"
                  :disabled="pending"
                  @click="afterSubmit = 'input_angkatan'"
                  v-if="this.$app.user.can('Manage Pelatihan SKPD')"
                >{{ 'Tambah Angkatan' }}</b-button>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-right mr-1"
                  :disabled="pending"
                  @click="afterSubmit = 'selesai'"
                  v-if="this.$app.user.can('Manage Pelatihan SKPD')"
                >{{ 'Selesai' }}</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import form from '../../mixins/form'
import _ from 'lodash'
import moment from 'moment'

export default {
  name: 'PelatihanAngkatanForm',
  mixins: [form],
  props: ['pid'],
  data() {
    return {
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        dateFormat: 'd-m-Y H:i',
        onOpen: function(selectedDates, dateStr, instance) {
          instance.set('minDate', 'today')
        },
        onClose: this.onCloseMulai,
      },
      configDateSelesai: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        dateFormat: 'd-m-Y H:i',
        onOpen: function(selectedDates, dateStr, instance) {
          instance.set('minDate', 'today')
        },
        onClose: this.onCloseSelesai,
      },
      loading: false,
      currentYear: '',
      dataPelatihan: [],
      afterSubmit: 'selesai',
      modelName: 'pelatihan_angkatan',
      resourceRoute: 'pelatihan-angkatan',
      listPath: `/pelatihan/${this.pid}/angkatan`,
      mulaiTemp: null,
      selesaiTemp: null,
      model: {
        pelatihan: null,
        nama: null,
        mulai: null,
        selesai: null,
        kuota: 30,
        keterangan: null,
      }
    }
  },
  async created() {
    moment.locale('en');
    this.checkCreateDate()
  },
  methods: {
    onCloseMulai(selectedDates, dateStr, instance) {
      instance.set('minDate', null)
      if(moment(this.model.mulai,'DD-MM-YYYY HH:mm').isSame(moment(this.mulaiTemp,'DD-MM-YYYY HH:mm'))) {
        this.setMulai(this.mulaiTemp)
      }
      else {
        if (moment(this.model.mulai,'DD-MM-YYYY HH:mm').isAfter(moment(this.model.selesai,'DD-MM-YYYY HH:mm'))) {
          this.setMulai(this.mulaiTemp)
          this.$app.alert.warning(
            'Tanggal Mulai Pelatihan Harus Lebih Awal dari Tanggal Selesai!'
          )
        }
      }
    },
    onCloseSelesai(selectedDates, dateStr, instance) {
      instance.set('minDate', null)
      if(moment(this.model.selesai,'DD-MM-YYYY HH:mm').isSame(moment(this.selesaiTemp,'DD-MM-YYYY HH:mm'))) {
        this.setSelesai(this.selesaiTemp)
      }
      else {
        if (moment(this.selesaiTemp,'DD-MM-YYYY HH:mm').isBefore(moment(this.model.mulai,'DD-MM-YYYY HH:mm'))) {
          this.setSelesai(this.selesaiTemp)
          this.$app.alert.warning(
            'Tanggal Selesai Pelatihan Harus Lebih Akhir dari Tanggal Mulai!'
          )
        }
      }
    },
    async fetchData() {
      this.pending = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.${this.resourceRoute}.show`, {
              [this.modelName]: this.id
            })
          )

          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })

          this.mulaiTemp = moment(data.mulai, 'DD MMM YYYY HH:mm').format('DD-MM-YYYY HH:mm')
          this.selesaiTemp = moment(data.selesai, 'DD MMM YYYY HH:mm').format('DD-MM-YYYY HH:mm')
        } else {
          let { data } = await this.$http.get(
            this.$app.route('admin.pelatihan.show', {
              pelatihan: this.pid
            })
          )
          this.model.pelatihan = data
        }
        this.onModelChanged()
      } catch (error) {
        this.$app.error(error)
      }

      this.pending = false
    },
    onModelChanged() {
      this.pending = true
      let mulai = this.model.mulai
      let selesai = this.model.selesai
      if (mulai !== null) {
        this.model.mulai = moment(mulai, 'DD MMM YYYY HH:mm').format('DD-MM-YYYY HH:mm')
      }
      if (selesai !== null) {
        this.model.selesai = moment(selesai, 'DD MMM YYYY HH:mm').format('DD-MM-YYYY HH:mm')
      }
      // this.configDate.minDate = new Date(this.model.pelatihan.berkas_mulai)
      this.pending = false
    },
    onSearchPelatihan(search, loading) {
      loading(true)
      this.searchPelatihan(loading, search, this)
    },
    searchPelatihan: _.debounce((loading, search, vm) => {
      vm.$http
        .get(vm.$app.route('admin.pelatihan.search_all', { q: search }))
        .then(res => {
          vm.dataPelatihan = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataPelatihan = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
        })
    }, 350),
    startSearchPelatihan() {
      this.onSearchPelatihan('', () => {})
    },
    async onSubmit() {
      this.pending = true
      let router = this.$router
      let action = this.isNew
        ? this.$app.route(`admin.${this.resourceRoute}.store`)
        : this.$app.route(`admin.${this.resourceRoute}.update`, {
            [this.modelName]: this.id
          })

      let frm = new FormData()

      if (!this.isNew) {
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false

        this.$app.noty[data.status](data.message)
        if (data.status === 'success' && this.afterSubmit == 'input_angkatan') {
          if (!this.isNew) {
            router.push({ path: `/pelatihan/${this.pid}/angkatan/create` })
          }
          this.resetModel()
          return
        }
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
        }
      } catch (e) {
        this.pending = false

        if (!e.response) {
          this.$app.error(e)
          return
        }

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

        let { data } = e.response
        if (typeof data.message !== 'undefined') {
          this.$app.error(data.message)
        }
      }
    },
    setSelesai(tgl) {
      let vm = this
      this.$nextTick(() => {
        //using nextTick is necessary because new data was set then we revert back to old one
        vm.model.selesai = tgl
      })
    },
    setMulai(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.mulai = tgl
      })
    },
    resetModel() {
      //reset semua kecuali pelatihan
      this.model.nama = null
      this.model.mulai = null
      this.model.selesai = null
      this.model.kuota = null
      this.model.keterangan = null
      this.$refs.nama.$el.focus()
    },
    clearMulai() {
      let vm = this
      this.$nextTick(() => {
        vm.model.mulai = null
      })
    },
    clearSelesai() {
      let vm = this
      this.$nextTick(() => {
        vm.model.selesai = null
      })
    },
    async checkCreateDate() {
      var sysdate = await this.$http.get(this.$app.route('admin.peserta-indikator.getsysdate'))
      sysdate = moment(sysdate.data.date).format('Y')

      this.currentYear = sysdate
    },
    formatCreatedDate(date){
      if(date){
        var year = new Date(date);
        year = moment(year).format('Y');
        return year
      }
    }
  }
}
</script>

<style>
.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}
</style>
