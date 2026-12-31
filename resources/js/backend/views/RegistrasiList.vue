<template>
  <div>
    <b-card v-if="$app.user.is_super_admin">
      <template slot="header">
        <h3 class="card-title">Daftar Registrasi Peserta</h3>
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
        search-route="admin.registrasi.search"
        delete-route="admin.registrasi.destroy"
        action-route="admin.registrasi.batch_action"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="false"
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
          :stacked="stacked"
          no-local-sorting
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="created_at"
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
          <template slot="nik" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="status_validasi" slot-scope="row">
            <b-badge
              pill
              :variant="getStatusVariant(row.item.status_validasi)"
            >{{ getStatusLabel(row.item.status_validasi) }}</b-badge>
          </template>
          <template slot="profil_peserta" slot-scope="row">
            <router-link
              v-if="row.item.profil_peserta && row.item.profil_peserta.can_view"
              :to="{name:'peserta_show',params: {id:row.item.profil_peserta.slug_path}}"
            >
              <b-img
                v-if="row.item.profil_peserta"
                fluid
                :src="row.item.profil_peserta.photo"
                :alt="row.item.profil_peserta.nama"
              ></b-img>
            </router-link>
          </template>
          <template slot="validasi" slot-scope="row">
            <p>{{ row.item.catatan_validasi }}</p>
            <label class="text-nowrap">Tanggal: {{ row.item.tgl_validasi }}</label>
            <label
              class="text-nowrap"
            >Oleh: {{ row.item.validated_by ? row.item.validated_by : 'system' }}</label>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_process"
              size="sm"
              variant="warning"
              v-b-tooltip.hover
              title="Validasi via API Dukcapil"
              class="mr-1"
              @click.stop="onProcess(row.item.slug_path)"
            >
              <i class="fe fe-refresh-ccw"></i>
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

export default {
  name: 'RegistrasiList',
  mixins: [table],
  data() {
    return {
      modelName: 'registrasi',
      resourceRoute: 'registrasi',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'status_validasi',
          label: 'Status',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'profil_peserta',
          label: 'Foto Profil',
          class: 'text-center'
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'kk',
          label: 'Nomor KK',
          sortable: true
        },
        {
          key: 'email',
          label: this.$t('validation.attributes.email'),
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Ponsel',
          sortable: true
        },

        {
          key: 'validasi',
          label: 'Info Validasi',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal Mendaftar',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   destroy: 'Hapus',
      //   process: 'Proses Melalui Cek Dukcapil'
      // }
    }
  },
  methods: {
    async onProcess(id) {
      let result = await this.$app.swal({
        title: this.$t('labels.are_you_sure'),
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: this.$t('buttons.cancel'),
        confirmButtonColor: '#dd4b39',
        confirmButtonText: this.$t('buttons.confirm')
      })

      if (result.value) {
        try {
          let { data } = await this.$http.post(
            this.$app.route('admin.registrasi.validasi', { registrasi: id })
          )
          this.$refs.datatable.refresh()
        } catch (e) {
          this.$app.error(e)
        }
      }
    },
    getStatusVariant(msg) {
      if (msg === 'accept') return 'success'
      if (msg === 'reject') return 'danger'
      return 'secondary'
    },
    getStatusLabel(msg) {
      if (msg === 'accept') return 'Diterima'
      if (msg === 'reject') return 'Ditolak'
      return 'Belum Diproses'
    }
  }
}
</script>
