<template>
  <b-navbar
    type="light"
    variant="white"
    fixed="bottom"
    align="center"
    class="navbar-mobile d-lg-none d-xl-none d-md-none"
  >
    <b-navbar-nav justified class="w-100">
      <b-nav-item :to="{name: 'home'}">
        <i class="fe fe-home"></i>
        <div class="label-small">Beranda</div>
      </b-nav-item>
      <b-nav-item :to="{name: 'peserta_indikator_show', params: {id: $app.user.profil.slug_path}}">
        <i class="fe fe-trending-up"></i>
        <div class="label-small">Indikator</div>
      </b-nav-item>
      <!-- <b-nav-item class="bigger" :to="{name: 'my_programs'}">
        <i class="fe fe-plus-square"></i>
      </b-nav-item> -->
      <b-nav-item :to="{name: 'profil_usaha_list'}">
        <i class="fe fe-shopping-bag"></i>
        <div class="label-small">Profil Usaha</div>
      </b-nav-item>
      <b-nav-item :to="{name: 'my_profile'}">
        <i class="fe fe-user"></i>
        <div class="label-small">Profil Saya</div>
      </b-nav-item>
    </b-navbar-nav>
  </b-navbar>
</template>

<script>
export default {
  name: 'MobileNav',
  data() {
    return {

    }
  }
}
</script>

<style lang="scss">
.navbar-mobile {
  z-index: 3001;
  box-shadow: 1px 0px 20px rgba(0, 0, 0, 0.08);
  .label-small {
    font-size: .8rem;
    font-weight: normal;
  }
  .navbar-nav {
    .nav-item {
      &.bigger {
        margin-top: -20px;
        .nav-link {
          color: var(--white);
          i {
            background: rgb(244, 106, 70);
            padding: .8rem;
            font-size:1.8rem;
            border-radius: 50%;
            box-shadow: 1px 0px 20px rgba(0, 0, 0, 0.08);
          }

          &.active {
            color: var(--white) !important;
          }
        }

        &:focus {
          background: darken(rgb(244, 106, 70), 5%);
        }
      }
      .nav-link {
        font-size:1.5rem;
        font-weight: 600;
        padding-top: 3px;
        padding-bottom: 3px;

        &:focus, &.active {
          font-weight: bold;
          color: rgb(244, 106, 70) !important;
        }
      }
    }
  }
}
</style>
