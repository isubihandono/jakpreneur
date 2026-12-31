<template>
  <div>
    <b-card no-body>
      <b-card-body>
        <pendampingan-belum></pendampingan-belum>
        <hr />
        <pendampingan-sudah></pendampingan-sudah>
      </b-card-body>
    </b-card>
  </div>
</template>

<script>
export default {
  name: 'PendampinganList',
  components: {
    PendampinganBelum: () =>
      import(/* webpackChunkName: "backend-pendamping" */ './PendampinganResponseBelum'),
    PendampinganSudah: () =>
      import(/* webpackChunkName: "backend-pendamping" */ './PendampinganResponseSudah'),
  },
}
</script>
