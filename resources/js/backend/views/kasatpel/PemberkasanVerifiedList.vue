<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta yang Belum diset Jadwal Pelatihan dan Pendamping</h3>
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
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.pemberkasan-verified.search"
        delete-route="admin.pemberkasan-verified.destroy"
        :action-route="{name: 'jadwal_pendamping_peserta'}"
        :args-route="{pelatihan: pelatihan}"
        :actions="actions"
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
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nama" slot-scope="row">
            <span v-text="row.item.peserta.nama"></span>
          </template>
          <template slot="email" slot-scope="row">
            <span v-text="row.item.peserta.email"></span>
          </template>
          <template slot="ponsel" slot-scope="row">
            <span v-text="row.item.peserta.ponsel"></span>
          </template>
          <template slot="alamat" slot-scope="row">
            <span v-text="row.item.peserta.alamat"></span>
          </template>
          <template slot="kecamatan" slot-scope="row">
            <span v-text="row.item.peserta.kecamatan"></span>
          </template>
          <template slot="status_verifikasi" slot-scope="row">
            <b-badge :variant="statusVariant(row.item.berkas)" class="text-uppercase" v-text="row.item.berkas !== null ? row.item.berkas.status : 'Belum Diverifikasi'"></b-badge>
          </template>
          <template slot="nik" slot-scope="row">
            <span v-text="row.item.peserta.nik"></span>
          </template>
          <template slot="pelatihan" slot-scope="row">
            <span v-text="row.value.nama"></span>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              variant="primary"
              :to="{name: 'jadwal_pendamping_peserta', params: {action: row.item.slug_path, ids: [row.item.id]}}"
              v-b-tooltip.hover
              title="Set Jadwal Pelatihan"
              class="text-uppercase shadow mr-1"
            >
              <i class="fe fe-bookmark"></i> Set Jadwal dan Pendamping
            </b-button>
            <!-- <b-button
              v-if="row.item.berkas != null"
              size="sm"
              class="text-uppercase shadow mr-1"
              variant="danger"
              v-b-tooltip.hover
              title="Hapus Verifikasi Pemberkasan"
              @click.stop="onDelete(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i> Hapus
            </b-button> -->
          </template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
export default {
  name: 'PemberkasanVerifiedList',
  props: ['pelatihan'], //pelatihan_id in slug_path format
  data() {
    return {
      selected: [],
      selectAll: false,
      showedItems: [],
      fields: [
        // { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'checkbox' },
        {
          key: 'pelatihan',
          label: 'Nama Pelatihan',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'alamat',
          label: 'Alamat',
          sortable: true
        },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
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
          label: 'Tanggal Mendaftar',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: {
        O6JUaI9XgE4fiv86: 'Set Jadwal dan Pendamping',
        // approve: 'Diterima Peserta Pelatihan Tersebut',
        // reject: 'Ditolak Peserta Pelatihan Tersebut'
      }
    }
  },
  methods: {
    dataLoadProvider(ctx) {
      return this.$refs.datasource.loadData(ctx.sortBy, ctx.sortDesc)
    },
    onContextChanged() {
      return this.$refs.datatable.refresh()
    },
    onDelete(id) {
      this.$refs.datasource.deleteRow({ verifikasi_pemberkasan: id })
    },
    onActiveToggle(id) {
      this.$http
        .post(this.$app.route('admin.peserta.active', { peserta: id }))
        .catch(error => {
          this.$app.error(error)
        })
    },
    checkedAll(e) {
      if (e) {
        this.showedItems.forEach(item => {
          this.selected.push(item.id)
        })
      } else {
        this.selected = []
      }
    },
    statusVariant(s) {
      if (s === null) return 'secondary'
      if (s.status == 'menunggu') return "secondary"
      if (s.status == 'verifikasi_diterima') return 'success'
      if (s.status == 'verifikasi_ditolak') return 'danger'
      return 'light'
    }
  }
}
</script>
