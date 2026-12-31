<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Tahapan Seleksi</h3>
        <div class="card-options" v-if="allowAdd">
          <b-button
            :to="{name: 'tahapan_seleksi_create'}"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Tahapan Seleksi"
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
        search-route="admin.tahapan-seleksi.search"
        delete-route="admin.tahapan-seleksi.destroy"
        action-route="admin.tahapan-seleksi.batch_action"
        :actions="actions"
        :length-change="false"
        :paging="false"
        :infos="false"
        :search="false"
        :export-data="false"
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
          sort-by="urutan"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <b-button-group size="sm">
              <b-button variant="info" @click="urutanNaik(row.item)">
                <i class="fe fe-arrow-up"></i>
              </b-button>
              <b-button variant="info" @click="urutanTurun(row.item)">
                <i class="fe fe-arrow-down"></i>
              </b-button>
            </b-button-group>
            <span>{{ getRowNumber(row.index) }}.</span>
          </template>
          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="{name: 'tahapan_seleksi_edit', params: {id: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="keterangan" slot-scope="row">
            <span v-html="row.item.keterangan"></span>
          </template>
          <template slot="tgl_mulai" slot-scope="row">{{ row.value | formatDate }}</template>
          <template slot="tgl_selesai" slot-scope="row">{{ row.value | formatDate }}</template>
          <template slot="tgl_pengumuman" slot-scope="row">{{ row.value | formatDate }}</template>
          <template slot="active" slot-scope="row">
            <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.value | formatDate }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'tahapan_seleksi_edit', params: {id: row.item.slug_path}}"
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
          </template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'TahapanSeleksiList',
  mixins: [table],
  data() {
    return {
      modelName: 'record',
      resourceRoute: 'tahapan-seleksi',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#', class: 'nowrap' },
        {
          key: 'nama',
          label: 'Nama Tahapan',
          sortable: true
        },
        {
          key: 'keterangan',
          label: 'Keterangan',
          sortable: true
        },
        {
          key: 'tgl_mulai',
          label: 'Tanggal Mulai',
          class: 'text-left nowrap',
          sortable: true
        },
        {
          key: 'tgl_selesai',
          label: 'Tanggal Selesai',
          class: 'text-center nowrap',
          sortable: true
        },
        {
          key: 'tgl_pengumuman',
          label: 'Tanggal Pengumuman',
          class: 'text-center nowrap',
          sortable: true
        },
        {
          key: 'active',
          label: 'Aktif',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal Ditambahkan',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   destroy: 'Delete selected Aktifitas Tahapan',
      //   activate: 'Activate selected Aktifitas Tahapan',
      //   deactivate: 'Deactivate selected Aktifitas Tahapan'
      // }
    }
  },
  computed: {
    allowAdd() {
      return (
        this.$app.user.can('Manage Rekrutmen Pendamping SKPD') ||
        this.$app.user.can('Manage Referensi')
      )
    }
  },
  methods: {
    urutanNaik(item) {
      this.$http
        .post(
          this.$app.route(`admin.${this.resourceRoute}.up`, {
            [this.modelName]: item.slug_path
          })
        )
        .then(response => this.onContextChanged())
        .catch(error => {
          this.$app.error(error)
        })
    },
    urutanTurun(item) {
      this.$http
        .post(
          this.$app.route(`admin.${this.resourceRoute}.down`, {
            [this.modelName]: item.slug_path
          })
        )
        .then(response => this.onContextChanged())
        .catch(error => {
          this.$app.error(error)
        })
    }
  }
}
</script>

<style scoped>
.custom-switch {
  padding-left: 0;
}
</style>
