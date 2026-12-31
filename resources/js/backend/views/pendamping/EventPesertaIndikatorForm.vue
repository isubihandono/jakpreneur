<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false">
      <b-card bg-variant="danger" no-body class="m-0">
        <b-card-body class="p-0">
          <b-progress class="m-3">
            <b-progress-bar variant="danger" :value="100" animated>
              <span class="px-5 py-5 text-white">Sedang diproses...</span>
            </b-progress-bar>
          </b-progress>
        </b-card-body>
      </b-card>
    </ve-loading>
    <b-card class="shadow-none" id="ps-indikator">
      <template slot="header">
        <h3 class="card-title px-0">
          <i class="fe fe-edit"></i>
          Event Indikator Peserta
        </h3>
        <div class="card-options">
          <b-button
            size="sm"
            class="btn-pill btn-youtube"
            v-b-tooltip.hover
            title="Batalkan"
            @click="$emit('cancelled', true)"
          >
            <i class="fe fe-x"></i>
          </b-button>
        </div>
      </template>
      <form @submit.prevent="onSubmit">
        <b-row>
          <b-col lg="12" class="mb-5">
            <div class="mb-5">
              <div v-if="has_indikator">
                <div v-if="model.indicator.is_validated == 1">
                  <b-badge
                    pill
                    variant="success"
                    size="sm"
                    v-b-tooltip.hover.bottom
                    :title="'Note : ' + model.indicator.catatan_validasi"
                    class="p-2 float-right"
                  >
                    <i class="fe fe-check"></i> Tervalidasi
                  </b-badge>
                </div>
                <div v-if="model.indicator.is_validated == 0">
                  <b-badge
                    pill
                    variant="danger"
                    size="sm"
                    v-b-tooltip.hover.bottom
                    :title="'Note : ' + model.catatan_validasi"
                    class="p-2 float-right"
                  >
                    <i class="fe fe-x"></i> Ditolak
                  </b-badge>
                </div>
              </div>
              <h3>{{ model.nama }}</h3>
              <h5>{{ model.ponsel }}</h5>
              <b-badge
                pill
                :variant="statusPeserta(model.terdaftar_pkt)"
                class="p-2"
              >
                {{ model.terdaftar_pkt | isRegPKT }}
              </b-badge>
              <b-badge
                pill
                variant="primary"
                v-b-toggle="'detail-' + model.slug_path"
                size="sm"
                class="p-2 pointer"
              >Details</b-badge>
            </div>
            <b-collapse :id="'detail-' + model.slug_path">
              <b-table
                stacked
                :items="[model]"
                :fields="fields"
                borderless
                id="table-detail-peserta"
              >
                <template slot="tgl_lahir" slot-scope="row">
                  {{ row.item.tgl_lahir | formatDateFull }}
                </template>
                <template slot="nama_usaha" slot-scope="row">
                  {{ row.item.nama_usaha | ifDataEmpty }}
                </template>
                <template slot="jenis_usaha" slot-scope="row">
                  {{
                    row.item.jenis_usaha
                      ? row.item.jenis_usaha.nama
                      : null | ifDataEmpty
                  }}
                </template>
                <template slot="alamat_usaha" slot-scope="row">
                  {{ row.item.alamat_usaha | ifDataEmpty }}
                </template>
              </b-table>
            </b-collapse>
          </b-col>
          <b-col lg="12">
            <table class="tabel">
            <tr>
              <th>tgl transaksi</th>
              <th>Omset</th>
              <th>Jumlah Transksi</th>
              <th>Actions</th>
            </tr>
            <tr v-for="(result, index) in detailOmsetPeserta" :key="index">
              <td>{{ result.tgl_trx_omset | formatDateNoTime }}</td>
              <td>{{ result.omset | numeral('0,0[.]0000')}}</td>
              <td>{{ result.jumlah_transaksi }}</td>
              <td>
                <b-button
                v-if="result.is_validated !== 1 && result.is_validated == null"
                  id="show-btn"
                  @click="showEditOmset(result)"
                  size="sm"
                  variant="danger"
                  title="Validasi"
                ><i class="fe fe-edit"></i>
              </b-button>
              </td>
              
            </tr>
            </table>
          </b-col>
        </b-row>
      </form>
    </b-card>
    <b-modal v-model="showFormOmset" hide-footer>
              <b-card>
                <form @submit.prevent="onSave">
                  <b-form-group label="Omset (Rp.)" label-cols="3">
                    <b-form-input
                      hidden
                      v-model="omsetPeserta.id"
                      autocomplete="off"
                    ></b-form-input>
                    <currency-input
                      class="form-control"
                      required
                      :decimal-length="0"
                      v-model="omsetPeserta.omset"
                      currency="IDR"
                      locale="id"
                    >
                    </currency-input>
                  </b-form-group>
                  <b-form-group label="Jumlah Transaksi" label-cols="3">
                    <b-form-input
                      v-model="omsetPeserta.jumlah_transaksi"
                      autocomplete="off"
                      v-mask="'######################'"
                    ></b-form-input>
                    <!-- <input name="jumlahTransaksi" v-model="result.jumlah_transaksi"> -->
                  </b-form-group>
                  <div slot="footer" class="text-right mt-3">
                    <b-button
                      type="submit"
                      variant="success"
                      size="md"
                      class="shadow"
                      :disabled="loading"
                    >
                      Simpan
                    </b-button>
                  </div>

                </form>
              </b-card>
            </b-modal>
  </div>
</template>

<script>
import form from '../../mixins/form'
import _ from 'lodash'
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pemasaranStore = createNamespacedHelpers('pemasaranpeserta')

export default {
  name: 'EventPesertaIndikatorForm',
  filters: {
    isRegPKT: function(value) {
      let res = 'Tidak Terdaftar PKT'
      if (value) return (res = 'Terdaftar PKT')
      return res
    },
    ifDataEmpty: function(val) {
      if (val) return val
      return '-'
    }
  },
  mixins: [form],
  props: {
    peserta: {
      type: Object,
      default: () => {},
      required: true
    }
  },
  data() {
    return {
      omsetPeserta: {
        id:null,
        omset:null,
        jumlah_transaksi:null
      },
      jumlah_transaksi:null,
      showFormOmset: false,
      loading: false,
      has_indikator: false,
      detailOmsetPeserta: null,
      fields: [
        {
          label: 'NIK',
          key: 'nik'
        },
        'tempat_lahir',
        {
          label: 'Tanggal Lahir',
          key: 'tgl_lahir'
        },
        'alamat',
        'nama_usaha',
        'jenis_usaha',
        'alamat_usaha',
        {
          label: 'SKPD',
          key: 'skpd_nama'
        }
      ],
      result:{
        id:null,
        omset:null,
        jumlah_transaksi:null
      },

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
        indicator: {
          is_validated: null,
          catatan_validasi: '',
          omset: '',
          jumlah_transaksi: '',
        }
      }
    }
  },
  created() {
    this.getPeserta()
    this.getOmsetPeserta()
  },
  methods: {
    async getOmsetPeserta(){
      vm.$http
        .get(
          vm.$app.route('admin.event-indikator.get-omset-peserta', { id: this.peserta.id })
        )
        .then(res => {
          this.detailOmsetPeserta = res.data.data
        })
    },
    statusValidasi(stts) {
      if(stts == null) {
        return false
      }
      else {
        if(stts.is_validated != '1') return false
        return true
      }
    },
    statusPeserta(val) {
      if (val == 1) return 'success'
      return 'danger'
    },
    async validasiPeserta(slug) {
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

      if (result.value) {
        this.validate(slug, this.model.catatan_validasi, true)
      } else {
        if (result.dismiss == 'cancel') {
          this.validate(slug, this.model.catatan_validasi, false)
        }
      }
    },
    async validate(slug, catatan, status) {
      let action = this.$app.route('admin.event-indikator.validasi')
      try {
        let { data } = await this.$http.post(action, {
          slug: slug,
          status: status,
          catatan: catatan
        })

        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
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

      let data = this.peserta
      Object.keys(data).forEach(key => {
        if (key in this.model) {
          this.model[key] = data[key]
          this.model.skpd_nama = _.get(data, 'skpd.nama')
          this.model.peserta_event_id = data['id']
          if (!_.isEmpty(data['indicator'])) {
            this.has_indikator = true

            this.model.omset = data['indicator']
              ? parseFloat(data['indicator']['omset'])
              : null
            this.model.jumlah_transaksi = data['indicator']
              ? parseInt(data['indicator']['jumlah_transaksi'])
              : null
            this.model.slug_indikator = data['indicator']
              ? data['indicator']['slug_path']
              : null
            this.model.indicator.is_validated = data['indicator']
              ? data['indicator']['is_validated']
              : false
            this.model.indicator.catatan_validasi = data['indicator']
              ? data['indicator']['catatan_validasi']
              : false
          }
        }
      })
      // } catch (error) {
      //   this.$app.error(error)
      // }

      this.loading = false
    },
    setUser() {
      this.model.created_by = this.$app.user.id
      this.model.updated_by = this.$app.user.id
    },
    async onSubmit() {
      this.pending = true
      let router = this.$router
      let action = this.$app.route(`admin.event-indikator.update_input_indikator`, {
        'event_peserta_indikators': this.model.indicator[0].slug_path,
      })
      let frm = new FormData()
      frm.append('_method', 'PUT')

      let formData = this.$app.objectToFormData(this.model.indicator[0], frm)
      // console.log(formData);
      // console.log({data: this.showedItems[0].omset, frm});


      try {
        let { data } = await this.$http.post(action, formData)

        this.pending = false
        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(0)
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

        let { data } = e.response
        if (typeof data.message !== 'undefined') {
          this.$app.error(data.message)
        }
      }
    },
    async onSave(){
      let action = this.$app.route('admin.event-indikator.update-indikator-peserta', {
        id: this.omsetPeserta.id
      })
      let formData = this.$app.objectToFormData(this.omsetPeserta)
      try {
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          this.loading = false
          this.showFormOmset = false
        } else {
          router.go(-1)
          //alert('gagal')
        }
      } catch (e) {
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
    async showEditOmset(omset){
      this.showFormOmset = true
      this.omsetPeserta = omset
    }
  }
}
</script>]
<style>
.tabel {
  font-family: sans-serif;
  color: #444;
  border-collapse: collapse;
  width: 100%;
  border: 1px solid #f2f5f7;
  margin-left: auto;
  margin-right: auto;
}

.tabel tr th {
  background: #e56f0e;
  color: #fff;
}

.tabel,
th,
td {
  padding: 8px 20px;
  text-align: left;
}

.tabel tr:hover {
  background-color: #f5f5f5;
}

.tabel tr:nth-child(even) {
  background-color: #f2f2f2;
}
.pointer {
  cursor: pointer;
}
#table-detail-peserta > tbody > tr > [data-label]::before {
  text-align: left;
}

.b-table-stacked {
  display: block;
  width: 100%;
}
.table.b-table.b-table-stacked > caption,
.table.b-table.b-table-stacked > tbody,
.table.b-table.b-table-stacked > tbody > tr,
.table.b-table.b-table-stacked > tbody > tr > td,
.table.b-table.b-table-stacked > tbody > tr > td {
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
