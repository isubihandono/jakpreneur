<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pengumuman Rekrutmen</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Rekrutmen Pendamping SKPD')">
          <b-button
            :to="{name: 'seleksi_create'}"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Pengumuman Rekrutmen"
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
        search-route="admin.rekrutmen-seleksi.search"
        delete-route="admin.rekrutmen-seleksi.destroy"
        action-route
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="false"
        :search="true"
        :export-data="false"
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
          <template slot="catatan" slot-scope="row">
            <span v-html="row.item.catatan"></span>
          </template>
          <template slot="nama" slot-scope="row">
            <b-button class="text-left" v-b-toggle="'collapse-'+row.index" variant="light">
              <span v-text="row.value"></span>
              <b-badge variant="light" size="xs" class="text-info">lihat detail <i class="fe fe-chevron-down"></i></b-badge>
            </b-button>
            <b-collapse :id="'collapse-' + row.index" class="mt-2">
              <b-list-group>
                <b-list-group-item>
                  <b-badge variant="light">Text Rekrutmen:</b-badge>
                  <p v-html="row.item.isi"></p>
                </b-list-group-item>
                <b-list-group-item>
                  <b-badge variant="light">Keterangan:</b-badge>
                  <p v-html="row.item.keterangan"></p>
                </b-list-group-item>
                <!-- <b-list-group-item>
                  <b-badge variant="light">Tanggal Mulai Ditampilkan:</b-badge>
                  <span>{{ row.item.tgl_published | formatDate }}</span>
                </b-list-group-item>
                <b-list-group-item>
                  <b-badge variant="light">Tanggal Selesai Ditampilkan:</b-badge>
                  <span>{{ row.item.tgl_unpublished | formatDate }}</span>
                </b-list-group-item> -->
                <!-- <b-list-group-item>
                  <b-badge variant="light">Catatan:</b-badge>
                  <span v-html="row.item.catatan"></span>
                </b-list-group-item> -->
              </b-list-group>
            </b-collapse>
          </template>
          <template slot="tgl_published" slot-scope="row">{{ row.value | formatDateShort }}</template>
          <template slot="tgl_unpublished" slot-scope="row">{{ row.value | formatDateShort }}</template>
          <template slot="created_at" slot-scope="row">{{ row.value | formatDate }}</template>
          <template slot="published" slot-scope="row">
            <c-switch
              v-if="row.item.published !== null"
              :ref="'published_' + row.item.id"
              :checked="row.item.published"
              :disabled="row.item.published"
              @change="onPublishToggle(row.item)"
            ></c-switch>
            <b-badge v-else>Dalam Proses</b-badge>
          </template>
          <template slot="file" slot-scope="row">
            <a
              class="btn btn-lg btn-info"
              :href="row.item.file_url"
              :title="row.item.file_name"
              role="button"
            >
              <i class="fe fe-file-text"></i>
            </a>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="warning"
              :to="{name:'seleksi_tahapan_list', params:{sid:row.item.slug_path}}"
              v-b-tooltip.hover
              title="Edit Tahapan"
              class="mr-1"
            >
              <i class="fe fe-calendar text-white"></i>
            </b-button>
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'seleksi_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit text-white"></i>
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
              v-if="allowApprove(row.item)"
              size="sm"
              variant="info"
              :to="{name: 'seleksi_request_publish', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Permintaan Persetujuan Ditampilkan"
            >
              <i class="fe fe-check"></i>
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
  name: 'SeleksiList',
  mixins: [table],
  data() {
    return {
      modelName: 'record',
      resourceRoute: 'rekrutmen-seleksi',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Judul',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'catatan',
          label: 'Catatan Persetujuan',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'file',
          label: 'File',
          sortable: false
        },
        // {
        //   key: 'keterangan',
        //   label: 'Keterangan',
        //   class: 'text-left w3',
        //   sortable: false
        // },
        {
          key: 'tgl_published',
          label: 'Mulai Ditampilkan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tgl_unpublished',
          label: 'Selesai Ditampilkan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'created_at',
          label: 'Tgl Input',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'published',
          label: 'Ditampilkan',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
    }
  },
  methods: {
    allowApprove(item) {
      return item.has_tahapan && item.published == false
    },
    onPublishToggle(item) {
      if (!item.has_tahapan) {
        this.$app.alert.warning('Tahapan seleksi belum ada. Silahkan input tahapan terlebih dahulu!')
        this.$nextTick(function() {
          this.$refs['published_'+item.id].$el.querySelectorAll('input')[0].checked = false
        })
        return false
      }
      if (item.published == false && item.has_tahapan) {
        this.$router.push({
          name: 'seleksi_request_publish',
          params: { id: item.slug_path }
        })
      }
      return false
    }
  }
}
</script>

<style>
.w1 {
  min-width: 132px !important;
}
.w2 {
  min-width: 264px !important;
}
.w3 {
  min-width: 396px !important;
}
</style>
