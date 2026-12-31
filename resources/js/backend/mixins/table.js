export default {
  data() {
    return {
      selected: [],
      selectAll: false,
      showedItems: [],
      context: {},
      stacked: false //display table in stack on mobile view
    }
  },
  mounted() {
    // this.$refs.datasource.getServerTime()
    let winsize = window.innerWidth
    if (winsize < 430) {
      this.stacked = true
    }
  },
  methods: {
    dataLoadProvider(ctx) {
      this.context.perPage = this.$refs.datasource.perPage
      this.context.currentPage = this.$refs.datasource.currentPage
      return this.$refs.datasource.loadData(ctx.sortBy, ctx.sortDesc)
    },
    onContextChanged() {
      this.selectAll = false
      this.selected = []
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
        .finally(() => {
          // this.onContextChanged()
          return this.$refs.datatable.refresh()
        })
        .catch(error => {
          this.$app.error(error)
        })
    },
    onActiveToggle2(id) {
      this.$http
        .post(
          this.$app.route(`admin.${this.resourceRoute}.active`, {
            [this.modelName]: id
          })
        )
        .finally(() => {
          // this.onContextChanged()
          return this.$refs.datatable.refresh()
        })
        .catch(error => {
          this.$app.error(error)
        })
    },
    checkedAll(e) {
      let vm = this
      if (e) {
        this.showedItems.forEach(item => {
          vm.selected.push(item.id)
        })
      } else {
        this.selected = []
      }
    },
    getRowNumber(index) {
      return index + 1 + (this.context.currentPage - 1) * this.context.perPage
    }
  }
}
