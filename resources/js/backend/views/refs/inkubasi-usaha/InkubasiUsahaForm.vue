<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card id="inkubasi-usaha-form">
      <h3 class="card-title font-weight-bold" slot="header">
        <i class="fe fe-edit"></i>
        {{ isNew ? 'Tambah Inkubasi Usaha' : 'Edit Inkubasi Usaha' }}
      </h3>

      <form class="p-1" @submit.prevent="onSubmit">
        <b-form-group
          label="Nama Inkubasi Usaha"
          label-for="nama"
        >
          <b-form-input
            id="nama"
            name="nama"
            type="text"
            v-model="model.nama"
            no-wheel
            autocomplete="off"
          ></b-form-input>
        </b-form-group>
        <b-row>
          <b-col cols="4">
            <b-form-group
              label-for="tanggal_mulai"
            >
              <template slot="label">
                Tanggal Mulai
              </template>
              <b-input-group>
                <p-datetimepicker
                  id="tanggal_mulai"
                  name="tanggal_mulai"
                  :config="configDate"
                  v-model="model.tanggal_mulai"
                  class="col-12"
                  required
                ></p-datetimepicker>
                <b-input-group-append>
                  <b-input-group-text data-toggle>
                    <i class="fe fe-calendar"></i>
                  </b-input-group-text>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
          </b-col>
          <b-col cols="4">
            <b-form-group
              label-for="tanggal_selesai"
            >
              <template slot="label">
                Tanggal Selesai
              </template>
              <b-input-group>
                <p-datetimepicker
                  id="tanggal_selesai"
                  name="tanggal_selesai"
                  :config="configDate"
                  v-model="model.tanggal_selesai"
                  class="col-12"
                  required
                ></p-datetimepicker>
                <b-input-group-append>
                  <b-input-group-text data-toggle>
                    <i class="fe fe-calendar"></i>
                  </b-input-group-text>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
          </b-col>
        </b-row>
        <b-form-group
          label="Gambar Poster"
          label-for="image"
        >
          <b-input class="hide-me" :required="!imagePreview"></b-input>
          <image-cropper
            size="md"
            quality="med"
            :aspect-ratio="4/5"
            @process="onProcess"
          >
            <b-img
              class="image-preview"
              :src="imagePreview"
              variant="white"
            ></b-img>
          </image-cropper>
          <small class="text-muted">Recomended image size 1080*1350px pixel or Ratio 4:5</small>
        </b-form-group>
        <b-form-group
          label="Lokasi"
          label-for="lokasi"
        >
          <b-form-input
            id="lokasi"
            name="lokasi"
            type="text"
            v-model="model.lokasi"
            no-wheel
            autocomplete="off"
          ></b-form-input>
        </b-form-group>
        <b-form-group
          label="Keterangan"
          label-for="keterangan"
        >
          <p-richtexteditor
            name="keterangan"
            v-model="model.keterangan"
          ></p-richtexteditor>
        </b-form-group>
        <div class="mt-5 text-right">
          <b-button type="button" variant="danger" size="sm" @click="$router.go(-1)" class="mr-1">Batal</b-button>
          <b-button type="submit" variant="success" size="sm">Simpan</b-button>
        </div>
      </form>
    </b-card>
  </div>
</template>

<script>
import form from '@/backend/mixins/form'
import ImageCropper from '@/backend/components/ImageCropper'
import _ from 'lodash'

export default {
  name: 'InkubasiUsahaForm',
  components: {ImageCropper},
  mixins: [form],
  data() {
    return {
      permissions: [],
      modelName: 'inkubasi',
      resourceRoute: 'inkubasi-usaha',
      listPath: '/inkubasi-usaha',
      image: null,
      model: {
        nama: null,
        keterangan: null,
        penyelenggara: null,
        tanggal_mulai: null,
        tanggal_selesai: null,
        lokasi: null,
        has_image: false,
        image: null
      },
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false
      },
      dataJenisUsaha: [],
      imagePreview: null,
    }
  },
  watch: {
    'image': function(n, o) {
      if(n) {
        this.imagePreview = n.inputURL
      }
    },
  },
  async created() {
    if(this.isNew) {
      this.imagePreview = '/images/placeholder-portrait.png'
    }
  },
  methods: {
    async onProcess(result) {
      this.image = result
    },
    onModelChanged() {
      this.imagePreview = this.model.has_image ? this.model.image : '/images/placeholder-portrait.png'
    },
    async fetchData() {
      this.pending = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.${this.resourceRoute}.show`, {
              [this.modelName]: this.id
            })
          )
          let res = data.data
          Object.keys(res).forEach(key => {
            if (key in this.model) {
              this.model[key] = res[key]
            }
          })
          this.onModelChanged()
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.pending = false
    },
    async onSubmit() {
      this.pending = true
      let router = this.$router
      let action = this.isNew
        ? this.$app.route(`admin.${this.resourceRoute}.store`)
        : this.$app.route(`admin.${this.resourceRoute}.update`, {
            [this.modelName]: this.id
          })

      let frm = new FormData()
      if (!this.isNew) {
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      let formData = this.$app.objectToFormData(this.model, frm)
      if(this.image) {
        formData.append('image', this.image.output, this.image.output.name)
      }

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false
        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
        }
      } catch (e) {
        this.pending = false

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
    },
  }
}
</script>
<style lang="scss">
  #inkubasi-usaha-form {
    .image-preview {
      border-radius: .35rem;
      width: calc(1080px/5);
      height: calc(1350px/5);
      transition: ease-in-out 0.3s;
    }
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
</style>
