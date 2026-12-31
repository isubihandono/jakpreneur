<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSave">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">{{ isNew ? 'TAMBAH FORM PENANDATANGANAN' : 'Edit Kasi' }}</h3>
            <h3>TAMBAH KASI</h3>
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
              :readonly="!isNew"
              placeholder="NRK"
              v-model="model.nrk"
              :state="state('nrk')"
              ></b-form-input>
              <b-input-group-append>
                <b-button
                v-if="isNew"
                v-show="model.nrk && model.nrk.length >= 6"
                @click.stop="cekKasiNrk"
                >Cari Data</b-button>
              </b-input-group-append>
            </b-input-group>
          </b-form-group>
          <b-form-group
          label="Nama"
          label-for="nama"
          horizontal
          :label-cols="3"
          :feedback="feedback('nama')"
          >
          <b-form-input
          id="nama"
          name="nama"
          type="nama"
          required
          placeholder="Nama"
          v-model="model.nama"
          :state="state('nama')"
          ></b-form-input>
        </b-form-group>
        <b-form-group
        label="Jabatan"
        label-for="jabatan"
        horizontal
        :label-cols="3"
        :feedback="feedback('jabatan')"
        >
        <b-form-input
        id="jabatan"
        name="jabatan"
        placeholder="Jabatan"
        v-model="model.jabatan"
        :state="state('jabatan')"
        ></b-form-input>
      </b-form-group>
      <br/>
      <h3>TAMBAH KASUDIN</h3>
      <b-form-group
      label="KASUDIN NRK"
      label-for="kasudin_nrk"
      horizontal
      :label-cols="3"
      :feedback="feedback('kasudin_nrk')"
      >
      <b-input-group>
        <b-form-input
        id="kasudin_nrk"
        name="kasudin_nrk"
        required
        :readonly="!isNew"
        placeholder="KASUDIN NRK"
        v-model="model.kasudin_nrk"
        :state="state('kasudin_nrk')"
        ></b-form-input>
        <b-input-group-append>
          <b-button
          v-if="isNew"
          v-show="model.kasudin_nrk && model.kasudin_nrk.length >= 6"
          @click.stop="cekKasudinNrk"
          >Cari Data</b-button>
        </b-input-group-append>
      </b-input-group>
    </b-form-group>
    <b-form-group
    label="Kasudin Nama"
    label-for="kasudin_nama"
    horizontal
    :label-cols="3"
    :feedback="feedback('kasudin_nama')"
    >
    <b-form-input
    id="kasudin_nama"
    name="kasudin_nama"
    type="kasudin_nama"
    required
    placeholder="Kasudin Nama"
    v-model="model.kasudin_nama"
    :state="state('kasudin_nama')"
    ></b-form-input>
  </b-form-group>
  <b-form-group
  label="Kasudin Jabatan"
  label-for="kasudin_jabatan"
  horizontal
  :label-cols="3"
  :feedback="feedback('kasudin_jabatan')"
  >
  <b-form-input
  id="kasudin_jabatan"
  name="kasudin_jabatan"
  placeholder="Kasudin Jabatan"
  v-model="model.kasudin_jabatan"
  :state="state('kasudin_jabatan')"
  ></b-form-input>
</b-form-group>
<br/>
<br/>
<b-form-group
label="SKPD"
label-for="kasudin_skpd"
horizontal
:label-cols="3"
:feedback="feedback('kasudin_skpd')"
>
<b-form-input
id="kasudin_skpd"
name="kasudin_skpd"
placeholder="SKPD"
:readonly="!isNew"
v-model="model.kasudin_skpd"
:state="state('kasudin_skpd')"
></b-form-input>
</b-form-group>


<b-row slot="footer">
  <b-col>
    <b-button to="/kasi" exact class="float-right" variant="danger" size="sm">{{ $t('buttons.back') }}</b-button>
  </b-col>
  <b-col>
    <b-button
    type="submit"
    variant="success"
    size="sm"
    class="float-left"
    :disabled="pending"
    v-if="isNew || this.$app.user.can('Manage Kasi')"
    >{{ isNew ? 'Simpan' : 'Ubah' }}</b-button>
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
import moment from 'moment'
import _ from 'lodash'

export default {
  name: 'KasiForm',
  components: {
    ProfilSimpeg
  },
  mixins: [form],
  data() {
    return {
      modalKasudin: false,
      loading: false,
      loadSkpd: false,
      showSimpeg: false,
      modelSimpeg: null,
      dataSkpd: [],
      modelName: 'kasatpel',
      resourceRoute: 'kasatpel',
      listPath: '/kasatpel',
      thisYear: null,
      model: {
        nrk: null,
        nama: null,
        jabatan: null,
        kasudin_nrk: null,
        kasudin_nama: null,
        kasudin_jabatan: null,
        kasudin_skpd: null,
        kode_skpd: null,
        // password: null,
        // password_confirmation: null,
        // is_tugas: '',
        // dataTugas: [
        // {value: null, text: 'Pilih Tugas'},
        // {value: '0', text: 'Kasatpel'},
        // {value: '1', text: 'Kasatpel Dinas'},
        // {value: '2', text: 'Pendamping Dinas'},
        // ],
        // kecamatan: [],
      },
      // is_tugas: null,
      // dataTugas: [
      // {value: null, text: 'Pilih Tugas'},
      // {value: '0', text: 'Kasatpel'},
      // {value: '1', text: 'Kasatpel Dinas'},
      // {value: '2', text: 'Pendamping Dinas'},
      // ],
      // kecamatans: [],
      // loadingKecamatan: false,
    }
  },
  async created() {
    // this.startSearchKecamatan();
    // this.getDateTime()
    // this.fetchData()
    // await this.fetchDatas()

  },

  methods: {
    async cekKasiNrk(showProfil = true) {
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
        // is_tugas: item.IS_TUGAS
      }
      vm.model.nama = item.NAMA
      vm.model.jabatan = item.NAJABL
      vm.model.skpd = item.NALOKL
      vm.modelSimpeg = profil
      vm.showSimpeg = true
      // vm.model.is_tugas = item.IS_TUGAS
      return true
    },

    async cekKasudinNrk(modalKasudin = true) {
      let vm = this
      this.loading = true
      let { data } = await this.$http
      .post(this.$app.route('admin.simpeg.cek', { nrk: this.model.kasudin_nrk }))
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

      if (!modalKasudin) return true

      let profilKasudin = {
        nrk: item.NRK,
        nama: item.NAMA,
        alamat: item.ALAMAT,
        skpd: item.NALOKL,
        jabatan: item.NAJABL,
        eselon: item.NESELON,
        pangkat: item.NAPANG,
        kode_skpd: item.KODEUNIT_SIPKD,
        // is_tugas: item.IS_TUGAS
      }
      vm.model.kasudin_nama = item.NAMA
      vm.model.kasudin_jabatan = item.NAJABL
      vm.model.kasudin_skpd = item.NALOKL
      vm.modelSimpeg = profilKasudin
      vm.showSimpeg = true
      // vm.model.is_tugas = item.IS_TUGAS
      return true
    },

    async onSave() {
      let action = this.$app.route('admin.kasi.store')
      let formData = this.$app.objectToFormData(this.model)

      try {
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          this.$router.push('/kasi')
        } else {
          router.go(-1)
        }
      } catch (e) {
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
    },


    // async dataExist() {
    //   this.getDateTime()
    //   this.loading = true
    //   let { data } = await this.$http
    //   .post(this.$app.route('admin.kasatpel.exist', {
    //     nrk: this.model.nrk
    //   }))
    //   .catch(error => {
    //     return { data: { status: false } }
    //   })
    //   this.loading = false

    //   if (data.status) {
    //     if(data.data.kode == this.modelSimpeg.kode_skpd && data.data.tahun == this.thisYear){
    //       this.$app.alert.warning(
    //       'User dengan NRK tersebut sudah didaftarkan! Kasatpel baru tersebut tidak bisa ditambahkan.'
    //       )
    //       return true
    //     }
    //     else {
    //       return false
    //     }
    //   }
    //   return false
    // },
    // async cekSkpd(skpd){
    //   let { data } = await this.$http
    //   .get(this.$app.route('admin.skpd.check_skpd', skpd))
    //   .catch(error => {
    //     return { data: { status: false } }
    //   })
    //   return data
    // },
    // onSearchSkpd(search, loading) {
    //   loading(true)
    //   this.searchSkpd(loading, search, this)
    // },
    // onSelect(){
    //   if(this.model.kecamatan[this.model.kecamatan.length-1]['id'] == 'all'){
    //     this.model.kecamatan = _.filter(this.kecamatans, function(item){
    //       return item.id != 'all';
    //     });
    //   }
    // },
    // async fetchDatas() {
    //   let vm = this
    //   this.pending = true
    //   try {
    //     if (!this.isNew) {
    //       let { data } = await this.$http.get(
    //       this.$app.route(`admin.${this.resourceRoute}.show`, {
    //         [this.modelName]: this.id
    //       })
    //       )
    //       this.is_tugas = data.is_tugas
    //       if (this.is_tugas != null) {

    //         const tugas = data.is_tugas
    //         let obj = tugas.split(" ").join("")
    //         vm.model.is_tugas = obj
    //       }
    //       this.kecamatan_id = data.kecamatan_id;
    //       if(this.kecamatan_id!=null){
    //         const kecam = vm.kecamatan_id.split(",");
    //         kecam.forEach(function(id) {
    //           id = parseInt(id);
    //           let obj = vm.kecamatans.find(o => o.id === parseInt(id))
    //           vm.model.kecamatan.push(obj);
    //         });
    //       }
    //     }
    //   } catch (error) {
    //     this.$app.error(error)
    //   }
    //   this.pending = false
    // },
    // searchSkpd: _.debounce((loading, search, vm) => {
    //   vm.loadSkpd = true
    //   vm.$http
    //   .get(vm.$app.route('api.skpd.search_all', { q: search }))
    //   .then(res => {
    //     vm.dataSkpd = res.data.items
    //     return res.data.items
    //   })
    //   .then(data => {
    //     vm.dataSkpd = data
    //   })
    //   .catch(error => {})
    //   .finally(() => {
    //     loading(false)
    //     vm.loadSkpd = false
    //   })
    // }, 350),
    // startSearchSkpd() {
    //   this.onSearchSkpd('', () => {})
    // },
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
