<template>
  <div>
    <pemberkasan-verified v-if="$app.user.is_kasatpel"></pemberkasan-verified>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Tahapan Mundur</h3>
        <div class="card-options">
          <b-button
            v-if="this.$app.user.is_admin_skpd"
            @click="gotoTahapanMundur()"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Tahapan Mundur"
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
        search-route="admin.tahapan.search_tahapan_mundur"
        delete-route="admin.tahapan.destroy"
        action-route="admin.tahapan.batch_action"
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

          <template slot="jenis_tahapan" slot-scope="row">
            <span>{{ row.item.jenis_tahapan=='naik_tahapan' ? 'Naik Tahapan' : 'Turun Tahapan' }}</span>
          </template>

          <template slot="tanggal_ditambahkan" slot-scope="row">{{ row.item.tanggal_ditambahkan | dateFmt('LL') }}</template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'
import moment from 'moment'

export default {
  name: 'TahapanList',
  filters: {
    dateFmt: function (date, format = 'LL LT') {
      moment.locale('id');
      return moment(date).format(format);
    }
  },
  mixins: [table],
  data() {
    return {
      modelName: 'tahapan',
      resourceRoute: 'tahapan',
      fields: [
        // { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Peserta',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: false
        },
        {
          key: 'pelatihan',
          label: 'Nama Pelatihan',
          sortable: true
        },
        {
          key: 'pelatihanangkatan',
          label: 'Angkatan',
          sortable: true
        },
        {
          key: 'jenis_tahapan',
          label: 'Jenis Tahapan',
          sortable: false
        },
        {
          key: 'tahapan_dari',
          label: 'Dari Tahapan',
          sortable: false
        },
        {
          key: 'tahapan_ke',
          label: 'Ke Tahapan',
          sortable: false
        },
        {
          key: 'tanggal_ditambahkan',
          label: 'Tanggal Ditambahkan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'created_by',
          label: 'Ditambahkan Oleh',
        }
      ],
      actions: null
    }
  },
  methods: {
    gotoTahapanMundur() {
      this.$router.push('tahapan-mundur/peserta_create');
    },
    async askTahapanMundur() {
        let ask = await this.$app.swal({
          title:
            'Pilih tahapan mundur',
          type: 'warning',
          showCloseButton: true,
          showCancelButton: true,
          showConfirmButton: true,
          confirmButtonText: 'Per Pelatihan',
          cancelButtonColor: '#f1c40f',
          cancelButtonText: 'Per Peserta',
          confirmButtonColor: '#467fcf'
        })
        if (ask.value) {
          this.$router.push('tahapan-mundur/create');
        }
        else {
          if(ask.dismiss == 'cancel'){
            this.$router.push('tahapan-mundur/peserta_create');
          }
          else {
            this.$app.swal.close;
          }
        }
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
