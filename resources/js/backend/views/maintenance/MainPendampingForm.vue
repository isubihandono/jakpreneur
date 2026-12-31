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
            >{{ isNew ? 'Update Peserta salah/tidak punya pendamping' : 'Edit Pendamping' }}</h3>
            <!-- <b-form-group v-if="isNew" label horizontal :label-cols="3">
              <b-form-radio-group id="tipeId" v-model="model.jenisPhl" name="optJenisPhl">
                <b-form-radio value="IDPHL">ID PHL</b-form-radio>
                <b-form-radio value="NIK">NIK</b-form-radio>
              </b-form-radio-group>
            </b-form-group> -->
            <b-form-group
              label="IDPHL Pendamping"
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
                  placeholder="input IDPHL Pendamping"
                  v-model="model.idphl"
                  :state="state('idphl')"
                ></b-form-input>
                <b-input-group-append>
                  <b-button v-if="isNew" v-show="hasValidIdphl" @click.stop="cekPjlp(true)">Cari Data</b-button>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>

            <b-form-group
              label="NIK Peserta"
              label-for="nik"
              horizontal
              :label-cols="3"
              :feedback="feedback('nik')"
            >
              <b-input-group>
                <b-form-input
                  id="nik"
                  name="nik"
                  required
                  :readonly="!isNew"
                  placeholder="NIK Peserta"
                  v-model="model.nik"
                  :state="state('nik')"
                ></b-form-input>
                <b-input-group-append>
                  <b-button
                    v-if="isNew"
                    v-show="model.nik && model.nik.length >= 16"
                    @click.stop="cekNik"
                  >Cari Data</b-button>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>

            <b-row slot="footer">
              <b-col>
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  variant="danger"
                  class="float-right"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button
                >
              </b-col>
              <b-col>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage User')"
                >{{ isNew ? 'Save' : 'Update' }}</b-button
                >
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
    <b-modal v-model="showModalPeserta" title="Data Simpeg DKI Jakarta" size="lg">
      <b-form-group label-cols="4" label="NIK">
        <strong>{{ dataPeserta.nik }}</strong>
      </b-form-group>
      <b-form-group label-cols="4" label="Nama">
        <strong>{{ dataPeserta.nama }}</strong>
      </b-form-group>
      <b-form-group label-cols="4" label="SKPD">
        <strong>{{ dataPeserta.skpd }}</strong>
      </b-form-group>
      <b-form-group label-cols="4" label="Jenis Usaha">
        <strong>{{ dataPeserta.nama_usaha }}</strong>
      </b-form-group>
      <div slot="modal-footer" class="w-100">
        <b-btn size="sm" class="float-right" variant="primary" @click="showModalPeserta=false">Close</b-btn>
      </div>
    </b-modal>
  </div>
</template>

<script>
import form from '../../mixins/form'
import ProfilPjlp from '../parts/ProfilPjlp'
import PendampingHistory from '../parts/PendampingHistory'
import ProfilDukcapil from '../parts/ProfilDukcapil'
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
      showModalPeserta : false,
      loading: false,
      modelPeserta : null,
      showPjlp: false,
      modelPjlp: null,
      showDukcapil: false,
      modelDukcapil: null,
      slug_pendamping: null,
      dataPeserta : [],

      model: {
        jenisPhl: 'IDPHL',
        nik: null,
        idphl: null,
      }
    }
  },
  computed: {
    hasValidIdphl: function() {
      if (
      this.model.jenisPhl === 'IDPHL' &&
      (this.model.idphl && this.model.idphl.length >= 8)
      ) {
        return true
      }
      return false
    },
    inputIdphlMask: function() {
      if (this.model.jenisPhl === 'IDPHL') return '########'
      return '################'
    }
  },

  async created() {
    await this.getDateTime()
    await this.fetchData()
  },
  methods: {
    onModelChanged() {
      return true
    },
    async cekPjlp(showProfil = true) {
      let vm = this
      let route =
      this.model.jenisPhl === 'IDPHL'
      ? this.$app.route('admin.pjlp.cek_phl', { idphl: this.model.idphl })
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
        vm.model.jenisPhl +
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
      let modelData = {
        nik : this.model.nik,
        idphl : this.model.idphl,
      }
      let router = this.$router
      let action = this.$app.route('api.maintenance.pendamping')
      try {
        let { data } = await this.$http.post(action, modelData)

        this.$app.noty.success(
        'updated pendamping has been successfully'
        )
        router.go(0)

      } catch (error) {
        if (error.response.status === 422) {
          this.validation = error.response.data
          return
        }

        if (error.response.status === 419) {
          this.$app.error('gagal')
          router.go(0)
          return
        }
        this.$app.error(error)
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
    },

    async cekNik(showProfilNik = true) {
      let vm = this
      this.loading = false
      let { data } = await this.$http
      .get(this.$app.route('api.peserta.show-by-nik', {peserta:this.model.nik}))
      .catch(error => {
        vm.loading = false
        vm.$app.swal(
        'Cari NIK profile peserta tidak dapat dilakukan.' + error
        )
        return { data: { status: false } }
      })

      vm.loading = false
      if (typeof data === 'undefined' || data.status === false) {
        vm.$app.alert.warning(
        'NIK tidak ditemukan.!'
        )
        return false
      }
      this.dataPeserta = data.data
      if (!showProfilNik) return true
      vm.showModalPeserta = true
      return true
    },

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
