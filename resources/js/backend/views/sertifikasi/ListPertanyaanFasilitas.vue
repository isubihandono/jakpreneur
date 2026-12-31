<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pertanyaan</h3>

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
        search-route="admin.facility.searchPertanyaan"
        delete-route="admin.facility.destroyPertanyaan"
        action-route="admin.event.batch_action"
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
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="ref_pertanyaan_fasilitas.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox
              :value="true"
              @click.native.stop
              @change="checkedAll($event)"
            ></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox
              class="selector"
              :value="row.item.id"
              v-model="selected"
            ></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="kategori" slot-scope="row">
            <span>
              {{ row.item.nama_kategori.nama }}
            </span>
          </template>
          <template slot="tahun" slot-scope="row">
            <span>
              {{ row.item.tahun }}
            </span>
          </template>
          <template slot="pertanyaan" slot-scope="row">
            <span>
              {{ row.item.pertanyaan }}
            </span>
          </template>
          <template slot="jenis_pertanyaan" slot-scope="row">
            <div>
              <span>
                {{
                  row.item.jenis_jawaban == 'text' ? 'Essay' : 'Pilihan Ganda'
                }}
              </span>
            </div>
          </template>

          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit && !$app.user.is_super_admin"
              size="sm"
              variant="primary"
              :to="{
                name: 'pertanyaan_fasilitas_edit',
                params: { id: row.item.slug_path },
              }"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <b-button
              size="sm"
              variant="info"
              :to="{
                name: 'pertanyaan_fasilitas_detail',
                params: { id: row.item.slug_path },
              }"
              v-b-tooltip.hover
              title="lihat detail"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>
            <b-button
              v-if="row.item.can_delete && !$app.user.is_super_admin"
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
import table from '../../mixins/table'
import moment from 'moment'
import _ from 'lodash'
export default {
  name: 'Sertifikasi',
  filters: {
    uppercase: function (value) {
      if (!value) return ''
      value = value.toString()
      return value.toUpperCase()
    },
  },
  mixins: [table],
  props: ['slugPath'],
  data() {
    return {
      loading: false,
      modelName: 'sertifikasi',
      resourceRoute: 'sertifikasi',
      fields: [
        {
          key: 'actions',
          label: this.$t('labels.actions'),
          class: 'nowrap text-center',
        },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'kategori',
          label: 'Kategori',
          sortable: true,
        },
        {
          key: 'tahun',
          label: 'Tahun',
          sortable: true,
        },
        {
          key: 'pertanyaan',
          label: 'Pertanyaan',
          sortable: false,
        },
        {
          key: 'jenis_pertanyaan',
          label: 'Jenis Pertanyaan',
          sortable: true,
        },
      ],
      actions: null,
    }
  },
  methods: {},
}
</script>

<style scoped>
.card .card {
  box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
  -webkit-box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
  margin: 0;
}

.card .card .card-body {
  padding: 0.75rem 0.75rem;
}
.b-radius {
  border-radius: 1rem;
}
.btn,
.btn:hover {
  color: white !important;
}
.people-label {
  font-size: 0.7rem;
  font-weight: bold;
}
.skpd-small {
  font-size: 0.66rem;
}
</style>
<style lang="scss">
.collapse-pendamping {
  .list-group-item {
    padding: 0.4rem 0.5rem;
  }
}
</style>
