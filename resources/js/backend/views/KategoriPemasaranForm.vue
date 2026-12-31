<template>
  <div>
    <ve-loading
      :active="loading || pending"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title font-weight-bold" slot="header">
              <i class="fe fe-edit"></i>
              {{ isNew ? 'Tambah Kategori' : 'Ubah Kategori' }}
            </h3>

            <b-form-group
              label="Nama Kategori"
              label-for="nama"
              horizontal
              :label-cols="3"
              :feedback="feedback('nama')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="nama"
                    name="nama"
                    required
                    placeholder
                    v-model="model.nama"
                    :state="state('nama')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Deskripsi"
              label-for="description"
              horizontal
              :label-cols="3"
              :feedback="feedback('description')"
            >
              <b-form-textarea
                id="description"
                name="description"
                v-model="model.description"
                :state="state('description')"
                :rows="5"
                :max-rows="15"
                required
              ></b-form-textarea>
            </b-form-group>

            <b-row slot="footer">
              <b-col md>
                <b-button
                  :to="{ name: 'kategori_pemasaran' }"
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
import form from '../mixins/form'
import _ from 'lodash'

export default {
  name: 'KategoriPemasaranForm',
  mixins: [form],
  data() {
    return {
      loading: false,
      modelName: 'kategori_pemasaran',
      resourceRoute: 'kategori-pemasaran',
      listPath: '/kategori-pemasaran',
      model: {
        nama: '',
        description: '',
        active: true,
        jenis_referensi: '11',
        code: null,
      }
    }
  },
  methods: {
    async fetchData() {
      this.loading = true
      try {
        if (this.isNew == false) {
          let { data } = await this.$http.get(
            this.$app.route('admin.kategori-pemasaran.show', {
              [this.modelName]: this.id
            })
          )

          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    async onSubmit() {
      this.loading = true
      this.model.code = this.model.nama.toLowerCase().split(' ').join('-')

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.kategori-pemasaran.store')
        : this.$app.route('admin.kategori-pemasaran.update', {
            [this.modelName]: this.id
          })
      let formData = this.$app.objectToFormData(this.model)

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty[data.status](data.message)
        router.push({name: 'kategori_pemasaran'})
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
    }
  }
}
</script>

<style lang="scss" scoped></style>
