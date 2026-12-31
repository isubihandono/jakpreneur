<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Jadwal Pelatihan  {{ pelatihan.nama }}</h3>
        <div class="card-options">
          <b-button
            v-if="this.$app.user.is_admin_skpd"
            :to="{name: 'pelatihan_angkatan_create', params: { pid: pid }}"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Jadwal Pelatihan"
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
        search-route="admin.pelatihan-angkatan.search"
        delete-route="admin.pelatihan-angkatan.destroy"
        action-route="admin.pelatihan-angkatan.batch_action"
        :args-route="{pelatihan: pid}"
        :actions="actions"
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
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="{name: 'pelatihan_angkatan_edit', params: {id: row.item.slug_path}}"
            >
              <h3 v-text="row.value"></h3>
            </router-link>
            <h3 v-else v-text="row.value"></h3>
          </template>
          <template slot="pelatihan" slot-scope="row">
            <div v-if="row.item.pelatihan">{{ row.item.pelatihan.nama }} </div>
           
          </template>
          <template slot="jadwal" slot-scope="row">
            <p>{{ row.item.mulai }} s/d {{ row.item.selesai }} </p>
          </template>
          <template slot="kuota" slot-scope="row">
            <p>{{ row.item.kuota }}</p>
          </template>
          <template slot="sum_peserta" slot-scope="row">
            <p>{{ row.item.sum_peserta }}</p>
          </template>
          <template slot="sum_antrian" slot-scope="row">
            <p>{{ row.item.sum_antrian }}</p>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch v-if="$app.user.is_admin_skpd" :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
            <div v-else>
              <i v-if="row.value" class="fe fe-check"></i>
              <i v-else class="fe fe-x"></i>
            </div>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_view"
              size="sm"
              variant="info"
              :to="{name: 'pelatihan_angkatan_peserta', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Peserta"
              class="mr-1"
            >
              <i class="fe fe-users"></i>
            </b-button>
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'pelatihan_angkatan_edit', params: {id: row.item.slug_path}}"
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
  name: 'PelatihanAngkatanList',
  mixins: [table],
  props: ['pid'],
  data() {
    return {
      pelatihan: {},
      modelName: 'pelatihan_angkatan',
      resourceRoute: 'pelatihan-angkatan',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama_pelatihan',
          label: 'Nama Pelatihan',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama Angkatan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'jadwal',
          label: 'Jadwal',
          class: 'nowrap text-center',
          sortable: true
        },
        {
          key: 'kuota',
          label: 'Kuota Peserta',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'sum_peserta',
          label: 'Jumlah Peserta',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'sum_antrian',
          label: 'Jumlah Antrian',
          class: 'text-center',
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
          label: 'Tanggal Ditambahkan',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   destroy: 'Delete selected Angkatan',
      //   activate: 'Activate selected Angkatan',
      //   deactivate: 'Deactivate selected Angkatan'
      // }
    }
  },
  async created() {
    this.loading = true
    await this.fetchData()
    this.loading = false
  },
  methods: {
    async fetchData() {
      try {
        let { data } = await this.$http.get(
          this.$app.route('admin.pelatihan.show', {
            pelatihan: this.pid
          })
        )
        this.pelatihan = data
      } catch (error) {
        this.$app.error(error)
      }
    },
  }
}
</script>
