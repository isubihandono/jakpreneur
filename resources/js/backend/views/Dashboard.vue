<template>
  <component :is="dashboard"></component>
</template>

<script>
import axios from 'axios'

export default {
  name: 'Dashboard',
  components: {
    'admin': () => import('../components/dashboard/DashboardAdmin.vue'),
    'adminumkm': () => import('../components/dashboard/DashboardAdmin.vue'),
    'skpd': () => import('../components/dashboard/DashboardSkpd.vue'),
    'pimpinan': () => import('../components/dashboard/DashboardPimpinan.vue'),
    'kasatpel': () => import('../components/dashboard/DashboardKasatpel.vue'),
    'pendamping': () => import('../components/dashboard/DashboardPendamping.vue'),
    'peserta': () => import('../components/dashboard/DashboardPeserta.vue'),
    'umum': () => import('../components/dashboard/DashboardUmum.vue')
  },
  data() {
    return {
      dashboard: 'umum'
    }
  },
  created() {
    if (
      this.$app.user.can('Dashboard View')
      || this.$app.user.can('Dashboard View SKPD')
      || this.$app.user.can('Dashboard View Pendamping')
      || this.$app.user.can('Dashboard View Sendiri')
    ) {
      this.dashboard = this.$app.user.roles[0].dashboard
    }
  },
  mounted() {
    // let winsize = window.innerWidth
    // if (winsize < 430) {
    //   this.stacked = true
    // }
  }
}
</script>
