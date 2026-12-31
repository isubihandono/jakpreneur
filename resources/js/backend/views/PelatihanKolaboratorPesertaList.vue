<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row>
      <b-col xl="12" class="mx-auto">
        <b-card>
          <template slot="header">
            <h3 class="card-title">Daftar Peserta - {{ pelatihan.nama_pelatihan }} </h3>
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
            search-route="admin.pltkolaborator.list_peserta"
            :args-route="{slug: id}"
            :length-change="true"
            :paging="true"
            :infos="true"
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
              :empty-text="$t('labels.datatables.no_results')"
              :empty-filtered-text="$t('labels.datatables.no_matched_results')"
              :fields="fields"
              :items="dataLoadProvider"
              sort-by="peserta_pelatihan_kolaborasi.created_at"
              :sort-desc="true"
              v-model="showedItems"
            >
              <template slot="nomor" slot-scope="row">
                <span>{{ getRowNumber(row.index) }}</span>
              </template>
              <template slot="jenis_kelamin" slot-scope="row">
                {{ jkString(row.item.jenis_kelamin) }}
                <!-- {{ row.item }} -->
              </template>
              <!-- <template slot="status_validasi" slot-scope="row">
                <b-badge
                  pill
                  :variant="getStatus(row.item.status_validasi)"
                  class="p-1 pl-2 pr-2"
                >{{ getStatusValidasi(row.item.status_validasi) }}
                </b-badge>
              </template> -->
              <template slot="status_absensi" slot-scope="row">
                <b-badge
                  pill
                  :variant="getStatus(row.item.status_absensi)"
                  class="p-1 pl-2 pr-2"
                >{{ row.item.status_absensi }}
                </b-badge>
              </template>
            </b-table>
          </b-datatable>
          <b-button
            @click.stop="$router.go(-1)"
            exact
            variant="danger"
            size="sm"
          >Back</b-button>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import form from '../mixins/form'
import table from '../mixins/table'
import moment from 'moment'
import { log } from 'util'

export default {
  name: 'KolaboratorPesertaList',
  mixins: [form,table],
  data() {
    return {
      loading: false,
      pelatihan:{},
      modelName: 'record',
      fields: [
        // { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Ponsel',
          sortable: false
        },
        {
          key: 'jenis_kelamin',
          label: 'Jenis Kelamin',
          sortable: true
        },
        {
          key: 'alamat',
          label: 'Alamat',
          sortable: false
        },
        // {
        //   key: 'status_validasi',
        //   label: 'Status Validasi',
        //   sortable: false
        // },
        {
          key: 'status_absensi',
          label: 'Status Absensi',
          sortable: false
        },
      ],
      actions: null,
      model: {
        nama_penyelenggara: '',
        nama_pelatihan: '',
      },
    }
  },
  async created() {
    this.loading = true
    await this.fetchData()
    this.loading = false
  },
  methods: {
    jkString(jk) {
      if (typeof jk === 'undefined') return ''
      if (jk == 1) return 'Laki-Laki'
      return 'Perempuan'
    },
    getStatus(item){
      // if(item != null){
      //   if(item == 1 || 2){
      //     return 'success'
      //   }
      //   return 'danger'
      // }
      // return 'secondary'
      if (item == 'menunggu') {
        return 'secondary'
      }
      if (item == 'absen') {
        return 'danger'
      }
      if (item == 'hadir') {
        return 'success'
      }
    },
    getStatusValidasi(item) {
      if(item != null){
        if(item == 2){
          return 'Terverifikasi Oleh Kasatpel'
        } else if(item == 1){
          return 'Terverifikasi Oleh Pendamping'
        }
        return 'Ditolak'
      }
      return 'Belum Validasi'
    },
    // async fetchData() {},
    async fetchData() {
      this.loading = true

      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.pltkolaborator.show_pelatihan`, {
            [this.modelName]: this.id
          })
        )
        this.pelatihan = data
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
  }
}
</script>

<style scoped>
  .btn, .btn:hover {
    color: #ffffff !important;
  }
</style>
