<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title">Edit Penilaian Pendamping </h3>
            <b-row class="my-3">
              <b-col>
                <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <div>
                  <b-table
                    striped
                    hover
                    responsive
                    :items="penilaian"
                    :fields="fields"
                  >
                    <template slot="indikator" slot-scope="row">
                      <span>{{ row.item.indikator }}</span>
                    </template>
                    <template slot="kpi" slot-scope="row">
                      <span>{{ row.item.kpi }}</span>
                    </template>
                    <template slot="bobot" slot-scope="row">
                      <b-form-input class="col-md-6" v-model="row.item.bobot_kpi" :disabled="true"></b-form-input>
                    </template>
                    <template slot="target" slot-scope="row">
                      <b-form-input class="col-md-6" v-model="row.item.target_tahun" :disabled="true"></b-form-input>
                    </template>
                    <template slot="realisasi" slot-scope="row">
                      <b-form-input class="col-md-6" v-model="row.item.realisasi_perbulan"></b-form-input>
                    </template>
                  </b-table>
                  <b-row slot="footer">
                    <b-col md>
                      <b-button
                        :to="{name: 'kpi_pendamping_list'}"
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
                </div>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import _ from 'lodash'

export default {
  name: 'KpiPenilaianEdit',
  props: ['id'],
  data() {
    return{
      loading: false,

      penilaian: [],
      fields: [
        {
          key: 'indikator',
          label: 'Indikator',
          class: 'nowrap'
        },
        {
          key: 'kpi',
          label: 'KPI',
          class: 'nowrap'
        },
        {
          key: 'bobot',
          label: 'bobot_kpi',
          class: 'nowrap'
        },
        {
          key: 'target',
          label: 'Target',
          class: 'nowrap'
        },
        {
          key: 'realisasi',
          label: 'Realisasi',
          class: 'nowrap'
        },
      ],
      model: {
        penilaian_id: null,
        bobot_kpi: null,
        target_tahun: null,
        realisasi_perbulan: null
      }

    }
  },
  created(){
    this.fetchPenilaian()
  },
  methods: {
    async fetchPenilaian(){
      this.loading = true
      let { data } = await this.$http.get(
        this.$app.route('admin.kpi-penilaian.editPenilaianPendamping', {penilaian: this.id})
      )
      // console.log(data);
      this.penilaian = data
      this.loading = false
    },
    async onSubmit(){
      this.loading = true
      let router = this.$router
      // console.log(action);
      let action = this.$app.route('admin.kpi-penilaian.updatePenilaianPendamping', {
        'penilaian': this.id
      })

        let frm = new FormData()
        frm.append('_method', 'PATCH')
        let formData = this.$app.objectToFormData({penilaian:this.penilaian}, frm)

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
        } catch (error) {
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
