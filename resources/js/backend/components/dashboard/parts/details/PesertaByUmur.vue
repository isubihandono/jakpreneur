<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="pt-3 pb-2 card-title">
          Daftar Peserta Berdasarkan Umur
          <div class="mt-2" style="font-size:.85rem;font-weight:600;">{{ age }} tahun</div>
        </h3>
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
        :search-route="'admin.peserta.search'"
        :args-route="{umur:$route.params.umur}"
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
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="photo" slot-scope="row">
            <b-img fluid width="54" :src="row.item.photo" :alt="row.item.nama"></b-img>
          </template>
          <template slot="nama" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="umur" slot-scope="row">
            {{ ageCalc(row.item.tgl_lahir) }}
          </template>
          <template slot="pendamping" slot-scope="row" v-if="!$app.user.is_admin_pasar_jaya">
            <span v-if="row.value !== null">{{ row.value.nama }} ({{ row.value.idphl }})</span>
          </template>
          <template slot="kasatpel" slot-scope="row" v-if="!$app.user.is_admin_pasar_jaya">
            <span v-if="row.value !== null">{{ row.value.nama }} ({{ row.value.nrk }})</span>
          </template>
          <template slot="kota" slot-scope="row" v-if="$app.user.is_admin_pasar_jaya">
            <span v-if="row.item.kabupaten !== null">{{ row.item.kabupaten }}</span>
          </template>
          <template slot="skpd" slot-scope="row">
            <small>
              <read-more more-str="read more" :text="row.item.skpd ? row.item.skpd.nama : row.item.nama" link="#" less-str="read less" :max-chars="25"></read-more>
            </small>
          </template>
          <template slot="tahun_aktif" slot-scope="row">
            {{ row.item.created_at | formatYearOnly }}
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '@/backend/mixins/table'
import enc from '@/backend/mixins/enc'
import moment from 'moment'

export default {
  name: 'PesertaByUmur',
  mixins: [table,enc],
  data() {
    return {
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
          key: 'umur',
          label: 'Umur',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'kabupaten',
          label: 'Kabupaten',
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
          key: 'pendamping',
          label: 'Pendamping',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kasatpel',
          label: 'Kasatpel',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'skpd',
          label: 'SKPD',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tahun_aktif',
          label: 'Tahun',
          class: 'text-center',
          sortable: true
        }
      ],
    }
  },
  computed: {
    age() {
      let param = JSON.parse(this.decryptParams(this.$route.params.umur))
      let max = param.max ? ' - '+param.max : '+'
      return 'Umur : '+param.min+max
    },
    today() {
      return this.$app.currentDate
    }
  },
  methods: {
    ageCalc(date) {
      var years = moment(this.today).diff(date, 'years',false);
      return years+ ' tahun'
    }
  }
}
</script>

<style>

</style>
