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
      enctype="multipart/form-data"
      :novalidate="true"
      class="sertifikasi-form"
    >
      <b-row>
        <b-col xl="12" class="mx-auto">
          <b-card>
            <b-card v-for="(ref, index) in model.ref_pertanyaan" :key="index">
              <h3 class="card-title" slot="header">
                {{
                  isNew ? 'Tambah Daftar Pertanyaan' : 'Edit Daftar Pertanyaan'
                }}
              </h3>
              <template v-if="isNew" slot="header">
                <div class="card-options">
                  <b-button
                    @click="addRef"
                    variant="primary"
                    class="mr-1 align-content-lg-left"
                    size="sm"
                  >Tambah Pertanyaan</b-button
                  >

                  <b-button
                    v-if="lebihDariSatu"
                    pill
                    variant="danger"
                    size="sm"
                    v-b-tooltip.hover
                    title="Hapus"
                    @click="removeRef(ref)"
                  >
                    <i class="fe fe-trash"></i>
                  </b-button>
                </div>
              </template>
              <b-form-group
                label="Kategori"
                label-for="kategori"
                :label-cols="3"
                :feedback="feedback('kategori')"
              >
                <v-multiselect
                  v-model="ref.kategori"
                  :options="optKategori"
                  :multiple="false"
                  :close-on-select="true"
                  :clear-on-select="false"
                  :allow-empty="false"
                  placeholder=""
                  track-by="nama"
                  label="nama"
                  v-validate="'required'"
                  name="kategori"
                  data-vv-name="kategori"
                  data-vv-as="Kategori"
                  data-vv-delay="600"
                  :class="{ 'is-invalid': errors.has('kategori') }"
                  required
                  @search-change="onSearchKategori"
                >
                  <template slot="loading">
                    <ve-loading
                      :active="loadKategori"
                      :is-full-screen="false"
                      spinner="spinner"
                      color="#f46a46"
                      size="35"
                    ></ve-loading>
                  </template>
                  <template slot="noResult">Data tidak ditemukan</template>
                </v-multiselect>
              </b-form-group>

              <b-form-group
                label="Pertanyaan"
                label-for="pertanyaan"
                :label-cols="3"
              >
                <b-form-textarea
                  id="pertanyaan"
                  name="pertanyaan"
                  v-model="ref.pertanyaan"
                  autocomplete="off"
                ></b-form-textarea>
              </b-form-group>
              <b-form-group
                label="Jenis Jawaban"
                label-for="jenis_jawaban"
                :label-cols="3"
              >
                <b-form-select
                  v-model="ref.jenis_jawaban"
                  :options="optJenisJawaban"
                  name="jenis_jawaban"
                  required
                  v-validate="'required'"
                  data-vv-name="jenis_jawaban"
                  data-vv-as="jenis_jawaban"
                  data-vv-delay="600"
                  autocomplete="off"
                ></b-form-select>
                <!-- <invalid-feedback
                  :error="errors.first('jenis_jawaban')"
                ></invalid-feedback> -->
              </b-form-group>
              <b-form-group
                label="Upload File"
                label-for="upload_file"
                :label-cols="3"
              >
                <b-form-select
                  v-model="ref.upload_file"
                  :options="optBoolean"
                  name="upload_file"
                  required
                  v-validate="'required'"
                  data-vv-name="upload_file"
                  data-vv-as="upload_file"
                  data-vv-delay="600"
                  autocomplete="off"
                ></b-form-select>
              </b-form-group>

              <div v-for="(pilihan, id) in ref.pilihan" :key="id">
                <b-form-group
                  v-if="ref.jenis_jawaban == 'radio'"
                  label="Pilihan Jawaban"
                  label-for="pilihan_jawaban"
                  :label-cols="3"
                >
                  <b-form-input
                    id="pilihan_jawaban"
                    name="pilihan_jawaban"
                    v-model="pilihan.jawaban"
                    v-validate="'required'"
                    data-vv-name="pilihan_jawaban"
                    data-vv-as="Pilihan Jawaban"
                    data-vv-delay="600"
                    required
                    :class="{ 'is-invalid': errors.has('pilihan_jawaban') }"
                    autocomplete="off"
                  >
                  </b-form-input>
                  <invalid-feedback
                    :error="errors.first('pilihan_jawaban')"
                  ></invalid-feedback>
                </b-form-group>
              </div>
              <div v-if="ref.jenis_jawaban == 'radio'">
                <b-button
                  @click="addPilihan"
                  :data-target="index"
                  variant="success"
                  class="mr-1"
                  size="sm"
                >Tambah Pilihan Jawaban</b-button
                >
                <b-button
                  @click="removeJawaban"
                  :data-target="index"
                  variant="danger"
                  class="mr-1"
                  size="sm"
                >Hapus Pilihan Jawaban</b-button
                >
              </div>
            </b-card>
            <b-row slot="footer">
              <b-col md class="text-center">
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  :disabled="loading"
                >{{ isNew ? 'Simpan' : 'Update' }}</b-button
                >
                <b-button
                  v-if="$app.user.can('Manage Fasilitas')"
                  :to="{ name: 'pertanyaan_fasilitas_list' }"
                  variant="danger"
                  class="mr-1"
                  size="sm"
                >Daftar Pertanyaan</b-button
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
import form from '../../mixins/form'
import _ from 'lodash'
import moment from 'moment'
let URL = window.URL || window.webkitURL

export default {
  name: 'PertanyaanFasilitasCreate',
  mixins: [form],
  data() {
    let vm = this
    return {
      loading: false,
      loadKategori: false,
      modelName: 'record',
      loadYear: false,
      model: {
        ref_pertanyaan: [
          {
            kategori: null,
            tahun: null,
            pertanyaan: null,
            jenis_jawaban: null,
            catatan: null,
            upload_file:null,
            pilihan: [
              {
                jawaban: null
              }
            ]
          }
        ]
      },
      optKategori: [],
      optYear: [],
      optBoolean: [
        { value: '1', text: 'Upload' },
        { value: '0', text: 'Tidak Ada Upload' }
      ],
      optJenisJawaban: [
        { value: '', text: '-- Pilih Jenis Jawaban --' },
        { value: 'text', text: 'Essay' },
        { value: 'radio', text: 'Pilihan Ganda' }
      ]
    }
  },
  computed: {
    lebihDariSatu() {
      if (this.model.ref_pertanyaan.length > 1) return true
      return false
    }
  },
  watch: {},
  async created() {},
  methods: {
    addPilihan(e) {
      this.model.ref_pertanyaan[e.target.dataset.target].pilihan.push({
        jawaban: null
      })
    },
    addRef() {
      this.model.ref_pertanyaan.push({
        kategori: null,
        tahun: null,
        jenis_jawaban: null,
        upload_file: null,
        pertanyaan: null,
        pilihan: [{ jawaban: [] }]
      })
      // this.model.ref_pertanyaan.pilihan.push({
      //   pilihan: [{ jawaban: null }],
      // })
    },
    removeJawaban(e) {
      // this.model.ref_pertanyaan[e.target.dataset.target].pilihan.push({
      //   jawaban: null
      // })
      let index = this.model.ref_pertanyaan[e.target.dataset.target].pilihan.indexOf()
      this.model.ref_pertanyaan[e.target.dataset.target].pilihan.splice(index, 1)
    },
    removeRef(data) {
      let index = this.model.ref_pertanyaan.indexOf(data)
      this.model.ref_pertanyaan.splice(index, 1)
    },
    async fetchData() {
      this.loading = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.facility.showPertanyaan`, {
              [this.modelName]: this.id
            })
          )
          Object.keys(data).forEach(key => {
            this.model.ref_pertanyaan.kategori = data.kategori
            this.model.ref_pertanyaan.tahun = data.tahun
            this.model.ref_pertanyaan.jenis_jawaban = data.jenis_jawaban
            this.model.ref_pertanyaan.pertanyaan = data.pertanyaan
            this.model.ref_pertanyaan.pilihan = data.pilihan
            this.model.ref_pertanyaan.upload_file = data.upload_file
            // if (key in this.model.ref_pertanyaan) {
            //   this.model.ref_pertanyaan[key] = data[key]
            // }
          })
        }
        await this.onSearchKategori(null, true)
        await this.onSearchTahun(null, true)

        if (!this.isNew) {
          await this.getKategori(this.model.ref_pertanyaan.kategori)
          await this.getYear(this.model.ref_pertanyaan.tahun)
          // this.onModelChanged()
        }
      } catch (error) {
        this.$app.error(error)
      }
      this.loading = false
    },
    async onSubmit() {
      let isSuccess = await this.$validator.validate()
      if (!isSuccess) return false

      // if (!this.isNew) {
      //   this.beforeSubmit()
      // }

      this.loading = true

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.facility.storeRefPertanyaan')
        : this.$app.route('admin.facility.updateRefPertanyaan', {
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
        router.go(-0)
        } else {
         router.go(-0)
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
        this.$app.error(e)
      }
    },
    getKategori(data) {
      if (data) {
        this.$http
          .get(
            this.$app.route('admin.facility.jenis_fasilitas', {
              search: data
            })
          )
          .then(res => {
            let optKategori = res.data.map(el => {
              return {
                id: el.id,
                nama: el.nama
              }
            })
            if (optKategori.length) {
              this.model.ref_pertanyaan.kategori = optKategori.pop()
            } else {
              // this.jenisPemasaranLain = true
              this.model.ref_pertanyaan.kategori = data
            }
          })
          .catch(error => {})
          .finally(() => {
            this.loadKategori = false
          })
      }
    },
    searchKategori: _.debounce((loading, search, vm) => {
      let cari = search === true ? null : search
      vm.loadKategori = true
      vm.$http
        .get(vm.$app.route('admin.facility.jenis_fasilitas', { search: cari }))
        .then(res => {
          vm.optKategori = res.data
          return res.data
        })
        .catch(error => {})
        .finally(() => {
          // loading(false)
          vm.loadKategori = false
        })
    }, 350),
    startsearchKategori() {
      this.onSearchKategori('', () => {})
    },
    onSearchKategori(search, loading) {
      this.searchKategori(loading, search, this)
    },
    getYear(data) {
      if (data) {
        this.$http
          .get(this.$app.route(`admin.facility.getYear`, { search: data }))
          .then(res => {
            let optYear = res.data.map(el => {
              return {
                id: el.id,
                nama: el.nama
              }
            })
            if (optYear.length) {
              this.model.ref_pertanyaan.tahun = optYear.pop()
            } else {
              // this.jenisPemasaranLain = true
              this.model.ref_pertanyaan.tahun = data
            }
          })
          .catch(error => {})
          .finally(() => {
            this.loadYear = false
          })
      }
    },
    searchYear: _.debounce((loading, search, vm) => {
      let cari = search === true ? null : search
      vm.loadYear = true
      vm.$http
        .get(vm.$app.route(`admin.facility.getYear`))
        .then(res => {
          vm.optYear = res.data
          return res.data
        })
        .catch(error => {})
        .finally(() => {
          // loading(false)
          vm.loadYear = false
        })
    }, 350),
    startsearchYear() {
      this.onSearchTahun('', () => {})
    },
    onSearchTahun(search, loading) {
      this.searchYear(loading, search, this)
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
