<template>
  <div>
    <!-- <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading> -->
    <b-row>
      <b-col xl="12" class="mx-auto">
        <b-card>
          <template slot="header">
            <h3 class="card-title">Daftar Peserta Event - <strong>{{ model.nama_event }}</strong></h3>
            <div class="card-options">
              <b-button
                v-if="this.$app.user.is_pendamping && !isConfirmed && model.is_pendamping_event"
                variant="success"
                class="btn-pill mr-1"
                size="sm"
                v-b-tooltip.hover
                @click="modalPesertaPP('')"
                title="Tambah Peserta PP"
              >
                <i class="fe fe-plus-circle"></i>
              </b-button>
              <b-button
                v-if="this.$app.user.is_pendamping && !isConfirmed && !model.is_pendamping_event"
                variant="success"
                class="btn-pill mr-1"
                size="sm"
                v-b-tooltip.hover
                @click="modalPeserta('')"
                title="Tambah Peserta"
              >
                <i class="fe fe-plus-circle"></i>
              </b-button>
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
          <b-datatables
            ref="datasource"
            @context-changed="onContextChanged"
            search-route="admin.event-peserta.search"
            delete-route="admin.event-peserta.destroy"
            action-route="admin.event.batch_action"
            :args-route="{slug: id}"
            :length-change="true"
            :paging="true"
            :infos="true"
            :search="true"
            :export-data="true"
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
              <template slot="nama" slot-scope="row">
                <h5>
                  {{ row.item.nama }}
                </h5>
              </template>
              <template slot="usaha" slot-scope="row">
                <template v-if="!isEmptyObject(row.item.profil_usaha)">
                  <div class="mb-2">
                    <div class="font-weight-bold small mb-0">Nama Usaha</div>
                    <small>{{ row.item.profil_usaha ? row.item.profil_usaha.nama_usaha : null }}</small>
                  </div>
                  <div class="mb-2">
                    <div class="font-weight-bold small mb-0">Alamat</div>
                    <small>{{ row.item.profil_usaha ? row.item.profil_usaha.alamat_usaha : null }}</small>
                  </div>
                  <div class="mb-2">
                    <div class="font-weight-bold small mb-0">Jenis Usaha</div>
                    <small>{{ row.item.profil_usaha ? row.item.profil_usaha.jenis_usaha : null }}</small>
                  </div>
                </template>
              </template>
              <template slot="pendamping" slot-scope="row">
                <small>
                  {{ row.item.pendamping ? row.item.pendamping.nama : '' }}
                </small>
              </template>
              <template slot="nik" slot-scope="row">
                <small>
                  {{ row.item.nik }}
                </small>
              </template>
              <template slot="pemasaran" slot-scope="row">
                <small>
                  {{ row.item.pemasaran }} Kali
                </small>
              </template>
              <template slot="terdaftar_pkt" slot-scope="row">
                <b-badge
                  pill
                  :variant="row.item.terdaftar_pkt == '1' ? 'success' : 'danger'"
                  class="text-uppercase shadow"
                >
                  {{ row.item.terdaftar_pkt == '1' ? 'Ya' : 'Tidak' }}
                </b-badge>
              </template>
              <template slot="skpd_pembina" slot-scope="row">
                <small>
                  {{ row.item.skpd ? row.item.skpd.nama : row.item.stakeholder }}
                </small>
              </template>
              <template slot="is_validated" slot-scope="row">
                <b-badge pill :variant="validateStatusvariant(row.item.indicator)" class="text-uppercase">{{ validateStatus(row.item.indicator) }}</b-badge>
                <!-- <strong>{{ row.item.indicator }}</strong> -->
              </template>
              <template slot="verifikasi" slot-scope="row">
                <b-badge pill :variant="verifikasiVariant(row.item.is_validated)" class="text-uppercase">{{ statusVerifikasi(row.item.is_validated) }}</b-badge>
              </template>
              <template slot="actions" slot-scope="row">
                <!-- <b-button
                  v-if="$app.user.can('Manage Event Pendamping') && model.is_pendamping_event"
                  size="sm"
                  variant="primary"
                  v-b-tooltip.hover
                  title="Peserta Indikator"
                  @click.stop="modalPesertaIndikator(row.item.slug_path)"
                >
                  <i class="fe fe-box"></i>
                </b-button> -->
                <b-button
                  v-if="$app.user.can('Manage Event Kasatpel')"
                  size="sm"
                  :variant="isValidatedVariant(row.item.peserta_indikator)"
                  v-b-tooltip.hover
                  title="Validasi"
                  :disabled="indikatorExist(row.item.peserta_indikator)"
                  @click.stop="modalPesertaIndikator(row.item.slug_path)"
                >
                  <i class="fe fe-check"></i>
                </b-button>
                <b-button
                  v-if="row.item.can_delete && !$app.user.is_super_admin"
                  size="sm"
                  variant="danger"
                  v-b-tooltip.hover
                  :disabled="isValidated(row.item.peserta_indikator)"
                  :title="$t('buttons.delete')"
                  @click.stop="!isValidated(row.item.peserta_indikator) ? onDelete(row.item.slug_path) : null"
                >
                  <i class="fe fe-trash"></i>
                </b-button>
                <!-- <b-button
                  size="sm"
                  variant="primary"
                  @click="(row.item.can_edit && !row.item.terdaftar_pkt) ? modalPeserta(row.item.slug_path) : null"
                  v-b-tooltip.hover
                  :disabled="!(row.item.can_edit && !row.item.terdaftar_pkt)"
                  :title="$t('buttons.edit')"
                  class="mr-1"
                >
                  <i class="fe fe-edit"></i>
                </b-button> -->
              </template>
            </b-table>
          </b-datatables>
          <b-button
            @click.stop="$router.go(-1)"
            exact
            variant="danger"
            size="sm"
          >Back</b-button>
        </b-card>
      </b-col>
    </b-row>
    <b-modal
      title="Tambah Peserta"
      size="xl"
      id="form-peserta"
      hide-footer
      no-close-on-backdrop
      no-close-on-esc
      no-enforce-focus
      centered
    >
      <EventPesertaForm
        :eventid="$route.params.id"
      ></EventPesertaForm>
    </b-modal>
    <b-modal
      title="Peserta Indikator"
      size="xl"
      id="peserta-pp"
      hide-footer
      no-close-on-backdrop
      no-close-on-esc
      no-enforce-focus
      centered
      v-model="pesertaPP"
    >
      <EventFormPeserta></EventFormPeserta>
    </b-modal>
  </div>
</template>

<script>
import form from '../../mixins/form'
import table from '../../mixins/table'
import moment from 'moment'
import EventFormPeserta from './pendamping/EventFormPeserta'
import EventPesertaForm from './EventPesertaForm'
import EventPesertaIndikator from './EventPesertaIndikator'
import { log } from 'util'

export default {
  name: 'EventPesertaList',
  components: {EventPesertaForm, EventPesertaIndikator, EventFormPeserta},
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
      pesertaPP: false,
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
          key: 'usaha',
          label: 'Usaha',
          class: 'text-left nowrap',
          sortable: true
        },
        {
          key: 'pendamping',
          label: 'Pendamping',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'pemasaran',
          label: 'Ikut Pemasaran',
          class: 'text-center text-wrap',
          sortable: true
        },
        {
          key: 'skpd_pembina',
          label: 'SKPD',
          sortable: false
        },
        {
          key: 'verifikasi',
          label: 'Verifikasi',
          sortable: false
        },
        {
          key: 'is_validated',
          label: 'Indikator',
          sortable: false
        },
        {
          key: 'terdaftar_pkt',
          label: 'Peserta Jakpreneur',
          class: 'text-center text-wrap',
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
    isValidatedVariant(data){
      if(data){
        if(data.is_validated) return 'success'
        return 'primary'
      }
    },
    isValidated(data){
      if(data){
        if(data.is_validated == 1) return true
        return false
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
    statusVerifikasi(data){
      if(data==null) {
        return 'Belum di proses'
      }
      else {
        if(data=='1'){
          return 'Lolos'
        }
        else if(data==0) {
          return 'Tidak Lolos'
        }
        else {
          return 'Belum di proses'
        }
      }
    },
    verifikasiVariant(data){
      if(data==null) {
        return 'secondary'
      }
      else {
        if(data==1){
          return 'success'
        }
        else if(data==0) {
          return 'danger'
        }
        else {
          return 'dark'
        }
      }
    },
    indikatorExist(data){
      if(data) return false
      return true
    },
    statusPeserta(val) {
      if(val==1) return 'success'
      return 'danger'
    },
    async fetchData() {},
    async cekKuotaPeserta(){
      let { data } = await this.$http.get(
        this.$app.route(`admin.event-stakeholder.cek_kuota_peserta`, {
          [this.modelName]: this.id
        })
      )
      return data
    },
    async modalPeserta(slug) {
      let cek = await this.cekKuotaPeserta()

      if(cek.sisa_kuota == 0) return this.$app.swal({
        title: 'Peringatan!',
        text: 'Mohon maaf, Kuota telah penuh!',
        type: 'info'
      })

      // if(cek.sisa_kuota >= cek.kuota) return false

      setTimeout(() => {
        this.$root.$emit('bv::show::modal', 'form-peserta')
      }, 500);
    },
    // async modalStakeHolder(slug='') {
    //   this.loadingStk = true
    //   this.model.slug_stk = slug != '' ? slug : null
    //   this.isNewStk = slug=='' ? true : false

    //   try {
    //     if (!this.isNewStk) {
    //       let { data } = await this.$http.get(
    //         this.$app.route(`admin.event.show-stakeholder`, {
    //           [this.modelName]: slug
    //         })
    //       )

    //       Object.keys(data).forEach(key => {
    //         if (key in this.model) {
    //           this.model[key] = data[key]
    //           this.model.stakeholder = data['skpd'] ? data['skpd'] : data['stakeholder']
    //         }
    //       })
    //     }
    //     else {
    //       this.model.jenis = '1'
    //       this.model.stakeholder = null
    //       this.model.kuota = null
    //     }
    //   } catch (error) {
    //     this.$app.error(error)
    //   }

    //   this.loadingStk = false
    // },
    async modalPesertaIndikator(slug){
      this.model.slug_peserta = slug
      this.pesertaIndikatorShow = true
    },
    async modalPesertaPP(slug){
      this.model.slug_peserta = slug
      this.pesertaPP = true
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
            // this.model.nama_event = data.event.nama_event
            // this.model.event_id = data['id']
            this.model.is_pendamping_event = data.is_pendamping_event
            // this.model.kuota = data['stakeholders'][0]['kuota']
            this.isConfirmed = data.is_confirmed
            // this.model.total_peserta = data['pesertas'].length
            this.model.jadwal_pelaksanaan = start+' - '+end
          }
        })

      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    // async saveStakeholder() {
    //   this.loadingStk = true
    //   let router = this.$router

    //   let action = this.isNewStk
    //     ? this.$app.route('admin.event.store-stakeholder')
    //     : this.$app.route('admin.event.update-stakeholder', {
    //       [this.modelName]: this.model.slug_stk
    //     })

    //   let formData = this.$app.objectToFormData(this.model)

    //   if (!this.isNewStk) {
    //     formData.append('_method', 'PATCH')
    //   }

    //   try {
    //     let { data } = await this.$http.post(action, formData)

    //     this.$app.noty[data.status](data.message)
    //     if (this.listPath) {
    //       router.push(this.listPath)
    //     } else {
    //       router.go(-1)
    //     }
    //   } catch (e) {
    //     // Validation errors
    //     if (e.response.status === 422) {
    //       this.validation = e.response.data
    //       return
    //     }

    //     // session expire errors
    //     if (e.response.status === 419) {
    //       this.$app.error('auth session has expire, refreshing the page...')
    //       window.location.href = '/login'
    //       return
    //     }

    //     this.$app.error(e)
    //   }
    //   this.loadingStk = false
    // },
    // onDeleteStk(id) {
    //   this.deleteRowStk({ [this.modelName]: id })
    // },
    // async deleteRowStk(params) {
    //   let result = await window.swal({
    //     title: this.$t('labels.are_you_sure'),
    //     type: 'warning',
    //     showCancelButton: true,
    //     cancelButtonText: this.$t('buttons.cancel'),
    //     confirmButtonColor: '#dd4b39',
    //     confirmButtonText: this.$t('buttons.delete')
    //   })

    //   if (result.value) {
    //     try {
    //       let { data } = await this.$http.delete(
    //         this.$app.route('admin.event.destroy-stakeholder', params)
    //       )
    //       if (data.status == 'success') this.onContextChanged()
    //       this.$app.noty[data.status](data.message)
    //     } catch (e) {
    //       this.$app.error(e)
    //     }
    //   }
    // },
    onSearchSKPD(loading) {
      setTimeout(() => {
        this.searchSKPD(loading, this)
      }, 500);
    },
    searchSKPD: _.debounce((loading, vm) => {
      vm.loadSKPD = true

      vm.$http
        .get(vm.$app.route('admin.event.searchskpd'))
        .then(res => {
          vm.dataStakeholder = res.data.items

          return res.data.items
        })
        .catch(error => {})
        .finally(() => {
          vm.loadSKPD = false
        })
    }, 350),
    startSearchSKPD() {
      this.onSearchSKPD('', () => {})
    },
  }
}
</script>

<style scoped>
  .btn, .btn:hover {
    color: #ffffff !important;
  }
</style>
