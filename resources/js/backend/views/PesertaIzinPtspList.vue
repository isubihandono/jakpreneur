<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">DAFTAR PESERTA BELUM PUNYA IZIN</h3>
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
        search-route="admin.admin-ptsp.peserta_ptsp"
        filter-route="admin.admin-ptsp.filterSkpd"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
        :filtersskpd="true"
        :filtersprofil="true"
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
          sort-by="profil_peserta.created_at"
          :sort-desc="false"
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
            <router-link
              v-if="row.item.can_edit"
              :to="{name: 'admin_bankdki_edit', params: {id: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="nrk" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="tahun" slot-scope="row">
            <span v-text="row.item.tahun_harapan_bergabung"></span>
          </template>
          <template slot="profil_usaha" slot-scope="row">
            <div v-if="row.item.alamat_usaha_dirumah != null">
              <span> Sudah </span>
            </div>
            <div v-else>
              <span> Belum </span>
            </div>
            <!-- {{ row.item.alamat_usaha_rumah }} -->
          </template>
          <!-- <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              variant="secondary"
              :to="{name: 'admin_ptsp_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Lihat Admin PTSP"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>
          </template> -->
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
import table from '../mixins/table'

export default {
  name: 'PesertaIzinPtspList',
  mixins: [table],
  data() {
    return {
      fields: [
        // { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'photo',
          label: 'Foto Profil',
          class: 'text-center'
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama Lengkap',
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
          key: 'skpd',
          label: 'SKPD',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tahun',
          label: 'Tahun',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'profil_usaha',
          label: 'Profil Usaha',
          class: 'text-center',
          sortable: true
        },
      ],
      actions: null
    }
  }
}
</script>
