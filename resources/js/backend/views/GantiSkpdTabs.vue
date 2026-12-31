<template>
  <div>
    <b-card no-body>
      <b-card-body class="tabs-mobile">
        <b-tabs>
          <b-tab title="Verifikasi Pindah SKPD" active>
            <template>
              <ganti-skpd-list></ganti-skpd-list>
            </template>
          </b-tab>
          <b-tab title="Menyetujui Perpindahan Peserta">
            <template>
              <persetujuan-pindah></persetujuan-pindah>
            </template>
          </b-tab>
        </b-tabs>
      </b-card-body>
    </b-card>
  </div>
</template>

<script>
export default {
  name: 'GantiSkpdTabs',
  components: {
    GantiSkpdList: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/GantiSkpdList'),
    PersetujuanPindah: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/PersetujuanPindahSkpdList'),
  },
}
</script>

<style lang="scss" scoped></style>
