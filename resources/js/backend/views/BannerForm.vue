<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card id="banner-form">
      <h3 class="card-title font-weight-bold" slot="header">
        <i class="fe fe-edit"></i>
        {{ isNew ? 'Tambah Banner' : 'Edit Banner' }}
      </h3>

      <form class="p-4" @submit.prevent="onSubmit">
        <b-form-group
          label="Gambar"
          label-for="image"
          :label-cols="3"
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
        <b-form-group
          label="Type"
          label-for="type"
          :label-cols="3"
          :feedback="feedback('type')"
        >
          <b-input v-model="model.type" required class="hide-me"></b-input>
          <b-form-select
            v-model="model.type"
            :options="dataType"
            value-field="id"
            text-field="nama"
          ></b-form-select>
        </b-form-group>
        <b-form-group label="Mulai Tampil" label-for="show_start" :label-cols="3">
          <b-input-group>
            <p-datetimepicker
              id="show_start"
              name="show_start"
              :config="configDate"
              v-model="model.show_start"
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
        <b-form-group label="Selesai Tampil" label-for="show_end" :label-cols="3">
          <b-input-group>
            <p-datetimepicker
              id="show_end"
              name="show_end"
              :config="configDate"
              v-model="model.show_end"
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
        <b-form-group label="Deskripsi" label-for="description" :label-cols="3">
          <b-form-textarea
            id="description"
            name="description"
            v-model="model.description"
            autocomplete="off"
          ></b-form-textarea>
        </b-form-group>
        <div class="mt-4 text-right">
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
// eslint-disable-next-line no-unused-vars
import { groupBy, forEach } from 'lodash/collection'

export default {
  name: 'BannerForm',
  components: {ImageCropper},
  mixins: [form],
  data() {
    return {
      permissions: [],
      modelName: 'banner',
      resourceRoute: 'banner',
      listPath: '/banner-popup',
      image: null,
      image_preview: null,
      model: {
        type: null,
        image: [],
        show_start: null,
        show_end: null,
        description: null,
        has_banner_image: false,
        thumbnail_image_path: '',
      },
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false
      },
      dataType: [],
      dataBanner: [],
    }
  },
  watch: {
    'model.has_banner_image': function(n, o) {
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
    // await this.getAllBanner()
    await this.getGeneralReferensi()
    if(this.isNew) {
      this.image_preview = '/images/placeholder-box.png'
    }
  },
  methods: {
    async getGeneralReferensi() {
      this.pending = true
      try {
        // let used = await this.$http.get(
        //   this.$app.route(`admin.banner.all`)
        // )
        // used = _.map(used.data.items, function(u) {
        //   return {id: u.type}
        // })

        let { data } = await this.$http.get(
          this.$app.route(`admin.general.search`, 3)
        )
        // var filtered = ''
        // if(this.isNew) {
        //   filtered = _.differenceBy(data.items, used, 'id');
        // }
        // else {
        //   filtered = _.filter(data.items, ['id', this.model.type]);
        // }

        this.dataType = data.items
        this.pending = false
      } catch (error) {
        this.pending = false
        this.$app.error(error)
      }
    },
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
  #banner-form {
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
