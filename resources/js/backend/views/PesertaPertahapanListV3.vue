<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta Tahapan <strong> : {{ currentTahapan }}</strong></h3>
        <div class="card-options" v-if="$app.user.can('Manage Peserta SKPD')">
          <b-button
            to="/peserta/create"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Peserta"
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
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.peserta-tahapan.search-tahapan-v3"
        delete-route="admin.peserta-tahapan.destroy"
        action-route="admin.peserta-tahapan.batch_action"
        :args-route="{urutan: urutan, tahun: tahun}"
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
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template slot="creator" slot-scope="row">
            <span v-if="row.item.creator">{{ row.item.creator.name }} ({{ row.item.creator.username }})</span>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit_user"
              size="sm"
              variant="primary"
              :to="{name:'users_edit', params:{id:row.item.pengguna}}"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <b-button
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
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'peserta_edit', params: {id: row.item.slug_path}}"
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
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../mixins/table'

export default {
  name: 'PesertaPertahapanListV3',
  mixins: [table],
  props: ['urutan','tahun'],
  data() {
    return {
      modelName: 'peserta',
      resourceRoute: 'peserta',
      currentTahapan: null,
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
          key: 'kelompok_sasaran',
          label: 'Kelompok Sasaran',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tahapan_peserta',
          // key: 'tahapan_terakhir',
          label: 'Tahapan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'created_at',
          label: 'Tanggal Didaftarkan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'creator',
          label: 'Didaftarkan Oleh',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   // destroy: 'Delete selected Peserta',
      //   activate: 'Activate selected Peserta',
      //   deactivate: 'Deactivate selected Peserta'
      // }
    }
  },
  created() {
    this.getUrutan()
  },
  methods: {
    async getUrutan() {
      let vm = this
      let urutan = Number(vm.$route.params.urutan)
      let tahapan = await _.filter(vm.$app.tahapan_pkt, {'urutan': urutan}).pop()
      this.currentTahapan = tahapan ? tahapan.nama : null
    }
  }
}
</script>
