<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row>
        <b-col>
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >{{ isNew ? 'Tambah Elearning' : 'Edit Elearning' }}</h3>

            <b-form-group
              label="Type"
              label-for="type"
              :feedback="feedback('type')"
            >
              <b-input v-model="model.type" required class="hide-me"></b-input>
              <b-form-select
                v-model="model.type"
                :options="dataType"
                value-field="code"
                text-field="nama"
              ></b-form-select>
            </b-form-group>

            <b-form-group
              label="Youtube Watch ID "
              label-for="watch_id"
              v-if="model.type == 1"
              :feedback="feedback('watch_id')"
            >
              <b-form-input
                id="watch_id"
                name="watch_id"
                required
                v-model="model.watch_id"
                :state="state('watch_id')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              :label="$t('validation.attributes.title')"
              label-for="title"
              :feedback="feedback('title')"
            >
              <b-form-input
                id="title"
                name="title"
                :placeholder="$t('validation.attributes.title')"
                v-model="model.title"
                :state="state('title')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Description"
              label-for="description"
              :feedback="feedback('description')"
            >
              <b-form-textarea
                id="description"
                name="description"
                :rows="5"
                :placeholder="$t('validation.attributes.description')"
                v-model="model.description"
                :state="state('description')"
              ></b-form-textarea>
            </b-form-group>
            <b-form-group
              label="Nama Penyelenggara"
              label-for="skpd"
              v-if="model.type == 1"
              :feedback="feedback('skpd')"
            >
              <v-multiselect
                v-model="model.nama_penyelenggara"
                :options="penyelenggara"
                :multiple="false"
                :close-on-select="true"
                :clear-on-select="false"
                placeholder=""
                track-by="nama"
                label="nama"
              >
                <template slot="loading">
                  <ve-loading :active="loadingpenyelenggara" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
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
            </b-form-group>
            <b-form-group
              label="Active"
              label-for="active"
              :feedback="feedback('active')"
            >
              <c-switch
                name="active"
                v-model="model.active"
                class="pl-0"
                :description="$t('validation.attributes.active')"
              ></c-switch>
            </b-form-group>

            <b-form-group
              :label="$t('validation.attributes.image')"
              label-for="slide_image"
              v-if="model.type == 1"
              :feedback="feedback('slide_image')"
            >
              <div class="media">
                <img
                  class="mr-2"
                  v-if="model.thumbnail_image_path"
                  :src="model.thumbnail_image_path"
                  alt
                />
                <div class="media-body">
                  <h6>Ukuran gambar minimal: 1440 x 600 pixel</h6>
                  <b-form-file
                    id="slide_image"
                    name="slide_image"
                    ref="slideImageInput"
                    :placeholder="$t('labels.no_file_chosen')"
                    v-model="model.slide_image"
                    :state="state('slide_image')"
                    accept=".jpg, .png, .gif"
                  ></b-form-file>
                  <a
                    href="#"
                    class="d-block mt-1"
                    v-if="model.has_slide_image || model.slide_image"
                    @click.prevent="deleteSlideImage"
                  >{{ $t('labels.delete_image') }}</a>
                  <div class="text-muted small mt-2">File yang diperbolehkan *.jpg, *.png, *.gif</div>
                </div>
              </div>
            </b-form-group>

            <b-form-group
              label="File Materi"
              label-for="file_materi"
              v-if="model.type == 2"
              :feedback="feedback('file_materi')"
            >
              <div class="media">
                <img
                  class="mr-2"
                  v-if="model.file_materi"
                  :src="model.file_materi"
                  alt
                />
                <div class="media-body">
                  <b-form-file
                    id="file_materi"
                    name="file_materi"
                    ref="fileMateriInput"
                    :placeholder="$t('labels.no_file_chosen')"
                    v-model="model.file_materi"
                    :state="state('file_materi')"
                    required
                    accept=".pdf, .doc, .docx"
                  ></b-form-file>
                  <b-button
                    size="sm"
                    class="mt-2"
                    variant="info"
                    v-if="model.has_file_materi"
                    :href="model.file_materi_url"
                    target="_self"
                  >
                    <i class="fe fe-file-text mr-1"></i> {{ model.file_materi_name }}
                  </b-button>
                  <a
                    href="#"
                    class="d-block mt-1"
                    v-if="model.has_file_materi"
                    @click.prevent="deleteFile"
                  >Hapus File</a>
                  <small class="text-muted small mt-2">File yang diperbolehkan *.pdf, *.doc, *.docx</small>
                </div>
              </div>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  :to="{name: 'elearning'}"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  class="float-left"
                  variant="success"
                  size="sm"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Elearning')"
                >Simpan</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import axios from 'axios'
import form from '../mixins/form'
import _ from 'lodash'

export default {
  name: 'ElearningForm',
  mixins: [form],
  data() {
    return {
      loadingElearning: false,
      daftarElearning: [],
      modelName: 'elearning',
      resourceRoute: 'elearning',
      listPath: '/elearning',
      loadingpenyelenggara: false,
      penyelenggara: [],
      model: {
        nama_penyelenggara: '',
        watch_id: null,
        title: '',
        description: null,
        slide_image: null,
        thumbnail_image_path: null,
        active: true,
        has_slide_image: false,
        file_materi: null,
        file_materi_url: null,
        file_materi_name: null,
        has_file_materi: null,
        type: null
      },
      dataType: [],
    }
  },
  created() {
    this.getGeneralReferensi()
  },
  methods: {
    async getGeneralReferensi() {
      this.pending = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.general.search`, 15)
        )

        this.dataType = data.items
        this.pending = false
      } catch (error) {
        this.pending = false
        this.$app.error(error)
      }
    },
    deleteSlideImage() {
      this.$refs.slideImageInput.reset()
      this.model.thumbnail_image_path = null
      this.model.has_slide_image = false
    },
    deleteFile() {
      this.$refs.fileMateriInput.reset()
      this.model.file_materi = null
      this.model.file_materi_url = null
      this.model.file_materi_name = null
      this.model.has_file_materi = false
    },
    async fetchData(){
      this.loading = true
      try {
        if (this.isNew == false) {
          let { data } = await this.$http.get(this.$app.route('admin.elearning.show', {
            [this.modelName]: this.id
          }))

          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
        }

        this.onSearchPenyelenggara(true)
        if (!this.isNew) {
          this.getPenyelenggara(this.model.nama_penyelenggara)
          this.model.nama_penyelenggara_set_id_wbs = this.model.nama_penyelenggara
          // alert(this.model.nama_penyelenggara);
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    getPenyelenggara(data){
      if (data) {
        this.$http.get(this.$app.route('admin.elearning.search-skpd', {search : data}))
        .then(res => {

          let penyelenggara = res.data.items.map(el => {
            return {
              id:el.kode,
              nama:el.nama
            }
          })

          if (penyelenggara.length) {
            this.model.nama_penyelenggara = penyelenggara
          } else {
            this.penyelenggaraLain = true
            this.model.nama_penyelenggara = data
          }
        })
        .catch(error => {})
        .finally(() => {
          this.loadingpenyelenggara = false
        })
      }
    },
    async onSubmit() {
      this.loading = true

      if(this.model.type == 1) {
        if (this.model.nama_penyelenggara.length == 1) {
          this.model.nama_penyelenggara = this.model.nama_penyelenggara[0].id
        } else if (this.model.nama_penyelenggara.length == undefined) {
          this.model.nama_penyelenggara = this.model.nama_penyelenggara.kode
        } else {
          this.model.nama_penyelenggara = this.model.nama_penyelenggara_set_id_wbs
        }
      }

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.elearning.store')
        : this.$app.route('admin.elearning.update',{
          [this.modelName]: this.id
        })
      let formData = this.$app.objectToFormData(this.model)

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty[data.status](data.message)
        router.go(-1)

      } catch (error) {
        if (error.response.status === 422) {
          this.validation = error.response.data
          return
        }

        if (error.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          windows.location.href = '/login'
          return
        }
        this.$app.error(error)
      }
    },
    deteleImage() {
      this.$refs.logoImageInput.reset()
      this.model.thumbnail_image_path = null
      this.model.has_logo_image = false
    },
    onSearchPenyelenggara(loading) {
      setTimeout(() => {
        this.searchPenyelenggara(loading, this)
      }, 500);
    },
    searchPenyelenggara: _.debounce((loading, vm) => {
      vm.loadSKPD = true

      vm.$http
        .get(vm.$app.route('admin.elearning.search-skpd'))
        .then(res => {
          vm.penyelenggara = res.data.items

          return res.data.items
        })
        .catch(error => {})
        .finally(() => {
          vm.loadingpenyelenggara = false
        })
    }, 350),
    startSearchPenyelenggara() {
      this.onSearchPenyelenggara('', () => {})
    },
    async selectOther(){
      this.model.nama_penyelenggara = ''
      this.penyelenggaraLain = true
    },
    async cancelOther(){
      this.model.nama_penyelenggara = ''
      this.penyelenggaraLain = false
    },
    setSelesai(tgl) {
      let vm = this
      vm.model.jadwal_pelaksanaan_selesai = tgl
    },
    setMulai(tgl) {
      let vm = this
      this.model.jadwal_pelaksanaan_mulai = tgl
    },
    clearMulai() {
      let vm = this
      vm.model.jadwal_pelaksanaan_mulai = null
    },
    clearSelesai() {
      let vm = this
      vm.model.jadwal_pelaksanaan_selesai = null
    },

  }
}
</script>


<style lang="scss" scoped>
  .style-chooser .dropdown-toggle {
    border-radius: .2rem !important;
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
  .multiselect__clear:before, .multiselect__clear:after {
    content: "";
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
    transform: rotate(45deg)
  }
  .multiselect__clear:after {
    transform: rotate(-45deg)
  }
  .tags-input {
    max-width: 100% !important;
  }
  .tags-input .ti-input {
    border: 1px solid rgba(0, 40, 100, 0.12) !important;
    border-radius: 3px !important;
  }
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

  .lainnya:hover {
    background: #41b883;
    outline: none;
    color: #fff;
  }
</style>
