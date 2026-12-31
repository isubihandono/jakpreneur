<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card v-if="items">
      <!-- <div v-for="(item, key) in items" :key="key">
        <h3 class="card-title">{{ item.indikator }}</h3>
      </div> -->
      <b-table
        striped
        bordered
        show-empty
        responsive
        no-local-sorting
        :fields="fields"
        :items="items"
        :empty-text="$t('labels.datatables.no_results')"
        :empty-filtered-text="$t('labels.datatables.no_matched_results')"
      >
        <template
          slot="actions"
          slot-scope="row"
        >
          <b-button
            v-if="row.item.can_edit"
            size="sm"
            variant="primary"
            :to="{name: 'kpi_pertanyaan_edit_detail', params: {id: row.item.slug_path}}"
            v-b-tooltip.hover
            :title="$t('buttons.edit')"
            class="mr-1"
          >
            <i class="fe fe-edit"></i>
          </b-button>
          <b-button
            v-if="row.item.can_delete"
            size="sm"
            variant="danger"
            v-b-tooltip.hover
            :title="$t('buttons.delete')"
            @click.stop="onDelete(row.item.slug_path)"
          >
            <i class="fe fe-trash"></i>
          </b-button>
        </template>
        <!-- <template slot="nomor" slot-scope="row">
          <span>{{ row.index + 1 }}</span>
        </template> -->
        <template slot="kpi" slot-scope="row" size="lg">
          <span> {{ row.value }} </span>
        </template>
        <template slot="bobot_kpi" slot-scope="row">
          <span>{{ row.item.bobot_kpi }}</span>
        </template>
        <template slot="target_tahun" slot-scope="row">
          <span>{{ row.item.target_tahun }}</span>
        </template>
        <template slot="created_at" slot-scope="row">{{ row.item.created_at | formatDate }}</template>
      </b-table>
    </b-card>
  </div>
</template>

<script>
// import table from '../../mixins/table'

export default {
  name: 'KpiShowPertanyaan',
  props: ['id'],
  // props: {
  //   id: {
  //     type: String
  //   }
  // },
  data() {
    return {
      loading: false,
      // items: null,
      items: null,

      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // {
        //   key: 'nomor',
        //   label: 'No.',
        //   class: 'text-center'
        // },
        {
          key: 'kpi',
          label: 'KPI',
          class: 'text-center'
        },
        {
          key: 'bobot_kpi',
          label: 'Bobot Kpi',
          class: 'text-center'
        },
        {
          key: 'target_tahun',
          label: 'Target Tahun',
          class: 'text-center'
        },
        {
          key: 'created_at',
          label: this.$t('labels.created_at'),
          class: 'text-center',

        }
      ]
    }
  },
  // actions: null,
  created() {
    this.fetchKpi()
  },
  methods: {
    async fetchKpi() {
    this.loading = true
    let { data } = await this.$http.get(
      this.$app.route('admin.kpi-pertanyaan.showPertanyaan', { indikator: this.id })
    )
    this.items = data
    this.loading = false
    },
    async onDelete(params, indikator = false) {
      let result = await window.swal({
        title: this.$t('labels.are_you_sure'),
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: this.$t('buttons.cancel'),
        confirmButtonColor: '#dd4b39',
        confirmButtonText: this.$t('buttons.delete')
      })

      if (result.value) {
        try {
          let { data } = await this.$http.delete(
            this.$app.route('admin.kpi-pertanyaan.destroyPertanyaan', params)
          )
          // if(!ktp_pasangan) {
          //   this.hasKTP = false
          //   this.imagePreview = '/images/placeholder-landscape.png'
          // }
          // else {
          //   this.hasKTPPasangan = false
          //   this.imagePreviewPasangan = '/images/placeholder-landscape.png'
          // }
          this.$app.noty[data.status](data.message)
        } catch (e) {
          this.$app.error(e)
        }
      }
    },

  }
}
</script>
