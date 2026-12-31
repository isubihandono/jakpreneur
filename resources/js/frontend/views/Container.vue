<template>
  <div class="wrapper">
    <WebHeaderNew></WebHeaderNew>
    <!-- <MiniInfo></MiniInfo> -->
    <router-view :key="$route.fullPath"></router-view>
    <WebFooter></WebFooter>
    <floating-menu></floating-menu>
  </div>
</template>

<script>
import '../../vendor/polo/css/parts/blog.css'
import '../../vendor/polo/css/parts/button.css'
import '../../vendor/polo/css/parts/demo.css'
import '../../vendor/polo/css/parts/extra.css'
import '../../vendor/polo/css/parts/footer.css'
import '../../vendor/polo/css/parts/form.css'
import '../../vendor/polo/css/parts/grid.css'
import '../../vendor/polo/css/parts/header.css'
import '../../vendor/polo/css/parts/heading.css'
import '../../vendor/polo/css/parts/helper.css'
import '../../vendor/polo/css/parts/layout.css'
import '../../vendor/polo/css/parts/mainmenu.css'
import '../../vendor/polo/css/parts/page-title.css'
import '../../vendor/polo/css/parts/team.css'
// import '../../vendor/polo/css/plugins.css'
import '../../vendor/polo/css/custom.css'
import '../../vendor/polo/css/responsive.css'
// import '../../vendor/polo/css/rtl.css'
import '../../vendor/polo/css/style.css'

import WebHeader from '../components/Header'
import WebFooter from '../components/Footer'
// import WebFooter from '../components/FooterNew'
import MiniInfo from '../components/MiniInfo'
import WebHeaderNew from '../components/HeaderNew'
import FloatingMenu from '@/frontend/views/FloatingMenu'

export default {
  name: 'Container',
  components: {
    WebHeader,
    WebFooter,
    MiniInfo,
    WebHeaderNew,
    FloatingMenu
  },
}
</script>

<style>
@media (min-width: 1200px) {
  .container {
    max-width: 1440px !important;
  }
}
</style>
