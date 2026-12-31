<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta</h3>
        <div class="card-options" v-if="this.$app.user.can('Lihat Peserta Pendamping')">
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
        search-route="admin.lihat-peserta.search"
        action-route="admin.lihat-peserta.batch_action"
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
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_view"
              :to="{name: 'peserta_show', params: {id: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
            <b-badge v-b-tooltip.hover title="Peserta Non DKI" v-if="row.item.ktp_jakarta == 0" pill variant="info">&nbsp;</b-badge>
          </template>
          <template slot="aktif" slot-scope="row">
            <c-switch :checked="row.item.active" @change="row.item.active == false ? onActiveToggle(row.item.slug_path) : modalNonAktif(row.item.slug_path, row.item.active, row.item.nama)"></c-switch>
            <span v-if="row.item.active == false">
              <i class="fe fe-info" v-b-tooltip.bottom :title="row.item.pesertaAktifHistory.desc_nonaktif.nama"></i>
            </span>
          </template>
          <template slot="kelompok_sasaran" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="pelatihan" slot-scope="row">
            <span v-if="!isEmptyObject(row.value.pelatihan)" v-text="row.value.pelatihan.nama"></span>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch :disabled="true" :checked="row.value"></c-switch>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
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
            <b-button
              size="sm"
              :variant="row.item.peserta_identifkasi ? 'warning' : 'primary'"
              :to="{name: 'peserta_identifikasi', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Identifikasi Peserta"
              class="mr-1"
              :disabled="$app.user.is_kasatpel ? true : false"
            >
              <i class="fe fe-user-check"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>

    <!-- modal -->
    <b-modal size="md" id="kategori-nonaktif" hide-footer centered v-model="modal" no-enforce-focus no-close-on-backdrop no-close-on-esc>
      <template slot="modal-title">Kenapa User Dinon-aktifkan ?</template>
      <ve-loading :active="loadingNonAktif" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <b-card class="shadow-none">
        <b-form @submit.prevent="onSubmit">
          <div class="">

            <b-form-radio-group
              id="kategoriNonAktif"
              v-model="model.kategoriNonAktif"
              stacked
              required
            >
              <b-form-radio v-for="item in optionsKategori" :key="item.id" :value="item">
                {{ item.nama }}
              </b-form-radio>
            </b-form-radio-group>

            <b-button
              type="submit"
              variant="success"
              size="md"
              :disabled="loadingNonAktif"
              class="mt-2 float-right"
            >Non Aktifkan</b-button>
          </div>
        </b-form>
      </b-card>
    </b-modal>
  </div>
</template>

<script>
import table from '../mixins/table'

export default {
  name: 'IdentifikasiPesertaList',
  mixins: [table],
  data() {
    return {
      modelName: 'lihat_peserta',
      resourceRoute: 'lihat-peserta',
      loadingNonAktif: false,
      kategoriNonAktif: null,
      modal: false,
      model: {
        slug: '',
        active: '',
        kategoriNonAktif: '',
        nama: '',
      },
      optionsKategori: [],
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'aktif',
          label: 'Aktif',
          class: 'text-center',
          sortable: true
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
          key: 'kelompok_sasaran',
          label: 'Kelompok Sasaran',
          sortable: false
        },
        {
          key: 'login_terakhir',
          label: 'Login Terakhir',
          class: 'text-center',
          sortable: true
        }
      ]
    }
  },
  async created(){
    this.fetchData()
  },
  methods: {
    modalNonAktif(slug, active, nama){
      if (active == true) {
        this.modal = true
        this.active = active
        this.slug = slug
        this.nama = nama
      }
    },
    async fetchData(){
      let url = this.$app.route('admin.general.searchKategoriNonAktif')
      let dataKategori = await this.$http.get(url)
      this.optionsKategori = dataKategori.data.items
    },
    async onSubmit() {
      let kategori = this.model.kategoriNonAktif.nama
      let confirm = await this.$app.swal({
        html: '<h5>Apakah anda yakin akan menon-aktifkan peserta nama "'+this.nama+'" dengan jenis kategori "'+kategori+'" ?</h5>',
        width: 500,
        showCloseButton: false,
        showCancelButton: true,
        confirmButtonText: 'Ya, Saya Yakin',
        confirmButtonColor: '#8dc659',
        cancelButtonText: 'Tidak',
        cancelButtonColor: '#dc3545',
      })

      if (confirm.value) {
        let kategoriNonAktif = this.model.kategoriNonAktif.id
        let router = this.$router
        let action = this.$app.route('admin.peserta-aktif-history.stores')

        try {
          let { data } = await this.$http.post(action, { slug : this.slug, kategori_id : kategoriNonAktif })

          this.$app.noty[data.status](data.message)
          // router.go(0)
          this.modal = false

          return this.$refs.datatable.refresh()

        } catch (error) {
          if (error.response.status === 422) {
            this.validation = error.response.data
            return
          }

          if (error.response.status === 419) {
            this.$app.error('auth session has expire, refreshing the page...')
            windows.location.href = '/login'
            return
          }
          this.$app.error(error)
        }
      } else if (confirm.value === undefined) {
        this.modal = false

        // return this.$refs.datatable.refresh()
      }
    },
  }
}
</script>
