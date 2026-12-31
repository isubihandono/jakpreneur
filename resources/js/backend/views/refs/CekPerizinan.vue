<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row class="justify-content-center">
      <b-col xl="12">
        <b-card>
          <h3
            class="card-title"
            slot="header"
          >
            Cek Perizinan Usaha
          </h3>
          <form inline @submit.prevent="onCheckPerizinan">
            <b-container fluid>
              <b-row class="my-1">
                <b-col lg="4">
                  <b-form-input
                    v-model="model.nik"
                    v-mask="'################'"
                    placeholder="NIK"
                    required
                    autocomplete="off"
                  >
                  </b-form-input>
                </b-col>
                <b-col lg="4">
                  <b-button type="submit" variant="primary">Cek Perizinan ada</b-button>
                </b-col>
              </b-row>
            </b-container>
          </form>
        </b-card>
      </b-col>
    </b-row>

    <b-row class="justify-content-center">
      <ve-loading :active="loadPerijinan" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <b-col xl="12">
        <b-card>
          <h3
            class="card-title"
            slot="header"
          >
            Perizinan Usaha
          </h3>
          <b-form-group
            label-for="jenis"
            horizontal
            :label-cols="3"
            :feedback="feedback('jenis')"
          >
            <template slot="label">
              Nama Peserta
            </template>
            <b-form-input
              id="profil_peserta"
              name="profil_peserta"
              ref="profil_peserta"
              readonly
              v-model="model.profil_peserta"
              :state="state('profil_peserta')"
            ></b-form-input>
          </b-form-group>
          <b-form-group
            label-for="jenis"
            horizontal
            :label-cols="3"
            :feedback="feedback('jenis')"
          >
            <template slot="label">
              Jenis Perizinan
            </template>
            <b-form-input
              id="jenis_perizinan"
              name="jenis_perizinan"
              ref="jenis_perizinan"
              readonly
              v-model="model.jenis_perizinan"
              :state="state('jenis_perizinan')"
            ></b-form-input>
          </b-form-group>
          <b-form-group
            label-for="nama_usaha"
            horizontal
            :label-cols="3"
            :feedback="feedback('nama_usaha')"
          >
            <template slot="label">
              Nama Usaha
            </template>
            <b-form-input
              id="nama_usaha"
              name="nama_usaha"
              ref="nama_usaha"
              readonly
              v-model="model.nama_usaha"
              :state="state('nama_usaha')"
            ></b-form-input>
          </b-form-group>
          <b-form-group
            label-for="alamat_usaha"
            horizontal
            :label-cols="3"
            :feedback="feedback('alamat_usaha')"
          >
            <template slot="label">
              Lokasi/Alamat Usaha
            </template>
            <b-form-input
              id="alamat_usaha"
              name="alamat_usaha"
              readonly
              v-model="model.alamat_usaha"
              :state="state('alamat_usaha')"
            ></b-form-input>
          </b-form-group>
          <b-form-group
            label-for="nomor"
            horizontal
            :label-cols="3"
            :feedback="feedback('nomor')"
          >
            <template slot="label">
              Nomor Izin Usaha
            </template>
            <b-form-input
              id="nomor"
              name="nomor"
              readonly
              v-model="model.nomor"
              :state="state('nomor')"
            ></b-form-input>
          </b-form-group>
          <b-form-group
            label="Keterangan"
            label-for="keterangan"
            horizontal
            :label-cols="3"
            :feedback="feedback('keterangan')"
          >
            <b-form-textarea
              id="keterangan"
              name="keterangan"
              v-model="model.keterangan"
              :state="state('keterangan')"
              readonly
              :rows="5"
              :max-rows="15"
            ></b-form-textarea>
          </b-form-group>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import form from '../../mixins/form'
import _ from 'lodash'

export default {
  name: 'CekPerizinan',
  mixins: [form],
  props: {
    pks: {
      //tahapan peserta perizinan
      type: String,
      default: null
    }
  },
  data() {
    return {
      selected: '',
      loading: false,
      loadPerijinan: false,
      modelName: 'cek_perizinan',
      resourceRoute: 'cek-perizinan',
      model: {
        profil_peserta: null,
        ijin_ptsp: null,
        jenis_perizinan_id: null,
        nama_usaha: null,
        alamat_usaha: null,
        nomor: null,
        nik: null,
        keterangan: null,
        jenis_perizinan: null,
      }
    }
  },
  methods: {
    async onCheckPerizinan(){
      let vm = this
      vm.clearData()
      vm.loadPerijinan = true
      vm.$http
        .get(vm.$app.route('api.ptsp.nik', { nik: this.model.nik }))
        .then(res => {
          vm.perijinanPtsp = res.data.items
          return res.data.items
        })
        .then(data => {
          if(data[0]){
            vm.searchPeserta(data[0])
         }
          else {
            vm.$app.noty.info('Tidak ada perijinan PTSP yang terdaftar menggunakan NIK')
          }
        })
        .catch(error => {})
        .finally(() => {
          vm.loadPerijinan = false
        })
    },
    searchPeserta(r) {
      this.$http
        .get(
          this.$app.route(`admin.peserta.cek-peserta`, this.model.nik)
        )
        .then(res => {
          if(res){
            this.model.profil_peserta = res.data.nama
            this.model.nomor = r.sk
            this.model.jenis_perizinan = r.nama
            this.model.nama_usaha = r.nama_usaha
            this.model.alamat_usaha = r.alamat_usaha
            this.model.keterangan = r.keterangan
          }
          else {
            this.$app.alert.info('Mohon maaf, NIK tersebut belum terdaftar di Jakpreneur')
          }
        })
        .catch(error => {})
        .finally(() => {
          this.loadPerijinan = false
        })
    },
    clearData(){
      this.model.profil_peserta = null
      this.model.nomor = null
      this.model.jenis_perizinan = null
      this.model.nama_usaha = null
      this.model.alamat_usaha = null
      this.model.keterangan = null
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
