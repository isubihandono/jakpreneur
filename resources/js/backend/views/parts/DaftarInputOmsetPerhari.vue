<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Input Omset Perhari</h3>
      </template>
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.peserta-profil.get_input_omset_perhari"
        delete-route="admin.event.destroy"
        action-route="admin.event.batch_action"
        :args-route="{pesertaEvent: pesertaEvent.id}"
        :length-change="true"
        :paging="true"
        :infos="true"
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
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="ref_events.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="tgl_trx_omset" slot-scope="row">
            <span>{{ row.item.tgl_trx_omset }}</span>
          </template>
          <template slot="jumlah_transaksi" slot-scope="row">
            <span>{{ row.item.jumlah_transaksi }}</span>
          </template>
          <template slot="omset" slot-scope="row">
            <span>{{ row.item.omset }}</span>
          </template>
          <template slot="actions" slot-scope="row">
            <div>
              <b-button
                id="show-btn"
                @click="$bvModal.show('bv-modal'+row.item.slug_path)"
                size="sm"
                variant="primary"
                :title="$t('buttons.edit')"
                :disabled="row.item.is_validated == 1"
              ><i class="fe fe-edit"></i> </b-button>

              <b-modal :id="'bv-modal'+row.item.slug_path" hide-footer title="Using Component Methods">
                <template #modal-title>
                  {{ row.item.tgl_trx_omset }}
                </template>
                <div class="d-block text-center">
                  <form @submit.prevent="onSubmit">
                    <b-card class="m-0 pi-form">
                      <b-card-header class="h4">
                        Edit Input Event Peserta Indikator
                      </b-card-header>
                      <b-card-body class="p-2">
                        <b-form-group label-cols="6">
                          <template slot="label">
                            Omset Selama Event (Rp.)
                          </template>
                          <b-form-input
                            id="omset"
                            class="form-control"
                            required
                            :decimal-length="0"
                            v-model="row.item.omset"
                            currency="IDR"
                            locale="id"
                          >
                          </b-form-input>
                        </b-form-group>
                        <b-form-group label-cols="6" label="Jumlah Transaksi Selama Event">
                          <b-form-input
                            v-model="row.item.jumlah_transaksi"
                            autocomplete="off"
                            v-mask="'######################'"
                          ></b-form-input>
                        </b-form-group>
                      </b-card-body>
                      <b-row slot="footer">
                        <b-col cols="12" class="text-center">
                          <b-button
                            type="submit"
                            variant="success"
                            class="float-right"
                            size="sm"
                          >
                            Simpan
                          </b-button>
                        </b-col>
                      </b-row>
                    </b-card>
                  </form>
                </div>
              </b-modal>
            </div>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'
import moment from 'moment'
import _ from 'lodash'

export default {
  name: 'Indikator',
  mixins: [table],
  props:  {
    pesertaEvent: {
      type: Object,
      default: () => {},
      required: true
    }
  },
  // props: ['id'],
  data() {
    return {
      modelName: 'event_peserta_indikators',
      resourceRoute: 'event-indikator',
      loading: false,
      fields: [
        {
          key: 'nomor',
          label: '#'
        },
        {
          key: 'tgl_trx_omset',
          label: 'Tanggal Transaksi'
        },
        {
          key: 'jumlah_transaksi',
          label: 'Jumlah Transaksi'
        },
        {
          key: 'omset',
          label: 'Omset'
        },
        {
          key: 'actions',
          label: 'Aksi'
        }
      ],
       model: {
        id: null,
        omset: null,
        jumlah_transaksi: null,
        tgl_trx_omset: null,
      },
    }
  },
  methods: {
    formatNumberID(value){
      let first = value.charAt(0)
      if(first == 0) return 62 + value.slice(1)
      return value
    },
    async onSubmit(){
      this.pending = true
      let router = this.$router
      let action = this.$app.route(`admin.${this.resourceRoute}.update_input_indikator`, {
        [this.modelName]: this.showedItems[0].slug_path,
      })
      let frm = new FormData()
      frm.append('_method', 'PUT')

      let formData = this.$app.objectToFormData(this.showedItems[0], frm)
      // console.log(formData);
      // console.log({data: this.showedItems[0].omset, frm});


      try {
        let { data } = await this.$http.post(action, formData)

        this.pending = false
        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-0)
        }
      } catch (e) {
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
  },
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
</style>
