<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pertanyaan Penilaian Pendamping</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Kpi')">
          <b-button
            :to="{name: 'kpi_pertanyaan_create'}"
            class="btn-pill mr-1"
            variant="success"
            size="sm"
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
        search-route="admin.kpi-pertanyaan.index"
        delete-route="admin.kpi-pertanyaan.destroy"
        action-route="admin.kpi-pertanyaan.batch_action"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="false"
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
          :sort-desc="false"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ row.index + 1 }}</span>
          </template>
          <template slot="indikator" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="{name: 'kpi_pertanyaan_edit', params: {id: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>

          <template slot="active" slot-scope="row">
            <c-switch
              v-if="row.item.can_edit"
              :checked="row.value"
              @change="onActiveToggle(row.item.slug_path)"
            >
            </c-switch>
          </template>

          <template slot="created_at" slot-scope="row">{{ row.item.created_at | formatDate }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'kpi_pertanyaan_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <b-button
              v-if="row.item.can_delete"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              @click.stop="onDelete(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
            <b-button
              v-if="row.item.can_view"
              size="sm"
              variant="secondary"
              :to="{name: 'kpiPertanyaan_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Lihat Detail Pertanyaan"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>
            <b-button
              @click="showKpiPertanyaan(row.item)"
              variant="success"
              v-b-tooltip.hover
              id="modal-detail"
              title="Buat KPI Indikator"
              size="sm"
            >
              <i class="fe fe-plus"></i>
            </b-button>

          </template>
        </b-table>
      </b-datatable>
    </b-card>

    <b-modal v-if="selectedKpi" id="modal-1" hide-footer :title="selectedKpi.indikator" v-model="showDetail">
      <form @submit.prevent="onSubmit">
        <!-- <b-card> -->
        <b-form-group
          label="Pertanyaan indikator"
          label-for="kpi"
          horizontal
          :label-cols="3"
        >
          <b-form-input
            id="kpi"
            name="kpi"
            required
            v-model="model.kpi"
          >
          </b-form-input>
        </b-form-group>

        <b-form-group
          label="Bobot Kpi"
          label-for="bobot_kpi"
          horizontal
          :label-cols="3"
        >
          <b-form-input
            id="bobot_kpi"
            name="bobot_kpi"
            required
            v-model="model.bobot_kpi"
          ></b-form-input>
        </b-form-group>

        <!-- </b-card> -->
        <b-button class="mt-3" variant="outline-danger" block @click="hideModal">Close Me</b-button>
        <b-button
          type="submit"
          class="mt-2"
          variant="outline-success"
          block
          :disabled="pending"
          v-if="this.$app.user.can('Manage Kpi Indikator')"
        >{{ 'Save' }}
        </b-button>
      </form>
      <!-- <b-button class="mt-2" variant="outline-warning" block @click="toggleModal">Save</b-button> -->
    </b-modal>


  </div>
</template>

<script>
import table from '../../mixins/table'
import _ from 'lodash'

export default {
  name: 'KpiPertanyaanList',
  mixins: [table],
  props: ['id'],
  data() {
    return {
      modelName: 'kpipertanyaan',
      resourceRoute: 'kpi-pertanyaan',
      showDetail: false,
      loading: false,
      selectedKpi:null,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'indikator',
          label: 'indikator',
          sortable: true
        },
        {
          key: 'active',
          label: 'Aktif',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'created_at',
          label: this.$t('labels.created_at'),
          class: 'text-center',
          sortable: true
        }
      ],
      model: {
        ref_kpi_pertanyaan_id: null,
        kpi: null,
        bobot_kpi: null
      },
      actions: null,
    }
  },
  methods: {
    async showKpiPertanyaan(item) {
      this.selectedKpi = item
      this.model.ref_kpi_pertanyaan_id = item.id
    // let kpipertanyaan = await _.filter(this.kpipertanyaans, ['slug_path', id]);
    // this.detail = kpipertanyaan.pop()

    // if(this.showDetail) return this.showDetail = false
      return this.showDetail = true
    },
    hideModal() {
      this.showDetail = false
    },
    async onSubmit() {
      this.loading = true
      let router = this.$router
      let action = this.$app.route(`admin.kpi-pertanyaan.storepertanyaan`)

      try {
        let { data } = await this.$http.post(action, this.model)
        this.loading = false

        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-0)
        }
      } catch (e) {
        this.loading = false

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
