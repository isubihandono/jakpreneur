<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Verifikasi Peserta Pindah SKPD</h3>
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
        Daftar peserta yang mengajukan untuk masuk sebagai peserta di SKPD anda.
      </b-alert>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.peserta.pesertaGantiSkpd"
        filter-route="admin.pendamping.filter"
        :args-route="{type: 'verifikasi'}"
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
            {{ row.item.pks.created_at | formatDateFull }}
          </template>
          <template slot="status" slot-scope="row">
            <b-badge
              pill
              :variant="getStatus(row.item.pindah_skpd.status_pindah)"
              class="p-1 pl-2 pr-2"
            >{{ row.item.pindah_skpd.status_pindah | capitalize }}</b-badge>
          </template>
          <template slot="dokumen" slot-scope="row">
            <b-link
              v-if="row.item.pindah_skpd.file_name"
              :href="row.item.pindah_skpd.original_file"
              target="_blank"
            >
              <h3>
                <b-badge
                  pill
                  variant="primary">
                  <i class="fe fe-file-text">
                    <span class="title-docs truncate">
                      {{ row.item.pindah_skpd.file_name }}
                    </span></i>
                </b-badge>
              </h3>
            </b-link>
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
            <template v-if="!$app.user.is_super_admin">
              <b-button
                ref="btnShow"
                v-if="$app.user.profil.skpd.id === row.item.pindah_skpd.skpd_baru.id"
                :disabled="isDisabled(row.item)"
                @click="modalVerifikasi(row.item.pindah_skpd.peserta_id, row.item.pindah_skpd.skpd_baru.id, row.item.slug_path, row.item.pindah_skpd.kecamatan_usaha, row.item.pindah_skpd.jenis_usaha_tujuan)"
                size="sm"
                v-b-tooltip.hover
                variant="primary"
                title="Verifikasi Pindah SKPD"
                class="mr-1"
              >
                <i class="fe fe-user-check"></i>
              </b-button>
            </template>
            <!-- <span
  v-if="
  !$app.user.is_super_admin &&
  row.item.pks.pendamping_id == null &&
  row.item.pks.urutan_tahapan_terakhir == 1"
  >
  <b-button
  ref="btnShow"
  v-if="$app.user.profil.skpd.id === row.item.pindah_skpd.skpd_baru.id"
  :disabled="
  row.item.pindah_skpd.status_pindah == 'diterima' ||
  row.item.pindah_skpd.status_pindah == 'ditolak'"

  @click="modalVerifikasi(row.item.pindah_skpd.peserta_id, row.item.pindah_skpd.skpd_baru.id, row.item.slug_path)"
  size="sm"
  v-b-tooltip.hover
  variant="primary"
  title="Verifikasi Pindah SKPD"
  class="mr-1"
  >
  <i class="fe fe-user-check"></i>
</b-button>
</span>
<span
v-if="
!$app.user.is_super_admin &&
(row.item.pks.pendamping_id !== null ||
row.item.pks.urutan_tahapan_terakhir > 1)"
>
<b-button
ref="btnShow"
v-if="$app.user.profil.skpd.id === row.item.pindah_skpd.skpd_baru.id"
:disabled="row.item.pindah_skpd.status_pindah == 'diterima' || row.item.pindah_skpd.status_pindah == 'ditolak' || row.item.pindah_skpd.status_menyetujui == null"
@click="modalVerifikasi(row.item.pindah_skpd.peserta_id, row.item.pindah_skpd.skpd_baru.id, row.item.slug_path)"
size="sm"
v-b-tooltip.hover
variant="primary"
title="Verifikasi Pindah SKPD"
class="mr-1"
>
<i class="fe fe-user-check"></i>
</b-button>
</span> -->
          </template>
        </b-table>
      </b-datatables>
    </b-card>

    <!-- modal verifikasi -->
    <b-modal size="xl" id="form-validasi" hide-footer centered v-model="modal">
      <template slot="modal-title">Validasi Ganti SKPD</template>
      <b-row v-if="dataPesertaSkpd != null">
        <b-col lg="6" md="6" sm="6">
          <b-card>
            <b-form-group label-cols="4" label="NIK">
              <strong>{{ dataPesertaSkpd.nik }}</strong>
            </b-form-group>
            <b-form-group label-cols="4" label="Nama">
              <strong>{{ dataPesertaSkpd.nama_peserta }}</strong>
            </b-form-group>
            <b-form-group label-cols="4" label="Nama">
              <strong>{{ dataPesertaSkpd.jenis_usaha_tujuan_kategori }}</strong>
            </b-form-group>
            <b-form-group label-cols="4" label="Skpd Lama">
              <strong>{{ dataPesertaSkpd.skpd_lama }}</strong>
            </b-form-group>
          </b-card>
        </b-col>

        <b-col lg="6" md="6" sm="6">
          <b-card>
            <b-form-group label-cols="4" label="Kecamatan Usaha">
              <strong>{{ dataPesertaSkpd.kecamatan_usaha_nama }}</strong>
            </b-form-group>
            <b-form-group label-cols="4" label="Alasan Pindah">
              <strong>{{ dataPesertaSkpd.alasan }}</strong>
            </b-form-group>
            <b-form-group label-cols="4" label="Alasan Pindah">
              <strong>{{ dataPesertaSkpd.jenis_usaha_tujuan_nama }}</strong>
            </b-form-group>
            <b-form-group label-cols="4" label="Skpd Baru">
              <strong>{{ dataPesertaSkpd.skpd_baru }}</strong>
            </b-form-group>
          </b-card>
        </b-col>
      </b-row>
      <ve-loading :active="loadingValidasi" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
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
              :disabled="loadingValidasi"
              class="mt-2 float-right"
            >Validasi</b-button>
          </div>
        </b-form>
      </b-card>
    </b-modal>

  </div>
</template>

<script>
import table from '../mixins/table'

export default {
  name: 'GantiSkpdList',
  filters: {
    capitalize: function (value) {
      if (!value) return ''
      value = value.toString()
      return value.charAt(0).toUpperCase() + value.slice(1)
    }
  },
  mixins: [table],
  data() {
    return {
      modal: false,
      loadingValidasi: false,
      peserta_id: null,
      slug_peserta: null,
      skpd_id: null,
      kecamatan_usaha_id : null,
      kabupaten_usaha_id : null,
      jenis_usaha_tujuan_id : null,
      jenis_usaha_tujuan_nama : null,
      dataPesertaSkpd: [],
      model: {
        status_validasi: 'diterima',
        catatan_validasi: '',
      },
      optionsValidate: [
      { text: 'Terima', value: 'diterima' },
      { text: 'Tolak', value: 'ditolak' },
      ],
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
        key: 'skpd',
        label: 'SKPD Lama',
        class: 'text-center',
        sortable: true
      },
      {
        key: 'asalan',
        label: 'Alasan Pindah',
        class: 'text-center',
        sortable: false
      },
      {
        key: 'dokumen',
        label: 'Berkas',
        class: 'text-center',
        sortable: false
      },
      {
        key: 'tahun_aktif',
        label: 'Tgl Pengajuan',
        class: 'text-center',
        sortable: true
      },
      {
        key: 'status',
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
        sortable: false
      },
      {
        key: 'dokumen',
        label: 'Berkas',
        class: 'text-center',
        sortable: false
      },
      {
        key: 'tahun_aktif',
        label: 'Tahun Aktif',
        class: 'text-center',
        sortable: true
      },
      {
        key: 'status',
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
    isDisabled(item){
      if (item.pindah_skpd.status_pindah == 'ditolak'){
        return true
      }else if (item.pindah_skpd.status_pindah == 'diterima' && item.pindah_skpd.tipe_pengajuan == 2 && item.pindah_skpd.status_menyetujui == 1){
        return true
      }else if (item.pindah_skpd.tipe_pengajuan == 2 && item.pindah_skpd.status_menyetujui == null){
        return true
      }else if (item.pindah_skpd.status_pindah == 'menunggu'){
        return false
      }else{
        return false
      }
    },
    getStatus(item){
      if(item == 'menunggu') return 'secondary'
      if(item == 'diterima') return 'success'
      if(item == 'ditolak') return 'danger'
    },

    modalVerifikasi(
    id = '',
    skpd_baru = '',
    slug = '',
    kecamatan_usaha_id = '',
    kabupaten_usaha_id = '',
    jenis_usaha_tujuan_id = '',
    jenis_usaha_tujuan_nama = '',
    )
    {
      this.modal = true
      this.peserta_id = id;
      this.skpd_id = skpd_baru;
      this.slug_peserta = slug;
      this.kecamatan_usaha_id = kecamatan_usaha_id;
      this.jenis_usaha_tujuan_id = jenis_usaha_tujuan_id;
      this.jenis_usaha_tujuan_nama = this.dataPesertaSkpd.jenis_usaha_tujuan_nama;
      this.kabupaten_usaha_id = this.dataPesertaSkpd.kabupaten_usaha_id;
      this.getPesertaSkpd()
    },

    async getPesertaSkpd() {
      let peserta = this.peserta_id
      let action = this.$app.route('admin.peserta.getPesertaGantiSkpd',{ peserta: peserta })

      try {
        let { data } = await this.$http.get(action, {})
        this.dataPesertaSkpd = data
        return data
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

    },

    async onSubmit() {
      this.loadingValidasi = true
      let action = this.$app.route('admin.peserta.pengajuanPindahSkpd',{ type: 'verifikasi' })

      try {
        let { data } = await this.$http.post(action, {
          status: this.model.status_validasi,
          catatan: this.model.catatan_validasi,
          peserta_id: this.peserta_id,
          skpd_id: this.skpd_id,
          slug_peserta: this.slug_peserta,
          kecamatan_usaha_id : this.kecamatan_usaha_id,
          kabupaten_usaha_id : this.dataPesertaSkpd.kabupaten_usaha_id,
          jenis_usaha_tujuan_id : this.jenis_usaha_tujuan_id,
          jenis_usaha_tujuan_nama : this.dataPesertaSkpd.jenis_usaha_tujuan_nama,
        })

        this.$app.noty[data.status](data.message)
        if(data.status == 'success') {
          this.$refs.datatable.refresh()
          this.model.status_validasi = 'diterima'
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
      this.loadingValidasi = false
      this.modal = false
    },

  }
}
</script>

<style lang="scss">
.truncate {
  width: 150px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  display: inline-block;
}
</style>
