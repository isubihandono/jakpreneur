<template>
  <div>
    <!-- <b-card v-if="pksLatest == null" style="min-height: 200px">
      <ve-loading
      :active="pksLatest == null ? true : false"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
      ></ve-loading>
    </b-card> -->
    <div>
      <ve-loading
        :active="loading"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <form @submit.prevent="onSubmit" enctype="multipart/form-data">
        <b-row class="justify-content-center">
          <b-col xl="12">
            <b-card>
              <h3 class="card-title font-weight-bold" slot="header">
                Update Pindah/atau tidak Punya SKPD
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

              <b-form-group :label-cols="3">
                <template slot="label">
                  SKPD yang diminati
                </template>
                <div v-if="dipilihSkpd">
                  <b-card bg-variant="primary">
                    <b-row no-gutters class="align-items-center">
                      <b-col lg="11" class="h5">
                        <p>
                          <span v-text="skpd.nama"></span>
                        </p>
                      </b-col>
                      <b-col
                        lg="1"
                        class="text-right"
                      >
                        <b-btn
                          class="btn-details"
                          variant="light"
                          pill
                          v-b-toggle.collapse-2
                        ><i class="fe fe-chevron-up"></i
                        ></b-btn>
                      </b-col>

                    </b-row>
                  </b-card>
                </div>
                <div class="mt-1">
                  <b-input
                    class="hide-me"
                    v-model="model.skpd_baru"
                    :required="!dipilihSkpd"
                    v-validate="'required'"
                    data-vv-name="skpd_id"
                    data-vv-as="SKPD"
                  ></b-input>
                  <b-button
                    variant="outline-info"
                    @click="showSelectorSkpd = !showSelectorSkpd"
                    ref="btnPilihSkpd"
                  >Pilih SKPD</b-button>
                  <invalid-feedback :error="errors.first('skpd_id')"></invalid-feedback>
                  <b-modal
                    id="pilihSkpd"
                    v-model="showSelectorSkpd"
                    size="xl"
                    title="Pilih SKPD yang diminati"
                    @ok="handlePilihSkpdOk"
                  >
                    <div>
                      <selector-skpd-custom
                        modal-id="pilihSkpd"
                        @pilih="skpdPilih"
                        @dipilih="skpdDipilih"
                        :skpd-id="skpdId">
                      </selector-skpd-custom>
                    </div>
                  </b-modal>
                </div>
              </b-form-group>


              <!-- jenis usaha -->
              <b-form-group :label-cols="3">
                <template slot="label">
                  Kategori ( Jenis Usaha )
                </template>
                <b-input class="hide-me" :required="!model.jenis_usaha2"></b-input>
                <v-select2
                  id="jenis_usaha"
                  label="jenis_usaha"
                  required
                  class="style-chooser p-0 col"
                  v-model="model.jenis_usaha2"
                  :options="dataJenisUsaha"
                  :class="{ 'is-invalid': errors.has('jenis_usaha2') }"
                  v-validate="'required'"
                  data-vv-name="jenis_usaha"
                  data-vv-as="Jenis Usaha"
                  :reduce="jenis_usaha => model.jenis_usaha"
                >
                  <template slot="no-options">Pilih Jenis Usaha</template>
                  <template slot="option" slot-scope="option">
                    <div class="d-center">{{ option.jenis_usaha }}</div>
                  </template>
                  <template slot="spinner">
                    <ve-loading :active="selectJenisLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div class="selected d-center text-dark">
                      {{ option.jenis_usaha }}
                    </div>
                  </template>
                </v-select2>
                <invalid-feedback :error="errors.first('jenis_usaha2')"></invalid-feedback>
              </b-form-group>
              <!-- /end -->

              <!-- lokasi usaha -->
              <!-- <b-form-group :label-cols="3">
        <template slot="label">
          Lokasi Usaha
        </template>
        <b-row>
          <b-col lg="6" md="6" sm="12">
            <b-form-group label="Kabupaten"
            :feedback="feedback('kabupaten')"
            >
            <b-form-input
            id="kabupaten"
            name="kabupaten"
            required
            placeholder
            disabled
            v-model="model.wilayah_pendamping.kabupaten"
            :state="state('kabupaten')"
            ></b-form-input>
          </b-form-group>
        </b-col>
        <b-col lg="6" md="6" sm="12">
          <b-form-group label="Kecamatan">
            <b-input class="hide-me" :required="!model.kecamatan"></b-input>
            <v-select2
            id="kecamatan"
            label="nama"
            required
            v-model="model.kecamatan"
            :options="dataKecamatan"
            @search="onSearchKecamatan"
            @search:focus="startSearchKecamatan"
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
        </b-form-group>
      </b-col>
    </b-row>
  </b-form-group> -->
              <!-- end -->

              <b-row slot="footer" class="text-center">
                <b-col md>
                  <b-button
                    type="submit"
                    class=""
                    variant="success"
                    size="md"
                  >
                    Ajukan Pengajuan Pindah
                  </b-button>
                </b-col>
              </b-row>

            </b-card>
          </b-col>
        </b-row>
      </form>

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
  </div>
</template>

<script>
import form from '../../mixins/form'
// import _ from 'lodash'
import { log } from 'util'
// import moment from 'moment'

import SelectorSkpdCustom from '@/components/SelectorSkpdCustom.vue'

export default {
  name: 'MainGantiSkpdForm',
  components: { SelectorSkpdCustom },
  mixins: [form],
  data(){
    return{
      loading: false,
      showModalPeserta : false,
      modelPeserta : null,
      dataPeserta : [],
      dataJenisUsaha: [],
      // dataKecamatan: [],
      // selectKecamatanLoading: false,
      selectJenisLoading: false,
      // modelName: 'peserta',
      // resourceRoute: 'peserta',
      showSelectorSkpd: false,
      model:{
        skpd_baru: null,
        nik:null,
        // wilayah_pendamping: {
        //   kabupaten: null,
        //   kabupaten_id: null,
        // },
      },
      selectedSkpd: null,
      skpd: null,
      skpdId: null,
      // profUsaha: []
    }
  },
  computed: {
    dipilihSkpd() {
      return this.skpd !== null
    },
  },
  async created() {
    this.selectJenisLoading = false
    await this.getJenisUsaha()
  },
  methods: {
    async getJenisUsaha() {
      if(this.selectedSkpd == null){
        return null
      }
      this.selectJenisLoading = true
      this.$http
      .get('/api/global/jenis-usaha-skpd/1', {params: {skpd:this.selectedSkpd.id}})
      .then(response => {
        this.dataJenisUsaha = response.data
      })
      .then(response => {
        this.selectJenisLoading = false
      })
      .catch(error => {})
    },

    async onSubmit() {
      this.loading = true

      // this.model.jenis_usaha_tujuan = this.dataJenisUsaha[0].jenis_usaha_kbli_id
      // this.model.kecamatan_usaha = this.dataKecamatan[0].id
      // this.model.kabupaten_usaha = this.model.wilayah_pendamping.kabupaten_id

      let router = this.$router
      let action = this.$app.route('api.maintenance.ganti-skpd')
      let formData = this.$app.objectToFormData(this.model)

      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty.success(
        'updated ganti SKPD created has been successfully'
        )
        router.go(0)

      } catch (error) {
        if (error.response.status === 422) {
          this.validation = error.response.data
          return
        }

        if (error.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          windows.location.href = '/login'
          return
        }
        this.$app.error(error)
      }
    },

    skpdDipilih(item) {
      this.model.skpd_baru = item.id
      this.model.skpd_baru_nama = item.nama
      this.skpd = item
    },
    skpdPilih(item) {
      this.selectedSkpd = item
      // this.model.skpd_baru_nama = item.nama
    },
    handlePilihSkpdOk(event) {
      this.model.skpd_baru = this.selectedSkpd.id
      this.model.skpd_baru_nama = this.selectedSkpd.nama
      this.skpd = this.selectedSkpd
      this.getJenisUsaha()
      // this.valueHasChanged()
    },

    // valueHasChanged(e) {
    //   let kodeSkpd = this.selectedSkpd.kode;
    //   let string = kodeSkpd.toString()
    //   let finalString = string.substr(5, 4-3);
    //   // console.log('string', finalString)
    //   if (finalString == 4) {
    //     this.model.wilayah_pendamping.kabupaten = 'Jakarta Selatan'
    //     this.model.wilayah_pendamping.kabupaten_id = '3171';
    //   } else if (finalString == 5) {
    //     this.model.wilayah_pendamping.kabupaten = 'Jakarta Timur'
    //     this.model.wilayah_pendamping.kabupaten_id = '3172';
    //   } else if (finalString == 1) {
    //     this.model.wilayah_pendamping.kabupaten = 'Jakarta Pusat'
    //     this.model.wilayah_pendamping.kabupaten_id = '3173';
    //   } else if (finalString == 3) {
    //     this.model.wilayah_pendamping.kabupaten = 'Jakarta Barat'
    //     this.model.wilayah_pendamping.kabupaten_id = '3174';
    //   } else if (finalString == 5) {
    //     this.model.wilayah_pendamping.kabupaten = 'Jakarta Utara'
    //     this.model.wilayah_pendamping.kabupaten_id = '3175';
    //   } else if (finalString == 6) {
    //     this.model.wilayah_pendamping.kabupaten = 'Administrasi Kepulauan Seribu'
    //     this.model.wilayah_pendamping.kabupaten_id = '3101';
    //   }else{
    //     this.model.wilayah_pendamping.kabupaten = 'Jakarta Utara'
    //     this.model.wilayah_pendamping.kabupaten_id = '3175';
    //   }
    // },

    startSearchKabupaten() {
      this.onSearchKabupaten('', () => {})
    },
    onSearchKecamatan(search, loading) {
      loading(true)
      this.searchKecamatan(loading, search, this)
    },
    searchKecamatan: _.debounce((loading, search, vm) => {
      let kab = vm.model.wilayah_pendamping.kabupaten_id
      // vm.selectKecamatanLoading = true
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
      .catch(error => {})
      .finally(() => {
        loading(false)
        // vm.selectKecamatanLoading = false
      })
    }, 850),
    startSearchKecamatan() {
      this.onSearchKecamatan('', () => {})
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

<style lang="scss" scoped>
.btn-details{
  width: 30px;
  height: 30px;
  box-shadow: 0 1px 4px -1px rgba(150,170,180,0.5);
  text-align: center;
  padding: 6px 0;
  font-size: 16px;
  line-height: 1.5;
  border-radius: 15px;
  color: #aaa;
  transition: all 0.25s ease 0s;
  transform: rotate(0deg);
  &.collapsed {
    transform: rotate(180deg)
  }
  i{
    position: relative;
    top: -3px;
  }
}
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
