<template>
  <div>
    <form>
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-form-group label="NIK/Nomor KTP" :label-cols="3">
            <b-form-input readonly :value="model.nik" plaintext></b-form-input>
          </b-form-group>
          <b-form-group label="Nomor KK" :label-cols="3">
            <b-form-input readonly :value="model.kk" plaintext></b-form-input>
          </b-form-group>
          <b-form-group
            label-cols-sm="4"
            label-cols-lg="3"
            content-cols-sm
            content-cols-lg="7"
            label="NPWP"
            label-for="npwp"
          >
            <div class="d-flex">
              <div class="input flex-fill">
                <b-form-input
                  type="text"
                  v-model="model.npwp"
                  v-mask="'##.###.###.#-###.###'"
                  plaintext
                  required
                  autocomplete="off"
                ></b-form-input>
              </div>
              <div
                class="button-change flex-fill"
                @click="editKontakBio('npwp')"
              >
                <i class="fe fe-edit mr-1"></i> Ubah
              </div>
            </div>
          </b-form-group>
          <!-- <b-form-group label="Nama Lengkap" :label-cols="3">
            <b-form-input readonly :value="model.nama"></b-form-input>
          </b-form-group> -->
          <b-form-group label="Jenis Kelamin" :label-cols="3">
            <b-form-input
              readonly
              :value="jkString(model.jenis_kelamin)"
              plaintext
            ></b-form-input>
          </b-form-group>
          <b-form-group label="Tempat, Tanggal Lahir" :label-cols="3">
            <b-form-input
              readonly
              :value="model.tempat_lahir + ', ' + model.tgl_lahir"
              plaintext
            ></b-form-input>
          </b-form-group>
          <!-- <b-form-group label="Tanggal Lahir" :label-cols="3">
            <b-form-input readonly :value="model.tgl_lahir"></b-form-input>
          </b-form-group> -->
          <b-form-group label="Agama" :label-cols="3">
            <b-form-input
              readonly
              :value="model.agama"
              plaintext
            ></b-form-input>
          </b-form-group>
          <b-form-group label="Status Perkawinan" :label-cols="3">
            <b-form-input
              readonly
              :value="model.status_kawin"
              plaintext
            ></b-form-input>
          </b-form-group>
          <b-form-group label="Status Hubungan Keluarga" :label-cols="3">
            <b-form-input
              readonly
              :value="model.status_keluarga"
              plaintext
            ></b-form-input>
          </b-form-group>
          <b-form-group label="Pendidikan Terakhir" :label-cols="3">
            <div class="d-flex">
              <div class="input flex-fill">
                <b-form-input
                  id="pendidikan"
                  type="text"
                  v-model="model.pendidikan"
                  plaintext
                  required
                ></b-form-input>
              </div>
              <div
                class="button-change flex-fill"
                @click="editKontakBio('pendidikan')"
              >
                <i class="fe fe-edit mr-1"></i> Ubah
              </div>
            </div>
          </b-form-group>
          <b-form-group label="Pekerjaan" :label-cols="3">
            <b-form-input
              readonly
              :value="model.pekerjaan"
              plaintext
            ></b-form-input>
          </b-form-group>
          <b-form-group label="Alamat" :label-cols="3">
            <p
              class="form-control-static rounded pt-2 pb-2"
              style="background-color: #fff; border: 1px solid rgba(0, 40, 100, 0);"
              plaintext
            >
              {{ getAlamat(model) }}
            </p>
          </b-form-group>
          <!-- <b-form-group label="Alamat" :label-cols="3">
            <b-form-input readonly :value="getAlamat(model)"></b-form-input>
          </b-form-group>
          <b-form-group label="Nomor RT" :label-cols="3">
            <b-form-input readonly :value="model.no_rt"></b-form-input>
          </b-form-group>
          <b-form-group label="Nomor RW" :label-cols="3">
            <b-form-input readonly :value="model.no_rw"></b-form-input>
          </b-form-group>
          <b-form-group label="Kelurahan" :label-cols="3">
            <b-form-input readonly :value="model.kelurahan"></b-form-input>
          </b-form-group>
          <b-form-group label="Kecamatan" :label-cols="3">
            <b-form-input readonly :value="model.kecamatan"></b-form-input>
          </b-form-group>
          <b-form-group label="Kabupaten/Kotamadya" :label-cols="3">
            <b-form-input readonly :value="model.kabupaten"></b-form-input>
          </b-form-group>
          <b-form-group label="Provinsi" :label-cols="3">
            <b-form-input readonly :value="model.provinsi"></b-form-input>
          </b-form-group>
          <b-form-group label="Kode Pos" :label-cols="3">
            <b-form-input readonly :value="model.kode_pos"></b-form-input>
          </b-form-group> -->
          <b-form-group label :label-cols="3">
            <b-form-checkbox
              id="domisili_ktp"
              v-model="model.domisili_ktp"
              :value="true"
              :unchecked-value="false"
            >
              Alamat Domisili sama dengan Alamat KTP
            </b-form-checkbox>
          </b-form-group>
          <div v-if="domisiliTidakSamaKtp">
            <b-form-group label="Alamat Domisili" :label-cols="3">
              <b-form-input v-model="model.domisili_alamat"></b-form-input>
            </b-form-group>
            <b-form-group label="Nomor RT Domisili" :label-cols="3">
              <b-form-input
                v-model="model.domisili_rt"
                v-mask="'##'"
              ></b-form-input>
            </b-form-group>
            <b-form-group label="Nomor RW Domisili" :label-cols="3">
              <b-form-input
                v-model="model.domisili_rw"
                v-mask="'##'"
              ></b-form-input>
            </b-form-group>
            <b-form-group label="Kelurahan Domisili" :label-cols="3">
              <b-form-input v-model="model.domisili_kelurahan"></b-form-input>
            </b-form-group>
            <b-form-group label="Kecamatan Domisili" :label-cols="3">
              <b-form-input v-model="model.domisili_kecamatan"></b-form-input>
            </b-form-group>
            <b-form-group label="Kab/Kotamadya Domisili" :label-cols="3">
              <b-form-input v-model="model.domisili_kabupaten"></b-form-input>
            </b-form-group>
            <b-form-group label="Provinsi Domisili" :label-cols="3">
              <b-form-input v-model="model.domisili_provinsi"></b-form-input>
            </b-form-group>
            <b-form-group label="Kode Pos Domisili" :label-cols="3">
              <b-form-input
                v-model="model.domisili_kodepos"
                v-mask="'#####'"
              ></b-form-input>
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
                >
                  Update Domisili
                </b-button>
              </b-col>
            </b-row>
          </div>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
export default {
  name: 'ProfilPeserta',
  props: {
    model: {
      type: Object,
      default: function() {
        return {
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
          domisili_ktp: '',
          domisili_alamat: '',
          domisili_rt: '',
          domisili_rw: '',
          domisili_kelurahan: '',
          domisili_kecamatan: '',
          domisili_kabupaten: '',
          domisili_provinsi: '',
          domisili_kodepos: '',
          npwp: ''
        }
      }
    }
  },
  data() {
    return {
      urlQr: '',
      sizeQr: 200,
      loading: false,
      loadingPendidikan: false,
      editEducation: false,
      selectedPendidikan: null,
      dataPendidikan: []
    }
  },
  computed: {
    domisiliTidakSamaKtp() {
      return !this.model.domisili_ktp
    }
  },
  methods: {
    getAlamat(d) {
      return (
        d.alamat +
        (_.isEmpty(d.no_rt) ? '' : ' RT ' + d.no_rt) +
        (_.isEmpty(d.no_rw) ? '' : ' RW ' + d.no_rw) +
        (_.isEmpty(d.kelurahan) ? '' : ', KEL. ' + d.kelurahan) +
        (_.isEmpty(d.kecamatan) ? '' : ', KEC. ' + d.kecamatan) +
        (_.isEmpty(d.kabupaten) ? '' : ', ' + d.kabupaten) +
        (_.isEmpty(d.provinsi) ? '' : ', ' + d.provinsi) +
        (_.isEmpty(d.kode_pos) ? '' : ', ' + d.kode_pos)
      )
    },
    jkString(jk) {
      if (typeof jk === 'undefined') return ''
      if (jk == 1) return 'Laki-Laki'
      return 'Perempuan'
    },
    editKontakBio(type) {
      this.$emit('edit-bio', type)
    },
    async updateDomisili() {
      this.loading = true
      let router = this.$router
      let action = this.$app.route('admin.peserta.update_domisili', {
        peserta: this.model.slug_path
      })
      let frm = new FormData()

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        let { data } = await this.$http.post(action, formData)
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
