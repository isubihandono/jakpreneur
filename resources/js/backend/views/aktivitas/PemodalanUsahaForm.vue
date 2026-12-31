<template>
  <div>
    <ve-loading
      :active="loading || pending"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">
              {{ isNew ? 'Tambah Pemodalan Usaha' : 'Edit Pemodalan Usaha' }}
            </h3>
            <b-form-group
              label="Periode"
              horizontal
              :label-cols="3"
              :feedback="feedback('periode')"
            >
              <div class="form-inline">
                <b-form-group label="Bulan">
                  <b-form-select
                    required
                    v-model="model.bulan"
                    :options="[1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]"
                  ></b-form-select>
                </b-form-group>
                <b-form-group label="Tahun">
                  <b-form-input
                    required
                    v-model="model.tahun"
                    v-mask="'####'"
                  ></b-form-input>
                </b-form-group>
              </div>
            </b-form-group>

            <b-form-group
              v-if="!referensiLain"
              label="Pemberi Kredit"
              label-for="referensi"
              :label-cols="3"
              :feedback="feedback('referensi')"
            >
              <v-multiselect
                v-model="model.referensi"
                :options="optReferensi"
                :multiple="false"
                :close-on-select="true"
                :clear-on-select="false"
                placeholder=""
                track-by="id"
                label="nama_komersil"
              >
                <template slot="loading">
                  <ve-loading
                    :active="loadingReferensi"
                    :is-full-screen="false"
                    spinner="spinner"
                    color="#f46a46"
                    size="35"
                  ></ve-loading>
                </template>
                <template slot="beforeList">
                  <li
                    class="multiselect__element lainnya"
                    @click.stop="selectOther"
                  >
                    <span
                      data-select="Press enter to select"
                      data-selected="Selected"
                      data-deselect="Press enter to remove"
                      class="multiselect__option"
                    >
                      <span><strong>Lainnya</strong></span>
                    </span>
                  </li>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
            </b-form-group>
            <b-form-group
              v-if="referensiLain"
              label="Pemberi Kredit"
              label-for="referensi"
              :label-cols="3"
            >
              <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
                <template slot="append">
                  <b-button variant="outline-danger" @click.stop="cancelOther">
                    <i class="fe fe-x"></i> Batal
                  </b-button>
                </template>
                <b-input
                  id="referensi"
                  name="referensi"
                  v-model="model.nama_komersil"
                  required
                  autocomplete="off"
                ></b-input>
              </b-input-group>
            </b-form-group>
            <!-- <b-form-group
      label="Pemberi Kredit"
      label-for="asal_modal"
      horizontal
      :label-cols="3"
      :feedback="feedback('asal_modal')"
      >
      <b-form-input
      id="asal_modal"
      name="asal_modal"
      required
      v-model="model.asal_modal"
      :state="state('asal_modal')"
      ></b-form-input>
    </b-form-group> -->
            <b-form-group
              label="Modal"
              label-for="nilai_modal"
              horizontal
              :label-cols="3"
              :feedback="feedback('nilai_modal')"
            >
              <vue-numeric
                class="form-control"
                currency="Rp"
                separator="."
                v-model="model.nilai_modal"
              ></vue-numeric>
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
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  v-if="typeof pesertaKelompokSasaran.slug_path !== 'undefined'"
                  :to="{
                    name: 'pemodalan_usaha_list',
                    params: { pks: pesertaKelompokSasaran.slug_path }
                  }"
                  exact
                  variant="info"
                >Daftar Pemodalan</b-button
                >
              </b-col>
              <b-col md>
                <b-button
                  variant="danger"
                  class="shadow float-center"
                  @click="back"
                >{{ $t('buttons.back') }}</b-button
                >
                <b-button
                  type="submit"
                  variant="success"
                  class="shadow float-center"
                  :disabled="pending"
                >{{ isNew ? 'Save' : 'Update' }}</b-button
                >
              </b-col>
              <b-col md> </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import form from '../../mixins/form'

export default {
  name: 'PemodalanUsahaForm',
  mixins: [form],
  props: {
    id: {
      type: String,
      default: null
    },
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
      modelName: 'pemodalan_usaha',
      resourceRoute: 'pemodalan-usaha',
      loadingReferensi: false,
      referensiLain: false,
      // listPath: '/pemodalan-usaha',
      optReferensi: [
        // { value: "", text: "-- Pilih referensi --" },
        // { value: "1", text: "SKPD" },
        // { value: "2", text: "Institusi Pendidikan" }
      ],
      referensi: [],
      model: {
        peserta_id: null,
        peserta_kelompok_sasaran_id: null,
        bulan: new Date().getMonth(),
        tahun: new Date().getFullYear(),
        nilai_modal: 0,
        keterangan: null,
        referensi_nama: null,
        referensi_id: null
      }
    }
  },

  methods: {
    async fetchData() {
      this.loading = true
      try {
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

        this.onSearchReferensi(true)
        if (!this.isNew) {
          this.getreferensi(this.model.referensi)
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    getreferensi(data) {
      if (data) {
        this.$http
          .get(
            this.$app.route('admin.pemodalan-usaha.search-referensi', {
              search: data
            })
          )
          .then(res => {
            let referensi = res.data.items.map(el => {
              return {
                id: el.id,
                nama_komersil: el.nama_komersil
              }
            })
            if (referensi.length) {
              this.model.referensi = referensi
            }
          })
          .catch(error => {})
          .finally(() => {
            this.loadingReferensi = false
          })
      }
    },
    async onSubmit() {
      this.loading = true
      ;(this.model.referensi_id = this.model.referensi.id),
        (this.model.referensi_nama = this.model.referensi.nama_komersil)
      // if(this.model.referensi.length == undefined){
      //   console.log('model kesini')
      // }
      // if(this.model.referensi.length == 1){
      //   console.log('1')
      //   this.model.referensi_id = this.model.referensi.id,
      //   this.model.referensi_modal = this.model.referensi.nama_komersil
      // }

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.pemodalan-usaha.store')
        : this.$app.route('admin.pemodalan-usaha.update', {
            [this.modelName]: this.id
          })
      let formData = this.$app.objectToFormData(this.model)

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty[data.status](data.message)
        router.go(-1)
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
    async selectOther() {
      this.model.nama_komersil = ''
      this.referensiLain = true
    },
    async cancelOther() {
      this.model.nama_komersil = ''
      this.referensiLain = false
    },
    onSearchReferensi(loading) {
      setTimeout(() => {
        this.Searchreferensi(loading, this)
      }, 500)
    },
    Searchreferensi: _.debounce((loading, vm) => {
      vm.loadingReferensi = true

      vm.$http
        .get(vm.$app.route('admin.pemodalan-usaha.search-referensi'))
        .then(res => {
          vm.optReferensi = res.data.items

          return res.data.items
        })
        .catch(error => {})
        .finally(() => {
          vm.loadingReferensi = false
        })
    }, 350),
    startSearchReferensi() {
      this.onSearchReferensi('', () => {})
    },
    async back() {
      let router = this.$router
      router.go(-1)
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
