<template>
  <section class="width-max pt-2 pb-2">
    <div class="container info-peserta-joined">
      <h3 class="info-peserta-joined--title">Peserta Tergabung</h3>
      <div class="info-peserta-joined--subtitle">
        Peserta yang tergabung di <span class="jakpreneur-color font-weight-bold">Jakpreneur</span> sampai saat ini
      </div>
      <div class="info-peserta-joined--total">
        <number
          ref="number1"
          :from="0"
          :to="totalPeserta"
          :format="theFormat"
          :duration="3"
          :delay="2"
          easing="Power1.easeOut">
        </number>
      </div>
      <router-link @click.native="clickMenu" to="/daftar">
        <b-button
          size="md"
          variant="jakpreneur"
          pill
          class="text-capitalize text-shadow-none"
          style="padding:12px 20px;"
        >
          <h3 class="text-white mb-0">Daftar Sekarang</h3>
        </b-button>
      </router-link>
    </div>
  </section>
</template>

<script>
var numeral = require('numeral');

export default {
  name: 'PesertaTergabung',
  data() {
    return {
      loading: false,
      totalPeserta: 0,
    }
  },
  created() {
    this.fetchPesertaAll()
  },
  methods: {
    async fetchPesertaAll() {
      this.loading = true
      let vm = this
      let { data } = await this.$http
        .get(this.$app.route('api.peserta.index'))
        .finally(() => {
          vm.loading = false
        })

      this.totalPeserta = data.data
    },
    theFormat(number) {
      return numeral(number).format('0,0');
    }
  }
}
</script>

<style lang="scss">
.info-peserta-joined {
  text-align: center;
  @include for-size(phone-only) {
    margin-top: 1.2rem;
  }

  &--title {
    margin-bottom: .4rem !important;
  }
  &--subtitle {
    font-size: 1.2rem;
    @include for-size(phone-only) {
      padding: 0 2.2rem;
      font-size: 1.2rem;
    }
  }
  &--total {
    margin-top: 2.5rem;
    margin-bottom: 2rem;
    font-size: 4rem;
    font-weight: 600;
    color: rgb(244, 105, 70);
    @include for-size(phone-only) {
      margin-top: 2rem;
      font-size: 3.4rem;
    }
  }
}
</style>
