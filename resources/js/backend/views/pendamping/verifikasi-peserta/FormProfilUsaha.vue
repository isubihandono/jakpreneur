<template>
  <b-row class="profil-usaha" style="min-height:40vh;">
    <ve-loading :active="loadingFetch" :is-full-screen="false" spinner="spinner" color="#f46a46" size="45"></ve-loading>
    <template v-if="!isEmptyObject(profilUsaha)">
      <template v-for="(ppu, key) in profilUsaha">
        <b-col xl="12" :key="key" class="mb-2">
          <b-form-group
            :label-cols="3"
            id="operasional_usaha"
          >
            <template slot="label">
              Masih Beroperasi?
            </template>
            <b-form-radio-group
              :id="`status-${ppu.slug_path}`"
              :name="`status-${ppu.slug_path}`"
              class="status-radio-group pt-2"
              v-model="ppu.operasional_usaha"
              :options="optionStatus"
              v-validate="'required'"
              data-vv-as="Pertanyaan"
              :disabled="isDisabled()"
            ></b-form-radio-group>
            <invalid-feedback :error="errors.first(`status-${ppu.slug_path}`)"></invalid-feedback>
          </b-form-group>

          <b-form-group
            :label-for="`nama_usaha-${ppu.slug_path}`"
            :label-cols="3"
            class="mt-5"
          >
            <template slot="label">
              Nama Usaha
            </template>
            <b-form-input
              :id="`nama_usaha-${ppu.slug_path}`"
              :name="`nama_usaha-${ppu.slug_path}`"
              required
              placeholder
              v-model="ppu.nama_usaha"
              v-validate="'required'"
              data-vv-as="Nama usaha"
              :disabled="isDisabled()"
            ></b-form-input>
            <invalid-feedback :error="errors.first(`nama_usaha-${ppu.slug_path}`)"></invalid-feedback>
          </b-form-group>
          <b-form-group
            label-for="alamat_rumah"
            :label-cols="3"
            :feedback="feedback('alamat_rumah')"
            class="cust-form-checkbox"
          >
            <b-form-checkbox
              v-if="peserta.ktp_jakarta == 1"
              v-model="ppu.alamat_rumah"
              @change="changeAlamat($event, ppu.slug_path)"
              switch
              :disabled="isDisabled()"
              size="lg">
              <span class="h5 text-primary">Apakah alamat usaha sama dengan alamat rumah?</span>
            </b-form-checkbox>
          </b-form-group>
          <b-form-group :label-cols="3">
            <ve-loading :active="loadingAlamat" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <template slot="label">
              Alamat Usaha
            </template>
            <b-row v-if="ppu.alamat_rumah">
              <b-col lg="12" md="12" sm="12">
                <b-card
                  class="rounded alamat-rumah"
                  no-body
                >
                  <b-row>
                    <b-col lg="4" md="4" sm="12">
                      <div class="label-small">Kabupaten</div>
                      <div>{{ loadingAlamat ? 'loading...' : peserta.kabupaten }}</div>
                    </b-col>
                    <b-col lg="4" md="4" sm="12">
                      <div class="label-small">Kecamatan</div>
                      <div>{{ loadingAlamat ? 'loading...' : peserta.kecamatan }}</div>
                    </b-col>
                    <b-col lg="4" md="4" sm="12">
                      <div class="label-small">Kelurahan</div>
                      <div>{{ loadingAlamat ? 'loading...' : peserta.kelurahan }}</div>
                    </b-col>
                    <b-col lg="12" md="12" sm="12" class="mt-2">
                      <div class="label-small">Alamat Lengkap</div>
                      <div>{{ loadingAlamat ? 'loading...' : peserta.alamat+', RT .'+peserta.no_rt+', RW.'+peserta.no_rw }}</div>
                    </b-col>
                  </b-row>
                </b-card>
              </b-col>
            </b-row>
            <div v-else>
              <b-row>
                <b-col lg="6" md="6" sm="12" v-if="!peserta.ktp_jakarta">
                  <b-form-group label="Provinsi">
                    <b-input class="hide-me" :required="!ppu.provinsi"></b-input>
                    <v-select2
                      :id="`provinsi-${ppu.slug_path}`"
                      :ref="`provinsi-${ppu.slug_path}`"
                      label="nama"
                      required
                      v-model="ppu.provinsi"
                      :options="dataProvinsi"
                      @search="onSearchProvinsi($event,ppu.slug_path)"
                      @search:focus="startSearchProvinsi($event,ppu.slug_path)"
                    >
                      <template slot="spinner">
                        <ve-loading :active="selectProvinsiLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                      </template>
                      <template slot="no-options">Ketik Nama Provinsi</template>
                      <template slot="option" slot-scope="option">
                        <div class="d-center">{{ option.nama }}</div>
                      </template>
                      <template slot="selected-option" slot-scope="option">
                        <div class="selected d-center text-dark">{{ option.nama }}</div>
                      </template>
                    </v-select2>
                  </b-form-group>
                </b-col>
                <b-col lg="6" md="6" sm="12">
                  <b-form-group label="Kabupaten">
                    <b-input class="hide-me" :required="!ppu.kabupaten"></b-input>
                    <v-select2
                      :id="`kabupaten-${ppu.slug_path}`"
                      :ref="`kabupaten-${ppu.slug_path}`"
                      label="nama"
                      required
                      v-model="ppu.kabupaten"
                      :options="dataKabupaten"
                      @search="onSearchKabupaten($event,ppu.slug_path)"
                      @search:focus="startSearchKabupaten($event,ppu.slug_path)"
                      v-validate="'required'"
                      data-vv-name="kabupaten"
                      data-vv-as="Kabupaten"
                    >
                      <template slot="spinner">
                        <ve-loading :active="selectKabupatenLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                      </template>
                      <template slot="no-options">Ketik Nama Kabupaten/Kota</template>
                      <template slot="option" slot-scope="option">
                        <div class="d-center">{{ option.nama }}</div>
                      </template>
                      <template slot="selected-option" slot-scope="option">
                        <div class="selected d-center text-dark">{{ option.nama }}</div>
                      </template>
                    </v-select2>
                    <invalid-feedback :error="errors.first('kabupaten')"></invalid-feedback>
                  </b-form-group>
                </b-col>
                <b-col lg="6" md="6" sm="12">
                  <b-form-group label="Kecamatan">
                    <b-input class="hide-me" :required="!ppu.kecamatan"></b-input>
                    <v-select2
                      :id="`kecamatan-${ppu.slug_path}`"
                      :ref="`kecamatan-${ppu.slug_path}`"
                      label="nama"
                      required
                      v-model="ppu.kecamatan"
                      :options="dataKecamatan"
                      @search="onSearchKecamatan($event,ppu.slug_path)"
                      @search:focus="startSearchKecamatan($event,ppu.slug_path)"
                      v-validate="'required'"
                      data-vv-name="kecamatan"
                      data-vv-as="Kecamatan"
                    >
                      <template slot="spinner">
                        <ve-loading :active="selectKecamatanLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                      </template>
                      <template slot="no-options">Ketik Nama Kecamatan</template>
                      <template slot="option" slot-scope="option">
                        <div class="d-center">{{ option.nama }}</div>
                      </template>
                      <template slot="selected-option" slot-scope="option">
                        <div class="selected d-center text-dark">{{ option.nama }}</div>
                      </template>
                    </v-select2>
                    <invalid-feedback :error="errors.first('kecamatan')"></invalid-feedback>
                  </b-form-group>
                </b-col>
                <b-col lg="6" md="6" sm="12">
                  <b-form-group label="Kelurahan">
                    <b-input class="hide-me" :required="!ppu.kelurahan"></b-input>
                    <v-select2
                      :id="`kelurahan-${ppu.slug_path}`"
                      :ref="`kelurahan-${ppu.slug_path}`"
                      label="nama"
                      required
                      v-model="ppu.kelurahan"
                      :options="dataKelurahan"
                      @search="onSearchKelurahan($event,ppu.slug_path)"
                      @search:focus="startSearchKelurahan($event,ppu.slug_path)"
                      v-validate="'required'"
                      data-vv-name="kelurahan"
                      data-vv-as="Kelurahan"
                    >
                      <template slot="spinner">
                        <ve-loading :active="selectKelurahanLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                      </template>
                      <template slot="no-options">Ketik Nama Kelurahan/Desa</template>
                      <template slot="option" slot-scope="option">
                        <div class="d-center">{{ option.nama }}</div>
                      </template>
                      <template slot="selected-option" slot-scope="option">
                        <div class="selected d-center text-dark">{{ option.nama }}</div>
                      </template>
                    </v-select2>
                    <invalid-feedback :error="errors.first('kelurahan')"></invalid-feedback>
                  </b-form-group>
                </b-col>
                <b-col lg="3" md="3" sm="12">
                  <b-form-group label="RT">
                    <b-form-input
                      required
                      v-model="ppu.no_rt"
                      min="1"
                      max="99"
                      type="number"
                      :no-wheel="true"
                      v-mask="'##'"
                      v-validate="'required'"
                      data-vv-name="no_rt"
                      data-vv-as="RT"
                    ></b-form-input>
                    <invalid-feedback :error="errors.first('no_rt')"></invalid-feedback>
                  </b-form-group>
                </b-col>
                <b-col lg="3" md="3" sm="12">
                  <b-form-group label="RW">
                    <b-form-input
                      required
                      v-model="ppu.no_rw"
                      type="number"
                      min="1"
                      max="99"
                      :no-wheel="true"
                      v-mask="'##'"
                      v-validate="'required'"
                      data-vv-name="no_rw"
                      data-vv-as="RW"
                    ></b-form-input>
                    <invalid-feedback :error="errors.first('no_rw')"></invalid-feedback>
                  </b-form-group>
                </b-col>
              </b-row>
              <b-form-group description="Di isi nama gedung/tempat, nama jalan, nomor">
                <b-form-textarea
                  required
                  v-model="ppu.alamat_usaha"
                  placeholder="Alamat Tempat Usaha"
                  v-validate="'required'"
                  data-vv-name="alamat_usaha"
                  data-vv-as="Alamat Usaha"
                ></b-form-textarea>
                <invalid-feedback :error="errors.first('alamat_usaha')"></invalid-feedback>
              </b-form-group>
            </div>
          </b-form-group>
          <div class="number">{{ key+1 }}</div>
        </b-col>
      </template>
    </template>
    <template v-else>
      <div class="text-center h5 mb-0" v-if="!loadingFetch">
        <i class="fe fe-alert-circle"></i> Peserta Belum Memiliki Profil Usaha
      </div>
      <div class="text-center h5 mb-0" v-else>
        <i class="fe fe-circle"></i> Memuat Profil Usaha
      </div>
    </template>
  </b-row>
</template>

<script>
import form from '@/backend/mixins/form'
import _ from 'lodash'

export default {
  name: 'FormProfilUsahaVerifikasi',
  mixins: [form],
  props: ['peserta', 'loading'],
  inject: ["getParentValidator"],
  data() {
    return {
      loadingFetch: false,
      loadingAlamat: false,
      modelName: 'id',
      dataJenisUsaha: [],
      dataWeb: [],
      dataOperasionalUsaha: [],
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false,
        maxDate: 'today',
      },
      decimalLength: 0,
      profilPeserta: {},
      profilUsaha: [],
      selectProvinsiLoading: false,
      selectKabupatenLoading: false,
      selectKecamatanLoading: false,
      selectKelurahanLoading: false,
      dataProvinsi: [],
      dataKabupaten: [],
      dataKecamatan: [],
      dataKelurahan: [],
      model: [],
      provinsi: {},
      optionStatus: [
        { value: 1, text: 'Ya' },
        { value: 0, text: 'Tidak' }
      ],
    }
  },
  watch: {
    profilUsaha: {
      deep: true,
      immediate: true,
      handler(newVal, oldVal) {
        this.$emit('changeProfilUsaha', newVal)
      },
    },
    loading: {
      deep: true,
      immediate: true,
      handler(newVal, oldVal) {
        if(newVal) {
          this.fetchProfilUsaha()
        }
      },
    },
  },
  async created() {
    this.$validator = this.getParentValidator
    if (this.peserta.ktp_jakarta) {
      this.provinsi =  { id: '31', nama: 'DKI JAKARTA' }
    } else {
      this.provinsi = this.peserta.provinsi_
    }
    this.fetchProfilUsaha()
  },
  methods: {
    changeAlamat(e, slug) {
      if(!e) {
        this.clearAlamat(slug)
      }
    },
    async clearAlamat(params) {
      this.profilUsaha = _.map(this.profilUsaha, function(pu) {
        return pu.slug_path === params ? {
          active:pu.active,
          alamat_rumah:pu.alamat_rumah,
          alamat_usaha:null,
          email:pu.email,
          jenis_usaha:pu.jenis_usaha,
          provinsi:null,
          kabupaten:null,
          kecamatan:null,
          kelurahan:null,
          mulai_beroperasi:pu.mulai_beroperasi,
          nama_usaha:pu.nama_usaha,
          no_rt:null,
          no_rw:null,
          ponsel:pu.ponsel,
          slug_path:pu.slug_path,
          websites:pu.websites,
        } : pu;
      });
    },
    async fetchProfilUsaha() {
      this.loadingFetch = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.peserta-profil-usaha.get-all`, {
            [this.modelName]: this.peserta.slug_path
          })
        )
        this.profilUsaha = data.data

        this.loadingFetch = false
      } catch (error) {
        this.loadingFetch = false
        this.$app.error(error)
      }
    },
    onSearchProvinsi(search, params) {
      this.searchProvinsi(search, params, this)
    },
    searchProvinsi: _.debounce((search,params, vm) => {
      vm.selectProvinsiLoading = true
      vm.$http
        .get(vm.$app.route('admin.provinsi.search_all', { q: search }))
        .then(res => {
          vm.dataProvinsi = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataProvinsi = data
        })
        .catch(error => { })
        .finally(() => {
          vm.selectProvinsiLoading = false
        })
    }, 850),
    startSearchProvinsi(evt, params) {
      this.onSearchProvinsi('', params)
    },
    onSearchKabupaten(search, params) {
      this.searchKabupaten(search, params, this)
    },
    searchKabupaten: _.debounce((search,params, vm) => {
      var prov = _.filter(vm.profilUsaha, { 'slug_path': params }).pop()
      prov = !_.isEmpty(prov) ? (prov.provinsi ? prov.provinsi.id : (vm.peserta.ktp_jakarta ? vm.provinsi.id : null)) : null
      vm.selectKabupatenLoading = true

      vm.$http
        .get(
          vm.$app.route('admin.kabupaten.search_all', { q: search, prov: prov })
        )
        .then(res => {
          vm.dataKabupaten = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataKabupaten = data
        })
        .catch(error => { })
        .finally(() => {
          vm.selectKabupatenLoading = false
        })
    }, 850),
    startSearchKabupaten(evt, params) {
      this.onSearchKabupaten('', params)
    },
    onSearchKecamatan(search, params) {
      this.searchKecamatan(search, params, this)
    },
    searchKecamatan: _.debounce((search,params, vm) => {
      var kab = _.filter(vm.profilUsaha, { 'slug_path': params }).pop()
      kab = !_.isEmpty(kab) ? kab.kabupaten.id : null

      vm.selectKecamatanLoading = true
      vm.$http
        .get(
          vm.$app.route('admin.kecamatan.search_all', { q: search, kab: kab })
        )
        .then(res => {
          vm.dataKecamatan = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataKecamatan = data
        })
        .catch(error => { })
        .finally(() => {
          vm.selectKecamatanLoading = false
        })
    }, 850),
    startSearchKecamatan(evt, params) {
      this.onSearchKecamatan('', params)
    },
    onSearchKelurahan(search, params) {
      this.searchKelurahan(search, params, this)
    },
    searchKelurahan: _.debounce((search,params, vm) => {
      var kec = _.filter(vm.profilUsaha, { 'slug_path': params }).pop()
      kec = !_.isEmpty(kec) ? kec.kecamatan.id : null
      vm.selectKelurahanLoading = true
      vm.$http
        .get(
          vm.$app.route('admin.kelurahan.search_all', { q: search, kec: kec })
        )
        .then(res => {
          vm.dataKelurahan = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataKelurahan = data
        })
        .catch(error => { })
        .finally(() => {
          vm.selectKelurahanLoading = false
        })
    }, 850),
    startSearchKelurahan(evt, params) {
      this.onSearchKelurahan('', params)
    },
    isDisabled(){
      if(this.$app.user.is_kasatpel) return true
      if(this.peserta.is_verified == 2) return true
      return false
    }

  },
}
</script>

<style lang="scss">
.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 10px;
  z-index: -1;
  opacity: 0 !important;
}

#status {
  .form-row {
    align-items: center;
  }
}
</style>
