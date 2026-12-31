<template>
  <div>
    <form>
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-form-group label="ID PHL" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.idphl"></b-form-input>
          </b-form-group>
          <b-form-group label="NIK" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.nik"></b-form-input>
          </b-form-group>
          <b-form-group label="Nomor KK" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.kk"></b-form-input>
          </b-form-group>
          <b-form-group label="Nama Lengkap" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.nama "></b-form-input>
          </b-form-group>
          <b-form-group label="Alamat" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.alamat"></b-form-input>
          </b-form-group>
          <b-form-group label="Telepon" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.telp"></b-form-input>
          </b-form-group>
          <b-form-group label="Keterangan Jabatan" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.jabatan"></b-form-input>
          </b-form-group>
          <b-form-group label="SKPD" :label-cols="3" horizontal>
            <p class="border rounded p-3">{{ model.nama_skpd }}</p>
          </b-form-group>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
export default {
  name: 'ProfilPjlp',
  props: {
    model: {
      type: Object,
      default: function() {
        return {
          idphl:'',
          nik:'',
          kk:'',
          nama:'',
          alamat:'',
          telp:'',
          jabatan:'',
          nama_skpd:''
        }
      }
    }
  }
}
</script>
