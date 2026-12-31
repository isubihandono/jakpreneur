<template>
  <div>
    <b-card v-if="$app.user.can('Manage Peserta SKPD')">
      <template slot="header">
        <h3 class="card-title">Daftar Peserta</h3>
        <div
          class="card-options"
          v-if="this.$app.user.can('Manage Peserta SKPD')"
        >
          <b-button
            v-if="this.$app.user.can('Tambah Peserta PKT')"
            to="/peserta/create"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Peserta"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button>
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
        :search-route="
          $app.user.is_admin_pasar_jaya
            ? 'admin.peserta.pasar-jaya'
            : 'admin.peserta.search'
        "
        delete-route="admin.peserta.destroy"
        action-route="admin.peserta.batch_action"
        :args-route="{ startDate: model.start_date, endDate: model.end_date }"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="$app.user.is_admin_bpk ? false : true"
        :selected.sync="selected"
      >
        <template v-if="$app.user.is_admin_bank_dki">
          <template slot="filterDate">
            <div class="text-uppercase text-center">
              <h4>filter data</h4>
            </div>
            <b-row no-gutters class="mb-3 justify-content-end">
              <b-col md="4" class="pr-2">
                <b-form-group
                  label="Dari"
                  label-for="start_date"
                  :label-cols="3"
                  class="mb-0"
                >
                  <template slot="label">
                    <small>Dari</small>
                  </template>
                  <b-input-group size="md">
                    <p-datetimepicker
                      id="start_date"
                      name="start_date"
                      :config="configDate"
                      v-model="model.start_date"
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear>
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                </b-form-group>
              </b-col>
              <b-col md="4" class="pl-2">
                <b-form-group
                  label="Sampai"
                  label-for="end_date"
                  :label-cols="3"
                  class="mb-0"
                >
                  <template slot="label">
                    <small>Sampai</small>
                  </template>
                  <b-input-group size="md">
                    <p-datetimepicker
                      id="end_date"
                      name="end_date"
                      :config="configDate"
                      v-model="model.end_date"
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear>
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                </b-form-group>
              </b-col>
              <b-col md="2" class="pl-4 align-self-end">
                <b-button
                  type="submit"
                  variant="success"
                  block
                  size="md"
                  @click="onContextChanged"
                >
                  <i class="fe fe-search"></i>
                  Cari Data
                </b-button>
              </b-col>
            </b-row>
          </template>
        </template>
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
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox
              :value="true"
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
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="photo" slot-scope="row">
            <b-img
              fluid
              width="54"
              :src="row.item.photo"
              :alt="row.item.nama"
            ></b-img>
          </template>
          <template slot="nama" slot-scope="row">
            <div v-if="row.item.pelatihan">
              <b-btn
                variant="light"
                v-b-toggle="'pelatihan' + row.index"
                class="m-1 text-dark"
              >
                {{ row.value }}
                <i class="fe fe-chevrons-down"></i>
              </b-btn>
              <b-collapse :id="'pelatihan' + row.index">
                <b-card no-body class="bg-light shadow">
                  <div class="p-2 lext-left">
                    <b-badge
                      v-if="row.item.pelatihan.pelatihan"
                      variant="light"
                      class="text-dark text-left"
                    >Kelompok Sasaran:
                      {{ row.item.kelompok_sasaran }}</b-badge
                      >
                    <b-badge
                      v-if="row.item.pelatihan.pelatihan"
                      variant="light"
                      class="text-dark text-left"
                    >Pelatihan:
                      {{ row.item.pelatihan.pelatihan.nama }}</b-badge
                    >
                    <b-badge
                      v-if="row.item.pelatihan.angkatan"
                      variant="light"
                      class="text-dark text-left"
                    >Angkatan: {{ row.item.pelatihan.angkatan.nama }}</b-badge
                    >
                    <b-badge
                      v-if="row.item.pelatihan.angkatan"
                      variant="light"
                      class="text-dark text-left"
                    >Jadwal: {{ row.item.pelatihan.angkatan.mulai }} s/d
                      {{ row.item.pelatihan.angkatan.selesai }}</b-badge
                    >
                  </div>
                </b-card>
              </b-collapse>
            </div>
            <span v-else v-text="row.value"></span>
          </template>
          <template slot="nik" slot-scope="row">
            <span v-if="$app.user.is_admin_bpk">{{
              getRowNik(row.value)
            }}</span>
            <span v-text="row.value" v-else></span>
          </template>
          <template slot="ponsel" slot-scope="row">
            <span v-if="$app.user.is_admin_bpk">{{
              getRowPonsel(row.value)
            }}</span>
            <span v-text="row.value" v-else></span>
          </template>
          <template
            slot="active"
            slot-scope="row"
            v-if="!$app.user.is_admin_bank_dki"
          >
            <c-switch
              :checked="row.value"
              @change="
                row.item.active == false
                  ? onActiveToggle(row.item.slug_path)
                  : modalNonAktif(
                    row.item.slug_path,
                    row.item.active,
                    row.item.nama
                  )
              "
            ></c-switch>
            <!-- <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch> -->
            <span v-if="row.item.active == false && row.item.pesertaAktifHistory">
              <i
                class="fe fe-info"
                v-b-tooltip.bottom
                :title="row.item.pesertaAktifHistory.desc_nonaktif.nama"
              ></i>
            </span>
          </template>
          <template
            slot="pendamping"
            slot-scope="row"
            v-if="!$app.user.is_admin_pasar_jaya"
          >
            <span v-if="row.value !== null"
            >{{ row.value.nama }} ({{ row.value.idphl }})</span
            >
          </template>
          <template
            slot="kasatpel"
            slot-scope="row"
            v-if="!$app.user.is_admin_pasar_jaya"
          >
            <span v-if="row.value !== null"
            >{{ row.value.nama }} ({{ row.value.nrk }})</span
            >
          </template>
          <!-- <template slot="kelurahan" slot-scope="row" v-if="$app.user.is_admin_pasar_jaya">
            <span v-if="row.item.kelurahan !== null">{{ row.item.kelurahan }}</span>
          </template> -->
          <template
            slot="kota"
            slot-scope="row"
            v-if="$app.user.is_admin_pasar_jaya"
          >
            <span v-if="row.item.kabupaten !== null">{{
              row.item.kabupaten
            }}</span>
          </template>
          <template slot="skpd" slot-scope="row">
            <small>
              <read-more
                more-str="read more"
                :text="row.item.skpd ? row.item.skpd.nama : row.item.nama"
                link="#"
                less-str="read less"
                :max-chars="25"
              ></read-more>
            </small>
          </template>
          <template slot="tahun_aktif" slot-scope="row">
            <span v-if="$app.user.is_admin_pasar_jaya">
              {{ row.item.profil_kelompok_sasaran.created_at | formatYearOnly }}
            </span>
            <span v-else>
              {{ row.item.created_at | formatYearOnly }}
            </span>
          </template>
          <template
            slot="actions"
            slot-scope="row"
            v-if="!$app.user.is_admin_bank_dki"
          >

            <!-- <a
    :href="urlDownload(row.item.id)"
    class="btn btn-sm btn-success mr-1"
    target="_blank"
>
    <i class="fe fe-file"></i>
        </a> -->


            <b-button
              v-if="row.item.can_edit_user && !$app.user.is_admin_wilayah"
              size="sm"
              variant="primary"
              :to="{ name: 'users_edit', params: { id: row.item.pengguna } }"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <b-button
              size="sm"
              variant="info"
              :to="{
                name: 'lihat_riwayat_pembinaan',
                params: { id: row.item.id }
              }"
              v-b-tooltip.hover
              title="Lihat Riwayat Pembinaan"
              class="mr-1"
            >
              <i class="fe fe-list"></i>
            </b-button>



            <b-button
              v-if="row.item.can_view"
              size="sm"
              variant="secondary"
              :to="{ name: 'peserta_show', params: { id: row.item.slug_path } }"
              v-b-tooltip.hover
              title="Lihat Peserta"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{ name: 'peserta_edit', params: { id: row.item.slug_path } }"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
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
            <!-- <b-button
              v-if="$app.user.can('Manage Indikator Peserta')"
              size="sm"
              variant="primary"
              :to="{name: 'peserta_indikator_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Indikator"
              class="mr-1"
            >
              <i class="fe fe-dollar-sign"></i>
            </b-button> -->
            <b-button
              v-if="$app.user.is_admin_wilayah"
              size="sm"
              variant="warning"
              @click.prevent="onResetPassword(row.item.nik)"
              v-b-tooltip.hover
              title="Reset Password"
              class="mr-1"
            >
              <i class="fe fe-refresh-cw"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>

    <!-- modal -->
    <b-modal
      size="md"
      id="kategori-nonaktif"
      hide-footer
      centered
      v-model="modal"
      no-enforce-focus
      no-close-on-backdrop
      no-close-on-esc
    >
      <template slot="modal-title">Kenapa User Dinon-aktifkan ?</template>
      <ve-loading
        :active="loadingNonAktif"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <b-card class="shadow-none">
        <b-form @submit.prevent="onSubmit">
          <div class="">
            <b-form-radio-group
              id="kategoriNonAktif"
              v-model="model.kategoriNonAktif"
              stacked
              required
            >
              <b-form-radio
                v-for="item in optionsKategori"
                :key="item.id"
                :value="item"
              >
                {{ item.nama }}
              </b-form-radio>
            </b-form-radio-group>

            <b-button
              type="submit"
              variant="success"
              size="md"
              :disabled="loadingNonAktif"
              class="mt-2 float-right"
            >Non Aktifkan</b-button
            >
          </div>
        </b-form>
      </b-card>
    </b-modal>
  </div>
</template>

<script>
import table from '../mixins/table'

export default {
  name: 'PesertaList',
  mixins: [table],
  data() {
    return {
      modelName: 'peserta',
      resourceRoute: 'peserta',
      loadingNonAktif: false,
      kategoriNonAktif: null,
      modal: false,
      optionsKategori: [],
      model: {
        slug: '',
        active: '',
        kategoriNonAktif: '',
        nama: '',
        start_date: null,
        end_date: null
      },
      fields_all: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'active',
          label: 'Aktif',
          class: 'text-center',
          sortable: true
        },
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
          key: 'kecamatan',
          label: 'Kecamatan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'kabupaten',
          label: 'Kabupaten',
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
          key: 'pendamping',
          label: 'Pendamping',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kasatpel',
          label: 'Kasatpel',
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
          key: 'skpd',
          label: 'SKPD',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tahun_aktif',
          label: 'Tahun',
          class: 'text-center',
          sortable: true
        }
      ],
      fields_admin_dki_only: [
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
          key: 'kecamatan',
          label: 'Kecamatan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'kabupaten',
          label: 'Kabupaten',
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
          key: 'pendamping',
          label: 'Pendamping',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kasatpel',
          label: 'Kasatpel',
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
          key: 'skpd',
          label: 'SKPD',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tahun_aktif',
          label: 'Tahun',
          class: 'text-center',
          sortable: true
        }
      ],
      fields_pasarDjaya: [
        { key: 'nomor', label: '#' },
        {
          key: 'photo',
          label: 'Foto Profil',
          class: 'text-center'
        },
        // {
        //   key: 'nama',
        //   label: 'Nama Lengkap',
        //   sortable: true
        // },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'alamat',
          label: 'Alamat',
          class: 'text-left',
          sortable: true
        },
        // {
        //   key: 'kelurahan',
        //   label: 'Kelurahan',
        //   class: 'text-left',
        //   sortable: true
        // },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'kota',
          label: 'Kota',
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
          key: 'skpd',
          label: 'SKPD',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tahun_aktif',
          label: 'Tahun',
          class: 'text-center',
          sortable: true
        }
      ],
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true
      },
      actions: null
      // actions: {
      //   // destroy: 'Delete selected Peserta',
      //   activate: 'Activate selected Peserta',
      //   deactivate: 'Deactivate selected Peserta'
      // }
    }
  },
  computed: {
    fields: function() {
      if (this.$app.user.is_admin_bank_dki) return this.fields_admin_dki_only
      if (this.$app.user.is_admin_pasar_jaya) return this.fields_pasarDjaya
      return this.fields_all
    }
  },
  async created() {
    this.fetchData()
  },
  methods: {
    dataLoadProvider(ctx) {
      if (this.$app.user.is_admin_bank_dki) {
        if (this.model.start_date && this.model.end_date) {
          this.context.perPage = this.$refs.datasource.perPage
          this.context.currentPage = this.$refs.datasource.currentPage
          return this.$refs.datasource.loadData(ctx.sortBy, ctx.sortDesc)
        } else {
          ;[]
        }
      } else {
        this.context.perPage = this.$refs.datasource.perPage
        this.context.currentPage = this.$refs.datasource.currentPage
        return this.$refs.datasource.loadData(ctx.sortBy, ctx.sortDesc)
      }
    },
    async onResetPassword(nik) {
      let ask = await this.$app.swal({
        title: 'Apakah anda yakin?',
        text: 'Password anda akan di reset menjadi : 123456',
        type: 'question',
        showCancelButton: true,
        cancelButtonText: 'Tidak',
        cancelButtonColor: '#cd201f',
        confirmButtonText: 'Ya.'
      })

      if (ask.value) {
        try {
          this.loading = true
          let { data } = await this.$http.post(
            this.$app.route('admin.users.reset-password'),
            { nik: nik }
          )
          this.loading = false
          this.$app.noty.success('Reset password berhasil!.')
        } catch (e) {
          this.$app.error(e)
        }
      }
    },
    modalNonAktif(slug, active, nama) {
      if (active == true) {
        this.modal = true
        this.active = active
        this.slug = slug
        this.nama = nama
      }
    },
    async fetchData() {
      let url = this.$app.route('admin.general.searchKategoriNonAktif')
      let dataKategori = await this.$http.get(url)
      this.optionsKategori = dataKategori.data.items
    },
    async onSubmit() {
      let kategori = this.model.kategoriNonAktif.nama
      let confirm = await this.$app.swal({
        html:
          '<h5>Apakah anda yakin akan menon-aktifkan peserta nama "' +
          this.nama +
          '" dengan jenis kategori "' +
          kategori +
          '" ?</h5>',
        width: 500,
        showCloseButton: false,
        showCancelButton: true,
        confirmButtonText: 'Ya, Saya Yakin',
        confirmButtonColor: '#8dc659',
        cancelButtonText: 'Tidak',
        cancelButtonColor: '#dc3545'
      })

      if (confirm.value) {
        let kategoriNonAktif = this.model.kategoriNonAktif.id
        let router = this.$router
        let action = this.$app.route('admin.peserta-aktif-history.stores')

        try {
          let { data } = await this.$http.post(action, {
            slug: this.slug,
            kategori_id: kategoriNonAktif
          })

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
    getRowNik(item) {
      let lastNik = item.substr(item.length - 4)
      let nik = item.replace(lastNik, '****')
      return nik
    },
    getRowPonsel(item) {
      let lastPonsel = item.substr(item.length - 4)
      let ponsel = item.replace(lastPonsel, '****')
      return ponsel
    },
    urlDownload() {
      // return 'ibnu';
      return `${this.$app.frontend}/download/rekomendasi-peserta/}`
    },
  }
}
</script>
