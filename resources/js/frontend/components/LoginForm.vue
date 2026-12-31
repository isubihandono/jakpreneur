<template>
  <!--Login-->
  <b-modal hide-footer centered title="Login PKT" v-model="showLogin">
    <Login></Login>
  </b-modal>
  <!--end: Login-->
</template>

<script>
export default {
  name: 'LoginForm',
  data() {
    return {
      showLogin: true
    }
  }
}
</script>
