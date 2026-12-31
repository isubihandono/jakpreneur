<template>
  <div>
    <b-row class="justify-content-center">
      <b-col sm="12" md="6">
        <b-form-group class="mb-0" label="Nama Lengkap" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.nama"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="NIK/Nomor KTP" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.nik"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Nomor KK" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.kk"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Jenis Kelamin" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="jkString(model.jenis_kelamin)"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Tempat, Tanggal Lahir" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="ttl(model)"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Agama" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.agama"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Status Perkawinan" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.status_kawin"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Pendidikan Terakhir" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.pendidikan"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Pekerjaan" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.pekerjaan"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="SKPD" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.nama_skpd"></p>
        </b-form-group>
      </b-col>
      <b-col sm="12" md="6">
        <b-form-group class="mb-0" label="Email" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.email"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Ponsel" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.ponsel"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Alamat" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.alamat"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Nomor RT" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.no_rt"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Nomor RW" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.no_rw"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Kelurahan" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="mappingKota(model.kelurahan)"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Kecamatan" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="mappingKota(model.kecamatan)"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Kab/Kota" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="mappingKota(model.kabupaten)"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Provinsi" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="mappingKota(model.provinsi)"></p>
        </b-form-group>
        <b-form-group class="mb-0" label="Kode Pos" :label-cols="3" horizontal>
          <p class="rounded p-1 border" v-text="model.kode_pos"></p>
        </b-form-group>
      </b-col>
    </b-row>
    <hr>
    <h3>Lampiran Berkas Pendaftaran:</h3>
    <b-row>
      <b-col>
        <lightbox
          v-if="model.has_ktp_image"
          :thumbnail="model.thumbnail_ktp"
          :images="[model.upload_ktp]"
        >
          <lightbox-default-loader slot="loader"></lightbox-default-loader>
        </lightbox>
        <b-link v-else :href="model.upload_ktp">Download</b-link>
        <span class="d-block h5 p-2"><i class="fe fe-file"></i> File Upload KTP</span>
      </b-col>
      <b-col>
        <lightbox
          v-if="model.has_kk_image"
          :thumbnail="model.thumbnail_kk"
          :images="[model.upload_kk]"
        >
          <lightbox-default-loader slot="loader"></lightbox-default-loader>
        </lightbox>
        <b-link v-else :href="model.upload_kk">Download</b-link>
        <span class="d-block h5 p-2"><i class="fe fe-file"></i> File Upload Kartu Keluarga</span>
      </b-col>
      <b-col>
        <lightbox
          v-if="model.has_domisili_image"
          :thumbnail="model.thumbnail_domisili"
          :images="[model.upload_domisili]"
        >
          <lightbox-default-loader slot="loader"></lightbox-default-loader>
        </lightbox>
        <b-link v-else :href="model.upload_domisili">Download</b-link>
        <span class="d-block h5 p-2"><i class="fe fe-file"></i> File Upload Keterangan Domisili</span>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'PesertaRegistrasiNonDki',
  props: {
    model: {
      type: Object,
      default: function() {
        return {
          nama: '',
          nik: '',
          kk: '',
          jenis_kelamin: '',
          email: '',
          ponsel: '',
          nama_skpd: '',
          alamat: '',
          no_rw: '',
          no_rt: '',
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
    ttl(data) {
      return data.tempat_lahir + ', ' + data.tgl_lahir
    },
    mappingKota(value) {
      return _.isObject(value) ? value.nama : value
    },
    jkString(jk) {
      if (typeof jk === 'undefined') return ''
      if (jk == 1 || jk == 'L') return 'Laki-Laki'
      return 'Perempuan'
    }
  }
}
</script>
<style>
.lightbox,
.lightbox__thumbnail {
  width: 100%;
  height: 100%;
  z-index: 9999 !important;
}
.lightbox__thumbnail > img {
  max-height: 120px;
  width: auto !important;
}
.vue-lb-container {
  z-index: 9999 !important;
}
</style>
