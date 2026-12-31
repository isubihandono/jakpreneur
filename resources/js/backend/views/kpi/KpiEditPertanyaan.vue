<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card v-if="item">
            <h3 class="card-title">Edit Pertanyaan</h3>
            <b-form-group
              label="KPI"
              label-for="kpi"
              horizontal
              :label-cols="3"
            >
              <b-form-input
                id="kpi"
                name="kpi"
                required
                v-model="item.kpi"
                :value="item.kpi"
              >
              </b-form-input>
            </b-form-group>
            <b-form-group
              label="Bobot KPI"
              label-for="bobot_kpi"
              horizontal
              :label-cols="3"
            >
              <b-form-input
                id="bobot_kpi"
                name="bobot_kpi"
                required
                v-model="item.bobot_kpi"
                :value="item.bobot_kpi"
              >
              </b-form-input>
            </b-form-group>

            <b-row slot="footer">
              <b-col md>
                <b-button
                  :to="{name: 'kpi_pertanyaan_list'}"
                  exact
                  variant="danger"
                  size="sm"
                >
                  {{ $t('buttons.back') }}
                </b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-right"
                  v-if="this.$app.user.can('Manage Kpi')"
                >
                  {{ 'Update' }}
                </b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
// import table from '../../mixins/table'

export default {
  name: 'KpiEditPertanyaan',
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

      item: {
        // id: null,
        kpi: null,
      },


    }
  },
  actions: null,
  created() {
    this.fetchKpi()
  },
  methods: {
    async fetchKpi() {
      this.loading = true
      let { data } = await this.$http.get(
        this.$app.route('admin.kpi-pertanyaan.editPertanyaan', { indikator: this.id })
      )
      this.item = data
      this.loading = false
    },
    async onSubmit() {
      this.loading = true
      let router = this.$router
      let action = this.$app.route('admin.kpi-pertanyaan.updatePertanyaan', {
            'indikator': this.id

          })
      let frm = new FormData()

        frm.append('_method', 'PATCH')  //ini perlu diset diawal untuk mengantisipasi data yang banyak

      let formData = this.$app.objectToFormData(this.item, frm)

      try {
        // console.log({action: this.modelName});
        let { data } = await this.$http.post(action, formData)
        // console.log(data);
        this.pending = false

        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
        }
      } catch (e) {
        this.pending = false

        if (!e.response) {
          this.$app.error(e)
          return
        }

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

        let { data } = e.response
        if (typeof data.message !== 'undefined') {
          this.$app.error(data.message)
        }
      }
    }
  }
}
</script>
