<template>
  <section class="fulscreen login">
    <div class="container container-fullscreen">
      <ve-loading :active="isLogingin" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <transition name="slideDown" appear>
        <FrontViewReaktivasi class="plan" @onLogin="logingin"></FrontViewReaktivasi>
      </transition>
    </div>
  </section>
</template>

<script>
// import '../../vendor/polo/css/parts/form.css'

export default {
  name: 'ReaktivasiShow',
  data() {
    return {
      isLogingin: false
    }
  },
  methods: {
    logingin(e) {
      this.isLogingin = e
    }
  }
}
</script>

<style scoped>
.login {
  padding-top: 20px;
}

.plan {
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
  padding-bottom: 0;
  transition: all 0.3s ease;
}

@media (min-width: 1200px){
  .login .container {
    max-width: 1140px !important;
  }
}

@media (max-width: 768px) {
  .login {
    padding-top: 20px;
  }
}
</style>
