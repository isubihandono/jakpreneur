<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div id="kriteria-kurasi-form">
      <form @submit.prevent="onSubmit">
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
            autocomplete="off"
          ></b-form-input>
        </b-form-group>
        <div class="mt-5 text-right">
          <b-button type="button" variant="danger" size="sm" @click="$emit('done', 'cancel')" class="mr-1">Batal</b-button>
          <b-button type="submit" variant="success" size="sm">Simpan</b-button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import form from '@/backend/mixins/form'
import _ from 'lodash'

export default {
  name: 'KriteriaKurasiDetailForm',
  mixins: [form],
  props: {
    id: {
      type: String,
      default: null
    },
    item: {
      type: Object,
      default: () => {}
    },
    isEdit: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      permissions: [],
      modelName: 'kriteria',
      resourceRoute: 'kriteria-kurasi',
      listPath: '/kriteria-kurasi',
      image: null,
      kriterias: 1,
      model: {
        nama: null,
      },
    }
  },
  async mounted() {
    if(this.isEdit) {
      this.model.nama = this.item.nama
    }
  },
  methods: {
    async onSubmit() {
      this.pending = true
      let action = !this.isEdit
        ? this.$app.route(`admin.${this.resourceRoute}.store-detail`, {
            [this.modelName]: this.id
          })
        : this.$app.route(`admin.${this.resourceRoute}.update-detail`, {
            [this.modelName]: this.item.slug_path
          })


      let frm = new FormData()
      if (this.isEdit) {
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false
        this.$app.noty[data.status](data.message)
        this.$emit('done', null)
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
