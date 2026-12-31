<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row>
      <b-col xl="12" class="mx-auto">
        <!-- <b-card> -->
        <!-- <EventInfo :event-title="false" :shadows="shadow" :model="model" :total="false" :detail="false"></EventInfo> -->
        <EventDetail :model="model"></EventDetail>
        <!-- </b-card> -->
        <b-card>
          <template slot="header">
            <h3 class="card-title">Daftar Stakeholder</h3>
            <div class="card-options">
              <b-button
                v-if="this.$app.user.is_admin_skpd && model.is_validated !== 1"
                variant="success"
                class="btn-pill mr-1"
                size="sm"
                v-b-tooltip.hover
                @click="modalStakeHolder($route.params.id, true)"
                title="Tambah Stakeholder"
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
          <b-datatable
            ref="datasource"
            @context-changed="onContextChanged"
            search-route="admin.event-stakeholder.search"
            delete-route="admin.event-stakeholder.destroy"
            action-route="admin.event-stakeholder.batch_action"
            :args-route="{event: event_slug}"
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
              <template slot="jenis" slot-scope="row">
                {{ getJenis(row.item.jenis) }}
              </template>
              <template slot="kode" slot-scope="row">
                {{ row.item.kode_skpd ? row.item.kode_skpd : row.item.stakeholder }}
              </template>
              <template slot="stakeholder" slot-scope="row">
                {{ row.item.nama_skpd ? row.item.nama_skpd : row.item.stakeholder }}
              </template>
              <template slot="actions" slot-scope="row">
                <b-button
                  v-if="row.item.can_edit && !$app.user.is_super_admin"
                  size="sm"
                  variant="primary"
                  @click="modalStakeHolder(row.item.slug_path, false)"
                  v-b-tooltip.hover
                  :title="$t('buttons.edit')"
                  class="mr-1"
                >
                  <i class="fe fe-edit"></i>
                </b-button>
                <b-button
                  v-if="row.item.can_delete && !$app.user.is_super_admin"
                  size="sm"
                  variant="danger"
                  v-b-tooltip.hover
                  :title="$t('buttons.delete')"
                  @click.stop="onDelete(row.item.slug_path)"
                >
                  <i class="fe fe-trash"></i>
                </b-button>
              </template>
            </b-table>
          </b-datatable>
          <b-row slot="footer">
            <b-col md>
              <b-button
                :to="{name: 'event_list'}"
                exact
                variant="danger"
                size="sm"
              >{{ $t('buttons.back') }}</b-button>
            </b-col>
          </b-row>
        </b-card>
      </b-col>
    </b-row>
    <b-modal size="xl" id="form-stakeholder" hide-footer centered>
      <template slot="modal-title">{{ isNewStk ? 'Tambah' : 'Ubah' }} Stakeholder</template>
      <ve-loading :active="loadingStk" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <b-card class="shadow-none event-stakeholder-form">
        <form @submit.prevent="saveStakeholder">
          <!-- <b-form-group label="Jenis Stakeholder" :label-cols="3">
            <b-form-radio-group
              class="mt-2"
              v-model="model.jenis"
              :options="optionsJenis"
              name="jenis"
            ></b-form-radio-group>
          </b-form-group> -->
          <b-form-group
            v-if="model.jenis=='1'"
            label="Stakeholder"
            label-for="skpd"
            :label-cols="3"
            :feedback="feedback('skpd')"
          >
            <b-input class="hide-me" :required="!model.stakeholder"></b-input>
            <v-select2
              id="skpd"
              label="nama"
              v-model="model.stakeholder"
              required
              :options="dataStakeholder"
              @input="checkStakeholder"
              @search="onSearchSKPD"
              @search:focus="startSearchSKPD"
            >
              <template slot="spinner">
                <ve-loading :active="loadSKPD" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
              </template>
              <template slot="no-options">Cari SKPD</template>
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.nama }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.nama }}</div>
              </template>
            </v-select2>
          </b-form-group>
          <b-form-group v-if="model.jenis=='2'" label="Stakeholder Ext" label-for="stakeholder" :label-cols="3">
            <b-form-input required id="stakeholder" name="stakeholder" v-model="model.stakeholder"></b-form-input>
          </b-form-group>
          <b-form-group label="Sisa Kuota" label-for="sisa_kuota" :label-cols="3">
            <b-form-input id="sisa_kuota" name="sisa_kuota" v-model="model.sisa_kuota_tenan" readonly></b-form-input>
          </b-form-group>
          <b-form-group label="Kuota" label-for="kuota" :label-cols="3">
            <b-form-input required id="kuota" name="kuota" v-model.number="model.kuota" v-mask="masking" :max="model.sisa_kuota_tenan"></b-form-input>
          </b-form-group>
          <b-row slot="footer">
            <b-col md>
              <b-button
                v-if="this.$app.user.can('Manage Event SKPD')"
                type="submit"
                :variant="isNewStk ? 'success' : 'primary'"
                size="md"
                class="float-right"
                :disabled="loading"
              >{{ isNewStk ? 'Simpan' : 'Update' }}</b-button>
            </b-col>
          </b-row>
        </form>
      </b-card>
    </b-modal>
  </div>
</template>

<script>
import form from '../../mixins/form'
import table from '../../mixins/table'
import moment from 'moment'
import EventDetail from '../event/EventDetail'
import EventInfo from './parts/EventInfo'

export default {
  name: 'EventStakeholder',
  components: {EventDetail, EventInfo},
  mixins: [form,table],
  data() {
    return {
      shadow: 'shadow-none mb-0',
      event_slug: this.id,
      loading: false,
      loadingStk: false,
      loadSKPD: false,
      isNewStk: true,
      modelName: 'record',
      isEventOver: false,
      dataStakeholder: [],
      // optionsJenis: [
        // { text: 'Internal', value: '1' },
        // { text: 'Eksternal', value: '2' },
      // ],
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'kode',
          label: 'Kode SKPD',
          sortable: true
        },
        {
          key: 'stakeholder',
          label: 'Stakeholder',
          sortable: true
        },
        {
          key: 'kuota',
          label: 'Kuota',
          sortable: true
        },
        {
          key: 'jenis',
          label: 'Jenis',
          sortable: true
        },
      ],
      actions: null,
      model: {
        event_id: '',
        nama_event: '',
        nama_penyelenggara: '',
        pendaftaran_mulai: '',
        pendaftaran_selesai: '',
        jadwal_pelaksanaan_mulai: '',
        jadwal_pelaksanaan_selesai: '',
        penanggung_jawab: '',
        phone_penanggung_jawab: '',
        lokasi: '',
        jumlah_tenan: 0,
        slug_stk: '',
        stakeholder: null,
        kuota: '',
        kuota_tenan_terpakai: 0,
        sisa_kuota_tenan: 0,
        jenis: '1',
        curr_kuota: 0,
        is_validated: '',
      },
      masking: "",
    }
  },
  created() {
    this.getDataEvent()
  },
  methods: {
    async checkCurrentDate(){
      let {data} = await this.$http.get(
        this.$app.route(`admin.peserta-indikator.getsysdate`)
      )

      return data
    },
    async checkStakeholder(val) {
      let { data } = await this.$http.get(
        this.$app.route(`admin.event-stakeholder.search-stakeholder`, {
          [this.modelName]: this.$route.params.id,
          stakeholder: val.id
        })
      )

      if(data){
        this.isNewStk = false
        this.model.kuota = data.kuota
        this.model.slug_stk = data.slug_path
      }
      else {
        this.isNewStk = true
        this.model.kuota = ''
        this.model.slug_stk = ''
      }
    },
    async fetchData() {},
    async cekKuota(slug) {
      let { data } = await this.$http.get(
        this.$app.route(`admin.event.cek_kuota`, {
          [this.modelName]: slug
        })
      )

      if(data.data.kuota_terpakai >= data.data.jumlah_tenan) {
        return this.$app.swal({
          title: 'Peringatan!',
          text: 'Mohon maaf, Kuota telah penuh!',
          type: 'info'
        })
      }
      this.model.sisa_kuota_tenan = data.data ? data.data.jumlah_tenan - data.data.kuota_terpakai : 0
      return data
    },
    async modalStakeHolder(slug='', cek=false) {
      this.loadingStk = true
      if(cek){
        let cekkuota = await this.cekKuota(slug)
        if(cekkuota.status != 'success' ){
          return false
        }
      }

      let text = ''

      this.model.slug_stk = slug != '' ? slug : null
      this.isNewStk = cek ? true : false

      try {
        if (!this.isNewStk) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.event-stakeholder.show`, {
              [this.modelName]: slug
            })
          )

          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
              this.model.curr_kuota = data['kuota']
              this.model.stakeholder = data['skpd'] ? data['skpd'] : data['stakeholder']
              this.masking = text.padStart(data['kuota'].toString().length, "#")
            }
          })
        }
        else {
          this.model.jenis = '1'
          this.model.stakeholder = null
          this.model.kuota = null
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.$root.$emit('bv::show::modal', 'form-stakeholder')
      this.loadingStk = false
    },
    getJenis(item) {
      return item == 1 ? 'Internal' : 'Eksternal'
    },
    async getDataEvent() {
      this.loading = true
      try {
        let today = await this.checkCurrentDate()

        let { data } = await this.$http.get(
          this.$app.route(`admin.event.show`, {
            [this.modelName]: this.id
          })
        )

        let curr_date = moment(today.date).format('YYYY-MM-DD')
        let event_end = moment(data.jadwal_pelaksanaan_selesai).format('YYYY-MM-DD')

        if(moment(event_end).isSameOrBefore(curr_date)) {
          this.isEventOver = true
        }

        let text = ""
        this.masking = text.padStart(data.sisa_kuota_tenan.toString().length, "#")

        Object.keys(data).forEach(key => {
          if (key in this.model) {
            let start_pendaftaran = moment(data['pendaftaran_mulai']).format('DD MMMM YYYY')
            let end_pendaftaran = moment(data['pendaftaran_selesai']).format('DD MMMM YYYY')
            let start = moment(data['jadwal_pelaksanaan_mulai']).format('DD MMMM YYYY')
            let end = moment(data['jadwal_pelaksanaan_selesai']).format('DD MMMM YYYY')

            this.model[key] = data[key]
            this.model.nama_penyelenggara = data['penyelenggara_detail'] ? data['penyelenggara_detail']['nama'] : data['nama_penyelenggara'];
            this.model.event_id = data['id']
            this.model.jadwal_pendaftaran = start_pendaftaran+' - '+end_pendaftaran
            this.model.jadwal_pelaksanaan = start+' - '+end
          }
        })
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    async saveStakeholder() {
      this.loadingStk = true

      if(this.isNewStk){
        let cek = await this.cekKuota(this.$route.params.id)
        let sisa = Number(cek.data.jumlah_tenan) - Number(cek.data.kuota_terpakai)
        if(this.model.kuota > (Number(cek.data.jumlah_tenan) - Number(cek.data.kuota_terpakai))){
          return this.$app.swal({
            title: 'Peringatan!',
            text: 'Mohon maaf, jumlah kuota yang anda masukkan melebihi sisa kuota yang tersedia!',
            type: 'info'
          }).then(res => {
            this.loadingStk = false
          })
        }
      }
      else {
        let res_kuota = Number(this.model.jumlah_tenan) - Number(this.model.curr_kuota) - Number(this.model.sisa_kuota_tenan)
        if(res_kuota + this.model.kuota > this.model.jumlah_tenan) {
            return this.$app.swal({
              title: 'Peringatan!',
              text: 'Mohon maaf!, kuota melebihi kuota yang tersedia',
              type: 'info'
            }).then(res => {
              this.loadingStk = false
            })
        }
      }

      let router = this.$router

      let action = this.isNewStk
        ? this.$app.route('admin.event-stakeholder.store')
        : this.$app.route('admin.event-stakeholder.update', {
          [this.modelName]: this.model.slug_stk
        })

      let formData = this.$app.objectToFormData(this.model)

      if (!this.isNewStk) {
        formData.append('_method', 'PATCH')
      }

      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          this.getDataEvent()
          this.$refs.datatable.refresh()
          this.$root.$emit('bv::hide::modal', 'form-stakeholder')
        }
        else {
          if(data.data == 'quota'){
            this.getDataEvent()
            this.$refs.datatable.refresh()
            this.$root.$emit('bv::hide::modal', 'form-stakeholder')
            return false
          }
          router.go(-1)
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
      this.loadingStk = false
    },
    onSearchSKPD(loading) {
      setTimeout(() => {
        this.searchSKPD(loading, this)
      }, 500);
    },
    searchSKPD: _.debounce((loading, vm) => {
      let condition = (!vm.$app.user.is_super_admin && vm.$app.profil.skpd.is_ukpd==0)
      let route = condition ? 'search-dinas-skpd' : 'search-all-skpd'
      vm.loadSKPD = true
      vm.$http
        .get(vm.$app.route(`admin.event-stakeholder.${route}`))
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
  .hide-me {
    display: none;
  }
</style>

<style lang="scss">
.event-stakeholder-form {
  .card-body {
    padding: 5px;
  }
}
</style>
