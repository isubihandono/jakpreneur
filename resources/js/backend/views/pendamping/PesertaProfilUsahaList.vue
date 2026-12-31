<template>
  <div>
    <b-card bg-variant="warning">
      <h5 class="mb-2">Perhatian!</h5>
      <div>Isian form profile usaha diperuntukan untuk peserta yang sudah memiliki usaha!</div>
    </b-card>
    <MiniDashboard ref="miniDashboard"></MiniDashboard>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta Profil Usaha</h3>
        <div class="card-options">
          <div class="legends pr-3">
            <div class="d-flex flex-row align-items-center">
              <div class="p-1">
                <span class="box-legend bg-warning"></span>
              </div>
              <div class="pr-3 text-dark">Belum Input</div>
              <div class="p-1">
                <span class="box-legend bg-primary"></span>
              </div>
              <div class="pr-4 mr-4 text-dark">Sudah Input</div>
            </div>
          </div>
          <div class="buttons">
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
        </div>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.peserta-input-profil-usaha.search"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
        :filtersprofil="true"
        :filtersusaha="true"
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
          sort-by="profil_peserta.is_have_usaha"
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
          <template slot="active" slot-scope="row">
            <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
          </template>
          <template slot="pendamping" slot-scope="row">
            <span v-if="row.value !== null">{{ row.value.nama }} ({{ row.value.idphl }})</span>
          </template>
          <template slot="kasatpel" slot-scope="row">
            <span v-if="row.value !== null">{{ row.value.nama }} ({{ row.value.nrk }})</span>
          </template>
          <template slot="skpd" slot-scope="row">
            <span>{{ row.item.skpd.nama }} </span>
          </template>
          <template slot="tahun_aktif" slot-scope="row">
            {{ row.item.created_at | formatYearOnly }}
          </template>
          <template slot="actions" slot-scope="row">
            <!-- <b-button
              v-if="row.item.can_view"
              size="sm"
              variant="secondary"
              :to="{name: 'peserta_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Lihat Peserta"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>

            :variant="row.item.has_profil_usaha ? 'primary' : 'warning'"  -->
            <span v-if="row.item.is_have_usaha == 1">
              <b-button
                size="sm"
                :variant="getStatus(row.item.is_have_usaha)"
                :to="{name: 'peserta_profil_usaha_show', params: {id: row.item.slug_path}}"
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
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'active',
          label: 'Aktif',
          class: 'text-center',
          sortable: true
        },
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
      actions: null,
      today: null,
      // actions: {
      //   // destroy: 'Delete selected Peserta',
      //   activate: 'Activate selected Peserta',
      //   deactivate: 'Deactivate selected Peserta'
      // }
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
          name: 'peserta_profil_usaha_show',
          params: { id: item.slug_path }
        })
      } else {
        if(ask.dismiss == 'cancel'){
          this.$http.post(
            this.$app.route('admin.peserta-profil-usaha.set-profil-usaha'), { peserta: item.id }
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

<style lang="scss">
  .legends {
    .box-legend {
      width: 1.5rem;
      height: 1.5rem;
      min-width: 1.5rem;
      min-height: 1.5rem;
      margin-right: 5px;
      display:inline-block;
      background: rgb(244, 106, 70);
      border-radius: .5rem;
    }
  }
</style>
