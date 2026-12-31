<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Menyetujui Perpindahan Peserta</h3>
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
      <b-alert variant="info" show class="pulse">
        Daftar peserta yang keluar dari skpd anda ke SKPD tujuan <br>
        ( Sudah memiliki pendamping dan/atau sudah mendapatkan fasilitas )
      </b-alert>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.peserta.pesertaGantiSkpd"
        filter-route="admin.pendamping.filter"
        :args-route="{type: 'persetujuan'}"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
        :filters="true"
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
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="photo" slot-scope="row">
            <b-img fluid :src="row.item.photo" :alt="row.item.nama"></b-img>
          </template>
          <template slot="nik" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="skpd" slot-scope="row">
            <small>
              <read-more more-str="read more" :text="row.item.pindah_skpd ? row.item.pindah_skpd.skpd_lama.nama : row.item.pindah_skpd.skpd_lama.nama" link="#" less-str="read less" :max-chars="25"></read-more>
            </small>
          </template>
          <template slot="skpdBaru" slot-scope="row">
            <small>
              <read-more more-str="read more" :text="row.item.pindah_skpd ? row.item.pindah_skpd.skpd_baru.nama : row.item.pindah_skpd.skpd_baru.nama" link="#" less-str="read less" :max-chars="25"></read-more>
            </small>
          </template>
          <template slot="asalan" slot-scope="row">
            <span v-text="row.item.pindah_skpd.alasan"></span>
          </template>
          <template slot="tahun_aktif" slot-scope="row">
            {{ row.item.pks.created_at | formatYearOnly }}
          </template>
          <template slot="status_menyetujui" slot-scope="row">
            <b-badge
              pill
              :variant="getStatus(row.item.pindah_skpd.status_menyetujui)"
              class="p-1 pl-2 pr-2"
            >{{ getStatusValidasi(row.item.pindah_skpd.status_menyetujui) }}</b-badge>
          </template>
          <template slot="actions" slot-scope="row">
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
            <span v-if="!$app.user.is_super_admin">
              <b-button
                ref="btnShow"
                :disabled="row.item.pindah_skpd.status_menyetujui == 1 || row.item.pindah_skpd.status_menyetujui == 0"
                @click="modalVerifikasi(row.item.pindah_skpd.peserta_id, row.item.pindah_skpd.skpd_baru.id, row.item.slug_path)"
                size="sm"
                v-b-tooltip.hover
                variant="primary"
                title="Setujui"
                class="mr-1"
              >
                <i class="fe fe-user-check"></i>
              </b-button>
            </span>
          </template>
        </b-table>
      </b-datatables>
    </b-card>

    <!-- modal verifikasi -->
    <b-modal size="lg" id="form-validasi" hide-footer centered v-model="modal">
      <template slot="modal-title">Validasi Ganti SKPD</template>
      <ve-loading :active="loadingValidasi" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <b-card class="shadow-none">
        <b-form @submit.prevent="onSubmit">
          <div class="mt-5">
            <b-form-group label="Status" horizontal>
              <b-form-radio-group
                id="status"
                v-model="model.status"
                :options="optionsValidate"
                name="status"
                required
              ></b-form-radio-group>
            </b-form-group>
            <b-form-group
              label="Catatan"
              label-for="catatan"
              horizontal
            >
              <b-form-textarea
                id="catatan"
                name="catatan"
                v-model="model.catatan"
                :rows="5"
                :max-rows="15"
                required
              ></b-form-textarea>
            </b-form-group>
            <b-button
              type="submit"
              variant="success"
              size="md"
              :disabled="loadingValidasi"
              class="mt-2 float-right"
            >Setujui</b-button>
          </div>
        </b-form>
      </b-card>
    </b-modal>

  </div>
</template>

<script>
import table from '../mixins/table'

export default {
  name: 'PersetujuanPindahSkpdList',
  mixins: [table],
  data() {
    return {
      modal: false,
      loadingValidasi: false,
      peserta_id: null,
      slug_peserta: null,
      skpd_id: null,
      model: {
        status: null,
        catatan: null,
      },
      optionsValidate: [
        { text: 'Setujui', value: '1' },
        { text: 'Tolak', value: '0' },
      ],
      // modelName: 'peserta',
      // resourceRoute: 'peserta',
      fields_adminSkpd: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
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
          key: 'skpdBaru',
          label: 'SKPD Baru',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'asalan',
          label: 'Alasan Pindah',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tahun_aktif',
          label: 'Tahun Aktif',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'status_menyetujui',
          label: 'Status',
          class: 'text-center',
          sortable: true
        },
      ],
      fields_all: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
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
          key: 'skpd',
          label: 'SKPD Lama',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'skpdBaru',
          label: 'SKPD Baru',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'asalan',
          label: 'Alasan Pindah',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tahun_aktif',
          label: 'Tahun Aktif',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'status_menyetujui',
          label: 'Status',
          class: 'text-center',
          sortable: true
        },
      ],
      actions: null
    }
  },
  computed: {
    fields: function() {
      if (this.$app.user.is_admin_skpd) return this.fields_adminSkpd
      return this.fields_all
    }
  },
  methods: {
    getStatus(item){
      if(item != null){
        if(item == 1){
          return 'success'
        }
        return 'danger'
      }
      return 'secondary'
    },
    getStatusValidasi(item){
      if(item != null){
        if(item == 1){
          return 'Disetujui'
        }
        return 'Ditolak'
      }
      return 'Belum Validasi'
    },
    modalVerifikasi(id = '', skpd_baru = '', slug = '') {
      this.modal = true
      this.peserta_id = id;
      this.skpd_id = skpd_baru;
      this.slug_peserta = slug;
    },
    async onSubmit() {
      this.loadingValidasi = true
      let action = this.$app.route('admin.peserta.pengajuanPindahSkpd',{ type: 'persetujuan' })

      try {
        let { data } = await this.$http.post(action, {
          status: this.model.status,
          catatan: this.model.catatan,
          peserta_id: this.peserta_id,
          skpd_id: this.skpd_id,
          slug_peserta: this.slug_peserta,
        })

        this.$app.noty[data.status](data.message)
        if(data.status == 'success') {
          this.$refs.datatable.refresh()
          this.model.status = null
          this.model.catatan = null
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
      this.loadingValidasi = false
      this.modal = false
    },
  }
}
</script>
