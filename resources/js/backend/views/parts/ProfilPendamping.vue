<template>
  <div>
    <form>
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-form-group label="ID PHL" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.idphl"></b-form-input>
          </b-form-group>
          <b-form-group label="Nama Lengkap" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.nama "></b-form-input>
          </b-form-group>
          <b-form-group label="Alamat" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.alamat"></b-form-input>
          </b-form-group>
          <b-form-group label="Telepon" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.ponsel"></b-form-input>
          </b-form-group>
          <b-form-group label="Quota Peserta" :label-cols="3" horizontal>
            <b-form-input readonly v-mask="'#####'" :value="model.kuota_peserta"></b-form-input>
          </b-form-group>
          <div v-if="!shortView">
            <hr />
            <b-row class="mb-3">
              <b-col>
                <b-button
                  type="button"
                  variant="info"
                  size="sm"
                  v-b-tooltip.hover
                  title="Update Biodata dari data DUKCAPIL DKI"
                  class="float-right"
                  :disabled="loading"
                  @click.stop="updateProfil"
                >Update Biodata</b-button>
              </b-col>
            </b-row>
            <b-form-group label="NIK/Nomor KTP" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.nik"></b-form-input>
            </b-form-group>
            <b-form-group label="Nomor KK" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.kk"></b-form-input>
            </b-form-group>
            <b-form-group label="Nama Lengkap" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.nama"></b-form-input>
            </b-form-group>
            <b-form-group label="Jenis Kelamin" :label-cols="3" horizontal>
              <b-form-input readonly :value="jkString(model.jenis_kelamin)"></b-form-input>
            </b-form-group>
            <b-form-group label="Tempat Lahir" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.tempat_lahir"></b-form-input>
            </b-form-group>
            <b-form-group label="Tanggal Lahir" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.tgl_lahir"></b-form-input>
            </b-form-group>
            <b-form-group label="Agama" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.agama"></b-form-input>
            </b-form-group>
            <b-form-group label="Status Perkawinan" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.status_kawin"></b-form-input>
            </b-form-group>
            <b-form-group label="Status Hubungan Keluarga" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.status_keluarga"></b-form-input>
            </b-form-group>
            <b-form-group label="Pendidikan Terakhir" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.pendidikan"></b-form-input>
            </b-form-group>
            <b-form-group label="Pekerjaan" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.pekerjaan"></b-form-input>
            </b-form-group>
            <b-form-group label="Alamat" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.alamat"></b-form-input>
            </b-form-group>
            <b-form-group label="Nomor RT" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.no_rt"></b-form-input>
            </b-form-group>
            <b-form-group label="Nomor RW" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.no_rw"></b-form-input>
            </b-form-group>
            <b-form-group label="Kelurahan" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.kelurahan"></b-form-input>
            </b-form-group>
            <b-form-group label="Kecamatan" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.kecamatan"></b-form-input>
            </b-form-group>
            <b-form-group label="Kabupaten/Kotamadya" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.kabupaten"></b-form-input>
            </b-form-group>
            <b-form-group label="Provinsi" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.provinsi"></b-form-input>
            </b-form-group>
            <b-form-group label="Kode Pos" :label-cols="3" horizontal>
              <b-form-input readonly :value="model.kode_pos"></b-form-input>
            </b-form-group>
            <b-form-group label :label-cols="3" horizontal>
              <b-form-checkbox
                id="domisili_ktp"
                v-model="model.domisili_ktp"
                :value="true"
                :unchecked-value="false"
              >Alamat Domisili sama dengan Alamat KTP</b-form-checkbox>
            </b-form-group>
            <div v-if="domisiliTidakSamaDenganKtp">
              <b-form-group label="Alamat Domisili" :label-cols="3" horizontal>
                <b-form-input v-model="model.domisili_alamat"></b-form-input>
              </b-form-group>
              <b-form-group label="Nomor RT Domisili" :label-cols="3" horizontal>
                <b-form-input v-model="model.domisili_rt" v-mask="'##'"></b-form-input>
              </b-form-group>
              <b-form-group label="Nomor RW Domisili" :label-cols="3" horizontal>
                <b-form-input v-model="model.domisili_rw" v-mask="'##'"></b-form-input>
              </b-form-group>
              <b-form-group label="Kelurahan Domisili" :label-cols="3" horizontal>
                <b-form-input v-model="model.domisili_kelurahan"></b-form-input>
              </b-form-group>
              <b-form-group label="Kecamatan Domisili" :label-cols="3" horizontal>
                <b-form-input v-model="model.domisili_kecamatan"></b-form-input>
              </b-form-group>
              <b-form-group label="Kab/Kotamadya Domisili" :label-cols="3" horizontal>
                <b-form-input v-model="model.domisili_kabupaten"></b-form-input>
              </b-form-group>
              <b-form-group label="Provinsi Domisili" :label-cols="3" horizontal>
                <b-form-input v-model="model.domisili_provinsi"></b-form-input>
              </b-form-group>
              <b-form-group label="Kode Pos Domisili" :label-cols="3" horizontal>
                <b-form-input v-model="model.domisili_kodepos" v-mask="'#####'"></b-form-input>
              </b-form-group>
              <b-row>
                <b-col>
                  <b-button
                    type="button"
                    variant="info"
                    size="sm"
                    class="float-right"
                    :disabled="loading"
                    @click.stop="updateDomisili"
                  >Update Domisili</b-button>
                </b-col>
              </b-row>
            </div>
          </div>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
export default {
  name: 'ProfilPendamping',
  props: {
    shortView: {
      type: Boolean,
      default: false
    },
    model: {
      type: Object,
      default: function() {
        return {
          id: '',
          slug_path: '',
          idphl: '',
          nama: '',
          alamat: '',
          telp: '',
          kuota_peserta: '',
          nik: '',
          kk: '',
          nama: '',
          jenis_kelamin: '',
          tempat_lahir: '',
          tgl_lahir: '',
          agama: '',
          status_kawin: '',
          status_keluarga: '',
          pendidikan: '',
          pekerjaan: '',
          alamat: '',
          no_rt: '',
          no_rw: '',
          kelurahan: '',
          kecamatan: '',
          kabupaten: '',
          provinsi: '',
          kode_pos: '',
          domisili_ktp: true,
          domisili_alamat: '',
          domisili_rt: '',
          domisili_rw: '',
          domisili_kelurahan: '',
          domisili_kecamatan: '',
          domisili_kabupaten: '',
          domisili_provinsi: '',
          domisili_kodepos: ''
        }
      }
    }
  },
  data() {
    return {
      loading: false
    }
  },
  computed: {
    domisiliTidakSamaDenganKtp() {
      return !this.model.domisili_ktp
    }
  },
  methods: {
    jkString(jk) {
      if (typeof jk === 'undefined') return ''
      if (jk == 1) return 'Laki-Laki'
      if (parseInt(jk) !== 'NaN') return jk
      return 'Perempuan'
    },
    async updateProfil() {
      this.loading = true
      let router = this.$router
      let action = this.$app.route('admin.pendamping.update_profil', {
        pendamping: this.model.slug_path
      })

      try {
        let { data } = await this.$http.post(action,{})
        // Object.keys(data.data).forEach(key => {
        //   this.$set(this.model, key, data[key])
        //   // if (key in this.model) {
        //   //   this.model[key] = data[key]
        //   // }
        // })
        this.$emit('profil-updated')  //kasih tau parent component biar tampilan diupdate
        this.$app.noty[data.status](data.message)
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

      this.loading = false

    },
    async updateDomisili() {
      this.loading = true
      let router = this.$router
      let action = this.$app.route('admin.pendamping.update_domisili', {
        pendamping: this.model.slug_path
      })
      let frm = new FormData()

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        let { data } = await this.$http.post(action,formData)
        // Object.keys(data.data).forEach(key => {
        //   this.$set(this.model, key, data[key])
        //   // if (key in this.model) {
        //   //   this.model[key] = data[key]
        //   // }
        // })
        // this.$emit('profil-updated')  //kasih tau parent component biar tampilan diupdate
        this.$app.noty[data.status](data.message)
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

      this.loading = false

    }
  }
}
</script>
