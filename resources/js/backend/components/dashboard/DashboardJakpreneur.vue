<template>
  <div class="no-gutters">
    <div class="dashboard-jakpreneur">
      <div v-if="false" class="filter-group text-right">
        <b-button size="sm" variant="dark" class="btn-pill mb-3 pl-4 pr-4" @click="setFilter()">
          <i class="fe fe-filter"></i> Filter
        </b-button>
        <b-modal
          id="modal-filter"
          v-model="filter"
          title="Filter"
          hide-footer
          size="lg"
        >
          Filter
        </b-modal>
      </div>
      <b-row>
        <b-col cols="12">
          <!-- <statistik></statistik> -->
          <statistik-new></statistik-new>
        </b-col>
      </b-row>
      <b-row>
        <b-col lg="8" sm="12">
          <capaian-realisasi id="cpRealisasi" :height="height"></capaian-realisasi>
        </b-col>
        <b-col lg="4" sm="12">
          <klasifikasi :height="height"></klasifikasi>
        </b-col>
      </b-row>
      <b-row>
        <b-col lg="8" sm="12">
          <b-card>
            <education :type="'dashboard_general'"></education>
          </b-card>
        </b-col>
        <b-col lg="4" sm="12">
          <b-card>
            <gender></gender>
          </b-card>
        </b-col>
      </b-row>
      <b-row>
        <b-col lg="12" sm="12">
          <b-card>
            <skpd></skpd>
          </b-card>
        </b-col>
        <b-col lg="12" sm="12">
          <b-card>
            <umur></umur>
          </b-card>
        </b-col>
        <b-col lg="12" sm="12">
          <b-card>
            <wilayah></wilayah>
          </b-card>
        </b-col>
      </b-row>
    </div>
  </div>
</template>

<script>
export default {
  name:'DashboardJakpreneur',
  components: {
    Target: () => import('@/backend/components/dashboard/parts/Target.vue'),
    TotalPeserta: () => import('@/backend/components/dashboard/parts/TotalPeserta.vue'),
    PesertaAktifNonaktif: () => import('@/backend/components/dashboard/parts/PesertaAktifNonAktif.vue'),
    CapaianRealisasi: () => import('@/backend/components/dashboard/parts/CapaianRealisasi.vue'),
    HarapanBergabung: () => import('@/backend/components/dashboard/parts/HarapanBergabung.vue'),
    Gender: () => import('@/backend/components/dashboard/parts/Gender.vue'),
    Education: () => import('@/backend/components/dashboard/parts/Education.vue'),
    Skpd: () => import('@/backend/components/dashboard/parts/Skpd.vue'),
    Wilayah: () => import('@/backend/components/dashboard/parts/Wilayah.vue'),
    Statistik: () => import('@/backend/components/dashboard/parts/Statistik.vue'),
    StatistikNew: () => import('@/backend/components/dashboard/parts/StatistikNew.vue'),
    Klasifikasi: () => import('@/backend/components/dashboard/parts/Klasifikasi.vue'),
    Umur: () => import('@/backend/components/dashboard/parts/Umur.vue')
  },
  data() {
    return {
      filter: false,
      height: 'auto'
    }
  },
}
</script>

<style lang="scss">
.dropdown-toggle-no-caret {
  &::after {
    display: none !important;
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
    &--gray {
      color: rgba(var(--brand-color),.3);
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
    border-radius: px;
    font-weight: 500;

    &.small {
      font-weight: normal;
      font-size: .7rem;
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
