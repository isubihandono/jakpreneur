<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pengumuman Rekrutmen</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Rekrutmen Pendamping Sendiri')">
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
        search-route="admin.rekrutmen-seleksi.search-saya"
        delete-route
        action-route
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
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="tgl_published"
          :sort-desc="true"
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
                  <b-badge variant="light">Isi Pengumuman:</b-badge>
                  <p v-html="row.item.isi"></p>
                </b-list-group-item>
                <b-list-group-item>
                  <b-badge variant="light">Keterangan:</b-badge>
                  <p v-html="row.item.keterangan"></p>
                </b-list-group-item>
              </b-list-group>
            </b-collapse>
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
          <template slot="tahapan_rekrutmen" slot-scope="row">
            <span v-if="row.item.tahapan_aktif == null">Menunggu Pengumuman</span>
            <span v-else v-text="row.item.tahapan_aktif.nama"></span>
          </template>
          <template slot="tahun" slot-scope="row">
            {{ row.item.created_at |formatYearOnly }}
          </template>
          <template slot="status_saya" slot-scope="row">
            <b-badge class="p-2" v-if="row.item.status_saya == null">MENUNGGU DIUMUMKAN</b-badge>
            <b-badge class="p-2" variant="success" v-else-if="row.item.status_saya == true">LULUS</b-badge>
            <b-badge class="p-2" variant="danger" v-else>TIDAK LULUS</b-badge>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              size="lg"
              variant="info"
              :to="{name: 'seleksi_saya_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Pengumuman Seleksi"
              class="text-light font-weight-bold mr-1"
            >
              Lihat Detail
            </b-button>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
//daftar pengumuman rekrutmen yang diikuti
//untuk diakses oleh masyarakat dan pendamping

import table from '../../mixins/table'

export default {
  name: 'SeleksiSayaList',
  mixins: [table],
  data() {
    return {
      modelName: 'record',
      resourceRoute: 'rekrutmen-seleksi',
      fields: [
        { key: 'nomor', label: 'No.' },
        {
          key: 'nama',
          label: 'Judul',
          class: 'text-left w3',
          sortable: false
        },
        {
          key: 'nama_skpd',
          label: 'Nama SKPD',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'tahapan_rekrutmen',
          label: 'Tahapan Saat Ini',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'tahun',
          label: 'Tahun',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'status_saya',
          label: 'Status Saya',
          class: 'text-center',
          sortable: false
        },
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
      ],
      actions: null
    }
  },
  created() {
    this.checkBerkas()
  },
  methods: {
    messageInfo() {
      this.$app.swal({
        title: 'Informasi',
        html: 'Silahkan lengkapi berkas administrasi Anda (Surat Lamaran, KTP dan Ijasah).<br>Upload berkas pada menu > <strong>Dokumen Saya</strong>',
        type: 'info'
      })
    },
    async checkBerkas() {
      let url = this.$app.user.is_pendamping ? 'admin.pendamping-dokumen.search' : 'admin.peserta-dok.search';
      let { data } = await this.$http.get(
        this.$app.route(url, this.$app.profil.slug_path)
      )

      if(data.total == 0){
        this.messageInfo()
      }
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
