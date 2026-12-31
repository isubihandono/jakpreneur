<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card v-if="peserta" v-cloak>
            <h3 class="card-title" slot="header">Profil Peserta</h3>
            <b-form-group label="Nama Lengkap" horizontal>
              <p class="border rounded p-2">{{ peserta.nama }}</p>
            </b-form-group>
            <b-form-group label="NIK" horizontal>
              <p class="border rounded p-2">{{ peserta.nik }}</p>
            </b-form-group>
            <b-form-group label="Nomor KK" horizontal>
              <p class="border rounded p-2">{{ peserta.kk }}</p>
            </b-form-group>
            <b-form-group label="Alamat Domisili" horizontal>
              <p
                class="form-control"
              >{{ peserta.domisili_ktp ? peserta.alamat : peserta.domisili_alamat }}</p>
            </b-form-group>
            <b-form-group label="Harapan Bergabung" horizontal>
              <p class="border rounded p-2">{{ harapanBergabung }}</p>
            </b-form-group>
            <b-form-group label="Pelatihan yang ingin diikuti" horizontal>
              <p class="border rounded p-2">{{ namaPelatihan }}</p>
            </b-form-group>
          </b-card>
          <b-card>
            <h3 class="card-title" slot="header">Verifikasi Berkas Peserta</h3>
            <b-form-group
              label="Ceklis Pemberkasan Dokumen"
              label-for="ceklis"
              horizontal
              :label-cols="3"
              :feedback="feedback('ceklis')"
            >
              <b-form-checkbox-group stacked v-model="model.ceklis" name="ceklis[]">
                <b-form-checkbox
                  v-for="(item,index) in dokumenCeklis"
                  :key="index"
                  v-b-tooltip.right
                  :title="item.keterangan"
                  :value="item.id"
                >{{ item.nama_dokumen }}</b-form-checkbox>
              </b-form-checkbox-group>
            </b-form-group>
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
              :items="dokumenPemberkasan"
            >
              <template slot="nama" slot-scope="row">
                <span v-text="row.value"></span>
              </template>
              <template slot="file" slot-scope="row">
                <b-list-group>
                  <b-list-group-item v-for="f in row.item.media" :key="f.id">
                    <b-link
                      target="_blank"
                      :href="$app.route('admin.download.show',{media: f.slug_path})"
                    >
                      <i class="fe fe-file"></i>
                      {{ f.file_name }} ({{ f.size | formatSize }})
                    </b-link>
                  </b-list-group-item>
                </b-list-group>
              </template>
              <template slot="created_at" slot-scope="row">{{ row.item.media[0].created_at }}</template>
            </b-table>

            <!-- <b-form-group
              label="File Berkas Tambahan"
              label-for="berkas"
              horizontal
              :label-cols="3"
              :feedback="feedback('berkas')"
            >
              <p>
                <b-button variant="light" v-if="hasUpload" :href="fileUrl">
                  <i class="fe fe-file"></i> Unduh File Berkas Peserta
                </b-button>
                <span v-else>Tidak ada</span>
              </p>
            </b-form-group>-->
            <b-form-group label="Hasil Verifikasi" horizontal :label-cols="3">
              <b-form-radio-group
                id="status"
                required
                v-model="model.status_verifikasi_berkas"
                name="status"
              >
                <b-form-radio value="verifikasi_diterima">Sesuai</b-form-radio>
                <b-form-radio value="verifikasi_ditolak">Tidak Sesuai</b-form-radio>
              </b-form-radio-group>
            </b-form-group>

            <b-form-group
              v-if="allowSetJadwal"
              horizontal
              :label-cols="3"
            >
              <template slot="label">
                Jadwal Pelatihan <i class="fe fe-check-square text-danger"></i>
              </template>
              <b-form-radio-group
                v-if="adaJadwalPelatihan"
                id="jadwal_pelatihan"
                v-model="model.pelatihan_angkatan_id"
                stacked
                required
              >
                <b-form-radio v-for="item in jadwalPelatihan" :key="item.nama" :value="item.id">
                  {{ item.nama }} ({{ item.mulai }} s/d {{ item.selesai }})
                  <small
                    class="font-weight-bold"
                  >Kuota {{ item.kuota }} tersedia {{ item.kuota - item.sum_peserta }}</small>
                </b-form-radio>
              </b-form-radio-group>
              <p v-else class="border rounded p-3 font-weight-bold font-italic"> Tidak ada jadwal pelatihan atau semua jadwal pelatihan sudah penuh atau telah selesai.</p>
            </b-form-group>

            <b-form-group
              label="Catatan Verifikasi"
              label-for="catatan_verifikasi_berkas"
              horizontal
              :label-cols="3"
              :feedback="feedback('catatan_verifikasi_berkas')"
            >
              <b-form-textarea
                id="catatan_verifikasi_berkas"
                name="catatan_verifikasi_berkas"
                required
                v-model="model.catatan_verifikasi_berkas"
                :state="state('catatan_verifikasi_berkas')"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>

            <b-row slot="footer">
              <b-col>
                <b-button
                  to="/verifikasi-pemberkasan"
                  exact
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-right"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Cek Pemberkasan Pendamping')"
                >Save</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
// import form from '../../mixins/form'

export default {
  name: 'VerifikasiPemberkasanForm',
  props: ['id'],
  // mixins: [form],
  data() {
    return {
      loading: false,
      validation: {},
      pending: false,
      dokumenPemberkasan: [],
      jadwalPelatihan: null,
      modelName: 'verifikasi_pemberkasan',
      resourceRoute: 'verifikasi-pemberkasan',
      listPath: '/verifikasi-pemberkasan',
      model: {
        id: null,
        id_berkas: null,
        berkas_slug_path: null,
        pelatihan: null,
        kelompok_sasaran: null,
        pelatihan_angkatan_id: null,
        status_verifikasi_berkas: null,
        catatan_verifikasi_berkas: null,
        peserta: null,
        berkas: null,
        ceklis: []
      },
      fields: [
        {
          key: 'nama',
          label: 'Nama Dokumen',
          sortable: true
        },
        {
          key: 'file',
          label: 'File',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal Upload',
          class: 'text-center',
          sortable: true
        }
      ]
    }
  },
  computed: {
    adaJadwalPelatihan() {
      return !this.isEmptyObject(this.jadwalPelatihan);
    },
    isNew() {
      return this.model.id_berkas === undefined || this.model.id_berkas === null
    },
    allowSetJadwal: function() {
      return this.model.status_verifikasi_berkas == 'verifikasi_diterima' && this.$app.user.is_kasatpel
    },
    dokumenCeklis: function() {
      return this.model.pelatihan !== null
        ? this.model.pelatihan.dokumen.ceklis
        : []
    },
    namaPelatihan: function() {
      return this.model.pelatihan !== null ? this.model.pelatihan.nama : null
    },
    harapanBergabung: function() {
      return this.model.kelompok_sasaran !== null ? this.model.kelompok_sasaran.nama : null
    },
    peserta: function() {
      return this.model.peserta
    },
    // dokumenPemberkasan: function() {
    //   return this.model.berkas !== null
    //     ? this.model.berkas.dokumen_pemberkasan
    //     : []
    // },
    hasUpload: function() {
      return this.model.berkas !== null ? this.model.berkas.has_upload : false
    },
    fileUrl: function() {
      return this.model.berkas !== null ? this.model.berkas.file_url : null
    },
    statusVerifikasi: function() {
      return this.model.berkas !== null ? this.model.berkas.status : null
    }
  },
  watch: {
    'model.status_verifikasi_berkas': function(newValue, oldValue) {
      if (newValue == 'verifikasi_diterima' && this.model.ceklis.length == 0) {
        let vm = this
        this.$nextTick(() => {
          vm.model.status_verifikasi_berkas = oldValue
        })
        this.$app.alert.warning('Minimal satu dokumen pemberkasan harus sudah diceklis!')
      }
    },
    'model.ceklis': function(newValue, oldValue) {
      if (this.model.status_verifikasi_berkas == 'verifikasi_diterima' && newValue.length == 0) {
        let vm = this
        this.$nextTick(() => {
          vm.model.ceklis = oldValue
        })
        this.$app.alert.warning('Minimal satu dokumen pemberkasan harus sudah diceklis!')
      }
    }
  },
  async created() {
    await this.fetchData()
    this.model.id_berkas =
      this.model.berkas !== null ? this.model.berkas.id : null
    this.model.berkas_slug_path =
      this.model.berkas !== null ? this.model.berkas.slug_path : null
    this.model.status_verifikasi_berkas =
      this.model.berkas !== null ? this.model.berkas.status : null
    this.model.catatan_verifikasi_berkas =
      this.model.berkas !== null ? this.model.berkas.catatan_verifikasi : null
    this.model.ceklis =
      this.model.berkas !== null ? this.model.berkas.ceklis : []
  },
  methods: {
    async fetchData() {
      this.pending = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.${this.resourceRoute}.show`, {
            [this.modelName]: this.id
          })
        )

        Object.keys(data).forEach(key => {
          if (key in this.model) {
            this.model[key] = data[key]
          }
        })

        //update daftar dokumen
        await this.onModelChanged()

        //jika yg memverifikasi user kasatpel maka siapkan jadwal pelatihan yg bisa diset
        if (this.$app.user.is_kasatpel) {
          let result = await this.$http.get(
            this.$app.route('admin.pelatihan-angkatan.jadwal_open', {
              pelatihan: this.model.pelatihan.slug_path
            })
          )
          this.jadwalPelatihan = result.data
        }
      } catch (error) {
        this.pending = false
        this.$app.error(error)
      }

      this.pending = false
    },
    async onModelChanged() {
      try {
        let { data } = await this.$http.get(
          this.$app.route('admin.peserta-dok.search_all', {
            peserta: this.peserta.slug_path
          })
        )

        this.dokumenPemberkasan = data.items
      } catch (error) {
        this.$app.error(error)
      }
    },
    feedback(name) {
      if (this.state(name)) {
        return this.validation.errors[name][0]
      }
    },
    state(name) {
      return this.validation.errors !== undefined &&
        this.validation.errors.hasOwnProperty(name)
        ? 'invalid'
        : null
    },
    async onSubmit() {
      this.pending = true
      let router = this.$router
      let action = this.isNew
        ? this.$app.route(`admin.${this.resourceRoute}.store`)
        : this.$app.route(`admin.${this.resourceRoute}.update`, {
            [this.modelName]: this.model.berkas_slug_path
          })

      let frm = new FormData()

      if (!this.isNew) {
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false

        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
        }
      } catch (e) {
        this.pending = false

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

        this.$app.error(e)
      }
    }
  }
}
</script>
