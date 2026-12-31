<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSave">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">{{ isNew ? 'Tambah Kasatpel' : 'Edit Kasatpel' }}</h3>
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

            <!-- Tugas Select START -->
            <!-- <b-form-group :label-cols="3">
              <template slot="label">
                Jenis Usaha
              </template>
              <b-input class="hide-me" :required="!model.jenis_usaha"></b-input>
              <v-select2
                id="jenis_usaha"
                label="nama"
                required
                class="style-chooser p-0 col"
                v-model="model.jenis_usaha"
                :options="dataJenisUsaha"
              >
                <template slot="no-options">Pilih Jenis Usaha</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group> -->
            <!-- Tugas Select END -->

            <!-- Select Manual START-->
            <b-form-group
              label="Tugas"
              label-for="is_tugas"
              horizontal
              :label-cols="3"
              :feedback="feedback('is_tugas')"
              v-if="!this.$app.user.is_super_admin && this.$app.profil.skpd.is_skpd==1 && this.$app.profil.skpd.active == 0"
            >
              <b-form-select
                id="is_tugas"
                name="is_tugas"
                placeholder="Tugas"
                v-model="model.is_tugas"
                :options="dataTugas"
                value-field="value"
              >
              </b-form-select>
            </b-form-group>
            <!-- Select Manual END -->

            <b-form-group
              label="SKPD"
              label-for="skpd"
              horizontal
              v-if="!isNew"
              :label-cols="3"
              :feedback="feedback('skpd')"
            >
              <b-input class="hide-me" :required="!model.skpd"></b-input>
              <v-select2
                v-if="isNew"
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
              <b-input
                v-else
                v-model="model.skpd.nama"
                readonly>
              </b-input>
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
            <b-form-group label="Kecamatan" label-for="kecamatan" :label-cols="3" description="Lokasi Kecamatan Bertugas" v-if="!this.$app.user.is_super_admin && (this.$app.profil.skpd.is_ukpd==1 || this.$app.profil.skpd.is_skpd==1)">
              <v-multiselect
                v-model="model.kecamatan"
                :options="kecamatans"
                :multiple="true"
                :close-on-select="true"
                placeholder=""
                track-by="nama"
                label="nama"
                v-validate="'required'"
                data-vv-name="kecamatan"
                data-vv-as="kecamatan"
                data-vv-delay="600"
                :class="{'is-invalid': errors.has('kecamatan')}"
                @search-change="onSearchKecamatan"
                @input="onSelect"

              >
                <template slot="loading">
                  <ve-loading :active="loadingKecamatan" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
              <invalid-feedback :error="errors.first('kecamatan')"></invalid-feedback>
            </b-form-group>
            <b-row slot="footer">
              <b-col>
                <b-button to="/kasatpel" exact class="float-right" variant="danger" size="sm">{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Kasatpel SKPD')"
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
  name: 'KasatpelForm',
  components: {
    ProfilSimpeg
  },
  mixins: [form],
  data() {
    return {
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
        email: null,
        ponsel: null,
        alamat: null,
        kode_skpd: null,
        skpd: null,
        password: null,
        password_confirmation: null,
        is_tugas: '',
        dataTugas: [
          {value: null, text: 'Pilih Tugas'},
          {value: '0', text: 'Kasatpel'},
          {value: '1', text: 'Kasatpel Dinas'},
          {value: '2', text: 'Pendamping Dinas'},
        ],
        kecamatan: [],
      },
      is_tugas: null,
      dataTugas: [
        {value: null, text: 'Pilih Tugas'},
        {value: '0', text: 'Kasatpel'},
        {value: '1', text: 'Kasatpel Dinas'},
        {value: '2', text: 'Pendamping Dinas'},
      ],
      kecamatans: [],
      loadingKecamatan: false,
    }
  },
  async created() {
    this.startSearchKecamatan();
    this.getDateTime()
    this.fetchData()
    await this.fetchDatas()

  },

  methods: {
    onSearchKecamatan(search, loading) {
      this.searchPendamping(loading, search, this)
    },
    searchPendamping: _.debounce((loading, search, vm) => {

      // let condition = (!vm.$app.user.is_super_admin && vm.$app.profil.skpd.is_ukpd==0)
      // let route = condition ? 'searchPendampingDinas' : 'searchpendamping'
      // vm.pendampingLabel = condition ? 'Pendamping Dinas' : 'Pendamping'
      let wilayah = vm.$app.profil.skpd.nama.split(' ').pop();
      let kab = "";
      if(wilayah == "PUSAT" || wilayah == "JAKPUS"){
        kab = 3173;
      }else if(wilayah == "TIMUR" || wilayah == "JAKTIM"){
        kab = 3172;
      }else if(wilayah == "BARAT" || wilayah == "JAKBAR"){
        kab = 3174;
      }else if(wilayah == "SELATAN" || wilayah == "JAKSEL"){
        kab = 3171;
      }else if(wilayah == "UTARA" || wilayah == "JAKUT"){
        kab = 3175;
      }else if(wilayah == "SERIBU"){
        kab = 3101;
      }else{
        kab = 0;
      }

      let cari = search === true ? null : search
      vm.loadingKecamatan = true
      vm.$http
        .get(vm.$app.route(`admin.kecamatan.search_filter`, {kab : kab,search : cari}))
        .then(res => {
          var all = {id: 'all', nama: 'PILIH SEMUA KECAMATAN'};
          res.data.items.unshift(all);
          vm.kecamatans = res.data.items
          return res.data.items
        })
        .catch(error => {})
        .finally(() => {
          vm.loadingKecamatan = false
        })
    }, 350),
    startSearchKecamatan() {
      this.onSearchKecamatan('', () => {})
    },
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
            this.$app.route('admin.users.reset-password'), { nrk: this.model.nrk }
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
    async getDateTime(){
      let { data } = await this.$http
        .get(this.$app.route('admin.datetime'))
        .catch(error => {
          return { data: { status: false } }
        })

      this.thisYear = moment(data.date).format('YYYY')
      return data
    },
    async onSave() {
      let cek = false;
      let exist = false;
      if(this.model.kecamatan.length == 0 && this.$app.profil.skpd.is_ukpd==1){
        return this.$app.error('Kecamatan Wajib Diisi');
      }
      if (this.isNew) {
        cek = await this.cekNrk(false) //cuman cek nrk tanpa tampil popup
        exist = !cek ? true : await this.dataExist()
        if (cek && !exist) {  //data ada disimpeg tapi belum terdaftar di pkt
          this.onSubmit()
        }
        return true
      }
        this.onSubmit()
    },
    async dataExist() {
      this.getDateTime()
      this.loading = true
      let { data } = await this.$http
        .post(this.$app.route('admin.kasatpel.exist', {
          nrk: this.model.nrk
        }))
        .catch(error => {
          return { data: { status: false } }
        })
      this.loading = false

      if (data.status) {
        if(data.data.kode == this.modelSimpeg.kode_skpd && data.data.tahun == this.thisYear){
          this.$app.alert.warning(
            'User dengan NRK tersebut sudah didaftarkan! Kasatpel baru tersebut tidak bisa ditambahkan.'
          )
          return true
        }
        else {
          return false
        }
      }
      return false
    },
    async cekSkpd(skpd){
      let { data } = await this.$http
        .get(this.$app.route('admin.skpd.check_skpd', skpd))
        .catch(error => {
          return { data: { status: false } }
        })
      return data
    },
    onSearchSkpd(search, loading) {
      loading(true)
      this.searchSkpd(loading, search, this)
    },
    onSelect(){
      if(this.model.kecamatan[this.model.kecamatan.length-1]['id'] == 'all'){
        this.model.kecamatan = _.filter(this.kecamatans, function(item){
          return item.id != 'all';
        });
      }
    },
    async fetchDatas() {
      let vm = this
      this.pending = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.${this.resourceRoute}.show`, {
              [this.modelName]: this.id
            })
          )
          this.is_tugas = data.is_tugas
          if (this.is_tugas != null) {

            const tugas = data.is_tugas
            let obj = tugas.split(" ").join("")
            vm.model.is_tugas = obj
          }
          this.kecamatan_id = data.kecamatan_id;
          if(this.kecamatan_id!=null){
            const kecam = vm.kecamatan_id.split(",");
            kecam.forEach(function(id) {
              id = parseInt(id);
              let obj = vm.kecamatans.find(o => o.id === parseInt(id))
              vm.model.kecamatan.push(obj);
            });
          }
        }
      } catch (error) {
        this.$app.error(error)
      }
      this.pending = false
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
    startSearchSkpd() {
      this.onSearchSkpd('', () => {})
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
