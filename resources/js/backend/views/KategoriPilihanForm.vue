<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card id="kategori-form">
      <h3 class="card-title font-weight-bold" slot="header">
        <i class="fe fe-edit"></i>
        {{ isNew ? 'Tambah Kategori' : 'Edit Kategori' }}
      </h3>

      <form class="p-4" @submit.prevent="onSubmit">
        <b-form-group :label-cols="3">
          <template slot="label">
            Jenis Usaha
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
          label="Gambar"
          label-for="image"
          :label-cols="3"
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
        <b-form-group label="Warna Backgound" label-for="background_color" :label-cols="3">
          <b-form-input
            id="background_color"
            class="col-2"
            name="background_color"
            type="color"
            v-model="model.background_color"
          ></b-form-input>
        </b-form-group>
        <b-form-group label="Urutan" label-for="order" :label-cols="3">
          <b-form-input
            id="order"
            name="order"
            type="number"
            v-model="model.order"
            no-wheel
            autocomplete="off"
          ></b-form-input>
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
import form from '../mixins/form'
import ImageCropper from '../components/ImageCropper'
import _ from 'lodash'
// eslint-disable-next-line no-unused-vars
import { groupBy, forEach } from 'lodash/collection'

export default {
  name: 'KategoriPilihan',
  components: {ImageCropper},
  mixins: [form],
  data() {
    return {
      permissions: [],
      modelName: 'kategori_pilihan',
      resourceRoute: 'kategori-pilihan',
      listPath: '/kategori-pilihan',
      image: null,
      model: {
        jenis_usaha: null,
        jenis_usaha_id: null,
        background_color: '#f46a46',
        order: null,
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
      this.imagePreview = '/images/placeholder-box.png'
    }
    await this.getJenisUsaha()
  },
  methods: {
    async getJenisUsaha() {
      this.pending = true
      try {
        let used = await this.$http.get(
          this.$app.route(`admin.kategori-pilihan.all`)
        )
        used = _.map(used.data.items, function(u) {
          return {id: u.jenis_usaha_id}
        })

        let { data } = await this.$http.get(
          this.$app.route(`admin.event-peserta.get-jenis-usaha`)
        )
        var filtered = _.differenceBy(data.items, used, 'id');

        this.dataJenisUsaha = filtered
        this.pending = false
      } catch (error) {
        this.pending = false
        this.$app.error(error)
      }
    },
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
<style lang="scss">
  #kategori-form {
    .image-preview {
      border-radius: .35rem;
      width: 135px;
      height: 135px;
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
