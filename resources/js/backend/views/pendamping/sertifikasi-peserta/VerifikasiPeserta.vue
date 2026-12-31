<template>
  <div>
    <b-row>
      <b-col lg="12" md="12" sm="12" class="data-peserta">
        <b-card class="p-2">
          <template slot="header">
            <h2 class="card-title">
              Form Verifikasi Sertifikat Peserta
            </h2>
          </template>
          <b-form-group label-cols="6" label="No Daftar">
            <strong>{{ model.id_sertifikasi }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="nama">
            <strong>{{ model.nama }}</strong>
          </b-form-group>

          <b-form-group label-cols="6" label="NIK KTP">
            <strong>{{ model.nik }}</strong>
          </b-form-group>

          <b-form-group label-cols="6" label="Nomor HP">
            <strong>{{ model.ponsel }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Tahun">
            <strong>{{ model.tahun }}</strong>
          </b-form-group>

          <b-form-group label-cols="10">
            <template slot="label">
              <h5 class="text-left">
                Data Profil Usaha
              </h5>
            </template>
          </b-form-group>
          <b-form-group label-cols="6" label="Nama Jenis Usaha">
            <strong>{{ model.jenis_usaha }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Nama Perusahaan">
            <strong>{{ model.perusahaan }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Nama Merchant">
            <strong>{{ model.merchant }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Omset">
            <strong>{{ model.omset }}</strong>
          </b-form-group>
          <b-form-group label-cols="10">
            <template slot="label">
              <h5 class="text-left">
                Produk Usaha Yang Didaftarkan Sertifikat
              </h5>
            </template>
          </b-form-group>
          <template>
            <table class="tabel">
              <tr v-for="(result, index) in model.data_produk" :key="index">
                <td style="width: 10%;">#</td>
                <td style="width: 90%;">{{ result.nama_produk }}</td>
              </tr>
            </table>
          </template>
        </b-card>
      </b-col>

      <b-col lg="12" md="12" sm="12" class="data-peserta">
        <b-card>
          <form>
            <template>
              <table class="tabel">
                <tr v-for="(item, key) in jawaban" :key="key">
                  <td>{{ item.pertanyaan }}</td>
                  <td>{{ item.jawaban }}</td>
                </tr>
                <tr>
                  <td>Catatan</td>
                  <td>
                    <b-form-textarea
                      required
                      v-model="model.catatan"
                      placeholder="Catatan"
                      v-validate="'required'"
                    >
                    </b-form-textarea>
                  </td>
                </tr>
                <tr>
                  <td>Pilih Produk Peserta</td>
                  <td>
                    <v-multiselect
                      v-model="model.id_produk"
                      :options="model.data_produk"
                      :multiple="true"
                      :close-on-select="true"
                      :clear-on-select="false"
                      :allow-empty="false"
                      track-by="nama_produk"
                      label="nama_produk"
                      v-validate="'required'"
                      data-vv-delay="600"
                      required
                    >
                    </v-multiselect>
                  </td>
                </tr>
              </table>
            </template>
            <b-button variant="success" size="sm" @click="setuju">
              Setuju
            </b-button>
            
            <b-button variant="warning" size="sm" @click="back">
              Kembali
            </b-button>
          </form>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>
<script>
export default {
  name: 'VerifikasiPeserta',
  components: {},
  props: {
    id: {
      type: String
    }
  },
  data() {
    return {
      model: {
        id_produk: [],
        data_produk: [],
        catatan: null
      },
      jwbOmset: null,
      filterJawaban: null,
      jawaban: [],
      data: {},
      selected: null,
      loading: false
    }
  },
  created() {
    this.getDataVerifikasi()
    this.getDataJawaban()
    // this.getOmset()
  },
  methods: {
    async getDataVerifikasi() {
      vm.$http
        .get(
          vm.$app.route('admin.facility.getVerifikasiPeserta', { id: this.id })
        )
        .then(res => {
          this.model = res.data
        })
    },

    async getDataJawaban() {
      vm.$http
        .get(
          vm.$app.route('admin.facility.getPertanyaanPeserta', { id: this.id })
        )
        .then(res => {
          this.jawaban = res.data
        })
    },

    async setuju() {
      this.loading = true
      let action = this.$app.route('admin.facility.verifikasiSertifikasi')
      let formData = this.$app.objectToFormData(this.model)

      try {
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)

        if (data.status == 'success') {
          let router = this.$router
          router.go(-1)
        } else {
          alert('gagal verifikasi')
        }
      } catch (e) {
        if (e.response.status === 422) {
          this.validation = e.response.restu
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
    async back() {
      let router = this.$router
      router.go(-1)
    }
  }
}
</script>

<style lang="scss">
.form-group {
  .form-row {
    .col {
      padding-top: calc(0.375rem + 1px);
      padding-bottom: calc(0.375rem + 1px);
      margin-bottom: 0;
      font-size: inherit;
      line-height: 1.5;
    }
  }
}

.card-header {
  border-bottom: none;
}

.data-peserta {
  .image-preview {
    border-radius: 0.35rem;
    width: 300px;
    transition: ease-in-out 0.3s;
  }
}

#modal-message {
  .message {
    margin-bottom: 0.7rem;

    i {
      font-size: 2.4rem;
    }

    span {
      font-size: 1.6rem;
    }
  }
}

.tabel {
  font-family: sans-serif;
  color: #444;
  border-collapse: collapse;
  width: 100%;
  border: 1px solid #f2f5f7;
}

.tabel tr th {
  background: #e56f0e;
  color: #fff;
}

.tabel,
th,
td {
  padding: 8px 50px;
  text-align: left;
}

.tabel tr:hover {
  background-color: #f5f5f5;
}

.tabel tr:nth-child(even) {
  background-color: #f2f2f2;
}
</style>
