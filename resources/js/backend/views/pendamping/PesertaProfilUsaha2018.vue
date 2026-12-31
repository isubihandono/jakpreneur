<template>
  <div>
    <b-card
      title="Perhatian!"
      bg-variant="warning"
    >
      <span>Isian form profile usaha diperuntukan untuk peserta yang sudah memiliki usaha!</span>
    </b-card>

    <MiniDashboard ref="miniDashboard" jenis="pra"></MiniDashboard>

    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta Pra PKT Profil Usaha</h3>
        <div class="card-options" v-if="this.$app.user.can('Lihat Peserta Pendamping') || this.$app.user.can('Manage Peserta SKPD') || this.$app.user.can('Manage Propil Usaha')">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill"
            v-b-tooltip.hover
            title="Refresh Data"
            @click.stop="reloadDashboard"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.peserta-profil-usaha-prapkt.search-profil-usaha"
        delete-route="admin.peserta.destroy"
        action-route="admin.peserta.batch_action"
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
          sort-by="peserta_pra_pkt.is_have_usaha"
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
          <template slot="pelatihan" slot-scope="row">
            <span v-if="!isEmptyObject(row.item.nama_skpd)">{{ row.item.nama_skpd }} </span>
          </template>
          <template slot="actions" slot-scope="row">
            <span v-if="row.item.is_have_usaha == 1">
              <b-button
                size="sm"
                :variant="getStatus(row.item.is_have_usaha)"
                :to="{name: 'peserta_pra_profil_usaha_show', params: {id: row.item.slug_path}}"
                v-b-tooltip.hover
                title="Profil Usaha"
                class="mr-1"
              >
                <i class="fe fe-user-check"></i>
              </b-button>
            </span>
            <span v-if="row.item.is_have_usaha != 1">
              <b-button
                size="sm"
                :variant="getStatus(row.item.is_have_usaha)"
                @click="onConfirmUsaha(row.item)"
                v-b-tooltip.hover
                title="Profil Usaha"
                class="mr-1"
              >
                <i class="fe fe-user-check"></i>
              </b-button>
            </span>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'
import moment from 'moment'
import MiniDashboard from '../parts/MiniDashboardProfilUsaha'

export default {
  name: 'PesertaProfilUsahaList',
  components: {
    MiniDashboard
  },
  mixins: [table],
  data() {
    return {
      modelName: 'peserta',
      resourceRoute: 'peserta',
      fields_all: [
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
          key: 'ponsel',
          label: 'Telepon',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'pelatihan',
          label: 'SKPD',
          sortable: true
        },

      ],
      fields_costum: [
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
          key: 'ponsel',
          label: 'Telepon',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'pelatihan',
          label: 'SKPD',
          sortable: true
        },
      ],
      actions: null,
      today: null,
    }
  },
  computed: {
    fields: function() {
      if (this.$app.user.is_admin_skpd || this.$app.user.is_super_admin || this.$app.user.is_pimpinan) return this.fields_costum
      return this.fields_all
    }
  },
  async created() {
  },
  methods: {
    reloadDashboard() {
      this.$refs.miniDashboard.reloadDashboard()
      this.onContextChanged()
    },
    async onConfirmUsaha(item){
      let ask = await this.$app.swal({
        title:'Apakah Peserta Sudah Memiliki Usaha?',
        type: 'question',
        showCancelButton: true,
        allowOutsideClick: false,
        showCloseButton: true,
        cancelButtonText: 'Belum',
        cancelButtonColor: '#cd201f',
        confirmButtonText: 'Sudah'
      })

      if (ask.value) {
        this.$router.push({
          name: 'peserta_pra_profil_usaha_show',
          params: { id: item.slug_path }
        })
      } else {
        if(ask.dismiss == 'cancel'){
          this.$http.post(
            this.$app.route('admin.peserta-pra-profil-usaha.set-profil-usaha-pra'), { peserta: item.id }
          )
          this.$app.noty.success(
            'Profil Usaha Berhasil disimpan.'
          )
          this.$refs.miniDashboard.reloadDashboard()
          this.onContextChanged()
        } else {
          this.$app.swal.close;
        }
      }
    },
    getStatus(item){
      if(item != null){
        if(item == 1){
          return 'primary'
        }
        return 'danger'
      }
      return 'warning'
    },
  }
}
</script>
