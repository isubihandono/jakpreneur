<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card id="kolaborator-form">
      <h3 class="card-title font-weight-bold" slot="header">
        <i class="fe fe-edit"></i>
        {{ isNew ? 'Create Kolaborator' : 'Edit Kolaborator' }}
      </h3>

      <form class="p-4" @submit.prevent="onSubmit">
        <b-form-group
          label="Link/Url"
          label-for="url"
          horizontal
          :label-cols="2"
          :feedback="feedback('url')"
        >
          <b-form-input
            id="url"
            name="url"
            v-model="model.url"
            :state="state('url')"
          ></b-form-input>
        </b-form-group>
        <b-form-group
          :label="$t('validation.attributes.title')"
          label-for="title"
          horizontal
          :label-cols="2"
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
          horizontal
          :label-cols="2"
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
          label="Active"
          label-for="active"
          horizontal
          :label-cols="2"
          :feedback="feedback('active')"
        >
          <c-switch
            name="active"
            v-model="model.active"
            :description="$t('validation.attributes.active')"
          ></c-switch>
        </b-form-group>
        <b-form-group
          label="Gambar"
          label-for="image"
          :label-cols="2"
          :feedback="feedback('image')"
          description="Rasio gambar 1 : 1"
        >
          <image-cropper
            size="md"
            quality="med"
            @process="onProcess"
          >
            <b-img
              class="image-preview"
              :src="image_preview"
              variant="white"
            ></b-img>
          </image-cropper>
        </b-form-group>
        <div class="mt-4 text-center">
          <b-button type="button" variant="danger" @click="$router.go(-1)" class="mr-1">Batal</b-button>
          <b-button type="submit" variant="success">Simpan</b-button>
        </div>
      </form>
    </b-card>
  </div>
</template>

<script>
import axios from 'axios'
import form from '../mixins/form'
import ImageCropper from '../components/ImageCropper'

import _ from 'lodash'
import { groupBy, forEach } from 'lodash/collection'

export default {
  name: 'KolaboratorForm',
  components: {ImageCropper},
  mixins: [form],
  data() {
    return {
      modelName: 'kolaborator',
      resourceRoute: 'kolaborator',
      listPath: '/kolaborator',
      image: null,
      image_preview: null,
      model: {
        url: null,
        title: '',
        description: null,
        // logo_image: null,
        active: true,
        has_logo_image: false,
        thumbnail_image_path: '',
      },
    }
  },
  watch: {
    'model.has_logo_image': function(n, o) {
      if(n) {
        this.image_preview = this.model.thumbnail_image_path
      }
    },
    'image': function(n, o) {
      if(n) {
        this.image_preview = n.inputURL
      }
    },
  },
  async created() {
    if(this.isNew) {
      this.image_preview = '/images/placeholder-box.png'
    }
  },
  methods: {
    selectImage(e) {
      let input = e.target
      if (!input.files) return
      if (!URL) return
      this.output = input.files[0]
      this.outputURL = URL.createObjectURL(input.files[0])
      this.image_preview = this.outputURL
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
    async onProcess(result) {
      this.image = result
    },
  }
}
</script>
<style lang="scss">
  #kolaborator-form {
    .image-preview {
      border-radius: .35rem;
      margin: .7rem 0;
      width: 200px;
      height: auto;
      transition: ease-in-out 0.3s;
      img {
        border-radius: .35rem;
        width: 350px;
        height: auto;
        &.image-cover {
          object-fit: cover;
          object-position: right top;
        }
      }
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
