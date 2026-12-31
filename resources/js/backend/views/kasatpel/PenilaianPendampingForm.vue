<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row>
        <b-col xl="12">
          <b-card v-if="!isEmptyObject(modelHistori.pendamping)">
            <h3 class="card-title" slot="header">Penilaian Pendamping</h3>
            <b-row>
              <b-col sm="12" md="6" lg="4" class="border">
                <b-img :src="modelHistori.pendamping.photo" rounded fluid-grow></b-img>
                <h3 class="text-info text-center m-2">{{ modelHistori.pendamping.nama }}</h3>
              </b-col>
              <b-col sm="12" md="6" lg="8">
                <b-form-group label="IDPHL" :label-cols="3">
                  <p class="border rounded p-2">{{ modelHistori.pendamping.idphl }}</p>
                </b-form-group>
                <b-form-group label="Email" :label-cols="3">
                  <p class="border rounded p-2">{{ modelHistori.pendamping.email }}</p>
                </b-form-group>
                <b-form-group label="Ponsel" :label-cols="3">
                  <p class="border rounded p-2">{{ modelHistori.pendamping.ponsel }}</p>
                </b-form-group>
                <b-form-group label="SKPD" :label-cols="3">
                  <p class="border rounded p-2">{{ modelHistori.nama_skpd }}</p>
                </b-form-group>
                <b-form-group label="Periode Kontrak" :label-cols="3">
                  <p
                    class="form-control"
                  >{{ modelHistori.tgl_mulai }} s/d {{ modelHistori.tgl_selesai }}</p>
                </b-form-group>
              </b-col>
            </b-row>
            <!-- <b-form-group label="Nama" :label-cols="3">
              <p class="border rounded p-2">{{ modelHistori.pendamping.nama }}</p>
            </b-form-group>
            <b-form-group label="IDPHL/NIK" horizontal :label-cols="3">
              <p
                class="form-control"
              >{{ modelHistori.pendamping.idphl }}/{{ modelHistori.pendamping.nik }}</p>
            </b-form-group>-->
            <!-- <b-form-group label="Email" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ modelHistori.pendamping.email }}</p>
            </b-form-group>
            <b-form-group label="Ponsel" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ modelHistori.pendamping.ponsel }}</p>
            </b-form-group>-->
            <!-- <b-form-group label="SKPD" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ modelHistori.nama_skpd }}</p>
            </b-form-group>
            <b-form-group label="Periode Kontrak" horizontal :label-cols="3">
              <p
                class="form-control"
              >{{ modelHistori.tgl_mulai }} s/d {{ modelHistori.tgl_selesai }}</p>
            </b-form-group>-->
            <!-- <b-form-group label="Kasatpel" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ modelHistori.nama_kasatpel }}</p>
            </b-form-group>-->
            <b-row class="my-3">
              <b-col>
                <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <b-table
                  ref="datatable"
                  striped
                  bordered
                  show-empty
                  responsive
                  :empty-text="$t('labels.datatables.no_results')"
                  :empty-filtered-text="$t('labels.datatables.no_matched_results')"
                  :fields="fields"
                  :items="penilaian"
                >
                  <!-- <template slot="HEAD_penilaian" slot-scope="data">
                    <p class="text-dark text-center">{{ data.label.toUpperCase() }}</p>
                    <b-button
                      size="sm"
                      v-for="item in pilihanTitle"
                      :key="item.index"
                      variant="light"
                    >
                      {{ item.text }}
                      <b-badge variant="info">{{ item.value }}</b-badge>
                    </b-button>
                  </template> -->
                  <template slot="nomor" slot-scope="row">
                    <span>{{ row.index + 1 }}.</span>
                  </template>
                  <template slot="pertanyaan" slot-scope="row">
                    <span v-text="row.value"></span>
                  </template>
                  <template slot="penilaian" slot-scope="row">
                    <b-form-radio-group
                      :id="'opt-'+row.item.pertanyaan_id"
                      v-model="row.item.nilai"
                      :options="pilihanValue"
                      :name="'optNilai'+row.item.pertanyaan_id+'[]'"
                    ></b-form-radio-group>
                  </template>
                </b-table>
              </b-col>
              <b-col lg="12" md="12" sm="12">
                <b-form-group
                  label="Catatan"
                  label-for="catatan"
                >
                  <b-form-textarea
                    id="catatan"
                    class="no-scroll-y"
                    name="catatan"
                    rows="3"
                    max-rows="8"
                    required
                    v-model="model.catatan"
                  ></b-form-textarea>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="loading"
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
import _ from 'lodash'

export default {
  name: 'PenilaianPendampingForm',
  props: ['id'], //pendamping histori slug_path
  data() {
    return {
      validation: {},
      loading: false,
      modelHistori: {}, //pendamping histori
      penilaian: [], //daftar pertanyaan
      // pilihanTitle: [
      //   { text: 'Sangat Baik', value: '5' },
      //   { text: 'Baik', value: '4' },
      //   { text: 'Cukup', value: '3' },
      //   { text: 'Kurang', value: '2' },
      //   { text: 'Sangat Kurang', value: '1' }
      // ],
      // pilihanValue: [
      //   { text: '5', value: '5' },
      //   { text: '4', value: '4' },
      //   { text: '3', value: '3' },
      //   { text: '2', value: '2' },
      //   { text: '1', value: '1' }
      // ],
      pilihanValue: [
        { text: 'Baik (80-100)', value: '3' },
        { text: 'Cukup Baik (60-79)', value: '2' },
        { text: 'Kurang Baik (10-59)', value: '1' }
      ],
      fields: [
        { key: 'nomor', label: 'No', class: 'text-right' },
        {
          key: 'pertanyaan',
          label: 'Unsur Penilaian',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'penilaian',
          label: 'Penilaian',
          class: 'nowrap',
          sortable: true
        }
      ],
      model: {
        catatan: ''
      }
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true

      // try {
      let { data } = await this.$http.get(
        this.$app.route('admin.pendamping-histori.show', {
          record: this.id
        })
      )

      Object.keys(data).forEach(key => {
        this.$set(this.modelHistori, key, data[key])
        // if (key in this.model) {
        //   this.model[key] = data[key]
        // }
      })

      let result = await this.$http.get(
        this.$app.route('admin.penilaian-pendamping.show_penilaian', {
          record: this.id
        })
      )

      this.penilaian = result.data
      this.model.catatan = result.data ? result.data[0].catatan : null
      // } catch (error) {
      //   this.loading = false
      //   this.$app.error(error)
      // }
      this.loading = false
    },
    feedback(name) {
      if (this.state(name)) {
        return this.validation.errors[name][0]
      }
    },
    state(name) {
      return this.validation.errors !== undefined &&
        this.validation.errors.hasOwnProperty(name)
        ? 'invalid'
        : null
    },
    async onSubmit() {
      let check_nilai = _.some(_.map(this.penilaian, 'nilai'), _.isEmpty)
      if(check_nilai) return this.$app.alert.warning('Harap isi semua penilaian!')

      // this.loading = true
      let router = this.$router
      let action = this.$app.route(
        'admin.penilaian-pendamping.store_penilaian',
        {
          record: this.id
        }
      )

      let formData = this.$app.objectToFormData(this.penilaian)
      formData.append('catatan', this.model.catatan)

      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false

        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
        }
      } catch (e) {
        this.loading = false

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
    loadDataPenilaian(pendampingan) {
      let vm = this
      this.loading = true
      let routing = this.$app.route(
        'admin.penilaian-pendamping.show_penilaian',
        {
          record: pendampingan.filter
        }
      )
      let promise = this.$http.get(routing)

      return promise
        .then(data => {
          vm.loading = false
          return data.data
        })
        .catch(error => {
          vm.loading = false
          vm.$app.error(error)
          return []
        })
    }
  }
}
</script>
<style>
.no-scroll-y {
  overflow-y: unset !important;
}
</style>
