<template>
  <section class="image-editor">
    <label :for="`input-for-image-uploader-${randomID}`" class="change-icon" ref="label_uploader">
      <i class="fe fe-image"></i>
      <slot></slot>
      <b-modal
        :id="`modal-${randomID}`"
        :size="size"
        hide-header
        no-close-on-esc
        no-close-on-backdrop
        @hidden="reset"
      >
        <template v-if="isLoading && !done">
          <spinner>
            <template slot="text">
              {{ $t('general.image.loading') }}
            </template>
          </spinner>
        </template>
        <template v-else>
          <div class="d-flex flex-column align-items-center justify-content-center">
            <vue-cropper
              ref="cropTarget"
              class="img-fluid img-preview"
              :src="outputURL"
              :aspect-ratio="aspectRatio"
              :auto-crop-area="autoCropArea"
              :img-style="{
                'min-width': '460px',
                'min-height': '360px',
                'max-height': '570px',
                'max-height': '470px'
              }"
            >
            </vue-cropper>
          </div>
        </template>
        <template v-slot:modal-footer="{ cancel }">
          <b-col cols="4" class="footer">
            <b-button variant="light" class="rotate" @click="$refs.cropTarget.rotate(90);" :disabled="isLoading">
              <i class="fe fe-rotate-cw"></i> Rotate
            </b-button>
          </b-col>
          <b-col cols="8" class="text-right footer">
            <b-button variant="light" class="cancel" @click="cancel()" :disabled="isLoading">
              Batal
            </b-button>
            <b-button variant="light" class="crop" @click="onSubmit" :disabled="isLoading">
              <template v-if="isLoading">
                <b-spinner small variant="light" label="Spinning"></b-spinner>
              </template>
              <template v-else>
                <i class="fe fe-crop"></i> Crop
              </template>
            </b-button>
          </b-col>
        </template>
      </b-modal>
    </label>
    <input
      :id="`input-for-image-uploader-${randomID}`"
      ref="input"
      type="file"
      class="d-none input-file"
      accept="image/*"
      @change="onChange">
  </section>
</template>

<script>
import Compressor from 'compressorjs'
import VueCropper from 'vue-cropperjs'
import 'cropperjs/dist/cropper.css'

let URL = window.URL || window.webkitURL

export default {
  name: 'ImageUploader',
  components: { VueCropper },
  props: {
    quality: {
      type: String,
      required: false,
      default: 'med',
      description: 'low|medium|high'
    },
    name: {
      type: String,
      required: false,
      default: 'image-cropper',
    },
    aspectRatio: {
      type: Number,
      required: false,
      default: () => 1 / 1
    },
    autoCropArea: {
      type: Number,
      required: false,
      default: 0.5
    },
    size: {
      type: String,
      required: false,
      default: ' '
    },
    maxWidth: {
      type: Number,
      required: false,
      default: 1024
    },
    minWidth: {
      type: Number,
      required: false,
      default: 32
    },
    strict: {
      type: Boolean,
      required: false,
      default: true
    },
    checkOrientation: {
      type: Boolean,
      required: false,
      default: true
    },
    width: {
      type: Number,
      required: false,
      default: undefined
    },
    height: {
      type: Number,
      required: false,
      default: undefined
    },
    mimeType: {
      type: String,
      required: false,
      default: ''
    },
    convertSize: {
      type: Number,
      required: false,
      default: 1024000
    },
    onlyFillText: {
      Type: Boolean,
      required: false,
      default: false,
    }
  },
  data() {
    let vm = this
    return {
      options: {
        strict: vm.strict,
        checkOrientation: vm.checkOrientation,
        maxWidth: vm.maxWidth,
        maxHeight: vm.getMaxHeight,
        minWidth: vm.minWidth,
        minHeight: vm.getMinHeight,
        width: vm.width,
        height: vm.height,
        quality: vm.getQuality,
        mimeType: vm.mimeType,
        convertSize: vm.convertSize,
        success: vm.onSuccess,
        // drew: vm.onDrew,
        error: vm.onError,
      },
      inputURL: '',
      outputURL: '',
      input: {},
      output: {},
      isLoading: false,
      done: false,
      latLng: {
        lat: -6.2237176,
        lng: 106.7364678,
      },
      address: {},
      timestamp: '',
      fillText: '',
    }
  },
  computed: {
    getQuality() {
      let vm = this
      let quality = vm.quality.toLowerCase()
      if (quality == 'low') {
        return 0.2
      } else if (quality == 'high') {
        return 0.6
      } else if (quality == 'none') {
        return NaN
      } else {
        return 0.4
      }
    },
    getMaxHeight() {
      return this.aspectRatio != 'free'
        ? this.aspectRatio * this.maxWidth
        : this.maxWidth
    },
    getMinHeight() {
      return this.aspectRatio != 'free'
        ? this.aspectRatio * this.minWidth
        : this.minWidth
    },
    randomID() {
      let rand = Math.random().toString(36).substring(2, 15)
      return rand
    }
  },
  beforeDestroy() {
    if (this.$refs.cropTarget) this.$refs.cropTarget.destroy()
  },
  mounted() {
    let vm = this
  },
  methods: {
    compress: function (file) {
      if (!file) return
      if (URL) this.inputURL = URL.createObjectURL(file)

      this.input = file
      let newOptions = window._.merge({ quality: this.getQuality }, this.options)
      new Compressor(file, newOptions)
    },
    onChange(e) {
      if (! e.target.files) return
      if (! URL) return
      this.output = e.target.files[0]
      this.outputURL = URL.createObjectURL(e.target.files[0])
      this.$bvModal.show(`modal-${this.randomID}`)
    },
    onSuccess(result) {
      this.isLoading = false
      if (URL) this.outputURL = URL.createObjectURL(result)
      this.output = result
      this.$refs.input.value = ''
      this.onProcess()
    },
    onError(err) {
      this.$app.error(err.message)
    },
    reset() {
      let vm = this
      vm.$refs.input.value = ''
      vm.input = {}
      vm.output = {}
      vm.inputURL = ''
      vm.outputURL = ''
      vm.isLoading = false
      vm.options.quality = 0.6
      vm.done = false
    },
    onSubmit() {
      let vm = this
      vm.done = true
      vm.isLoading = true
      vm.$refs.cropTarget.disable()
      let tes = vm.$refs.cropTarget.getCroppedCanvas().toBlob(result => {
        result.name = vm.output.name
        result.lastModified = vm.output.lastModified
        result.lastModifiedDate = vm.output.lastModifiedDate
        vm.compress(result)
      })
    },
    onProcess() {
      let vm = this
      const data = {
        input: vm.input,
        output: vm.output,
        inputURL: vm.inputURL,
        outputUrl: vm.outputURL,
        element_id: vm.$el['id']
      }
      vm.$emit('process', data)
      if (vm.done) {
        vm.$bvModal.hide(`modal-${this.randomID}`)
        vm.reset()
      }
    }
  }
}
</script>

<style lang="scss">
.change-icon {
  cursor: pointer;
  position: relative;
  i {
    position: absolute;
    font-size: 1.5rem;
    top: 50%;
    left: 50%;
    transition: all .3s ease-in-out;
    transform: translate(-50%, -50%);
    opacity: 0;
    background-color: rgba(255, 255, 255, .7);
    box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
    padding: .55rem .65rem;
    border-radius:8px;
  }
  .avatar {
    margin-top: 0px;
    width: 100px;
    height: 100px;
    object-fit: cover;
    object-position: center top;
  }
  &:hover {
    opacity: .8;
    i {
      opacity: 1 !important;
      z-index: 2;
    }
  }
}


@mixin btn {
  box-shadow: 0 1px 4px -1px rgba(150,170,180,0.5);
  text-align: center;
  padding: .5rem .9rem;
  font-size: .8rem;
  line-height: 1.375;
  border-radius: 15px;
  color: #aaa;
  margin: 0 .15rem;
}

.footer {
  .btn {
    &.rotate {
      @include btn;
      border-color: rgba(255, 255, 255, 0);
      color: rgb(244, 106, 70);
      background-color:rgb(233, 236, 239);

      &:hover {
        background-color:rgba(233, 236, 239, .7);
      }
      &:active {
        color: rgb(244, 106, 70);
        background-color:rgba(233, 236, 239, .7);
      }
    }

    &.cancel {
      @include btn;
      color: var(--white);
      border-color: rgba(255, 255, 255, 0);
      background-color: rgba(205, 32, 31, .85);

      &:hover {
        background-color: rgba(205, 32, 31, .75);
      }
      &:active {
        color: var(--white);
        background-color: rgba(205, 32, 31, .75);
      }
    }

    &.crop {
      @include btn;
      color: var(--white);
      border-color: rgba(255, 255, 255, 0);
      background-color: rgb(29, 216, 163);

      &:hover {
        background-color: rgba(29, 216, 163, .85);
      }
      &:active {
        color: var(--white);
        background-color: rgba(29, 216, 163, .85);
      }
    }
  }
}

</style>
