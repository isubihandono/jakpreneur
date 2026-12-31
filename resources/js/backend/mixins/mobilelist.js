export default {
  data() {
    return {
      selected: [],
      selectAll: false,
      showedItems: [],
      context: {},
      stacked: false, //display table in stack on mobile view
    }
  },
  mounted() {
    let winsize = window.innerWidth
    if (winsize < 430) {
      this.stacked = true
    }
  },
  methods: {
    dataLoadProviderMobile() {
      return this.$refs.datasourceMobile.refresh()
    },
    onContextMobileChanged() {
      this.dataLoadProviderMobile()
    },
    onDeleteMobile(id) {
      this.$refs.datasourceMobile.beforeDelete({ [this.modelName]: id })
    },
    // getRowNumber(index) {
    //   return index + 1 + ((this.context.currentPage-1) * this.context.perPage)
    // },
  }
}
