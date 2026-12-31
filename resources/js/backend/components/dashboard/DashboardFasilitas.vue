<template>
  <b-card class="pb-4 pl-3 pr-3">
    <div class="no-gutters">
      <div class="dashboard-jakpreneur">
        <div class="dashboard-components fasilitas-wrapper">
          <div class="capaian-realisasi-detail" style="position:relative">
            <b-button
              @click="$router.go(-1)"
              variant="light"
              class="mr-n2 btn-back x-close"
              v-b-tooltip.hover
              title="Kembali"
              pill><i class="fe fe-arrow-left"></i>
            </b-button>
            <component :is="fasilitas"></component>
          </div>
        </div>
      </div>
    </div>
  </b-card>
</template>

<script>
import Hashids from 'hashids'

export default {
  name: 'DashboardFasilitas',
  components: {
    'pendaftaran': () => import('@/backend/components/dashboard/parts/details/Pendaftaran.vue'),
    'pelatihan': () => import('@/backend/components/dashboard/parts/details/Pelatihan.vue'),
    'pendampingan': () => import('@/backend/components/dashboard/parts/details/Pendampingan.vue'),
    'perijinan': () => import('@/backend/components/dashboard/parts/details/Perijinan.vue'),
    'pemasaran': () => import('@/backend/components/dashboard/parts/details/Pemasaran.vue'),
    'pelaporankeuangan': () => import('@/backend/components/dashboard/parts/details/PelaporanKeuangan.vue'),
    'pemodalan': () => import('@/backend/components/dashboard/parts/details/Pemodalan.vue'),
  },
  props: {
    urutan: {
      type: String
    },
  },
  data() {
    return {
      fasilitas: 'pendaftaran'
    }
  },
  created() {
    if (this.$app.user.can('Dashboard V2 View')) {
      this.dashboard = this.$app.user.roles[0].dashboard
    }
    this.decryptParams(this.urutan);
  },
  methods: {
    decryptParams(str){
      let salt = btoa(this.$app.appName);
      const hashids = new Hashids(salt, 5) // pad to length 10
      let decoded = hashids.decodeHex(str)
      let toString = JSON.parse(this.hexToString(decoded))
      this.fasilitas = (toString.nama.split(' ').join('')).toLowerCase()
      return toString
    },
    hexToString (hex) {
      var string = '';
      for (var i = 0; i < hex.length; i += 2) {
        string += String.fromCharCode(parseInt(hex.substr(i, 2), 16));
      }
      return string;
    }
  }
}
</script>

<style lang="scss">
@mixin btn-white {
  box-shadow: 0 1px 2px -1px rgba(150,170,180,0.5);
  text-align: center;
  padding: 8px 0;
  font-size: 20px;
  line-height: 1.375;
  border-radius: 15px;
  color: #aaa;
}

.dashboard-jakpreneur {
  .capaian-realisasi-detail {
    .btn-back {
      @include btn-white;
      width: 40px;
      height: 40px;
      position: absolute;
      top: 10px;

      &:after {
        display: none;
      }
    }
    .btn-more {
      @include btn-white;
      width: 40px;
      height: 40px;
      position: absolute;
      top: 5px;
      right: 5px;

      &:after {
        display: none;
      }
    }
  }
}

.dashboard-jakpreneur {
  .flex-grow-1 {
    flex-grow: 1;
  }
  .dashb-icon {
    background-color: rgb(255, 246, 231);
    padding: .45rem .55rem;
    border-radius: 6px;
    width: 40px;
    height: 40px;
    text-align: center;
    display: flex;
    justify-content: center;
    align-content: center;
    svg {
      align-self: center;
      font-size: 1.25rem;
    }

    &--orange {
      color: rgba(var(--brand-color),1);
    }
    &--purple {
      color: var(--purple);
    }

    &.sm {
      width: 30px;
      height: 30px;
      svg {
        font-size: .95rem;
      }
    }
  }
  .title {
    color: var(--dark);
    font-weight: 500;

    &.small {
      font-weight: normal;
      font-size: .7rem;
    }
    &.title-fasilitas {
      font-size: 1.2rem;
      margin-top: .4rem;
    }
  }
  .content-dashboard {
    .total-peserta {
      font-weight: 500;
      font-size: 1.2rem;

      .title-suffix {
        font-weight: normal;
        font-size: .7rem;
      }
    }
  }
}

</style>
