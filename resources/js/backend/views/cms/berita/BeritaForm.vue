<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card id="berita-form">
      <h3 class="card-title font-weight-bold" slot="header">
        <i class="fe fe-edit"></i>
        {{ isNew ? 'Tambah Berita' : 'Edit Berita' }}
      </h3>

      <form class="p-4" @submit.prevent="onSubmit">
        <b-form-group
          label="Judul"
          label-for="title"
          :label-cols="3"
        >
          <b-form-input
            id="title"
            name="title"
            type="text"
            v-model="model.title"
            no-wheel
            autocomplete="off"
          ></b-form-input>
        </b-form-group>
        <b-form-group
          label="Gambar Berita"
          label-for="image"
          :label-cols="3"
          :feedback="feedback('image')"
        >
          <b-input class="hide-me" :required="!imagePreview"></b-input>
          <image-cropper
            size="md"
            quality="med"
            :aspect-ratio="16/9"
            @process="onProcess"
          >
            <b-img
              class="image-preview"
              :src="imagePreview"
              variant="white"
            ></b-img>
          </image-cropper>
          <small class="text-muted">Recomended image size 1280×720 pixel or Ratio 16:9</small>
        </b-form-group>
        <b-form-group
          label="Deskripsi"
          label-for="desc"
          :label-cols="3"
        >
          <p-richtexteditor
            name="desc"
            v-model="model.desc"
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
import axios from 'axios'
import form from '@/backend/mixins/form'
import ImageCropper from '@/backend/components/ImageCropper'
import _ from 'lodash'
// eslint-disable-next-line no-unused-vars
import { groupBy, forEach } from 'lodash/collection'

export default {
  name: 'BeritaForm',
  components: {ImageCropper},
  mixins: [form],
  data() {
    return {
      permissions: [],
      modelName: 'berita',
      resourceRoute: 'berita',
      listPath: '/berita',
      image: null,
      model: {
        title: null,
        desc: null,
        has_image: false,
        image: null,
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
      this.imagePreview = '/images/placeholder-landscape.png'
    }
  },
  methods: {
    async onProcess(result) {
      this.image = result
    },
    onModelChanged() {
      this.imagePreview = this.model.has_image ? this.model.image : '/images/placeholder-landscape.png'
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
  #berita-form {
    .image-preview {
      border-radius: .35rem;
      width: calc(1280px/3);
      height: calc(720px/3);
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
