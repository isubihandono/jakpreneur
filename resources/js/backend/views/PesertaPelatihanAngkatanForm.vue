<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row class="justify-content-center">
      <b-col xl="12">
        <b-card v-if="pelatihan" v-cloak>
          <h4 class="card-title" slot="header">{{ pelatihan.pelatihan.nama }}</h4>
          <b-form-group horizontal label="Angkatan">
            <p class="border rounded p-2">{{ pelatihan.nama }}</p>
          </b-form-group>
          <b-form-group horizontal label="Jadwal">
            <p class="border rounded p-2">{{ pelatihan.mulai }} s/d {{ pelatihan.selesai }}</p>
          </b-form-group>
          <b-form-group horizontal label="Kuota Peserta">
            <p class="border rounded p-2">{{ pelatihan.kuota }}</p>
          </b-form-group>
          <b-form-group label="Keterangan">
            <p class="border rounded p-2">{{ pelatihan.keterangan }}</p>
          </b-form-group>
        </b-card>
        <b-card>
          <template slot="header">
            <h3 class="card-title">Daftar Peserta</h3>
            <div class="card-options">
              <b-button
                class="text-uppercase bg-orange border-warning shadow"
                v-b-tooltip.hover
                title="Refresh Data"
                @click.stop="onContextChanged"
              >
                <i class="fe fe-refresh-cw"></i> Perbaharui
              </b-button>
            </div>
          </template>

          <b-card v-if="$app.user.is_admin_skpd" bg-variant="light" text-variant="dark">
            <b-row>
              <b-col md="2">
                <label for="add_peserta">Nama/NIK Peserta</label>
              </b-col>
              <b-col md="8">
                <v-select2
                  id="add_peserta"
                  label="nama"
                  multiple
                  v-model="addPeserta"
                  :options="pesertas"
                  @search="onSearchPeserta"
                  @search:focus="startSearchPeserta"
                >
                  <template slot="no-options">Ketik Nama/NIK</template>
                  <template slot="option" slot-scope="option">
                    <div class="d-center">{{ option.nama }}</div>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div class="selected d-center text-dark">{{ option.nama }}</div>
                  </template>
                </v-select2>
              </b-col>
              <b-col md="2">
                <b-button variant="primary" size="lg" class="shadow text-uppercase" @click.stop="tambahPeserta">Tambahkan</b-button>
              </b-col>
            </b-row>
          </b-card>

          <b-datatable
            ref="datasource"
            @context-changed="onContextChanged"
            search-route="admin.peserta-angkatan.search"
            delete-route="admin.peserta-angkatan.destroy"
            action-route="admin.peserta-angkatan.batch_action"
            :args-route="{pelatihan_angkatan: id}"
            :actions="actions"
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
              :sort-desc="false"
            >
              <template slot="HEAD_checkbox" slot-scope="data"></template>
              <template slot="checkbox" slot-scope="row">
                <b-form-checkbox v-if="$app.user.is_admin_skpd" :value="row.item.id" v-model="selected"></b-form-checkbox>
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
              <template slot="ponsel" slot-scope="row">
                <span v-text="row.item.peserta.ponsel"></span>
              </template>
              <template slot="status" slot-scope="row">
                <b-badge
                  pill
                  :variant="getStatusVariant(row.item.status)"
                >{{ getStatusLabel(row.item.status) }}</b-badge>
              </template>
              <template slot="photo" slot-scope="row">
                <b-img
                  v-if="row.item.peserta"
                  fluid
                  :src="row.item.peserta.photo"
                  :alt="row.item.peserta.nama"
                ></b-img>
              </template>
              <template slot="actions" slot-scope="row">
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
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'PesertaPelatihanAngkatanForm',
  props: ['id'],
  data() {
    return {
      loading: false,
      pelatihan: false,
      pesertas: [],
      addPeserta: [],
      model: {
        nik: '',
        kk: '',
        email: '',
        ponsel: '',
        nama: '',
        jenis_kelamin: '',
        tempat_lahir: '',
        alamat: '',
        kelompok_sasaran: '',
        tahapan: '',
        photo: '/images/avatar.png',
        active: ''
      },
      selected: [],
      stacked: false,
      fields: [
        // { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'checkbox' },
        {
          key: 'photo',
          label: 'Photo',
          class: 'text-center'
        },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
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
        // {
        //   key: 'status',
        //   label: 'Status',
        //   class: 'text-center',
        //   sortable: true
        // },
        {
          key: 'created_at',
          label: 'Tanggal Mendaftar',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: {
        remove: 'Hapus Peserta dari angkatan tersebut'
      }
    }
  },
  async created() {
    this.fetchData()
    if (! this.$app.user.is_admin_skpd) this.actions = null
  },
  methods: {
    async fetchData() {
      this.loading = true
      let { data } = await this.$http.get(
        this.$app.route('admin.pelatihan-angkatan.show', {
          pelatihan_angkatan: this.id
        })
      )
      this.pelatihan = data
      this.loading = false
    },
    onSearchPeserta(search, loading) {
      loading(true)
      this.searchPeserta(loading, search, this)
    },
    searchPeserta: _.debounce((loading, search, vm) => {
      vm.$http
        .get(
          vm.$app.route('admin.peserta-angkatan.search_pendaftar', {
            q: search,
            pelatihan_angkatan: vm.id
          })
        )
        .then(res => {
          return res.data.items.map(p => {
            return { id: p.id, nama: p.peserta.nama }
          })
        })
        .then(data => {
          vm.pesertas = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
        })
    }, 450),
    startSearchPeserta() {
      this.onSearchPeserta('', () => {})
    },
    dataLoadProvider(ctx) {
      return this.$refs.datasource.loadData(ctx.sortBy, ctx.sortDesc)
    },
    onContextChanged() {
      return this.$refs.datatable.refresh()
    },
    onDelete(id) {
      this.$refs.datasource.deleteRow({ registrasi: id })
    },
    async tambahPeserta() {
      if (this.addPeserta.length == 0) return
      // let result = await window.swal({
      //   title: this.$t('labels.are_you_sure'),
      //   type: 'warning',
      //   showCancelButton: true,
      //   cancelButtonText: this.$t('buttons.cancel'),
      //   confirmButtonColor: '#dd4b39',
      //   confirmButtonText: this.$t('buttons.confirm')
      // })

      // if (result.value) {
      try {
        let formData = this.$app.objectToFormData(this.addPeserta)
        let { data } = await this.$http.post(
          this.$app.route('admin.peserta-angkatan.store', {
            pelatihan_angkatan: this.id
          }),
          formData
        )

        this.$app.alert[data.status](data.message)
        this.addPeserta = []
        this.$refs.datatable.refresh()
      } catch (e) {
        this.$app.error(e)
      }
      // }
    },
    getStatusVariant(msg) {
      if (msg == 'verifikasi_diterima') return 'success'
      if (msg == 'validasi_diterima') return 'success'
      if (msg == 'verifikasi_ditolak') return 'danger'
      if (msg == 'validasi_ditolak') return 'danger'
      return 'secondary'
    },
    getStatusLabel(msg) {
      if (msg == 'verifikasi_diterima') return 'Verifikasi Ok'
      if (msg == 'validasi_diterima') return 'Selesai'
      if (msg == 'verifikasi_ditolak') return 'Verifikasi Ditolak'
      if (msg == 'validasi_ditolak') return 'Validasi Ditolak'
      return 'Belum divalidasi'
    }
  }
}
</script>

<style>
.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}
</style>
