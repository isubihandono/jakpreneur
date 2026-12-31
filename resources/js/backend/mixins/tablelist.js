export default {
  data() {
    return {
      selected: [],
      selectAll: false,
      showedItems: [],
      context: {},
      stacked: false, //display table in stack on  view
    }
  },
  mounted() {
    let winsize = window.innerWidth
    if (winsize < 430) {
      this.stacked = true
    }
  },
  methods: {
    dataLoadProvider() {
      return this.$refs.datasource.refresh()
    },
    onContextChanged() {
      this.dataLoadProvider()
    },
    onDelete(id) {
      this.$refs.datasource.beforeDelete({ [this.modelName]: id })
    },
    // getRowNumber(index) {
    //   return index + 1 + ((this.context.currentPage-1) * this.context.perPage)
    // },
  }
}
