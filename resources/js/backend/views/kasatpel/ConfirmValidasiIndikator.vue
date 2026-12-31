<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card>
      <b-row>
        <b-col lg="12">
          <!-- <b-img v-bind="imgProfile" rounded="circle" alt="Circle image" center :src="model.photo"></b-img> -->
          <!-- <div class="text-center mt-5"> -->
          <div class="text-center">
            <div>
              <h3 class="mb-1">{{ model.nama }}</h3>
            </div>
            <div>
              {{ model.nik }}
            </div>
            <div>
              {{ model.kelompok_sasaran }}
            </div>
            <div>
              {{ model.pelatihan ? model.pelatihan.pelatihan.nama : null }}
            </div>
          </div>
        </b-col>
      </b-row>
    </b-card>
    <b-card>
      <template slot="header">
        <h3 class="card-title">List Indikator Keberhasilan</h3>
        <div class="card-options">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill"
            v-b-tooltip.hover
            title="Refresh Data"
            @click.stop="onContextChanged"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
      </template>
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.validasi-indikator.list-detail"
        :args-route="{peserta: $route.params.id, is_pkt: $route.params.pkt}"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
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
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox v-if="row.item.is_validated != 1" class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nilai" slot-scope="row">
            <div v-if="row.item.jenis_indikator == 'omset'">
              <span>{{ row.item.nilai | currency }}</span>
            </div>
            <div v-if="row.item.jenis_indikator == 'aset'">
              <div>{{ row.item.nilai | currency }}
                <b-btn pill v-b-toggle="'aset'+row.item.id" variant="outline-secondary" size="sm"><i class="fe fe-chevrons-down"></i></b-btn>
              </div>
              <b-collapse :id="'aset'+row.item.id" class="mt-2">
                <b-card>
                  <div>Aset Tetap<br>{{ row.item.details | parseAsetTetap | currency }}</div><br>
                  <div>Aset Tidak Tetap<br>{{ row.item.details | parseAsetTTetap | currency }}</div>
                </b-card>
              </b-collapse>
            </div>
            <div v-if="row.item.jenis_indikator == 'tenaga_kerja'">
              <span>{{ row.item.nilai ? row.item.nilai : 0 }} Orang</span>
            </div>
          </template>
          <template slot="jenis_indikator" slot-scope="row">
            {{ row.item.jenis_indikator | replace_ }}
          </template>
          <template slot="tanggal_input" slot-scope="row">
            {{ parseTanggal(row.item.jenis_indikator, row.item.tanggal_input, row.item.jenis_input) }}
          </template>
          <template slot="created_at" slot-scope="row">
            {{ row.item.created_at.date | formatDateFullTime }}
          </template>
          <template slot="tgl_validasi" slot-scope="row">
            {{ row.item.tgl_validasi | formatDateFullTime }}
          </template>
          <template slot="is_validated" slot-scope="row">
            <b-badge
              pill
              :variant="getStatus(row.item.is_validated)"
              class="p-1 pl-2 pr-2"
            >
              {{ getStatusValidasi(row.item.is_validated) }}
            </b-badge>
          </template>
          <template slot="validated_by" slot-scope="row">
            {{ row.item.validated_by ? row.item.validated_by.nama+' ('+row.item.validated_by.user+')' : '-' }}
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="$app.user.can('Manage Indikator Kasatpel')"
              size="sm"
              :variant="getStatus(row.item.is_validated)"
              @click="validatePeserta(row.item)"
              v-b-tooltip.hover
              title="Validasi"
              class="mr-1"
            >
              <i class="fe fe-check-circle"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatable>
      <b-form @submit.prevent="onSubmit">
        <div class="mt-5">
          <b-form-group label="Status" horizontal>
            <b-form-radio-group
              id="status_validasi"
              v-model="model.status_validasi"
              :options="optionsValidate"
              name="status_validasi"
              required
            ></b-form-radio-group>
          </b-form-group>
          <b-form-group
            label="Catatan Validasi"
            label-for="catatan_validasi"
            horizontal
          >
            <b-form-textarea
              id="catatan_validasi"
              name="catatan_validasi"
              v-model="model.catatan_validasi"
              :rows="5"
              :max-rows="15"
              required
            ></b-form-textarea>
          </b-form-group>
          <b-button
            @click.stop="$router.go(-1)"
            exact
            variant="danger"
            size="md"
          >{{ $t('buttons.back') }}</b-button>
          <b-button
            v-if="$app.user.can('Manage Indikator Kasatpel')"
            type="submit"
            variant="success"
            size="md"
            :disabled="loading"
            class="mt-2 float-right"
          >Validasi</b-button>
        </div>
      </b-form>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'
import moment from 'moment'

export default {
  name: 'ConfirmValidasiIndikator',
  filters: {
    ifNullInt: function(value){
      return value ? value : 0
    },
    replace_: function (value) {
      if (!value) return ''
      value = value.toString()
      value = value.replace('_', ' ')
      return value.charAt(0).toUpperCase() + value.slice(1)
    },
    parseAsetTetap(data){
      let aset = JSON.parse(data)
      return aset.aset_tetap
    },
    parseAsetTTetap(data){
      let aset = JSON.parse(data)
      return aset.aset_tidak_tetap
    },
    formatDateFull: function(value) {
      moment.locale('id')
      if (value) {
        return moment(String(value)).format('DD MMM YYYY')
      }
    },
    formatDateFullTime: function(value) {
      moment.locale('id')
      if (value) {
        return moment(String(value)).format('DD MMM YYYY H:m:s')
      }
    }
  },
  mixins: [table],
  data() {
    return{
      loading: false,
      fields: [
        { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'jenis_indikator',
          label: 'Jenis Indikator',
          sortable: false
        },
        {
          key: 'tanggal_input',
          label: 'Tanggal',
          sortable: false
        },
        {
          key: 'nilai',
          label: 'Nilai',
          sortable: false
        },
        {
          key: 'is_validated',
          label: 'Status',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal Input',
          sortable: false
        },
        {
          key: 'validated_by',
          label: 'Validasi Oleh',
          sortable: false
        },
        {
          key: 'tgl_validasi',
          label: 'Tanggal Validasi',
          sortable: false
        },
        {
          key: 'catatan_validasi',
          label: 'Catatan',
          sortable: false
        },
      ],
      actions: null,
      imgProfile: {
        blank: false,
        blankColor: '#777',
        width: 100,
        height: 100,
        class: 'm1',
      },
      optionsValidate: [
        { text: 'Terima', value: '1' },
        { text: 'Tolak', value: '0' },
      ],
      indikators: [],
      model: {
        slug_path: '',
        nik: '',
        nama: '',
        kelompok_sasaran: '',
        pelatihan: '',
        photo: '',
        aset_tetap: '',
        aset_tidak_tetap: '',
        status_validasi: '1',
        catatan_validasi: '',
      }
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    parseDetails(data){
      let aset = JSON.parse(data)
      this.model.aset_tetap = aset.aset_tetap
      this.model.aset_tidak_tetap = aset.aset_tidak_tetap
    },
    getStatus(item){
      if(item != null){
        if(item == 1){
          return 'success'
        }
        return 'danger'
      }
      return 'secondary'
    },
    getStatusValidasi(item){
      if(item != null){
        if(item == 1){
          return 'Tervalidasi'
        }
        return 'Ditolak'
      }
      return 'Belum Validasi'
    },
    parseTanggal(indikator, date, jenis){
      if(indikator == 'omset') {
        if(jenis == 'daily'){
          return moment(String(date)).format('DD MMM YYYY')+' - Harian'
        }
        else {
          return moment(String(date)).format('MMM YYYY')+' - Bulanan'
        }
      }
      else {
        if(jenis == 'semester1'){
          return moment(String(date)).format('YYYY')+' - Semester 1'
        }
        else {
          return moment(String(date)).format('YYYY')+' - Semester 2'
        }
      }
    },
    async fetchData() {
      this.loading = true
      let action = this.$route.params.pkt ? this.$app.route('admin.peserta.show', this.$route.params.id) : this.$app.route('admin.peserta-prapkt.show', this.$route.params.id)

      try {
        let { data } = await this.$http.get(action)

        Object.keys(data).forEach(key => {
          if (key in this.model) {
            this.model[key] = data[key]
          }
        })

        this.loading = false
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
    async onSubmit() {
      this.loading = true
      let action = this.$app.route('admin.validasi-indikator.validasi')

      try {
        let { data } = await this.$http.post(action, {
          indikator: this.selected,
          status: this.model.status_validasi,
          catatan_validasi: this.model.catatan_validasi,
          is_pkt: this.$route.params.pkt
        })

        this.$app.noty[data.status](data.message)
        if(data.status == 'success') {
          this.$refs.datatable.refresh()
          this.indikators = []
          this.model.status_validasi = '1'
          this.model.catatan_validasi = ''
          this.selected = []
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
      this.loading = false
    },
  }
}
</script>

<style>
  .card-profil {
    box-shadow: 0 2px 5px rgba(0,0,0,0.1), 0 3px 3px rgba(0,0,0,0.1) !important;
    border-radius: .8rem !important;
  }
  .history-card {
    border-radius: .8rem !important;
    opacity: .8;
    transition: all 0.3s cubic-bezier(.25,.8,.25,1) !important;
  }
  .history-card:hover {
    /* cursor: pointer; */
    opacity: .7;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1), 0 3px 3px rgba(0,0,0,0.1) !important;
  }
  .bg-blue {
    color: #ffffff;
    background: #00c6ff !important;
    transition: 0.5s !important;
    background-size: 200% auto !important;
    background-image: linear-gradient(to right, #00c6ff 0%, #0072ff 51%, #00c6ff 100%) !important;
  }
  .bg-green {
    color: #ffffff;
    background: #00b09b !important;
    transition: 0.5s !important;
    background-size: 200% auto !important;
    background-image: linear-gradient(to right, #96c93d 0%, #00b09b 51%, #96c93d 100%) !important;
  }
  .bg-orange {
    color: #ffffff;
    background: #ee0979 !important;
    transition: 0.5s !important;
    background-size: 200% auto !important;
    background-image: linear-gradient(to right, #ff6a00 0%, #ee0979 51%, #ff6a00 100%) !important;
  }
  .bg-mystic {
    background: #757F9A;
    transition: 0.5s !important;
    background-size: 200% auto !important;
    background-image: linear-gradient(to right, #D7DDE8 0%, #757F9A 51%, #D7DDE8 100%) !important;
  }
  .bg-orange:hover, .bg-green:hover, .bg-blue:hover {
    background-position: right center !important;
   }
</style>
