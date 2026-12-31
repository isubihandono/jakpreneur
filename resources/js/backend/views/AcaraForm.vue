<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit" enctype="multipart/form-data">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title font-weight-bold" slot="header">
              <i class="fe fe-edit"></i>
              {{ isNew ? 'Tambah Acara' : 'Edit Acara' }}
            </h3>

            <b-form-group
              label="Nama Acara"
              label-for="nama_acara"
              horizontal
              :label-cols="3"
              :feedback="feedback('nama_acara')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="nama_acara"
                    name="nama_acara"
                    required
                    placeholder
                    v-model="model.nama_acara"
                    :state="state('nama_acara')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              v-if="!penyelenggaraLain"
              label="Nama Penyelenggara"
              label-for="skpd"
              :label-cols="3"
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
              v-if="penyelenggaraLain"
              label="Nama Penyelenggara"
              label-for="penyelenggara"
              :label-cols="3">
              <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
                <template slot="append">
                  <b-button variant="outline-danger" @click.stop="cancelOther">
                    <i class="fe fe-x"></i> Batal
                  </b-button>
                </template>
                <b-input id="penyelenggara" name="penyelenggara" v-model="model.nama_penyelenggara" required autocomplete="off"></b-input>
              </b-input-group>
            </b-form-group>
            <b-form-group
              label="Banner Acara"
              label-for="logo_image"
              horizontal
              :label-cols="3"
              :feedback="feedback('logo_image')"
              description="Diwajibkan Besar Ukuran Gambar 550 x 451 Pixel"
            >
              <div class="media">
                <img
                  class="mr-2"
                  v-if="model.thumbnail_image_path"
                  :src="model.thumbnail_image_path"
                  alt
                />
                <div class="media-body">
                  <b-form-file
                    id="logo_image"
                    name="logo_image"
                    ref="logoImageInput"
                    :placeholder="$t('labels.no_file_chosen')"
                    v-model="model.logo_image"
                    :state="state('logo_image')"
                    v-b-tooltip.hover
                    :required="!model.has_logo_image"
                    :title="$t('labels.descriptions.allowed_image_types')"
                  ></b-form-file>
                  <a
                    href="#"
                    class="d-block mt-1"
                    v-if="model.has_logo_image || model.logo_image"
                    @click.prevent="deteleImage"
                  >{{ $t('labels.delete_image') }}</a>
                </div>
              </div>
            </b-form-group>
            <b-form-group
              label="Deskripsi Acara"
              label-for="deskripsi_acara"
              horizontal
              :label-cols="3"
              :feedback="feedback('deskripsi_acara')"
            >
              <b-form-textarea
                id="deskripsi_acara"
                name="deskripsi_acara"
                v-model="model.deskripsi_acara"
                :state="state('deskripsi_acara')"
                :rows="5"
                :max-rows="15"
                required
              ></b-form-textarea>
            </b-form-group>
            <b-form-group label="Jadwal Mulai" label-for="jadwal_pelaksanaan_mulai" :label-cols="3">
              <b-input-group>
                <p-datetimepicker
                  id="jadwal_pelaksanaan_mulai"
                  name="jadwal_pelaksanaan_mulai"
                  :config="configDate"
                  v-model="model.jadwal_pelaksanaan_mulai"
                  class="col-6"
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
            <b-form-group label="Jadwal Selesai" label-for="jadwal_pelaksanaan_selesai" :label-cols="3">
              <b-input-group>
                <p-datetimepicker
                  id="jadwal_pelaksanaan_selesai"
                  name="jadwal_pelaksanaan_selesai"
                  :config="configDate"
                  v-model="model.jadwal_pelaksanaan_selesai"
                  class="col-6"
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
              label="Lokasi Event"
              label-for="lokasi"
              :label-cols="3"
              description="Tempat penyelenggaraan Acara"
            >
              <b-form-input
                id="lokasi"
                name="lokasi"
                v-model="model.lokasi"
                required
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Nama Penanggung Jawab"
              label-for="penanggung_jawab"
              :label-cols="3"
              description="Penanggung Jawab Event"
            >
              <b-form-input
                id="penanggung_jawab"
                name="penanggung_jawab"
                v-model="model.penanggung_jawab"
                required
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="No. HP Penanggung Jawab"
              label-for="no_hp_penanggung_jawab"
              :label-cols="3"
              description="Nomor HP Penanggung Jawab"
            >
              <b-form-input
                id="no_hp_penanggung_jawab"
                name="no_hp_penanggung_jawab"
                v-model="model.no_hp_penanggung_jawab"
                required
                autocomplete="off"
                v-mask="'#############'"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Status Terlaksana"
              label-for="status_terlaksana"
              horizontal
              :feedback="feedback('status_terlaksana')"
              :label-cols="3"
            >
              <c-switch
                name="status_terlaksana"
                v-model="model.status_terlaksana"
                :description="$t('validation.attributes.terlaksana')"
              ></c-switch>
            </b-form-group>
            <b-form-group
              label="Active"
              label-for="active"
              horizontal
              :feedback="feedback('active')"
              :label-cols="3"
            >
              <c-switch
                name="active"
                v-model="model.active"
                :description="$t('validation.attributes.active')"
              ></c-switch>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  :to="{name: 'acara'}"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >
                  {{ $t('buttons.back') }}
                </b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  class="float-left"
                  variant="success"
                  size="sm"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Content')"
                >
                  Save
                </b-button>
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
import moment, { locale } from 'moment'

  export default {
    name: 'AcaraForm',
    mixins: [form],
    data(){
      return{
        loading: false,
        daftarAcara:[],
        modelName: 'acara',
        resourceRoute: 'acara',
        listPath: '/acara',
        loadingpenyelenggara: false,
        penyelenggaraLain: false,
        configDate: {
          wrap: true,
          time_24hr: true,
          enableTime: false
        },
        penyelenggara: [],
        model: {
          nama_acara: '',
          deskripsi_acara:'',
          nama_penyelenggara: '',
          jadwal_pelaksanaan_mulai: '',
          jadwal_pelaksanaan_selesai: '',
          lokasi: '',
          penanggung_jawab: '',
          no_hp_penanggung_jawab: '',
          status_terlaksana: true,
          active: true,
          logo_image: null,
          thumbnail_image_path: null,
          has_logo_image: false
        }
      }
    },
    watch: {
    'model.jadwal_pelaksanaan_selesai': function(n, o) {
      if (this.pending || this.loading) return
      let tgl = moment(n, 'DD-MM-YYYY HH:mm');
      if (this.isEmptyObject(this.model.jadwal_pelaksanaan_mulai)) {
        this.setMulai(n)
        this.setSelesai(n)
        return
      }
      if (
        tgl.isBefore(
          moment(this.model.jadwal_pelaksanaan_mulai, 'DD-MM-YYYY HH:mm')
        )
      ) {
        this.setSelesai(o)
        this.$app.alert.warning(
          'Tanggal Selesai Harus Lebih Akhir dari Tanggal Mulai!'
        )
      }else{
        this.setSelesai(n)
      }
      },
      'model.jadwal_pelaksanaan_mulai': function(n, o) {
        if (this.pending || this.loading) return
        if (this.isEmptyObject(this.model.jadwal_pelaksanaan_selesai)) {
          this.setMulai(n)
          this.setSelesai(n)
          return
        }
        if (
          moment(n, 'DD-MM-YYYY HH:mm').isAfter(
            moment(this.model.jadwal_pelaksanaan_selesai, 'DD-MM-YYYY HH:mm')
          )
        ) {
          this.setMulai(o)
          this.$app.alert.warning(
            'Tanggal Mulai Harus Lebih Awal dari Tanggal Selesai!'
          )
        }else{
          this.setMulai(n)
        }
      }
    },
    methods: {
      async fetchData(){
        this.loading = true
        try {
          if (this.isNew == false) {
            let { data } = await this.$http.get(this.$app.route('admin.acara.show', {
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
          }
        } catch (error) {
          this.$app.error(error)
        }

        this.loading = false
      },
      getPenyelenggara(data){
        if (data) {
          this.$http.get(this.$app.route('admin.acara.search-skpd', {search : data}))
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

        if (this.model.nama_penyelenggara.length == 1) {
          this.model.nama_penyelenggara = this.model.nama_penyelenggara[0].id
        } else if (this.model.nama_penyelenggara.length == undefined) {
          this.model.nama_penyelenggara = this.model.nama_penyelenggara.kode
        } else {
          this.model.nama_penyelenggara = this.model.nama_penyelenggara
        }

        let router = this.$router
        let action = this.isNew
          ? this.$app.route('admin.acara.store')
          : this.$app.route('admin.acara.update',{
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
          .get(vm.$app.route('admin.acara.search-skpd'))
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
    display: none;
  }
  .lainnya:hover {
    background: #41b883;
    outline: none;
    color: #fff;
  }
</style>
