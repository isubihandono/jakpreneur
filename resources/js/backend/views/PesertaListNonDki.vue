<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta Non DKI</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Peserta SKPD')">
          <!-- <b-button
            v-if="this.$app.user.can('Tambah Peserta PKT')"
            to="/peserta/create"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Peserta"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button> -->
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
        search-route="admin.peserta.search-non-dki"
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
          <template slot="pelatihan" slot-scope="row">
            <span v-if="!isEmptyObject(row.value.pelatihan)">{{ row.value.pelatihan.skpd.nama }} </span>
          </template>
          <template slot="tahun_aktif" slot-scope="row">
            {{ row.item.created_at | formatYearOnly }}
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit_user && !$app.user.is_admin_wilayah"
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
            <b-button
              v-if="$app.user.can('Manage Indikator Peserta')"
              size="sm"
              variant="primary"
              :to="{name: 'peserta_indikator_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Indikator"
              class="mr-1"
            >
              <i class="fe fe-dollar-sign"></i>
            </b-button>
            <b-button
              v-if="$app.user.is_admin_wilayah"
              size="sm"
              variant="warning"
              @click.prevent="onResetPassword(row.item.nik)"
              v-b-tooltip.hover
              title="Reset Password"
              class="mr-1"
            >
              <i class="fe fe-refresh-cw"></i>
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
  name: 'PesertaListNonDki',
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
          key: 'kelompok_sasaran',
          label: 'Kelompok Sasaran',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tahapan_terakhir',
          label: 'Tahapan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'pelatihan',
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
      actions: null
      // actions: {
      //   // destroy: 'Delete selected Peserta',
      //   activate: 'Activate selected Peserta',
      //   deactivate: 'Deactivate selected Peserta'
      // }
    }
  },
  methods: {
    async onResetPassword(nik){
      let ask = await this.$app.swal({
        title:'Apakah anda yakin?',
        text:'Password anda akan di reset menjadi : 123456',
        type: 'question',
        showCancelButton: true,
        cancelButtonText: 'Tidak',
        cancelButtonColor: '#cd201f',
        confirmButtonText: 'Ya.'
      })

      if (ask.value) {
        try {
          this.loading = true
          let { data } = await this.$http.post(
            this.$app.route('admin.users.reset-password'), { nik: nik }
          )
          this.loading = false
          this.$app.noty.success(
            'Reset password berhasil!.'
          )
        } catch (e) {
          this.$app.error(e)
        }
      }
    },
  }
}
</script>
