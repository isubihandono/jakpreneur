<template>
  <div>
    <b-card class="info-peserta mt-0 mb-0">
      <b-row>
        <b-col lg="2" md="2" sm="12">
          <b-img :src="model.photo" class="rounded-circle mx-auto d-block"></b-img>
        </b-col>
        <b-col lg="3" md="3" sm="12">
          <b-form-group label="NIK/Nomor KTP">
            <span v-text="model.nik" class="h5"></span>
          </b-form-group>
          <b-form-group label="Nama Lengkap" class="mb-1">
            <span v-text="model.nama" class="h5"></span>
          </b-form-group>
        </b-col>
        <b-col lg="3" md="3" sm="12">
          <b-form-group label="Kelompok Sasaran">
            <span v-text="model.nama_kelompok_sasaran" class="h5"></span>
          </b-form-group>
          <b-form-group label="Tahapan Saat Ini" class="mb-1">
            <span v-text="model.nama_tahapan" class="h5"></span>
          </b-form-group>
        </b-col>
        <b-col lg="4" md="4" sm="12"></b-col>
      </b-row>
    </b-card>
  </div>
</template>

<script>
import form from '../../mixins/form'

export default {
  name: 'PesertaIndikator',
  mixins: [form],
  props: {
    model: {
      type: Object,
      default: function() {
        return {
          nik: '',
          nama: '',
          kelompok_sasaran: '',
          pelatihan: '',
        }
      }
    }
  },
  created() {
  }
}
</script>

<style>
.bg-windy {
  background: #16222A;  /* fallback for old browsers */
  background: -webkit-linear-gradient(to right, #16222A, #3A6073);  /* Chrome 10-25, Safari 5.1-6 */
  background: linear-gradient(to right, #16222A, #3A6073); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
}
.b-radius {
  border-radius: 1rem;
}
.info-peserta {
  padding: 0.5rem !important;
  border-radius: 0.5rem;
}
.info-peserta .card-body {
  padding: 0.5rem !important;
}
.info-peserta input {
  font-weight: bold !important;
}
</style>
