<template>
  <div>
    <b-row class="justify-content-center">
      <b-col xl="12">
        <b-card>
          <h3 class="card-title">
            Detail Penilaian
          </h3>
          <b-row class="my-3">
            <b-col>
              <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
              <div>
                <b-table
                  striped
                  hover
                  responsive
                  :items="penilaian"
                  :fields="fields"
                >
                  <template slot="indikator" slot-scope="row">
                    <span>{{ row.item.indikator }}</span>
                  </template>
                  <template slot="kpi" slot-scope="row">
                    <span>{{ row.item.kpi }}</span>
                  </template>
                  <template slot="bobot_kpi" slot-scope="row">
                    <b-form-input class="col-md-6" v-model="row.item.bobot_kpi" :disabled="row.item.bobot_kpi ? true : false"></b-form-input>
                  </template>
                  <template slot="target" slot-scope="row">
                    <b-form-input class="col-md-6" v-model="row.item.target_tahun" :disabled="row.item.target_tahun ? true : false"></b-form-input>
                  </template>
                  <template slot="realisasi" slot-scope="row">
                    <b-form-input class="col-md-6" v-model="row.item.realisasi_perbulan" :disabled="row.item.realisasi_perbulan ? true : false"></b-form-input>
                  </template>
                  <template slot="skor" slot-scope="row">
                    <b-form-input class="col-md-6" v-model="row.item.skor" :disabled="true"></b-form-input>
                  </template>
                </b-table>
                <b-row slot="footer">
                  <b-col md>
                    <b-button
                      @click="gotoCurrentPage()"

                      variant="danger"
                      size="sm"
                    >{{ $t('buttons.back') }}
                    </b-button>
                  </b-col>
                </b-row>
              </div>
            </b-col>
          </b-row>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import _ from 'lodash'

export default {
  name: 'KpiShowPenilaianDetail',
  props: ['id'],
  data() {
    return{
      loading: false,
      penilaian: [],
      fields: [
        {
          key: 'indikator',
          label: 'Indikator',
          class: 'nowrap'
        },
        {
          key: 'kpi',
          label: 'KPI',
          class: 'nowrap',
        },
        {
          key: 'bobot_kpi',
          label: 'Bobot KPI',
          class: 'nowrap'
        },
        {
          key: 'target',
          label: 'Target',
          class: 'nowrap'
        },
        {
          key: 'realisasi',
          label: 'Realisasi',
          class: 'nowrap'
        },
        {
          key: 'skor',
          label: 'Skor',
          class: 'nowrap'
        }

      ],
      actions:null
    }
  },
  created(){
    this.fetchGetNilai()
  },
  methods: {
    async fetchGetNilai(){
      this.loading = true
      let {data} = await this.$http.get(
        this.$app.route('admin.kpi-penilaian.detailNilaiPendamping', {penilaian: this.id})
      )
      this.penilaian = data
      this.loading = false
    },
    gotoCurrentPage (){
      this.$router.push('showPenilaian', {pendamping: this.pendamping_id})
    },
  }
}
</script>
