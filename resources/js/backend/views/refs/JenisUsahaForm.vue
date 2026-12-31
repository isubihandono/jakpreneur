<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">{{ isNew ? 'Tambah Jenis Usaha' : 'Edit Jenis Usaha' }}</h3>

            <b-form-group
              label="Nama Jenis Usaha"
              label-for="nama"
              :label-cols="2"
              :feedback="feedback('nama')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-input
                    id="nama"
                    name="nama"
                    required
                    placeholder=""
                    v-model="model.nama"
                    :state="state('nama')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Keterangan"
              label-for="keterangan"
              :label-cols="2"
            >
              <p-richtexteditor
                name="keterangan"
                v-model="model.keterangan"
              ></p-richtexteditor>
            </b-form-group>

            <b-form-group
              label="Icon"
              label-for="image"
              :label-cols="2"
              :feedback="feedback('image')"
            >
              <image-cropper
                size="md"
                quality="med"
                @process="onProcess"
              >
                <b-img
                  class="image-preview"
                  :src="imagePreview"
                  variant="white"
                ></b-img>
              </image-cropper>
            </b-form-group>

            <b-row slot="footer">
              <b-col class="text-right">
                <b-button :to="{name: 'jenis_usaha'}" exact variant="danger" size="md" class="mr-2">
                  Batal
                </b-button>
                <b-button
                  type="submit"
                  variant="success"
                  size="md"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Referensi')"
                >
                  Simpan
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
import form from '../../mixins/form'
import ImageCropper from '../../components/ImageCropper'

import _ from 'lodash'
// eslint-disable-next-line no-unused-vars
import { groupBy, forEach } from 'lodash/collection'

export default {
  name: 'JenisUsahaForm',
  components: {ImageCropper},
  mixins: [form],
  data() {
    return {
      permissions: [],
      modelName: 'jenis_usaha',
      resourceRoute: 'jenis_usaha',
      listPath: '/jenis-usaha',
      image: null,
      model: {
        nama: null,
        keterangan: null,
        has_image: false,
        image: null,
      },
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
      this.imagePreview = '/images/placeholder-box.png'
    }
    this.fetchData()
  },
  methods: {
    async onProcess(result) {
      this.image = result
    },
    onModelChanged() {
      this.imagePreview = this.model.has_image ? this.model.image : '/images/placeholder-box.png'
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

<style lang="scss" scoped>
  .image-preview {
    border-radius: .35rem;
    width: 135px;
    height: 135px;
    transition: ease-in-out 0.3s;
  }
</style>
