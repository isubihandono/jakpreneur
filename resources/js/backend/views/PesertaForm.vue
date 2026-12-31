<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSave">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">{{ isNew ? 'Tambah Peserta' : 'Edit Peserta' }}</h3>
            <b-row>
              <b-col>
                <b-form-group label="NIK/Nomor KTP" label-for="nik" :feedback="feedback('nik')">
                  <b-form-input
                    id="nik"
                    name="nik"
                    required
                    placeholder="Nomor Induk Kependudukan"
                    v-model="model.nik"
                    v-mask="'################'"
                    :state="state('nik')"
                  ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label="Nomor KK" label-for="kk" :feedback="feedback('kk')">
                  <b-form-input
                    id="kk"
                    name="kk"
                    required
                    placeholder="Nomor Kartu Keluarga"
                    v-model="model.kk"
                    v-mask="'################'"
                    :state="state('kk')"
                  ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col cols="2">
                <b-form-group label="&nbsp;">
                  <b-button class="text-middle" @click.stop="cekNik">Cari Data</b-button>
                  <template slot="label">
                    <span>&nbsp;</span>
                  </template>
                </b-form-group>
              </b-col>
            </b-row>
            <b-form-group
              :label="$t('validation.attributes.email')"
              label-for="email"
              horizontal
              :label-cols="3"
              :feedback="feedback('email')"
            >
              <b-form-input
                id="email"
                name="email"
                type="email"
                required
                :placeholder="$t('validation.attributes.email')"
                v-model="model.email"
                v-validate="'required|email|emailIsExist'"
                data-vv-name="email"
                data-vv-delay="600"
                :class="{'is-invalid': errors.has('email')}"
                :state="state('email')"
              ></b-form-input>
              <div
                v-show="errors.has('email')"
                class="invalid-feedback"
                v-cloak
              >{{ errors.first('email') }}</div>
            </b-form-group>
            <b-form-group
              label="Ponsel"
              label-for="ponsel"
              horizontal
              :label-cols="3"
              :feedback="feedback('ponsel')"
            >
              <b-form-input
                id="ponsel"
                name="ponsel"
                placeholder="Nomor HP"
                required
                v-model="model.ponsel"
                :state="state('ponsel')"
              ></b-form-input>
            </b-form-group>
            <b-row slot="footer">
              <b-col>
                <b-button to="/peserta" exact class="float-right" variant="danger" size="sm">{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage User')"
                >{{ isNew ? 'Simpan' : 'Update' }}</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
    <b-modal v-model="showDukcapil" title="Data Dukcapil DKI Jakarta" size="lg">
      <ProfilDukcapil v-if="showDukcapil" :model="modelDukcapil"></ProfilDukcapil>
      <div slot="modal-footer" class="w-100">
        <b-btn size="sm" class="float-right" variant="primary" @click="showDukcapil=false">Close</b-btn>
      </div>
    </b-modal>
  </div>
</template>

<script>
import form from '../mixins/form'
import ProfilDukcapil from './parts/ProfilDukcapil'
import moment from 'moment'

export default {
  name: 'PesertaForm',
  components: {
    ProfilDukcapil
  },
  mixins: [form],
  data() {
    return {
      loading: false,
      showDukcapil: false,
      modelDukcapil: null,
      modelName: 'peserta',
      resourceRoute: 'peserta',
      listPath: '/peserta',
      model: {
        nik: null,
        email: null,
        ponsel: null
      }
    }
  },
  async created() {
    this.fetchData()

    const isEmailExist = value => {
      //call api check email if exist
      return this.$http
        .post(this.$app.route('api.registrasi.check-email'), {
          email: value
        })
        .then(response => {
          return response.data
        })
    }

    this.$validator.extend(
      'emailIsExist',
      {
        validate: isEmailExist,
        getMessage: (field, params, data) =>
          (data && data.message) || 'Something went wrong on validation'
      },
      {
        immediate: false
      }
    )
  },
  methods: {
    onModelChanged() {
      return true
    },
    isValidKK(nokk) {  //compare with current model
      if (this.model.kk === nokk) {
        return true
      }

      //jika kk di scrambel dengan xxxx maka hanya sebagian saja yg perlu dicek
      let kk = nokk.replace(/x/g,'')
      let reg = new RegExp(kk,"i")
      if (this.model.kk.search(reg) === 0) {
        return true
      }

      return false
    },
    async cekNik(showProfil = true) {
      // this.showDukcapil = true
      let vm = this
      let this_page = window.location.pathname.split('/').pop();

      this.loading = true
      let { data } = await this.$http
        .post(this.$app.route('admin.dukcapil.cek', { nik: this.model.nik, ref: this_page }))
        .catch(error => {
          this.loading = false
          vm.$app.swal(
            'Cari NIK di DUKCAPIL DKI Jakarta tidak bisa dilakukan.' +
              error.status
          )
        })

      if (typeof data === 'undefined') return false

      this.loading = false
      if (data.status == '1') {
        let item = data.data
        if(item.errorCode){
          vm.$app.swal({
            title : 'Error '+item.errorCode,
            text : data.message,
            type: "error"
          })

          return false
        }
        else {
          //jika kk dan nik tidak cocok maka tampilkan pesan invalid
          if (!this.isValidKK(item.NO_KK)) {
            this.$app.swal('Nomor KK tidak cocok!')
            return false
          }
          if (!showProfil) return true
          let profil = {
            nik: item.NIK,
            kk: item.NO_KK,
            nama: item.NAMA_LGKP,
            jenis_kelamin: item.JENIS_KLMIN == '1' ? 'LAKI-LAKI' : 'PEREMPUAN',
            tempat_lahir: item.TMPT_LHR,
            tgl_lahir: item.TGL_LHR,
            agama: item.DSC_AGAMA,
            status_kawin: item.DSC_STAT_KWN,
            status_keluarga: item.DSC_STAT_HBKEL,
            pendidikan: item.DSC_PDDK_AKH,
            pekerjaan: item.DSC_JENIS_PKRJN,
            alamat: item.ALAMAT,
            no_rt: item.NO_RT,
            no_rw: item.NO_RW,
            kelurahan: item.NM_KEL,
            kecamatan: item.NM_KEC,
            kabupaten: item.NM_KAB,
            provinsi: item.NM_PROP
          }
          this.modelDukcapil = profil
          this.showDukcapil = true
          return true
        }
      }

      vm.$app.swal(data.message)
      return false
    },
    async onSave() {
      let cekEmail = await this.cekEmail()

      if(!cekEmail) return false

      let cek = await this.cekNik(false) //cuman cek nik tanpa tampil popup
      let exist = !cek ? true : await this.dataExist()

      if (cek && !exist) {
        this.onSubmit()
      }
    },
    async cekEmail() {
      this.loading = true

      let { data } = await this.$http
        .post(this.$app.route('api.registrasi.check-email', { email: this.model.email }))
        .catch(error => {
          this.loading = false
          // this.$app.swal('email eksis')
        })
      this.loading = false

      if(data.valid == false) {
        this.$app.alert.info('Mohon maaf e-mail tersebut sudah terdaftar sebelumnya.')
      }

      return data.valid
    },
    async dataExist() {
      this.loading = true
      let { data } = await this.$http
        .post(this.$app.route('admin.peserta.exist', { nik: this.model.nik }))
        .catch(error => {
          return { data: { status: false } }
        })
      this.loading = false

      if (data.status) {
        let nama = data.data.nama
        let nik = data.data.nik
        let creator = ''
        let skpd = ''
        let msg = ''

        if(data.data.creator && !(data.data.peserta_pendamping.skpd || data.data.peserta_pendamping.nama_kasatpel)){
          skpd = data.data.creator.skpd
          creator = data.data.creator.name
          if(data.data.creator.username == 'admin' && data.data.peserta_pendamping.nama_kasatpel){
            creator = data.data.peserta_pendamping.nama_kasatpel
          }
        }
        else if(data.data.peserta_pendamping){
          skpd = data.data.peserta_pendamping.skpd
          creator = data.data.peserta_pendamping.nama_kasatpel
        }

        if(data.location == 'prapkt'){
          if(skpd && creator){
            msg = 'User tersebut telah terdaftar pada Tahun 2018 di <strong>'+skpd+'</strong>'
          }
          else {
            msg = 'User tersebut telah terdaftar pada Tahun 2018'
          }
        }
        else {
          if(skpd && creator){
            msg = 'User tersebut sudah di daftarkan oleh <br><strong>'+creator+'</strong> di <strong>'+skpd+'</strong>'
          }
          else {
            msg = 'User tersebut sudah terdaftar'
          }
        }

        this.$app.swal({
          title: 'PERINGATAN',
          type: 'warning',
          html: msg,
          showCloseButton: true,
          showCancelButton: false,
        })
        // this.$app.alert.warning(
        //   'User dengan NIK tersebut sudah terdaftar di SKPD : '+skpd+' Peserta baru tersebut tidak bisa ditambahkan.'
        // )
        return true
      }
      return false
    }
  }
}
</script>
