<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Status Fasilitasi Usaha</h3>
        <div class="card-options" v-if="this.$app.user.can('Fasilitas Usaha')">
          <!-- <b-button
            to="/fasilitas-usaha/create"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Admin"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button> -->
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
        search-route="admin.fasilitas-usaha.search"
        delete-route="admin.fasilitas-usaha.destroy"
        action-route="admin.fasilitas-usaha.batch_action"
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
          :stacked="stacked"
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
          <template slot="photo" slot-scope="row">
            <b-img fluid :src="row.item.photo" :alt="row.item.nama"></b-img>
          </template>
          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="{name: 'fasilitas_usaha_edit', params: {id: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="nrk" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <!-- <template slot="active" slot-scope="row">
            <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
          </template> -->
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_view"
              size="sm"
              variant="secondary"
              :to="{name: 'fasilitas_usaha_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Lihat Fasilitas Usaha"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'fasilita_susaha_edit', params: {id: row.item.slug_path}}"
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
  name: 'FasilitasUsahaList',
  mixins: [table],
  data() {
    return {
      modelName: 'fasilitas_usaha',
      resourceRoute: 'fasilitas-usaha',
      fields: [
        //{ key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        // {
        //   key: 'active',
        //   label: 'Aktif',
        //   class: 'text-center',
        //   sortable: true
        // },

        {
          key: 'photo',
          label: 'Foto Profil',
          class: 'text-center'
        },
        {
          key: 'no_kios',
          label: 'No Kios',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'nama_penyewa',
          label: 'Nama Penyewa',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'No. HP',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kode_lokasi',
          label: 'Kode Lokasi',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'lokasi_usaha',
          label: 'Lokasi Usaha',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kota_administrasi',
          label: 'Kota Administrasi',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'keterangan',
          label: 'Keterangan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'status_sewa',
          label: 'Status Sewa',
          class: 'text-center',
          sortable: true
        },
      ],
      actions: null
    }
  }
}
</script>
