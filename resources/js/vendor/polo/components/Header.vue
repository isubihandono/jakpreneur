<template>
  <header id="header"
    :class="classList" ref="header">
    <slot>Header</slot>
  </header>
</template>

<script>
export default {
  name: 'Header',
  props: {
    fixed: {
      type: Boolean,
      default: false
    }
  },
  computed: {
    classList () {
      return [
        'header-transparent'
      ]
    }
  },
  mounted: function () {
    this.isFixed(this.fixed)
  },
  methods: {
    isFixed (fixed) {
      fixed ? document.body.classList.add('header-fixed') : document.body.classList.remove('header-fixed')
      return fixed
    },
    handleScroll (event) {
      let shrinkHeader = 300
      if (window.scrollY > shrinkHeader) {
        header.className = '';
        header.classList.add('header-sticky')
        header.classList.add('sticky-active')
        // header.classList.add('dark')
        this.setLogo()
      }else{
        header.className = '';
        header.classList.add('header-transparent')
        this.setLogo()
      }
    },
    setLogo() {
      let logoDark = '/assets/pkt/logo-jakpreneur.png'
      let logoWhite = '/assets/pkt/logo-jakpreneur.png'
      // let logoWhite = '/assets/jakpreneur/logo-dark.png'
      if (header.classList.contains('dark')) {
        header.getElementsByTagName('img')[0].src = logoWhite
        document.getElementById('menu_masuk').style.border='3px solid white'
      }else{
        header.getElementsByTagName('img')[0].src = logoDark
        document.getElementById('menu_masuk').style.border='3px solid #101010'
      }
    }
  },
  created () {
    window.addEventListener('scroll', this.handleScroll);
  },
  destroyed () {
    window.removeEventListener('scroll', this.handleScroll);
  }
}
</script>
