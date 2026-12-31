<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSave">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >{{ isNew ? 'Tambah Pendamping' : 'Edit Pendamping' }}</h3>
            <!-- <b-form-group v-if="isNew" label horizontal :label-cols="3">
              <b-form-radio-group id="tipeId" v-model="model.jenisId" name="optJenisId">
                <b-form-radio value="IDPHL">ID PHL</b-form-radio>
                <b-form-radio value="NIK">NIK</b-form-radio>
              </b-form-radio-group>
            </b-form-group> -->
            <b-form-group
              :label="labelID"
              label-for="idphl"
              horizontal
              :label-cols="3"
              :feedback="feedback('idphl')"
            >
              <b-input-group>
                <b-form-input
                  id="idphl"
                  name="idphl"
                  type="number"
                  required
                  v-mask="inputIdphlMask"
                  :readonly="!isNew"
                  :placeholder="placeholderID"
                  v-model="model.idphl"
                  :state="state('idphl')"
                ></b-form-input>
                <b-input-group-append>
                  <b-button v-if="isNew" v-show="hasValidIdphl" @click.stop="cekPjlp(true)">Cari Data</b-button>
                  <b-button v-if="isNew" v-show="hasValidNik" @click.stop="cekNik">Cari Data</b-button>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
            <b-form-group
              v-if="pilihNik"
              label="Nomor KK"
              label-for="kk"
              horizontal
              :label-cols="3"
              :feedback="feedback('kk')"
            >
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
                :state="state('email')"
              ></b-form-input>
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
            <b-form-group
              label="Kuota Peserta"
              label-for="kuota_peserta"
              horizontal
              :label-cols="3"
              :feedback="feedback('kuota_peserta')"
            >
              <b-form-input
                id="kuota_peserta"
                name="kuota_peserta"
                type="number"
                min="0"
                required
                placeholder="Maksimun Jumlah Masyarakat yang Didampingi"
                v-model="model.kuota_peserta"
                :state="state('kuota_peserta')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              v-if="pilihSkpd"
              label="SKPD"
              label-for="skpd"
              horizontal
              :label-cols="3"
              :feedback="feedback('skpd')"
            >
              <b-input class="hide-me" v-if="model.skpd" required v-model="model.skpd.nama"></b-input>
              <v-select2
                id="skpd"
                label="nama"
                v-model="model.skpd"
                :options="dataSkpd"
                @search="onSearchSkpd"
                @search:focus="startSearchSkpd"
              >
                <template slot="spinner">
                  <ve-loading :active="loadSkpd" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Ketik Nama/Kode</template>
                <template slot="option" slot-scope="option">
                  <div
                    class="d-center"
                    v-if="option !== undefined"
                  >{{ option.nama }} ({{ option.kode }})</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div
                    v-if="option !== undefined"
                    class="selected d-center text-dark"
                  >{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group>
            <b-form-group v-if="showSkpdNama" label="SKPD" horizontal :label-cols="3">
              <p class="border rounded p-3">{{ nama_skpd }}</p>
            </b-form-group>
            <b-form-group
              label="Kasatpel"
              label-for="kasatpel"
              horizontal
              :label-cols="3"
              :feedback="feedback('kasatpel')"
              v-if="!isKasatpel"
            >
              <b-input class="hide-me" :required="!model.kasatpel"></b-input>
              <v-select2
                id="kasatpel"
                label="nama"
                v-model="model.kasatpel"
                :options="dataKasatpel"
                @search="onSearchKasatpel"
                @search:focus="startSearchKasatpel"
              >
                <template slot="spinner">
                  <ve-loading :active="loadKasatpel" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Ketik Nama/NRK</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }} ({{ option.nrk }})</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group>

            <b-form-group
              label="Reset Password"
              horizontal
              :label-cols="3"
              :feedback="feedback('password')"
              v-if="this.$app.user.is_admin_skpd && !isNew"
            >
              <b-button
                type="button"
                variant="warning"
                size="sm"
                @click="onResetPassword()"
                :disabled="pending"
              ><i class="fe fe-refresh-cw"></i> Reset</b-button>
            </b-form-group>

            <b-row slot="footer">
              <b-col>
                <b-button to="/pendamping" exact class="float-right" variant="danger" size="sm">{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Pendamping SKPD')"
                >{{ isNew ? 'Simpan' : 'Ubah' }}</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
    <b-modal v-model="showPjlp" title="Data Pjlp DKI Jakarta" size="lg">
      <ProfilPjlp v-if="showPjlp" :model="modelPjlp"></ProfilPjlp>
      <PendampingHistory v-if="showPjlp" :pendamping-id="model.idphl"></PendampingHistory>
      <div slot="modal-footer" class="w-100">
        <b-btn size="sm" class="float-right" variant="primary" @click="showPjlp=false">Close</b-btn>
      </div>
    </b-modal>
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
import ProfilPjlp from './parts/ProfilPjlp'
import PendampingHistory from './parts/PendampingHistory'
import ProfilDukcapil from './parts/ProfilDukcapil'
import _ from 'lodash'
import { log } from 'util';
import moment from 'moment'

export default {
  name: 'PendampingForm',
  components: {
    ProfilPjlp,
    ProfilDukcapil,
    PendampingHistory
  },
  mixins: [form],
  data() {
    return {
      loading: false,
      loadSkpd: false,
      loadKasatpel: false,
      showPjlp: false,
      modelPjlp: null,
      showDukcapil: false,
      modelDukcapil: null,
      dataSkpd: [],
      dataKasatpel: [],
      modelName: 'pendamping',
      resourceRoute: 'pendamping',
      listPath: '/pendamping',
      slug_pendamping: null,
      thisYear: null,
      model: {
        jenisId: 'IDPHL',
        nik: null,
        kk: null,
        idphl: null,
        email: null,
        ponsel: null,
        kuota_peserta: null,
        skpd: null,
        kasatpel: null,
        password: null,
        password_confirmation: null
      }
    }
  },
  computed: {
    hasValidIdphl: function() {
      if (
        this.model.jenisId === 'IDPHL' &&
        (this.model.idphl && this.model.idphl.length >= 8)
      ) {
        return true
      }
      return false
    },
    inputIdphlMask: function() {
      if (this.model.jenisId === 'IDPHL') return '########'
      return '################'
    },
    hasValidNik: function() {
      if (
        this.model.jenisId === 'NIK' &&
        (this.model.idphl && this.model.idphl.length >= 16) &&
        (this.model.kk && this.model.kk.length >= 16)
      ) {
        return true
      }
      return false
    },
    pilihNik: function() {
      if (this.model.jenisId === 'NIK') {
        return true
      }
      return false
    },
    pilihSkpd: function() {
      //tampilkan pilih skpd jika pilih nik dan user tersebut tidak ada skpdnya
      if (
        this.model.jenisId === 'NIK' &&
        (_.isEmpty(this.$app.profil) || _.isEmpty(this.$app.profil.skpd))
      ) {
        return true
      }
      return false
    },
    showSkpdNama: function() {
      if (
        this.model.jenisId === 'NIK' &&
        !(_.isEmpty(this.$app.profil) || _.isEmpty(this.$app.profil.skpd)) &&
        !this.isEmptyObject(this.model.skpd)
      ) {
        return true
      }
      return false
    },
    isKasatpel: function() {
      return this.$app.user.is_kasatpel
    },
    labelID: function() {
      if (this.model.jenisId === 'NIK') {
        return 'NIK'
      }
      return 'IDPHL'
    },
    placeholderID: function() {
      if (this.model.jenisId === 'NIK') {
        return 'Input NIK'
      }
      return 'Input IDPHL'
    },
    nama_skpd: function() {
      return this.isEmptyObject(this.model.skpd) ? '' : this.model.skpd.nama
    }
  },
  watch: {
    'model.jenisId': function(newValue, oldValue) {
      if (
        newValue === 'NIK' &&
        !_.isEmpty(this.$app.profil) &&
        !_.isEmpty(this.$app.profil.skpd)
      ) {
        this.model.skpd = this.$app.profil.skpd
      } else {
        this.model.skpd = null
      }
    }
  },
  async created() {
    await this.getDateTime()
    await this.fetchData()
    if (this.isNew && this.$app.user.is_kasatpel) {
      this.model.kasatpel = this.$app.user.profil
    }
  },
  methods: {
    async onResetPassword(){
      let ask = await this.$app.swal({
        title:'Apakah anda yakin?',
        text:'Password anda akan di reset menjadi : 123456',
        type: 'question',
        showCancelButton: true,
        cancelButtonText: 'Tidak',
        cancelButtonColor: '#cd201f',
        confirmButtonText: 'Ya.'
      })

      if (ask.value) {
        try {
          this.loading = true
          let { data } = await this.$http.post(
            this.$app.route('admin.users.reset-password'), { nrk: this.model.idphl }
          )
          this.loading = false
          this.$app.noty.success(
            'Reset password berhasil!.'
          )
        } catch (e) {
          this.$app.error(e)
        }
      }
    },
    onModelChanged() {
      return true
    },
    async cekPjlp(showProfil = true) {
      let vm = this
      let route =
        this.model.jenisId === 'NIK'
          ? this.$app.route('admin.pjlp.cek_nik', { nik: this.model.idphl })
          : this.$app.route('admin.pjlp.cek_phl', { idphl: this.model.idphl })
      this.loading = true
      let { data } = await this.$http.post(route).catch(error => {
        vm.loading = false
        vm.$app.swal(
          'Cari ID PHL/NIK di ePJLP DKI Jakarta tidak bisa dilakukan.' + error
        )
        return { data: { status: false } }
      })
      vm.loading = false
      if (
        typeof data === 'undefined' ||
        typeof data.status === 'undefined' ||
        data.status === false ||
        data.status === 0
      ) {
        vm.$app.alert.warning(
          'Tidak ditemukan pegawai dengan ' +
            vm.model.jenisId +
            ' tersebut di ePJLP!'
        )
        return false
      }

      let item = data.data
      //jika yg login itu admin skpd atau kasatpel maka hanya idphl di skpdnya saja yang bisa diinput
      if (this.$app.user.is_kasatpel || this.$app.user.is_admin_skpd) {
        if (item.C_SKPD !== this.$app.profil.skpd.kode) {
          this.$app.alert.warning(
            'Pendamping tersebut terdaftar di SKPD ' +
              item.N_SKPD
          )
          return false
        }
      }
      let profil = {
        idphl: item.ID_PHL,
        nik: item.NIK,
        kk: item.NO_KK,
        nama: item.NAMA_PHL,
        alamat: item.ALAMAT,
        telp: item.NO_TELP,
        jabatan: item.KETERANGAN_JABATAN,
        nama_skpd: item.N_SKPD,
        kode_skpd: item.C_SKPD
      }
      vm.model.skpd = { kode: item.C_SKPD, nama: item.N_SKPD }
      vm.modelPjlp = profil
      vm.showPjlp = showProfil
      return true
    },
    async onSave() {
      if (this.isNew) {
        let cek = false
        if (this.pilihNik) {
          cek = await this.cekNik(false) //cuman cek nik tanpa tampil popup
        } else {
          cek = await this.cekPjlp(false) //cuman cek idphl tanpa tampil popup
        }
        let exist = !cek ? true : await this.dataExist()
        if (cek && !exist) {
          this.onSubmit()
        }
      } else {
        this.onSubmit()
      }
    },
    async getDateTime(){
      let { data } = await this.$http
        .get(this.$app.route('admin.datetime'))
        .catch(error => {
          return { data: { status: false } }
        })

      this.thisYear = moment(data.date).format('YYYY')
      return data
    },
    async dataExist() {
      await this.getDateTime()
      this.loading = true
      let { data } = await this.$http
        .post(
          this.$app.route('admin.pendamping.exist', {
            idphl: this.model.idphl
          })
        )
        .catch(error => {
          return { data: { status: false } }
        })
      this.loading = false

      if (data.status) {
        if(data.data.kode == this.modelPjlp.kode_skpd && data.data.tahun == this.thisYear){
          this.$app.alert.warning(
            'User dengan ' + this.model.jenisId + ' tersebut sudah didaftarkan! Pendamping baru tersebut tidak bisa ditambahkan.'
          )
          return true
        }
        else {
          return false
        }
      }
      return false
    },
    onSearchSkpd(search, loading) {
      loading(true)
      this.searchSkpd(loading, search, this)
    },
    searchSkpd: _.debounce((loading, search, vm) => {
      vm.loadSkpd = true
      vm.$http
        .get(vm.$app.route('api.skpd.search_all', { q: search }))
        .then(res => {
          vm.dataSkpd = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataSkpd = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadSkpd = false
        })
    }, 350),
    async startSearchSkpd() {
      this.onSearchSkpd('', () => {})
    },
    onSearchKasatpel(search, loading) {
      loading(true)
      this.searchKasatpel(loading, search, this)
    },
    searchKasatpel: _.debounce((loading, search, vm) => {
      let kode_skpd = vm.isEmptyObject(vm.model.skpd)
        ? vm.$app.profil.skpd.kode
        : vm.model.skpd.kode
      vm.loadKasatpel = true
      vm.$http
        .get(
          vm.$app.route('admin.kasatpel.search_all', {
            q: search,
            skpd: kode_skpd,
            active: true,
            // year: vm.thisYear
          })
        )
        .then(res => {
          vm.dataKasatpel = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataKasatpel = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadKasatpel = false
        })
    }, 350),
    startSearchKasatpel() {
      this.onSearchKasatpel('', () => {})
    },
    isValidKK(nokk) {
      //compare with current model
      if (this.model.kk === nokk) {
        return true
      }
      //jika kk di scrambel dengan xxxx maka hanya sebagian saja yg perlu dicek
      let kk = nokk.replace(/x/g, '')
      let reg = new RegExp(kk, 'i')
      if (this.model.kk.search(reg) === 0) {
        return true
      }

      return false
    },
    async cekNik(showProfil = true) {
      let vm = this
      try {
        this.loading = true
        let { data } = await this.$http
          .post(
            this.$app.route('admin.dukcapil.cek', { nik: this.model.idphl })
          )
          .catch(error => {
            this.loading = false
            vm.$app.swal(
              'Cari NIK di Dukcapil DKI Jakarta tidak bisa dilakukan.' +
                error.status
            )
          })

        if (typeof data === 'undefined') return false

        this.loading = false
        if (data.status == '1') {
          let item = data.data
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

        vm.$app.swal(data.message)
        return false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
        return false
      }
    }
  }
}
</script>

<style>
.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}
</style>
