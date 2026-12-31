<template>
  <b-card>
    <b-tabs id="tabs-insert-omset-harian" content-class="mt-3">
      <b-tab title="Input Omset Perhari" class="classification m-0">
        <form @submit.prevent="onSubmit">
          <b-card class="m-0 pi-form">
            <b-card-header class="h4">
              Input Event Peserta Indikator
            </b-card-header>
            <b-card-body class="p-2">
              <b-form-group label-cols="6">
                <template slot="label">
                  Tanggal Transaksi
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-input-group>

                  <!-- <p-datepicker
                    ref="tgl_trx_omset"
                    id="tgl_trx_omset"
                    name="tgl_trx_omset"
                    input-class="form-control"
                    :required="true"
                    v-model="model.tgl_trx_omset"
                    :typeable="false"
                    :disabled-dates="disabledDates"
                    :calendar-button="false"
                    calendar-button-icon="fe fe-calendar"
                    :bootstrap-styling="true"
                    :clear-button="true"
                    :class="{'is-invalid': errors.has('bulan')}"
                    clear-button-icon="fe fe-x-circle"
                    @input="chekingIndikatorPeserta"
                  >
                  </p-datepicker> -->

                  <p-datetimepicker
                    id="tgl_trx_omset"
                    name="tgl_trx_omset"
                    :config="configDate"
                    v-model="model.tgl_trx_omset"
                    class="col-10"
                    v-validate="'required'"
                    data-vv-name="tgl_trx_omset"
                    data-vv-as="Tanggal Transaksi Omset"
                    data-vv-delay="600"
                    :typeable="false"
                    :class="{'is-invalid': errors.has('tgl_trx_omset')}"
                    required
                  ></p-datetimepicker>
                  <b-input-group-append>
                    <b-input-group-text data-toggle>
                      <i class="fe fe-calendar"></i>
                    </b-input-group-text>
                    <b-input-group-text data-clear>
                      <i class="fe fe-x-circle"></i>
                    </b-input-group-text>
                  </b-input-group-append>
                </b-input-group>
                <invalid-feedback :error="errors.first('tgl_trx_omset')"></invalid-feedback>
              </b-form-group>
              <b-form-group label-cols="6">
                <template slot="label">
                  Omset Selama Event (Rp.)
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <currency-input
                  class="form-control"
                  :readonly="model.is_validated == 1 ? true : false"
                  required
                  :decimal-length="0"
                  v-model="model.omset"
                  currency="IDR"
                  locale="id"
                >
                </currency-input>
              </b-form-group>
              <b-form-group label-cols="6" label="Jumlah Transaksi Selama Event">
                <b-form-input
                  v-model="model.jumlah_transaksi"
                  :readonly="model.is_validated == 1 ? true : false"
                  autocomplete="off"
                  v-mask="'######################'"
                ></b-form-input>
              </b-form-group>
            </b-card-body>
            <b-row slot="footer">
              <b-col cols="12" class="text-center">
                <b-button
                  @click.stop="$emit('cancelled', true)"
                  exact
                  class="mr-2"
                  variant="danger"
                  size="sm"
                >
                  Batal
                </b-button>
                <!-- <b-button
                  v-if="model.is_validated != 1"
                  type="submit"
                  variant="success"
                  size="sm"
                >
                  Simpan
                </b-button> -->
                <b-button
                  type="submit"
                  :variant="!isEdit ? 'success' : 'info'"
                  size="sm"
                  :disabled="model.is_validated == 1 ? true : false"
                >{{ !isEdit ? 'Simpan' : 'Update' }}</b-button>
              </b-col>
            </b-row>
          </b-card>
        </form>
      </b-tab>
      <b-tab lazy title="Daftar Input Omset Perhari">
        <daftar-input-omset-perhari
          :key="inputFormKey"
          :peserta-event="pesertaEvent"
        >
        </daftar-input-omset-perhari>
      </b-tab>
    </b-tabs>
  </b-card>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
import _ from 'lodash'
import moment from 'moment'
import form from '../../mixins/form'
const appStore = createNamespacedHelpers('app')
const pemasaranStore = createNamespacedHelpers('pesertapemasaran')
export default {
  name: 'InsertOmsetHarian',
  components: {
    DaftarInputOmsetPerhari: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/views/parts/DaftarInputOmsetPerhari.vue'),
  },
  props: {
    pesertaEvent: {
      type: Object,
      default: () => {},
      required: true
    }
  },
  data() {
    let vm = this
    return {
      inputFormKey: 0,
      loading: false,
      selectedItem: {},
      isEdit: false,
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false,
        onChange: _.debounce(this.chekingIndikatorPeserta, 300),
        // enable: vm.checkEnable(),
        enable: [
          {
            from: vm.pesertaEvent?.event?.mulai,
            to: (vm.$app.currentDate > vm.pesertaEvent?.event?.selesai) ? vm.pesertaEvent?.event?.selesai : vm.$app.currentDate
          },
        ],
      },
      disabledDates: {
        // from: !vm.pesertaEvent?.event?.mulai,
        // to: !vm.pesertaEvent?.event?.selesai && !this.$app.currentDate
        // customPredictor: this.customPredictor(date)
        customPredictor: function(date, data) {
          // console.log(data);
          // disables the date if it is a multiple of 5
          // if(date.getDate() % 5 == 0){
          //   return true
          // }
          if(moment(date).isBefore(new Date(data)) && moment(date).isAfter(new Date(data))){
            // if(moment(date).isBefore(new Date(data,date))){
            // if(date.getMonth() % 5 == 0){
              return true
            // }
          }

          return false
        }
      },
      model: {
        id: '',
        slug_path: '',
        peserta_event_id: '',
        omset: 0,
        jumlah_transaksi: 0,
        is_validated: false,
        tgl_trx_omset: null,
      }
    }
  },
  //  watch: {
  //   'model.tgl_trx_omset': function(n, o) {
  //     if(n) {
  //       this.chekingIndikatorPeserta(n)
  //     }
  //   },
  // },
  computed: {
    computeModel() {
      return this.model
    },
  },
  created() {
    this.prepareForm()
    this.getSysDate()
    // console.log(this.pesertaEvent.event);
  },
  methods: {
    // ...pemasaranStore.mapActions({
    //   inputIndikator: 'inputIndikator'
    // }),
    prepareForm() {
      // this.model.id = _.get(this.pesertaEvent, 'indicator.id')
      // this.model.slug_path = _.get(this.pesertaEvent, 'indicator.slug_path')
      // this.model.peserta_event_id = _.get(this.pesertaEvent, 'id')
      // this.model.is_validated = _.get(
      //   this.pesertaEvent,
      //   'indicator.is_validated'
      // )
      // this.model.tgl_trx_omset = _.get(
      //   this.pesertaEvent,
      //   'indicator.tgl_trx_omset'
      // )
      // this.model.omset = parseFloat(_.get(this.pesertaEvent, 'indicator.omset'))
      // this.model.jumlah_transaksi = _.get(
      //   this.pesertaEvent,
      //   'indicator.jumlah_transaksi'
      // )
    },
    async getSysDate(){
      const date = this.pesertaEvent.event.selesai
      // this.disabledDates.to = new Date(date)
      // console.log({mulai : this.disabledDates});
    },
    async onSubmit() {
      this.pending = true
      let isEdit = this.isEdit
      // console.log({ this: this.$app.profil });
      // return false
      let action = isEdit ? this.$app.route(`admin.event-indikator.update_input_indikator`,
        { event_peserta_indikators: this.model.slug_path}
      ) : this.$app.route(`admin.event-indikator.input`)

      let params = {
        peserta_event_id: this.pesertaEvent.id,
        tgl_trx_omset: this.model.tgl_trx_omset,
        omset: this.model.omset,
        jumlah_transaksi: this.model.jumlah_transaksi,
        updated_by: this.$app.profil.id
      }
      let frm = new FormData()
      if (isEdit) {
        frm.append('_method', 'PUT') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }
      let formData = this.$app.objectToFormData(params, frm)


      try {
        let { data } = await this.$http.post(action, formData)
        // console.log({data: data.status});
        this.pending = false
        // console.log({data: data});
        // this.$app.noty[data.status](data.message)
        // if (this.listPath) {
        //   router.push(this.listPath)
        // } else {
        //   router.go(-1)
        // }
         if (!data.status) {
          this.$app.errorAlert(_.get(data, 'message'))
        } else {
          this.$app.noty.success(_.get(data, 'message'))
          this.$emit('submitted', data.data)
        }
      } catch (e) {
        this.loadingIndikator = false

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
     async chekingIndikatorPeserta(selectedDate){
       moment.locale('id')
       let date = null

        if (typeof selectedDate === 'string') {
          date = moment(selectedDate, 'YYYY-MM-DD').format('YYYY-MM-DD')
       } else {
         if (Array.isArray(selectedDate)) {
          date = moment(selectedDate.pop()).format('YYYY-MM-DD')
         } else {
           date = moment(selectedDate).format('YYYY-MM-DD')
         }
       }

       let url = this.$app.route('admin.peserta-indikator.chekingIndikatorPeserta', {
         peserta_event_id: this.pesertaEvent.id,
         date: date
       })
       let { data } = await this.$http.get(url)
       this.pending = false
       if (data.status == 'exists') {
        this.$app.swal({
          title:'Peringatan!',
          html:'Anda telah melakukan pengisian indikator <strong>'+date+'</strong>',
          type: 'info',
        })

        let res = data.data
        this.model.id = res.id
        this.model.slug_path = res.slug_path
        this.model.peserta_event_id = res.peserta_event_id
        this.model.omset = res.omset
        this.model.jumlah_transaksi = res.jumlah_transaksi
        this.model.is_validated = res.is_validated

        this.isEdit = true
      // console.log({data});
      //  this.$parent.isEdit = false
      //  this.$parent.clearForm(true)
       } else {
         this.isEdit = false
      }
      this.loading = false
    }
  }
}
</script>

<style lang="scss" scoped>
.pi-form {
  .card-header {
    padding: 0;
    padding-left: 6px;
    min-height: 3rem;
  }
  .card-body {
    padding: .8rem;
  }
}
.badge-required {
  border: 1px solid #f46a46 !important;
  background: #fff !important;
  color: #f46a46 !important;
}
.tabs-insert-omset-harian {
  .tab-content {
    border: none;

    .tab-pane {
      padding: 0;
    }
  }
}
</style>
