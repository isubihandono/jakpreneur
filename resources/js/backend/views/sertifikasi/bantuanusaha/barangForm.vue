<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    >
    </ve-loading>
    <form
      @submit.prevent="onSubmit"
      :novalidate="true"
      class="sertifikasi-form"
    >
      <b-row>
        <b-col xl="12" class="mx-auto">
          <b-card>
            <h3 class="card-title" slot="header">
              {{ isNew ? 'Tambah Daftar Barang' : 'Edit Daftar Barang' }}
            </h3>
            <b-form-group
              label="Jenis barang"
              label-for="jenis_barang"
              :label-cols="2"
              :feedback="feedback('jenis_barang')"
            >
              <b-form-select
                v-model="model.jenis_barang"
                :options="optJenis"
                name="jenis_barang"
                required
                v-validate="'required'"
                data-vv-name="nama"
                data-vv-as="nama"
                data-vv-delay="600"
                autocomplete="off"
              ></b-form-select>
            </b-form-group>
            <b-form-group
              v-if="model.jenis_barang == 1"
              label="Nama Paket"
              label-for="nama_paket"
              :label-cols="2"
              :feedback="feedback('nama_paket')"
            >
              <b-form-input
                id="nama_paket"
                name="nama_paket"
                v-model="model.nama_paket"
                v-validate="'required'"
                data-vv-name="nama_paket"
                data-vv-as="Nama Paket"
                data-vv-delay="600"
                required
                :class="{ 'is-invalid': errors.has('nama_paket') }"
                autocomplete="off"
              >
              </b-form-input>
            </b-form-group>
            <div v-for="(pilih, index) in model.pilihan" :key="index">
              <b-form-group
                label="Nama Barang"
                label-for="nama_barang"
                :label-cols="2"
                :feedback="feedback('nama_barang')"
              >
                <b-row class="col-sm-12 pl-0">
                  <div class="col-sm-5">
                    <b-form-input
                      id="nama_barang"
                      name="nama_barang"
                      v-model="pilih.nama_barang"
                      data-vv-name="nama_barang"
                      data-vv-as="Nama Barang"
                      data-vv-delay="600"
                      autocomplete="off"
                      placeholder="Nama Barang"
                    >
                    </b-form-input>
                  </div>
                  <div class="col-sm-4">
                    <b-form-input
                      id="type_barang"
                      name="type_barang"
                      v-model="pilih.type_barang"
                      data-vv-name="type_barang"
                      data-vv-as="Merek/Type Barang"
                      data-vv-delay="600"
                      autocomplete="off"
                      placeholder="Merek/Type Barang"
                    >
                    </b-form-input>
                  </div>
                  <div class="col-sm-2">
                    <div v-if="model.jenis_barang == 1">
                      <b-button
                        @click="addPilihan"
                        :data-target="index"
                        variant="success"
                        class="mr-1"
                        size="sm"
                      >
                        +
                      </b-button>
                      <b-button
                        v-if="lebihDariSatu(index)"
                        @click="removePilihan(index)"
                        variant="danger"
                        class="mr-1"
                        size="sm"
                        ><i class="fe fe-trash"></i
                      ></b-button>
                    </div>
                  </div>
                </b-row>
              </b-form-group>
            </div>

            <!-- <b-form-group
              label="Jenis Pelatihan"
              label-for="nama_pelatihan"
              :label-cols="2"
              :feedback="feedback('nama_pelatihan')"
            >
              <v-multiselect
                v-model="brng.nama_pelatihan"
                :options="optPelatihan"
                :multiple="false"
                :close-on-select="true"
                :clear-on-select="false"
                :allow-empty="false"
                placeholder=""
                track-by="nama"
                label="nama"
                v-validate="'required'"
                name="nama_pelatihan"
                data-vv-name="nama_pelatihan"
                data-vv-as="Tahun"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('nama_pelatihan') }"
                @search-change="onSearchPelatihan"
                required
                @input="onSelectPeltihan"
              >
                <template slot="loading">
                  <ve-loading
                    :active="loadPelatihan"
                    :is-full-screen="false"
                    spinner="spinner"
                    color="#f46a46"
                    size="35"
                  ></ve-loading>
                </template>
                <template slot="beforeList">
                  <li class="multiselect__element lainnya" @click.stop="selectOther">
                    <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
                      <span><strong>Lainnya</strong></span>
                    </span>
                  </li>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
              <invalid-feedback
                :error="errors.first('tahun')"
              ></invalid-feedback>
            </b-form-group> -->

            <!-- <b-form-group
              label="Penyelenggara"
              label-for="nama_penyelenggara"
              :label-cols="2"
              :feedback="feedback('nama_penyelenggara')"
            >
              <v-multiselect
                v-model="model.nama_penyelenggara"
                :options="optPenyelenggara"
                :multiple="false"
                :close-on-select="true"
                :clear-on-select="false"
                :allow-empty="false"
                placeholder=""
                track-by="nama"
                label="nama"
                v-validate="'required'"
                name="nama_penyelenggara"
                data-vv-name="nama_penyelenggara"
                data-vv-as="Nama Penyelenggara"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('nama_penyelenggara') }"
                @search-change="onSearchPenyelenggara"
                @input="onSelectPenyelenggara"
                required
              >
                <template slot="loading">
                  <ve-loading
                    :active="loadPenyelenggara"
                    :is-full-screen="false"
                    spinner="spinner"
                    color="#f46a46"
                    size="35"
                  ></ve-loading>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
              <invalid-feedback
                :error="errors.first('nama_penyelenggara')"
              ></invalid-feedback>
            </b-form-group> -->
            <!-- <b-form-group
              label="Kecamatan"
              label-for="kecamatan"
              :label-cols="2"
              description="Lokasi Kecamatan Bertugas"
            >
              <v-multiselect
                v-model="model.kecamatan"
                :options="kecamatans"
                :multiple="true"
                :close-on-select="true"
                placeholder=""
                track-by="nama"
                label="nama"
                v-validate="'required'"
                data-vv-name="kecamatan"
                data-vv-as="kecamatan"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('kecamatan') }"
                @search-change="onSearchKecamatan"
                @input="onSelect"
              >
                <template slot="loading">
                  <ve-loading
                    :active="loadingKecamatan"
                    :is-full-screen="false"
                    spinner="spinner"
                    color="#f46a46"
                    size="35"
                  ></ve-loading>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
              <invalid-feedback
                :error="errors.first('kecamatan')"
              ></invalid-feedback>
            </b-form-group> -->
            <!-- Changed SOP 04/05/2023 -->
            <b-form-group
              label="Jumlah"
              label-for="jumlah"
              :label-cols="2"
              :feedback="feedback('jumlah')"
            >
              <b-form-input
                id="jumlah"
                name="jumlah"
                v-model="model.jumlah"
                required
                autocomplete="off"
                v-validate="'required'"
                data-vv-name="jumlah"
                data-vv-as="Jumlah Peserta"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('jumlah') }"
                v-mask="'########'"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('jumlah')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group
              label="Harga"
              label-for="harga"
              :label-cols="2"
              :feedback="feedback('nominal')"
            >
              <currency-input
                class="form-control"
                required
                :decimal-length="0"
                v-model="model.nominal"
                autocomplete="off"
                currency="IDR"
                locale="id"
              >
              </currency-input>
              <invalid-feedback
                :error="errors.first('nominal')"
              ></invalid-feedback>
            </b-form-group>

            <b-form-group
              label="Tahun"
              label-for="tahun"
              :label-cols="2"
              :feedback="feedback('tahun')"
            >
              <b-form-input
                id="tahun"
                name="tahun"
                v-model="model.tahun"
                v-validate="'required'"
                data-vv-name="tahun"
                data-vv-as="Tauhn"
                data-vv-delay="600"
                required
                :class="{ 'is-invalid': errors.has('tahun') }"
                autocomplete="off"
                :disabled="true"
                :value="thisYear()"
              >
              </b-form-input>
              <invalid-feedback
                :error="errors.first('tahun')"
              ></invalid-feedback>
            </b-form-group>

            <b-row slot="footer">
              <b-col md class="text-center">
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  variant="danger"
                  class="mr-1"
                  size="sm"
                  >{{ $t('buttons.back') }}</b-button
                >

                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  :disabled="loading"
                  >{{ isNew ? 'Simpan' : 'Update' }}</b-button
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
import form from '../../../mixins/form'
import _ from 'lodash'
import moment from 'moment'
let URL = window.URL || window.webkitURL

export default {
  name: 'BarangForm',
  mixins: [form],
  data() {
    return {
      loading: false,
      loadJenisBarang: false,
      loadTahun: false,
      loadPenyelenggara: false,
      loadingKecamatan: false,
      loadPelatihan: false,
      modelName: 'slug_path',
      model: {
        nominal: 0,
        jenis_barang: null,
        nama_paket: null,
        pilihan: [
          {
            nama_barang: null,
            type_barang: null
          }
        ],
        tahun: null,
        jumlah: null,
        nama_penyelenggara: null,
        kecamatan_id: null,
        kecamatan: [],
        nama_pelatihan: null,
        created_by: null
      },
      optJenis: [
        { value: 1, text: 'Paket Barang' },
        { value: 2, text: 'Tidak Paket Barang' }
      ],
      optTahun: [],
      optPenyelenggara: [],
      optPelatihan: [],
      kecamatans: []
    }
  },
  computed: {},
  watch: {
    kecamatans: {
      handler(newVal, oldVal) {
        let vm = this
        let wkwkwk = vm.model.kecamatan_id
        if (wkwkwk != null) {
          const kecam = wkwkwk.split(',')
          let sip = []
          kecam.forEach(function(id) {
            id = parseInt(id)
            let find = _.find(newVal, { id: id })

            // let obj = this.kecamatan_id.find((o) => o.id === parseInt(id))
            sip.push(find)
          })

          vm.model.kecamatan = sip
        }
      },
      immediate: true
    }

    // 'model.kecamatan_id': function (n, o) {
    //   console.log({
    //     n,
    //     o,
    //   })
    // },
    // 'model.kecamatan_id': function value(newVal, oldVal) {
    //   console.log({
    //     newVal,
    //     oldVal,
    //   })
    //   // if (newVal != null) {
    //   //   const kecam = newVal.split(',')
    //   //   kecam.forEach(function (id) {
    //   //     id = parseInt(id)
    //   //     // console.log({ fk: vm.kecamatans })
    //   //     let find = _.find(this.kecamatans, { id: 3174010 })
    //   //     console.log(find)
    //   //     // let obj = this.kecamatan_id.find((o) => o.id === parseInt(id))
    //   //     // vm.model.kecamatan.push(find)
    //   //   })
    //   // }
    // },
  },
  methods: {
    thisYear() {
      let year = new Date().getFullYear()
      return (this.model.tahun = year)
    },
    onSearchKecamatan(search, loading) {
      this.searchKecamatan(loading, search, this)
    },
    searchKecamatan: _.debounce((loading, search, vm) => {
      // let condition = (!vm.$app.user.is_super_admin && vm.$app.profil.skpd.is_ukpd==0)
      // let route = condition ? 'searchKecamatanDinas' : 'searchpendamping'
      // vm.pendampingLabel = condition ? 'Pendamping Dinas' : 'Pendamping'
      let wilayah = vm.$app.profil.skpd.nama.split(' ').pop()
      let kab = ''
      if (wilayah == 'PUSAT' || wilayah == 'JAKPUS') {
        kab = 3173
      } else if (wilayah == 'TIMUR' || wilayah == 'JAKTIM') {
        kab = 3172
      } else if (wilayah == 'BARAT' || wilayah == 'JAKBAR') {
        kab = 3174
      } else if (wilayah == 'SELATAN' || wilayah == 'JAKSEL') {
        kab = 3171
      } else if (wilayah == 'UTARA' || wilayah == 'JAKUT') {
        kab = 3175
      } else if (wilayah == 'SERIBU') {
        kab = 3101
      } else {
        kab = 0
      }

      let cari = search === true ? null : search
      vm.loadingKecamatan = true
      vm.$http
        .get(
          vm.$app.route(`admin.kecamatan.search_filter`, {
            kab: kab,
            search: cari
          })
        )
        .then(res => {
          var all = { id: 'all', nama: 'PILIH SEMUA KECAMATAN' }
          res.data.items.unshift(all)
          vm.kecamatans = res.data.items
          return res.data.items
        })
        .catch(error => {})
        .finally(() => {
          vm.loadingKecamatan = false
        })
    }, 350),
    startSearchKecamatan() {
      this.onSearchKecamatan('', () => {})
    },
    onSelect() {
      if (
        this.model.kecamatan[this.model.kecamatan.length - 1]['id'] == 'all'
      ) {
        this.model.kecamatan = _.filter(this.kecamatans, function(item) {
          return item.id != 'all'
        })
      }
    },

    lebihDariSatu(data) {
      if (data > 0) return true
      return false
    },
    addPilihan() {
      this.model.pilihan.push({
        nama_barang: null
      })
    },
    removePilihan(id) {
      let index = this.model.pilihan.indexOf(id)
      this.model.pilihan.splice(index, 1)
    },
    onSelectPeltihan() {
      let data = this.model.nama_pelatihan.skpd.kode
      this.getPenyelenggara(data)
    },
    onSelectPenyelenggara() {
      this.model.getPenyelenggara = this.optPenyelenggara.kode
    },
    async onSubmit() {
      let isSuccess = await this.$validator.validate()
      if (!isSuccess) return false

      this.loading = true

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.barang.store')
        : this.$app.route('admin.barang.update', {
            [this.modelName]: this.id
          })
      let formData = this.$app.objectToFormData(this.model)
      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      try {
        let { data } = await this.$http.post(action, formData)
        // return false
        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          // router.push({name: 'event_stakeholder', params: {id: data.data.slug_path}})
          router.go(-1)
        } else {
          router.go(-1)
        }
      } catch (e) {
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
        return false
        this.$app.error(e)
      }
    },
    async fetchData() {
      this.loading = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.barang.show`, {
              [this.modelName]: this.id
            })
          )
          // this.model.barang.jenis_barang = data.jenis_barang
          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
          let barang = data.nama_barang.split(',')
          Object.keys(barang).forEach(key => {
            if (key in this.model.pilihan) {
              this.model.pilihan[key].nama_barang = barang[key]
            }
          })

          this.model.kecamatan_id = data.kecamatan
        }
        // ----------- Changed SOP 04/05/2023
        // await this.onSearchJenisBarang(null, true)
        await this.onSearchPenyelenggara(null, true)
        await this.onSearchKecamatan(null, true)
        await this.onSearchTahun(null, true)
        if (!this.isNew) {
          // ----------- Changed SOP 04/05/2023
          // await this.getJenisBarang(this.model.jenis_barang)
          await this.getPenyelenggara(this.model.nama_penyelenggara)
          // await this.getYear(this.model.tahun)
        }
      } catch (error) {
        this.$app.error(error)
      }
      this.loading = false
    },

    getJenisBarang(data) {
      if (data) {
        this.$http
          .get(
            this.$app.route('admin.barang.getJenisBarang', {
              search: data
            })
          )
          .then(res => {
            let optJenis = res.data.map(el => {
              return {
                id: el.id,
                nama: el.nama
              }
            })
            if (optJenis.length) {
              this.model.jenis_barang = optJenis.pop()
            } else {
              // this.jenisPemasaranLain = true
              this.model.jenis_barang = data
            }
          })
          .catch(error => {})
          .finally(() => {
            this.loadJenisBarang = false
          })
      }
    },
    getPenyelenggara(data) {
      if (data) {
        this.$http
          .get(
            this.$app.route('admin.barang.getNamaPenyelenggara', {
              search: data
            })
          )
          .then(res => {
            let optPenyelenggara = res.data.items.map(el => {
              return {
                id: el.kode,
                nama: el.akronim
              }
            })
            if (optPenyelenggara.length) {
              this.model.nama_penyelenggara = optPenyelenggara.pop()
            } else {
              // this.jenisPemasaranLain = true
              this.model.nama_penyelenggara = data
            }
          })
          .catch(error => {})
          .finally(() => {
            this.loadPenyelenggara = false
          })
      }
    },

    // ----------- Changed SOP 04/05/2023
    // searchJenisBarang: _.debounce((loading, search, vm) => {
    //   let cari = search === true ? null : search
    //   vm.loadJenisBarang = true
    //   vm.$http
    //     .get(vm.$app.route('admin.barang.getJenisBarang', { search: cari }))
    //     .then((res) => {
    //       vm.optJenis = res.data
    //       return res.data
    //     })
    //     .catch((error) => {})
    //     .finally(() => {
    //       // loading(false)
    //       vm.loadJenisBarang = false
    //     })
    // }, 350),
    // startSearchJenisBarang(search, loading) {
    //   this.onSearchJenisBarang('', () => {})
    // },
    // onSearchJenisBarang(search, loading) {
    //   this.searchJenisBarang(loading, search, this)
    // },
    searchTahun: _.debounce((loading, search, vm) => {
      let cari = search === true ? vm.modelnama_pelatihan : search
      vm.loadTahun = true
      vm.$http
        .get(vm.$app.route(`admin.barang.getYear`))
        .then(res => {
          vm.optTahun = res.data
          return res.data
        })
        .catch(error => {})
        .finally(() => {
          // loading(false)
          vm.loadTahun = false
        })
    }, 350),
    startSearchTahun() {
      this.onSearchTahun('', () => {})
    },
    onSearchTahun(search, loading) {
      this.searchTahun(loading, search, this)
    },
    searchPenyelenggara: _.debounce((loading, search, vm) => {
      let cari = search === true ? null : search
      vm.loadPenyelenggara = true
      vm.$http
        .get(vm.$app.route(`admin.barang.getNamaPenyelenggara`))
        .then(res => {
          vm.optPenyelenggara = res.data.items
          return res.data
        })
        .catch(error => {})
        .finally(() => {
          // loading(false)
          vm.loadPenyelenggara = false
        })
    }, 350),
    startSearchPenyelenggara() {
      this.onSearchPenyelenggara('', () => {})
    },
    onSearchPenyelenggara(search, loading) {
      this.searchPenyelenggara(loading, search, this)
    }
  }
}
</script>

<style>
.facility-chooser .dropdown-toggle {
  border-radius: 0.2rem !important;
  line-height: 1.5 !important;
  border: 1px solid rgba(0, 40, 100, 0.12) !important;
}
.multiselect__clear {
  position: absolute;
  right: 41px;
  height: 40px;
  width: 40px;
  display: block;
  cursor: pointer;
  z-index: 2;
}
.multiselect__select:before {
  z-index: 1 !important;
}
.multiselect__clear:before,
.multiselect__clear:after {
  content: '';
  display: block;
  position: absolute;
  width: 3px;
  height: 16px;
  background: #aaa;
  top: 12px;
  right: 4px;
  z-index: 1 !important;
}
.multiselect__clear:before {
  transform: rotate(45deg);
}
.multiselect__clear:after {
  transform: rotate(-45deg);
}
.tags-input {
  max-width: 100% !important;
}
.tags-input .ti-input {
  border: 1px solid rgba(0, 40, 100, 0.12) !important;
  border-radius: 3px !important;
}
.hide-me {
  display: none;
}
.lainnya:hover {
  background: #41b883;
  outline: none;
  color: #fff;
}
</style>

<style lang="scss">
.multiselect {
  &.is-invalid {
    .multiselect__tags {
      border: 1px solid #cd201f;
    }
  }
}

.is-invalid {
  .custom-file-label {
    border: 1px solid #cd201f;
  }
  .ck {
    &.ck-editor {
      border: 1px solid #cd201f;
      border-radius: 3px;
    }
    &.ck-toolbar,
    &.ck-editor__editable_inline {
      border: none;
    }
  }
}

.ck {
  &.ck-toolbar {
    border-color: rgba(0, 40, 100, 0.12);
  }
  &.ck-editor__editable_inline {
    border-color: rgba(0, 40, 100, 0.12);
    border-top: none;
  }
  &.ck-editor__main > .ck-editor__editable:not(.ck-focused) {
    border-color: rgba(0, 40, 100, 0.12);
    border-top: none;
  }
  &.ck-editor__editable:not(.ck-editor__nested-editable).ck-focused {
    box-shadow: none;
    border-color: rgba(0, 40, 100, 0.12);
    border-top: none;
  }
}

@mixin option__desc {
  .option__desc {
    .option__small {
      margin-top: 0.1rem;
      font-size: 0.65rem;
      color: var(--secondary);
    }
  }
}
.multiselect__single {
  @include option__desc;
}
.multiselect__element {
  .multiselect__option {
    @include option__desc;
    &--highlight {
      .option__desc {
        .option__small {
          color: var(--white);
        }
      }
    }
  }
}
.sertifikasi-form {
  .image-preview {
    border-radius: 0.35rem;
    margin: 0.7rem 0;
    width: 200px;
    height: auto;
    transition: ease-in-out 0.3s;
    img {
      border-radius: 0.35rem;
      width: 350px;
      height: auto;
      &.image-cover {
        object-fit: cover;
        object-position: right top;
      }
    }
  }
}
</style>
