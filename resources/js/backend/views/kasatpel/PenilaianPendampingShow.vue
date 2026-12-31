<template>
  <div>
    <form>
      <b-row>
        <b-col xl="12">
          <b-card v-if="!isEmptyObject(modelHistori.pendamping)">
            <h3 class="card-title" slot="header">Penilaian Pendamping {{ modelHistori.pendamping.nama }} ({{ modelHistori.pendamping.idphl }})</h3>
            <!-- <b-row>
              <b-col sm="12" md="6" lg="4" class="border">
                <b-img :src="modelHistori.pendamping.photo" rounded fluid-grow></b-img>
                <h3 class="text-info text-center m-2">{{ modelHistori.pendamping.nama }}</h3>
              </b-col>
              <b-col sm="12" md="6" lg="8">
                <b-form-group label="IDPHL" :label-cols="3">
                  <p class="border rounded p-2">{{ modelHistori.pendamping.idphl }}</p>
                </b-form-group>
                <b-form-group label="Email" horizontal :label-cols="3">
                  <p class="border rounded p-2">{{ modelHistori.pendamping.email }}</p>
                </b-form-group>
                <b-form-group label="Ponsel" horizontal :label-cols="3">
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
            </b-row> -->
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
                    {{ getNilai(row.item.nilai) }}
                    <!-- <b-form-radio-group
                      disabled
                      :id="'opt-'+row.item.pertanyaan_id"
                      v-model="row.item.nilai"
                      :options="pilihanValue"
                      :name="'optNilai'+row.item.pertanyaan_id+'[]'"
                    ></b-form-radio-group> -->
                  </template>
                </b-table>
              </b-col>
            </b-row>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  variant="info"
                  size="sm"
                >Kembali</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
export default {
  name: 'PenilaianPendampingShow',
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
      ]
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    getNilai(nilai) {
      let text = '';
      if(nilai==1){
        text = 'Kurang Baik (10-59)'
      }
      else if(nilai==2){
        text = 'Cukup Baik (60-79)'
      }
      else {
        text = 'Baik (80-100)'
      }

      return text
    },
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
      // } catch (error) {
      //   this.loading = false
      //   this.$app.error(error)
      // }
      this.loading = false
    },

  }
}
</script>
