<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div>
      <b-card>
        <template slot="header">
          <div class="d-flex w-100 justify-content-between">
            <h3 class="text-middle">
              Tahapan:
              <strong>{{ tahapan.urutan }} - {{ tahapan.nama }}</strong>
            </h3>
            <div
              class="card-options"
            >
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
          </div>
        </template>
        <b-datatables
          ref="datasource"
          @context-changed="onContextChanged"
          search-route="admin.verifikasi-tahapan.search"
          delete-route="admin.verifikasi-tahapan.destroy"
          action-route="admin.verifikasi-tahapan.batch_action"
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
            <template slot="status_verifikasi" slot-scope="row">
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
            <template slot="ponsel" slot-scope="row">
              <span v-text="row.item.peserta.ponsel"></span>
            </template>
            <template slot="kelompok_sasaran" slot-scope="row">
              <span v-text="row.item.kelompok_sasaran.nama"></span>
            </template>
            <template slot="tgl_verifikasi" slot-scope="row">{{ row.item.tgl_verifikasi }}</template>
            <template slot="actions" slot-scope="row">
              <b-button
                size="sm"
                variant="primary"
                @click.stop="openVerifikasiTahapan(row.item)"
                v-b-tooltip.hover
                title="Verifikasi Tahapan"
                class="mr-1 text-uppercase shadow"
              >
                <i class="fe fe-check"></i> Verifikasi
              </b-button>
            </template>
          </b-table>
        </b-datatables>
        <template slot="footer"></template>
      </b-card>
    </div>
  </div>
</template>

<script>
import { getStatusVariant, getStatusLabel } from '../../reference/status'
import TAHAPAN from '../../reference/tahapan'

export default {
  name: 'VerifikasiCard',
  props: {
    tahapan: {
      type: Object,
      default: () => {}
    }
  },
  data() {
    return {
      loading: false,
      // tahapan: {}, //tahapan peserta by urutan
      selected: [],
      selectAll: false,
      showedItems: [],
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        {
          key: 'status_verifikasi',
          label: 'Status Verifikasi',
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
          key: 'ponsel',
          label: 'Telepon',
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
          key: 'tgl_verifikasi',
          label: 'Tanggal Verifikasi',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   verify: 'Set Sudah diverifikasi',
      //   unverify: 'Set belum diverifikasi'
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
    },
    async openVerifikasiTahapan(peserta) {
      //cek dahulu apakah syarat di tahapan ini sudah terpenuhi
      //tahapan perizinan dapat diverifikasi jika peserta sudah input ijin ptsp
      if (peserta.tahapan.urutan == TAHAPAN.PERIJINAN) {
        this.loading = true
        try {
          let { data } = await this.$http.get(
            this.$app.route('admin.peserta-perizinan.all', {
              pks: peserta.peserta_kelompok_sasaran_id
            })
          )
          if (this.isEmptyObject(data) || data.length <= 0) {
            this.loading = false
            this.$app.swal(
              'Proses verifikasi tidak dapat dilakukan karena peserta tersebut belum mengisi perijinan PTSP'
            )
            return false
          }
        } catch (error) {
          this.loading = false
          this.$app.error(error)
        }
        this.loading = false
      }
      this.$router.push({name: 'verifikasi_tahapan_create', params: {id: peserta.slug_path}})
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
