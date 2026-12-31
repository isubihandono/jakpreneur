<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Permintaan Tampilkan Pengumuman Rekrutmen</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Rekrutmen Pendamping SKPD')">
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
        search-route="admin.rekrutmen-seleksi.search-publishing"
        delete-route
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
                <b-list-group-item>
                  <b-badge variant="light">Tanggal Mulai Ditampilkan:</b-badge>
                  <span>{{ row.item.tgl_published | formatDate }}</span>
                </b-list-group-item>
                <b-list-group-item>
                  <b-badge variant="light">Tanggal Selesai Ditampilkan:</b-badge>
                  <span>{{ row.item.tgl_unpublished | formatDate }}</span>
                </b-list-group-item>
              </b-list-group>
            </b-collapse>
          </template>
          <template slot="published" slot-scope="row">
            <c-switch
              v-if="row.item.published !== null"
              :ref="'published_' + row.item.id"
              :checked="row.item.published"
              :disabled="row.item.published"
              @change="onPublishToggle(row.item)"
            ></c-switch>
            <b-button
              v-else
              size="sm"
              variant="primary"
              :to="{name: 'seleksi_publishing_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              class="mr-1"
            >Proses Permintaan</b-button>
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
              variant="primary"
              :to="{name: 'seleksi_publishing_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Publish Pengumuman Rekrutmen"
              class="mr-1"
            >
              <i class="fe fe-edit text-white"></i>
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
  name: 'SeleksiPublishingList',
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
          key: 'file',
          label: 'File',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tgl Ditambahkan',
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
    onPublishToggle(item) {
      if (!item.has_tahapan) {
        this.$app.alert.warning(
          'Tahapan seleksi belum ada. Silahkan input tahapan terlebih dahulu!'
        )
        this.$nextTick(function() {
          this.$refs['published_' + item.id].$el.querySelectorAll(
            'input'
          )[0].checked = false
        })
        return false
      }
      if (item.published == false && item.has_tahapan) {
        this.$router.push({
          name: 'seleksi_published',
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
