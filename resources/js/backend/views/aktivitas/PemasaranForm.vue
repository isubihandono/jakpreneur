<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title font-weight-bold" slot="header">
              <i class="fe fe-edit"></i>
              {{ isNew ? 'Tambah Event Pemasaran' : 'Edit Event Pemasaran' }}
            </h3>

            <b-form-group
              label="Nama Event"
              label-for="nama"
              horizontal
              :label-cols="3"
              :feedback="feedback('nama')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="nama"
                    name="nama"
                    required
                    placeholder
                    v-model="model.nama"
                    :state="state('nama')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Lokasi Pemasaran"
              label-for="lokasi"
              horizontal
              :label-cols="3"
              :feedback="feedback('lokasi')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="lokasi"
                    name="lokasi"
                    required
                    placeholder
                    v-model="model.lokasi"
                    :state="state('lokasi')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group label="Tanggal Mulai" label-for="mulai" horizontal :label-cols="3">
              <b-row>
                <b-col sm="6">
                  <b-input class="hide-me" :required="!model.mulai"></b-input>
                  <b-input-group>
                    <p-datetimepicker
                      id="mulai"
                      name="mulai"
                      :required="true"
                      :config="configDate"
                      v-model="model.mulai"
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear @click.stop="clearMulai">
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group label="Tanggal Selesai" label-for="selesai" horizontal :label-cols="3">
              <b-row>
                <b-col sm="6">
                  <b-input class="hide-me" :required="!model.selesai"></b-input>
                  <b-input-group>
                    <p-datetimepicker
                      id="selesai"
                      name="selesai"
                      :required="true"
                      :config="configDate"
                      v-model="model.selesai"
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear @click.stop="clearSelesai">
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Penyelenggara"
              label-for="penyelenggara"
              horizontal
              :label-cols="3"
              :feedback="feedback('penyelenggara')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="penyelenggara"
                    name="penyelenggara"
                    placeholder
                    v-model="model.penyelenggara"
                    :state="state('penyelenggara')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Upload Foto Pemasaran"
              label-for="foto"
              horizontal
              description="Seluruh gambar maksimum total size 10MB."
              :label-cols="3"
              :feedback="feedback('foto')"
            >
              <b-row>
                <b-col md="12">
                  <b-card-group v-if="adaGambar" columns class="mb-3">
                    <b-card v-for="(img, key) in model.gambar" :key="key">
                      <img class="preview img-fluid" :src="img.image_url">
                      <p class="card-text">({{ img.file_size | formatSize }})</p>
                      <b-button @click.stop="deleteGambar(img)" variant="danger">
                        <i class="fe fe-trash"></i>
                      </b-button>
                    </b-card>
                  </b-card-group>
                </b-col>
                <b-col md="12">
                  <b-form-file
                    id="foto"
                    ref="foto"
                    accept="image/*"
                    multiple
                    :capture="true"
                    v-model="model.foto"
                    @change="getImagePreviews('foto')"
                  ></b-form-file>
                </b-col>
                <b-col md="12">
                  <b-card-group v-if="adaFotoEvent" columns class="mb-3">
                    <b-card no-body v-for="(file, key) in model.foto" :key="key">
                      <img class="preview img-fluid" :ref="'foto'+parseInt( key )">
                      <p class="card-text">({{ file.size | formatSize }})</p>
                      <b-button @click.stop="removeGambar(file)" variant="danger">
                        <i class="fe fe-trash"></i>
                      </b-button>
                    </b-card>
                  </b-card-group>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group label="Keterangan" label-for="keterangan" horizontal :label-cols="3">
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
                <b-button @click.stop="$router.go(-1)" exact variant="danger" class="float-right" size="sm">Cancel</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                >Save</b-button>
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
import moment from 'moment'

export default {
  name: 'PemasaranForm',
  mixins: [form],
  props: {
    pks: {
      type: String,
      default: null
    }
  },
  data() {
    return {
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        dateFormat: 'd-m-Y H:i',
        // commented by kikin 20190516 karena ketika ubah data tglnya jadi kosong
        // minDate: 'today'
      },
      loading: false,
      pesertaKelompokSasaran: {},
      modelName: 'pemasaran_usaha',
      resourceRoute: 'pemasaran-usaha',
      // listPath: '/katalog-usaha',
      model: {
        id: null,
        peserta_id: null,
        peserta_kelompok_sasaran_id: null,
        foto: [],
        nama: null,
        lokasi: null,
        penyelenggara: null,
        mulai: null,
        selesai: null,
        keterangan: null,
        gambar: []
      }
    }
  },
  computed: {
    adaGambar() {
      return this.model.gambar.length > 0
    },

    adaFotoEvent() {
      return this.model.foto.length > 0
    }
  },
  watch: {
    'model.selesai': function(n, o) {
      if (this.pending || this.loading) return
      if (
        moment(n, 'DD-MM-YYYY HH:mm').isBefore(
          moment(this.model.mulai, 'DD-MM-YYYY HH:mm')
        )
      ) {
        this.setSelesai(o)
        this.$app.alert.warning(
          'Tanggal Selesai Pelatihan Harus Lebih Akhir dari Tanggal Mulai!'
        )
      }
    },
    'model.mulai': function(n, o) {
      if (this.pending || this.loading) return
      if (this.isEmptyObject(this.model.selesai)) {
        this.setSelesai(n)
        return
      }
      if (
        moment(n, 'DD-MM-YYYY HH:mm').isAfter(
          moment(this.model.selesai, 'DD-MM-YYYY HH:mm')
        )
      ) {
        this.setMulai(o)
        this.$app.alert.warning(
          'Tanggal Mulai Pelatihan Harus Lebih Awal dari Tanggal Selesai!'
        )
      }
    },
    'model.foto': function(vNew, vOld) {
      if (!this.okUpload(vNew)) {
        this.$refs.foto.reset()
        this.$app.swal(
          'File upload maksimal 2 gambar dengan total size maksimum 10MB!'
        )
        return false
      }
      // this.model.foto = vNew
      this.getImagePreviews('foto')
    }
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

    this.loading = false
  },
  methods: {
    onModelChanged() {
      this.pending = true
      let mulai = this.model.mulai
      let selesai = this.model.selesai
      if (mulai !== null) {
        this.model.mulai = moment(mulai, 'DD MMM YYYY HH:mm').format('DD-MM-YYYY HH:mm')
      }
      if (selesai !== null) {
        this.model.selesai = moment(selesai, 'DD MMM YYYY HH:mm').format('DD-MM-YYYY HH:mm')
      }
      this.pending = false
    },
    removeGambar(gambar) {
      this.model.foto = this.model.foto.filter(file => {
        return file !== gambar
      })
      if (this.model.foto.length == 0) this.$refs.foto.reset()
    },
    okUpload(foto) {
      // if (foto.length > 2) return false
      //hitung total size gambar baru
      let total_size = foto.reduce(function(accumulator, gambar) {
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
          Iterate over all of the foto and generate an image preview for each one.
        */
      let vm = this
      // let images = document.getElementById('foto').files
      // for (let i = 0; i < images.length; i++) {
      //   this.foto.push(images[i])
      // }
      if (ref == 'foto') {
        this.model.foto.forEach((file, index) => {
          let reader = new FileReader()
          reader.readAsDataURL(file)
          reader.onload = () => {
            vm.$refs[ref + parseInt(index)][0].src = reader.result
          }
        })
      }
    },
    deleteGambar(img) {
      this.model.gambar = this.model.gambar.filter(function(g) {
        return g !== img
      })
    },
    setSelesai(tgl) {
      let vm = this
      this.$nextTick(() => {
        //using nextTick is necessary because new data was set then we revert back to old one
        vm.model.selesai = tgl
      })
    },
    setMulai(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.mulai = tgl
      })
    },
    clearMulai() {
      let vm = this
      this.$nextTick(() => {
        vm.model.mulai = null
      })
    },
    clearSelesai() {
      let vm = this
      this.$nextTick(() => {
        vm.model.selesai = null
      })
    }
  }
}
</script>

<style>
.preview {
  /* max-width: 100%; */
  z-index: 9999;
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
