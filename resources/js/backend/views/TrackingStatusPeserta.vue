<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row class="justify-content-center">
      <b-col xl="12">
        <b-card>
          <h4 class="card-title" slot="header">Tracking Status</h4>
          <b-card bg-variant="light" text-variant="dark">
            <b-form-group label="Nama/NIK Peserta" horizontal :label-cols="4">
              <v-select2
                id="tracking"
                label="nama"
                v-model="model"
                :options="dataPeserta"
                :filterable="false"
                @search="onSearchPeserta"
                @search:focus="startSearchPeserta"
              >
                <template slot="spinner">
                  <ve-loading :active="loadData" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Ketik Nama/NIK</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ fmtOutput(option.nik, option.nama) }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ fmtOutput(option.nik, option.nama) }}</div>
                </template>
              </v-select2>
            </b-form-group>
          </b-card>
          <b-row class="justify-content-center">
            <b-col xl="3" lg="4">
              <b-card v-if="model" :title="model.nama" :img-src="model.photo" img-top v-cloak>
                <b-card-text v-if="!model.ktp_jakarta"><b-badge variant="info">Peserta Non DKI</b-badge></b-card-text>
              </b-card>
            </b-col>
            <b-col xl="9" lg="8">
              <b-card v-if="model">
                <b-row class="justify-content-center">
                  <b-col xl="12">
                    <b-form-group label="NIK/Nomor KTP" :label-cols="4" horizontal>
                      <b-form-input readonly :value="model.nik"></b-form-input>
                    </b-form-group>
                    <b-form-group label="Nomor KK" :label-cols="4" horizontal>
                      <b-form-input readonly :value="model.kk"></b-form-input>
                    </b-form-group>
                    <b-form-group label="Jenis Kelamin" :label-cols="4" horizontal>
                      <b-form-input readonly :value="labelJenisKelamin(model.jenis_kelamin) "></b-form-input>
                    </b-form-group>
                    <b-form-group label="Tempat/Tanggal Lahir" :label-cols="4" horizontal>
                      <b-form-input readonly :value="model.tempat_lahir + '/' + model.tgl_lahir"></b-form-input>
                    </b-form-group>
                    <b-form-group label="Alamat" :label-cols="4" horizontal>
                      <b-form-input readonly :value="model.alamat"></b-form-input>
                    </b-form-group>
                    <b-form-group label="Kelompok Sasaran" :label-cols="4" horizontal>
                      <b-form-input readonly :value="model.kelompok_sasaran"></b-form-input>
                    </b-form-group>
                    <b-form-group label="Tahapan Saat ini" :label-cols="4" horizontal>
                      <b-form-input readonly :value="model.tahapan_peserta"></b-form-input>
                    </b-form-group>
                    <b-form-group label="SKPD" :label-cols="4" horizontal>
                      <b-form-input readonly :value="model.skpd"></b-form-input>
                    </b-form-group>
                    <b-form-group label="Kasatpel" :label-cols="4" horizontal>
                      <b-form-input readonly :value="model.kasatpel"></b-form-input>
                    </b-form-group>
                    <b-form-group label="Pendamping" :label-cols="4" horizontal>
                      <b-form-input readonly :value="model.pendamping"></b-form-input>
                    </b-form-group>
                    <b-form-group label="Pelatihan" :label-cols="4" horizontal>
                      <b-form-input readonly :value="model.pelatihan"></b-form-input>
                    </b-form-group>
                    <b-form-group label="Angkatan" :label-cols="4" horizontal>
                      <b-form-input readonly :value="model.angkatan"></b-form-input>
                    </b-form-group>
                  </b-col>
                </b-row>
              </b-card>
            </b-col>
          </b-row>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'TrackingStatusPeserta',
  data() {
    return {
      loading: false,
      loadData: false,
      searchText: '',
      pesertas: [],
      model: {
        nik: '',
        kk: '',
        email: '',
        ponsel: '',
        nama: '',
        jenis_kelamin: '',
        tempat_lahir: '',
        tgl_lahir: '',
        alamat: '',
        kelompok_sasaran: '',
        tahapan_peserta: '',
        photo: '/images/avatar.png',
        active: '',
        skpd: '',
        kasatpel: '',
        pendamping: '',
        pelatihan: '',
        angkatan: ''
      }
    }
  },
  computed: {
    dataPeserta() {
      return this.pesertas
    }
  },
  methods: {
    // async fetchData() {
      // this.loading = true
      // this.searchPeserta(() => {}, '', this)
      // this.loading = false
    // },
    onSearchPeserta(search, loading) {
      if (search && search.length > 2){
        setTimeout(() => {
          loading(true)
          this.searchPeserta(loading, search, this)
        }, 500);
      }
    },
    fmtOutput(nik, nama){
        return (nik && nama)? `${nik} - ${nama}` : '';
    },
    searchPeserta: _.debounce(async (loading, search, vm) => {
      vm.searchText = search
      vm.loadData = true
      try {
        let { data } = await vm.$http
          .get(vm.$app.route('admin.tracking-status.search', { q: search }))
        vm.pesertas = data.items
        vm.loadData = false
      } catch (error) {
        vm.loadData = false
        vm.$app.error(error)
      }
      loading(false)
      // vm.$http
      //   .get(vm.$app.route('admin.tracking-status.search', { q: search }))
      //   .then(res => {
      //     vm.pesertas = res.data.items
      //     return res.data.items
      //   })
      //   .then(data => {
      //     vm.pesertas = data
      //   })
      //   .catch(error => {})
      //   .finally(() => {
      //     vm.loadData = false
      //     loading(false)
      //   })

    }, 650),
    startSearchPeserta() {
      this.onSearchPeserta(this.searchText, () => {})
    },
    labelJenisKelamin(jk) {
      if (jk == 1) return 'Laki-laki'
      if (jk == 2) return 'Perempuan'
      return ''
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
