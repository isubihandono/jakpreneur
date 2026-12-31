<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <List></List>
    <!-- <Penyelenggara></Penyelenggara> -->
    <b-modal
      title="Event Indikator"
      size="xl"
      id="event-indikator"
      hide-footer
      no-close-on-backdrop
      no-close-on-esc
      no-enforce-focus
      centered
      v-model="eventIndikatorShow"
    >
      <EventIndikator :slug="slug"></EventIndikator>
    </b-modal>
  </div>
</template>

<script>
import moment from 'moment'
import List from '../pendamping/List'

export default {
  name: 'EventListForPendamping',
  components: {List},
  data() {
    return {
      loading: false,
      modelName: 'event',
      resourceRoute: 'event',
      eventIndikatorShow: false,
      slug: '',
    }
  },
  methods: {
    async modalEventIndikator(slug) {
      this.slug = slug
      this.eventIndikatorShow = true
    },
  }
}
</script>

<style scoped>
  .card .card {
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    -webkit-box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    margin: 0;
  }

  .card .card .card-body{
    padding: 0.75rem 0.75rem;
  }
  .b-radius {
    border-radius: 1rem;
  }
  .btn, .btn:hover {
    color: white !important;
  }
</style>
