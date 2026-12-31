<template>
  <div>
    <form>
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-form-group label="Nama" :label-cols="3">
            <b-form-input readonly :value="model.nama"></b-form-input>
          </b-form-group>
          <b-form-group label="NIK/Nomor KTP" :label-cols="3">
            <b-form-input readonly :value="model.nik"></b-form-input>
          </b-form-group>
          <b-form-group label="Nama Lengkap" :label-cols="3">
            <b-form-input readonly :value="model.nama"></b-form-input>
          </b-form-group>
          <b-form-group label="Jenis Kelamin" :label-cols="3">
            <b-form-input readonly :value="jkString(model.jenis_kelamin)"></b-form-input>
          </b-form-group>
          <b-form-group label="Tempat Lahir" :label-cols="3">
            <b-form-input readonly :value="model.tempat_lahir"></b-form-input>
          </b-form-group>
          <b-form-group label="Tanggal Lahir" :label-cols="3">
            <b-form-input readonly :value="model.tgl_lahir"></b-form-input>
          </b-form-group>
          <b-form-group label="Pendidikan Terakhir" :label-cols="3">
            <b-form-input readonly :value="model.pendidikan"></b-form-input>
          </b-form-group>
          <b-form-group label="Pekerjaan" :label-cols="3">
            <b-form-input readonly :value="model.pekerjaan"></b-form-input>
          </b-form-group>
          <b-form-group label="Alamat" :label-cols="3">
            <b-form-input readonly :value="model.alamat"></b-form-input>
          </b-form-group>
          <b-form-group label="Kelurahan" :label-cols="3">
            <b-form-input readonly :value="model.kelurahan"></b-form-input>
          </b-form-group>
          <b-form-group label="Kecamatan" :label-cols="3">
            <b-form-input readonly :value="model.kecamatan"></b-form-input>
          </b-form-group>
          <b-form-group label="Kabupaten/Kotamadya" :label-cols="3">
            <b-form-input readonly :value="model.kabupaten"></b-form-input>
          </b-form-group>
          <b-form-group label="Provinsi" :label-cols="3">
            <b-form-input readonly :value="model.provinsi"></b-form-input>
          </b-form-group>
          <b-form-group label="Kode Pos" :label-cols="3">
            <b-form-input readonly :value="model.kode_pos"></b-form-input>
          </b-form-group>
          <hr>
          <b-form-group label="Harapan Bergabung" :label-cols="3">
            <b-form-input readonly :value="model.kelompok_sasaran"></b-form-input>
          </b-form-group>
          <b-form-group label="SKPD yang dipilih" :label-cols="3">
            <b-form-input readonly :value="model.skpd.nama"></b-form-input>
          </b-form-group>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
export default {
  name: 'ProfilPesertaSimple',
  props: {
    model: {
      type: Object,
      default: function() {
        return {
          nik: '',
          kk: '',
          nama: '',
          jenis_kelamin: '',
          tempat_lahir: '',
          tgl_lahir: '',
          agama: '',
          status_kawin: '',
          status_keluarga: '',
          pendidikan: '',
          pekerjaan: '',
          alamat: '',
          no_rt: '',
          no_rw: '',
          kelurahan: '',
          kecamatan: '',
          kabupaten: '',
          provinsi: '',
          kode_pos: '',
          domisili_ktp: '',
          domisili_alamat: '',
          domisili_rt: '',
          domisili_rw: '',
          domisili_kelurahan: '',
          domisili_kecamatan: '',
          domisili_kabupaten: '',
          domisili_provinsi: '',
          domisili_kodepos: '',
          skpd: {

          }
        }
      }
    }
  },
  methods: {
    jkString(jk) {
      if (typeof jk === 'undefined') return ''
      if (jk == 1) return 'Laki-Laki'
      return 'Perempuan'
    },
  }
}
</script>
