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
    dataLoadProvider(ctx) {
      this.context.perPage = this.$refs.datasource.perPage
      this.context.currentPage = this.$refs.datasource.currentPage
          return this.$refs.datasource.loadData(ctx.sortBy, ctx.sortDesc, ctx.perPage)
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
        .post(this.$app.route(`admin.${this.resourceRoute}.active`, { [this.modelName]: id }))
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
    checkedAllPesertaTahapanMundur(e) {
      let vm = this
      if (e) {
        this.showedItems.forEach(item => {
          vm.selected.push({ peserta_id: item.peserta_id, tahapan_id: item.pelatihan.tahapan.id, urutan: item.pelatihan.tahapan.urutan })
        })
      } else {
        this.selected = []
      }
    },
    checkedPelMundurAll(e) {
      let vm = this
      if (e) {
        this.showedItems.forEach(item => {
          vm.selected.push({ peserta_id: item.id, tgl_verifikasi: item.tgl_verifikasi, tgl_validasi: item.tgl_validasi })
        })
      } else {
        this.selected = []
      }
    },
    getRowNumber(index) {
      return index + 1 + ((this.context.currentPage-1) * this.context.perPage)
    }
  }
}
