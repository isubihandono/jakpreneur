
<template>
  <div>
    <!-- /// -->

    <template>
      <b-row>
        <b-col lg="12">
          <b-card>
            <div class="d-flex align-items-center">
              <div class="mr-3 small">
                Filter Bulan :
              </div>
              <b-form-select
                v-model="filtersMonth"
                :options="filtersOptMonth"
                value-field="bulan"
                class="w-25"
                text-field="text"
              ></b-form-select>
            </div>
          </b-card>
        </b-col>

        <b-col cols="12" lg="12">
          <b-row class="dashb-statistik">
            <b-col cols="12" lg="4" md="6" class="stat stat--white">
              <b-card>
                <div class="stat-wrapper stat-wrapper--white">
                  <template>
                    <div class="d-flex flex-column align-items-start p-1">
                      <div class="label-left">
                        <div class="font-weight-500">
                          Total Peserta
                        </div>
                        <div class="small text-muted">
                          Click OTP
                        </div>
                      </div>
                      <div class="label-right text-left mt-3">
                        <h3 class="mb-0 jakpreneur-color">{{ dataCounting.all }}</h3>
                      </div>
                    </div>
                  </template>
                </div>
              </b-card>
            </b-col>
            <b-col cols="12" lg="4" md="6" class="stat stat--white">
              <b-card style="background-color: rgb(110, 6, 110); color: white;">
                <div class="stat-wrapper stat-wrapper--white">
                  <template>
                    <div class="d-flex flex-column align-items-start p-1">
                      <div class="label-left">
                        <div class="font-weight-500">
                          Registrasi
                        </div>
                        <div class="small text-muted">
                          Click OTP
                        </div>
                      </div>
                      <div class="label-right text-left mt-3">
                        <h3 class="mb-0 jakpreneur-color">{{ dataCounting.registrasi }}</h3>
                      </div>
                    </div>
                  </template>
                </div>
              </b-card>
            </b-col>
            <b-col cols="12" lg="4" md="6" class="stat stat--white">
              <b-card style="background-color: rgb(25, 2, 79); color: white;">
                <div class="stat-wrapper stat-wrapper--white">
                  <template>
                    <div class="d-flex flex-column align-items-start p-1">
                      <div class="label-left">
                        <div class="font-weight-500">
                          Reaktivasi
                        </div>
                        <div class="small text-muted">
                          Click OTP
                        </div>
                      </div>
                      <div class="label-right text-left mt-3">
                        <h3 class="mb-0 jakpreneur-color">{{ dataCounting.reaktivasi }}</h3>
                      </div>
                    </div>
                  </template>
                </div>
              </b-card>
            </b-col>
          </b-row>
        </b-col>
      </b-row>

    </template>
    <!-- /// -->

    <b-card>

      <template slot="header">
        <h3 class="card-title">Main OTP Whatsapp</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage User')">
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

      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="api.otp-click.search"
        :args-route="{bulan: filtersMonth}"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
      >

        <template slot="filtersmonth">
          <div>
            <b-form-group label="Filter" label-for="filter">
              <b-form-select
                v-model="filtersMonth"
                :options="filtersOptMonth"
                value-field="bulan"
                text-field="text"
              ></b-form-select>
            </b-form-group>
          </div>
        </template>

        <b-table
          ref="datatable"
          striped
          bordered
          show-empty
          responsive
          no-local-sorting
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nik" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="active" slot-scope="row">
            <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'
import moment from 'moment'

export default {

  name: 'MainOtpClickList',
  components: {
    Stat: () => import('@/backend/components/dashboard/parts/Stat.vue'),
    Loading: () => import('@/backend/components/Loading.vue'),
  },
  mixins: [table],
  data() {
    return {
      modelName: 'otp_click',
      resourceRoute: 'otp-click',
      dataCounting : [],
      filtersMonth : null,
      fields: [
      { key: 'nomor', label: '#' },
      {
        key: 'nik',
        label: 'NIK',
        class: 'text-center'
      },
      {
        key: 'ponsel',
        label: 'Ponsel',
        sortable: true
      },
      {
        key: 'type',
        label: 'Type',
        sortable: true
      },
      {
        key: 'created_at',
        label: 'Date Click',
        class: 'text-center',
        sortable: true
      },
      ],
      // filters_month : 'all',
      filtersOptMonth: [
      { bulan : 'all', text: "Semua"},
      { bulan : '01', text: "Januari"},
      { bulan : '02', text: "Februari" },
      { bulan : '03', text: "Maret" },
      { bulan : '04', text: "April" },
      { bulan : '05', text: "Mei" },
      { bulan : '06', text: "Juni" },
      { bulan : '07', text: "Juli" },
      { bulan : '08', text: "Agustus" },
      { bulan : '09', text: "September"},
      { bulan : '10', text: "Oktober" },
      { bulan : '11', text: "November" },
      { bulan : '12', text: "Desember" },
      ],
      args: {}
    }
  },
  watch: {
    filtersMonth: {
      handler(data){
        this.onFiltersMonth(data);
        this.fetchCountingOtp(true)
      }
    }
  },
  created() {
    this.fetchCountingOtp()
  },
  methods: {
    onFiltersMonth(data){
      this.filtersMonth = data
      this.onContextChanged()
    },
    async fetchCountingOtp() {
      let bulan = this.filtersMonth
      this.loading = true
      try {
          let { data } = await this.$http.get(
          this.$app.route(`api.otp-click.counting`, {bulan : bulan})
          )
          this.dataCounting = data.data
          this.loading = false
        } catch (error) {
            this.loading = false
            this.$app.error(error)
          }
        },

      }
    }
  </script>
