<template>
  <div>
    <dashboard-jakpreneur></dashboard-jakpreneur>
  </div>
</template>

<script>
export default {
  name: 'DashboardAdmin2',
  components: {
    DashboardJakpreneur: () => import('@/backend/components/dashboard/DashboardJakpreneur.vue'),
  }
}
</script>
