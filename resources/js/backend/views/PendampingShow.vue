<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row class="justify-content-center">
      <b-col lg="4" md="6" sm="12">
        <b-card v-if="model" :img-src="model.photo" img-top v-cloak>
          <h3 class="text-center">{{ model.nama }}</h3>
          <label class="custom-switch">
            <input type="checkbox" class="custom-switch-input" :checked="model.active" disabled />
            <span class="custom-switch-indicator"></span>
            <span class="custom-switch-description">{{ model.active ? 'Aktif' : 'Non Aktif' }}</span>
          </label>
        </b-card>
      </b-col>
      <b-col lg="8" md="6" sm="12">
        <b-card no-body>
          <b-tabs card content-class="my-0">
            <b-tab no-body title="Profile" active>
              <ProfilPendamping v-if="model" :model="model" v-cloak></ProfilPendamping>
            </b-tab>
            <b-tab no-body title="History">
              <history-pendamping :pendamping-id="model.slug_path"></history-pendamping>
            </b-tab>
          </b-tabs>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import ProfilPendamping from './parts/ProfilPendamping'
import HistoryPendamping from './parts/HistoryPendamping'

export default {
  name: 'PendampingShow',
  components: {
    ProfilPendamping,
    HistoryPendamping
  },
  props: {
    id: {
      type: String
    }
  },
  data() {
    return {
      loading: false,
      model: null
    }
  },
  async created() {
    this.loading = true
    let { data } = await this.$http.get(
      this.$app.route('admin.pendamping.show', { pendamping: this.id })
    )
    this.model = data
    this.loading = false
  }
}
</script>

<style lang="css">
.card-header {
  padding: 1.3rem 1.5rem;
  margin-bottom: 0;
  /* background-color: #f8f9fa; */
  /* border-bottom: 1px solid rgba(0, 40, 100, 0.12); */
}
</style>
