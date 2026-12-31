<template>
  <div>
    <b-card no-body>
      <b-card-body>
        <pendampingan-akan @mendaftar="mendaftarPendampingan"></pendampingan-akan>
        <hr />
        <pendampingan-sudah :force-reload="reload" :key="showSudahKey"></pendampingan-sudah>
      </b-card-body>
    </b-card>
  </div>
</template>

<script>
// import RealisasiCard from '../tahapan/RealisasiCard'

export default {
  name: 'PendampinganList',
  components: {
    PendampinganAkan: () =>
      import(/* webpackChunkName: "backend-peserta" */ './PendampinganAkan'),
    PendampinganSudah: () =>
      import(/* webpackChunkName: "backend-peserta" */ './PendampinganSudah')
  },
  data() {
    return {
      showSudahKey: 0,
      reload: false,
    }
  },
  methods: {
    mendaftarPendampingan(){
      this.reload = true
      this.showSudahKey += 1
    }
  }
}
</script>
