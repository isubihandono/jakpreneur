<template>
  <div>
    <form>
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-form-group label="NRK" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.nrk"></b-form-input>
          </b-form-group>
          <b-form-group label="Nama Lengkap" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.nama"></b-form-input>
          </b-form-group>
          <b-form-group label="Alamat" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.alamat"></b-form-input>
          </b-form-group>
          <b-form-group label="SKPD" :label-cols="3" horizontal>
            <p class="border rounded p-3">{{ typeof model.skpd === 'object' ? model.skpd.nama : model.skpd }}</p>
          </b-form-group>
          <b-form-group label="Jabatan" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.jabatan"></b-form-input>
          </b-form-group>
          <b-form-group label="Eselon" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.eselon"></b-form-input>
          </b-form-group>
          <b-form-group label="Pangkat" :label-cols="3" horizontal>
            <b-form-input readonly :value="model.pangkat"></b-form-input>
          </b-form-group>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
export default {
  name: 'ProfilKasatpel',
  props: {
    model: {
      type: Object,
      default: function() {
        return {
          nrk: '',
          nama: '',
          alamat: '',
          skpd: '',
          jabatan: '',
          eselon: '',
          pangkat: ''
        }
      }
    }
  }
}
</script>
