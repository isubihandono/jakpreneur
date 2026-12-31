<template>
  <div>
    <form @submi.prevent="onSubmit">
      <b-row v-if="pendamping">
        <b-col xl="12">
          <form @submit.prevent="onSubmit">
            <b-card>
              <h3 class="card-title" slot="header">{{ pendamping.nama }} ({{ pendamping.idphl }}) </h3>
              <b-row class="my-3">
                <b-col>
                  <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                  <div>
                    <!-- <b-card horizontal="md" v-for="(item, key) in pertanyaan" :key="key">
                      <h5 class="card-title" :key="key">
                      {{ item.kpi_pertanyaan[0].indikator }} </h5>
                      <b-form-group
                        :label="item.kpi"
                        label-for="target"
                        horizontal
                        :label-cols="2"
                      >
                        <b-form-input
                          id="target"
                          name="target"
                          required
                          :placeholder="$target"
                          v-model="model.target"
                        ></b-form-input>
                      </b-form-group>
                    </b-card> -->

                    <b-table
                      striped
                      hover
                      responsive
                      :items="pertanyaan"
                      :fields="fields"
                    >

                      <template slot="indikator" slot-scope="row">
                        <!-- <span v-text="row.item.kpi"></span> -->
                        <!-- <template v-for="(detail, key) in row.item.kpi_pertanyaan">
                          <div sm :key="key">
                          </div>
                        </template> -->
                        <span>{{ row.item.indikator }}</span>
                      </template>
                      <template slot="kpi" slot-scope="row">
                        <span v-text="row.item.kpi"></span>
                      </template>
                      <template slot="bobot_kpi" slot-scope="row">
                        <b-form-input class="col-md-6" v-model="row.item.bobot_kpi" :disabled="true"></b-form-input>
                      </template>
                      <template slot="target" slot-scope="row">
                        <!-- {{row.index+1}} -->
                        <b-form-input class="col-md-6" v-model="row.item.target_tahun" :disabled="true" placeholder="Target"></b-form-input>
                      </template>

                      <template slot="realisasi" slot-scope="row">
                        <b-form-input class="col-md-6" v-model="row.item.realisasi_perbulan" :disabled="row.item.realisasi_active == 0" placeholder="Realisasi"></b-form-input>
                        <!-- <div v-if="row.item.realisasi_perbulan == null">
                        </div>
                        <div v-else>
                          <b-form-input class="col-md-6" v-model="row.item.realisasi_perbulan" :disabled="true "></b-form-input>
                        </div> -->
                        <!-- <b-form-input v-mask="'###'" class="col-md-6" v-model="row.item.realisasi_perbulan"></b-form-input> -->
                      </template>
                    </b-table>
                  </div>
                </b-col>
              </b-row>
              <b-row slot="footer">
                <b-col md>
                  <b-button
                    @click.stop="$router.go(-1)"
                    exact
                    class="float-right"
                    variant="danger"
                    size="sm"
                  >{{ $t('buttons.back') }}
                  </b-button>
                </b-col>
                <b-col md>
                  <b-button
                    type="submit"
                    variant="success"
                    size="sm"
                    class="float-left"
                    :disabled="loading"
                  >Simpan</b-button>
                </b-col>
              </b-row>
            </b-card>
          </form>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import _ from 'lodash'

export default {
  name: 'KpiPenilaian',
  props: ['id'],
    data() {
    return {
      loading: false,
      pendamping: null,
      pertanyaan: [],
      fields: [
                {
                  key: 'indikator',
                  label: 'Indikator',
                  class: 'nowrap'
                },
                {
                  key: 'kpi',
                  label: 'KPI',
                  class: 'nowrap',
                },
                {
                  key: 'bobot_kpi',
                  label: 'Bobot KPI',
                  class: 'justify-content-center'

                },
                {
                  key: 'target',
                  label: 'target',
                  class: 'justify-content-center'
                },
                {
                  key: 'realisasi',
                  label: 'realisasi',
                  class: 'justify-content-center'
                },
                // {
                //   key: 'actions',
                //   label: 'Actions',
                // }it Penil
              ],
      // model: [],
      model: {
        id: null,
        pendamping_id: null,
        created_by: null,

        kpi_id: null,
        ref_kpi_pertanyaan_det_id: null,
        realisasi_perbulan: null,

      }

      }


    },
  created() {
    this.fetchPendamping(),
    this.fetchKpiPertanyaan()
    // this.onSubmit()
  },
  methods: {
    async fetchPendamping() {
      this.loading = true
      let { data } = await this.$http.get(
        this.$app.route('admin.kpi-penilaian.index', { pendamping: this.id })
      )
      this.pendamping = data
      this.loading = false
    },
    async fetchKpiPertanyaan() {
      this.loading = true
      let { data } = await this.$http.get(
        this.$app.route('admin.kpi-pendamping.showPertanyaan', { pendamping: this.id })
      )
      this.pertanyaan = data
      this.loading = false
    },
    async onSubmit() {
      // this.loading = true
      let router = this.$router
      let action = this.$app.route(`admin.kpi-penilaian.store`)
      // console.log(this.pertanyaan);
      let params = {
        pendamping: {
          id: this.pendamping.id,
          idphl: this.pendamping.idphl
        },
        pertanyaan: this.pertanyaan
      }
      // return false
      try {
        let { data } = await this.$http.post(action, params)
        // console.log(data);
        this.loading = false

        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
        }
      } catch (e) {
        this.loading = false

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
