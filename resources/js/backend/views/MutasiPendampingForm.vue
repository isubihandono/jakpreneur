<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <form @submit.prevent="onSave">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">
              Penggatian Tetap (Mutasi) Pendamping
            </h3>
            <b-form-group
              label="Cari ID PHL yang akan diganti:"
              label-for="pendamping_diganti"
              horizontal
              :label-cols="3"
            >
              <b-input
                class="hide-me"
                :required="!model.pendamping_diganti"
              ></b-input>
              <v-select2
                id="idphlDiganti"
                label="idphl"
                required
                v-model="model.pendamping_diganti"
                :searchable="true"
                :filterable="false"
                :options="daftarPendampingDiganti"
                @search="onSearchPendampingDiganti"
              >
                <template slot="spinner">
                  <ve-loading
                    :active="loadingPendampingDiganti"
                    :is-full-screen="false"
                    spinner="spinner"
                    color="#f46a46"
                    size="35"
                  ></ve-loading>
                </template>
                <template slot="no-options"
                >Pilih/Cari Pendamping</template
                >
                <template slot="option" slot-scope="option">
                  <div v-if="(typeof option.idphl !== 'undefined')" class="card">
                    <div class="card-body p-1">
                      <img
                        :src="option.photo"
                        class="img-avatar float-left border shadow m-2 text-dark rounded-circle"
                        style="margin-top:0px;width:95px;height:95px;object-fit:cover;object-position:top;"
                        alt="User Photo"
                      />
                      <div class="h4 mt-4 text-dark">
                        {{ option.nama }} ({{ option.idphl }})
                      </div>
                      <div class="progress progress-xs my-3">
                        <div
                          :class="
                            getBgProgress(option.tahun_aktif) + ' progress-bar'
                          "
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
                      <div>
                        <small class="text-muted">
                          Tahun Aktif {{ option.tahun_aktif }}
                        </small>
                      </div>
                    </div>
                  </div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div
                    v-if="(typeof option.idphl !== 'undefined')"
                    class="card mb-0"
                  >
                    <div class="card-body p-1">
                      <img
                        :src="option.photo"
                        class="img-avatar float-left border shadow m-2 text-dark rounded-circle"
                        style="margin-top:0px;width:95px;height:95px;object-fit:cover;object-position:top;"
                        alt="User Photo"
                      />
                      <div class="h4 mt-6 text-dark">
                        {{ option.nama }} ({{ option.idphl }})
                      </div>
                      <div class="progress progress-xs my-3">
                        <div
                          :class="
                            getBgProgress(option.tahun_aktif) + ' progress-bar'
                          "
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
                      <div>
                        <small class="text-muted">
                          Tahun Aktif {{ option.tahun_aktif }}
                        </small>
                      </div>
                    </div>
                  </div>
                </template>
              </v-select2>
            </b-form-group>

            <b-card
              class="table-wrapper-scroll-y my-custom-scrollbar"
              :style="!isEmptyObject(daftarPeserta) ? 'height:400px' : 'height: auto'">
              <template slot="header">
                <h3 class="card-title">
                  Daftar Peserta yang akan dipindahkan
                </h3>
              </template>

              <b-navbar toggleable="sm" type="light" variant="white">
                <b-navbar-toggle target="nav-collapse"></b-navbar-toggle>

                <b-collapse id="nav-collapse" is-nav>
                  <span v-if="!isEmptyObject(daftarPeserta)">
                    {{ infoLabel }}
                  </span>
                  <span v-else>
                    0 Data Ditemukan
                  </span>
                  <b-navbar-nav class="ml-auto">
                    <b-nav-form @submit.prevent>
                      <b-form-input
                        size="sm"
                        class="mr-sm-2"
                        placeholder="Search"
                        v-model="searchText"
                        @keyup.enter="getPeserta"
                      ></b-form-input>
                      <b-button
                        size="sm"
                        class="my-2 my-sm-0 btn-google"
                        @click.stop="getPeserta"
                      >
                        Search
                      </b-button>
                    </b-nav-form>
                  </b-navbar-nav>
                </b-collapse>
              </b-navbar>

              <b-table
                ref="datatable"
                striped
                bordered
                show-empty
                responsive
                no-local-sorting
                :busy="loadingPeserta"
                :empty-text="$t('labels.datatables.no_results')"
                :empty-filtered-text="$t('labels.datatables.no_matched_results')"
                :fields="fields"
                :items.sync="daftarPeserta"
              >
                <template slot="empty">
                  <div v-if="loadingPeserta">
                    <ve-loading
                      :active="loadingPeserta"
                      :is-full-screen="false"
                      spinner="spinner"
                      color="#f46a46"
                      size="45"
                    ></ve-loading>
                  </div>
                  <div else class="text-center">No results available</div>
                </template>
                <template slot="HEAD_checkbox" slot-scope="data">
                  <b-form-checkbox
                    ref="checkAll"
                    v-model="isCheckedAll"
                    :value="true"
                    @click.native.stop
                    @change="checkedAll($event)"
                  ></b-form-checkbox>
                </template>
                <template slot="checkbox" slot-scope="row">
                  <b-form-checkbox
                    class="selector"
                    :value="row.item.id"
                    v-model="model.peserta"
                    @click.native.stop
                    @change="checkedOne($event, row.item.id)"
                  ></b-form-checkbox>
                </template>
                <template slot="nomor" slot-scope="row">
                  <span>{{ getRowNumber(row.index) }}</span>
                </template>
                <!-- <template slot="photo" slot-scope="row">
                  <b-img
                    fluid
                    :src="row.item.photo"
                    :alt="row.item.nama"
                  ></b-img>
                </template> -->
              </b-table>
            </b-card>

            <b-form-group
              label="Cari ID PHL Pengganti:"
              label-for="pendamping_pengganti"
              horizontal
              :label-cols="3"
            >
              <b-input
                class="hide-me"
                :required="!model.pendamping_pengganti"
              ></b-input>
              <v-select2
                id="idphlDiganti"
                label="idphl"
                required
                v-model="model.pendamping_pengganti"
                :searchable="true"
                :filterable="false"
                :options="daftarPendampingPengganti"
                @search="onSearchPendampingPengganti"
              >
                <template slot="spinner">
                  <ve-loading
                    :active="loadingPendampingPengganti"
                    :is-full-screen="false"
                    spinner="spinner"
                    color="#f46a46"
                    size="35"
                  ></ve-loading>
                </template>
                <template slot="no-options"
                >Pilih/Cari Pendamping</template
                >
                <template slot="option" slot-scope="option">
                  <div v-if="(typeof option.idphl !== 'undefined')" class="card">
                    <div class="card-body p-1">
                      <img
                        :src="option.photo"
                        class="img-avatar float-left border shadow m-2 text-dark rounded-circle"
                        style="margin-top:0px;width:95px;height:95px;object-fit:cover;object-position:top;"
                        alt="User Photo"
                      />
                      <div class="h4 mt-4 text-dark">
                        {{ option.nama }} ({{ option.idphl }})
                      </div>
                      <div class="progress progress-xs my-3">
                        <div
                          :class="getBgProgress(option.tahun_aktif) + ' progress-bar'"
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
                      <div>
                        <small class="text-muted">
                          Tahun Aktif {{ option.tahun_aktif }}
                        </small>
                      </div>
                    </div>
                  </div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div
                    v-if="(typeof option.idphl !== 'undefined')"
                    class="card mb-0"
                  >
                    <div class="card-body p-1">
                      <img
                        :src="option.photo"
                        class="img-avatar float-left border shadow m-2 text-dark rounded-circle"
                        style="margin-top:0px;width:95px;height:95px;object-fit:cover;object-position:top;"
                        alt="User Photo"
                      />
                      <div class="h4 mt-6 text-dark">
                        {{ option.nama }} ({{ option.idphl }})
                      </div>
                      <div class="progress progress-xs my-3">
                        <div
                          :class="getBgProgress(option.tahun_aktif) + ' progress-bar'"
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
                      <div>
                        <small class="text-muted">
                          Tahun Aktif {{ option.tahun_aktif }}
                        </small>
                      </div>
                    </div>
                  </div>
                </template>
              </v-select2>
            </b-form-group>

            <b-row slot="footer">
              <b-col>
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  variant="danger"
                  size="sm"
                  class="float-right"
                >Batal</b-button
                >
              </b-col>
              <b-col>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="!allowProcess"
                >Proses</b-button
                >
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
  name: 'MutasiPendampingForm',
  data() {
    return {
      loading: false,
      loadingPeserta: false,
      loadingPendampingDiganti: false,
      loadingPendampingPengganti: false,
      daftarPeserta: [],
      searchText:'',
      totalRows: 0,
      daftarPendampingDiganti: [],
      daftarPendampingPengganti: [],
      isCheckedAll: false,
      bgProgress: 'bg-secondary',
      model: {
        peserta: [],
        pendamping_diganti: null,
        pendamping_pengganti: null
      },
      fields: [
        { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        // {
        //   key: 'photo',
        //   label: 'Foto Profil',
        //   class: 'text-center'
        // },
        {
          key: 'nik',
          label: 'NIK',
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
      if (
        this.model.pendamping_diganti == 'undefined' ||
        this.model.pendamping_diganti == null
      )
        return false
      if (
        this.model.pendamping_pengganti == 'undefined' ||
        this.model.pendamping_pengganti == null
      )
        return false
      if (
        this.model.pendamping_diganti.idphl == this.model.pendamping_pengganti.idphl &&
        this.model.pendamping_diganti.kode_skpd == this.model.pendamping_pengganti.kode_skpd &&
        this.model.pendamping_diganti.tahun_aktif == this.model.pendamping_pengganti.tahun_aktif
      )
        return false
      if (this.model.peserta.length <= 0) return false
      return true
    },
    infoLabel: function() {
      return  this.totalRows + " Data Ditemukan"
    },
  },
  watch: {
    'model.pendamping_diganti': function(baru, lama) {
      this.daftarPeserta = []
      this.model.peserta = []
      // if (baru == null) return
      // this.getPeserta(baru.idphl, baru.skpd_id)
      if (this.model.pendamping_diganti !== null) this.getPeserta()
    }
  },
  methods: {
    getBgProgress(tahun) {
      let thisYear = moment().format('YYYY')
      if (tahun == thisYear) {
        return 'bg-success'
      } else {
        return 'bg-secondary'
      }
    },
    onSearchPendampingDiganti(search, loading) {
      loading(true)
      this.loadingPendampingDiganti = true
      this.searchPendampingDiganti(loading, search, this)
    },
    searchPendampingDiganti: _.debounce((loading, search, vm) => {
      vm.$http
        .get(
          vm.$app.route('admin.pendamping.search_all', {
            q: search,
            skpd_id: vm.$app.user.profil.skpd.id
          })
        )
        .then(res => {
          return res.data.items
        })
        .then(data => {
          vm.daftarPendampingDiganti = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadingPendampingDiganti = false
        })
    }, 350),
    startSearchPendampingDiganti() {
      this.onSearchPendampingDiganti('', () => {})
    },
    onSearchPendampingPengganti(search, loading) {
      loading(true)
      this.loadingPendampingPengganti = true
      this.searchPendampingPengganti(loading, search, this)
    },
    searchPendampingPengganti: _.debounce((loading, search, vm) => {
      vm.$http
        .get(
          vm.$app.route('admin.pendamping.search_all', {
            q: search,
            skpd_id: vm.$app.user.profil.skpd.id
          })
        )
        .then(res => {
          return res.data.items
        })
        .then(data => {
          vm.daftarPendampingPengganti = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadingPendampingPengganti = false
        })
    }, 350),
    getPeserta(idphl, skpd) {
      let vm = this
      vm.loadingPeserta = true
      vm = this
      vm.$http
        .get(
          vm.$app.route('admin.ganti-pendamping.list_peserta', {
            idphl: this.model.pendamping_diganti.idphl,
            skpd: this.model.pendamping_diganti.skpd_id,
            page: null,
            perPage: 9999999999999,
            search: this.searchText,
          })
        )
        .then(res => {
          this.totalRows = res.data.meta.total
          return res.data.data
        })
        .then(data => {
          vm.daftarPeserta = data
          vm.checkedAll(true)
          vm.isCheckedAll = true
        })
        .catch(error => {})
        .finally(() => {
          vm.loadingPeserta = false
        })
    },
    getRowNumber(index) {
      return index + 1
    },
    checkedAll(e) {
      let vm = this
      if (e) {
        this.daftarPeserta.forEach(item => {
          vm.model.peserta.push(item.id)
        })
      } else {
        this.model.peserta = []
      }
    },
    checkedOne(chk, item) {
      if (!chk) {
        this.isCheckedAll = false
      }
    },
    async onSave() {
      let jawab = await this.$app.swal({
        title: 'Konfirmasi',
        html: 'Anda akan melakukan penggantian tetap (mutasi) Pendamping dari <div class="d-flex justify-content-center align-items-center"><div class="p-2 font-weight-bold">'+this.model.pendamping_diganti.nama+'</div><i class="fe fe-arrow-right"></i><div></div><div class="p-2 font-weight-bold">'+this.model.pendamping_pengganti.nama+'</div></div><div class="d-flex justify-content-center align-items-center">Dengan jumlah Peserta <div class="pl-2 font-weight-bold">'+this.model.peserta.length+' orang</div>, Anda yakin?</div>',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e55400',
        confirmButtonText: 'Ya! Ganti.'
      })
      if (jawab.value) {
        let action = this.$app.route(`admin.ganti-pendamping.mutasi`)

        let frm = new FormData()

        this.loading = true
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak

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
      this.model.peserta = []
      this.model.pendamping_diganti = null
      this.model.pendamping_pengganti = null
      this.daftarPeserta = []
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
.my-custom-scrollbar {
  position: relative;
  /* height: 400px; */
  overflow: auto;
}
.table-wrapper-scroll-y {
  display: block;
}
</style>

<style lang="scss">
#idphlDiganti {
  &.v-select {
    .dropdown-toggle {
      border-radius: .3rem !important;
    }

    &.open {
      .dropdown-toggle {
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
      }
    }
  }
}
</style>
