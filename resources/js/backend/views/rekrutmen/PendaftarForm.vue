<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">Pendaftaran Seleksi Pendamping</h3>

            <SeleksiDetail :model="data"></SeleksiDetail>

            <b-form-group label-cols-md="1" class="text-center">
              <h3 v-if="!bolehMendaftar">
                <b-badge
                  variant="warning"
                >Anda hanya boleh mengikuti satu seleksi dalam waktu bersamaan.</b-badge>
              </h3>
              <b-form-checkbox
                v-else
                id="checkbox-1"
                v-model="accepted"
                name="checkbox-1"
                :value="true"
                :unchecked-value="false"
              >
                <strong>Saya dengan ini menyatakan untuk mengikuti seleksi pendamping PKT Pemprov DKI Jakarta sesuai ketentuan dan prosedur yang berlaku.</strong>
              </b-form-checkbox>
            </b-form-group>
            <!-- <peserta-dokumen v-if="accepted"></peserta-dokumen> -->
            <component :is="uploadDokumen" v-if="accepted"></component>
            <hr />
            <b-form-group label-cols-md="1" class="text-center">
              <em>Catatan:</em>
              <span>Segera upload/perbarui dokumen pendukung melalui menu 'Dokumen Saya' agar bisa dinyatakan telah melengkapi berkas pendaftaran.</span>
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
                  class="float-right mr-1"
                  :disabled="!bisaMendaftar"
                >Mendaftar</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
//form input pendaftaran oleh masyarakat dan pendamping
import SeleksiDetail from '../parts/SeleksiDetail'
import PesertaDokumen from '../peserta/DokumenList'
import PendampingDokumen from '../pendamping/DokumenList'

export default {
  name: 'PendaftarForm',
  components: {
    SeleksiDetail,
    PesertaDokumen,
    PendampingDokumen
  },
  props: ['id'],
  data() {
    return {
      loading: false,
      modelName: 'record',
      resourceRoute: 'rekrutmen-seleksi',
      accepted: false,
      data: null,
      sudahMendaftar: false,
      sedangRekrutmen: false, //sedang proses rekrutmen di tahun berjalan
      lulusRekrutmen: false, //sudah lulus rekrutmen di tahun berjalan
      listPath: 'seleksi_saya_list'
    }
  },
  computed: {
    bisaMendaftar() {
      //user hanya bisa mendaftar satu rekrutmen di satu tahun anggaran
      //jika gagal baru dapat mengikuti kembali rekrutmen lainnya
      return (
        !this.sudahMendaftar &&
        !this.sedangRekrutmen &&
        !this.lulusRekrutmen &&
        this.accepted &&
        this.$app.user.can('Manage Rekrutmen Pendamping Sendiri')
      )
    },
    bolehMendaftar: function() {
      return (
        !this.sudahMendaftar &&
        !this.sedangRekrutmen &&
        !this.lulusRekrutmen
      )
    },
    uploadDokumen: function() {
      if (this.$app.user.is_peserta) return 'PesertaDokumen'
      if (this.$app.user.is_pendamping) return 'PendampingDokumen'
      return ''
    }
  },
  async created() {
    await this.fetchData()
    if (this.sudahMendaftar) {
      this.$app.alert.info(
        'Anda sudah terdaftar di seleksi tersebut! Anda hanya bisa mendaftar seleksi kembali jika anda dinyatakan tidak lulus di seleksi yang anda ikuti saat ini.'
      )
    } else if (this.sedangRekrutmen) {
      this.$app.alert.info(
        'Anda sedang mengikuti seleksi pendamping! Anda hanya bisa mendaftar seleksi kembali jika anda dinyatakan tidak lulus di seleksi yang anda ikuti saat ini.'
      )
    } else if (this.lulusRekrutmen) {
      this.$app.alert.info('Anda sudah lulus seleksi pendamping!')
    }
  },
  methods: {
    async fetchData() {
      this.loading = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.${this.resourceRoute}.show`, {
              [this.modelName]: this.id
            })
          )

          //pastikan status_registrasi masih 'Buka'
          if (data.status_registrasi == 'Tutup') {
            this.$app.alert.error('Pendaftaran Seleksi telah ditutup!')
            this.$router.go(-1)
            return
          }
          this.data = data
          this.sudahMendaftar = data.sudah_mendaftar
          this.sedangRekrutmen = data.sedang_rekrutmen
          this.lulusRekrutmen = data.lulus_rekrutmen
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    async onSubmit() {
      this.loading = true
      let router = this.$router
      let action = this.$app.route(`admin.${this.resourceRoute}.mendaftar`, {
        [this.modelName]: this.id
      })

      let frm = new FormData()

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false

        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push({ name: this.listPath })
        } else {
          router.go(-1)
        }
      } catch (e) {
        this.loading = false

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
    }
  }
}
</script>
