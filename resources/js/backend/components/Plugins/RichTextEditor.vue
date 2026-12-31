<template>

  <div ref="editorEl" v-html="value"></div>

</template>

<script>
export default {
  props: {
    value: {
      type: String,
      default: null
    },
    imageUpload: {
      type: Boolean,
      default: true
    }
  },
  data() {
    return {
      editor: null
    }
  },
  watch: {
    value(newValue) {
      if (this.editor && newValue !== this.editor.getData()) {
        this.editor.setData(newValue)
      }
    }
  },
  mounted() {
    this.createInstance()
  },
  beforeDestroy() {
    if (this.editor) {
      this.editor.destroy()
    }
  },
  methods: {
    async createInstance() {
      if (!this.editor) {
        var toolbarSetting = ['heading'
                              ,'bold'
                              ,'italic'
                              ,'link'
                              ,'bulletedList'
                              ,'numberedList'
                              ,'blockQuote'
                              ,'undo'
                              ,'redo'
                             ];

        if(this.imageUpload) {
          toolbarSetting.push('imageUpload');
        }

        try {
          this.editor = await window.ClassicEditor.create(this.$refs.editorEl, {
            toolbar: toolbarSetting,
            image: {
              toolbar: [
                'imageTextAlternative',
                '|',
                'imageStyle:alignLeft',
                'imageStyle:full',
                'imageStyle:alignRight'
              ],
              styles: ['full', 'alignLeft', 'alignRight']
            },
            ckfinder: {
              uploadUrl: this.$app.route('admin.images.upload')
            }
          })
        } catch (e) {
          throw e
        }

        if (this.editor) {
          this.editor.model.document.on('change', () => {
            this.$emit('input', this.editor.getData())
          })
        }
      }
    }
  }
}
</script>
