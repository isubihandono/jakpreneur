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
            <h3 class="card-title" slot="header">
              {{ isNew ? 'Tambah Sertifikasi' : 'Edit Sertifikasi' }}
            </h3>
            <b-form-group
              label="Nama Kegiatan"
              label-for="nama_kegiatan"
              :label-cols="3"
              :feedback="feedback('nama_kegiatan')"
            >
              <v-multiselect
                v-model="model.nama_kegiatan"
                :options="optNamaKegiatan"
                :multiple="false"
                :close-on-select="true"
                :clear-on-select="false"
                :allow-empty="false"
                placeholder=""
                track-by="nama"
                label="nama"
                v-validate="'required'"
                name="nama_kegiatan"
                data-vv-name="nama_kegiatan"
                data-vv-as="Nama Kegiatan"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('nama_kegiatan') }"
                @search-change="onSearchNamaKegiatan"
                required
              >
                <template slot="loading">
                  <ve-loading
                    :active="loadNamaKegiatan"
                    :is-full-screen="false"
                    spinner="spinner"
                    color="#f46a46"
                    size="35"
                  ></ve-loading>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
            </b-form-group>
            <!-- <b-form-group
              label="Type Fasilitas"
              label-for="type_sertifikasi"
              :label-cols="3"
            >
              <b-form-select
                v-model="model.type_sertifikasi"
                :options="optTypeSertifikasi"
                name="type_sertifikasi"
                required
                v-validate="'required'"
                data-vv-name="type_sertifikasi"
                data-vv-as="type_sertifikasi"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('type_sertifikasi') }"
                autocomplete="off"
              ></b-form-select>
              <invalid-feedback
                :error="errors.first('type_sertifikasi')"
              ></invalid-feedback>
            </b-form-group> -->

            <b-form-group
              label="Banner Fasilitas"
              label-for="image_fasilitasi"
              :label-cols="3"
              :feedback="feedback('image_fasilitasi')"
            >
              <b-input class="hide-me" :required="!imagePreview"></b-input>
              <image-cropper
                size="md"
                quality="med"
                :aspect-ratio="1 / 1"
                @process="onProcess"
              >
                <b-img
                  class="image-preview"
                  :src="imagePreview"
                  variant="white"
                ></b-img>
              </image-cropper>
              <small class="text-muted">Rasio gambar 1 : 1</small>
            </b-form-group>

            <b-row no-gutters>
              <b-col lg="3" md="3" sm="12"> Jadwal </b-col>
              <b-col lg="4" md="4" sm="12">
                <b-form-group
                  label="Mulai Pendaftaran"
                  label-for="pendaftaran_mulai"
                >
                  <template slot="label">
                    <small
                    ><i class="fe fe-chevrons-down font-weight-bold"></i>
                      Mulai Pendaftaran</small
                    >
                  </template>
                  <b-input-group>
                    <template>
                      <p-datetimepicker
                        id="jadwal_pendaftaran_mulai"
                        name="jadwal_pendaftaran_mulai"
                        :config="configDateMulai"
                        v-model="model.jadwal_pendaftaran_mulai"
                        class="col-10"
                        v-validate="'required'"
                        data-vv-name="jadwal_pendaftaran_mulai"
                        data-vv-as="Mulai Pendaftaran"
                        data-vv-delay="600"
                        :class="{
                          'is-invalid': errors.has('jadwal_pendaftaran_mulai')
                        }"
                        required
                      ></p-datetimepicker>
                    </template>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear>
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                  <invalid-feedback
                    :error="errors.first('pendaftaran_mulai')"
                  ></invalid-feedback>
                </b-form-group>
                <b-form-group
                  label="Selesai Pendaftaran"
                  label-for="pendaftaran_selesai"
                >
                  <template slot="label">
                    <small
                    ><i class="fe fe-chevrons-up font-weight-bold"></i>
                      Selesai Pendaftaran</small
                    >
                  </template>
                  <b-input-group>
                    <p-datetimepicker
                      id="jadwal_pendaftaran_selesai"
                      name="jadwal_pendaftaran_selesai"
                      :config="configDate"
                      v-model="model.jadwal_pendaftaran_selesai"
                      class="col-10"
                      v-validate="'required'"
                      data-vv-name="jadwal_pendaftaran_selesai"
                      data-vv-as="Selesai Pendaftaran"
                      data-vv-delay="600"
                      :class="{
                        'is-invalid': errors.has('jadwal_pendaftaran_selesai')
                      }"
                      required
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear>
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                  <invalid-feedback
                    :error="errors.first('jadwal_pendaftaran_selesai')"
                  ></invalid-feedback>
                </b-form-group>
              </b-col>
            </b-row>
            <b-form-group
              label="Kuota"
              label-for="jumlah_peserta"
              :label-cols="3"
            >
              <b-form-input
                class="col-3"
                id="jumlah_peserta"
                name="jumlah_peserta"
                v-model="model.jumlah_peserta"
                required
                autocomplete="off"
                v-validate="'required'"
                data-vv-name="jumlah_peserta"
                data-vv-as="Jumlah Peserta"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('jumlah_peserta') }"
                v-mask="'########'"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('jumlah_peserta')"
              ></invalid-feedback>
            </b-form-group>

            <b-form-group
              label="Description"
              label-for="description"
              :label-cols="3"
            >
              <!-- <p-richtexteditor
                name="deskripsi"
                v-model="model.deskripsi"
              ></p-richtexteditor> -->
              <b-form-textarea
                id="description"
                name="description"
                v-model="model.description"
                autocomplete="off"
              ></b-form-textarea>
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
                  v-if="this.$app.user.can('Manage Fasilitas')"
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
import form from '../../mixins/form'
import _ from 'lodash'
import moment from 'moment'
import ImageCropper from '@/backend/components/ImageCropper'
let URL = window.URL || window.webkitURL

export default {
  name: 'PengumumanForm',
  components: { ImageCropper },
  mixins: [form],
  data() {
    let vm = this
    return {
      loading: false,
      loadNamaKegiatan: false,
      loadYear: false,
      listPath: '/pengumuman',
      modelName: 'record',
      image: null,
      imagePreview: null,
      image_fasilitasi: null,
      profilskpd: this.$app.user.profil.kode_skpd,
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        onChange: function(seleinstctedDates, dateStr, instance) {
          instance.close()
        }
      },
      configDateSertifikasi: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        onChange: function(seleinstctedDates, dateStr, instance) {
          instance.close()
        }
      },
      configDateMulai: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        onChange: function(seleinstctedDates, dateStr, instance) {
          instance.close()
        }
      },
      configDateSelesai: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        onChange: function(seleinstctedDates, dateStr, instance) {
          instance.close()
        }
      },
      // isNew: true,
      model: {
        type_sertifikasi: '',
        nama_kegiatan: '',
        tahun: '',
        image_fasilitasi: null,
        has_image_fasilitas: null,
        jadwal_pendaftaran_mulai: '',
        jadwal_pendaftaran_selesai: '',
        jumlah_peserta: '',
        description: '',
        created_by: ''
      },
      optNamaKegiatan: [],
      optYear: [],
      optTypeSertifikasi: [
        { value: '', text: '-- Pilih Type Sertifikasi --' },
        { value: '1', text: 'TERBUKA' },
        { value: '2', text: 'TERTUTUP' }
      ]
    }
  },
  watch: {
    image: function(n, o) {
      if (n) {
        this.imagePreview = n.inputURL
      }
    }
  },
  async created() {
    if (this.isNew) {
      this.imagePreview = '/images/placeholder-landscape.png'
    }
  },
  methods: {
    async onProcess(result) {
      this.image = result
    },
    onModelChanged() {
      this.imagePreview = this.model.has_image_fasilitas
        ? this.model.image_fasilitasi
        : '/images/placeholder-landscape.png'
    },
    async fetchData() {
      this.loading = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.facility.show`, {
              [this.modelName]: this.id
            })
          )
          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
        }
        await this.onSearchNamaKegiatan(null, true)
        await this.onSearchTahun(null, true)

        if (!this.isNew) {
          await this.getJenisSertifikasi(this.model.nama_kegiatan)
          await this.getOptYear(this.model.tahun)

          this.onModelChanged()
        }
      } catch (error) {
        this.$app.error(error)
      }
      this.loading = false
    },
    async onSubmit() {
      this.model.created_by = this.profilskpd

      let isSuccess = await this.$validator.validate()
      if (!isSuccess) return false

      // if (!this.isNew) {
      //   this.beforeSubmit()
      // }

      this.loading = true

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.facility.store')
        : this.$app.route('admin.facility.update', {
            [this.modelName]: this.id
          })
      let formData = this.$app.objectToFormData(this.model)

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      if (this.image) {
        formData.append(
          'image_fasilitasi',
          this.image.output,
          this.image.output.name
        )
      }

      try {
        let { data } = await this.$http.post(action, formData)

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
        this.$app.error(e)
      }
    },
    getJenisSertifikasi(data) {
      if (data) {
        this.$http
          .get(
            this.$app.route('admin.facility.jenis_fasilitas', {
              search: data
            })
          )
          .then(res => {
            let optNamaKegiatan = res.data.map(el => {
              return {
                id: el.id,
                nama: el.nama
              }
            })
            if (optNamaKegiatan.length) {
              this.model.nama_kegiatan = optNamaKegiatan.pop()
            } else {
              // this.jenisPemasaranLain = true
              this.model.nama_kegiatan = data
            }
          })
          .catch(error => {})
          .finally(() => {
            this.loadNamaKegiatan = false
          })
      }
    },
    getOptYear(data) {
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
              this.model.tahun = optYear.pop()
            } else {
              // this.jenisPemasaranLain = true
              this.model.tahun = data
            }
          })
          .catch(error => {})
          .finally(() => {
            this.loadYear = false
          })
      }
    },
    //this start for on search
    searchNamaKegiatan: _.debounce((loading, search, vm) => {
      let cari = search === true ? null : search
      vm.loadNamaKegiatan = true
      vm.$http
        .get(vm.$app.route('admin.facility.jenis_fasilitas', { search: cari }))
        .then(res => {
          vm.optNamaKegiatan = res.data
          return res.data
        })
        .catch(error => {})
        .finally(() => {
          // loading(false)
          vm.loadNamaKegiatan = false
        })
    }, 350),
    startsearchNamaKegiatan() {
      this.onSearchNamaKegiatan('', () => {})
    },
    onSearchNamaKegiatan(search, loading) {
      this.searchNamaKegiatan(loading, search, this)
    },
    searchYear: _.debounce((loading, search, vm) => {
      let cari = search === true ? null : search
      vm.loadYear = true
      vm.$http
        .get(vm.$app.route(`admin.facility.getYear`, { search: cari }))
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
