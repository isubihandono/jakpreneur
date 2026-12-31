<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pendamping</h3>
        <div
          class="card-options"
          v-if="this.$app.user.can('Manage Pendamping') || this.$app.user.can('Manage Pendamping SKPD')"
        >
          <b-button
            to="/pendamping/create"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Pendamping"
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
        search-route="admin.pendamping.search"
        delete-route="admin.pendamping.destroy"
        action-route="admin.pendamping.batch_action"
        filter-route="admin.pendamping.filter"
        :args-route="{kasatpel: id}"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
        :filters="true"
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
          <!-- <template slot="HEAD_nama" slot-scope="data">
            <b-dropdown id="ddown-split" @click.stop split :text="data.label" class="m-2">
              <b-dropdown-item @click.stop disabled><input @click.native.stop type="text" value="TEST"></b-dropdown-item>
            </b-dropdown>
          </template> -->
          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="{name: 'peserta_pendamping_list', params: {id: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="nrk" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="kasatpel" slot-scope="row">
            <span v-if="row.value !== null" v-text="row.value.nama"></span> ({{ row.value.nrk }})
          </template>
          <template slot="active" slot-scope="row">
            <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
          </template>
          <template slot="kuota_peserta" slot-scope="row">
            <h5>
              <b-badge pill variant="success" class="p-2">Kuota : {{ row.item.kuota_peserta }}</b-badge>
            </h5>
            <h5 v-if="row.item.kuota_peserta_old">
              <b-badge pill variant="secondary" class="p-2">Kuota (2019) : {{ row.item.kuota_peserta_old }}</b-badge>
            </h5>
          </template>
          <template slot="jumlah_peserta" slot-scope="row">
            <h5>
              <b-badge pill variant="success" class="p-2">Peserta : {{ row.item.jumlah_peserta }}</b-badge>
            </h5>
            <h5 v-if="row.item.jumlah_peserta_old !== null">
              <b-badge pill variant="secondary" class="p-2">Peserta (2019) : {{ row.item.jumlah_peserta_old }}</b-badge>
            </h5>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_view"
              size="sm"
              variant="secondary"
              :to="{name: 'pendamping_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Lihat Pendamping"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>
            <b-button
              size="sm"
              variant="info"
              :to="{name: 'peserta_pendamping_list', params: {id: row.item.slug_path}}"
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
              :to="{name: 'pendamping_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <b-button
              v-if="!row.item.can_delete"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              @click.stop="onDelete(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
            <b-button
              v-if="row.item.can_edit"
              :to="{name: 'pendamping_histori_list', params: {id: row.item.slug_path}}"
              size="sm"
              variant="info"
              v-b-tooltip.hover
              title="Riwayat Pendampingan"
            >
              <i class="fe fe-clock"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../mixins/table'

export default {
  name: 'PendampingList',
  mixins: [table],
  props: ['id'], //kasatpel id in slug_path format
  data() {
    return {
      modelName: 'pendamping',
      resourceRoute: 'pendamping',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap text-center' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'active',
          label: 'Aktif',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'photo',
          label: 'Foto Profil',
          class: 'text-center'
        },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'idphl',
          label: 'ID PHL/NIK',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_skpd',
          label: 'SKPD',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'email',
          label: 'Email',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Telepon',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kuota_peserta',
          label: 'Kuota Peserta',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'jumlah_peserta',
          label: 'Jumlah Peserta',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'kasatpel',
          label: 'Kasatpel Koordinator',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'created_at',
          label: 'Tanggal Didaftarkan',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   // destroy: 'Delete selected Pendamping',
      //   activate: 'Activate selected Pendamping',
      //   deactivate: 'Deactivate selected Pendamping'
      // }
    }
  }
}
</script>
