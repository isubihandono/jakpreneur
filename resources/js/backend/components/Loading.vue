<template>
  <div>
    <content-loader
      v-if="type == 'card'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect x="0" y="15" rx="5" ry="5" width="325" height="23"></rect>
      <template v-for="(count, index) in counts">
        <rect x="0" :y="(30*index)+60" rx="5" ry="5" width="400" height="15" :key="index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'card-content'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect x="0" y="8" rx="3" ry="3" width="135" height="12"></rect>
      <template v-for="(count, index) in counts">
        <rect x="0" :y="(20*index)+32" rx="3" ry="3" width="400" height="9" :key="index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'attachment'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect x="0" y="8" rx="3" ry="3" width="135" height="12"></rect>
      <template v-for="(count, index) in counts">
        <rect x="0" :y="(68*index)+32" rx="2" ry="2" width="400" height="60" :key="index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'list'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(count, index) in counts">
        <rect x="0" :y="(100*index)" rx="20" ry="20" width="400" height="80" :key="index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'video'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect x="0" y="8" rx="3" ry="3" width="135" height="12"></rect>
      <template v-for="(count, index) in counts">
        <rect x="0" :y="(68*index)+32" rx="2" ry="2" width="100%" :height="heightContent" :key="index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'single-full-video'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect x="0" y="8" rx="3" ry="3" width="135" height="12"></rect>
      <rect x="0" y="32" rx="2" ry="2" width="100%" height="100%"></rect>
    </content-loader>

    <content-loader
      v-if="type == 'slider-full'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect :x="(135*0)+5" :y="0" rx="12" ry="12" width="100%" height="155"></rect>
    </content-loader>

    <content-loader
      v-if="type == 'single-full'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(count, index) in counts">
        <rect x="0" :y="((height/counts)*index)+padding" rx="12" ry="12" width="400" :height="(height/counts)-padding" :key="index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'klasifikasi'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(count, index) in counts">
        <rect x="0" :y="((height/counts)*index)+padding" rx="12" ry="12" width="400" :height="(height/counts)-padding" :key="index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'grid'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(grid_a, index) in counts">
        <rect :x="(135*index)+5" :y="0" rx="12" ry="12" width="120" height="155" :key="'grid_a'+index"></rect>
      </template>
      <template v-for="(grid_b, index) in counts">
        <rect :x="(135*index)+5" :y="170" rx="12" ry="12" width="120" height="155" :key="'grid_b-'+index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'grid-2'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(grid_a, index) in 2">
        <rect :x="(200*index)+5" :y="0" rx="9" ry="9" width="185" height="195" :key="'grid_a'+index"></rect>
      </template>
      <template v-for="(grid_a, index) in 2">
        <rect :x="(200*index)+5" :y="215" rx="9" ry="9" width="185" height="195" :key="'grid_b'+index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'grid-4'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(grid_a, index) in 4">
        <rect :x="(95*index)+5" :y="0" rx="8" ry="8" width="90" height="105" :key="'grid_a'+index"></rect>
      </template>
      <template v-for="(grid_a, index) in 4">
        <rect :x="(95*index)+5" :y="110" rx="8" ry="8" width="90" height="105" :key="'grid_b'+index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'grid-6'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(grid_a, index) in 6">
        <rect :x="(65*index)+5" :y="0" rx="8" ry="8" width="60" height="75" :key="'grid_a'+index"></rect>
      </template>
      <template v-for="(grid_b, index) in 6">
        <rect :x="(65*index)+5" :y="80" rx="8" ry="8" width="60" height="75" :key="'grid_b-'+index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'grid-single'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(grid_a, index) in counts">
        <rect :x="(135*index)+5" :y="(index % 2 != 0) ? 0 : 10" rx="12" ry="12" width="120" :height="(index % 2 != 0) ? '175' : '155'" :key="'grid_a'+index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'grid-square'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(grid_a, index) in counts">
        <rect :x="(135*index)+5" :y="0" rx="12" ry="12" width="120" height="120" :key="'grid_a'+index"></rect>
      </template>
      <template v-for="(grid_b, index) in counts">
        <rect :x="(135*index)+5" :y="135" rx="12" ry="12" width="120" height="120" :key="'grid_b-'+index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'grid-landscape'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(grid_a, index) in counts">
        <rect :x="(129*index)+5" :y="0" rx="12" ry="12" width="124" height="60" :key="'grid_a'+index"></rect>
      </template>
    </content-loader>

    <!-- <content-loader
      v-if="type == 'chat'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(count, index) in counts">
        <circle :key="index" :cx="index % 2 ? 10 : 190" :cy="(65*index)+52" r="10"></circle>
        <rect :key="index" :x="index % 2 ? 25 : 75" :y="(65*index)+5" rx="15" ry="15" :width="100" height="50"></rect>
        <rect :key="index" :x="index % 2 ? 25 : 155" :y="(65*index)+35" rx="0" ry="0" :width="20" height="20"></rect>
      </template>
    </content-loader> -->

    <content-loader
      v-if="type == 'profil-usaha'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect x="41%" y="0" rx="10" ry="10" width="60" height="60"></rect>
      <rect x="29%" y="70" rx="5" ry="5" width="160" height="10"></rect>
      <rect x="31%" y="85" rx="5" ry="5" width="140" height="8"></rect>
      <rect x="2%" y="105" rx="10" ry="10" width="385" height="60"></rect>
    </content-loader>

    <content-loader
      v-if="type == 'dashboard-fasilitas'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(count, idx) in counts">
        <rect :key="`a${idx}`" x="1%" :y="(17*idx)+5" rx="2" ry="2" width="5%" height="12"></rect>
        <rect :key="`b${idx}`" x="7%" :y="(17*idx)+5" rx="2" ry="2" width="14%" height="12"></rect>
        <rect :key="`c${idx}`" x="22%" :y="(17*idx)+5" rx="2" ry="2" width="59%" height="12"></rect>
        <rect :key="`d${idx}`" x="82%" :y="(17*idx)+5" rx="2" ry="2" width="18%" height="12"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'dashboard-wilayah'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(count, index) in counts">
        <rect x="0" :y="((height/counts)*index)+10" rx="4" ry="4" width="100%" :height="(height/counts)-10" :key="index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'single-full2'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(count, index) in counts">
        <rect x="0" :y="((height/counts)*index)+padding" rx="12" ry="12" :width="width" :height="(height/counts)-padding" :key="index"></rect>
      </template>
    </content-loader>
    <content-loader
      v-if="type == 'single-mini-full'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <template v-for="(count, index) in counts">
        <rect x="0" :y="((height/counts)*index)+padding" rx="5" ry="5" :width="width" :height="25" :key="index"></rect>
      </template>
    </content-loader>

    <content-loader
      v-if="type == 'statistik-total'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <!-- <rect x="0" y="0" rx="1" ry="1" width="10" height="10"></rect> -->
      <rect x="0" y="0" rx="1" ry="1" width="35" height="5"></rect>
      <rect x="0" y="7" rx="1" ry="1" width="20" height="3"></rect>
      <rect x="0" y="13" rx="1" ry="1" width="28" height="5"></rect>
      <rect x="0" y="20" rx="1" ry="1" width="14" height="2"></rect>
    </content-loader>

    <content-loader
      v-if="type == 'statistik'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect x="0" y="0" rx="1" ry="1" width="10" height="10"></rect>
      <rect x="12" y="0" rx="1" ry="1" width="24" height="5"></rect>
      <rect x="12" y="7" rx="1" ry="1" width="20" height="3"></rect>
      <rect x="0" y="12" rx="1" ry="1" width="70" height="3"></rect>
      <rect x="0" y="17" rx="1" ry="1" width="14" height="2"></rect>
      <rect x="0" y="20" rx="1" ry="1" width="40" height="2"></rect>
    </content-loader>

    <content-loader
      v-if="type == 'statistik-identifikasi'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect x="65" y="5" rx="1" ry="1" width="15" height="15"></rect>
      <rect x="0" y="0" rx="1" ry="1" width="40" height="5"></rect>
      <rect x="0" y="10" rx="1" ry="1" width="30" height="10"></rect>
      <rect x="0" y="25" rx="1" ry="1" width="60" height="3"></rect>
    </content-loader>

    <content-loader
      v-if="type == 'berita'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect x="0" y="0" rx=".8" ry=".8" width="30" height="2.5"></rect>
      <rect x="0" y="4" rx="1" ry="1" width="95" height="3"></rect>
      <rect x="0" y="8" rx="1" ry="1" width="95" height="3"></rect>
      <rect x="0" y="12" rx="1" ry="1" width="75" height="3"></rect>
      <rect x="0" y="17" rx="1" ry="1" width="95" height="42"></rect>
    </content-loader>

    <content-loader
      v-if="type == 'product-loading'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect x="10%" y="10" rx="8" ry="8" width="100" height="100"></rect>
      <rect x="10%" y="115" rx="6" ry="6" width="30" height="30"></rect>
      <rect x="18.7%" y="115" rx="6" ry="6" width="30" height="30"></rect>
      <rect x="27.3%" y="115" rx="6" ry="6" width="30" height="30"></rect>
      <rect x="38%" y="10" rx="3" ry="3" width="200" height="10"></rect>
      <rect x="38%" y="25" rx="3" ry="3" width="80" height="10"></rect>
      <rect x="38%" y="40" rx="2" ry="2" width="200" height="5"></rect>
      <rect x="38%" y="48" rx="2" ry="2" width="200" height="5"></rect>
      <rect x="38%" y="56" rx="2" ry="2" width="200" height="5"></rect>
      <rect x="38%" y="64" rx="2" ry="2" width="200" height="5"></rect>
      <rect x="38%" y="85" rx="2" ry="2" width="60" height="5"></rect>
      <rect x="38%" y="95" rx="2" ry="2" width="110" height="5"></rect>
      <rect x="38%" y="103" rx="2" ry="2" width="50" height="3"></rect>
      <rect x="38%" y="111" rx="2" ry="2" width="35" height="3"></rect>
      <rect x="38%" y="116" rx="2" ry="2" width="95" height="3"></rect>
      <rect x="54%" y="85" rx="2" ry="2" width="80" height="5"></rect>
    </content-loader>

    <content-loader
      v-if="type == 'product-loading-mobile'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect x="10%" y="10" rx="8" ry="8" width="200" height="200"></rect>
      <rect x="10%" y="220" rx="3" ry="3" width="200" height="10"></rect>
      <rect x="10%" y="245" rx="3" ry="3" width="80" height="10"></rect>
      <rect x="10%" y="265" rx="2" ry="2" width="200" height="5"></rect>
      <rect x="10%" y="275" rx="2" ry="2" width="200" height="5"></rect>
      <rect x="10%" y="285" rx="2" ry="2" width="200" height="5"></rect>
      <rect x="10%" y="295" rx="2" ry="2" width="200" height="5"></rect>
    </content-loader>

    <content-loader
      v-if="type == 'store-profile'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect x="1%" y="10" rx="8" ry="8" width="60" height="60"></rect>
      <rect x="19%" y="15" rx="2" ry="2" width="160" height="9"></rect>
      <rect x="19%" y="30" rx="2" ry="2" width="45" height="6"></rect>
      <rect x="31%" y="30" rx="2" ry="2" width="45" height="6"></rect>
      <rect x="43%" y="30" rx="2" ry="2" width="45" height="6"></rect>
      <rect x="19%" y="42" rx="1.5" ry="1.5" width="100" height="4"></rect>
      <rect x="19%" y="50" rx="1.5" ry="1.5" width="200" height="4"></rect>
      <rect x="19%" y="56" rx="1.5" ry="1.5" width="170" height="4"></rect>
    </content-loader>

    <content-loader
      v-if="type == 'store-profile-mobile'"
      :width="width"
      :height="height"
      :speed="3"
      primary-color="#f3f3f3"
      secondary-color="#ecebeb"
    >
      <rect x="35%" y="10" rx="8" ry="8" width="115" height="115"></rect>
      <rect x="20%" y="140" rx="5" ry="5" width="230" height="16"></rect>
      <rect x="6%" y="167" rx="4" ry="4" width="45" height="9"></rect>
      <rect x="20%" y="167" rx="4" ry="4" width="100" height="9"></rect>
      <rect x="47.5%" y="167" rx="4" ry="4" width="45" height="9"></rect>
      <rect x="6%" y="188" rx="4" ry="4" width="100" height="8"></rect>
      <rect x="6%" y="202" rx="4" ry="4" width="350" height="8"></rect>
      <rect x="6%" y="214" rx="4" ry="4" width="280" height="8"></rect>
    </content-loader>
  </div>
</template>

<script>
import { ContentLoader } from "vue-content-loader"

export default {
  name: 'Loading',
  components: { ContentLoader },
  props: {
    loading: {
      type: Boolean,
      default: false
    },
    type: {
      type: String,
      default: 'card'
    },
    counts: {
      type: [Number, String],
      default: 1
    },
    current: {
      type: [Number, String],
      default: 32
    },
    width: {
      type: [Number, String],
      default: 400
    },
    height: {
      type: [Number, String],
      default: 125
    },
    heightContent: {
      type: [Number, String],
      default: 225
    },
    padding: {
      type: [Number, String],
      default: 20
    }
  },
  data() {
    return {
      // n: 32
    }
  }
}
</script>

<style>

</style>
