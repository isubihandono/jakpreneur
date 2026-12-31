<template>
  <component :is="dashboard"></component>
</template>

<script>
import axios from 'axios'

export default {
  name: 'Dashboard2',
  components: {
    'admin': () => import('../components/dashboard/DashboardAdmin2.vue'),
    'adminumkm': () => import('../components/dashboard/DashboardAdmin2.vue'),
    'skpd': () => import('../components/dashboard/DashboardSkpd2.vue'),
    'pimpinan': () => import('../components/dashboard/DashboardPimpinan2.vue'),
    'kasatpel': () => import('../components/dashboard/DashboardKasatpel2.vue'),
    'pendamping': () => import('../components/dashboard/DashboardPendamping.vue'),
    'peserta': () => import('../components/dashboard/DashboardPeserta.vue'),
    'umum': () => import('../components/dashboard/DashboardUmum.vue'),
    'staffadmin': () => import('../components/dashboard/DashboardAdmin2.vue'),
  },
  data() {
    return {
      dashboard: 'umum'
    }
  },
  created() {
    if (this.$app.user.can('Dashboard V2 View')) {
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
