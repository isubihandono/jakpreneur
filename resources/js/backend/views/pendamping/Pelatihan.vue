<template>
  <div>
    <b-card no-body>
      <b-card-body>
        <b-tabs
          nav-class="font-weight-bold text-uppercase"
          pills
          active-nav-item-class="font-weight-bold text-uppercase btn-google"
        >
          <b-tab title="Pelatihan APBD" active title-link-class="btn-outline-danger">
            <pelatihan-apbd-list></pelatihan-apbd-list>
          </b-tab>
          <b-tab title="Pelatihan Kolaborator" title-link-class="btn-outline-danger">
            <pelatihan-kolaborasi-list></pelatihan-kolaborasi-list>
          </b-tab>
        </b-tabs>
      </b-card-body>
    </b-card>
  </div>
</template>

<script>
export default {
  name: 'Pelatihan',
  components: {
    PelatihanApbdList: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ './PelatihanApbdList'
      ),
    PelatihanKolaborasiList: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ './PelatihanKolaborasiList'
      )
  }
}
</script>

<style lang="scss" scoped></style>
