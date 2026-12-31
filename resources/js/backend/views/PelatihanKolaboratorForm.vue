<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit" class="form-pelatihan-kolaborasi">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title font-weight-bold" slot="header">
              <i class="fe fe-edit"></i>
              {{ isNew ? 'Tambah Pelatihan Kolaborasi' : 'Edit Pelatihan Kolaborasi' }}
            </h3>
            <b-form-group label-for="nama_penyelenggara" :label-cols="3">
              <template slot="label">
                Kolaborator
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <v-multiselect
                v-model="model.nama_penyelenggara"
                :options="penyelenggara"
                :multiple="true"
                :close-on-select="true"
                placeholder=""
                track-by="nama_penyelenggara"
                label="nama_penyelenggara"
              >
                <template slot="loading">
                  <ve-loading :active="loadingpenyelenggara" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
            </b-form-group>
            <!-- <b-form-group
              label="Penyelenggara"
              label-for="nama_penyelenggara"
              :label-cols="3"
            >
              <b-form-select
                v-model="model.nama_penyelenggara"
                :options="penyelenggara"
                :multiple="true"
                :close-on-select="true"
                value-field="id"
                text-field="nama_penyelenggara"
              >
                <template slot="loading">
                  <ve-loading :active="loadingpenyelenggara" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
              </b-form-select>
            </b-form-group> -->
            <b-form-group
              label-for="nama_pelatihan"
              :label-cols="3"
              :feedback="feedback('nama_pelatihan')"
            >
              <template slot="label">
                Nama Pelatihan
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="nama_pelatihan"
                    name="nama_pelatihan"
                    required
                    placeholder
                    v-model="model.nama_pelatihan"
                    :state="state('nama_pelatihan')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group :label-cols="3">
              <template slot="label">
                Jenis Usaha
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-input class="hide-me" :required="!model.jenis_usaha"></b-input>
              <v-select2
                id="jenis_usaha"
                label="nama"
                required
                class="style-chooser p-0 col"
                v-model="model.jenis_usaha"
                :options="dataJenisUsaha"
              >
                <template slot="no-options">Pilih Jenis Usaha</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group>
            <b-form-group
              label-for="tanggal_pelatihan"
              :label-cols="3"
            >
              <template slot="label">
                Tanggal Mulai
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-input-group>
                <p-datetimepicker
                  id="tanggal_pelatihan"
                  name="tanggal_pelatihan"
                  :config="configDate"
                  v-model="model.tanggal_pelatihan"
                  class="col-6"
                  required
                ></p-datetimepicker>
                <b-input-group-append>
                  <b-input-group-text data-toggle>
                    <i class="fe fe-calendar"></i>
                  </b-input-group-text>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
            <b-form-group
              label-for="tanggal_pelatihan_selesai"
              :label-cols="3"
            >
              <template slot="label">
                Tanggal Selesai
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-input-group>
                <p-datetimepicker
                  id="tanggal_pelatihan_selesai"
                  name="tanggal_pelatihan_selesai"
                  :config="configDate"
                  v-model="model.tanggal_pelatihan_selesai"
                  class="col-6"
                  required
                ></p-datetimepicker>
                <b-input-group-append>
                  <b-input-group-text data-toggle>
                    <i class="fe fe-calendar"></i>
                  </b-input-group-text>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
            <b-form-group
              label="Keterangan"
              label-for="keterangan_pelatihan"
              :label-cols="3"
              :feedback="feedback('keterangan_pelatihan')"
            >
              <p-richtexteditor
                name="keterangan_pelatihan"
                v-model="model.keterangan_pelatihan"
                :image-upload="false"
                v-validate="'required'"
                data-vv-name="keterangan_pelatihan"
                data-vv-as="Keterangan"
                data-vv-delay="600"
              ></p-richtexteditor>
            </b-form-group>
            <b-form-group
              label-for="jumlah_kuota"
              :label-cols="3"
              description="Kuota Peserta Pelatihan"
            >
              <template slot="label">
                Kuota Peserta
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-form-input
                id="jumlah_kuota"
                name="jumlah_kuota"
                v-model="model.jumlah_kuota"
                required
                autocomplete="off"
                v-mask="'#####'">
              </b-form-input>
            </b-form-group>
            <b-form-group
              label-for="pelaksanaan"
              :label-cols="3">
              <template slot="label">
                Pelaksanaan
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-form-select
                v-model="model.pelaksanaan"
                :options="optPelaksanaan"
                required
                autocomplete="off">
              </b-form-select>
            </b-form-group>
            <b-form-group
              label-for="lokasi_pelatihan"
              :label-cols="3"
              :feedback="feedback('lokasi_pelatihan')"
            >
              <template slot="label">
                Lokasi
                <span v-if="model.pelaksanaan == 'offline'">
                  <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
                </span>
              </template>
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="lokasi_pelatihan"
                    name="lokasi_pelatihan"
                    :required="model.pelaksanaan == 'offline' ? true : false"
                    placeholder
                    v-model="model.lokasi_pelatihan"
                    :state="state('lokasi_pelatihan')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Link Pendaftaran"
              label-for="link_pendaftaran"
              :label-cols="3"
              description="URL Address">

              <b-form-input
                type="url"
                id="link_pendaftaran"
                name="link_pendaftaran"
                v-model="model.link_pendaftaran"
                autocomplete="off">
              </b-form-input>
            </b-form-group>
            <b-form-group
              label="Nama Penanggung Jawab"
              label-for="nama_penanggung"
              :label-cols="3"
              description="Nama Penanggung Jawab"
            >
              <b-form-input
                id="nama_penanggung"
                name="nama_penanggung"
                v-model="model.nama_penanggung"
                autocomplete="off">
              </b-form-input>
            </b-form-group>
            <b-form-group
              label="CP Penanggung Jawab"
              label-for="phone"
              :label-cols="3"
              description="Narahubung/ContactPerson">

              <b-form-input
                id="phone"
                name="phone"
                v-model="model.phone"
                autocomplete="off"
                v-mask="'#############'">
              </b-form-input>
            </b-form-group>
            <b-form-group
              label="Poster"
              label-for="poster_image"
              :label-cols="3"
              :feedback="feedback('poster_image')"
            >
              <image-cropper
                id="poster_image"
                size="md"
                quality="med"
                :aspect-ratio="2/3"
                @process="onProcess"
              >
                <b-img
                  class="image-preview"
                  :src="imagePreview"
                  variant="white"
                ></b-img>
              </image-cropper>
              <small class="text-muted">Recomended image ratio 2:3</small>
              <invalid-feedback :error="errors.first('poster_image')"></invalid-feedback>
            </b-form-group>

            <!-- <b-form-group
              label="Poster"
              label-for="poster_image"
              horizontal
              :label-cols="3"
              :feedback="feedback('poster_image')"
              description="Max Ukuran Gambar 5MB"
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
                    id="poster_image"
                    name="poster_image"
                    ref="posterImageInput"
                    :placeholder="$t('labels.no_file_chosen')"
                    v-model="model.poster_image"
                    :state="state('poster_image')"
                    v-b-tooltip.hover
                    :title="$t('labels.descriptions.allowed_image_types')"
                  ></b-form-file>
                  <a
                    href="#"
                    class="d-block mt-1"
                    @click.prevent="deteleImage"
                  >{{ $t('labels.delete_image') }}</a>
                </div>
              </div>
            </b-form-group> -->

            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$router.go(-1)"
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
                  v-if="this.$app.user.can('Manage Referensi SKPD')"
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="loading"
                >
                  {{ isNew ? 'Simpan' : 'Update' }}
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
import form from '../mixins/form'
import _ from 'lodash'
import ImageCropper from '@/backend/components/ImageCropper'
import moment from 'moment'

export default {
  name: 'PelatihanKolaboratorForm',
  components: {ImageCropper},
  mixins: [form],
  data(){
    return {
      loading: false,
      modelName: 'pltkolaborator',
      resourceRoute: 'pltkolaborator',
      listPath: '/pelatihan-kolaborator',
      loadingpenyelenggara: false,
      image: null,
      imagePreview: null,
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true
      },
      optPelaksanaan: [
        { value: "", text: "-- Pilih Pelaksanaan --" },
        { value: "offline", text: "OFFLINE" },
        { value: "online", text: "ONLINE" },
      ],
      penyelenggara: [],
      dataJenisUsaha: [],
      model: {
        nama_penyelenggara: '',
        nama_pelatihan: '',
        lokasi_pelatihan: '',
        keterangan_pelatihan: '',
        tanggal_pelatihan: '',
        tanggal_pelatihan_selesai: '',
        jenis_usaha_id: '',
        jenis_usaha: null,
        jumlah_kuota: '',
        created_by:'',
        skpd_id:'',
        pelaksanaan: '',
        nama_penanggung: '',
        phone:'',
        link_pendaftaran:'',
        poster_image: null,
        thumbnail_image_path: null,
        has_poster: null,
      }
    }
  },
  watch: {
    'model.poster_image': function(vNew) {
      if (vNew) {
        if (vNew.size > 1024 * 1024 * 5) {
        this.$app.swal({
          title: 'Mohon maaf',
          type: 'warning',
          text: 'File Poster total size maksimum 5MB!',
          showCloseButton: false,
          showCancelButton: false,
          confirmButtonClass: 'btn-confirm-cust',
          reverseButtons: true,
        })
        this.$refs.posterImageInput.reset()
          return false
        }
        return true
      }
    },
    'image': function(n, o) {
      if(n) {
        this.imagePreview = n.inputURL
      }
    },
    'model.tanggal_pelatihan_selesai': function(n, o) {
      if (this.loading) return
      let tgl = moment(n, 'YYYY-MM-DD');
      if (this.isEmptyObject(this.model.tanggal_pelatihan)) {
        this.setMulai(n)
        this.setSelesai(n)
        return
      }
      if (tgl.isBefore(moment(this.model.tanggal_pelatihan, 'YYYY-MM-DD'))) {
        this.setSelesai(o)
        this.$app.alert.warning(
          'Selesai Pelatihan Harus Lebih Akhir dari Mulai Pelatihan!'
        )
      }else{
        this.setSelesai(n)
      }
    },
    'model.tanggal_pelatihan': function(n, o) {
      if (this.loading) return
      if (this.isEmptyObject(this.model.tanggal_pelatihan_selesai)) {
        this.setMulai(n)
        this.setSelesai(n)
        return
      }
      if (moment(n, 'YYYY-MM-DD').isAfter(moment(this.model.tanggal_pelatihan_selesai, 'YYYY-MM-DD'))) {
        this.setMulai(o)
        this.$app.alert.warning(
          'Mulai Pelatihan Harus Lebih Awal dari Selesai Pelatihan!'
        )
      }else{
        this.setMulai(n)
      }
    },
  },
  created() {
    // this.getJenisUsaha()
    if(this.isNew) {
      this.imagePreview = '/images/placeholder-portrait.png'
    }
  },
  methods: {
    onModelChanged() {
      this.imagePreview = this.model.has_poster ? this.model.thumbnail_image_path : '/images/placeholder-landscape.png'
    },
    async fetchData(){
      this.loading = true

      try {
        if (this.isNew == false) {
          let { data } = await this.$http.get(this.$app.route('admin.pltkolaborator.show', {
            [this.modelName]: this.id
          }))

          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]

            this.model.phone = data.pelatihan_kolaborator_details.phone
            this.model.link_pendaftaran = data.pelatihan_kolaborator_details.url_address
            this.model.pelaksanaan = data.pelatihan_kolaborator_details.pelaksanaan_pelatihan
            this.model.nama_penanggung = data.pelatihan_kolaborator_details.nama_penanggung_jawab
            }
          })
        }

        this.onSearchJenisUsaha()
        this.onSearchPenyelenggara(true)
        if (!this.isNew) {
          this.getPenyelenggara(this.model.nama_penyelenggara)
          if(this.model.jenis_usaha_id) this.getJenisUsaha(this.model.jenis_usaha_id)
          this.onModelChanged()
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    getPenyelenggara(data){
      if (data) {
        this.$http
        .get(this.$app.route('admin.pltkolaborator.search-penyelenggara', {search : data}))
        .then(res => {
          let nama_penyelenggara = res.data.items.map(el => {
            return {
              id:el.id,
              nama_penyelenggara:el.nama_penyelenggara
            }
          })
          this.model.nama_penyelenggara = nama_penyelenggara
        })

        .catch(error => {})
        .finally(() => {
          this.loadingpenyelenggara = false
        })
      }
    },
    async onSubmit() {
      this.loading = true

      // this.model.nama_penyelenggara = this.model.nama_penyelenggara
      this.model.created_by = this.$app.user.username
      this.model.skpd_id = this.$app.user.profil.skpd.id

      this.model.nama_penyelenggara = _.map(this.model.nama_penyelenggara, 'id').join(',')

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.pltkolaborator.store')
        : this.$app.route('admin.pltkolaborator.update',{
          [this.modelName]: this.id
        })
      let formData = this.$app.objectToFormData(this.model)

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      if(this.image) {
        formData.append('poster_image', this.image.output, this.image.output.name)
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
    onSearchPenyelenggara(loading) {
      setTimeout(() => {
        this.searchPenyelenggara(loading, this)
      }, 500);
    },
    searchPenyelenggara: _.debounce((loading, vm) => {
      vm.loadingpenyelenggara = true

      vm.$http
        .get(vm.$app.route('admin.pltkolaborator.search-penyelenggara'))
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
    deteleImage() {
      this.$refs.posterImageInput.reset()
      this.model.thumbnail_image_path = null
      this.model.has_logo_image = false
    },
    async getJenisUsaha(item) {
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.event-peserta.get-jenis-usaha`, {search : item})
        )
        this.model.jenis_usaha = data.items.pop()

        return data.items
      } catch (error) {
        this.$app.error(error)
      }
    },
    async onSearchJenisUsaha() {
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.event-peserta.get-jenis-usaha`)
        )
        this.dataJenisUsaha = data.items

        return data.items
      } catch (error) {
        this.$app.error(error)
      }
    },
    async onProcess(result) {
      this.image = result
    },
    setSelesai(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.tanggal_pelatihan_selesai = tgl
      })
    },
    setMulai(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.tanggal_pelatihan = tgl
      })
    },
  }
}
</script>

<style scoped>
.badge-required{
  border: 1px solid #f46a46 !important;
  background: #fff !important;
  color: #f46a46 !important;
}
.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 10px;
  z-index: -1;
  opacity: 0 !important;
}
</style>

<style lang="scss">
.v-select .dropdown-toggle {
  border: 1px solid rgba(0, 40, 100, 0.12) !important;
  border-radius: 3px !important;
  line-height: 1.5 !important;
  height: 2.375rem !important;
}

.form-pelatihan-kolaborasi {
  .image-preview {
    border-radius: .35rem;
    width: 128px;
    height: 192px;
    transition: ease-in-out 0.3s;
    box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
  }
}
</style>
