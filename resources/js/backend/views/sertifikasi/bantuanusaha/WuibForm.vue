<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <form
      @submit.prevent="onSubmit"
      enctype="multipart/form-data"
      :novalidate="true"
      class="wuib-form"
    >
      <b-row>
        <b-col xl="12" class="mx-auto">
          <b-card>
            <h3 class="card-title">
              {{ isNew ? 'Tambah Pelatihan Wuib' : 'Edit Pelatihan Wuib' }}
            </h3>
            <b-form-group
              label="Nama Pelatihan"
              label-for="nama_pelatihan"
              :label-cols="3"
            >
              <b-form-input
                id="nama_pelatihan"
                name="nama_pelatihan"
                v-model="model.nama_pelatihan"
                v-validate="'required'"
                data-vv-name="nama_pelatihan"
                data-vv-as="Nama Pelatihan"
                data-vv-delay="600"
                required
                :class="{ 'is-invalid': errors.has('nama_pelatihan') }"
                autocomplete="off"
              >
              </b-form-input>
              <invalid-feedback
                :error="errors.first('nama_pelatihan')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group
              label="Kecamatan"
              label-for="kecamatan"
              :label-cols="3"
              description="Lokasi Kecamatan Bertugas"
            >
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
                :class="{ 'is-invalid': errors.has('kecamatan') }"
                @search-change="onSearchKecamatan"
                @input="onSelect"
              >
                <template slot="loading">
                  <ve-loading
                    :active="loadingKecamatan"
                    :is-full-screen="false"
                    spinner="spinner"
                    color="#f46a46"
                    size="35"
                  ></ve-loading>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
              <invalid-feedback
                :error="errors.first('kecamatan')"
              ></invalid-feedback>
            </b-form-group>

            <b-row no-gutter>
              <b-col lg="3" md="3" sm="12"> Jenis Dan Barang</b-col>
              <b-col lg="4" md="4" sm="12">
                <b-form-group label="Jenis Usaha" label-for="jenis_usaha">
                  <v-multiselect
                    v-model="model.jenis_usaha"
                    :options="optJenisUsaha"
                    :multiple="false"
                    :close-on-select="true"
                    :clear-on-select="false"
                    :allow-empty="false"
                    placeholder=""
                    track-by="nama"
                    label="nama"
                    v-validate="'required'"
                    name="jenis_usaha"
                    data-vv-name="jenis_usaha"
                    data-vv-as="Jenis Usaha"
                    data-vv-delay="600"
                    :class="{ 'is-invalid': errors.has('jenis_usaha') }"
                    @search-change="onSearchJenisUsaha"
                    required
                  >
                    <template slot="loading">
                      <ve-loading
                        :active="loadJenisUsaha"
                        :is-full-screen="false"
                        spinner="spinner"
                        color="#f46a46"
                        size="35"
                      ></ve-loading>
                    </template>
                    <!-- <template slot="beforeList">
                  <li class="multiselect__element lainnya" @click.stop="selectLain">
                    <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
                      <span><strong>Lainnya</strong></span>
                    </span>
                  </li>
                </template> -->
                    <template slot="noResult">Data tidak ditemukan</template>
                  </v-multiselect>
                </b-form-group>
              </b-col>
              <b-col lg="5" md="4" sm="12" class="pl-7">
                <b-form-group label="Jenis Barang" label-for="jenis_barang">
                  <v-multiselect
                    v-model="model.jenis_barang"
                    :options="optJenisBarangBantuan"
                    :multiple="false"
                    :close-on-select="true"
                    :clear-on-select="false"
                    :allow-empty="false"
                    placeholder=""
                    track-by="nama"
                    label="nama"
                    v-validate="'required'"
                    name="jenis_barang"
                    data-vv-name="jenis_barang"
                    data-vv-as="Jenis Barang Bantuan"
                    data-vv-delay="600"
                    :class="{
                      'is-invalid': errors.has('jenis_barang')
                    }"
                    required
                    @input="valueHasChanged"
                  >
                    <!-- @search-change="onSearchJenisBarang" -->
                    <template slot="loading">
                      <ve-loading
                        :active="loadJenisUsaha"
                        :is-full-screen="false"
                        spinner="spinner"
                        color="#f46a46"
                        size="35"
                      ></ve-loading>
                    </template>
                    <!-- <template slot="beforeList">
                  <li class="multiselect__element lainnya" @click.stop="selectLain">
                    <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
                      <span><strong>Lainnya</strong></span>
                    </span>
                  </li>
                </template> -->
                    <template slot="noResult">Data tidak ditemukan</template>
                  </v-multiselect>
                </b-form-group>
              </b-col>
              <b-col lg="3" md="3" sm="12"></b-col>
              <b-col lg="4" md="4" sm="12">
                <b-form-group label="Nama Paket" label-for="nama_barang">
                  <v-multiselect
                    v-model="model.nama_barang"
                    :options="optNamaBarang"
                    :multiple="false"
                    :close-on-select="true"
                    :clear-on-select="false"
                    :allow-empty="false"
                    placeholder=""
                    track-by="nama_paket"
                    label="nama_paket"
                    v-validate="'required'"
                    name="nama_barang"
                    data-vv-name="nama_barang"
                    data-vv-as="Nama Barang"
                    data-vv-delay="600"
                    :class="{
                      'is-invalid': errors.has('nama_barang')
                    }"
                    required
                    @search-change="onSearchBarang"
                    @input="valueBarangHasChanged"
                  >
                    <template slot="loading">
                      <ve-loading
                        :active="loadNamaBarang"
                        :is-full-screen="false"
                        spinner="spinner"
                        color="#f46a46"
                        size="35"
                      ></ve-loading>
                    </template>
                    <!-- <template slot="beforeList">
                  <li class="multiselect__element lainnya" @click.stop="selectLain">
                    <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
                      <span><strong>Lainnya</strong></span>
                    </span>
                  </li>
                </template> -->
                    <template slot="noResult">Data tidak ditemukan</template>
                  </v-multiselect>
                </b-form-group>
              </b-col>
              <!-- <b-col lg="5" md="4" sm="12" class="pl-7">
                <b-form-group label="Jumlah Barang" label-for="jumlah_barang">
                  <b-form-input
                    id="jumlah_barang"
                    name="jumlah_barang"
                    v-model="model.jumlah_barang"
                    required
                    v-validate="'required'"
                    data-vv-name="jumlah_barang"
                    data-vv-as="Jumlah Barang"
                    data-vv-delay="600"
                    :class="{ 'is-invalid': errors.has('jumlah_barang') }"
                    autocomplete="off"
                  >
                    <template slot="loading">
                      <ve-loading
                        :active="loadJenisUsaha"
                        :is-full-screen="false"
                        spinner="spinner"
                        color="#f46a46"
                        size="35"
                      ></ve-loading>
                    </template>
                  </b-form-input>
                  <invalid-feedback
                    :error="errors.first('jumlah_barang')"
                  ></invalid-feedback>
                </b-form-group>
              </b-col> -->
            </b-row>
            <b-row no-gutters>
              <b-col lg="3" md="3" sm="12">Jadwal</b-col>
              <b-col lg="4" md="4" sm="12">
                <b-form-group
                  label="Mulai Pendaftaran"
                  label-for="tanggal_mulai_pendaftaran"
                >
                  <template slot="label">
                    <small
                    ><i class="fe fe-chevrons-down font-weight-bold"></i>
                      Mulai Pendaftaran</small
                    >
                  </template>
                  <b-input-group>
                    <p-datetimepicker
                      id="tanggal_mulai_pendaftaran"
                      name="tanggal_mulai_pendaftaran"
                      :config="configDate"
                      v-model="model.tanggal_mulai_pendaftaran"
                      class="col-10"
                      v-validate="'required'"
                      data-vv-name="tanggal_mulai_pendaftaran"
                      data-vv-as="Mulai Pendaftaran"
                      data-vv-delay="600"
                      :class="{
                        'is-invalid': errors.has('tanggal_mulai_pendaftaran')
                      }"
                      required
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear>
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                  <invalid-feedback
                    :error="errors.first('tanggal_mulai_pendaftaran')"
                  ></invalid-feedback>
                </b-form-group>
                <b-form-group
                  label="Selesai Pendaftaran"
                  label-for="tanggal_selesai_pendaftaran"
                >
                  <template slot="label">
                    <small
                    ><i class="fe fe-chevrons-up font-weight-bold"></i>
                      Selesai Pendaftaran</small
                    >
                  </template>
                  <b-input-group>
                    <p-datetimepicker
                      id="tanggal_selesai_pendaftaran"
                      name="tanggal_selesai_pendaftaran"
                      :config="configDate"
                      v-model="model.tanggal_selesai_pendaftaran"
                      class="col-10"
                      v-validate="'required'"
                      data-vv-name="tanggal_selesai_pendaftaran"
                      data-vv-as="Selesai Pendaftaran"
                      data-vv-delay="600"
                      :class="{
                        'is-invalid': errors.has('tanggal_selesai_pendaftaran')
                      }"
                      required
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear>
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                  <invalid-feedback
                    :error="errors.first('tanggal_selesai_pendaftaran')"
                  ></invalid-feedback>
                </b-form-group>
              </b-col>
            </b-row>

            <b-form-group
              label="Banner Pelatihan"
              label-for="image_banner"
              :label-cols="3"
              :feedback="feedback('image_banner')"
            >
              <b-input class="hide-me" :required="!imagePreview"></b-input>
              <image-cropper
                size="md"
                quality="med"
                :aspect-ratio="1 / 1"
                @process="onProcess"
              >
                <b-img
                  class="image-preview"
                  :src="imagePreview"
                  variant="white"
                ></b-img>
              </image-cropper>
              <small class="text-muted">Rasio gambar 1 : 1</small>
            </b-form-group>

            <b-row no-gutters>
              <b-col lg="3" md="3" sm="12">Penanggun Jawab</b-col>
              <b-col lg="4" md="4" sm="12">
                <b-form-group
                  label="Nama Penanggung Jawab"
                  label-for="penanggung_jawab"
                >
                  <b-form-input
                    id="penanggung_jawab"
                    name="penanggung_jawab"
                    v-model="model.penanggung_jawab"
                    required
                    v-validate="'required'"
                    data-vv-name="penanggung_jawab"
                    data-vv-as="Penanggung Jawab"
                    data-vv-delay="600"
                    :class="{ 'is-invalid': errors.has('penanggung_jawab') }"
                    autocomplete="off"
                  >
                  </b-form-input>

                  <invalid-feedback
                    :error="errors.first('penanggung_jawab')"
                  ></invalid-feedback>
                </b-form-group>
              </b-col>
              <b-col lg="5" md="4" sm="12" class="pl-7">
                <b-form-group
                  label="No Telp Penanggung Jawab"
                  label-for="ponsel_pj"
                >
                  <b-form-input
                    id="ponsel_pj"
                    name="ponsel_pj"
                    v-model="model.ponsel_pj"
                    required
                    v-validate="'required'"
                    data-vv-name="ponsel_pj"
                    data-vv-as="Ponsel Penanggung Jawab"
                    data-vv-delay="600"
                    :class="{ 'is-invalid': errors.has('ponsel_pj') }"
                    autocomplete="off"
                  >
                  </b-form-input>
                  <invalid-feedback
                    :error="errors.first('ponsel_pj')"
                  ></invalid-feedback>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row no-gutters>
              <b-col lg="3" md="3" sm="12">Kuota</b-col>
              <b-col lg="4" md="4" sm="12">
                <b-form-group label="Kuota Peserta" label-for="kuota_peserta">
                  <b-form-input
                    id="kuota_peserta"
                    name="kuota_peserta"
                    v-model="model.kuota_peserta"
                    required
                    v-validate="'required'"
                    data-vv-name="kuota_peserta"
                    data-vv-as="Kuota Peserta"
                    data-vv-delay="600"
                    :class="{ 'is-invalid': errors.has('kuota_peserta') }"
                    autocomplete="off"
                  >
                  </b-form-input>
                  <invalid-feedback
                    :error="errors.first('kuota_peserta')"
                  ></invalid-feedback>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row slot="footer">
              <b-col md class="text-center">
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  variant="danger"
                  class="mr-1"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button
                >
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  :disabled="loading"
                >{{ isNew ? 'Simpan' : 'Update' }}</b-button
                >
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import form from '../../../mixins/form'
import ImageCropper from '@/backend/components/ImageCropper'

export default {
  name: 'WuibForm',
  components: { ImageCropper },
  mixins: [form],

  data() {
    return {
      kecamatans: [],
      loading: false,
      loadingKecamatan: false,
      loadingJenisUsaha: false,
      loadingPenanggungJawab: false,
      loadingBarang: false,
      loadJenisUsaha: false,
      loadNamaBarang: false,
      loadPenanggungJawab: false,
      image: null,
      imagePreview: null,

      model: {
        nama_pelatihan: '',
        jenis_usaha: '',
        jenis_barang: '',
        nama_barang: '',
        // jumlah_barang: '',
        tanggal_mulai_pendaftaran: '',
        tanggal_selesai_pendaftaran: '',
        lokasi_pelatihan: '',
        image_banner: null,
        image: null,
        thumbnail_image_path: null,
        has_image_banner: false,
        angkatan: '',
        penanggung_jawab: '',
        ponsel_pj: '',
        kuota_peserta: ''
      },
      optJenisUsaha: [],
      optJenisBarangBantuan: [
        { value: 1, nama: 'Paket Barang' },
        { value: 2, nama: 'Tidak Paket Barang' }
      ],
      optPenanggungJawab: [],
      optNamaBarang: [],
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        // dateFormat: 'd-m-Y H:i',
        onChange: function(selectedDates, dateStr, instance) {
          instance.close()
        }
      }
    }
  },
  watch: {
    kecamatans: {
      handler(newVal, oldVal) {
        let vm = this
        let wkwkwk = vm.model.kecamatan_id
        if (wkwkwk != null) {
          const kecam = wkwkwk.split(',')
          let sip = []
          kecam.forEach(function(id) {
            id = parseInt(id)
            let find = _.find(newVal, { id: id })

            // let obj = this.kecamatan_id.find((o) => o.id === parseInt(id))
            sip.push(find)
          })

          vm.model.kecamatan = sip
        }
      },
      immediate: true
    },
    image: function(n, o) {
      if (n) {
        this.imagePreview = n.inputURL
      }
    }
  },
  async created() {
    if (this.isNew) {
      this.imagePreview = '/images/placeholder-landscape.png'
    }
  },
  methods: {
    onSearchKecamatan(search, loading) {
      this.searchKecamatan(loading, search, this)
    },
    searchKecamatan: _.debounce((loading, search, vm) => {
      // let condition = (!vm.$app.user.is_super_admin && vm.$app.profil.skpd.is_ukpd==0)
      // let route = condition ? 'searchKecamatanDinas' : 'searchpendamping'
      // vm.pendampingLabel = condition ? 'Pendamping Dinas' : 'Pendamping'
      let wilayah = vm.$app.profil.skpd.nama.split(' ').pop()
      let kab = ''
      if (wilayah == 'PUSAT' || wilayah == 'JAKPUS') {
        kab = 3173
      } else if (wilayah == 'TIMUR' || wilayah == 'JAKTIM') {
        kab = 3172
      } else if (wilayah == 'BARAT' || wilayah == 'JAKBAR') {
        kab = 3174
      } else if (wilayah == 'SELATAN' || wilayah == 'JAKSEL') {
        kab = 3171
      } else if (wilayah == 'UTARA' || wilayah == 'JAKUT') {
        kab = 3175
      } else if (wilayah == 'SERIBU') {
        kab = 3101
      } else {
        kab = 0
      }

      let cari = search === true ? null : search
      vm.loadingKecamatan = true
      vm.$http
        .get(
          vm.$app.route(`admin.kecamatan.search_filter`, {
            kab: kab,
            search: cari
          })
        )
        .then(res => {
          var all = { id: 'all', nama: 'PILIH SEMUA KECAMATAN' }
          res.data.items.unshift(all)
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
    onSelect() {
      if (
        this.model.kecamatan[this.model.kecamatan.length - 1]['id'] == 'all'
      ) {
        this.model.kecamatan = _.filter(this.kecamatans, function(item) {
          return item.id != 'all'
        })
      }
    },
    async onProcess(result) {
      this.image = result
    },
    valueHasChanged(e) {
      this.onSearchBarang(null, true)
    },
    valueBarangHasChanged(e) {
      this.onSearchPenanggungJawab(null, true)
    },
    valuePjChange(e) {
      this.model.ponsel_pj = e.ponsel
    },
    async fetchData() {
      let vm = this
      vm.loading = true
      try {
        if (!vm.isNew) {
          let { data } = await vm.$http.get(
            vm.$app.route(`admin.pelatihan-wuib.show`, {
              record: vm.id
            })
          )
          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
        }
        await vm.onSearchJenisUsaha(null, true)
        await this.onSearchKecamatan(null, true)
        if (!vm.isNew) {
          await this.getJenisUsaha(this.model.jenis_usaha)
        }
      } catch (error) {
        vm.$app.error(error)
      }
      vm.loading = false
    },

    async onSubmit() {
      let valid = await this.$validator.validate()

      if (!valid) return false

      this.loading = true

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.pelatihan-wuib.store')
        : this.$app.route('admin.pelatihan-wuib.update', {
            wuib: this.id
          })

      let formData = this.$app.objectToFormData(this.model)
      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      if (this.image) {
        formData.append(
          'image_banner',
          this.image.output,
          this.image.output.name
        )
      }
      try {
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          // router.push({name: 'event_stakeholder', params: {id: data.data.slug_path}})
          router.go(-1)
        } else {
          router.go(-1)
        }
      } catch (e) {
        // Validation errors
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
    getJenisUsaha(data) {
      if (data) {
        this.$http
          .get(
            this.$app.route('admin.pelatihan-wuib.get-jenis-usaha', {
              search: data
            })
          )
          .then(res => {
            let optJenisUsaha = res.data.map(el => {
              return {
                id: el.id,
                nama: el.nama
              }
            })
            if (optJenisUsaha.length) {
              this.model.jenis_usaha = optJenisUsaha.pop()
            } else {
              // this.jenisPemasaranLain = true
              this.model.jenis_usaha = data
            }
          })
          .catch(error => {})
          .finally(() => {
            this.loadingJenisUsaha = false
          })
      }
    },
    // ================ This start for get pelatihan
    //
    onSearchJenisUsaha(search, loading) {
      this.searchJenisUsaha(loading, search, this)
    },
    searchJenisUsaha: _.debounce((loading, search, vm) => {
      let cari = search === true ? null : search
      vm.loadingJenisUsaha = true
      vm.$http
        .get(
          vm.$app.route('admin.pelatihan-wuib.get-jenis-usaha', {
            search: cari
          })
        )
        .then(result => {
          vm.optJenisUsaha = result.data
          return result.data
        })
        .catch(error => {})
        .finally(result => {
          vm.loadingJenisUsaha = false
        })
    }, 350),
    startSearchJeniUsaha() {
      this.onSearchJenisUsaha('', () => {})
    },
    onSearchBarang(search, loading) {
      this.searchBarang(loading, search, this)
    },
    searchBarang: _.debounce((loading, search, vm) => {
      // return false
      let cari = search === true ? null : search
      let jenis_barang = vm.model.jenis_barang.value
      // let jenis_barang = data.value

      vm.loadingBarangBantuan = true
      vm.$http
        .get(
          vm.$app.route('admin.pelatihan-wuib.get-bantuan-usaha', {
            search: cari,
            jenis: jenis_barang
          })
        )
        .then(result => {
          vm.optNamaBarang = result.data
          return result.data
        })
        .catch(error => {})
        .finally(result => {
          vm.loadingBarangBantuan = false
        })
    }, 350),
    startSearchBarang() {
      this.onSearchBarang('', () => {})
    },
    onSearchPenanggungJawab(search, loading) {
      this.searchPenanggungJawab(loading, search, this)
    },
    searchPenanggungJawab: _.debounce((loading, search, vm) => {
      let cari = search === true ? null : search
      let bantuan = vm.model.nama_barang.nama_penyelenggara

      vm.loadingPenanggungJawab = true
      vm.$http
        .get(
          vm.$app.route('admin.pelatihan-wuib.get-penanggung-jawab', {
            search: cari,
            bantuan_id: bantuan
          })
        )
        .then(result => {
          vm.optPenanggungJawab = result.data.items
          return result.data.items
        })
        .catch(error => {})
        .finally(result => {
          vm.loadingPenanggungJawab = false
        })
    }, 350),
    startSearchPenanggungJawab() {
      this.onSearchPenanggungJawab('', () => {})
    }
    //
    // ============== This end for get pelatihan
  }
}
</script>

<style>
.style-chooser .dropdown-toggle {
  border-radius: 0.2rem !important;
  line-height: 1.5 !important;
  border: 1px solid rgba(0, 40, 100, 0.12) !important;
}
.multiselect__clear {
  position: absolute;
  right: 41px;
  height: 40px;
  width: 40px;
  display: block;
  cursor: pointer;
  z-index: 2;
}
.multiselect__select:before {
  z-index: 1 !important;
}
.multiselect__clear:before,
.multiselect__clear:after {
  content: '';
  display: block;
  position: absolute;
  width: 3px;
  height: 16px;
  background: #aaa;
  top: 12px;
  right: 4px;
  z-index: 1 !important;
}
.multiselect__clear:before {
  transform: rotate(45deg);
}
.multiselect__clear:after {
  transform: rotate(-45deg);
}
.tags-input {
  max-width: 100% !important;
}
.tags-input .ti-input {
  border: 1px solid rgba(0, 40, 100, 0.12) !important;
  border-radius: 3px !important;
}
.hide-me {
  display: none;
}
.lainnya:hover {
  background: #41b883;
  outline: none;
  color: #fff;
}
</style>

<style lang="scss">
.multiselect {
  &.is-invalid {
    .multiselect__tags {
      border: 1px solid #cd201f;
    }
  }
}

.is-invalid {
  .custom-file-label {
    border: 1px solid #cd201f;
  }
  .ck {
    &.ck-editor {
      border: 1px solid #cd201f;
      border-radius: 3px;
    }
    &.ck-toolbar,
    &.ck-editor__editable_inline {
      border: none;
    }
  }
}

.ck {
  &.ck-toolbar {
    border-color: rgba(0, 40, 100, 0.12);
  }
  &.ck-editor__editable_inline {
    border-color: rgba(0, 40, 100, 0.12);
    border-top: none;
  }
  &.ck-editor__main > .ck-editor__editable:not(.ck-focused) {
    border-color: rgba(0, 40, 100, 0.12);
    border-top: none;
  }
  &.ck-editor__editable:not(.ck-editor__nested-editable).ck-focused {
    box-shadow: none;
    border-color: rgba(0, 40, 100, 0.12);
    border-top: none;
  }
}

@mixin option__desc {
  .option__desc {
    .option__small {
      margin-top: 0.1rem;
      font-size: 0.65rem;
      color: var(--secondary);
    }
  }
}
.multiselect__single {
  @include option__desc;
}
.multiselect__element {
  .multiselect__option {
    @include option__desc;
    &--highlight {
      .option__desc {
        .option__small {
          color: var(--white);
        }
      }
    }
  }
}
.wuib-form {
  .image-preview {
    border-radius: 0.35rem;
    margin: 0.7rem 0;
    width: 200px;
    height: auto;
    transition: ease-in-out 0.3s;
    img {
      border-radius: 0.35rem;
      width: 350px;
      height: auto;
      &.image-cover {
        object-fit: cover;
        object-position: right top;
      }
    }
  }
}
</style>
