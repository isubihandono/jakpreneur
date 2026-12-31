<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Event Pendamping</h3>
        <div class="card-options">
          <b-button
            v-if="this.$app.user.is_admin_skpd"
            :to="{name: 'event_create'}"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Event"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button>
          <b-button
            size="sm"
            variant="success"
            class="btn-pill"
            v-b-tooltip.hover
            title="Refresh Data"
            @click.stop="onContextChanged"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
      </template>
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.event.search_event"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="false"
        :selected.sync="selected"
      >
        <b-table
          ref="datatable"
          striped
          bordered
          show-empty
          responsive
          no-local-sorting
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="ref_events.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="kuota" slot-scope="row">
            {{ row.item.stakeholders.length ? row.item.stakeholders[0].kuota : 0 }}
          </template>
          <template slot="jumlah_peserta_terinput" slot-scope="row">
            {{ row.item.stakeholders.length ? row.item.stakeholders[0].jumlah_peserta_terinput : 0 }}
          </template>
          <template slot="nama_penyelenggara" slot-scope="row">
            {{ row.item.penyelenggara_detail ? row.item.penyelenggara_detail.nama : row.item.nama_penyelenggara }}
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="($app.user.is_pendamping && row.item.stakeholders.length) || row.item.is_pendamping_event"
              size="sm"
              variant="info"
              :to="{name: 'event_peserta_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Peserta Event"
              class="mr-1"
            >
              <i class="fe fe-user-plus"></i>
            </b-button>
            <b-button
              v-if="$app.user.is_pendamping && row.item.is_pendamping_event"
              size="sm"
              variant="primary"
              @click.stop="modalEventIndikator(row.item.slug_path)"
              v-b-tooltip.hover
              title="Event Indikator"
              class="mr-1"
            >
              <i class="fe fe-box"></i>
            </b-button>
            <!-- <b-button
              v-if="row.item.is_confirmed == 0 && $app.user.is_pendamping && !row.item.is_pendamping_event"
              size="sm"
              variant="danger"
              @click="onConfirm(row.item.slug_path)"
              v-b-tooltip.hover
              title="Konfirmasi"
              class="mr-1"
            >
              <i class="fe fe-send"></i>
            </b-button> -->
            <b-button
              v-if="$app.user.is_pendamping && row.item.is_pendamping_event"
              size="sm"
              variant="warning"
              :to="{name: 'event_peserta_list_indikator', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Peserta Indikator"
              class="mr-1"
            >
              <i class="fe fe-users"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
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
import table from '../../../mixins/table'
import moment from 'moment'
import EventIndikator from '../EventIndikator'

export default {
  name: 'EventListForPendamping',
  components: {EventIndikator},
  filters: {
    uppercase: function (value) {
      if (!value) return ''
      value = value.toString()
      return value.toUpperCase()
    }
  },
  mixins: [table],
  data() {
    return {
      loading: false,
      modelName: 'event',
      resourceRoute: 'event',
      eventIndikatorShow: false,
      slug: '',
      fields: [
        { key: 'nomor', label: '#' },
        {
          key: 'nama_event',
          label: 'Nama Event',
          sortable: true
        },
        {
          key: 'nama_penyelenggara',
          label: 'Penyelenggara',
          sortable: true
        },
        {
          key: 'kuota',
          label: 'Kuota',
          sortable: false
        },
        {
          key: 'jumlah_peserta_terinput',
          label: 'Jumlah Peserta Terinput',
          sortable: false
        },
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
      ],
      actions: null
    }
  },
  methods: {
    async onConfirm(slug) {
      let result = await window.swal({
        title: 'Konfirmasi input peserta!',
        text: 'Anda tidak bisa mengubah peserta setelah melakukan konfirmasi',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dd4b39',
        confirmButtonText: 'Konfirmasi'
      })

      if (result.value) {
        let router = this.$router
        let action = this.$app.route('admin.event-stakeholder.confirm')

        try {
          let { data } = await this.$http.post(action, {slug: slug})

          this.$app.noty[data.status](data.message)
          if(data.status == 'success') return this.$refs.datatable.refresh()
        } catch (e) {
          // Validation errors
          if (e.response.status === 422) {
            this.validation = e.response.data
            return
          }

          // session expire errors
          if (e.response.status === 419) {
            this.$app.error('auth session has expire, refreshing the page...')
            window.location.href = '/login'
            return
          }

          this.$app.error(e)
        }
      }
    },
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
