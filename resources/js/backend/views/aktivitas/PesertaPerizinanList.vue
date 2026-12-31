<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card v-if="isDone">
      <template slot="header">
        <h3 class="card-title">Daftar Perizinan Usaha</h3>
        <div class="card-options">
          <b-button
            :to="{name: 'perizinan_usaha_create', params: {pks: pks}}"
            size="sm"
            variant="success"
            class="btn-pill mr-1"
            v-b-tooltip.hover
            title="Tambah Perizinan"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button>
          <b-button
            size="sm"
            variant="success"
            class="btn-pill mr-1"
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
        search-route="admin.peserta-perizinan.search"
        delete-route="admin.peserta-perizinan.destroy"
        action-route="admin.peserta-perizinan.batch_action"
        :args-route="{pks: pks}"
        :actions="actions"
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
          <template slot="no" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="jenis_perizinan" slot-scope="row">
            <span>{{ row.value.nama }}</span>
          </template>
          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_edit"
              :to="{name: 'perizinan_usaha_edit', params: {id: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'perizinan_usaha_edit', params: {id: row.item.slug_path}}"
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
    <b-card class="p-2 pb-4" v-else>
      <error-message
        code="Anda tidak diperkenankan mengakses halaman ini"
        message="Halaman ini bisa di akses setelah pendaftaran anda sudah tervalidasi"
        :font-size="20"
        image="/assets/icons/indikator.svg"
        :image-size="525"
      ></error-message>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'PesertaPerizinanList',
  mixins: [table],
  props: {
    pks: {  //peserta kelompok sasaran id in format slug_path
      type: String,
      default: null
    }
  },
  data() {
    return {
      modelName: 'peserta_perizinan',
      resourceRoute: 'peserta-perizinan',
      loading: false,
      tahapanPendaftaran: null,
      fields: [
        // { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'no', label: '#' },
        {
          key: 'jenis_perizinan',
          label: 'Jenis Perizinan',
          sortable: false
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          sortable: true
        },
        {
          key: 'alamat_usaha',
          label: 'Lokasi Usaha',
          sortable: true
        },
        {
          key: 'nomor',
          label: 'Nomor Izin Usaha',
          sortable: false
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
      //   destroy: 'Delete selected Perizinan',
      // }
    }
  },
  computed: {
    isDone(){
      return true
      if(!this.loading) {
        if(_.isEmpty(this.tahapanPendaftaran)) return false
        return this.tahapanPendaftaran.selesai == 1 ? true : false
      }
      return ''
    }
  },
  created() {
    this.getTahapanActive()
  },
  methods: {
    async getTahapanActive() {
      this.loading = true
      let peserta_id = this.$app.user.profil.slug_path
      let urlTahapanPendaftaran = this.$app.route(
        'admin.peserta-tahapan.tahapan_pendaftaran', { peserta: peserta_id }
      )

      let data = await this.$http.get(urlTahapanPendaftaran)
      this.tahapanPendaftaran = data.data
      this.loading = false
    },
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
