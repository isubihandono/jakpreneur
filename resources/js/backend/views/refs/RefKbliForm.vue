<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">
              {{ isNew ? 'Tambah KBLI' : 'Edit KBLI' }}
            </h3>

            <b-form-group
              label="Kategori (A-Z)"
              label-for="kategori"
              :label-cols="2"
              :feedback="feedback('kategori')"
            >
              <b-row>
                <b-col md="6">
                  <b-form-select
                    id="kategori"
                    v-model="model.kategori"
                    :options="kategoriOptions"
                    :state="state('kategori')"
                  ></b-form-select>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Kode"
              label-for="kode"
              :label-cols="2"
              :feedback="feedback('kode')"
            >
              <b-row>
                <b-col md="6">
                  <b-form-input
                    type="number"
                    maxlength="8"
                    id="kode"
                    name="kode"
                    required
                    placeholder=""
                    v-model="model.kode"
                    :state="state('kode')"
                    @keyup="countDigit"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Digit"
              label-for="digit"
              :label-cols="2"
              :feedback="feedback('digit')"
            >
              <b-row>
                <b-col md="6">
                  <b-form-input
                    id="digit"
                    name="digit"
                    required
                    placeholder=""
                    v-model="model.digit"
                    :state="state('digit')"
                    disabled
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Judul"
              label-for="judul"
              :label-cols="2"
              :feedback="feedback('judul')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="judul"
                    name="judul"
                    required
                    placeholder=""
                    v-model="model.judul"
                    :state="state('judul')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Deskripsi"
              label-for="deskripsi"
              :label-cols="2"
            >
              <b-form-textarea
                name="deskripsi"
                v-model="model.deskripsi"
              ></b-form-textarea>
            </b-form-group>

            <b-row slot="footer">
              <b-col class="text-right">
                <b-button
                  :to="{ name: 'ref-kbli' }"
                  exact
                  variant="danger"
                  size="md"
                  class="mr-2"
                >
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

import _ from 'lodash'
// eslint-disable-next-line no-unused-vars
import { groupBy, forEach } from 'lodash/collection'

export default {
  name: 'RefKbliForm',
  mixins: [form],
  data() {
    return {
      //array alphabet A - Z
      kategoriOptions: [
        { value: 'A', text: 'A' },
        { value: 'B', text: 'B' },
        { value: 'C', text: 'C' },
        { value: 'D', text: 'D' },
        { value: 'E', text: 'E' },
        { value: 'F', text: 'F' },
        { value: 'G', text: 'G' },
        { value: 'H', text: 'H' },
        { value: 'I', text: 'I' },
        { value: 'J', text: 'J' },
        { value: 'K', text: 'K' },
        { value: 'L', text: 'L' },
        { value: 'M', text: 'M' },
        { value: 'N', text: 'N' },
        { value: 'O', text: 'O' },
        { value: 'P', text: 'P' },
        { value: 'Q', text: 'Q' },
        { value: 'R', text: 'R' },
        { value: 'S', text: 'S' },
        { value: 'T', text: 'T' },
        { value: 'U', text: 'U' },
        { value: 'V', text: 'V' },
        { value: 'W', text: 'W' },
        { value: 'X', text: 'X' },
        { value: 'Y', text: 'Y' },
        { value: 'Z', text: 'Z' },
      ],
      permissions: [],
      modelName: 'ref_kbli',
      resourceRoute: 'refkbli',
      listPath: '/ref-kbli',
      route: this.$route.params.id,
      //check route edit
      url: this.$route.name,
      model: {
        kategori: '',
        kode: '',
        digit: '',
        judul: '',
        deskripsi: '',
      },
    }
  },
  watch: {},
  async created() {
    if (this.url == 'refkbli_edit') {
      await this.fetchData()
    }
  },
  methods: {
    async fetchData() {
      try {
        const response = await axios.get(
          '/backend/' + this.resourceRoute + '/' + this.route + '/edit'
        )
        const data = response.data
        this.model = data
      } catch (error) {}
    },
    //remove space
    removeSpace(val) {
      return val.replace(/\s/g, '')
    },
    countDigit() {
      this.model.digit = this.model.kode.length
    },
    async onSubmit() {
      this.pending = true
      let router = this.$router
      let action = this.isNew
        ? this.$app.route(`admin.${this.resourceRoute}.store`)
        : this.$app.route(`admin.${this.resourceRoute}.update`, {
            [this.modelName]: this.id,
          })

      let frm = new FormData()
      if (!this.isNew) {
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      let formData = this.$app.objectToFormData(this.model, frm)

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
  },
}
</script>

  <style lang="scss" scoped>
.image-preview {
  border-radius: 0.35rem;
  width: 135px;
  height: 135px;
  transition: ease-in-out 0.3s;
}
</style>
