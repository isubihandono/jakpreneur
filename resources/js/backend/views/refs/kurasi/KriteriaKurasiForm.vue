<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card id="kriteria-kurasi-form">
      <h3 class="card-title font-weight-bold" slot="header">
        <i class="fe fe-edit"></i>
        {{ isNew ? 'Tambah Kriteria' : 'Edit Kriteria' }}
      </h3>

      <form class="p-4" @submit.prevent="onSubmit">
        <b-form-group
          label="Nama Kriteria"
          label-for="nama"
          :label-cols="3"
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
        <b-form-group
          label="Icon"
          label-for="image"
          :label-cols="3"
          :feedback="feedback('image')"
        >
          <b-input class="hide-me" :required="!imagePreview"></b-input>
          <image-cropper
            size="md"
            quality="med"
            :aspect-ratio="1/1"
            @process="onProcess"
          >
            <b-img
              class="image-preview"
              :src="imagePreview"
              variant="white"
            ></b-img>
          </image-cropper>
          <small class="text-muted">Recomended image size 300×300 pixel or Ratio 1:1</small>
        </b-form-group>
        <div class="details-kriteria mb-6">
          <hr>
          <h4><i class="fe fe-list"></i> Detail Kriteria</h4>
          <template v-for="(detail, key) in kriterias">
            <b-form-group
              :label="`Kriteria ${key+1}`"
              :label-for="`detail-${key}`"
              :label-cols="3"
              :key="key"
            >
              <b-form-input
                :id="`detail-${key}`"
                :name="`detail-${key}`"
                type="text"
                v-model="model.details[key]"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </template>
          <div class="add-more text-right">
            <b-button
              variant="danger"
              v-if="kriterias > 3"
              size="sm"
              @click="removeCriteria()"
            >
              <i class="fe fe-x"></i> Hapus Kriteria
            </b-button>
            <b-button
              variant="info"
              size="sm"
              @click="addCriteria()"
            >
              <i class="fe fe-plus"></i> Tambah Kriteria
            </b-button>
          </div>
        </div>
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
  name: 'KriteriaKurasiForm',
  components: {ImageCropper},
  mixins: [form],
  data() {
    return {
      permissions: [],
      modelName: 'kriteria',
      resourceRoute: 'kriteria-kurasi',
      listPath: '/kriteria-kurasi',
      image: null,
      kriterias: 3,
      model: {
        nama: null,
        details: [],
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
    addCriteria() {
      this.kriterias = this.kriterias+1
    },
    removeCriteria() {
      if(this.kriterias <= 3) return false
      this.kriterias = this.kriterias-1
    }
  }
}
</script>
<style lang="scss">
  #kriteria-kurasi-form {
    .image-preview {
      border-radius: .35rem;
      width: calc(400px/3);
      height: calc(400px/3);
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
