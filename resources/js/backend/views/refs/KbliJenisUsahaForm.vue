<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-card id="kategori-form">
      <h3 class="card-title font-weight-bold" slot="header">
        <i class="fe fe-edit"></i>
        {{ isNew ? 'Tambah KBLI Jenis Usaha' : 'Edit KBLI Jenis Usaha' }}
      </h3>
      <form class="p-4" action="#" method="post" @submit.prevent="store">
        <b-row>
          <b-col cols="6">
            <b-form-group
              label="Kode Kategori (A-Z)"
              label-for="kode_kategori"
              :feedback="feedback('kode_kategori')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-select
                    id="kode_kategori"
                    v-model="model.kode_kategori"
                    :options="kategoriOptions"
                    :state="state('kode_kategori')"
                  ></b-form-select>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Kode KBLI"
              label-for="kode_kbli"
              :feedback="feedback('kode_kbli')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-input
                    type="number"
                    maxlength="8"
                    id="kode_kbli"
                    name="kode_kbli"
                    required
                    placeholder=""
                    v-model="model.kode_kbli"
                    :state="state('kode_kbli')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <!-- text area -->
            <b-form-group
              label="Jenis Usaha"
              label-for="jenis_usaha"
              :feedback="feedback('jenis_usaha')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-textarea
                    id="jenis_usaha"
                    name="jenis_usaha"
                    required
                    placeholder=""
                    v-model="model.jenis_usaha"
                    :state="state('jenis_usaha')"
                  ></b-form-textarea>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Perizinan Usaha"
              label-for="perizinan_usaha"
              :feedback="feedback('perizinan_usaha')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-select
                    id="perizinan_usaha"
                    v-model="model.perizinan_usaha"
                    :options="perizinanUsahaOptions"
                    :state="state('perizinan_usaha')"
                  ></b-form-select>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Keterangan"
              label-for="keterangan"
              :feedback="feedback('keterangan')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-textarea
                    id="keterangan"
                    name="keterangan"
                    required
                    placeholder=""
                    v-model="model.keterangan"
                    :state="state('keterangan')"
                  ></b-form-textarea>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Persyaratan"
              label-for="persyaratan"
              :feedback="feedback('persyaratan')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-textarea
                    id="persyaratan"
                    name="persyaratan"
                    required
                    placeholder=""
                    v-model="model.persyaratan"
                    :state="state('persyaratan')"
                  ></b-form-textarea>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Order / Urutan"
              label-for="order"
              :feedback="feedback('order')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-input
                    id="order"
                    type="number"
                    min="1"
                    name="order"
                    required
                    placeholder=""
                    v-model="model.order"
                    :state="state('order')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
          </b-col>
          <!-- end col -->

          <b-col cols="6">
            <b-form-group
              label="Kategori"
              label-for="kategori"
              :feedback="feedback('kategori')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-input
                    id="kategori"
                    name="kategori"
                    required
                    placeholder=""
                    v-model="model.kategori"
                    :state="state('kategori')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <!-- select tingkat resiko -->
            <b-form-group
              label="Tingkat Resiko"
              label-for="tingkat_resiko"
              :feedback="feedback('tingkat_resiko')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-select
                    id="tingkat_resiko"
                    v-model="model.tingkat_resiko"
                    :options="tingkatResikoOptions"
                    :state="state('tingkat_resiko')"
                  ></b-form-select>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Rincian"
              label-for="rincian"
              :feedback="feedback('rincian')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-textarea
                    id="rincian"
                    name="rincian"
                    required
                    placeholder=""
                    v-model="model.rincian"
                    :state="state('rincian')"
                  ></b-form-textarea>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Kewenangan"
              label-for="kewenangan"
              :feedback="feedback('kewenangan')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-textarea
                    id="kewenangan"
                    name="kewenangan"
                    required
                    placeholder=""
                    v-model="model.kewenangan"
                    :state="state('kewenangan')"
                  ></b-form-textarea>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Kewajiban"
              label-for="kewajiban"
              :feedback="feedback('kewajiban')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-textarea
                    id="kewajiban"
                    name="kewajiban"
                    required
                    placeholder=""
                    v-model="model.kewajiban"
                    :state="state('kewajiban')"
                  ></b-form-textarea>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Masa Berlaku"
              label-for="masa_berlaku"
              :feedback="feedback('masa_berlaku')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-textarea
                    id="masa_berlaku"
                    name="masa_berlaku"
                    required
                    placeholder=""
                    v-model="model.masa_berlaku"
                    :state="state('masa_berlaku')"
                  ></b-form-textarea>
                </b-col>
              </b-row>
            </b-form-group>
          </b-col>
          <!-- end col -->
        </b-row>
        <hr />
        <b-row>
          <h3 class="text-header fw-bold">Pilih Beberapa SKPD Pengampu</h3>
          <!-- select SKPD -->
          <b-col cols="12">
            <b-form-group
              label=""
              label-for="skpd"
              :feedback="feedback('skpd')"
            >
              <b-row>
                <b-col md="10">
                  <!-- Multiple Select -->
                  <b-form-select
                    id="skpd"
                    v-model="model.skpd"
                    :options="skpds"
                    multiple
                    :state="state('skpd')"
                  >
                  </b-form-select>
                </b-col>
              </b-row>
            </b-form-group>

            <!-- Show Selected -->
            <b-col cols="8" v-if="model.skpd.length > 0">
              <div class="alert alert-info p-2">
                <ol>
                  <li v-for="row in model.skpd" :key="row.id">
                    {{ getValueSelect(row) }}
                  </li>
                </ol>
              </div>
            </b-col>
          </b-col>
        </b-row>

        <b-row slot="footer">
          <b-col class="text-right">
            <b-button
              :to="{ name: 'kbli-jenisusaha-list' }"
              exact
              variant="danger"
              size="md"
              class="mr-2"
            >
              Batal
            </b-button>
            <b-button
              type="submit"
              variant="success"
              size="md"
              :disabled="pending"
              v-if="isNew || this.$app.user.can('Manage Referensi')"
            >
              Simpan
            </b-button>
          </b-col>
        </b-row>
      </form>
    </b-card>
  </div>
</template>

<script>
// import table from '../mixins/table'
import axios from 'axios'
import form from '../../mixins/form'
import _ from 'lodash'
export default {
  name: 'KbliJenisUsahaForm',
  mixins: [form],
  data() {
    return {
      perizinanUsahaOptions: [
        { value: 'Sertifikat Standar', text: 'Sertifikat Standar' },
        { value: 'Izin', text: 'Izin' },
        { value: 'NIB', text: 'NIB' },
      ],
      tingkatResikoOptions: [
        { value: 'Rendah', text: 'Rendah' },
        { value: 'Menengah Rendah', text: 'Menengah Rendah' },
        { value: 'Tinggi', text: 'Tinggi' },
        { value: 'Sangat Tinggi', text: 'Sangat Tinggi' },
      ],
      kategoriOptions: [
        { value: 'A', text: 'A' },
        { value: 'B', text: 'B' },
        { value: 'C', text: 'C' },
        { value: 'D', text: 'D' },
        { value: 'E', text: 'E' },
        { value: 'F', text: 'F' },
        { value: 'G', text: 'G' },
        { value: 'H', text: 'H' },
        { value: 'I', text: 'I' },
        { value: 'J', text: 'J' },
        { value: 'K', text: 'K' },
        { value: 'L', text: 'L' },
        { value: 'M', text: 'M' },
        { value: 'N', text: 'N' },
        { value: 'O', text: 'O' },
        { value: 'P', text: 'P' },
        { value: 'Q', text: 'Q' },
        { value: 'R', text: 'R' },
        { value: 'S', text: 'S' },
        { value: 'T', text: 'T' },
        { value: 'U', text: 'U' },
        { value: 'V', text: 'V' },
        { value: 'W', text: 'W' },
        { value: 'X', text: 'X' },
        { value: 'Y', text: 'Y' },
        { value: 'Z', text: 'Z' },
      ],
      modelName: 'kbli-jenisusaha-list',
      resourceRoute: 'kblijenisusaha',
      listPath: '/kbli-jenisusaha-list',
      stickyHeader: true,
      styleObject: {
        color: 'black',
        fontSize: '16px',
      },
      loading: false,
      // theErrors:[],
      jenisusahas: [],
      kblis: [],
      skpds: [],
      model: {
        kode_kategori : null,
        kode_kbli : null,
        jenis_usaha : null,
        perizinan_usaha : null,
        keterangan : null,
        persyaratan : null,
        kategori : null,
        tingkat_resiko : null,
        rincian : null,
        kewenangan : null,
        kewajiban : null,
        masa_berlaku : null,
        order : null,
        skpd : [],
      },
    }
  },

  computed: {},

  mounted() {
    // this.getJenisUsaha()
    this.getSkpd()
  },
  methods: {
    getValueSelect(id) {
      const skpd = this.skpds.find((skpd) => skpd.value === id)
      return skpd.text
    },
    async getJenisUsaha() {
      let response = await axios.get(
        '/api/kblijenisusahas/get-jenis-usaha-kbli'
      )
      if (response.status) {
        this.jenisusahas = response.data.data
      }
    },
    async getSkpd() {
      let response = await axios.get('/api/skpds/index')
      if (response.status === 200) {
        //mapping data
        response.data.data.map((skpd) => {
          this.skpds.push({
            value: skpd.id,
            text: skpd.nama,
          })
        })
      }
    },

    async store() {
      this.pending = true
      let router = this.$router
      let action = this.isNew
        ? this.$app.route(`admin.${this.resourceRoute}.store`)
        : this.$app.route(`admin.${this.resourceRoute}.update`, {
            [this.modelName]: this.id,
          })

      let frm = new FormData()
      if (!this.isNew) {
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false
        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
        }
      } catch (e) {
        this.pending = false

        if (!e.response) {
          this.$app.error(e)
          return
        }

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

        let { data } = e.response
        if (typeof data.message !== 'undefined') {
          this.$app.error(data.message)
        }
      }
    },

    async store_old() {
      this.loading = true
      let response = await axios.post(
        '/backend/kblijenisusaha/store',
        this.model
      )
      if (response.status === 200) {
        //notif alert
        this.$toasted.success(response.data.message, {
          position: 'top-center',
          duration: 3000,
        })
        return;
      }
      this.loading = false
      this.$router.push('/kbli-jenisusaha-list')
    },
  },
}
</script>
