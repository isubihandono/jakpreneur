<template>
  <div>
    <pemberkasan-verified v-if="$app.user.is_kasatpel"></pemberkasan-verified>
    <b-col lg="12">
      <b-card>
        <b-form>
          <div class="d-flex align-items-center">
            <b-col lg="4">
              <div class="title">Pilih Penyelenggara :</div>
              <b-form-select
                v-model="filterIsfasilitas"
                :options="dataJenisUsaha"
                size="sm"
                class="mt-2"
                text-field="nama"
                value-field="id"
              >
                <template slot="first">
                  <option :value="null" selected>Semua Penyelenggara</option>
                </template></b-form-select
              ></b-col
            >

            <b-col lg="4">
              <div class="title">Pilih Tahun :</div>
              <b-form-select
                v-model="filterIsTahun"
                :options="OptTahun"
                size="sm"
                class="mt-2"
                text-field="text"
                value-field="value"
              >
                <template slot="first">
                  <option :value="null" selected>Semua Tahun</option>
                </template></b-form-select
              ></b-col
            >
          </div>
        </b-form>
      </b-card>
    </b-col>  
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pelatihan APBD</h3>
        <div class="card-options">
          
          <b-button
            v-if="this.$app.user.is_admin_skpd"
            :to="{name: 'pelatihan_create'}"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Pelatihan"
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
        search-route="admin.pelatihan.search"
        delete-route="admin.pelatihan.destroy"
        action-route="admin.pelatihan.batch_action"
        :args-route="{
          is_penyelenggara: filterIsfasilitas,
          is_tahun: filterIsTahun
        }"
       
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
          <template slot="image_banner" slot-scope="row">
              <b-img :src="row.item.image_banner_thumbnail_path" fluid></b-img>
            </template>
          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="{name: 'pelatihan_angkatan', params: {pid: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="skpd" slot-scope="row">
            <span>{{ row.value.nama }} </span>
          </template>
          <template slot="jenis_usaha" slot-scope="row">
            <span>{{ row.item.jenis_usaha ? row.item.jenis_usaha.nama : '-' }}</span>
          </template>
          <template slot="dokumen" slot-scope="row">
            <div v-if="row.item.dokumen">
              <b-btn v-b-toggle="'dokumen'+row.item.id">{{ row.item.dokumen.nama }}</b-btn>
              <b-collapse :id="'dokumen'+row.item.id">
                <ul class="list-group">
                  <li v-for="dok in row.item.dokumen.ceklis" :key="dok.id" class="list-group-item">
                    <i class="fe fe-check"></i>
                    {{ dok.nama_dokumen }}
                  </li>
                </ul>
              </b-collapse>
            </div>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch v-if="$app.user.is_admin_skpd" :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
            <div v-else>
              <i v-if="row.value" class="fe fe-check"></i>
              <i v-else class="fe fe-x"></i>
            </div>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="actions" slot-scope="row">
            
            <b-button
              v-if="row.item.can_view"
              size="sm"
              variant="warning"
              :to="{name: 'pelatihan_angkatan', params: {pid: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Jadwal Pelatihan"
              class="mr-1"
            >
              <i class="fe fe-calendar"></i>
            </b-button>
         
            <b-button
              v-if="row.item.can_view"
              size="sm"
              variant="info"
              
              v-b-tooltip.hover
              title="Cetak Semua Peserta"
              class="mr-1"
              
              @click.prevent="printAllPeserta(row.item.slug_path)"

            >
              <i class="fe fe-file"></i>
            </b-button>
          
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'pelatihan_edit', params: {id: row.item.slug_path}}"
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
import table from '../../mixins/table'
import PemberkasanVerifiedList from '../kasatpel/PemberkasanVerifiedList'
export default {
  name: 'PelatihanList',
  components: {
    'pemberkasan-verified': PemberkasanVerifiedList
  },
  mixins: [table],
  data() {
    return {
      modelName: 'pelatihan',
      resourceRoute: 'pelatihan',
      loading: false,
      modalAngkatan: false,
      modalDesainMakanan:false,
      fasilitas_id: null,
      filterIsfasilitas: null,
      filterIsTahun: null,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'skpd',
          label: 'SKPD Penyelenggara',
          sortable: false
        },
        {
          key: 'nama',
          label: 'Nama Pelatihan',
          sortable: true
        },
        {
          key: 'image_banner',
          label: 'Banner Pelatihan',
          sortable: true
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: true
        },
        {
          key: 'lokasi',
          label: 'Lokasi Pelatihan',
          sortable: true
        },
        {
          key: 'dokumen',
          label: 'Ceklis Dokumen',
          sortable: false
        },
        {
          key: 'active',
          label: 'Aktif',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'created_at',
          label: 'Tanggal Ditambahkan',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null,
      OptTahun: [
        { value: '2023', text: '2023' },
        { value: '2022', text: '2022' },
        { value: '2021', text: '2021' },
        { value: '2020', text: '2021' },
        { value: '2019', text: '2019' },
      ],
      dataJenisUsaha: [],
      args: {}
    }
  },
  watch: {
    filterIsfasilitas: {
      handler(data) {
        this.onFilterIsFasilitas(data)
      }
    },
    filterIsTahun: {
      handler(data) {
        this.onFilterIsTahun(data)
      }
    }
  },
  created() {
    this.getFasilitas()
    // this.getFasilitasi()
  },
  methods: {
    async getFasilitas() {
      vm.$http.get(vm.$app.route('admin.pelatihan.getPenyelenggara')).then(res => {
        this.dataJenisUsaha = res.data
      })
    },
    onFilterIsFasilitas(data) {
      this.filterIsfasilitas = data
      this.onContextChanged()
    },
    onFilterIsTahun(data) {
      this.filterIsTahun = data
      this.onContextChanged()
    },
    async showAngkatan(data) {
      this.modalAngkatan = true
      this.fasilitas_id = data
    },
    async showDesainMakanan(data) {
      //alert(data)
      this.modalDesainMakanan = true
      this.fasilitas_id = data
    },
    async printAll(data) {
      //alert(data)
      this.modalDesainMakanan = true
      this.fasilitas_id = data
    },
    async printAllPeserta(idPelatihan){
     // alert(idPelatihan);
      window.location = this.$app.route('admin.pelatihan.printAllPeserta',idPelatihan)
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
