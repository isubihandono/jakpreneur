<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSave">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">Penggatian Sementara (Plt) Kasatpel</h3>
            <b-form-group
              label="Cari NRK Kasatpel yang akan diganti:"
              label-for="kasatpel_diganti"
              horizontal
              :label-cols="3"
            >
              <b-input class="hide-me" :required="!model.kasatpel_awal"></b-input>
              <v-select2
                id="nrkDiganti"
                label="nrk"
                required
                :disabled="!isNew"
                v-model="kasatpel_diganti"
                :searchable="true"
                :filterable="false"
                :options="daftarKasatpelDiganti"
                @search="onSearchKasatpelDiganti"
              >
                <template slot="spinner">
                  <ve-loading :active="loadingKasatpelDiganti" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Pilih/Cari Kasatpel</template>
                <template slot="option" slot-scope="option">
                  <div v-if="typeof option.nrk !== 'undefined'" class="card">
                    <div class="card-body p-1">
                      <img
                        :src="option.photo"
                        class="img-avatar float-left border shadow m-2 text-dark"
                        alt="User Photo"
                      />
                      <div class="h4 mt-3 text-dark">{{ option.nama }} ({{ option.nrk }})</div>
                      <div class="card-title text-dark">{{ option.jabatan }}</div>
                      <div class="progress progress-xs my-3">
                        <div
                          class="progress-bar bg-info"
                          role="progressbar"
                          style="width: 100%"
                          aria-valuenow="100"
                          aria-valuemin="0"
                          aria-valuemax="100"
                        ></div>
                      </div>
                      <small class="text-muted">{{ option.nama_skpd }}</small>
                    </div>
                  </div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div v-if="typeof option.nrk !== 'undefined'" class="card mb-0">
                    <div class="card-body p-1">
                      <img
                        :src="option.photo"
                        class="img-avatar float-left border shadow m-2 text-dark"
                        alt="User Photo"
                      />
                      <div class="h4 mt-4 text-dark">{{ option.nama }} ({{ option.nrk }})</div>
                      <div class="text-dark">{{ option.jabatan }}</div>
                      <div class="progress progress-xs my-3">
                        <div
                          class="progress-bar bg-info"
                          role="progressbar"
                          style="width: 100%"
                          aria-valuenow="100"
                          aria-valuemin="0"
                          aria-valuemax="100"
                        ></div>
                      </div>
                      <small class="text-muted">{{ option.nama_skpd }}</small>
                    </div>
                  </div>
                </template>
              </v-select2>
            </b-form-group>
            <hr />
            <b-form-group
              label="Cari NRK Kasatpel Pengganti:"
              label-for="kasatpel_pengganti"
              horizontal
              :label-cols="3"
            >
              <b-input class="hide-me" :required="!model.kasatpel_baru"></b-input>
              <v-select2
                id="nrkDiganti"
                label="nrk"
                required
                v-model="kasatpel_pengganti"
                :searchable="true"
                :filterable="false"
                :options="daftarKasatpelPengganti"
                @search="onSearchKasatpelPengganti"
              >
                <template slot="spinner">
                  <ve-loading :active="loadingKasatpelPengganti" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Pilih/Cari Kasatpel</template>
                <template slot="option" slot-scope="option">
                  <div v-if="typeof option.nrk !== 'undefined'" class="card">
                    <div class="card-body p-1">
                      <img
                        :src="option.photo"
                        class="img-avatar float-left border shadow m-2 text-dark"
                        alt="User Photo"
                      />
                      <div class="h4 mt-3">{{ option.nama }} ({{ option.nrk }})</div>
                      <div>{{ option.jabatan }}</div>
                      <div class="progress progress-xs my-3">
                        <div
                          class="progress-bar bg-info"
                          role="progressbar"
                          style="width: 100%"
                          aria-valuenow="100"
                          aria-valuemin="0"
                          aria-valuemax="100"
                        ></div>
                      </div>
                      <small class="text-muted">{{ option.nama_skpd }}</small>
                    </div>
                  </div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div v-if="typeof option.nrk !== 'undefined'" class="card mb-0">
                    <div class="card-body p-1">
                      <img
                        :src="option.photo"
                        class="img-avatar float-left border shadow m-2 text-dark"
                        alt="User Photo"
                      />
                      <div class="h4 mt-4 text-dark">{{ option.nama }} ({{ option.nrk }})</div>
                      <div class="text-dark">{{ option.jabatan }}</div>
                      <div class="progress progress-xs my-3">
                        <div
                          class="progress-bar bg-info"
                          role="progressbar"
                          style="width: 100%"
                          aria-valuenow="100"
                          aria-valuemin="0"
                          aria-valuemax="100"
                        ></div>
                      </div>
                      <small class="text-muted">{{ option.nama_skpd }}</small>
                    </div>
                  </div>
                </template>
              </v-select2>
            </b-form-group>
            <hr />
            <b-form-group
              label="Tanggal Berakhir Plt:"
              label-for="sampai"
              horizontal
              :label-cols="3"
            >
              <b-row>
                <b-col sm="6">
                  <b-input class="hide-me" :required="!model.sampai"></b-input>
                  <b-input-group>
                    <p-datetimepicker
                      id="sampai"
                      name="sampai"
                      :required="true"
                      :config="configDate"
                      v-model="model.sampai"
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear @click.stop="clearSelesai">
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                </b-col>
              </b-row>
            </b-form-group>
            <hr />
            <b-form-group label="Keterangan:" label-for="keterangan" horizontal :label-cols="3">
              <b-form-textarea
                id="keterangan"
                name="keterangan"
                :rows="5"
                v-model="model.keterangan"
              ></b-form-textarea>
            </b-form-group>
            <b-row slot="footer">
              <b-col>
                <b-button @click.stop="$router.go(-1)" exact class="float-right" variant="danger" size="sm">Batal</b-button>
              </b-col>
              <b-col>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="!allowProcess"
                >Proses</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import moment from 'moment'

export default {
  name: 'KasatpelPltForm',
  props: ['id'],
  data() {
    return {
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        dateFormat: 'd-m-Y H:i',
        // minDate: 'today'
      },
      loading: false,
      loadingKasatpelDiganti: false,
      loadingKasatpelPengganti: false,
      daftarKasatpelDiganti: [],
      daftarKasatpelPengganti: [],
      isCheckedAll: false,
      kasatpel_diganti: null,
      kasatpel_pengganti: null,
      model: {
        kasatpel_awal: null,
        kasatpel_baru: null,
        sampai: null,
        keterangan: null
      },
    }
  },
  computed: {
    allowProcess: function() {
      if (this.loading) return false
      if (this.kasatpel_diganti == 'undefined' || this.kasatpel_diganti == null) return false
      if (this.kasatpel_pengganti == 'undefined' || this.kasatpel_pengganti == null) return false
      if (this.kasatpel_diganti.nrk == this.kasatpel_pengganti.nrk) return false;
      if (this.model.sampai == 'undefined' || this.model.sampai == null) return false
      return true
    },
    isNew() {
      // return typeof this.id === 'undefined' || this.id === null
      return this.id === undefined || this.id === null
    }
  },
  watch: {
    "kasatpel_diganti": function(baru, lama) {
        if (baru == null) {
          this.model.kasatpel_awal = null
        }else{
          this.model.kasatpel_awal = baru.id
        }
    },
    "kasatpel_pengganti": function(baru, lama) {
        if (baru == null) {
          this.model.kasatpel_baru = null
        }else{
          this.model.kasatpel_baru = baru.id
        }
    }
  },
  async created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.kasatpel-plt.show`, {
              plt: this.id
            })
          )

          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })

          this.onModelChanged(data)
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    onModelChanged(item) {
      this.model.sampai = moment(this.model.sampai).format('DD-MM-YYYY HH:mm')
      this.kasatpel_diganti = item['kasatpel_diganti']
      this.kasatpel_pengganti = item['kasatpel_pengganti']
    },
    onSearchKasatpelDiganti(search, loading) {
      loading(true)
      this.loadingKasatpelDiganti = true
      this.searchKasatpelDiganti(loading, search, this)
    },
    searchKasatpelDiganti: _.debounce((loading, search, vm) => {
      vm.$http
        .get(
          vm.$app.route('admin.kasatpel.search_all', {
            q: search,
            skpd: vm.$app.user.profil.skpd.kode
          })
        )
        .then(res => {
          return res.data.items
        })
        .then(data => {
          //keluarkan kasatpel yg akan diganti dari daftar kasatpel pengganti
          //keluarkan juga kasatpel yg sedang digantikan
          if (vm.kasatpel_pengganti) {
            vm.daftarKasatpelDiganti = data.filter(function(item){
              return item.id != vm.kasatpel_pengganti.id && !item.sedang_digantikan
            })
          }else{
            vm.daftarKasatpelDiganti = data.filter(function(item){
              return !item.sedang_digantikan
            })
          }
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadingKasatpelDiganti = false
        })
    }, 350),
    startSearchKasatpelDiganti() {
      this.onSearchKasatpelDiganti('', () => {})
    },
    onSearchKasatpelPengganti(search, loading) {
      loading(true)
      this.loadingKasatpelPengganti = true
      this.searchKasatpelPengganti(loading, search, this)
    },
    searchKasatpelPengganti: _.debounce((loading, search, vm) => {
      vm.$http
        .get(
          vm.$app.route('admin.kasatpel.search_all', {
            q: search,
            skpd: vm.$app.user.profil.skpd.kode
          })
        )
        .then(res => {
          return res.data.items
        })
        .then(data => {
          //keluarkan kasatpel diganti dari daftar kasatpel pengganti
          //keluarkan juga kasatpel yg sedang digantikan
          if (vm.kasatpel_diganti) {
            vm.daftarKasatpelPengganti = data.filter(function(item){
              return item.id != vm.kasatpel_diganti.id && !item.sedang_digantikan
            })
          }else{
            vm.daftarKasatpelPengganti = data.filter(function(item){
              return !item.sedang_digantikan
            })
          }
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadingKasatpelPengganti = false
        })
    }, 350),
    async onSave() {
      let jawab = await this.$app.swal({
        title:
          'Anda akan melakukan penggantian sementara (Plt) Kasatpel dari '+this.kasatpel_diganti.nama+' kepada '+this.kasatpel_pengganti.nama+'. Anda yakin?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e55400',
        confirmButtonText: 'Ya! Ganti.'
      })
      if (jawab.value) {
        let action = this.$app.route(`admin.kasatpel-plt.store`)
        let router = this.$router

        let frm = new FormData()

        if (! this.isNew) {
          action = this.$app.route(`admin.kasatpel-plt.update`,{kasatpel_plt: this.id})
          frm.append('_method', 'PATCH')  //ini perlu diset diawal untuk mengantisipasi data yang banyak
        }

        this.loading = true

        let formData = this.$app.objectToFormData(this.model, frm)
        let vm = this
        try {
          let { data } = await this.$http.post(action, formData)
          .catch(error => {
            vm.loading = false
            // vm.$app.swal(
            //   'Cari NRK di SIMPEG DKI Jakarta tidak bisa dilakukan.' + error
            // )
            return { data: { status: false, message: error } }
          })

          this.loading = false

          this.$app.noty[data.status](data.message)

          if (data.status) {  //success
            // this.resetForm()
            router.go(-1)
          }

        } catch (e) {
          this.loading = false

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
      }
    },
    resetForm() {
      this.kasatpel_diganti = null
      this.kasatpel_pengganti = null
      this.model.sampai = null
    },
    clearSelesai() {
      let vm = this
      this.$nextTick(() => {
        vm.model.sampai = null
      })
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
span.selected-tag {
  width: 100% !important;
}
</style>
