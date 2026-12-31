<template>
  <div>
    <pemberkasan-verified v-if="$app.user.is_kasatpel"></pemberkasan-verified>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pelatihan Mundur</h3>
        <div class="card-options">
          <b-button
            v-if="this.$app.user.is_admin_skpd"
            :to="{name: 'pelatihan_mundur_create'}"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Pelatihan Mundur"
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
        search-route="admin.pelatihan-mundur.search"
        delete-route="admin.pelatihan-mundur.destroy"
        action-route="admin.pelatihan-mundur.batch_action"
        :length-change="true"
        :paging="true"
        :infos="false"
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
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>

          <template slot="pelatihan" slot-scope="row">
            <span>{{ row.item.pelatihan.nama }}</span>
          </template>
          <template slot="pelatihanangkatan" slot-scope="row">
            <span>{{ row.item.pelatihanangkatan.nama }}</span>
          </template>
          <template slot="pemberkasan_mulai" slot-scope="row">
            <div>{{ row.item.pemberkasan_mulai | dateFmt('LL') }}</div>
            <b-badge variant="primary"><i class="fe fe-arrow-down"></i></b-badge>
            <div>{{ row.item.pemberkasan_mulai_new | dateFmt('LL') }}</div>
          </template>
          <template slot="pemberkasan_selesai" slot-scope="row">
            <div>{{ row.item.pemberkasan_selesai | dateFmt('LL') }}</div>
            <b-badge variant="primary"><i class="fe fe-arrow-down"></i></b-badge>
            <div>{{ row.item.pemberkasan_selesai_new | dateFmt('LL') }}</div>
          </template>
          <template slot="pelatihan_mulai" slot-scope="row">
            <div>{{ row.item.pelatihan_mulai | dateFmt('LL') }}</div>
            <b-badge variant="primary"><i class="fe fe-arrow-down"></i></b-badge>
            <div>{{ row.item.pelatihan_mulai_new | dateFmt('LL') }}</div>
          </template>
          <template slot="pelatihan_selesai" slot-scope="row">
            <div>{{ row.item.pelatihan_selesai | dateFmt('LL') }}</div>
            <b-badge variant="primary"><i class="fe fe-arrow-down"></i></b-badge>
            <div>{{ row.item.pelatihan_selesai_new | dateFmt('LL') }}</div>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at | dateFmt }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_view"
              size="sm"
              variant="warning"
              :to="{name: 'pelatihan_angkatan', params: {pid: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Jadwal Pelatihan"
              class="mr-1"
            >
              <i class="fe fe-calendar"></i>
            </b-button>
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'pelatihan_edit', params: {id: row.item.slug_path}}"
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
import moment from 'moment'

export default {
  name: 'PelatihanMundurList',
  filters: {
    dateFmt: function (date, format = 'LL LT') {
      moment.locale('id');
      return moment(date).format(format);
    }
  },
  mixins: [table],
  data() {
    return {
      modelName: 'pelatihan',
      resourceRoute: 'pelatihan',
      fields: [
        { key: 'nomor', label: '#' },
        {
          key: 'pelatihan',
          label: 'Nama Pelatihan',
          sortable: false
        },
        {
          key: 'pelatihanangkatan',
          label: 'Angkatan',
          sortable: true
        },
        {
          key: 'pemberkasan_mulai',
          label: 'Berkas Mulai',
          sortable: false
        },
        {
          key: 'pemberkasan_selesai',
          label: 'Berkas Selesai',
          sortable: false
        },
        {
          key: 'pelatihan_mulai',
          label: 'Pelatihan Mulai',
          sortable: false
        },
        {
          key: 'pelatihan_selesai',
          label: 'Pelatihan Selesai',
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
      //   destroy: 'Delete selected Pelatihan',
      //   activate: 'Activate selected Pelatihan',
      //   deactivate: 'Deactivate selected Pelatihan'
      // }
    }
  }
}
</script>

<style scoped>
  .card .card {
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    -webkit-box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    margin: 0;
  }

  .card .card .card-body{
    padding: 0.75rem 0.75rem;
  }
</style>
