<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title font-weight-bold" slot="header">
              <i class="fe fe-edit"></i>
              {{ isNew ? 'Tambah Katalog Produk' : 'Edit Katalog Produk' }}
            </h3>

            <b-form-group
              label="Nama Produk"
              label-for="nama_produk"
              :label-cols="3"
              :feedback="feedback('nama_produk')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="nama_produk"
                    name="nama_produk"
                    required
                    placeholder
                    v-model="model.nama_produk"
                    :state="state('nama_produk')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group :label-cols="3">
              <template slot="label">Alamat Usaha:</template>
              <b-row>
                <b-col lg="3" md="6" sm="12" class="mb-4">
                  <b-input class="d-none" :required="!model.provinsi"></b-input>
                  <v-select2
                    id="provinsi"
                    label="nama"
                    required
                    v-model="model.provinsi"
                    :options="dataProvinsi"
                    @search="onSearchProvinsi"
                    @search:focus="startSearchProvinsi"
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
                </b-col>
                <b-col lg="3" md="6" sm="12" class="mb-4">
                  <b-input class="d-none" :required="!model.kabupaten"></b-input>
                  <v-select2
                    id="kabupaten"
                    label="nama"
                    required
                    v-model="model.kabupaten"
                    :options="dataKabupaten"
                    @search="onSearchKabupaten"
                    @search:focus="startSearchKabupaten"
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
                </b-col>
                <b-col lg="3" md="6" sm="12" class="mb-4">
                  <b-input class="d-none" :required="!model.kecamatan"></b-input>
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
                </b-col>
                <b-col lg="3" md="6" sm="12" class="mb-4">
                  <b-input class="d-none" :required="!model.kelurahan"></b-input>
                  <v-select2
                    id="kelurahan"
                    label="nama"
                    required
                    v-model="model.kelurahan"
                    :options="dataKelurahan"
                    @search="onSearchKelurahan"
                    @search:focus="startSearchKelurahan"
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
                </b-col>
              </b-row>
              <b-form-input
                required
                v-model="model.alamat"
                placeholder="Alamat Tempat Usaha"
                :state="state('alamat')"
              ></b-form-input>
            </b-form-group>
            <!-- <b-form-group
              label="Alamat Tempat Usaha"
              label-for="alamat"
              description="Jalan / Nomor / RT / RW"
              :label-cols="3"
              :feedback="feedback('alamat')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="alamat"
                    name="alamat"
                    required
                    placeholder
                    v-model="model.alamat"
                    :state="state('alamat')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group> -->
            <b-form-group
              label="Website"
              label-for="website"
              :label-cols="3"
              :feedback="feedback('website')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="website"
                    name="website"
                    placeholder
                    v-model="model.website"
                    :state="state('website')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Telepon"
              label-for="telp"
              :label-cols="3"
              :feedback="feedback('telp')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="telp"
                    name="telp"
                    placeholder
                    v-model="model.telp"
                    :state="state('telp')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Harga"
              label-for="harga_min"
              :label-cols="3"
              :feedback="feedback('harga_min')"
            >
              <b-row>
                <b-col md="4">
                  <vue-numeric
                    class="form-control"
                    currency="Rp"
                    separator="."
                    v-model="model.harga_min"
                  ></vue-numeric>
                </b-col>
              </b-row>
            </b-form-group>
            <!-- <b-form-group
              label="Harga Maximum"
              label-for="harga_max"
              :label-cols="3"
              :feedback="feedback('harga_max')"
            >
              <b-row>
                <b-col md="4">
                  <vue-numeric
                    class="form-control"
                    currency="Rp"
                    separator="."
                    v-model="model.harga_max"
                  ></vue-numeric>
                </b-col>
              </b-row>
            </b-form-group> -->
            <b-form-group
              label="Gambar Produk"
              label-for="gambar_produk"
              description="Seluruh gambar maksimum total size 10MB."
              :label-cols="3"
              :feedback="feedback('gambar_produk')"
            >
              <b-row>
                <b-col md="12">
                  <b-card-group v-if="adaGambar" columns class="mb-3">
                    <b-card v-for="(img, key) in model.gambar" :key="key">
                      <img class="preview img-fluid" :src="img.image_url" />
                      <p class="card-text">({{ img.file_size | formatSize }})</p>
                      <b-button @click.stop="deleteGambar(img)" variant="danger">
                        <i class="fe fe-trash"></i>
                      </b-button>
                    </b-card>
                  </b-card-group>
                </b-col>
                <b-col md="12">
                  <b-form-file
                    id="gambar_produk"
                    ref="gambar_produk"
                    accept="image/*"
                    multiple
                    :capture="true"
                    v-model="model.gambar_produk"
                    @change="getImagePreviews('produk')"
                  ></b-form-file>
                </b-col>
                <b-col md="10">
                  <b-card-group v-if="adaGambarProduk" columns class="mb-3">
                    <b-card v-for="(file, key) in model.gambar_produk" :key="key">
                      <img class="preview img-fluid" :ref="'produk'+parseInt( key )" />
                      <p class="card-text">({{ file.size | formatSize }})</p>
                      <b-button @click.stop="removeGambar(file)" variant="danger">
                        <i class="fe fe-trash"></i>
                      </b-button>
                    </b-card>
                  </b-card-group>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Kartu Nama"
              label-for="kartu_nama"
              description="Maksimum ukuran file 5MB."
              :label-cols="3"
              :feedback="feedback('kartu_nama')"
            >
              <b-row>
                <b-col md="12">
                  <b-card v-if="adaGambarKartu">
                    <img class="preview img-fluid" :src="model.kartu.image_url" />
                    <p class="card-text">({{ model.kartu.file_size | formatSize }})</p>
                    <b-button @click.stop="deleteKartu()" variant="danger">
                      <i class="fe fe-trash"></i>
                    </b-button>
                  </b-card>
                </b-col>
                <b-col md="12">
                  <b-form-file
                    v-if="!adaGambarKartu"
                    id="kartu_nama"
                    ref="kartu_nama"
                    accept="image/*"
                    v-model="model.kartu_nama"
                  ></b-form-file>
                </b-col>
                <b-col md="12">
                  <b-card v-if="model.kartu_nama != null">
                    <img class="preview img-fluid" :ref="'kartu'" />
                    <p class="card-text">({{ model.kartu_nama.size | formatSize }})</p>
                    <b-button @click.stop="removeKartu()" variant="danger">
                      <i class="fe fe-trash"></i>
                    </b-button>
                  </b-card>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group label="Keterangan" label-for="keterangan" :label-cols="3">
              <b-form-textarea
                id="keterangan"
                name="keterangan"
                v-model="model.keterangan"
                :state="state('keterangan')"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>

            <b-row slot="footer">
              <b-col md>
                <b-button @click.stop="$router.go(-1)" exact variant="danger" class="float-right" size="sm">Batal</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                >Simpan</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import form from '../../mixins/form'
import _ from 'lodash'

export default {
  name: 'KatalogUsahaForm',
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
      loading: false,
      pesertaKelompokSasaran: {},
      modelName: 'katalog_usaha',
      resourceRoute: 'katalog-usaha',
      // listPath: '/katalog-usaha',
      selectProvinsiLoading: false,
      selectKabupatenLoading: false,
      selectKecamatanLoading: false,
      selectKelurahanLoading: false,
      dataProvinsi: [],
      dataKabupaten: [],
      dataKecamatan: [],
      dataKelurahan: [],
      model: {
        id: null,
        peserta_id: null,
        peserta_kelompok_sasaran_id: null,
        gambar_produk: [],
        kartu_nama: null,
        nama_produk: null,
        alamat: null,
        telp: null,
        website: null,
        harga_min: 0,
        // harga_max: 0,
        keterangan: null,
        gambar: [],
        kartu: null,
        kelurahan: null,
        kabupaten: null,
        kecamatan: null,
        provinsi: null,
      }
    }
  },
  computed: {
    adaGambar() {
      return this.model.gambar.length > 0
    },
    adaGambarProduk() {
      return this.model.gambar_produk.length > 0
    },
    adaGambarKartu() {
      if(_.isArray(this.model.kartu)){
        return this.model.kartu.length > 0
      }
      else {
        return this.model.kartu
      }
    }
  },
  watch: {
    'model.gambar_produk': function(vNew, vOld) {
      if (!this.okUpload(vNew)) {
        this.$refs.gambar_produk.reset()
        this.$app.swal('File gambar produk total size maksimum 10MB!')
        return false
      }
      // this.model.gambar_produk = vNew
      this.getImagePreviews('produk')
    },
    'model.kartu_nama': function(vNew, vOld) {
      if (vNew.size > 1024 * 1024 * 5) {
        this.$refs.kartu_nama.reset()
        this.$app.swal('File gambar maksimum 5MB!')
        return false
      }

      this.getImagePreviews('kartu')
    },
    'model.provinsi': function() {
      if(!this.model.provinsi) {
        this.model.kabupaten = null
      }
    },
    'model.kabupaten': function() {
      if(!this.model.kabupaten) {
        this.model.kecamatan = null
      }
    },
    'model.kecamatan': function() {
      if(!this.model.kecamatan) {
        this.model.kelurahan = null
      }
    },
  },
  async created() {
    this.loading = true

    try {
      await this.fetchData()
      if (this.isNew) {
        let { data } = await this.$http.get(
          this.$app.route('admin.peserta-profil.peserta_kelompok_sasaran', {
            kelompok_sasaran: this.pks
          })
        )
        this.pesertaKelompokSasaran = data
        this.model.peserta_id = this.pesertaKelompokSasaran.peserta_id
        this.model.peserta_kelompok_sasaran_id = this.pesertaKelompokSasaran.id
      } else {
        this.pesertaKelompokSasaran = this.model.peserta_kelompok_sasaran
      }
    } catch (error) {
      this.loading = false
      this.$app.error(error)
    }

    if (this.$app.profil.ktp_jakarta) {
      this.$set(this.model, 'provinsi',  {id: '31', nama: 'DKI JAKARTA'})
    } else {
      this.$set(this.model, 'provinsi',  {id: '32', nama: 'JAWA BARAT'})
    }

    this.loading = false
  },
  methods: {
    removeGambar(gambar) {
      this.model.gambar_produk = this.model.gambar_produk.filter(file => {
        return file !== gambar
      })
      if (this.model.gambar_produk.length == 0) this.$refs.gambar_produk.reset()
    },
    removeKartu() {
      this.model.kartu_nama = null
      this.$refs.kartu_nama.reset()
    },
    okUpload(gambar_produk) {
      // if (gambar_produk.length > 2) return false
      //hitung total size gambar baru
      let total_size = gambar_produk.reduce(function(accumulator, gambar) {
        return accumulator + gambar.size
      }, 0)

      //hitung total size gambar yg sudah disimpan
      let total_saved = 0
      if (this.model.gambar !== null && this.model.gambar.length > 0) {
        total_saved = this.model.gambar.reduce(function(accumulator, gambar) {
          return accumulator + gambar.size
        }, 0)
      }

      //jika total_size > 10MB then false
      if (total_size + total_saved > 1024 * 1024 * 10) return false
      return true
    },
    /*
        Gets the preview image for the file.
      */
    getImagePreviews(ref) {
      /*
          Iterate over all of the gambar_produk and generate an image preview for each one.
        */
      let vm = this
      // let images = document.getElementById('gambar_produk').files
      // for (let i = 0; i < images.length; i++) {
      //   this.gambar_produk.push(images[i])
      // }
      if (ref == 'produk') {
        this.model.gambar_produk.forEach((file, index) => {
          let reader = new FileReader()
          reader.readAsDataURL(file)
          reader.onload = () => {
            vm.$refs[ref + parseInt(index)][0].src = reader.result
          }
        })
      }
      if (ref == 'kartu') {
        let reader = new FileReader()
        reader.readAsDataURL(this.model.kartu_nama)
        reader.onload = () => {
          vm.$refs[ref].src = reader.result
        }
      }
    },
    deleteGambar(img) {
      this.model.gambar = this.model.gambar.filter(function(g) {
        return g !== img
      })
    },
    deleteKartu() {
      this.model.kartu = null
    },
    onSearchProvinsi(search, loading) {
      loading(true)
      this.searchProvinsi(loading, search, this)
    },
    searchProvinsi: _.debounce((loading, search, vm) => {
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
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.selectProvinsiLoading = false
        })
    }, 850),
    startSearchProvinsi() {
      this.onSearchProvinsi('', () => {})
    },
    onSearchKabupaten(search, loading) {
      loading(true)
      this.searchKabupaten(loading, search, this)
    },
    searchKabupaten: _.debounce((loading, search, vm) => {
      let prov = vm.model.provinsi !== null ? vm.model.provinsi.id : null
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
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.selectKabupatenLoading = false
        })
    }, 850),
    startSearchKabupaten() {
      this.onSearchKabupaten('', () => {})
    },
    onSearchKecamatan(search, loading) {
      loading(true)
      this.searchKecamatan(loading, search, this)
    },
    searchKecamatan: _.debounce((loading, search, vm) => {
      let kab = vm.model.kabupaten !== null ? vm.model.kabupaten.id : null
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
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.selectKecamatanLoading = false
        })
    }, 850),
    startSearchKecamatan() {
      this.onSearchKecamatan('', () => {})
    },
    onSearchKelurahan(search, loading) {
      loading(true)
      this.searchKelurahan(loading, search, this)
    },
    searchKelurahan: _.debounce((loading, search, vm) => {
      let kec = vm.model.kecamatan !== null ? vm.model.kecamatan.id : null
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
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.selectKelurahanLoading = false
        })
    }, 850),
    startSearchKelurahan() {
      this.onSearchKelurahan('', () => {})
    },
  }
}
</script>

<style>
.preview {
  /* max-width: 30rem; */
  z-index: 9999;
}
</style>
