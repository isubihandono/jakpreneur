<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div>
      <b-card>
        <template slot="header">
          <div class="d-flex w-100 justify-content-between">
            <h5 class="text-middle">
              Tahapan:
              <strong>{{ tahapan.urutan }} - {{ tahapan.nama }}</strong> untuk Kelompok Sasaran Pencari Kerja
            </h5>
            <b-button
              size="sm"
              variant="success"
              class="px-3"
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
          search-route="admin.validasi-tahapan.search_pencari_kerja"
          delete-route="admin.validasi-tahapan.destroy"
          action-route="admin.validasi-tahapan.batch_action"
          :args-route="{tahapan: tahapan.slug_path}"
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
            <template slot="status_validasi" slot-scope="row">
              <b-badge
                :variant="statusVariant(row.value)"
                class="text-uppercase"
              >{{ statusLabel(row.value) }}</b-badge>
            </template>
            <template slot="nama" slot-scope="row">
              <span v-text="row.item.peserta.nama"></span>
            </template>
            <template slot="nik" slot-scope="row">
              <span v-text="row.item.peserta.nik"></span>
            </template>
            <template slot="email" slot-scope="row">
              <span v-text="row.item.peserta.email"></span>
            </template>
            <template slot="alamat" slot-scope="row">
              <span v-text="row.item.peserta.alamat"></span>
            </template>
            <template slot="kecamatan" slot-scope="row">
              <span v-text="row.item.peserta.kecamatan"></span>
            </template>
            <template slot="ponsel" slot-scope="row">
              <span v-text="row.item.peserta.ponsel"></span>
            </template>
            <template slot="pelatihan" slot-scope="row">
              <div v-if="!isEmptyObject(row.value.pelatihan)">
                <b-btn
                  variant="light"
                  v-b-toggle="'pelatihan'+row.index"
                  class="m-1 text-dark"
                >{{ row.value.pelatihan.nama }} <i class="fe fe-chevrons-down"></i></b-btn>
                <b-collapse :id="'pelatihan'+row.index">
                  <b-card no-body v-if="row.value.angkatan !== null">
                    <b-badge variant="light" class="text-dark text-left">Angkatan: {{ row.value.angkatan.nama }}</b-badge>
                    <b-badge variant="light" class="text-dark text-left">Jadwal: {{ row.value.angkatan.mulai }} s/d {{ row.value.angkatan.selesai }}</b-badge>
                  </b-card>
                </b-collapse>
              </div>
            </template>
            <template slot="tgl_validasi" slot-scope="row">{{ row.item.tgl_validasi }}</template>
            <template slot="actions" slot-scope="row">
              <b-button
                size="sm"
                variant="primary"
                :to="{name: 'validasi_tahapan_pencari_kerja_create', params: {id: row.item.slug_path}}"
                v-b-tooltip.hover
                title="Validasi Tahapan"
                class="mr-1 text-uppercase shadow"
              >
                <i class="fe fe-check"></i> Validasi
              </b-button>
            </template>
          </b-table>
        </b-datatable>
        <template slot="footer"></template>
      </b-card>
    </div>
  </div>
</template>

<script>
import {getStatusVariant, getStatusLabel} from '../../reference/status'
export default {
  name: 'ValidasiPencariKerjaCard',
  props: {
    tahapan: {
      type: Object,
      default: () => {}
    }
  },
  data() {
    return {
      loading: false,
      selected: [],
      selectAll: false,
      showedItems: [],
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        {
          key: 'status_validasi',
          label: 'Status Validasi',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama Peserta',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'email',
          label: 'Email',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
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
          label: 'Pelatihan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'tgl_validasi',
          label: 'Tanggal Validasi',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   activate: 'Set tervalidasi',
      //   deactivate: 'Set belum divalidasi'
      // }
    }
  },
  methods: {
    dataLoadProvider(ctx) {
      return this.$refs.datasource.loadData(ctx.sortBy, ctx.sortDesc)
    },
    onContextChanged() {
      return this.$refs.datatable.refresh()
    },
    onDelete(id) {
      this.$refs.datasource.deleteRow({ peserta: id })
    },
    onActiveToggle(id) {
      this.$http
        .post(
          this.$app.route('admin.peserta-tahapan.active', {
            peserta_tahapan: id
          })
        )
        .catch(error => {
          this.$app.error(error)
        })
    },
    checkedAll(e) {
      if (e) {
        this.showedItems.forEach(item => {
          this.selected.push(item.id)
        })
      } else {
        this.selected = []
      }
    },
    statusVariant(status) {
      return getStatusVariant(status)
    },
    statusLabel(status) {
      return getStatusLabel(status)
    }
  }
}
</script>

<style>
.text-middle {
  text-align: center;
  vertical-align: middle;
  line-height: 42px;
  margin-bottom: 0px;
}
</style>
