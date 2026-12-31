<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Detail Permohonan Sertifikat Halal</h3>
      </template >
      <b-button variant="info" size="sm" @click="back">
        Kembali
      </b-button>
      <template v-if="pengumuman.nama_kegiatan==492">
        <b-button variant="danger" size="sm" @click="batalLanjut">
          Batal Lanjut
        </b-button>
      </template>
      
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.facility.searchSertifikasi"
        :args-route="{
          id_sertifikasi: id
        }"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="false"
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
          <template slot="jadwal_pendaftaran" slot-scope="row">
            {{ row.item.jadwal_pendaftaran_mulai | formatDateNoTime }} s/d
            {{ row.item.jadwal_pendaftaran_selesai | formatDateNoTime }}
          </template>
        </b-table>
      </b-datatable>
      <b-modal  v-if="modalAlasanBatalLanjut"
        v-model="modalAlasanBatalLanjut"
        hide-footer
        hide-heder
        size="lg"
        centered>
        <div class="pt-3 pb-3 pl-3 pr-3">
          <form @submit.prevent="onSave"
          enctype="multipart/form-data"
          :novalidate="true">
            <b-row>
              <b-col xl="12" class="mr-auto">
                <b-card>
                  <template slot="header">
                  <h3 class="card-title">
                    Alasan untuk proses tidak dilanjutkan
                  </h3>
                </template>
                <b-col lg="12" md="12" sm="12" >
                <b-form-group label="Mulai Pertemuan" label-for="tanggal_mulai_pertemuan">
                <template slot="label">
                  <small><i class="fe fe-chevrons-up font-weight-bold"></i>
                  Alasan</small>
                </template>
                <b-form-textarea
                    id="alasan"
                    name="alasan"
                    required
                    v-model="model.alasan"
                    :rows="3"
                    :max-rows="15"
                  ></b-form-textarea>
                </b-form-group>
                  
                <div slot="footer" class="text-right mt-3">
                  <b-button
                    type="submit"
                    variant="success"
                    size="md"
                    class="shadow"
                  >
                    <i class="fe fe-check-circle"></i> Submit
                  </b-button>
                </div>
                </b-col>
                </b-card>
              </b-col>
            </b-row>
          </form>
        </div>
        </b-modal>
    </b-card>
    <b-card>
      <template>
        <table class="tabel">
          <tr>
            <th>No</th>
            <th>Daftar Pertayaan</th>
            <th>Jawaban</th>
          </tr>
          <tr v-for="(result, index) in detailPertanyaanPeserta" :key="index">
            <td>{{ getRowNumber(index) }}</td>
            <td>{{ result.pertanyaan }}</td>
            <td>{{ result.jawaban }}</td>
          </tr>
        </table>
      </template>
    </b-card>
  </div>
</template>
<script>
import table from '../../mixins/table'

export default {
  name: 'SertifikasiDetail',
  mixins: [table],
  props: {
    id: {
      type: String
    }
  },
  data() {
    return {
      modelName: 'facility',
      resourceRoute: 'facility',
      fields: [
        { key: 'nomor', label: 'No.' },
        {
          // photo
          key: 'nama_fasilitasi',
          label: 'Nama Fasilitasi'
        },
        {
          // nama
          key: 'tahun',
          label: 'Tahun',
          sortable: true
        },
        {
          // ponsel
          key: 'jadwal_pendaftaran',
          label: 'Jadwal Pendaftaran ',
          class: 'text-center',
          sortable: true
        },
        {
          // ponsel
          key: 'nama_peserta',
          label: 'Nama Peserta',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK KTP',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Nomor HP',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'no_daftar',
          label: 'No Daftar',
          class: 'text-center',
          sortable: true
        }
      ],
      model:{
        alasan:null,
        id_sertifikasi:null
      },
      actions: null,
      detailPertanyaanPeserta: null,
      modalAlasanBatalLanjut:false,
      pengumuman: [],
    }
  },
  created() {
    this.getPengumuman()
    this.getDetailPertanyaan()
  },
  methods: {
    async getPengumuman() {
      vm.$http
        .get(vm.$app.route('admin.facility.getPengumuman', { id: this.id }))
        .then(res => {
          this.pengumuman = res.data.data
        })
    },
    async getDetailPertanyaan() {
      vm.$http
        .get(
          vm.$app.route('admin.facility.getPertanyaanPeserta', { id: this.id })
        )
        .then(res => {
          this.detailPertanyaanPeserta = res.data
        })
    },
    async onSave(){
        this.model.id_sertifikasi = this.id
        let router = this.$router
        let action = this.$app.route(
        'admin.facility.peserta-mundur'
      )
      let formData = this.$app.objectToFormData(this.model)
        try {
          let { data } = await this.$http.post(action, formData)
          
          if (data.status == 'success') {
            this.modalAlasanBatalLanjut = true
            this.back()
            this.$app.noty[data.status](data.message)
          } else {
            router.go(-1)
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
    async batalLanjut(){
      this.modalAlasanBatalLanjut = true
    },
    async back() {
      let router = this.$router
      router.go(-1)
    }
  }
}
</script>

<style scoped>
.tabel {
  font-family: sans-serif;
  color: #444;
  border-collapse: collapse;
  width: 50%;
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
</style>
