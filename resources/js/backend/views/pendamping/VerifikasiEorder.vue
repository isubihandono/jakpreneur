<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Verifikasi Eorder</h3>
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
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        :args-route="args"
        search-route="admin.eorder-integrasi.show"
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
          sort-by="created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="status" slot-scope="row">
            <template v-if="row.item.status == 1">
              <b-badge pill variant="success">Terverifikasi</b-badge>
            </template>
            <template v-else-if="row.item.status == 2">
              <b-badge pill variant="danger">Ditolak</b-badge>
            </template>
            <template v-else>
              <b-badge pill variant="secondary">Belum Diverifikasi</b-badge>
            </template>
          </template>

          <template slot="actions" slot-scope="row">
            <b-button
              v-if="$app.user.can('Verifikasi Katalog Peserta')"
              size="sm"
              variant="primary"
              v-b-tooltip.hover
              title="Verifikasi"
              @click="showDialog(row.item)"
              class="mr-1"
            >
              <i class="fe fe-check-circle"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
      <b-modal
        v-if="showModal"
        v-model="showModal"
        hide-footer
        hide-header
        size="lg"
        centered
      >
        <div class="pt-3 pb-3 pl-3 pr-3">
          <ve-loading
            :active="loading"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
          ></ve-loading>

          <form @submit.prevent="onSubmit" class="mt-4">
            <b-form-group label="Status Verifikasi" :label-cols="3">
              <b-form-radio-group
                id="status"
                required
                v-model="model.status"
                name="published"
              >
                <b-form-radio value="1">Diterima</b-form-radio>
                <b-form-radio value="2">Ditolak</b-form-radio>
              </b-form-radio-group>
            </b-form-group>

            <b-form-group label="Catatan Verifikasi" label-cols="3">
              <b-form-textarea
                id="publish_note"
                name="publish_note"
                required
                v-model="model.catatan"
                :rows="3"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>
            <div slot="footer" class="text-right mt-3">
              <b-button
                type="submit"
                variant="success"
                size="md"
                class="shadow"
                :disabled="loading"
              >
                Verifikasi
              </b-button>
            </div>
          </form>
        </div>
      </b-modal>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'VerifikasiEorder',
  mixins: [table],
  data() {
    return {
      modelName: 'eorder_integrasi',
      resourceRoute: 'eorder-integrasi',
      loading: false,
      loadingPemasaran: false,
      dataKategoriPemasaran: [],
      showModal: false,
      args: {},
      fields: [
        { key: 'actions', label: 'Act', class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nik',
          label: 'Nik Peserta',
          sortable: true,
          class: 'w-20'
        },
        {
          key: 'nama',
          label: 'Nama Peserta',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'ponsel',
          label: 'Ponsel',
          class: 'w-13',
          sortable: false
        },
        {
          key: 'email',
          label: 'Email',
          class: 'w-13'
        },
        {
          key: 'tgl_daftar',
          label: 'Tgl Daftar',
          class: 'text-center w-10',
          sortable: true
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-center',
          sortable: true
        }
      ],
      model: {
        status: null,
        catatan: null
      },
      selectdEorder: {}
    }
  },
  methods: {
    async showDialog(item) {
      this.showModal = true
      this.selectdEorder = item
    },
    async onSubmit() {
      this.loading = true
      let formData = this.$app.objectToFormData(this.model)
      formData.append('_method', 'PATCH')

      try {
        let action = this.$app.route('admin.eorder-integrasi.verify_eorder', {
          eorder: this.selectdEorder
        })
        let { data } = await this.$http.post(action, formData)
        this.loading = false

        this.showModal = false
        this.onContextChanged()
        this.$app.noty[data.status](data.message)
      } catch (error) {
        this.loading = false
        if (error.response.status === 422) {
          this.validation = error.response.data
          return
        }

        if (error.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          windows.location.href = '/login'
          return
        }
        this.$app.error(error)
      }
    }
  }
}
</script>
