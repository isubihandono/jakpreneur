<template>
    <b-card>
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
  
                   
                    <p-datetimepicker
                      id="tgl_trx_omset"
                      name="tgl_trx_omset"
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
    </b-card>
  </template>
  
  <script>
  import { createNamespacedHelpers } from 'vuex'
  import _ from 'lodash'
  import moment from 'moment'
  import form from '../../mixins/form'
  export default {
    name: 'InsertOmsetHarian',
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
    computed: {
      computeModel() {
        return this.model
      },
    },
    created() {
    },
    methods: {
      
      async onSubmit() {
        this.pending = true
        let isEdit = this.isEdit
        let action = isEdit ? this.$app.route(`admin.event-indikator.update_input_indikator`,
          { event_peserta_indikators: this.model.slug_path}
        ) : this.$app.route(`admin.event-indikator.input`)

        // console.log(action)
  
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
  