<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card class="shadow-none" id="ps-indikator">
      <b-row>
        <b-col lg="12" class="mb-5">
          <div class="mb-5">
            <div v-if="model.is_validated == 1">
              <b-badge
                pill
                variant="success"
                size="sm"
                v-b-tooltip.hover.bottom
                :title="'Note : '+model.catatan_validasi"
                class="p-2 float-right"
              ><i class="fe fe-check"></i> Tervalidasi</b-badge>
            </div>
            <div v-if="model.is_validated == 0">
              <b-badge
                pill
                variant="danger"
                size="sm"
                v-b-tooltip.hover.bottom
                :title="'Note : '+model.catatan_validasi"
                class="p-2 float-right"
              ><i class="fe fe-x"></i> Ditolak</b-badge>
            </div>
            <h3> {{ model.nama }}</h3>
            <h5>{{ model.ponsel }}</h5>
            <b-badge pill :variant="statusPeserta(model.terdaftar_pkt)" class="p-2">{{ model.terdaftar_pkt | isRegPKT }}</b-badge>
            <b-badge
              pill
              variant="primary"
              v-b-toggle="'detail-'+model.slug_path"
              size="sm"
              class="p-2 pointer"
            >Details</b-badge>
          </div>
          <b-collapse :id="'detail-'+model.slug_path">
            <b-table stacked :items="[model]" :fields="fields" borderless id="table-detail-peserta">
              <template slot="tgl_lahir" slot-scope="row">
                {{ row.item.tgl_lahir | formatDateFull }}
              </template>
              <template slot="nama_usaha" slot-scope="row">
                {{ row.item.nama_usaha | ifDataEmpty }}
              </template>
              <template slot="jenis_usaha" slot-scope="row">
                {{ row.item.jenis_usaha ? row.item.jenis_usaha.nama : null | ifDataEmpty }}
              </template>
              <template slot="alamat_usaha" slot-scope="row">
                {{ row.item.alamat_usaha | ifDataEmpty }}
              </template>
            </b-table>
          </b-collapse>
        </b-col>
        <b-col lg="12">
          <b-table
            striped
            hover
            responsive
            :items="[model]"
            :fields="fieldOmset"
          >
            <template slot="tgl_trx_omset" slot-scope="row">
              <!-- <span>{{ row.item.peserta_indikator.tgl_trx_omset }}</span> -->
              <div v-if="row.item.peserta_indikator">
                <div v-for="(peserta_indikator, trx) in row.item.peserta_indikator" :key="trx">
                  <td>
                    <span v-text="peserta_indikator.tgl_trx_omset"></span>
                  </td>
                </div>
              </div>
            </template>
            <template slot="omset" slot-scope="row">
              <div v-if="row.item.peserta_indikator">
                <div v-for="(peserta_indikator, trx) in row.item.peserta_indikator" :key="trx">
                  <td>
                    <span v-text="peserta_indikator.omset"></span>
                  </td>
                </div>
              </div>
            </template>
            <template slot="jumlah_trx" slot-scope="row">
              <div v-if="row.item.peserta_indikator">
                <div v-for="(peserta_indikator, trx) in row.item.peserta_indikator" :key="trx">
                  <td>
                    <span v-text="peserta_indikator.jumlah_transaksi"></span>
                  </td>
                </div>
              </div>
            </template>
            <template slot="actions" slot-scope="row">
              <div v-if="row.item.peserta_indikator">
                <div v-for="(peserta_indikator, trx) in row.item.peserta_indikator" :key="trx">
                  <div v-if="peserta_indikator.is_validated != 1">
                    <td>
                      <b-button
                        id="show-btn"
                        @click="$bvModal.show('bv-modal'+peserta_indikator.slug_path)"
                        size="sm"
                        variant="danger"
                        title="Validasi"
                      ><i class="fe fe-edit sm"></i> </b-button>
                    </td>
                    <b-modal :id="'bv-modal'+peserta_indikator.slug_path" hide-footer>
                      <form @submit.prevent="validate">
                        <b-form-group label="Omset (Rp.)">
                          <currency-input
                            class="form-control"
                            required
                            :readonly="$app.user.can('Manage Event Kasatpel') || peserta_indikator.is_validated == 1 ? true : false"
                            :decimal-length="0"
                            v-model="peserta_indikator.omset"
                            currency="IDR"
                            locale="id">
                          </currency-input>
                        </b-form-group>
                        <b-form-group label="Jumlah Transaksi">
                          <b-form-input
                            v-model="peserta_indikator.jumlah_transaksi"
                            :readonly="$app.user.can('Manage Event Kasatpel') || peserta_indikator.is_validated == 1 ? true : false"
                            autocomplete="off"
                            v-mask="'######################'"
                          ></b-form-input>
                        </b-form-group>
                        <b-form-group
                          label="Catatan Validasi"
                          label-for="catatan_validasi"
                          v-if="$app.user.can('Manage Event Kasatpel')"
                        >
                          <b-form-textarea
                            id="catatan_validasi"
                            name="catatan_validasi"
                            v-model="peserta_indikator.catatan_validasi"
                            :rows="5"
                            :max-rows="15"
                            required
                            :readonly="peserta_indikator.is_validated == 1 ? true : false"
                          ></b-form-textarea>
                        </b-form-group>
                        <b-form-group class="mb-0">
                          <div v-if="peserta_indikator.is_validated !== 1">
                            <!-- <b-button
                              v-if="$app.user.can('Manage Event Pendamping')"
                              type="submit"
                              variant="success"
                              size="md"
                              class="float-right mt-2"
                              :disabled="loading || peserta_indikator.is_validated ? true : false"
                            >{{ !has_indikator ? 'Simpan' : 'Update' }}</b-button> -->
                            <b-button
                              v-if="$app.user.can('Manage Event Kasatpel')"
                              @click.stop="validasiPeserta(peserta_indikator.slug_path)"
                              type="button"
                              :variant="peserta_indikator.is_validated ? 'success' : 'danger'"
                              size="md"
                              class="float-right mt-2"
                            >{{ peserta_indikator.is_validated == null ? "Validasi" : 'Validasi' }}</b-button>
                          </div>
                          <div v-else>
                            <b-badge
                              variant="success"
                              size="md"
                              class="float-right p-3"
                              pill
                            ><i class="fe fe-check"></i> Tervalidasi</b-badge>
                          </div>
                        </b-form-group>
                      </form>
                    </b-modal>
                  </div>
                  <div v-if="peserta_indikator.is_validated == 1">
                    <td>
                      <h5>
                        <b-badge variant="success">Sudah Divalidasi</b-badge>
                      </h5>
                    </td>
                  </div>
                </div>
              </div>
            </template>
          </b-table>
          <!-- <form @submit.prevent="onSubmit">
            <b-form-group label="Omset (Rp.)">
              <currency-input
                class="form-control"
                required
                :readonly="$app.user.can('Manage Event Kasatpel') || model.is_validated ? true : false"
                :decimal-length="0"
                v-model="model.omset"
                currency="IDR"
                locale="id">
              </currency-input>
            </b-form-group>
            <b-form-group label="Jumlah Transaksi">
              <b-form-input
                v-model="model.jumlah_transaksi"
                :readonly="$app.user.can('Manage Event Kasatpel') || model.is_validated ? true : false"
                autocomplete="off"
                v-mask="'######################'"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Catatan Validasi"
              label-for="catatan_validasi"
              v-if="$app.user.can('Manage Event Kasatpel')"
            >
              <b-form-textarea
                id="catatan_validasi"
                name="catatan_validasi"
                v-model="model.catatan_validasi"
                :rows="5"
                :max-rows="15"
                required
                :readonly="model.is_validated ? true : false"
              ></b-form-textarea>
            </b-form-group>
            <b-form-group class="mb-0">
              <div v-if="model.is_validated != 1">
                <b-button
                  v-if="$app.user.can('Manage Event Pendamping')"
                  type="submit"
                  variant="success"
                  size="md"
                  class="float-right mt-2"
                  :disabled="loading || model.is_validated ? true : false"
                >{{ !has_indikator ? 'Simpan' : 'Update' }}</b-button>
                <b-button
                  v-if="$app.user.can('Manage Event Kasatpel')"
                  @click.stop="validasiPeserta(model.slug_path)"
                  type="button"
                  :variant="model.is_validated ? 'success' : 'danger'"
                  size="md"
                  class="float-right mt-2"
                >{{ model.is_validated ? "Tervalidasi" : 'Validasi' }}</b-button>
              </div>
              <div v-else>
                <b-badge
                  variant="success"
                  size="md"
                  class="float-right p-3"
                  pill
                ><i class="fe fe-check"></i> Tervalidasi</b-badge>
              </div>
            </b-form-group>
          </form> -->
        </b-col>
      </b-row>
    </b-card>
  </div>
</template>

<script>
import form from '@/backend/mixins/form'
import _ from 'lodash'

export default {
  name: 'EventPesertaIndikator',
  filters: {
    isRegPKT: function (value) {
      let res = 'Tidak Terdaftar PKT'
      if (value) return res='Terdaftar PKT'
      return res
    },
    ifDataEmpty: function(val) {
      if(val) return val
      return '-'
    }
  },
  mixins: [form],
  props: {
    peserta: String
  },
  data(){
    return {
      loading: false,
      has_indikator: false,
      fields: [
        {
          label: "NIK",
          key: "nik"
        },
        'tempat_lahir',
        {
          label: "Tanggal Lahir",
          key: "tgl_lahir"
        },
        'alamat',
        'nama_usaha',
        'jenis_usaha',
        'alamat_usaha',
        {
          label: 'SKPD',
          key: 'skpd_nama'
        },

        {
          label: 'Tanggal Transaksi',
          key: 'tgl_trx_omset'
        }
      ],
      fieldOmset: [
        {
          label: 'Tanggal Transaksi',
          key: 'tgl_trx_omset'
        },
        {
          label: 'Omset',
          key: 'omset'
        },
        {
          label: 'Jumlah Transaksi',
          key: 'jumlah_trx',
          class: 'justify-content-center'
        },
        {
          label: 'Actions',
          key: 'actions',
          class: 'justify-content-center'
        },
      ],
      model: {
        terdaftar_pkt: true,
        slug_path: '',
        slug_indikator: '',
        nik: '',
        nama: '',
        tempat_lahir: '',
        tgl_lahir: '',
        jenis_kelamin: '',
        alamat: '',
        status_kawin: '',
        status_keluarga: '',
        ponsel: '',
        agama: '',
        pendidikan: '',
        pekerjaan: '',
        nama_usaha: '',
        jenis_usaha: '',
        alamat_usaha: '',
        skpd_pembina: '',
        skpd_nama: '',
        peserta_event_id: '',
        omset: null,
        jumlah_transaksi: '',
        created_by: '',
        updated_by: '',
        is_validated: null,
        catatan_validasi: '',
        peserta_indikator: [],
      }
    }
  },
  created() {
    this.getPeserta()
  },
  methods: {
    formatNumberID(value){
      let first = value.charAt(0)
      if(first == 0) return 62 + value.slice(1)
      return value
    },
    statusPeserta(val) {
      if(val==1) return 'success'
      return 'danger'
    },
    async validasiPeserta(slug){
      let result = await window.swal({
        title: 'Validasi Peserta Event?',
        type: 'question',
        showCloseButton: true,
        showCancelButton: true,
        cancelButtonColor: '#dd4b39',
        cancelButtonText: 'Tolak',
        confirmButtonColor: '#5eba00',
        confirmButtonText: 'Validasi'
      })

      if(result.value) {
        this.validate(slug, this.model.catatan_validasi, true)
      }else {
        if(result.dismiss == 'cancel') {
          this.validate(slug, this.model.catatan_validasi, false)
        }
      }
    },
    async validate(slug, catatan, status) {
      // console.log({data: slug, catatan, status});
      let action = this.$app.route('admin.event-indikator.validasi')
      try {
        let { data } = await this.$http.post(action, {
          slug: slug,
          status: status,
          catatan: catatan
        })

        this.$app.noty[data.status](data.message)
        if(data.status == 'success') {
          this.$parent.$parent.hide()
          this.$parent.$parent.$parent.$refs.datatable.refresh()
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
    async getPeserta() {
      this.loading = true
      try {
        let route = this.$app.route(`admin.event-peserta.show`, {
          ['record']: this.peserta
        })
        let { data } = await this.$http.get(route)
        // console.log({data: data})

        Object.keys(data).forEach(key => {
          if (key in this.model) {
            this.model[key] = data[key]
            this.model.skpd_nama = data['skpd']['nama']
            this.model.peserta_event_id = data['id']
            if(data['peserta_indikator']) {
              this.has_indikator = true

              this.model.omset = data['peserta_indikator'] ? data['peserta_indikator']['omset'] : null
              this.model.jumlah_transaksi = data['peserta_indikator'] ? data['peserta_indikator']['jumlah_transaksi'] : null
              this.model.slug_indikator = data['peserta_indikator'] ? data['peserta_indikator']['slug_path'] : null
              this.model.is_validated = data['peserta_indikator'] ? data['peserta_indikator']['is_validated'] : false
              this.model.catatan_validasi = data['peserta_indikator'] ? data['peserta_indikator']['catatan_validasi'] : false
            }
          }
        })
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    setUser() {
      this.model.created_by = this.$app.user.id
      this.model.updated_by = this.$app.user.id
    },
    async onSubmit() {
      this.loading = true
      this.setUser()
      let router = this.$router
      let action = !this.has_indikator
        ? this.$app.route('admin.event-indikator.store')
        : this.$app.route('admin.event-indikator.update', {
            ['record']: this.model.slug_indikator
          })
      let formData = this.$app.objectToFormData(this.model)

      if (this.has_indikator) {
        formData.append('_method', 'PATCH')
      }

      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          this.$parent.$parent.$parent.$refs.datatable.refresh()
          this.$parent.$parent.hide()
        } else {
          router.go(-1)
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
    }
  }
}
</script>

<style>
.pointer {
  cursor: pointer;
}
#table-detail-peserta > tbody > tr > [data-label]::before {
  text-align: left
}

.b-table-stacked {
  display: block;
  width: 100%;
}
.table.b-table.b-table-stacked > caption, .table.b-table.b-table-stacked > tbody, .table.b-table.b-table-stacked > tbody > tr, .table.b-table.b-table-stacked > tbody > tr > td, .table.b-table.b-table-stacked > tbody > tr > td {
  display: block;
}
.table.b-table.b-table-stacked > tbody > tr > :first-child {
  border-top-width: 3px;
}

#table-detail-peserta > tbody > tr > [data-label]::before {
  text-align: left;
}
.table.b-table.b-table-stacked > tbody > tr > [data-label]::before {
  content: attr(data-label);
  display: inline-block;
  width: 40%;
  float: left;
  text-align: right;
  overflow-wrap: break-word;
  font-weight: bold;
  font-style: normal;
  padding: 0;
  margin: 0;
}
.table.b-table.b-table-stacked > tbody > tr > [data-label] > div {
  display: inline-block;
  width: calc(100% - 40%);
  padding: 0 0 0 1rem;
  margin: 0;
}
</style>

<style lang="scss">
#ps-indikator {
  .card-body {
    padding: .4rem;
  }
}
</style>
