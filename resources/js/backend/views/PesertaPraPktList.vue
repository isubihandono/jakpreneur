<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta Pra-PKT</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Peserta SKPD')">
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
        search-route="admin.peserta-prapkt.search"
        delete-route="admin.peserta-prapkt.destroy"
        action-route="admin.peserta-prapkt.batch_action"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="!$app.user.is_admin_bpk ? true : false"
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
          <template slot="HEAD_checkbox" slot-scope="data" v-if="!$app.user.is_admin_bpk">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row" v-if="!$app.user.is_admin_bpk">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nik" slot-scope="row">
            <span v-if="$app.user.is_admin_bpk">{{ getRowNik(row.value) }}</span>
            <span v-text="row.value" v-else></span>
          </template>
          <template slot="ponsel" slot-scope="row">
            <span v-if="$app.user.is_admin_bpk">{{ getRowPonsel(row.value) }}</span>
            <span v-text="row.value" v-else></span>
          </template>
          <template slot="urutan_tahapan" slot-scope="row">
            <b-form-select v-model="row.value" @change="updateTahapan(row.item,$event)" :options="tks[row.item.kelompok_sasaran_id]"></b-form-select>
            <ve-loading :active="false" spinner="bar-fade-scale" duration="1.0"></ve-loading>
          </template>
          <template slot="active" slot-scope="row">
            <b-badge :variant="`${row.item.is_active == 1 ? 'success' : 'secondary'}`">
              {{ row.item.is_active == 1 ? 'Aktif' : 'Tidak Aktif' }}
            </b-badge>
            <template v-if="row.item.is_active == 0">
              <div class="keterangan-nonaktif">
                <div class="title">Keterangan:</div>
                <div class="text-description">{{ row.item.keterangan }}</div>
              </div>
            </template>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              variant="secondary"
              :to="{name: 'peserta_prapkt_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Lihat Peserta"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'peserta_prapkt_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../mixins/table'
import { PENCARI_KERJA,WIRAUSAHA_BARU,WIRAUSAHA_NAIK_KELAS } from '../reference/enum'
export default {
  name: 'PesertaPraPktList',
  mixins: [table],
  data() {
    return {
      tks: {},  //tahapan kelompok sasaran
      modelName: 'peserta_prapkt',
      resourceRoute: 'peserta-prapkt',
      fields_all: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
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
          key: 'nama_kelompok_sasaran',
          label: 'Kelompok Sasaran',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_tahapan',
          label: 'Tahapan',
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
          key: 'nama_kab',
          label: 'Kodya',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'nama_kec',
          label: 'Kecamatan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'nama_kel',
          label: 'Kelurahan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'active',
          label: 'Aktif',
          class: 'text-left',
          sortable: false
        },
      ],
      field_admin_bpk: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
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
          key: 'nama_kelompok_sasaran',
          label: 'Kelompok Sasaran',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_tahapan',
          label: 'Tahapan Sekarang',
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
          key: 'nama_kab',
          label: 'Kodya',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'nama_kec',
          label: 'Kecamatan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'nama_kel',
          label: 'Kelurahan',
          class: 'text-left',
          sortable: true
        },
      ],
      action_admin_bpk: null,
      action_all: {
        up: 'Naik Tahapan',
        down: 'Turun Tahapan',
      }
    }
  },
  computed: {
    actions: function() {
      if (this.$app.user.is_admin_bpk) return this.action_admin_bpk
      return this.action_all
    },
    fields: function() {
      if (this.$app.user.is_admin_bpk) return this.field_admin_bpk
      return this.fields_all
    }
  },
  async created() {

    let p1 = await this.$http.get(
      this.$app.route('api.dashboard.tahapan_kelompok_sasaran', { kelompok_sasaran:PENCARI_KERJA })
    )
    this.tks[PENCARI_KERJA] = p1.data

    let p2 = await this.$http.get(
      this.$app.route('api.dashboard.tahapan_kelompok_sasaran', { kelompok_sasaran:WIRAUSAHA_BARU })
    )
    this.tks[WIRAUSAHA_BARU] = p2.data

    let p3 = await this.$http.get(
      this.$app.route('api.dashboard.tahapan_kelompok_sasaran', { kelompok_sasaran:WIRAUSAHA_NAIK_KELAS })
    )
    this.tks[WIRAUSAHA_NAIK_KELAS] = p3.data

  },
  methods: {
    updateTahapan(item,value) {
      setTimeout(function(){
        //hanya untuk contoh
      },2700)
    },
    getRowNik(item){
      let lastNik = item.substr(item.length - 4);
      let nik = item.replace(lastNik, '****');
      return nik
    },
    getRowPonsel(item){
      let lastPonsel = item.substr(item.length - 4);
      let ponsel = item.replace(lastPonsel, '****');
      return ponsel
    }

  }
}
</script>
<style lang="scss">
.keterangan-nonaktif {
  border-radius: .6rem;
  background-color: var(--white);
  padding: .6rem;
  margin-top: .4rem;
  .title {
    font-size: .7rem;
    font-weight: 500;
    margin-bottom: .3rem;
  }
  .text-description {
    font-size: .7rem;
  }
}
</style>
