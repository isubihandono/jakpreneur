<template>
  <footer id="footer"
    :class="classList" ref='footer'>
    <slot>Footer</slot>
  </footer>
</template>

<script>
export default {
  name: 'Footer',
  data(){
    return {
      contentHeight: 1280
    }
  },
  watch:{
    contentHeight(baru, old){

    }
  },
  computed: {
    classList () {
      return [
        'footer-orange'
      ]
    },
    getCssStyle() {
      return 'margin-top:'+this.contentHeight+'px;'
    }
  },
  mounted() {
    this.calculateHeight();
  },
  methods: {
    calculateHeight() {
      this.contentHeight = this.$refs.footer.clientHeight;
    }
  }
}
</script>
