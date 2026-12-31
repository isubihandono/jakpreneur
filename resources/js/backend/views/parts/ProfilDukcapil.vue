<template>
  <div>
    <form>
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-form-group label="NIK/Nomor KTP" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.nik"></b-form-input>
          </b-form-group>
          <b-form-group label="Nomor KK" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.kk"></b-form-input>
          </b-form-group>
          <b-form-group label="Nama Lengkap" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.nama"></b-form-input>
          </b-form-group>
          <b-form-group label="Jenis Kelamin" :label-cols="3" horizontal>
            <b-form-input readonly :value="jkString(model.jenis_kelamin)"></b-form-input>
          </b-form-group>
          <b-form-group label="Tempat Lahir" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.tempat_lahir"></b-form-input>
          </b-form-group>
          <b-form-group label="Tanggal Lahir" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.tgl_lahir"></b-form-input>
          </b-form-group>
          <b-form-group label="Agama" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.agama"></b-form-input>
          </b-form-group>
          <b-form-group label="Status Perkawinan" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.status_kawin"></b-form-input>
          </b-form-group>
          <b-form-group label="Status Hubungan Keluarga" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.status_keluarga"></b-form-input>
          </b-form-group>
          <b-form-group label="Pendidikan Terakhir" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.pendidikan"></b-form-input>
          </b-form-group>
          <b-form-group label="Pekerjaan" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.pekerjaan"></b-form-input>
          </b-form-group>
          <b-form-group label="Alamat" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.alamat"></b-form-input>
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
          <b-form-group label="Kabupaten/Kotamadya" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.kabupaten"></b-form-input>
          </b-form-group>
          <b-form-group label="Provinsi" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.provinsi"></b-form-input>
          </b-form-group>
          <b-form-group label="Kode Pos" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.kode_pos"></b-form-input>
          </b-form-group>
          <b-form-group label="SKPD" :label-cols="3" horizontal v-if="model.pelatihan">
            <b-form-textarea
              readonly
              rows="3"
              max-rows="6"
              :value="model.pelatihan.pelatihan.skpd.nama"
            >
            </b-form-textarea>
          </b-form-group>
          <b-form-group label="Tanggal didaftarkan" :label-cols="3" horizontal v-if="model.created_at">
            <b-form-input readonly :value="model.created_at"></b-form-input>
          </b-form-group>
          <b-form-group label="Didaftarkan oleh" :label-cols="3" horizontal v-if="model.creator">
            <b-form-input readonly :value="model.creator.name"></b-form-input>
          </b-form-group>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
export default {
  name: 'ProfilDukcapil',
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
          kode_pos: ''
        }
      }
    }
  },
  methods: {
    jkString(jk) {
      if (typeof jk == 'undefined') return ''
      if (jk == 1) return 'Laki-Laki'
      if (parseInt(jk) != 'NaN') return jk
      return 'Perempuan'
    },
  }
}
</script>
