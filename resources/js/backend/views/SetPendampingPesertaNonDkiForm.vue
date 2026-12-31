<template>
  <div>
    <b-form @submit.prevent="onSave">
      <b-row>
        <b-col xl="7">
          <b-card>
            <b-row class="my-3">
              <b-col>
                <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <b-container>
                  <div class="h5">Profil Peserta</div>
                  <hr>
                  <profil-peserta :model="model"></profil-peserta>
                </b-container>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
        <b-col xl="5">
          <b-card>
            <b-row class="my-3">
              <b-col>
                <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <b-container>
                  <div class="h5">Pilih Pendamping</div>
                  <hr>
                  <b-form-group class="mt-4 mb-0">
                    <b-form-radio-group
                      :id="'pendamping'"
                      v-model="model.pendamping_id"
                      stacked
                      required
                    >
                      <b-form-radio
                        v-for="item in pendamping"
                        :key="item.nama"
                        :value="item.id"
                        class="mb-3"
                        :disabled="item.sisa_kuota <= 0"
                      >
                        {{ item.nama }}
                        <small
                          class="font-weight-bold"
                        >(Tersedia {{ item.sisa_kuota }} dari total kuota {{ item.kuota_peserta }})</small>
                      </b-form-radio>
                    </b-form-radio-group>
                  </b-form-group>
                </b-container>
              </b-col>
            </b-row>
            <b-row slot="footer">
              <b-col md class="text-center">
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  variant="danger"
                  class="mr-2"
                  size="md"
                >{{ $t('buttons.back') }}</b-button>
                <b-button
                  type="submit"
                  variant="success"
                  size="md"
                  :disabled="loading"
                >Simpan</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </b-form>
  </div>
</template>

<script>
import ProfilPesertaSimple from './parts/ProfilPesertaSimple'

export default {
  name: 'SetPendampingPesertaNonDkiForm',
  components: {
    'profil-peserta': ProfilPesertaSimple
  },
  props: ['id'],
  data() {
    return {
      loading: false,
      model: {},
      pendamping: []
    }
  },
  created() {
    this.getDataPeserta()
    this.getPendampingSkpd()
  },
  methods: {
    async getDataPeserta() {
      this.loading = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.peserta.show`, {
              peserta: this.id
            })
          )

          Object.keys(data).forEach(key => {
            this.$set(this.model, key, data[key])
          })
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    async getPendampingSkpd() {
      let vm = this
      vm.loading = true
      try {
        let url = this.$app.route('admin.pendamping.list_by_skpd', {
          // skpd: this.$app.profil.skpd?.skpd_baru?.slug_path ?? this.$app.profil.skpd.slug_path
          skpd: this.$app.profil.skpd.slug_path
        })
        let { data } = await this.$http.get(url)

        this.pendamping = data
      } catch (error) {
        vm.loading = false
      }
    },
    async onSave() {
      this.loading = true
      let router = this.$router
      let action = this.$app.route('admin.peserta.set_pendamping',{pks: this.model.pks.slug_path})
      // console.log(action);
      // return
      let formData = this.$app.objectToFormData({
        pks_id: this.model.pks.id,
        pendamping_id: this.model.pendamping_id,
        ponsel: this.model.ponsel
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

<style scoped>
.hide-me {
  position: relative;
  width: 0;
  height: 0;
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}
</style>
