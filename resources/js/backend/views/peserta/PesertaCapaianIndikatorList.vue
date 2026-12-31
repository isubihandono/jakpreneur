<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta Capaian</h3>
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
        search-route="admin.peserta.capaian_indikator"
        delete-route="admin.peserta.destroy"
        action-route="admin.peserta.batch_action"
        :args-route="params"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="true"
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
            <div v-if="row.item.pelatihan">
              <b-btn variant="light" v-b-toggle="'pelatihan'+row.index" class="m-1 text-dark">
                {{ row.value }}
                <i class="fe fe-chevrons-down"></i>
              </b-btn>
              <b-collapse :id="'pelatihan'+row.index">
                <b-card no-body class="bg-light shadow">
                  <div class="p-2 lext-left">
                    <b-badge
                      v-if="row.item.pelatihan.pelatihan"
                      variant="light"
                      class="text-dark text-left"
                    >Kelompok Sasaran: {{ row.item.kelompok_sasaran }}</b-badge>
                    <b-badge
                      v-if="row.item.pelatihan.pelatihan"
                      variant="light"
                      class="text-dark text-left"
                    >Pelatihan: {{ row.item.pelatihan.pelatihan.nama }}</b-badge>
                    <b-badge
                      v-if="row.item.pelatihan.angkatan"
                      variant="light"
                      class="text-dark text-left"
                    >Angkatan: {{ row.item.pelatihan.angkatan.nama }}</b-badge>
                    <b-badge
                      v-if="row.item.pelatihan.angkatan"
                      variant="light"
                      class="text-dark text-left"
                    >Jadwal: {{ row.item.pelatihan.angkatan.mulai }} s/d {{ row.item.pelatihan.angkatan.selesai }}</b-badge>
                  </div>
                </b-card>
              </b-collapse>
            </div>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="nik" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="kelompok_sasaran" slot-scope="row">
            {{ row.item.kelompok_sasaran ? row.item.kelompok_sasaran : row.item.nama_kelompok_sasaran }}
          </template>
          <template slot="skpd" slot-scope="row">
            <read-more more-str="read more" :text="row.item.skpd ? row.item.skpd.nama : row.item.nama_skpd" link="#" less-str="read less" :max-chars="25"></read-more>
          </template>
          <template slot="omset" slot-scope="row">
            <span class="h6 text-danger">{{ sumIndikator(row.item, 'omset') | currency }}</span>
          </template>
          <template slot="aset" slot-scope="row">
            <span class="h6 text-primary">{{ sumIndikator(row.item, 'aset') | currency }}</span>
          </template>
          <template slot="tenaga_kerja" slot-scope="row">
            <span class="h6 text-success">{{ sumIndikator(row.item, 'tenaga_kerja') }} Orang</span>
          </template>
          <template slot="pendamping" slot-scope="row">
            <span v-if="row.value">{{ row.value.nama }} ({{ row.value.idphl }})</span>
          </template>
          <template slot="kasatpel" slot-scope="row">
            <span v-if="row.value">{{ row.value.nama }} ({{ row.value.nrk }})</span>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="creator" slot-scope="row">
            <span v-if="row.item.creator">{{ row.item.creator.name }} ({{ row.item.creator.username }})</span>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'
import _ from 'lodash'

export default {
  name: 'PesertaCapaianIndikatorList',
  mixins: [table],
  props: ['args'],
  data() {
    return {
      params: {},
      modelName: 'peserta',
      resourceRoute: 'peserta',
      fields: [
        { key: 'nomor', label: '#' },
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
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'omset',
          label: 'Omset',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'aset',
          label: 'Aset',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'tenaga_kerja',
          label: 'Tenaga Kerja',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Telepon',
          class: 'text-center',
          sortable: true
        },
        // {
        //   key: 'pendamping',
        //   label: 'Pendamping',
        //   class: 'text-center',
        //   sortable: true
        // },
        // {
        //   key: 'kasatpel',
        //   label: 'Kasatpel',
        //   class: 'text-center',
        //   sortable: true
        // },
        {
          key: 'kelompok_sasaran',
          label: 'Kelompok Sasaran',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'skpd',
          label: 'SKPD',
          class: 'text-center',
          sortable: true
        },
      ],
      actions: null
    }
  },
  created() {
    this.params = {params: this.args}
  },
  methods: {
    sumIndikator(item, jenis) {
      let indikator_keberhasilan = item.indikator_keberhasilan ? item.indikator_keberhasilan : null

      const indikator = _.filter(indikator_keberhasilan, { 'jenis_indikator': jenis, 'is_validated': 1 });
      const total = _.sumBy(indikator, function(o) { return o.nilai; });

      if(jenis === 'omset') {
        if(indikator.length) return Number(total)

        return 0
      }

      // karena aset & tenaga kerja di ambil yang terakhir jadi cari max date
      if(jenis === 'aset') {
        if(indikator.length){
          const aset_maxdate = _.maxBy(indikator, function(o) { return o.tanggal_input; });
          const res_aset_maxdate = _.filter(indikator, ['tanggal_input', aset_maxdate.tanggal_input]);
          const sum_aset = _.maxBy(res_aset_maxdate, function(o) { return o.jenis_input; });

          return Number(sum_aset.nilai);
        }
        return 0
      }

      if(jenis === 'tenaga_kerja') {
        if(indikator.length){
          const tk_maxdate = _.maxBy(indikator, function(o) { return o.tanggal_input; });
          const res_tk_maxdate = _.filter(indikator, ['tanggal_input', tk_maxdate.tanggal_input]);
          const sum_tk = _.maxBy(res_tk_maxdate, function(o) { return o.jenis_input; });

          return Number(sum_tk.nilai)
        }
        return 0
      }
    }
  }
}
</script>
