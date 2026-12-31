<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Verifikasi Pelatihan Kolaborasi</h3>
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
        search-route="admin.verifikasi-kolaborator.search"
        :actions="actions"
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
          sort-by="peserta_pelatihan_kolaborasi.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template
            slot="nomor"
            slot-scope="row"
          >
            <span> {{ getRowNumber(row.index) }} </span>
          </template>
          <template slot="nama_pelatihan" slot-scope="row">
            <h5>
              {{ row.item.nama_pelatihan }}
            </h5>
            <b-button class="text-left" v-b-toggle="'collapse-'+row.index" variant="light">
              <b-badge variant="light" size="xs" class="text-info">
                Kolaborator
                <i class="fe fe-chevron-down"></i>
              </b-badge>
            </b-button>
            <b-collapse :id="'collapse-' + row.index" class="mt-2">
              <template v-for="penyelenggara in row.item.penyelenggara_detail">
                <b-badge :key="penyelenggara.id" pill variant="success" class="mt-1 p-2">{{ penyelenggara.nama_penyelenggara }}</b-badge>
              </template>
            </b-collapse>
          </template>
          <template
            slot="tanggal_pelatihan"
            slot-scope="row"
          >
            <span> {{ row.item.tanggal_pelatihan | formatDateNoTime }} </span>
          </template>
          <template
            slot="status_validasi"
            slot-scope="row"
          >
            <b-badge
              pill
              :variant="getStatus(row.item.status_validasi)"
              class="p-1 pl-2 pr-2"
            >{{ getStatusValidasi(row.item.status_validasi) }}</b-badge>
          </template>
          <template slot="actions" slot-scope="row">
            <div>
              <b-button
                ref="btnShow"
                :disabled="row.item.status_validasi != null"
                @click="modalVerifikasi(row.item.id)"
                size="sm"
                v-b-tooltip.hover
                variant="primary"
                title="Verifikasi"
                class="mr-1"
              >
                <i class="fe fe-check-circle"></i> Verifikasi
              </b-button>
            </div>
          </template>
        </b-table>
      </b-datatable>
    </b-card>

    <!-- modal verifikasi -->
    <b-modal size="lg" id="form-validasi" hide-footer centered v-model="modal">
      <template slot="modal-title">Verifikasi Peserta Kolaborator</template>
      <ve-loading :active="loadingVerifikasi" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <b-card class="shadow-none">
        <b-form @submit.prevent="onSubmit">
          <div class="mt-5">
            <b-form-group label="Status" horizontal>
              <b-form-radio-group
                id="status_validasi"
                v-model="model.status_validasi"
                :options="optionsValidate"
                name="status_validasi"
                required
              ></b-form-radio-group>
            </b-form-group>
            <b-form-group
              label="Catatan Validasi"
              label-for="catatan_validasi"
              horizontal
            >
              <b-form-textarea
                id="catatan_validasi"
                name="catatan_validasi"
                v-model="model.catatan_validasi"
                :rows="5"
                :max-rows="15"
                required
              ></b-form-textarea>
            </b-form-group>
            <b-button
              type="submit"
              variant="success"
              size="md"
              :disabled="loadingVerifikasi"
              class="mt-2 float-right"
            >Validasi</b-button>
          </div>
        </b-form>
      </b-card>
    </b-modal>

  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'VerifikasiKolaboratorList',
  mixins: [table],
  data(){
    return {
      modal: false,
      loading: false,
      loadingVerifikasi: false,
      model: {
        status_validasi: '1',
        catatan_validasi: '',
      },
      optionsValidate: [
        { text: 'Terima', value: '1' },
        { text: 'Tolak', value: '0' },
      ],
      slug: '',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        {
          key: 'nomor', label: '#'
        },
        {
          key: 'nik', label: 'NIK', sortable: true
        },
        {
          key: 'nama', label: 'Nama Peserta', sortable: true
        },
        {
          key: 'nama_pelatihan', label: 'Nama Pelatihan', sortable: true
        },
        {
          key: 'tanggal_pelatihan', label: 'Tanggal Pelatihan', sortable: false
        },
        {
          key: 'lokasi_pelatihan', label: 'Lokasi Pelatihan', sortable: false
        },
        {
          key: 'status_validasi', label: 'Status Validasi', sortable: false
        },
      ],
      actions: null
    }
  },
  methods: {
    modalVerifikasi(id_pelatihan='') {
      this.modal = true
      this.slug=id_pelatihan;
    },
   getStatus(item){
      if(item != null){
        if(item == 1 || 2){
          return 'success'
        }
        return 'danger'
      }
      return 'secondary'
    },
    getStatusValidasi(item) {
      if(item != null){
        if(item == 2){
          return 'Tervalidasi Oleh Kasatpel'
        } else if(item == 1){
          return 'Terverifikasi Oleh Pendamping'
        }
        return 'Ditolak'
      }
      return 'Belum Validasi'
    },
    async onSubmit() {
      this.loadingVerifikasi = true
      let action = this.$app.route('admin.verifikasi-kolaborator.validasi')

      try {
        let { data } = await this.$http.post(action, {
          status: this.model.status_validasi,
          catatan_validasi: this.model.catatan_validasi,
          peserta_pelatihan: this.slug,
        })

        this.$app.noty[data.status](data.message)
        if(data.status == 'success') {
          this.$refs.datatable.refresh()
          this.indikators = []
          this.model.status_validasi = '1'
          this.model.catatan_validasi = ''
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
      this.loadingVerifikasi = false
      this.modal = false
    },
  }
}
</script>

<style>
</style>
