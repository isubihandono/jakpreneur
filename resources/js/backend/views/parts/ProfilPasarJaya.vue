<template>
  <div>
    <form>
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-form-group label="Username" :label-cols="3">
            <b-form-input readonly :value="model.username"></b-form-input>
          </b-form-group>
          <b-form-group label="Nama Lengkap" :label-cols="3">
            <b-form-input readonly :value="model.nama"></b-form-input>
          </b-form-group>
          <b-form-group label="Email" :label-cols="3">
            <b-form-input readonly :value="model.email"></b-form-input>
          </b-form-group>
          <b-form-group label="No HP" :label-cols="3">
            <b-form-input readonly :value="model.ponsel"></b-form-input>
          </b-form-group>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
export default {
  name: 'ProfilPasarJaya',
  props: {
    model: {
      type: Object,
      default: function() {
        return {
          username: '',
          nama: '',
          email: '',
          ponsel: '',
        }
      }
    }
  }
}
</script>
