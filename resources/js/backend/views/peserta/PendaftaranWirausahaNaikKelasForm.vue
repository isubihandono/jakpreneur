<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">Pendaftaran Peserta PKT Wirausaha Naik Kelas</h3>
            <keep-alive>
              <component
                :is="'ProfilMeningkatkanUsaha'"
                :model="model"
              ></component>
            </keep-alive>
            <b-form-group
              label-for="jenis_usaha"
              horizontal
              :label-cols="3"
            >
              <template slot="label">
                Pilih Pelatihan yang akan anda ikuti <i class="fe fe-check-square text-danger"></i>
              </template>
              <b-input class="hide-me" :required="!model.pelatihan"></b-input>
              <v-select2
                id="pelatihan"
                ref="pelatihan"
                label="id"
                required
                v-model="model.pelatihan"
                :filterable="false"
                :options="pelatihans"
                @search="onSearchPelatihan"
                @search:focus="startSearchPelatihan"
              >
                <template slot="spinner">
                  <ve-loading :active="loadPelatihan" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Ketik Nama Pelatihan/SKPD Penyelenggara</template>
                <template slot="option" slot-scope="option">
                  <!-- <div v-if="typeof option.nama !== 'undefined'">
                    <div class="d-flex w-100 justify-content-between">
                      <h5 class="mb-1">{{ option.nama }}</h5>
                      <small>Sisa Kuota {{ option.total_kuota - option.total_peserta }} peserta</small>
                    </div>
                    <p class="mb-1">{{ option.keterangan }}</p>
                    <small v-if="option.skpd !== null">Diselenggarakan oleh {{ option.skpd.nama }}, Lokasi Pelatihan: {{ option.lokasi }}</small>
                  </div>-->
                  <div v-if="typeof option.nama !== 'undefined'" class="border shadow p-3">
                    <div class="d-flex w-100 justify-content-between">
                      <h5 class="mb-1" style="white-space:pre-wrap;">{{ option.nama }}</h5>
                    </div>
                    <small
                      class="font-italic"
                    >Sisa Kuota {{ option.sisa_kuota_aktif }} peserta</small>
                    <p class="mb-1 mt-1" style="white-space:pre-wrap;">{{ option.keterangan }}</p>
                    <small
                      v-if="option.skpd !== null"
                      style="white-space:pre-wrap;"
                    >Diselenggarakan oleh {{ option.skpd.nama }}, Lokasi Pelatihan: {{ option.lokasi }}</small>
                  </div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div v-if="typeof option.nama !== 'undefined'" class="border shadow p-3 text-dark">
                    <div class="d-flex w-100 justify-content-between">
                      <h5 class="mb-1" style="white-space:pre-wrap;">{{ option.nama }}</h5>
                    </div>
                    <small
                      class="font-italic"
                    >Sisa Kuota {{ option.total_kuota - option.total_peserta }} peserta</small>
                    <p class="mb-1 mt-1" style="white-space:pre-wrap;">{{ option.keterangan }}</p>
                    <small
                      v-if="option.skpd !== null"
                      style="white-space:pre-wrap;"
                    >Diselenggarakan oleh {{ option.skpd.nama }}, Lokasi Pelatihan: {{ option.lokasi }}</small>
                  </div>
                </template>
              </v-select2>
            </b-form-group>
            <b-form-group v-if="! isQuotaAvailabel" label-for="antrian" horizontal :label-cols="3">
              <b-form-checkbox
                id="antrian"
                v-model="model.antrian"
                size="lg"
                required
                value="accepted"
                unchecked-value="not_accepted"
              >
                <p>Ikut Antrian.</p>
              </b-form-checkbox>
            </b-form-group>
            <b-form-group
              label-for="pernyataan"
              horizontal
              style="margin-bottom: 10rem;"
              :label-cols="3"
            >
              <template slot="label">
                Surat Pernyataan <i class="fe fe-check-square text-danger"></i>
              </template>
              <b-form-checkbox
                id="pernyataan"
                v-model="model.pernyataan"
                required
                size="lg"
                value="accepted"
                unchecked-value="not_accepted"
              >
                <p>Dengan ini saya menyatakan bahwa data yang saya isikan adalah benar dan sesuai dengan kenyataan sebenarnya. Jika pada kemudian hari ditemukan kesalahan/ketidak sesuaian data maka saya bersedia untuk memperbaiki dan siap menerima konsekuensi termasuk pembatalan kepesertaan pada program PKT Pemprov DKI Jakarta ini.</p>
              </b-form-checkbox>
            </b-form-group>
            <p>
              <ins>
                <strong>
                  <em>
                    <i class="fe fe-check-square text-danger"></i>Isian tersebut harus diisi / dipilih / dicentang!
                  </em>
                </strong>
              </ins>
            </p>
            <b-row slot="footer">
              <b-col>
                <b-button
                  to="/peserta-pendaftaran"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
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
import ProfilMeningkatkanUsaha from '../parts/ProfilMeningkatkanUsaha'
import { WIRAUSAHA_NAIK_KELAS } from '../../reference/enum.js'

export default {
  name: 'PendaftaranForm',
  components: {
    ProfilMeningkatkanUsaha
  },
  data() {
    return {
      loading: false,
      loadPelatihan: false,
      pelatihans: [],
      modelName: 'peserta_pendaftaran',
      resourceRoute: 'peserta-pendaftaran',
      listPath: '/peserta-pendaftaran',
      model: {
        kelompok_sasaran: null,
        pelatihan: null,
        antrian: null,
        pernyataan: 'not_accepted'
      }
    }
  },
  computed: {
    isQuotaAvailabel: function() {
      return (
        this.model.pelatihan === null ||
        this.model.pelatihan.sisa_kuota_aktif >
          0
      )
    }
  },
  watch: {
    'model.kelompok_sasaran': function(vnew, vold) {
      this.model.pelatihan = null
      this.pelatihans = []
    }
  },
  async created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true

      let { data } = await this.$http.get(
        this.$app.route(`api.kelompok-sasaran.by_id`, {id: WIRAUSAHA_NAIK_KELAS})
      )

      this.model.kelompok_sasaran = data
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
      let action = this.$app.route(`admin.${this.resourceRoute}.store`)
      let formData = this.$app.objectToFormData(this.model)

      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false
        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        }
      } catch (e) {
        this.loading = false

        if (typeof e == 'undefined') return
        if (this.isEmptyObject(e.response)) return

        // Validation errors
        if (e.response.status === 422) {
          this.validation = e.response.data
          return
        }

        this.$app.errorAlert(e)
      }
    },
    onSearchPelatihan(search, loading) {
      loading(true)
      this.searchPelatihan(loading, search, this)
    },
    searchPelatihan: _.debounce((loading, search, vm) => {
      vm.loadPelatihan = true
      vm.$http
        .get(
          vm.$app.route(`admin.peserta-pelatihan.kelompok_pelatihan`, {
            pks: vm.model.kelompok_sasaran.slug_path,
            q: search
          })
        )
        .then(res => {
          // vm.pelatihans = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.pelatihans = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadPelatihan = false
        })
    }, 350),
    startSearchPelatihan() {
      if (this.pelatihans.length > 0) return
      this.onSearchPelatihan('', () => {})
    }
  }
}
</script>
