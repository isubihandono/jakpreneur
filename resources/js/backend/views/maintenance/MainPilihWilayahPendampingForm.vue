<template>
  <div>
    <ve-loading
      :active="loading || pending"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <form @submit.prevent="onSave">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">
              {{ isNew ? 'Update Maintenance Pilih Wilayah Pendamping' : '' }}
            </h3>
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

            <b-form-group
              label="NRK Kasatpel"
              label-for="nrk"
              horizontal
              :label-cols="3"
              :feedback="feedback('nrk')"
            >
              <b-input-group>
                <b-form-input
                  id="nrk"
                  name="nrk"
                  required
                  :readonly="!isNew"
                  placeholder="NRK Kasatpel"
                  v-model="model.nrk"
                  :state="state('nrk')"
                ></b-form-input>
                <b-input-group-append>
                  <b-button
                    v-if="isNew"
                    v-show="model.nrk && model.nrk.length >= 6"
                    @click.stop="cekNrk"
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
    <b-modal v-model="showSimpeg" title="Data Simpeg DKI Jakarta" size="lg">
      <ProfilSimpeg v-if="showSimpeg" :model="modelSimpeg"></ProfilSimpeg>
      <div slot="modal-footer" class="w-100">
        <b-btn size="sm" class="float-right" variant="primary" @click="showSimpeg=false">Close</b-btn>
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
import ProfilSimpeg from '../parts/ProfilSimpeg'

export default {
  name: 'MainPilihWilayahPendampingForm',
  components: {
    ProfilSimpeg
  },
  mixins: [form],
  data() {
    return {
      showModalPeserta : false,
      loading: false,
      modelPeserta : null,
      showSimpeg: false,
      modelSimpeg: null,
      dataPeserta : [],
      model: {
        nik: null,
        nrk: null
      }
    }
  },
  methods: {
    async onSave() {
      let modelData = {
        nik : this.model.nik,
        nrk : this.model.nrk,
      }
      let router = this.$router
      let action = this.$app.route('api.maintenance.wilayah-pendamping')
      try {
        this.loading = false
        let { data } = await this.$http.post(action, modelData)

        this.$app.noty.success(
        'updated pilih wilayah pendamping has been successfully'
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

    async cekNrk(showProfil = true) {
      let vm = this
      this.loading = true
      let { data } = await this.$http
      .post(this.$app.route('admin.simpeg.cek', { nrk: this.model.nrk }))
      .catch(error => {
        vm.loading = false
        vm.$app.swal(
        'Cari NRK di SIMPEG DKI Jakarta tidak bisa dilakukan.' + error
        )
        return { data: { status: false } }
      })

      vm.loading = false
      if (typeof data === 'undefined' || data.status === false) {
        vm.$app.alert.warning(
        'Tidak ditemukan pegawai dengan NRK tersebut di SIMPEG!'
        )
        return false
      }
      let item = data.data

      //hanya yg skpdnya sama yg boleh dilihat
      let skpd = !vm.isEmptyObject(vm.$app.profil) ? vm.$app.profil.skpd : null
      let kode_skpd = vm.isEmptyObject(skpd) ? '' : skpd.kode
      if (! vm.$app.user.is_super_admin && item.KODEUNIT_SIPKD != kode_skpd) {
        vm.$app.alert.warning('NRK ' + item.NRK + ' terdaftar di SKPD ' + item.NALOKL + '. Anda hanya bisa menginput NRK yang sama SKPD dengan anda!')
        return false
      }

      //kode skpd selalu diambil dari simpeg jika input kasatpel baru
      vm.model.kode_skpd = vm.model.kode_skpd ? vm.model.kode_skpd : item.KODEUNIT_SIPKD

      if (!showProfil) return true

      let profil = {
        nrk: item.NRK,
        nama: item.NAMA,
        alamat: item.ALAMAT,
        skpd: item.NALOKL,
        jabatan: item.NAJABL,
        eselon: item.NESELON,
        pangkat: item.NAPANG,
        kode_skpd: item.KODEUNIT_SIPKD,
        is_tugas: item.IS_TUGAS
      }
      vm.model.email = item.EMAIL
      vm.model.ponsel = item.NOHP
      vm.model.alamat = item.ALAMAT
      vm.modelSimpeg = profil
      vm.showSimpeg = true
      vm.model.is_tugas = item.IS_TUGAS
      return true
    },
  }
}
</script>
