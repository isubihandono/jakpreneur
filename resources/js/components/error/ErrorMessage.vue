<template>
  <div class="text-center error-message">
    <div class="mb-3">
      <b-img :src="image" :width="imageSize"></b-img>
    </div>
    <div v-if="code" class="h2">{{ code }}</div>
    <div v-if="message" :class="`message font-weight-normal ${textCustomStyle}`" :style="`font-size:${fontSize}px`">{{ message }}</div>

    <div v-if="withButton" class="mt-2">
      <b-button
        variant="jakpreneur"
        @click="handleButton()"
      >{{ buttonText }}</b-button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ErrorMessage',
  props: {
    image: {
      type: String,
      default: '/assets/jakpreneur/already-fill.svg'
    },
    imageSize: {
      type: Number,
      default: 350
    },
    message: {
      type: String,
      default: null
    },
    textCustomStyle: {
      type: String,
      default: null
    },
    fontSize: {
      type: Number,
      default: 24
    },
    code: {
      type: String,
      default: null
    },
    withButton: {
      type: Boolean,
      default: false
    },
    buttonRoute: {
      type: String,
      default: null
    },
    buttonText: {
      type: String,
      default: 'Back'
    },
    argsRoute: {
      type: Object,
      default: () => {}
    }
  },
  methods: {
    handleButton() {
      if(this.buttonRoute) {
        this.$router.push({name: this.buttonRoute, params: this.argsRoute})
      }
      else {
        this.$router.go(-1)
      }
    }
  }
}
</script>

<style lang="scss">
.error-message {
  .message {
    line-height: 1.4;
  }
}
</style>
