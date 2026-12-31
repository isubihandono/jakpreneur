<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Kasatpel Plt/Plh</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Kasatpel SKPD')">
          <b-button
            @click.stop="pilihJenisMutasi"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Input Mutasi Kasatpel"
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
        search-route="admin.kasatpel-plt.search"
        delete-route="admin.kasatpel-plt.destroy"
        action-route="admin.kasatpel-plt.batch_action"
        :length-change="true"
        :paging="true"
        :infos="false"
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
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="kasatpel_pengganti.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="mutasi" slot-scope="row">
            <h4 v-if="row.item.sampai"><b-badge variant="warning">Sementara</b-badge></h4>
            <h4 v-else><b-badge variant="secondary">Tetap</b-badge></h4>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="status" slot-scope="row">
            <h4 v-if="isAktif(row.item)"><b-badge variant="success">Aktif</b-badge></h4>
            <h4 v-else><b-badge variant="danger">Non Aktif</b-badge></h4>
          </template>
          <template slot="definitif" slot-scope="row">
            <profil-kasatpel-card
              :pid="row.item.def_id"
              :nama="row.item.def_nama"
              :nrk="row.item.def_nrk"
              :email="row.item.def_email"
              :telepon="row.item.def_ponsel"
              :skpd="row.item.def_kode_skpd"
              :tahun="row.item.def_created_at | formatYearOnly"
            ></profil-kasatpel-card>
          </template>
          <template slot="plt" slot-scope="row">
            <profil-kasatpel-card
              :pid="row.item.plt_id"
              :nama="row.item.plt_nama"
              :nrk="row.item.plt_nrk"
              :email="row.item.plt_email"
              :telepon="row.item.plt_ponsel"
              :skpd="row.item.plt_kode_skpd"
              :tahun="row.item.plt_created_at | formatYearOnly"
            ></profil-kasatpel-card>
          </template>
          <template slot="sampai" slot-scope="row">{{ row.item.sampai | formatDate }}</template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at | formatDate }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="!row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'kasatpel_plt_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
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
          </template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
import table from '../mixins/table'
import ProfilKasatpelCard from '../components/ProfilKasatpelCard'
import moment from 'moment'

export default {
  name: 'KasatpelPltList',
  components: {
    ProfilKasatpelCard
  },
  filters: {
    formatYearOnly(value){
      moment.locale('id')
      if (value) {
        return moment(String(value)).format('YYYY')
      }
    }
  },
  mixins: [table],
  data() {
    return {
      modelName: 'kasatpel_plt',
      resourceRoute: 'kasatpel-plt',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'mutasi',
          label: 'Mutasi',
          class: 'text-center'
        },
        {
          key: 'status',
          label: 'Status Plt',
          class: 'text-center'
        },
        {
          key: 'definitif',
          label: 'Kasatpel Awal',
          class: 'text-center'
        },
        {
          key: 'plt',
          label: 'Kasatpel Baru',
          class: 'text-center'
        },
        {
          key: 'sampai',
          label: 'Tgl. Berakhir Plt',
          sortable: true
        },
        {
          key: 'keterangan',
          label: 'Keterangan',
          class: 'text-left'
        },
        {
          key: 'created_at',
          label: 'Tanggal Input',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   // destroy: 'Delete selected Kasatpel',
      //   activate: 'Activate selected Kasatpel',
      //   deactivate: 'Deactivate selected Kasatpel'
      // }
    }
  },
  methods: {
    async pilihJenisMutasi() {
        let pilih = await this.$app.swal({
          title:
            'Pilih Mutasi',
          type: 'none',
          width: 650,
          imageUrl: 'https://image.flaticon.com/icons/svg/655/655691.svg',
          imageWidth: 110,
          showCloseButton: true,
          showCancelButton: true,
          confirmButtonText: 'Tetap',
          cancelButtonColor: '#f1c40f',
          cancelButtonText: 'Sementara',
          confirmButtonColor: '#467fcf'
        })
        if (pilih.value) {
          this.$router.push({name: 'mutasi_kasatpel'});
        }
        else {
          if(pilih.dismiss == 'cancel'){
            this.$router.push({name: 'kasatpel_plt_form'});
          }
          else {
            this.$app.swal.close;
          }
        }
    },
    isAktif(item) {
      if (moment(item.sampai).isBefore(moment())) {
        return false
      }
      return true
    }
  }
}
</script>
