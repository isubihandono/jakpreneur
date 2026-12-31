<template>
  <div>
    <hr>
    <b-row class="justify-content-center">
      <b-col xl="12" v-if="selectedPage == 1">
        <b-form-group :label-cols="3">
          <template slot="label">
            Nama Pendamping
          </template>
          <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
            <b-input
              id="nama_pendamping"
              name="nama_pendamping"
              v-model="model.identifikasiPeserta.pendamping.nama"
              disabled
            ></b-input>
          </b-input-group>
        </b-form-group>
        <b-form-group :label-cols="3">
          <template slot="label">
            Nama Peserta
          </template>
          <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
            <b-input
              id="nama_peserta"
              name="nama_peserta"
              v-model="model.identifikasiPeserta.nama"
              disabled
            ></b-input>
          </b-input-group>
        </b-form-group>
        <b-form-group :label-cols="3">
          <template slot="label">
            NIK
          </template>
          <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
            <b-input
              id="nik"
              name="nik"
              v-model="model.identifikasiPeserta.nik"
              disabled
            ></b-input>
          </b-input-group>
        </b-form-group>
        <b-form-group :label-cols="3">
          <template slot="label">
            Usia
          </template>
          <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
            <b-input
              id="usia"
              name="usia"
              v-model="age"
              disabled
            ></b-input>
          </b-input-group>
        </b-form-group>
        <b-form-group :label-cols="3">
          <template slot="label">
            Pendidikan
          </template>
          <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
            <b-input
              id="pendidikan"
              name="pendidikan"
              v-model="model.identifikasiPeserta.pendidikan"
              disabled
            ></b-input>
          </b-input-group>
        </b-form-group>
        <b-form-group :label-cols="3">
          <template slot="label">
            Email
          </template>
          <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
            <b-input
              id="email"
              name="email"
              v-model="model.identifikasiPeserta.email"
              disabled
            ></b-input>
          </b-input-group>
        </b-form-group>
        <b-form-group :label-cols="3">
          <template slot="label">
            Nomor Telepon
          </template>
          <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
            <b-input
              id="ponsel"
              name="ponsel"
              v-model="model.identifikasiPeserta.ponsel"
              disabled
            ></b-input>
          </b-input-group>
        </b-form-group>
        <b-form-group :label-cols="3">
          <template slot="label">
            SKPD Pengampu
          </template>
          <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
            <!-- <b-input
              id="skpd"
              name="skpd"
              v-model="model.identifikasiPeserta.skpd.nama"
              disabled
            ></b-input> -->
            <b-form-textarea
              id="skpd"
              name="skpd"
              v-model="model.identifikasiPeserta.skpd.nama"
              :rows="5"
              :max-rows="15"
              disabled
            ></b-form-textarea>
          </b-input-group>
        </b-form-group>
        <b-form-group :label-cols="3">
          <template slot="label">
            Alamat
          </template>
          <b-row>
            <b-col lg="12" md="12" sm="12">
              <b-card
                bg-variant="primary"
                class="rounded alamat-rumah"
              >
                <b-row>
                  <b-col lg="4" md="4" sm="12">
                    <div class="label-small">Kabupaten</div>
                    <div>{{ model.identifikasiPeserta.kabupaten }}</div>
                  </b-col>
                  <b-col lg="4" md="4" sm="12">
                    <div class="label-small">Kecamatan</div>
                    <div>{{ model.identifikasiPeserta.kecamatan }}</div>
                  </b-col>
                  <b-col lg="4" md="4" sm="12">
                    <div class="label-small">Kelurahan</div>
                    <div>{{ model.identifikasiPeserta.kelurahan }}</div>
                  </b-col>
                  <b-col lg="12" md="12" sm="12" class="mt-2">
                    <div class="label-small">Alamat Lengkap</div>
                    <div>{{ model.identifikasiPeserta.alamat+', RT .'+model.identifikasiPeserta.no_rt+', RW.'+model.identifikasiPeserta.no_rw }}</div>
                  </b-col>
                </b-row>
              </b-card>
            </b-col>
          </b-row>
        </b-form-group>
      </b-col>
      <b-col xl="12" v-if="selectedPage == 2">
        <FormProfilUsaha
          :peserta="model.identifikasiPeserta ? model.identifikasiPeserta.slug_path : null"
          :model="model.profil_usaha"
        ></FormProfilUsaha>
      </b-col>
      <b-col xl="12" v-if="selectedPage == 3">
        <FormPangsaPasar
          :peserta="model.identifikasiPeserta ? model.identifikasiPeserta.slug_path : null"
          :model="model.pangsa_pasar"
        ></FormPangsaPasar>
      </b-col>
      <b-col xl="12" v-if="selectedPage == 4">
        <FormKesimpulanSaran
          :peserta="$app.user.profil.slug_path"
          :model="model.kesimpulan_saran"
        ></FormKesimpulanSaran>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import _ from 'lodash'
import moment from 'moment'

import FormPangsaPasar from '../parts/identifikasipeserta/FormPangsaPasar'
import FormProfilUsaha from '../parts/identifikasipeserta/FormProfilUsaha'
import FormKesimpulanSaran from '../parts/identifikasipeserta/FormKesimpulanSaran'

export default {
  name: 'ProfilIdentifikasi',
  components: {
    FormPangsaPasar,
    FormProfilUsaha,
    FormKesimpulanSaran,
  },
  props: {
    model: {
      type: Object,
      default: () => {}
    },
    selectedPage: {
      type: Number,
      default: 1
    },
    pageName: {
      type: String,
      default: ''
    },
    pages: {
      type: Array,
      default: () => {
        return []
      }
    }
  },
  inject: ['getParentValidator'],
  data() {
    return {
      tahun: null
    }
  },
  computed: {
    age() {
      if(this.tahun) {
        const hari = this.tahun
        let thn = this.model.identifikasiPeserta.tgl_lahir ? this.model.identifikasiPeserta.tgl_lahir.date : null
        let age = moment(this.tahun).diff(moment(thn).format('YYYY-MM-DD'), 'years')
        age = age + " Tahun"
        return age;
      }
      return 0 + " Tahun"
    }
  },
  created() {
    this.$validator = this.getParentValidator
    this.loading = true
    this.getYear()
  },
  methods: {
    async getYear(){
      let { data } = await this.$http.get(
        this.$app.route(`admin.datetime`)
      )
      this.tahun = moment(data.date).format('YYYY-MM-DD')
    }
  }
}
</script>

<style lang="scss">

</style>
