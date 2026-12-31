<template>
  <div>
    <b-card>
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <PesertaPraInfo v-if="this.$app.user.is_pendamping" :model="profil" v-cloak></PesertaPraInfo>
    </b-card>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Profil Usaha Pra PKT</h3>
        <div class="card-options">
          <b-button
            :to="{name: 'peserta_pra_profil_usaha_form', params: {peserta:id}}"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Profil Usaha"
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
        search-route="admin.peserta-pra-profil-usaha.search"
        delete-route="admin.peserta-pra-profil-usaha.destroy"
        :actions="actions"
        :args-route="{peserta: id}"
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
          <template slot="jenis_usaha" slot-scope="row">
            <span v-text="row.value.nama"></span>
          </template>
          <template slot="alamat_usaha" slot-scope="row">
            {{ row.item.alamat_rumah ? row.item.peserta.alamat : row.value }}
          </template>
          <template slot="kabupaten" slot-scope="row">
            {{ row.item.alamat_rumah ? row.item.peserta.kabupaten : row.value.nama }}
          </template>
          <template slot="kecamatan" slot-scope="row">
            {{ row.item.alamat_rumah ? row.item.peserta.kecamatan : row.value.nama }}
          </template>
          <template slot="kelurahan" slot-scope="row">
            {{ row.item.alamat_rumah ? row.item.peserta.kelurahan : row.value.nama }}
          </template>
          <template slot="website" slot-scope="row">
            <span v-text="row.item.website"></span>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              variant="primary"
              :to="{name: 'katalog_produk_list_pra', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Katalog"
              class="mr-1"
            >
              <i class="fe fe-package"></i>
            </b-button>
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'peserta_pra_profil_usaha_edit', params: {id: row.item.slug_path, peserta: row.item.peserta.slug_path}}"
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
import PesertaPraInfo from '../parts/PesertaPraInfo'

export default {
  name: 'PesertaPraProfilUsahaList',
  components: {
    PesertaPraInfo
  },
  mixins: [table],
  props: ['id'],
  data() {
    return {
      modelName: 'id',
      resourceRoute: 'peserta-pra-profil-usaha',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          class: 'text-center'
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: true
        },
        {
          key: 'alamat_usaha',
          label: 'Alamat Usaha',
          sortable: true
        },
        {
          key: 'kabupaten',
          label: 'Kabupaten',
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
          key: 'kelurahan',
          label: 'Kelurahan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'alamat_usaha',
          label: 'Alamat Usaha',
          sortable: true
        },
        // {
        //   key: 'website',
        //   label: 'Website',
        //   class: 'text-center',
        //   sortable: false
        // },
        {
          key: 'mulai_beroperasi',
          label: 'Mulai Beroperasi',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'email',
          label: 'Email',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'ponsel',
          label: 'Telepon',
          class: 'text-center',
          sortable: false
        }
      ],
      actions: null,
      profil: {}
    }
  },
  created() {
    this.fetchPeserta()
  },
  methods: {
    async fetchPeserta() {
      this.loading = true
      let { data } = await this.$http.get(
        this.$app.route('admin.peserta-prapkt.show', { peserta: this.id })
      )
      this.profil = data
      this.loading = false
    },
    underDevelop() {
      this.$app.swal({
        title:
          'Mohon maaf',
        text: 'Fitur masih dalam tahap development',
        showCloseButton: false,
        showCancelButton: false,
        width: 650,
        imageUrl: '/assets/jakpreneur/on_program.svg',
        imageWidth: 325,
        confirmButtonClass: 'btn-confirm-cust',
        confirmButtonColor: '#ffffff',
        reverseButtons: true,
      })
  }
  }
}
</script>
<style>
.btn-confirm-cust, .btn-cancel-cust {
  border-style: solid !important;
  border-width: 2px !important;
  border-top-color: rgb(70, 127, 207) !important;
  border-bottom-color: rgb(70, 127, 207) !important;
  border-left-color: rgb(70, 127, 207) !important;
  border-right-color: rgb(70, 127, 207) !important;
  font-size: 1.6rem !important;
  margin-bottom: 15px !important;
}
.btn-confirm-cust {
  color: #f46a46 !important;
  border-top-color: #f46a46 !important;
  border-bottom-color: #f46a46 !important;
  border-left-color: #f46a46 !important;
  border-right-color: #f46a46 !important;
}
.btn-confirm-cust:hover {
  background: #f46a46 !important;
  color: #ffffff !important
}
</style>
