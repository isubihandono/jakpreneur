<template>
  <b-card>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div class="dashboard-components">
      <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm dashb-icon--purple align-self-center">
          <fa-icon icon="at"></fa-icon>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="title">Email Ganda</div>
        </div>
        <div class="ml-auto">
          <span v-b-tooltip.hover title="Klik pada email untuk melihat detailnya">
            <i class="fe fe-help-circle"></i>
          </span>
        </div>
      </div>
      <div class="dashboard-content">
        <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
        <vue-perfect-scrollbar class="scroll-area" :settings="psSettings" @ps-scroll-y="scrollHandle">
          <template v-for="(data, key) in seriesDuplicateMail">
            <div class="d-flex data-group align-items-center" :key="key">
              <div class="flex-grow-1 can-detail" @click="clickDetail(data)">
                <i class="fe fe-copy"></i>
                {{ data.label }}</div>
              <div class="total">{{ data.jumlah }}</div>
            </div>
          </template>
        </vue-perfect-scrollbar>
      </div>
    </div>
  </b-card>
</template>

<script>
import VuePerfectScrollbar from 'vue-perfect-scrollbar'

export default {
  name: 'EmailGanda',
  components: {
    VuePerfectScrollbar
  },
  data() {
    return {
      loading: false,
      seriesDuplicateMail: [],
      psSettings: {
        maxScrollbarLength: 200,
        minScrollbarLength: 40,
        suppressScrollX: true,
        wheelPropagation: false,
        interceptRailY: (styles) => ({ ...styles, height: 0 })
      },
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.duplicate_email')
      ).then(data => {
        this.seriesDuplicateMail = data.data
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    clickDetail(data) {
      this.$emit('showDetail', {type: 'email', data:data.label})
    },
    scrollHandle (evt) {
    },
  }
}
</script>

<style>
.scroll-area {
  position: relative;
  height: calc(63vh - 55px);
  margin: auto;
}
</style>
