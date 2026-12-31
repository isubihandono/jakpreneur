<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta Duplikat</h3>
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
      <b-card-sub-title>
        <div class="small text-dark">
          <div class="mt-2 mr-4">
            Jenis : {{ selectedFilter.type }}
          </div>
          <div class="mt-2 mr-4">
            Data : {{ selectedFilter.data }}
          </div>
        </div>
      </b-card-sub-title>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.dashboard.detail_duplicate"
        :args-route="{params:args}"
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
          <template slot="kelompok_sasaran" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="email" slot-scope="row">
            <small :class="selectedFilter.type == 'email' ? 'highlight' : ''">{{ row.item.email }}</small>
          </template>
          <template slot="ponsel" slot-scope="row">
            <small :class="selectedFilter.type == 'ponsel' ? 'highlight' : ''">{{ row.item.ponsel }}</small>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch :disabled="true" :checked="row.value"></c-switch>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
          <template
            slot="pendamping"
            slot-scope="row"
          >
            <span v-if="row.value !== null"
            >{{ row.value.nama }} ({{ row.value.idphl }})</span
            >
          </template>
          <template slot="skpd" slot-scope="row">
            <small>
              <read-more
                more-str="read more"
                :text="row.item.skpd ? row.item.skpd.nama : ''"
                link="#"
                less-str="read less"
                :max-chars="25"
              ></read-more>
            </small>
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
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '@/backend/mixins/table'
import Hashids from 'hashids'

export default {
  name: 'PesertaDuplicateDetail',
  mixins: [table],
  props: ['args'],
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
      fields_all: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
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
      ],
      fields_cstm: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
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
          key: 'pendamping',
          label: 'Pendamping',
          sortable: false
        },
        {
          key: 'skpd',
          label: 'SKPD',
          sortable: false
        },
      ],

    }
  },
  computed: {
    selectedFilter() {
      return this.decryptParams(this.args)
    },
    fields: function() {
      if (this.$app.user.is_admin_skpd || this.$app.user.is_kasatpel || this.$app.user.is_super_admin) return this.fields_cstm
      return this.fields_all
    }

  },
  async created(){
  },
  methods: {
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
        this.loadingNonAktif = true
        let kategoriNonAktif = this.model.kategoriNonAktif.id
        let router = this.$router
        let action = this.$app.route('admin.peserta-aktif-history.stores')

        try {
          let { data } = await this.$http.post(action, { slug : this.slug, kategori_id : kategoriNonAktif })

          this.$app.noty[data.status](data.message)
          // router.go(0)
          this.modal = false
          this.loadingNonAktif = false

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
    hexToString (hex) {
      var string = '';
      for (var i = 0; i < hex.length; i += 2) {
        string += String.fromCharCode(parseInt(hex.substr(i, 2), 16));
      }
      return string;
    },
    decryptParams(str){
      let salt = btoa(this.$app.appName);
      const hashids = new Hashids(salt, 5) // pad to length 10
      let decoded = hashids.decodeHex(str)
      let toString = JSON.parse(this.hexToString(decoded))
      return toString
    },
  }
}
</script>

<style lang="scss">
  .highlight {
    margin: 0 -0.4em;
    padding: 0.15em 0.6em;
    border-radius: 0.8em 0.3em;
    background: transparent;
    background-image: linear-gradient(
      to right,
      rgba(255, 225, 0, 0.1),
      rgba(255, 225, 0, 0.7) 4%,
      rgba(255, 225, 0, 0.3)
    );
    -webkit-box-decoration-break: clone;
    box-decoration-break: clone;
  }
</style>
