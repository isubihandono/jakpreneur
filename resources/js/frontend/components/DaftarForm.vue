<template>
  <b-modal hide-footer centered title="" v-model="showDaftar">
    <p class="my-4">Register New User!</p>
  </b-modal>
</template>

<script>
export default {
  name: 'DaftarForm',
  data() {
    return {
      showDaftar: true
    }
  }
}
</script>
