<template>
  <div>
    <b-card class="p-3">
      <b-row>
        <b-col lg="10">
          <b-card>
            <template slot="header">
              <h3 class="card-title">Detail Realisasi</h3>
            </template>
            <b-card-text>Idphl : {{ pendamping.idphl }}</b-card-text>
            <b-card-text>Nama : {{ pendamping.nama }}</b-card-text>
            <b-card-text>Spkd : {{ pendamping.skpd }}</b-card-text>
          </b-card>
        </b-col>
        <b-col lg="2">
          <b-card>
            <template slot="header">
              <h3 class="card-title">Skor Akhir</h3>
            </template>
            <b-card-text><h1>{{ skorAkhir | numberFmt }}</h1></b-card-text>
          </b-card>
        </b-col>
      </b-row>
    </b-card>
    <!-- <b-col lg="10">
      <b-card>
        <template slot="header">
          <h3 class="card-title">Detail Realisasi</h3>
        </template>
        <b-card-text>Idphl : {{ pendamping.idphl }}</b-card-text>
        <b-card-text>Nama : {{ pendamping.nama }}</b-card-text>
        <b-card-text>Spkd : {{ pendamping.skpd }}</b-card-text>
      </b-card>
    </b-col>
     <b-col lg="2">
      <b-card>
        <template slot="header">
          <h3 class="card-title">Skor Akhir</h3>
        </template>
      </b-card>
    </b-col>
    </b-col> -->
    <b-card>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.realisasi-kpi.realisasiDetail"
        :args-route="{kpirealisasi: id}"
        :actions="actions"
        :length-change="true"
        :paging="false"
        :infos="false"
        :search="false"
        :export-data="false"
        :selected.sync="selected"
      >
        <b-table
          ref="datatable"
          striped
          bordered
          show-empty
          responsive
          no-local-sorting
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="created_at"
          :sort-desc="false"
        >
          <template slot="thead-top">
            <tr>
              <th colspan="3" class="text-center"></th>
              <th colspan="4" class="text-center">TW1</th>
              <th colspan="4" class="text-center">TW2</th>
              <th colspan="4" class="text-center">TW3</th>
              <th colspan="4" class="text-center">TW4</th>
            </tr>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              @click="addRealisasi(row.item)"
              variant="success"
              v-b-tooltip.hover
              id="modal-detail"
              title="Tambah Realisasi"
              size="sm"
            >
              <span class="justify-content-center">Realisasi</span>
            </b-button>
          </template>
          <template slot="kpi" slot-scope="row">
            <span>{{ row.item.pertanyaan }}</span>
          </template>
          <template slot="bobot" slot-scope="row">
            <span>{{ row.item.bobot_kpi }}</span>
          </template>
          <template slot="tw1target" slot-scope="row">
            <span>{{ row.item.details.tw1[0].target }}</span>
          </template>
          <template slot="bulan1" slot-scope="row">
            <span>{{ row.item.details.tw1[0].realisasi }}</span>
          </template>
          <template slot="bulan2" slot-scope="row">
            <span>{{ row.item.details.tw1[1].realisasi }}</span>
          </template>
          <template slot="bulan3" slot-scope="row">
            <span>{{ row.item.details.tw1[2].realisasi }}</span>
          </template>
          <template slot="tw2target" slot-scope="row">
            <span>{{ row.item.details.tw2[0].target }}</span>
          </template>
          <template slot="bulan4" slot-scope="row">
            <span>{{ row.item.details.tw2[0].realisasi }}</span>
          </template>
          <template slot="bulan5" slot-scope="row">
            <span>{{ row.item.details.tw2[1].realisasi }}</span>
          </template>
          <template slot="bulan6" slot-scope="row">
            <span>{{ row.item.details.tw2[2].realisasi }}</span>
          </template>
          <template slot="tw3target" slot-scope="row">
            <span>{{ row.item.details.tw3[0].target }}</span>
          </template>
          <template slot="bulan7" slot-scope="row">
            <span>{{ row.item.details.tw3[0].realisasi }}</span>
          </template>
          <template slot="bulan8" slot-scope="row">
            <span>{{ row.item.details.tw3[1].realisasi }}</span>
          </template>
          <template slot="bulan9" slot-scope="row">
            <span>{{ row.item.details.tw3[2].realisasi }}</span>
          </template>
          <template slot="tw4target" slot-scope="row">
            <span>{{ row.item.details.tw4[0].target }}</span>
          </template>
          <template slot="bulan10" slot-scope="row">
            <span>{{ row.item.details.tw4[0].realisasi }}</span>
          </template>
          <template slot="bulan11" slot-scope="row">
            <span>{{ row.item.details.tw4[1].realisasi }}</span>
          </template>
          <template slot="bulan12" slot-scope="row">
            <span>{{ row.item.details.tw4[2].realisasi }}</span>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
    <b-modal v-if="selectedIndikator" id="modal-1" hide-footer :title="selectedIndikator.pertanyaan" v-model="showDetail">
      <form @submit.prevent="onSubmit">
        <b-form-group
          label="Triwulan 1"
          label-for="tw1"
          horizontal
          :label-cols="3"
        >
          <b-form-input
            id="tw1"
            name="tw1"
            v-model="model.tw1"
          ></b-form-input>
        </b-form-group>
        <b-form-group
          label="Triwulan 2"
          label-for="tw2"
          horizontal
          :label-cols="3"
        >
          <b-form-input
            id="tw2"
            name="tw2"
            v-model="model.tw2"
          ></b-form-input>
        </b-form-group>
        <b-form-group
          label="Triwulan 3"
          label-for="tw3"
          horizontal
          :label-cols="3"
        >
          <b-form-input
            id="tw3"
            name="tw3"
            v-model="model.tw3"
          ></b-form-input>
        </b-form-group>
        <b-form-group
          label="Triwulan 4"
          label-for="tw4"
          horizontal
          :label-cols="3"
        >
          <b-form-input
            id="tw4"
            name="tw4"
            v-model="model.tw4"
          ></b-form-input>
        </b-form-group>
        <b-button class="sm" variant="danger" block @click="hideModal">Tutup</b-button>
        <b-button
          type="submit"
          class="sm"
          variant="success"
          block
          v-if="this.$app.user.can('Manage Kpi Realisasi')"
        >{{ 'Save' }}
        </b-button>
      </form>
    </b-modal>
  </div>
</template>

<script>
import table from '../../mixins/table'
import _ from 'lodash'

export default {
  name: 'KpiRealisasiDetail',
  mixins: [table],
  props: ['id'],
  data() {
    return {
      modelName: 'kpirealisasi',
      resourceRoute: 'realisasi-kpi',
      showDetail: false,
      loading: false,
      selectedIndikator: null,
      skorAkhir: [],
      pendamping: [],
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        {
          key: 'kpi',
          label: 'KPI',
          class: 'wrap'
        },
        {
          key: 'bobot',
          label: 'Bobot Kpi',
          class: 'wrap'
        },
        {
          key: 'tw1target',
          label: 'Target',
          class: 'wrap'
        },
        {
          key: 'bulan1',
          label: '1',
          class: 'wrap',
          variant: 'primary'
        },
        {
          key: 'bulan2',
          label: '2',
          class: 'wrap',
          variant: 'primary'
        },
        {
          key: 'bulan3',
          label: '3',
          class: 'wrap',
          variant: 'primary'
        },
        {
          key: 'tw2target',
          label: 'Target',
          class: 'wrap'
        },
        {
          key: 'bulan4',
          label: '4',
          class: 'wrap',
          variant: 'secondary'
        },
        {
          key: 'bulan5',
          label: '5',
          class: 'wrap',
          variant: 'secondary'
        },
        {
          key: 'bulan6',
          label: '6',
          class: 'wrap',
          variant: 'secondary'
        },
        {
          key: 'tw3target',
          label: 'Target',
          class: 'wrap'
        },
        {
          key: 'bulan7',
          label: '7',
          class: 'wrap',
          variant: 'success'
        },
        {
          key: 'bulan8',
          label: '8',
          class: 'wrap',
          variant: 'success'
        },
        {
          key: 'bulan9',
          label: '9',
          class: 'wrap',
          variant: 'success'
        },
        {
          key: 'tw4target',
          label: 'Target',
          class: 'wrap'
        },
        {
          key: 'bulan10',
          label: '10',
          class: 'wrap',
          variant: 'warning'
        },
        {
          key: 'bulan11',
          label: '11',
          class: 'wrap',
          variant: 'warning'
        },
        {
          key: 'bulan12',
          label: '12',
          class: 'wrap',
          variant: 'warning'
        },
      ],
      filters: {
        numberFmt(val) {
          return val ? val.toFixed(2) : 0
        }
      },
      model:{
        kpi_id: null,
        ref_kpi_pertanyaan_id: null,
        tw1: null,
        tw2: null,
        tw3: null,
        tw4: null
      },
      actions: null,
    }
  },
  created(){
    this.getPendamping()
    this.getCalculateTw()
  },
  methods: {
    async addRealisasi(item) {
      this.selectedIndikator = item
      this.model.kpi_id = item.id
      this.model.ref_kpi_pertanyaan_id = item.pertanyaan_id
    // let kpipertanyaan = await _.filter(this.kpipertanyaans, ['slug_path', id]);
    // this.detail = kpipertanyaan.pop()

    // if(this.showDetail) return this.showDetail = false
      return this.showDetail = true
    },
    hideModal() {
      this.showDetail = false
    },
    async getCalculateTw(){
      this.loading = true

      let url = this.$app.route('admin.realisasi-kpi.getCalculateTw', {
        'penilaian' : this.id
      })

      let { data } = await this.$http.get(url)
      this.penilaianPendamping = data
      // this.loading = false

      let sumData = _.sumBy(data, 'skor_akhir')

      let skorAkhir = (sumData)
      this.skorAkhir = skorAkhir
      this.loading = false


    },

    async getPendamping(){
      this.loading = true

      let url = this.$app.route('admin.realisasi-kpi.getPendamping', {
        'kpi_id' : this.id
      })
      let { data } = await this.$http.get(url)
      this.pendamping = data
      this.loading = false
    },
    async onSubmit(){
      this.loading = true
      let router = this.$router
      // console.log(action);
      let action = this.$app.route('admin.realisasi-kpi.addRealisasi', {
        'kpirealisasi': this.id
      })
        let frm = new FormData()
        frm.append('_method', 'PATCH')
        let formData = this.$app.objectToFormData({kpirealisasi:this.model}, frm)
        // console.log(formData);
        // return false
        try {
          // console.log({action: this.modelName});
          let { data } = await this.$http.post(action, formData)
          // console.log(data);
          this.pending = false

          this.$app.noty[data.status](data.message)
          if (this.listPath) {
            router.push(this.listPath)
          } else {
            router.go(0)
          }
        } catch (error) {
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
    }
  }
}
</script>
