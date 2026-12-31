<template>
  <div class="container">
    <template v-if="$app.recruitment">
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <section class="pt-3 pb-2">
        <div class="container">
          <div class="page-title text-center" style="width: 100%;">
            <h2 class="jakpreneur-color mb-1">DAFTAR PENGUMUMAN REKRUTMEN</h2>
            <h3 class="jakpreneur-color">PENDAMPING JAKPRENEUR</h3>
          </div>
        </div>
      </section>
      <section id="page-content" class="page-title-center" style="padding-top:25px;">
        <div class="container">
          <div class="mb-4 float-right font-weight-bold">
            <b-link target="_blank" to="/pedoman/rekrutmen/pentunjuk-untuk-partisipan.pdf" class="jakpreneur-color">
              <fa-icon icon="question-circle" style="font-size:1.3rem; animation: shake-animation 4.72s ease infinite;transform-origin: 50% 50%;"></fa-icon> <span>Petunjuk penggunaan</span>
            </b-link>
          </div>
          <b-card class="table-responsive">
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
              <template slot="nama_skpd" slot-scope="row">
                <span v-text="row.item.skpd.nama"></span>
              </template>
              <template slot="tahapan_aktif" slot-scope="row">
                <span v-text="row.item.tahapan_aktif.nama"></span>
              </template>
              <template slot="status_registrasi" slot-scope="row">
                <h3 v-if="row.item.status_registrasi == 'Buka'"><b-badge pill class="p-2" variant="success">{{ row.value }}</b-badge></h3>
                <h3 v-else><b-badge pill class="p-2" variant="danger">{{ row.value }}</b-badge></h3>
              </template>
              <template slot="actions" slot-scope="row">
                <b-button
                  size="md"
                  variant="warning"
                  :to="{name:'rekrutmen_detail', params:{id:row.item.slug_path}}"
                  class="mr-1"
                >Lihat Detail</b-button>
              </template>
            </b-table>
          </b-card>
        </div>
      </section>
    </template>
    <template v-else>
      <section id="page-content" class="page-title-center">
        <b-container>
          <div class="text-center pb-4">
            <error-message
              code="Mohon maaf"
              message="Saat ini, Rekrutment Pendamping Jakpreneur belum di buka"
              :font-size="20"
              image="/assets/jakpreneur/male-mask.png"
              :image-size="95"
            ></error-message>
          </div>
        </b-container>
      </section>
    </template>
    <Pengumuman announcement-code="rekrutmen" type-modal="1"></Pengumuman>
  </div>
</template>

<script>
import Pengumuman from './modals/Pengumuman'

export default {
  name: 'RekrutmenList',
  components: {Pengumuman},
  data() {
    return {
      stacked: false,
      loading: false,
      announcement: this.$app.announcement,
      fields: [
        { key: 'nomor', label: 'No', class: 'text-right' },
        {
          key: 'nama',
          label: 'Judul Rekrutmen',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'nama_skpd',
          label: 'SKPD',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'tahapan_aktif',
          label: 'Tahapan Saat Ini',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'status_registrasi',
          label: 'Status Registrasi',
          class: 'text-center',
          sortable: false
        },
        { key: 'actions', label: 'Tombol Aksi', class: 'nowrap' }
      ]
    }
  },
  mounted() {
    let winsize = window.innerWidth
    if (winsize < 430) {
      this.stacked = true
    }
  },
  methods: {
    dataLoadProvider(ctx) {
      return this.loadData(ctx.sortBy, ctx.sortDesc)
    },
    onContextChanged() {
      return this.$refs.datatable.refresh()
    },
    getRowNumber(index) {
      return index + 1
    },
    async loadData(sortBy, sortDesc) {
      try {
        this.loading = true
        let routing = this.$app.route('api.rekrutmen-seleksi.list-published')
        let { data } = await this.$http.get(routing)

        this.loading = false
        return data
      } catch (e) {
        this.$app.error(e)
        this.loading = false
        return []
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
  min-width: 244px !important;
}
.w3 {
  min-width: 296px !important;
}
</style>
