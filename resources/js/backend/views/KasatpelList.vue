<template>
  <div>
    <b-col lg="12">
      <b-card>
        <div class="d-flex align-items-center">
          <div class="mr-3 small">
            Filter Tugas :
          </div>
          <b-form-select v-model="filterIsTugas" :options="filtersOptIsTugas" class="w-25" value-field="is_tugas"></b-form-select>
        </div>
      </b-card>
    </b-col>

    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Kasatpel</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Kasatpel SKPD')">
          <b-button
            to="/kasatpel/create"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Kasatpel"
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
        search-route="admin.kasatpel.search"
        delete-route="admin.kasatpel.destroy"
        action-route="admin.kasatpel.batch_action"
        :args-route="{is_tugas: filterIsTugas}"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
      >
        <template slot="filteristugas">
          <div v-if="!this.$app.user.is_super_admin && this.$app.profil.skpd.is_skpd == 1 && this.$app.profil.skpd.active == 0">
            <b-form-group label="Filter" label-for="filter">
              <b-form-select
                v-model="filterIsTugas"
                :options="filtersOptIsTugas"
                value-field="is_tugas"
                text-field="text"
              ></b-form-select>
            </b-form-group>
          </div>
        </template>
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
              :to="{name: 'pendamping_list', params: {id: row.item.slug_path}}"
              v-text="row.item.nama"
            ></router-link>
            <span v-else v-text="row.value"></span>
            <h5>
              <b-badge pill variant="success" class="p-2">Tugas : {{ row.item.is_tugas }}</b-badge>
            </h5>
          </template>
          <template slot="nrk" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
          </template>
          <template slot="created_at" slot-scope="row">
            <h6 v-b-toggle="'collapse-kecamatan-'+row.item.slug_path" style="cursor:pointer;">
              <b-badge variant="light">
                Lihat Kecamatan <i class="fe fe-chevron-down"></i>
              </b-badge>
            </h6>
            <b-collapse :id="`collapse-kecamatan-${row.item.slug_path}`" class="collapse-kecamatan mt-2">
              <b-list-group>
                <template v-for="(kec, key) in row.item.kecamatan_name">
                  <b-list-group-item style="border: transparent;" :key="key">
                    <h5 :key="key"><span class="badge p-2 badge-success badge-pill">{{ kec.nama }}</span></h5>
                  </b-list-group-item>
                </template>
              </b-list-group>
            </b-collapse>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_view"
              size="sm"
              variant="secondary"
              :to="{name: 'kasatpel_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Lihat Kasatpel"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>
            <b-button
              size="sm"
              variant="info"
              :to="{name: 'pendamping_list', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Pengaturan Pendamping"
              class="mr-1"
            >
              <i class="fe fe-users"></i>
            </b-button>
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'kasatpel_edit', params: {id: row.item.slug_path}}"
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
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../mixins/table'

export default {
  name: 'KasatpelList',
  mixins: [table],
  data() {
    return {
      loadingData: false,
      modelName: 'kasatpel',
      resourceRoute: 'kasatpel',
      filterIsTugas:null,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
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
          key: 'nrk',
          label: 'NIK',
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
          key: 'created_at',
          label: 'Kecamatan',
          class: 'text-center',
          sortable: true
        }
        // ,
        // {
        //   key: 'is_tugas',
        //   label: 'Tugas',
        //   class: 'text-center',
        //   sortable: true
        // }
      ],
      actions: null,
      filtersistugas : 'all',
      filtersOptIsTugas: [
        { is_tugas: null, text: "Filter Tugas"},
        { is_tugas: 0, text: "Kasatpel"},
        { is_tugas: 1, text: "Kasatpel Dinas" },
        { is_tugas: 2, text: "Pendamping Dinas" },
      ],
      args: {}
      // actions: {
      //   // destroy: 'Delete selected Kasatpel',
      //   activate: 'Activate selected Kasatpel',
      //   deactivate: 'Deactivate selected Kasatpel'
      // }
    }
  },
  watch: {
    filterIsTugas: {
      handler(data){
        this.onFilterIsTugas(data);
      }
    }
  },
  methods: {
   onFilterIsTugas(data){
      this.filterIsTugas = data
      this.onContextChanged()
    }
  },

}
</script>

<style lang="scss">
  #collapse-kecamatan {
    .list-group-item {
      padding: .4rem .5rem;
      border: transparent!;
    }
  }
