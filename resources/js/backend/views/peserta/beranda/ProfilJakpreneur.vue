<template>
  <div>
    <b-card no-body>
      <!-- <b-tabs justified>
        <b-tab title="Tahapan" active>
          <tahapan
            :tahapan="pks.kelompok_sasaran.tahapans"
            :peserta-tahapan="pks.peserta_tahapan"
          ></tahapan>
        </b-tab>
        <b-tab title="Pendamping">
          <pendamping :profile="pks.pendamping"></pendamping>
        </b-tab>
        <b-tab title="Kasatpel">
          <kasatpel :profile="pks.kasatpel"></kasatpel>
        </b-tab>
      </b-tabs> -->
      <my-account :id="$app.user.slug_path"></my-account>
    </b-card>
  </div>
</template>

<script>
import Kasatpel from './Kasatpel.vue'
export default {
  name: 'ProfilPesertaJakpreneur',
  components: {
    Tahapan: () =>
      import(/* webpackChunkName: "backend-peserta" */ './Tahapan'),
    Pendamping: () =>
      import(/* webpackChunkName: "backend-peserta" */ './Pendamping'),
    Kasatpel: () =>
      import(/* webpackChunkName: "backend-peserta" */ './Kasatpel'),
    MyAccount: () =>
      import(/* webpackChunkName: "backend-peserta" */ '../../MyAccount')
  },
  props: {
    pks: {
      type: Object,
      default: () => {}
    }
  }
}
</script>

<style lang="scss" scoped></style>
