<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSave">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">Penggatian Tetap (Mutasi) Kasatpel</h3>
            <b-form-group
              label="Cari NRK yang akan diganti:"
              label-for="kasatpel_diganti"
              horizontal
              :label-cols="3"
            >
              <b-input class="hide-me" :required="!model.kasatpel_diganti"></b-input>
              <v-select2
                id="nrkDiganti"
                label="nrk"
                required
                v-model="model.kasatpel_diganti"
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
                        class="img-avatar float-left border shadow m-2 text-dark rounded-circle"
                        style="margin-top:0px;width:95px;height:95px;object-fit:cover;object-position:top;"
                        alt="User Photo"
                      >
                      <div class="h4 mt-3 text-dark">{{ option.nama }} ({{ option.nrk }})</div>
                      <div class="card-title text-dark">{{ option.jabatan }}</div>
                      <div class="progress progress-xs my-3">
                        <div
                          :class="getBgProgress(option.tahun)+' progress-bar'"
                          role="progressbar"
                          style="width: 100%"
                          aria-valuenow="100"
                          aria-valuemin="0"
                          aria-valuemax="100"
                        ></div>
                      </div>
                      <small class="text-muted">
                        <span class="text-dark font-weight-bold">
                          {{ option.nama_skpd }} ({{ option.kode_skpd }})
                        </span>
                      </small>
                      <div class="tahun-aktif">
                        <small class="text-muted">
                          Tahun Aktif {{ option.tahun }}
                        </small>
                      </div>
                    </div>
                  </div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div v-if="typeof option.nrk !== 'undefined'" class="card mb-0">
                    <div class="card-body p-1">
                      <img
                        :src="option.photo"
                        class="img-avatar float-left border shadow m-2 text-dark"
                        style="margin-top:0px;width:95px;height:95px;object-fit:cover;object-position:top;"
                        alt="User Photo"
                      >
                      <div class="h4 mt-4 text-dark">{{ option.nama }} ({{ option.nrk }})</div>
                      <div class="text-dark">{{ option.jabatan }}</div>
                      <div class="progress progress-xs my-3">
                        <div
                          :class="getBgProgress(option.tahun)+' progress-bar'"
                          role="progressbar"
                          style="width: 100%"
                          aria-valuenow="100"
                          aria-valuemin="0"
                          aria-valuemax="100"
                        ></div>
                      </div>
                      <small class="text-muted">
                        <span class="font-weight-bold">
                          {{ option.nama_skpd }} ({{ option.kode_skpd }})
                        </span>
                      </small>
                      <div class="tahun-aktif">
                        <small class="text-muted">
                          Tahun Aktif {{ option.tahun }}
                        </small>
                      </div>
                    </div>
                  </div>
                </template>
              </v-select2>
            </b-form-group>

            <b-card>
              <template slot="header">
                <h3 class="card-title">Daftar Pendamping yang akan dipindahkan</h3>
              </template>

              <b-table
                ref="datatable"
                striped
                bordered
                show-empty
                responsive
                no-local-sorting
                :busy.sync="loadingPendamping"
                :empty-text="$t('labels.datatables.no_results')"
                :empty-filtered-text="$t('labels.datatables.no_matched_results')"
                :fields="fields"
                :items.sync="daftarPendamping"
              >
                <template slot="HEAD_checkbox" slot-scope="data">
                  <b-form-checkbox ref="checkAll" v-model="isCheckedAll" :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
                </template>
                <template slot="checkbox" slot-scope="row">
                  <b-form-checkbox class="selector" :value="row.item.id" v-model="model.pendamping" @click.native.stop @change="checkedOne($event, row.item.id)"></b-form-checkbox>
                </template>
                <template slot="nomor" slot-scope="row">
                  <span>{{ getRowNumber(row.index) }}</span>
                </template>
                <template slot="photo" slot-scope="row">
                  <b-img fluid :src="row.item.photo" :alt="row.item.nama" width="125px"></b-img>
                </template>
              </b-table>
            </b-card>

            <b-form-group
              label="Cari NRK Pengganti:"
              label-for="kasatpel_pengganti"
              horizontal
              :label-cols="3"
            >
              <b-input class="hide-me" :required="!model.kasatpel_pengganti"></b-input>
              <v-select2
                id="nrkDiganti"
                label="nrk"
                required
                v-model="model.kasatpel_pengganti"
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
                        style="margin-top:0px;width:95px;height:95px;object-fit:cover;object-position:top;"
                        alt="User Photo"
                      >
                      <div class="h4 mt-3 text-dark">{{ option.nama }} ({{ option.nrk }})</div>
                      <div class="card-title text-dark">{{ option.jabatan }}</div>
                      <div class="progress progress-xs my-3">
                        <div
                          :class="getBgProgress(option.tahun)+' progress-bar'"
                          role="progressbar"
                          style="width: 100%"
                          aria-valuenow="100"
                          aria-valuemin="0"
                          aria-valuemax="100"
                        ></div>
                      </div>
                      <small class="text-muted">
                        <span class="text-dark font-weight-bold">
                          {{ option.nama_skpd }} ({{ option.kode_skpd }})
                        </span>
                      </small>
                      <div class="tahun-aktif">
                        <small class="text-muted">
                          Tahun Aktif {{ option.tahun }}
                        </small>
                      </div>
                    </div>
                  </div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div v-if="typeof option.nrk !== 'undefined'" class="card mb-0">
                    <div class="card-body p-1">
                      <img
                        :src="option.photo"
                        class="img-avatar float-left border shadow m-2 text-dark"
                        style="margin-top:0px;width:95px;height:95px;object-fit:cover;object-position:top;"
                        alt="User Photo"
                      >
                      <div class="h4 mt-4 text-dark">{{ option.nama }} ({{ option.nrk }})</div>
                      <div class="text-dark">{{ option.jabatan }}</div>
                      <div class="progress progress-xs my-3">
                        <div
                          :class="getBgProgress(option.tahun)+' progress-bar'"
                          role="progressbar"
                          style="width: 100%"
                          aria-valuenow="100"
                          aria-valuemin="0"
                          aria-valuemax="100"
                        ></div>
                      </div>
                      <small class="text-muted">
                        <span class="text-dark font-weight-bold">
                          {{ option.nama_skpd }} ({{ option.kode_skpd }})
                        </span>
                      </small>
                      <div class="tahun-aktif">
                        <small class="text-muted">
                          Tahun Aktif {{ option.tahun }}
                        </small>
                      </div>
                    </div>
                  </div>
                </template>
              </v-select2>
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
  name: 'MutasiKasatpelForm',
  data() {
    return {
      loading: false,
      loadingPendamping: false,
      loadingKasatpelDiganti: false,
      loadingKasatpelPengganti: false,
      daftarPendamping: [],
      daftarKasatpelDiganti: [],
      daftarKasatpelPengganti: [],
      isCheckedAll: false,
      model: {
        pendamping: [],
        kasatpel_diganti: null,
        kasatpel_pengganti: null
      },
      fields: [
        { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'photo',
          label: 'Foto Profil',
          class: 'text-center'
        },
        {
          key: 'idphl',
          label: 'ID PHL/NIK',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'email',
          label: 'Email',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
    }
  },
  computed: {
    allowProcess: function() {
      if (this.loading) return false
      if (this.model.kasatpel_diganti == 'undefined' || this.model.kasatpel_diganti == null) return false
      if (this.model.kasatpel_pengganti == 'undefined' || this.model.kasatpel_pengganti == null) return false
      if ((this.model.kasatpel_diganti.nrk == this.model.kasatpel_pengganti.nrk) && (this.model.kasatpel_diganti.kode_skpd == this.model.kasatpel_pengganti.kode_skpd) && (this.model.kasatpel_diganti.tahun == this.model.kasatpel_pengganti.tahun)) return false
      if (this.model.pendamping.length <= 0) return false
      return true
    }
  },
  watch: {
    "model.kasatpel_diganti": function(baru, lama) {
        this.daftarPendamping = []
        this.model.pendamping = []
        if (baru == null) return
        this.getPendamping(baru.id)
    }
  },
  methods: {
    getBgProgress(tahun){
      let thisYear = moment().format('YYYY')
      if(tahun == thisYear){
        return 'bg-success'
      }
      else {
        return 'bg-secondary'
      }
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
          vm.daftarKasatpelDiganti = data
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
          vm.daftarKasatpelPengganti = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadingKasatpelPengganti = false
        })
    }, 350),
    getPendamping(id) {
      let vm = this
      vm.loadingPendamping = true
      vm = this
      vm.$http
        .get(
          vm.$app.route('admin.ganti-kasatpel.list_pendamping', {
            id: id
          })
        )
        .then(res => {
          return res.data.items
        })
        .then(data => {
          vm.daftarPendamping = data
          vm.checkedAll(true)
          vm.isCheckedAll = true
        })
        .catch(error => {})
        .finally(() => {
          vm.loadingPendamping = false
        })
    },
    getRowNumber(index) {
      return index + 1
    },
    checkedAll(e) {
      let vm = this
      if (e) {
        this.daftarPendamping.forEach(item => {
          vm.model.pendamping.push(item.id)
        })
      } else {
        this.model.pendamping = []
      }
    },
    checkedOne(chk, item) {
      if (! chk) {
        this.isCheckedAll = false
      }
    },
    async onSave() {
      let jawab = await this.$app.swal({
        title:
          'Anda akan melakukan penggantian tetap (mutasi) Kasatpel dari '+this.model.kasatpel_diganti.nama+' kepada '+this.model.kasatpel_pengganti.nama+'. Anda yakin?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e55400',
        confirmButtonText: 'Ya! Ganti.'
      })
      if (jawab.value) {
        let action = this.$app.route(`admin.ganti-kasatpel.mutasi`)

        let frm = new FormData()

        this.loading = true
        frm.append('_method', 'PATCH')  //ini perlu diset diawal untuk mengantisipasi data yang banyak

        let formData = this.$app.objectToFormData(this.model, frm)

        try {
          let { data } = await this.$http.post(action, formData)
          this.loading = false

          this.$app.noty[data.status](data.message)
          this.resetForm()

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
      this.model.pendamping = []
      this.model.kasatpel_diganti = null
      this.model.kasatpel_pengganti = null
      this.daftarPendamping = []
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
.tahun-aktif {
  padding-left: 110px;
}
</style>
