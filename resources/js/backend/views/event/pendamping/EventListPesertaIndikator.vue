<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row>
      <b-col xl="12" class="mx-auto">
        <b-card>
          <template slot="header">
            <h3 class="card-title">Indikator Peserta - <strong>{{ model.nama_event }}</strong></h3>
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
            search-route="admin.event-indikator.search-peserta"
            :args-route="{slug: id}"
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
              :empty-text="$t('labels.datatables.no_results')"
              :empty-filtered-text="$t('labels.datatables.no_matched_results')"
              :fields="fields"
              :items="dataLoadProvider"
              sort-by="created_at"
              :sort-desc="true"
              v-model="showedItems"
            >
              <template slot="nomor" slot-scope="row">
                <span>{{ getRowNumber(row.index) }}</span>
              </template>
              <template slot="tgl_lahir" slot-scope="row">
                {{ row.item.tgl_lahir | formatDateNoTime }}
              </template>
              <template slot="jenis" slot-scope="row">
                {{ getJenis(row.item.jenis) }}
              </template>
              <template slot="stakeholder" slot-scope="row">
                {{ row.item.skpd ? row.item.skpd.nama : row.item.stakeholder }}
              </template>
              <template slot="jenis_kelamin" slot-scope="row">
                {{ jkString(row.item.jenis_kelamin) }}
              </template>
              <template slot="skpd_pembina" slot-scope="row">
                {{ row.item.skpd.nama }}
              </template>
              <template slot="is_validated" slot-scope="row">
                <b-badge pill :variant="validateStatusvariant(row.item.peserta_indikator)" class="p-2">{{ validateStatus(row.item.peserta_indikator) }}</b-badge>
              </template>
              <template slot="terdaftar_pkt" slot-scope="row">
                <b-badge pill :variant="statusPeserta(row.item.terdaftar_pkt)" class="p-2">{{ row.item.terdaftar_pkt | isRegPKT }}</b-badge>
              </template>
              <template slot="actions" slot-scope="row">
                <b-button
                  v-if="$app.user.can('Manage Event Pendamping') && model.is_pendamping_event"
                  size="sm"
                  :variant="indikatorStatus(row.item.peserta_indikator)"
                  v-b-tooltip.hover
                  title="Peserta Indikator"
                  @click.stop="modalPesertaIndikator(row.item.slug_path)"
                >
                  <i class="fe fe-box"></i>
                </b-button>
                <b-button
                  v-if="$app.user.can('Manage Event Kasatpel')"
                  size="sm"
                  :variant="isValidated(row.item.peserta_indikator)"
                  v-b-tooltip.hover
                  title="Validasi"
                  :disabled="indikatorExist(row.item.peserta_indikator)"
                  @click.stop="modalPesertaIndikator(row.item.slug_path)"
                >
                  <i class="fe fe-check"></i>
                </b-button>
              </template>
            </b-table>
          </b-datatable>
          <b-button
            class="mt-4"
            @click.stop="$router.go(-1)"
            exact
            variant="danger"
            size="sm"
          >Back</b-button>
        </b-card>
      </b-col>
    </b-row>
    <b-modal
      title="Peserta Indikator"
      size="lg"
      id="peserta-indikator"
      hide-footer
      no-close-on-backdrop
      no-close-on-esc
      no-enforce-focus
      centered
      v-model="pesertaIndikatorShow"
    >
      <EventPesertaIndikator :peserta="model.slug_peserta"></EventPesertaIndikator>
    </b-modal>
  </div>
</template>

<script>
import form from '../../../mixins/form'
import table from '../../../mixins/table'
import moment from 'moment'
import EventPesertaIndikator from '../EventPesertaIndikator'
import { log } from 'util'

export default {
  name: 'EventPesertaList',
  components: {EventPesertaIndikator},
  filters: {
    isRegPKT: function (value) {
      let res = 'Tidak'
      if (value==1) return res='Terdaftar'
      return res
    }
  },
  mixins: [form,table],
  data() {
    return {
      loading: false,
      loadingStk: false,
      loadSKPD: false,
      isNewStk: true,
      isConfirmed: false,
      pesertaIndikatorShow: false,
      modelName: 'record',
      dataStakeholder: [],
      optionsJenis: [
        { text: 'Internal', value: '1' },
        { text: 'Eksternal', value: '2' },
      ],
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Ponsel',
          sortable: false
        },
        {
          key: 'jenis_kelamin',
          label: 'Jenis Kelamin',
          sortable: true
        },
        {
          key: 'tempat_lahir',
          label: 'Tempat Lahir',
          sortable: false
        },
        {
          key: 'tgl_lahir',
          label: 'Tanggal Lahir',
          sortable: false
        },
        {
          key: 'alamat',
          label: 'Alamat',
          sortable: false
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          sortable: false
        },
        {
          key: 'alamat_usaha',
          label: 'Alamat Usaha',
          sortable: false
        },
        {
          key: 'skpd_pembina',
          label: 'SKPD',
          sortable: false
        },
        {
          key: 'terdaftar_pkt',
          label: 'Terdaftar PKT',
          sortable: false
        },
        {
          key: 'is_validated',
          label: 'Validasi',
          sortable: false
        },
      ],
      actions: null,
      model: {
        slug_peserta: null,
        event_id: null,
        nama_event: null,
        nama_penyelenggara: null,
        jadwal_pelaksanaan: null,
        lokasi: null,
        slug_stk: null,
        stakeholder: null,
        kuota: null,
        total_peserta: null,
        sisa_kuota: null,
        is_pendamping_event: '',
        jenis: '1',
      },
    }
  },
  created() {
    this.getDataEvent()
  },
  methods: {
    jkString(jk) {
      if (typeof jk === 'undefined') return ''
      if (jk == 1) return 'Laki-Laki'
      return 'Perempuan'
    },
    isValidated(data){
      if(data){
        if(data.is_validated) return 'success'
        return 'primary'
      }
    },
    validateStatus(data){
      if(data==null) {
        return 'Belum di Input'
      }
      else {
        if(data.is_validated==1){
          return 'Tervalidasi'
        }
        else if(data.is_validated==0) {
          return 'Ditolak'
        }
        else {
          return 'Belum di validasi'
        }
      }
    },
    validateStatusvariant(data){
      if(data==null) {
        return 'secondary'
      }
      else {
        if(data.is_validated==1){
          return 'success'
        }
        else if(data.is_validated==0) {
          return 'danger'
        }
        else {
          return 'dark'
        }
      }
    },
    indikatorStatus(data){
      if(data) {
        if(data.is_validated == 1 || data.is_validated){
          return 'success'
        }
        else if(data.is_validated == 0){
          return 'danger'
        }
        else {
          return 'warning'
        }
      }
      return 'primary'
    },
    indikatorExist(data){
      // console.log(data);
      if(data) return false
      return true
    },
    statusPeserta(val) {
      if(val==1) return 'success'
      return 'danger'
    },
    async fetchData() {},
    async modalPesertaIndikator(slug){
      this.model.slug_peserta = slug
      this.pesertaIndikatorShow = true
    },
    getJenis(item) {
      return item == 1 ? 'Internal' : 'Eksternal'
    },
    async getDataEvent() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.event.show`, {
            [this.modelName]: this.id
          })
        )

        Object.keys(data).forEach(key => {
          if (key in this.model) {
            let start = moment(data['jadwal_pelaksanaan_mulai'], 'DD-MM-YYYY').format('DD MMMM YYYY')
            let end = moment(data['jadwal_pelaksanaan_selesai'], 'DD-MM-YYYY').format('DD MMMM YYYY')
            this.model[key] = data[key]
            this.model.is_pendamping_event = data.is_pendamping_event
            this.isConfirmed = data.is_confirmed
            this.model.jadwal_pelaksanaan = start+' - '+end
          }
        })

      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
  }
}
</script>

<style scoped>
  .btn, .btn:hover {
    color: #ffffff !important;
  }
</style>
