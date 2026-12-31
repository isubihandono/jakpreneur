<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row>
        <b-col xl="12">
          <b-card>
            <h1>Proses Validasi Registrasi Peserta Non DKI</h1>
            <reg-peserta :model="model"></reg-peserta>

            <hr />

            <b-form-group label="Status Validasi" horizontal :label-cols="3">
              <b-form-radio-group
                id="status"
                required
                v-model="model.status_validasi"
                :disabled="statusValidasi"
                name="status_validasi"
              >
                <b-form-radio value="accept">Diterima</b-form-radio>
                <b-form-radio value="reject">Ditolak</b-form-radio>
              </b-form-radio-group>
            </b-form-group>

            <!-- <b-form-group
              v-show="model.status_validasi == 'accept'"
              label="Pilih Pendamping"
              :label-cols="3"
            >
              <b-form-radio-group
                id="pendamping"
                v-model="model.pendamping_id"
                stacked
                required
              >
                <b-form-radio v-for="item in pendamping" :key="item.nama" :value="item.id" :disabled="item.sisa_kuota <= 0">
                  {{ item.nama }}
                  <small
                    class="font-weight-bold"
                  >(Tersedia {{ item.sisa_kuota }} dari total kuota {{ item.kuota_peserta }})</small>
                </b-form-radio>
              </b-form-radio-group>
            </b-form-group> -->
            <b-form-group
              label="Catatan Validator"
              label-for="catatan_validasi"
              horizontal
              :label-cols="3"
              :feedback="feedback('catatan_validasi')"
            >
              <b-form-textarea
                id="catatan_validasi"
                name="catatan_validasi"
                required
                v-model="model.catatan_validasi"
                :state="state('catatan_validasi')"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-right"
                  :disabled="loading"
                >Simpan</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import PesertaRegistrasiNonDki from './parts/PesertaRegistrasiNonDki'

export default {
  name: 'RegistrasiNonDkiProses',
  components: {
    'reg-peserta': PesertaRegistrasiNonDki
  },
  props: ['id'],
  data() {
    return {
      validation: {},
      statusValidasi: false,
      loading: false,
      pendamping: [],
      model: {}
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      try {
        let url = this.$app.route('admin.registrasi.show', {
          registrasi: this.id
        })
        let { data } = await this.$http.get(url)

        // if (data.skpd !== null) {
        //   let urlPendamping = this.$app.route('admin.pendamping.list_by_skpd', {
        //     skpd: data.skpd.slug_path
        //   })
        //   let dataPendamping = await this.$http.get(urlPendamping)
        //   this.pendamping = dataPendamping.data
        // }

        Object.keys(data).forEach(key => {
          this.$set(this.model, key, data[key])
          // if (key in this.model) {
          //   this.model[key] = data[key]
          // }
        })

        this.statusValidasi =
          this.model.status_validasi == 'pending' ? false : true
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
      this.loading = false
    },
    feedback(name) {
      if (this.state(name)) {
        return this.validation.errors[name][0]
      }
    },
    state(name) {
      return this.validation.errors !== undefined &&
        this.validation.errors.hasOwnProperty(name)
        ? 'invalid'
        : null
    },
    async onSubmit() {
      this.loading = true
      let router = this.$router
      let action = this.$app.route('admin.registrasi.validasi_nondki', {
        registrasi: this.id
      })
      let formData = this.$app.objectToFormData({
        id: this.model.id,
        slug_path: this.model.slug_path,
        status_validasi: this.model.status_validasi,
        catatan_validasi: this.model.catatan_validasi
      })

      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false

        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
        }
      } catch (e) {
        this.loading = false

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

        this.$app.error(e)
      }
    }
  }
}
</script>
