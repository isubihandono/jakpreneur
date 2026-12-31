<template>
  <div>
    <form>
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-form-group label="Nama Lengkap" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.nama"></b-form-input>
          </b-form-group>
          <b-form-group label="NIK/Nomor KTP" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.nik"></b-form-input>
          </b-form-group>
          <b-form-group label="Nomor KK" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.no_kk"></b-form-input>
          </b-form-group>
          <b-form-group label="Jenis Kelamin" :label-cols="3" horizontal>
            <b-form-input readonly :value="jkString(model.jenis_kelamin)"></b-form-input>
          </b-form-group>
          <b-form-group label="Email" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.email"></b-form-input>
          </b-form-group>
          <b-form-group label="Ponsel" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.ponsel"></b-form-input>
          </b-form-group>
          <b-form-group label="Jenis Usaha" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.nama_jenis_usaha"></b-form-input>
          </b-form-group>
          <b-form-group label="Kelompok Sasaran" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.nama_kelompok_sasaran"></b-form-input>
          </b-form-group>
          <b-form-group label="Tahapan Sekarang" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.nama_tahapan"></b-form-input>
          </b-form-group>
          <b-form-group label="SKPD" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.nama_skpd"></b-form-input>
          </b-form-group>
          <b-form-group label="Alamat KTP" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.alamat_ktp"></b-form-input>
          </b-form-group>
          <b-form-group label="Alamat Domisili" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.alamat_domisili"></b-form-input>
          </b-form-group>
          <b-form-group label="Alamat Usaha" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.alamat_usaha"></b-form-input>
          </b-form-group>
          <b-form-group label="Nomor RT" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.no_rt"></b-form-input>
          </b-form-group>
          <b-form-group label="Nomor RW" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.no_rw"></b-form-input>
          </b-form-group>
          <b-form-group label="Kelurahan" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.kelurahan"></b-form-input>
          </b-form-group>
          <b-form-group label="Kecamatan" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.kecamatan"></b-form-input>
          </b-form-group>
          <b-form-group label="Kab/Kota" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.kabupaten"></b-form-input>
          </b-form-group>
          <b-form-group label="Provinsi" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.provinsi"></b-form-input>
          </b-form-group>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
export default {
  name: 'ProfilPesertaPraPkt',
  props: {
    model: {
      type: Object,
      default: function() {
        return {
          nama:'',
          nik:'',
          no_kk:'',
          jenis_kelamin:'',
          email:'',
          ponsel:'',
          nama_jenis_usaha:'',
          nama_kelompok_sasaran:'',
          nama_tahapan:'',
          nama_skpd:'',
          alamat_ktp:'',
          alamat_domisili:'',
          alamat_usaha:'',
          no_rw:'',
          no_rt:'',
          kelurahan: '',
          kecamatan: '',
          kabupaten: '',
          provinsi: '',
        }
      }
    }
  },
  methods: {
    jkString(jk) {
      if (typeof jk === 'undefined') return ''
      if (jk == 1 || jk=='L') return 'Laki-Laki'
      return 'Perempuan'
    },
  }
}
</script>
