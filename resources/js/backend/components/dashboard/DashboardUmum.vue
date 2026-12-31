<template>
  <div>
    <b-row>
      <b-col xl="6">
        <b-row v-if="this.$app.user.can('Manage Content')">
          <b-col sm>
            <b-card bg-variant="danger" text-variant="white">
              <h4 class="mb-0">{{ this.$store.state.counters.newPostsCount }}</h4>
              <p>{{ $t('labels.backend.dashboard.new_posts') }}</p>
            </b-card>
          </b-col>
          <b-col sm>
            <b-card bg-variant="warning" text-variant="white">
              <h4 class="mb-0">{{ this.$store.state.counters.pendingPostsCount }}</h4>
              <p>{{ $t('labels.backend.dashboard.pending_posts') }}</p>
            </b-card>
          </b-col>
          <b-col sm>
            <b-card bg-variant="success" text-variant="white">
              <h4 class="mb-0">{{ this.$store.state.counters.publishedPostsCount }}</h4>
              <p>{{ $t('labels.backend.dashboard.published_posts') }}</p>
            </b-card>
          </b-col>
        </b-row>
        <b-row>
          <b-col sm v-if="this.$app.user.can('Manage User')">
            <b-card bg-variant="primary" text-variant="white">
              <h4 class="mb-0">{{ this.$store.state.counters.activeUsersCount }}</h4>
              <p>{{ $t('labels.backend.dashboard.active_users') }}</p>
            </b-card>
          </b-col>
        </b-row>
      </b-col>

      <b-col xl="6" v-if="this.$app.user.can('Manage Content')">
        <b-card>
          <h3 class="card-title" slot="header">{{ $t('labels.backend.dashboard.last_posts') }}</h3>
          <b-table striped bordered hover show-empty responsive :stacked="stacked" :fields="post_fields" :items="posts"
                   :empty-text="$t('labels.no_results')"
          >
            <template slot="title" slot-scope="row">
              <router-link :to="`/posts/${row.item.id}/edit`">
                {{ row.value }}
              </router-link>
            </template>
            <template slot="status" slot-scope="row">
              <b-badge :variant="row.item.state">{{ $t(row.item.status_label) }}</b-badge>
            </template>
            <template slot="pinned" slot-scope="row">
              <b-badge :variant="row.value ? 'success' : 'danger'">{{ row.value ? $t('labels.yes') : $t('labels.no') }}
              </b-badge>
            </template>
          </b-table>
          <b-button to="/posts" variant="primary" class="float-right">
            {{ $t('labels.backend.dashboard.all_posts') }}
          </b-button>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'DashboardUmum'
}
</script>
