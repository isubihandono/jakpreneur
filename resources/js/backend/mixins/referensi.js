export default {
  data() {
    return {
      validation: {},
      pending: false,
    }
  },
  computed: {
    isNew() {
      return this.model.id === null
    }
  },
  methods: {
    dataLoadProvider(ctx) {
      return this.$refs.datasource.loadData(ctx.sortBy, ctx.sortDesc)
    },
    onContextChanged() {
      return this.$refs.datatable.refresh()
    },
    onDelete(id) {
      this.$refs.datasource.deleteRow({ [this.modelName]: id })
    },
    onActiveToggle(id) {
      this.$http
        .post(
          this.$app.route(`admin.${this.resourceRoute}.active`, {
            [this.modelName]: id
          })
        )
        .catch(error => {
          this.$app.error(error)
        })
    },
    async onSubmit() {
      this.pending = true
      let router = this.$router
      let action = this.isNew
        ? this.$app.route(`admin.${this.resourceRoute}.store`)
        : this.$app.route(`admin.${this.resourceRoute}.update`, {
            [this.modelName]: this.model.slug_path
          })

      let formData = this.$app.objectToFormData(this.model)

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false

        this.$app.noty[data.status](data.message)
        this.clearInput()
        this.onContextChanged()
      } catch (e) {
        this.pending = false

        // Validation errors
        if (e.response.status === 422) {
          this.validation = e.response.data
          return
        }

        this.$app.error(e)
      }
    },
    onEdit(item) {
      this.model = Object.assign({},item)
    },
    clearInput() {
      let vm = this
      Object.keys(this.model).forEach(function(key, index) {
        vm.model[key] = null
      })
    },
    cancelEdit() {
      this.clearInput()
    }
  }
}
