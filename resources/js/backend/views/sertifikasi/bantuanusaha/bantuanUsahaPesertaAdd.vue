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
      class="bantuan-usaha-form"
      enctype="multipart/form-data"
    >
      <b-row>
        <b-col xl="12" class="mx-auto">
          <b-card>
            <h3 class="card-title" slot="header">
              Daftar Isian Bantuan Peralatan Usaha
            </h3>
            <div>
              <b-tabs v-model="tabIndex" content-class="mt-3" align="center">
                <b-tab title="1">
                  <div class="col-lg-12">
                    <b-row>
                      <b-col xl="6" class="mx-auto">
                        <b-form-group
                          label="Nama Pelatihan"
                          label-for="nama_pelatihan"
                          :label-cols="2"
                        >
                          <b-form-input
                            id="nama_pelatihan"
                            name="nama_pelatihan"
                            v-model="model.nama_pelatihan"
                            v-validate="'required'"
                            data-vv-name="nama_pelatihan"
                            data-vv-as="Nama Pelatihan"
                            data-vv-delay="600"
                            :disabled="true"
                            required
                            autocomplete="off"
                          >
                          </b-form-input>
                        </b-form-group>
                        <b-form-group
                          label="Tahun"
                          label-for="tahun"
                          :label-cols="2"
                        >
                          <b-form-input
                            id="tahun"
                            name="tahun"
                            v-model="model.tahun"
                            v-validate="'required'"
                            data-vv-name="tahun"
                            data-vv-as="Tahun"
                            data-vv-delay="600"
                            required
                            :disabled="true"
                            autocomplete="off"
                          >
                          </b-form-input>
                        </b-form-group>
                        <b-form-group
                          label="Penyelenggara"
                          label-for="penyelenggara"
                          :label-cols="2"
                        >
                          <b-form-input
                            id="penyelenggara"
                            name="penyelenggara"
                            v-model="model.penyelenggara"
                            data-vv-name="penyelenggara"
                            data-vv-as="Penyelenggara"
                            data-vv-delay="600"
                            required
                            :disabled="true"
                            autocomplete="off"
                          >
                          </b-form-input>
                        </b-form-group>
                        <b-form-group
                          label="Lokasi Pelatihan"
                          label-for="lokasi_pelatihan"
                          :label-cols="2"
                        >
                          <b-form-input
                            id="lokasi_pelatihan"
                            name="lokasi_pelatihan"
                            v-model="model.lokasi_pelatihan"
                            data-vv-name="lokasi_pelatihan"
                            data-vv-as="Lokasi Pelatihan"
                            data-vv-delay="600"
                            required
                            :disabled="true"
                            autocomplete="off"
                          >
                          </b-form-input>
                        </b-form-group>
                        <b-form-group
                          label="Kode Bantuan"
                          label-for="kode_bantuan"
                          :label-cols="2"
                        >
                          <b-form-input
                            id="kode_bantuan"
                            name="kode_bantuan"
                            v-model="model.kode_bantuan"
                            data-vv-name="kode_bantuan"
                            data-vv-as="Kode Bantuan"
                            data-vv-delay="600"
                            :disabled="true"
                            required
                            autocomplete="off"
                          >
                          </b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col xl="6" class="mx-auto">
                        <b-form-group
                          label="Jenis Barang"
                          label-for="jenis_barang"
                          :label-cols="2"
                        >
                          <b-form-input
                            id="jenis_barang"
                            name="jenis_barang"
                            v-model="model.jenis_barang"
                            data-vv-name="jenis_barang"
                            data-vv-as="Jenis Barang"
                            data-vv-delay="600"
                            :disabled="true"
                            required
                            autocomplete="off"
                          >
                          </b-form-input>
                        </b-form-group>
                        <b-form-group
                          label="Nama Barang"
                          label-for="nama_barang"
                          :label-cols="2"
                        >
                          <b-form-input
                            id="nama_barang"
                            name="nama_barang"
                            v-model="model.nama_barang"
                            data-vv-name="nama_barang"
                            data-vv-as="Nama Barang"
                            data-vv-delay="600"
                            :disabled="true"
                            required
                            autocomplete="off"
                          >
                          </b-form-input>
                        </b-form-group>
                        <b-form-group
                          label="Tanggal Pemberian"
                          label-for="tanggal_pemberiant"
                          :label-cols="2"
                        >
                          <b-input-group>
                            <p-datetimepicker
                              id="tanggal_pemberian"
                              name="tanggal_pemberian"
                              :config="configDate"
                              v-model="forms.tanggal_pemberian"
                              class="col-10"
                              v-validate="'required'"
                              data-vv-name="tanggal_pemberian"
                              data-vv-as="Tanggal Pemberian"
                              data-vv-delay="600"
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
                        </b-form-group>
                        <b-form-group
                          label="Foto Dokumentasi"
                          label-for="foto_dokumentasi"
                          :label-cols="2"
                        >
                          <b-input
                            class="hide-me"
                            :required="!imagePreview"
                          ></b-input>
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
                        <b-form-group
                          label="Mulai"
                          label-for="mulai"
                          :label-cols="2"
                        >
                          <b-input-group>
                            <p-datetimepicker
                              id="mulai"
                              name="mulai"
                              :config="configDate"
                              v-model="model.mulai"
                              class="col-10"
                              data-vv-name="mulai"
                              data-vv-as="Mulai"
                              data-vv-delay="600"
                              :disabled="true"
                              required
                            ></p-datetimepicker>
                            <b-input-group-append>
                              <b-input-group-text data-toggle>
                                <i class="fe fe-calendar"></i>
                              </b-input-group-text>
                              <b-input-group-text>
                                <i class="fe fe-x-circle"></i>
                              </b-input-group-text>
                            </b-input-group-append>
                          </b-input-group>
                        </b-form-group>
                        <b-form-group
                          label="Selesai"
                          label-for="selesai"
                          :label-cols="2"
                        >
                          <b-input-group>
                            <p-datetimepicker
                              id="selesai"
                              name="selesai"
                              :config="configDate"
                              v-model="model.selesai"
                              class="col-10"
                              data-vv-name="selesai"
                              data-vv-as="Selesai"
                              data-vv-delay="600"
                              required
                              :disabled="true"
                            ></p-datetimepicker>
                            <b-input-group-append>
                              <b-input-group-text data-toggle>
                                <i class="fe fe-calendar"></i>
                              </b-input-group-text>
                              <b-input-group-text>
                                <i class="fe fe-x-circle"></i>
                              </b-input-group-text>
                            </b-input-group-append>
                          </b-input-group>
                        </b-form-group>
                      </b-col>
                    </b-row>
                  </div>
                </b-tab>
                <b-tab
                  id="second"
                  title="2"
                  :disabled="forms.tanggal_pemberian == null || image == null"
                >
                  <Tabs-Peserta :peserta="forms.peserta"> </Tabs-Peserta>
                </b-tab>
              </b-tabs>
            </div>
            <div class="text-center">
              <b-button-group class="mt-2 mr-2">
                <b-button
                  variant="primary"
                  class="mr-1"
                  @click.prevent="lanjut()"
                  v-if="tabIndex == 0"
                >Lanjut</b-button
                >
                <b-button
                  class="mr-1"
                  type="submit"
                  variant="primary"
                  v-if="tabIndex == 1"
                >Simpan</b-button
                >
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  class="mr-1"
                  variant="danger"
                >Kembali</b-button
                >
              </b-button-group>
            </div>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import TabsPeserta from './_componets/_addPeserta.vue'
import ImageCropper from '@/backend/components/ImageCropper'

export default {
  name: 'BantuanUsahaPesertaAdd',
  components: {
    ImageCropper,
    TabsPeserta,
  },
  data() {
    return {
      tabIndex: null,
      loading: false,
      modelName: 'slug_path',
      image: null,
      imagePreview: null,
      image_fasilitasi: null,
      model: {
        nama_pelatihan: null,
        tahun: null,
        penyelenggara: null,
        lokasi_pelatihan: null,
        kode_bantuan: null,
        jenis_barang: null,
        nama_barang: null,
        mulai: null,
        selesai: null,
      },
      forms: {
        tanggal_pemberian: null,
        peserta: {
          selected: [],
        },
      },

      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        onChange: function (seleinstctedDates, dateStr, instance) {
          instance.close()
        },
      },
    }
  },
  watch: {
    image: function (n, o) {
      if (n) {
        this.imagePreview = n.inputURL
      }
    },
  },
  async created() {
    this.fetchData()
    this.imagePreview = '/images/placeholder-landscape.png'
  },
  methods: {
    async lanjut() {
      if (_.isEmpty(this.forms.tanggal_pemberian)) {
        this.$app.swal({
          type: 'error',
          title: 'Periksa Kembali',
          text: 'Isi tanggal pemberian',
        })
        return false
      }
      if (_.isEmpty(this.image)) {
        this.$app.swal({
          type: 'error',
          title: 'Periksa Kembali',
          text: 'Isi gambar',
        })
        return false
      }
      return this.tabIndex++
    },
    async onProcess(result) {
      this.image = result
    },
    async fetchData() {
      let vm = this
      let slug = vm.$route.params.id

      const url = vm.$app.route(
        'admin.peserta-bantuan-usaha.showBantuanUsaha',
        {
          slug_path: slug,
        }
      )
      const { data } = await vm.$http.get(url)

      Object.keys(data).forEach((key) => {
        if (key in this.model) {
          this.model[key] = data[key]
        }
      })
    },
    async onSubmit() {
      this.loading = true

      let vm = this
      let router = this.$router

      let action = this.$app.route('admin.peserta-bantuan-usaha.add-peserta', {
        [this.modelName]: vm.$route.params.id,
      })
      let formData = this.$app.objectToFormData(vm.forms)

      formData.append('_method', 'PATCH')

      if (this.image) {
        formData.append(
          'image_dokumentasi_bantuan_usaha',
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
  },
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
.bantuan-usaha-form {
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
