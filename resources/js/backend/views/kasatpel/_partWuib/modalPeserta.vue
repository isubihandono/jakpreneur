<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <form @submit.prevent="validasiPeserta">
      <b-card overflow-auto>
        <template slot="header">
          <h3 class="card-title">Validasi dan Absen Peserta Angkatan</h3>
          <div class="card-options">
            <b-button
              type="button"
              size="sm"
              variant="warning"
              @click="modalKehadiranPeserta(slug)"
              v-b-tooltip.hover
              title="Input Pertemuan Peserta"
              class="mr-5 card-title"
            >
              <i class="fe fe-plus-circle" style="color:rgb(47, 47, 47)">
                Input Pertemuan</i
              >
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
          search-route="admin.pelatihan-wuib.list-peserta"
          delete-route="admin.facility.destroyPengumuman"
          action-route="admin.event.batch_action"
          :args-route="{ slug_path: slug }"
          :length-change="true"
          :paging="true"
          :infos="false"
          :search="true"
          :export-data="false"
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
            sort-by="peserta_pelatihan_wuib.created_at"
            :sort-desc="true"
            v-model="showedItems"
          >
            <template slot="HEAD_checkbox" slot-scope="data">
              <b-form-checkbox
                ref="checkAll"
                v-model="isCheckedAll"
                :value="true"
                @click.native.stop
                @change="checkedAll($event)"
              ></b-form-checkbox>
            </template>
            <template
              slot="checkbox"
              slot-scope="row"
              v-if="row.item.is_kasatpel != 1"
            >
              <b-form-checkbox
                class="selector"
                :value="row.item.id"
                v-model="model.peserta_id"
                @click.native.stop
                @change="checkedOne($event, row.item.id)"
              ></b-form-checkbox>
            </template>

            <template slot="status" slot-scope="row">
              <pre>{{ $app.user.profil.skpd_id }}</pre>
              <b-badge v-if="row.item.status == 'ikut'" variant="info">
                <span>Ikut</span>
              </b-badge>
              <b-badge v-if="row.item.status == 'tidak_ikut'" variant="danger">
                <span>Tidak Ikut</span>
              </b-badge>
            </template>
            <template slot="actions" slot-scope="row">
              <b-button
                type="button"
                size="sm"
                variant="success"
                @click="modalAbsensiPeserta(row.item.slug_path, row.item.id)"
                v-b-tooltip.hover
                title="Input Absensi Peserta"
                class="mr-1"
                :disabled="isDisabledAbsen(row.item)"
              >
                <i class="fe fe-user"></i>
              </b-button>
              <b-button
                type="button"
                size="sm"
                variant="primary"
                v-b-tooltip.hover
                title="Masukkan NO. BAST"
                class="mr-1"
                @click="modalNomorBast(row.item)"
                :disabled="isDisabledBast(row.item)"
              >
              <i class="fe fe-edit"></i>
              </b-button>
              <b-button
                type="button"
                size="sm"
                variant="secondary"
                v-b-tooltip.hover
                title="Cetak BAST Peserta"
                class="mr-1"
                @click="onPDF(row.item)"
                :disabled="isDisabledCetak(row.item)"
              >
                <fa-icon icon="print"></fa-icon>
              </b-button>
            </template>
          </b-table>
        </b-datatables>

        <b-row slot="footer">
          <b-col>
            <b-button
              @click.stop="$router.go(-1)"
              exact
              class="float-right"
              variant="danger"
              size="sm"
              >Batal</b-button
            >
          </b-col>
          <b-col>
            <b-button
              type="submit"
              variant="success"
              size="sm"
              class="float-left"
              >Validasi</b-button
            >
          </b-col>
        </b-row>
      </b-card>
    </form>

    <b-modal v-model="modalKehadiran" hide-footer>
      <modal-kehadiran-peserta :slug="slugPath"></modal-kehadiran-peserta>
    </b-modal>

    <!-- modal verifikasi -->
    <b-modal
      size="md"
      id="form-validasi"
      hide-footer
      centered
      v-model="modalAbsensi"
    >
      <template slot="modal-title">
        {{ resPertemuan.angkatan_nama }}
        <br />
        <small>Total Pertemuan </small
        ><strong>{{ resPertemuan.total_pertemuan }}</strong>
      </template>
      <ve-loading
        :active="loadingValidasi"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <b-card class="shadow-none">
        <b-form @submit.prevent="onSubmit(slug)">
          <h4>
            Absensi Kehadiran
            <strong
              >Pertemuan
              {{
                resPertemuan.pertemuan == resPertemuan.total_pertemuan
                  ? 'Terakhir'
                  : resPertemuan.pertemuan
              }}</strong
            >
          </h4>
          <div class="mt-5">
            <b-form-group style="font-size: 18px;">
              <b-form-radio-group
                class="pt-1 xl"
                v-model="model.status_absen"
                :options="optSelected"
                name="status_absen"
                v-validate="'required'"
                data-vv-name="status_absen"
                data-vv-as="status_absen"
              ></b-form-radio-group>

              <invalid-feedback
                :error="errors.first('status_absen')"
              ></invalid-feedback>
            </b-form-group>

            <b-button
              type="submit"
              variant="success"
              size="md"
              :disabled="loadingValidasi"
              class="mt-2 float-right"
              >SIMPAN</b-button
            >
          </div>
        </b-form>
      </b-card>
    </b-modal>
    <b-modal
      size="md"
      id="form-validasi"
      hide-footer
      centered
      v-model="modalInputNomor"
    >
      <template slot="modal-title">
        <small>Input Nomor BAST </small>
      </template>
      <ve-loading
        :active="loadingValidasi"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <b-card class="shadow-none">
        <b-form @submit.prevent="onSubmitNomorBast(slugData)">
          <div class="mt-5">
            <b-form-group
              label="Nomor BAST"
              label-for="nomor_bast"
              :label-cols="3"
              ><b-form-group style="font-size: 18px;">
                <b-form-input
                  id="nomor_bast"
                  name="nomor_bast"
                  v-model="model.nomor_bast"
                  v-validate="'required'"
                  data-vv-name="nomor_bast"
                  data-vv-as="Nomor BAST"
                  data-vv-delay="600"
                  required
                  :class="{ 'is-invalid': errors.has('nomor_bast') }"
                  autocomplete="off"
                >
                </b-form-input>

                <invalid-feedback
                  :error="errors.first('nomor_bast')"
                ></invalid-feedback> </b-form-group
            ></b-form-group>

            <b-button
              type="submit"
              variant="success"
              size="md"
              :disabled="loadingValidasi"
              class="mt-2 float-right"
              >SIMPAN</b-button
            >
          </div>
        </b-form>
      </b-card>
    </b-modal>
  </div>
</template>

<script>
import table from '../../../mixins/table'
import form from '../../../mixins/form'
// import moment from 'moment'

export default {
  name: 'ModalPeserta',
  mixins: [table, form],
  components: {
    modalKehadiranPeserta: () =>
      import('@/backend/views/kasatpel/_partWuib/modalKehadiranPeserta.vue')
    // modalAbsensiPeserta: () =>
    // import('@/backend/views/kasatpel/_partWuib/modalAbsensiPeserta.vue'),
  },
  mixins: [table],
  props: {
    slug: {
      type: String,
      default: null
    }
  },
  data() {
    return {
      model: {
        pertemuan: null,
        status_absen: null,
        peserta_id: [],
        nomor_bast: null
        // hari_masuk: null,
      },
      isCheckedAll: false,
      peserta_wuib_id: null,
      loading: false,
      loadingValidasi: false,
      modalKehadiran: false,
      modalAbsensi: false,
      slugPath: null,
      resPertemuan: [],
      cekPertemuan: [],
      checkExist: [],
      modalInputNomor: false,
      optSelected: [
        { text: 'Hadir', value: 1 },
        { text: 'Tidak', value: -1 }
      ],

      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'checkbox' },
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
          key: 'kk',
          label: 'KK',
          sortable: true
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          sortable: true
        },
        {
          key: 'status',
          label: 'status',
          sortable: true
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: true
        }
      ]
    }
  },

  methods: {
    isDisabledBast(item) {
      // button input bast
      if (
        // item.is_validated == 1 &&
        // item.is_kasatpel == 1 &&
        item.nomor_bast != null
        ) {
        return true
      } else {
        return false
      }
    },

    isDisabledCetak(item) {
      // button cetak bast
      if (
        item.is_validated == 1 &&
        item.is_kasatpel == 1 &&
        item.nomor_bast !== null &&
        item.is_absen == 9
        ) {
        return false
      } else {
        return true
      }
    },

    isDisabledAbsen(item) {
      // button absen
      if (
        item.is_validated == 1 &&
        item.is_kasatpel == 1 &&
        item.is_absen == 9
      ) {
        return true
      } else {
        return false
      }
    },

    // dateNow(date) {
    //   return moment(date).format('YYYY-MM-DD');
    // },

    // dateParse(item) {
    //   return moment(item.pelatihan_angkatan_wuib.tanggal_mulai_pelatihan).format('YYYY-MM-DD');
    // },

    modalKehadiranPeserta(data) {
      this.modalKehadiran = true
      this.slugPath = data
      this.cekPertemuanExist()
    },

    async cekPertemuanExist() {
      this.loading = false
      let { data } = await this.$http
        .post(
          this.$app.route('admin.pelatihan-wuib.cek-pertemuan-exist', {
            slug_path: this.slugPath
          })
        )
        .catch(error => {
          return { data: { type: false } }
        })

      this.loading = false
      if (data.type == 'success') {
        if (!this.isEmptyObject(data.data)) {
          this.modalKehadiran = false
          this.$app.alert.warning(
            'Pertemuan untun angkatan  <br/> <strong>' +
              data.angkatan_nama +
              ' SUDAH ADA </strong>'
          )
          this.loading = false
          return true
        } else {
          this.modalKehadiran = true
          this.loading = false
          return false
        }
      }
      return false
    },

    checkedAll(e) {
      let vm = this
      if (e) {
        this.showedItems.forEach(item => {
          vm.model.peserta_id.push(item.id)
        })
      } else {
        this.model.peserta_id = []
      }
    },
    checkedOne(chk, item) {
      if (!chk) {
        this.isCheckedAll = false
      }
    },

    modalAbsensiPeserta(slug = '', id = '') {
      this.modalAbsensi = true
      this.slugPath = slug
      this.peserta_wuib_id = id
      this.fetchData()
      this.cekAbsenExist()
    },

    async cekAbsenExist() {
      this.loading = false
      let { data } = await this.$http
        .post(
          this.$app.route('admin.pelatihan-wuib.cek-absen-exist', {
            slug_path: this.slugPath
          })
        )
        .catch(error => {
          return { data: { type: false } }
        })

      this.loading = true
      if (data.type == 'success') {
        if (!this.isEmptyObject(data.data)) {
          this.modalAbsensi = false
          this.$app.alert.warning('Pertemuan Hari ini anda sudah absen')
          this.loading = false
          return true
        } else {
          this.modalAbsensi = true
          this.loading = false
          return false
        }
      }
      return false
    },

    async fetchData() {
      let action = this.$app.route('admin.pelatihan-wuib.show-pertemuan', {
        slug_path: this.slugPath
      })

      try {
        let { data } = await this.$http.get(action, {})
        this.resPertemuan = data.data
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

    // validasi peserta kasatpel
    async validasiPeserta() {
      let valid = await this.$validator.validate()
      if (!valid) return false

      let verif = await this.$app.swal({
        title:
          'Anda akan memverifikasi data peserta dan Akan mengundang peserta ke tahap berikut nya. Anda yakin?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e55400',
        confirmButtonText: 'Ya! Setuju.'
      })
      if (verif.value) {
        let slug = this.slug

        let action = this.$app.route('admin.pelatihan-wuib.validasi-kasatpel', {
          slug_path: slug
        })
        this.loading = true

        let frm = new FormData()

        let formData = this.$app.objectToFormData(this.model, frm)

        try {
          let { data } = await this.$http.post(action, formData)
          this.loading = false

          this.$app.noty[data.status](data.message)
          // this.resetForm()
          if (data.status == 'success') {
            this.$router.go(-0)
          }
        } catch (e) {
          this.loading = false

          if (!e.response) {
            this.$app.error(e)
            return
          }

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

          let { data } = e.response
          if (typeof data.message !== 'undefined') {
            this.$app.error(data.message)
          }
        }
      }
    },

    //submit absensi
    async onSubmit(data) {
      // let vm = this
      // let valid = await vm.$validator.validate()

      // if (!valid) return false

      // this.loading = true
      let slugPath = data
      let router = vm.$router
      let action = this.$app.route(
        'admin.pelatihan-wuib.store-absensi-kehadiran',
        {
          slug_path: slugPath
        }
      )
      try {
        let { data } = await this.$http.post(action, {
          pelatihan_wuib_id: this.resPertemuan.pelatihan_wuib_id,
          peserta_wuib_id: this.peserta_wuib_id,
          status_absen: this.model.status_absen,
          pertemuan: this.resPertemuan.pertemuan,
          pertemuan_id: this.resPertemuan.id_absensi
        })

        this.loading = false
        if (data.type == 'success') {
          this.$app.noty[data.type](data.message)
          this.modalAbsensi = false
        } else {
          this.$app.alert.warning(
            '<br/> <strong>' + data.pesanError + ' </strong>'
          )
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
    },
    async onSubmitNomorBast(data) {
      let slugPath = data
      let router = vm.$router
      let action = this.$app.route('admin.pelatihan-wuib.store-nomor-bast', {
        slug_path: slugPath
      })
      let formData = this.$app.objectToFormData(this.model)
      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false

        this.$app.noty[data.status](data.message)
        // this.resetForm()
        if (data.status == 'success') {
          this.modalInputNomor = false
          router.go(0)
        }
      } catch (e) {
        this.loading = false

        if (!e.response) {
          this.$app.error(e)
          return
        }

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

        let { data } = e.response
        if (typeof data.message !== 'undefined') {
          this.$app.error(data.message)
        }
      }
    },
    async modalNomorBast(item) {
      this.modalInputNomor = true
      this.slugData = item
      this.model.nomor_bast = this.slugData.nomor_bast
    },
    async onPDF(item) {
      let data = item
      let slug_path = data.slug_path

      window.open(
        window.location.origin +
          '/backend/pelatihan-wuib/bast/' +
          slug_path +
          '/',
        '_blank'
      )
    }
  }
}
</script>

<style></style>
