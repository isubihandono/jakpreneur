<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSave">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">{{ isNew ? 'Tambah Pimpinan' : 'Edit Pimpinan' }}</h3>
            <b-form-group
              label="NRK"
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
                  placeholder="NRK"
                  :readonly="!isNew"
                  v-model="model.nrk"
                  :value="model.nrk"
                  :state="state('nrk')"
                ></b-form-input>
                <b-input-group-append>
                  <b-button
                    v-if="isNew" v-show="model.nrk && model.nrk.length >= 6"
                    @click.stop="cekNrk"
                  >Cari Data</b-button>
                </b-input-group-append>
              </b-input-group>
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
                v-model="model.ponsel"
                :state="state('ponsel')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Alamat"
              label-for="alamat"
              horizontal
              :label-cols="3"
              :feedback="feedback('alamat')"
            >
              <b-form-input
                id="alamat"
                name="alamat"
                placeholder="Alamat Domisili"
                v-model="model.alamat"
                :state="state('alamat')"
              ></b-form-input>
            </b-form-group>
            <b-row slot="footer">
              <b-col>
                <b-button @click.stop="$router.go(-1)" exact class="float-right" variant="danger" size="sm">{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage User')"
                >{{ isNew ? 'Save' : 'Update' }}</b-button>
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
  </div>
</template>

<script>
import form from '../mixins/form'
import ProfilSimpeg from './parts/ProfilSimpeg'

export default {
  name: 'PimpinanForm',
  components: {
    ProfilSimpeg
  },
  mixins: [form],
  data() {
    return {
      loading: false,
      showSimpeg: false,
      modelSimpeg: null,
      modelName: 'pimpinan',
      resourceRoute: 'pimpinan',
      listPath: '/pimpinan',
      model: {
        nrk: null,
        email: null,
        ponsel: null,
        alamat: null,
        kode_skpd: null
      }
    }
  },
  async created() {
    this.fetchData()
  },
  methods: {
    onModelChanged() {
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
            'Cek NRK di Simpeg DKI Jakarta tidak bisa dilakukan.' + error.status
          )
        })

      vm.loading = false
      if (typeof data === 'undefined' || data.status === false) {
        vm.$app.noty.warning(
          'Tidak ditemukan pegawai dengan NRK tersebut di SIMPEG!'
        )
        return false
      }
      if (!showProfil) return true
      let item = data.data

      let profil = {
        nrk: item.NRK,
        nama: item.NAMA,
        alamat: item.ALAMAT,
        skpd: item.NALOKL,
        jabatan: item.NAJABL,
        eselon: item.NESELON,
        pangkat: item.NAPANG
      }

      vm.model.email = vm.model.email ? vm.model.email : item.EMAIL
      vm.model.ponsel = vm.model.ponsel ? vm.model.ponsel : item.NOHP
      vm.model.alamat = vm.model.alamat ? vm.model.alamat : item.ALAMAT
      vm.model.kode_skpd = vm.model.kode_skpd ? vm.model.kode_skpd : item.KODEUNIT_SIPKD
      vm.modelSimpeg = profil
      vm.showSimpeg = true
      return true
    },
    async onSave() {
      if (this.isNew) {
        let cek = await this.cekNrk(false) //cuman cek nrk tanpa tampil popup
        let exist = !cek ? true : await this.dataExist()
          if (cek && !exist) {
            this.onSubmit()
          }
      }
      else {
        this.onSubmit()
      }
    },
    async dataExist() {
      this.loading = true
      let { data } = await this.$http
        .post(this.$app.route('admin.pimpinan.exist', { nrk: this.model.nrk }))
        .catch(error => {
          return { data: { status: false } }
        })
      this.loading = false

      if (data.status) {
        this.$app.alert.warning(
          'User dengan NRK tersebut sudah didaftarkan! Admin SKPD baru tersebut tidak bisa ditambahkan.'
        )
        return true
      }

      return false
    }
  }
}
</script>
