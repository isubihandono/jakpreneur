<template>
  <div>
    <ve-loading
      :active="loadingPeserta"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-card class="shadow-none">
      <b-tabs content-class="border-0" active-tab-class="p-0 mt-4">
        <b-tab title="Tambah Peserta">
          <b-card>
            <form @submit.prevent="savePeserta">
        <b-row>
          <div class="col-6">
            <b-form-group label="Kuota" label-cols="2">
              <b-form-input v-model="getKuota.kuota" readonly></b-form-input>
            </b-form-group>
            <b-form-group label="Sisa Kuota" label-cols="2">
              <b-form-input
                v-model="getKuota.sisa_kuota"
                readonly
              ></b-form-input>
            </b-form-group>
          </div>
          <div class="col-6">
            <b-alert variant="warning" show class="mb-0">
              <strong>Catatan :</strong>
              <div class="small">
                <ul class="pl-4 mb-0">
                  <li>
                    Hanya peserta yang sudah memiliki <b>usaha</b>. yang
                    <b>Terverifikasi</b> dan memiliki <b>QRIS</b>
                  </li>
                  <li>
                    peserta hanya bisa mengajukan satu produk <b>usaha</b> yang
                    sejenis
                  </li>
                  <li>
                    peserta hanya bisa mengajukan satu kali pengajuan
                    <b>sertifikasi</b>
                  </li>
                </ul>
              </div>
            </b-alert>
          </div>
        </b-row>
        <b-datatables
          ref="datasource"
          @context-changed="onContextChanged"
          search-route="admin.facility.searchPesertaSertifikasi"
          :args-route="{ is_angkatan: idAngkatan }"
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
            :empty-text="$t('labels.datatables.no_results')"
            :empty-filtered-text="$t('labels.datatables.no_matched_results')"
            :fields="fields"
            :items="dataLoadProvider"
            :sort-desc="true"
            v-model="showedItems"
          >
            <template slot="HEAD_checkbox" slot-scope="data">
              <b-form-checkbox
                :value="true"
                v-model="selectAll"
                @click.native.stop
                @change="checkedAll($event)"
              ></b-form-checkbox>
            </template>
            <template slot="checkbox" slot-scope="row">
              <b-form-checkbox
                class="selector"
                :value="row.item.id"
                v-model="selected"
              ></b-form-checkbox>
            </template>
            <template slot="nik" slot-scope="row">
              <small>{{ row.item.username }}</small>
            </template>
            <template slot="nama" slot-scope="row">
              <small>{{ row.item.nama_peserta }}</small>
            </template>
            <template slot="file_nib" slot-scope="row">
              <small>{{ row.item.nomor_nib }}</small><br><hr>

              <b-button
                type="button"
                size="sm"
                :href="row.item.original_file_nib"
                variant="primary"
                v-b-tooltip.hover
                title="Surat Bukti NIB"
                class="mr-1"
                download
              >
                <i class="fe fe-download"> Download Bukti NIB</i>
              </b-button>
            </template>
            <template slot="usaha" slot-scope="row">
              <template v-if="!isEmptyObject(row.item)">
                <div class="mb-2">
                  <div class="font-weight-bold small mb-0">Nama Usaha</div>
                  <small>{{
                    row.item.nama_komersil ? row.item.nama_komersil : null
                  }}</small>
                </div>
                <div class="mb-2">
                  <div class="font-weight-bold small mb-0">Alamat</div>
                  <small>{{
                    row.item.alamat_usaha ? row.item.alamat_usaha : null
                  }}</small>
                </div>
                <div class="mb-2">
                  <div class="font-weight-bold small mb-0">Jenis Usaha</div>
                  <small>{{
                    row.item.jenis_usaha ? row.item.jenis_usaha : null
                  }}</small>
                </div>
              </template>
            </template>
          </b-table>
        </b-datatables>
        <b-row slot="footer">
          <!-- <b-col md>
            <b-button
              @click.stop="$router.go(-1)"
              exact
              variant="danger"
              size="md"
            >{{ $t('buttons.back') }}</b-button>
          </b-col> -->
          <b-col md>
            <b-button
              type="submit"
              variant="success"
              size="md"
              class="float-left"
              :disabled="loadingPeserta"
              >Simpan</b-button
            >
          </b-col>
        </b-row>
      </form>
          </b-card>
        </b-tab>
        <b-tab title="Waiting List">
          <waiting-list-peserta :angkatan_id="idAngkatan"></waiting-list-peserta>
        </b-tab>
      </b-tabs>
      
    </b-card>
  </div>
</template>

<script>
import table from '../../../mixins/table'
export default {
  name: 'ModalAddPeserta',
  components: {
    WaitingListPeserta: () =>
      import(
        /* webpackChunkName: "admin-ref" */ '@/backend/views/pendamping/sertifikasi-peserta/WaitingListPeserta'
      )
  },
  mixins: [table],
  props: {
    idAngkatan: {
      type: [Number, String],
      default: null
    }
  },
  data() {
    return {
      loadingPeserta: false,
      getKuota: [],
      is_angkatan: null,
      selected: [],
      fields: [
        { key: 'checkbox' },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'usaha',
          label: 'Usaha',
          class: 'nowrap',
          sortable: false
        },
        {
          key: 'file_nib',
          label: 'File NIB',
          class: 'nowrap',
          sortable: false
        }
      ]
    }
  },
  created() {
    this.getDataAngkatan()
  },
  methods: {
    async getDataAngkatan() {
      vm.$http
        .get(
          vm.$app.route('admin.facility.getKuotaAngkatan', {
            id: this.idAngkatan
          })
        )
        .then(res => {
          this.getKuota = res.data
        })
    },
    async savePeserta() {
      let router = this.$router
      let action = ''
      let formData = ''

      this.loading = true
      this.loadingPeserta = true

      if (this.selected.length == 0) return false
      let selectedPeserta = _.map(this.selected, function(item) {
        return {
          // peserta_id : item.id,
          // profil_usaha_id : item.profil_usaha_id
          id_sertifikasi: item
        }
      })
      action = this.$app.route('admin.facility.storePesertaAngkatan')
      formData = {
        // 'event':_.defaultTo(this.$route.params.id, this.eventid),
        peserta: selectedPeserta,
        angkatan_id: this.idAngkatan
      }

      try {
        let { data } = await this.$http.post(action, formData)
        if (data.status == 'success') {
          this.loading = false
          this.loadingPeserta = false
          this.$app.noty[data.status](data.message)
          this.$router.push('/perizinan-sertifikasi-peserta')
        } else {
          router.go(-1)
          //alert('gagal')
        }
      } catch (e) {
        // Validation errors
        if (e.response.status === 422) {
          this.validation = e.response.data
          return
        }

        // session expire errors
        if (e.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          window.location.href = '/login'
          return
        }

        this.$app.error(e)
      }
      this.loading = false
      this.loadingPeserta = false
    }
  }
}
</script>

<style>
.shadow-none {
  -webkit-box-shadow: none !important;
  box-shadow: none !important;
  border: none !important;
}
</style>
