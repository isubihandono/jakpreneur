<template>
  <div>
    <!-- <section id="page-title">
      <div class="parallax-container" style="background: url('/assets/pkt/bg-faq.png') 0px center;"></div>
      <div class="container">
        <div class="page-title">
          <h1>FAQ</h1>
          <span class="box-white"></span>
        </div>
      </div>
    </section> -->
    <section class="pt-3">
      <div class="container">
        <b-row class="justify-content-center">
          <div class="col-md-10">
            <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <transition name="slideUp" appear>
              <Faq v-if="faqs !== null" :faqs="faqs" v-cloak></Faq>
            </transition>
          </div>
        </b-row>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'WebFaq',
  data() {
    return {
      faqs: null,
      loading: false
    }
  },
  async created() {
    let vm = this
    this.loading = true
    let { data } = await this.$http
      .get(this.$app.route('api.faqs.index'))
      .finally(()=>vm.loading = false)
      // .then(response => {
      //   vm.faqs = response.data
      // })
      // .catch(error => {
      //   vm.$app.error(error)
      // })
    this.faqs = data
  }
}
</script>
 <style>
  div.card-body ol {
      list-style-type: decimal;
      list-style-position: outside;
  }
 </style>
