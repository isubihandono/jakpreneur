<template>
  <div>
    <b-row>
      <b-col lg="12" md="12" sm="12" class="data-peserta">
        <b-card class="p-4">
          <template slot="header">
            <h4 class="card-title">
              Form Data Kehadiran Peserta Bimbingan Teknis Sertifikat
              {{ model.data.nama_fasilitasi }} -
              {{ model.data.nama_angkatan }}
            </h4>
          </template>
          <b-form-group label-cols="6" label="Fasilitasi">
            <strong>{{ model.data.nama_fasilitasi }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Tahun">
            <strong>{{ model.data.tahun }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Tanggal">
            <strong>{{ model.jam_sekarang }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Pertemuan">
            <strong>I</strong>
          </b-form-group>
          <hr />
        </b-card>
        <b-card>
          <template>
            <table class="tabel">
              <tr>
                <th>Nama Peserta</th>
                <th>NIK KTP</th>
                <th>No. Daftar</th>
                <th>Pertemuan</th>
                <th>Absensi</th>
              </tr>
              <tr v-for="(result, index) in absensi" :key="index">
                <td>{{ result.nama_peserta }}</td>
                <td>{{ result.nik_peserta }}</td>
                <td>{{ result.no_daftar }}</td>
                <td>1</td>
                <td>{{ result.absensi_peserta }}</td>
              </tr>
            </table>

            <br />
            <b-button variant="danger" size="sm" @click="back">
              Kembali
            </b-button>
          </template>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>
<script>
export default {
  name: 'HalalEdit',
  components: {},
  props: {
    id: {
      type: String
    }
  },
  data() {
    return {
      model: {},
      absensi: null
    }
  },
  created() {
    this.getAbsensi()
    this.getDataAbsensi()
    // this.getOmset()
  },
  methods: {
    async getAbsensi() {
      vm.$http
        .get(vm.$app.route('admin.facility.getAbsensiPeserta', { id: this.id }))
        .then(res => {
          this.model = res.data
        })
    },
    async getDataAbsensi() {
      vm.$http
        .get(
          vm.$app.route('admin.facility.getDataAbsensiPeserta', { id: this.id })
        )
        .then(res => {
          this.absensi = res.data
        })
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
    width: 145px;
    transition: ease-in-out 0.3s;
  }
}

#modal-message {
  .modal-header {
    border-bottom: none !important;
  }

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
