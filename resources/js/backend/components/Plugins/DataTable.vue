<template>
  <div>
    <b-row v-if="filterDate" class="mb-4">
      <b-col md="12">
        <div class="text-uppercase text-center">
          <h4>filter data</h4>
        </div>
        <b-form inline @submit.prevent>
          <b-col md="2">
          </b-col>
          <b-col md="6">
            <b-form-group label="Dari" label-for="start_date" :label-cols="3" class="mb-2">
              <b-input-group>
                <p-datetimepicker
                  id="start_date"
                  name="start_date"
                  :config="configDate"
                  v-model="model.start_date"
                ></p-datetimepicker>
                <b-input-group-append>
                  <b-input-group-text data-toggle>
                    <i class="fe fe-calendar"></i>
                  </b-input-group-text>
                  <b-input-group-text data-clear>
                    <i class="fe fe-x-circle"></i>
                  </b-input-group-text>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
            <b-form-group label="Sampai" label-for="end_date" :label-cols="3">
              <b-input-group>
                <p-datetimepicker
                  id="end_date"
                  name="end_date"
                  :config="configDate"
                  v-model="model.end_date"
                ></p-datetimepicker>
                <b-input-group-append>
                  <b-input-group-text data-toggle>
                    <i class="fe fe-calendar"></i>
                  </b-input-group-text>
                  <b-input-group-text data-clear>
                    <i class="fe fe-x-circle"></i>
                  </b-input-group-text>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
          </b-col>
          <b-col md="4">
            <b-button
              type="submit"
              variant="success"
              size="md"
              @click="onContextChanged"
            >
              <i class="fe fe-search"></i>
              Cari Data
            </b-button>
          </b-col>

        </b-form>
      </b-col>
    </b-row>
    <b-row>
      <b-col md="3" class="mb-1">
        <b-form-group
          v-if="filtersprofil"
          label="Input Profil Usaha"
          label-for="filter"
        >
          <ve-loading :active="loadingData" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-form-select
            v-model="filterProfilUsaha"
            :options="filtersOptProfilUsaha"
            value-field="profil_usaha"
            :disabled="loadingData"
            text-field="text"
          ></b-form-select>
        </b-form-group>
      </b-col>
      <b-col md="3" class="mb-1">
        <b-form-group
          v-if="filtersskpd"
          label="Filter SKPD"
          label-for="filter_skpd"
        >
          <ve-loading :active="loadingData" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-form-select
            v-model="filterSkpd"
            :options="filtersOptSkpd"
            value-field="skpd"
            :disabled="loadingData"
            text-field="text"
          ></b-form-select>
        </b-form-group>

        <!-- filter kecamatan jika user sudin -->
        <!-- <span v-if="this.$app.user.is_super_admin == false">  this.$app.user.profil.skpd.is_ukpd == 1 -->
        <b-form-group
          v-if="filterskecamatan"
          label="Filter Kecamatan"
          label-for="filter_kecamatan"
        >
          <ve-loading :active="loadingData" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-form-select
            v-model="filterKecamatan"
            :options="filtersOptKecamatan"
            value-field="kecamatan"
            :disabled="loadingData"
            text-field="text"
          ></b-form-select>
        </b-form-group>
        <!-- </span> -->

        <!-- filter sudin jika user dinas -->
        <b-form-group
          v-if="filterssudin"
          label="Filter SUDIN"
          label-for="filter_sudin"
        >
          <ve-loading :active="loadingData" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-form-select
            v-model="filterSudin"
            :options="filtersOptSudin"
            value-field="sudin"
            :disabled="loadingData"
            text-field="text"
          ></b-form-select>
        </b-form-group>

        <!-- filter punya usaha -->
        <b-form-group
          v-if="filtersusaha"
          label="Punya Usaha"
          label-for="punya_usaha"
        >
          <ve-loading :active="loadingData" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-form-select
            v-model="filterPunyaUsaha"
            :options="filtersOptPunyaUsaha"
            value-field="usaha"
            :disabled="loadingData"
            text-field="text"
          ></b-form-select>
        </b-form-group>
      </b-col>
      <b-col md="3" class="mb-1">
      </b-col>
      <b-col md="3" class="mb-1">
        <b-form-group
          v-if="filters"
          label="Filter Tahun"
          label-for="filter_tahun"
        >
          <ve-loading :active="loadingData" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-form-select
            v-model="filterYear"
            :options="filtersOpt"
            value-field="tahun"
            @change="onContextChanged"
            :disabled="loadingData"
            text-field="text"
          ></b-form-select>
        </b-form-group>

        <!-- <b-form inline v-if="filterDate" class="d-flex justify-content-end" @submit.prevent>
          <p-datetimepicker
            id="start_date"
            name="start_date"
            :config="configDate"
            v-model="start_date"
          ></p-datetimepicker>
        </b-form>
        <b-form inline v-if="filterDate" class="d-flex justify-content-end" @submit.prevent>
          <label class="mr-2">To </label>
          <p-datetimepicker
            id="end_date"
            name="end_date"
            :config="configDate"
            v-model="end_date"
            @input="debounceInputEndDate"
          ></p-datetimepicker>
        </b-form> -->

        <!-- <div v-if="filterDate" class="d-flex justify-content-end">
          <b-button @click="filterTanggal()" class="text-uppercase shadow" pill variant="success">
            <i class="fe fe-search"></i>
            filter peserta
          </b-button>
        </div> -->
      </b-col>
      <b-col md="4" class="mb-3">
        <b-form inline v-if="lengthChange && paging">
          <label class="mr-2">Tampilkan</label>
          <b-form-select
            :options="pageOptions"
            v-model="perPage"
            class="mr-2"
            @input="onContextChanged"
          ></b-form-select>
          <label>data perhalaman</label>
        </b-form>
      </b-col>
      <b-col md="4" class="mb-3 text-center">
        <label
          class="mt-5"
          v-if="infos"
        >{{ infoLabel }}</label>
      </b-col>
      <b-col md="4" class="mb-3">
        <b-form inline v-if="search" class="d-flex justify-content-end" @submit.prevent>
          <label class="mr-2">{{ $t('labels.datatables.search') }}</label>
          <b-form-input v-model="searchQuery" @input="debounceInput"></b-form-input>
        </b-form>
      </b-col>
    </b-row>
    <b-row>
      <b-col>
        <ve-loading :active="loadingData" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
        <slot></slot>
      </b-col>
    </b-row>
    <b-row class="mt-4">
      <b-col md="4">
        <form class="form-inline" @submit.prevent="onBulkAction" v-if="actions">
          <div class="form-group">
            <b-form-select :options="actions" v-model="action" class="mr-1"></b-form-select>
            <b-button
              type="submit"
              variant="danger"
              class="shadow text-uppercase"
              style="z-index: 1;"
            >{{ $t('labels.execute') }}</b-button>
          </div>
        </form>
      </b-col>
      <b-col md="4">
        <b-pagination
          :total-rows="totalRows"
          :per-page="perPage"
          v-model="currentPage"
          v-if="paging && totalRows > perPage"
          class="justify-content-center"
          @input="onContextChanged"
        ></b-pagination>
      </b-col>
      <b-col md="4">
        <div v-if="exportData && !this.$app.user.is_admin_pasar_jaya" class="d-flex justify-content-end">
          <b-button @click.prevent="onExportData" class="text-uppercase shadow" pill>
            <i class="fe fe-download"></i>
            {{ $t('labels.export') }}
          </b-button>
        </div>
        <div v-if="exportData && this.$app.user.is_admin_pasar_jaya" class="d-flex justify-content-end">
          <b-button @click="filterTanggal()" class="text-uppercase shadow" pill>
            <i class="fe fe-download"></i>
            {{ $t('labels.export') }}
          </b-button>
        </div>
      </b-col>
    </b-row>

    <!-- modal Filter tanggal -->
    <!-- <b-modal size="md" id="form-filter-tanggal" hide-footer v-model="modalPopup">
      <template slot="modal-title">Filter Tanggal</template>
      <b-card class="shadow-none">
        <b-form @submit.prevent>
          <b-form-group label="Dari" label-for="start_date" :label-cols="3">
            <b-input-group>
              <p-datetimepicker
                id="start_date"
                name="start_date"
                :config="configDate"
                v-model="model.start_date"
                class="col-6"
              ></p-datetimepicker>
              <b-input-group-append>
                <b-input-group-text data-toggle>
                  <i class="fe fe-calendar"></i>
                </b-input-group-text>
                <b-input-group-text data-clear>
                  <i class="fe fe-x-circle"></i>
                </b-input-group-text>
              </b-input-group-append>
            </b-input-group>
          </b-form-group>
          <b-form-group label="Sampai" label-for="end_date" :label-cols="3">
            <b-input-group>
              <p-datetimepicker
                id="end_date"
                name="end_date"
                :config="configDate"
                v-model="model.end_date"
                class="col-6"
              ></p-datetimepicker>
              <b-input-group-append>
                <b-input-group-text data-toggle>
                  <i class="fe fe-calendar"></i>
                </b-input-group-text>
                <b-input-group-text data-clear>
                  <i class="fe fe-x-circle"></i>
                </b-input-group-text>
              </b-input-group-append>
            </b-input-group>
          </b-form-group>
          <b-button
            type="submit"
            variant="success"
            size="md"
            class="mt-2 float-right"
            @click="onContextChanged"
          >
            <i class="fe fe-search"></i>
            Cari Data
          </b-button>
        </b-form>
      </b-card>
    </b-modal> -->
  </div>
</template>

<script>
import _ from 'lodash'
import moment from 'moment'

export default {
  props: {
    lengthChange: {
      type: Boolean,
      default: true
    },
    paging: {
      type: Boolean,
      default: true
    },
    infos: {
      type: Boolean,
      default: true
    },
    search: {
      type: Boolean,
      default: true
    },
    exportData: {
      type: Boolean,
      default: true
    },
    searchRoute: {
      type: String,
      default: null
    },
    deleteRoute: {
      type: String,
      default: null
    },
    actionRoute: {
      type: [String, Object],
      default: null
    },
    filterRoute: {
      type: [String, Object],
      default: null
    },
    filterRouteSudin: {
      type: [String, Object],
      default: null
    },
    argsRoute: {
      type: Object,
      default: () => {}
    },
    actions: {
      type: Object,
      default: () => {}
    },
    selected: {
      type: Array,
      default: () => []
    },
    filters: {
      type: Boolean,
      default: false
    },
    filtersprofil: {
      type: Boolean,
      default: false
    },
    filtersusaha: {
      type: Boolean,
      default: false
    },
    filtersskpd: {
      type: Boolean,
      default: false
    },
    filterskecamatan: {
      type: Boolean,
      default: false
    },
    filterssudin: {
      type: Boolean,
      default: false
    },
    filterDate: {
      type: Boolean,
      default: false
    },
  },
  data() {
    return {
      loadingData: false,
      currentPage: 1,
      perPage: 15,
      totalRows: 0,
      pageOptions: [5, 15, 25, 50, 100, 500, 1000],
      searchQuery: null,
      // start_date: null,
      // end_date: null,
      filtersOpt: {},
      // filtersOptProfilUsaha: [
      //   { value: "YA", text: "SUDAH" },
      //   { value: "BELUM", text: "BELUM" },
      //   { value: "Semua", text: "Semua" }
      // ],
      filtersOptProfilUsaha:{},
      filtersOptPunyaUsaha:{},
      filtersOptSkpd: {},
      filtersOptKecamatan: {},
      filtersOptSudin: {},
      action: null,
      filterYear:null,
      filterProfilUsaha:null,
      filterPunyaUsaha:null,
      filterSkpd:null,
      filterKecamatan:null,
      filterSudin:null,
      modalPopup: false,
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
      },
      model: {
        start_date: null,
        end_date: null,
      },

    }
  },
  computed: {
    infoLabel: function() {
      if (this.paging) {
        // return this.$t('labels.datatables.infos', { offset_start: this.perPage * (this.currentPage - 1) + 1, offset_end: this.perPage * this.currentPage, total: this.totalRows })
        return  "menampilkan " + this.perPage * (this.currentPage - 1) + 1 + " s/d "+ this.perPage * this.currentPage + " dari "+this.totalRows+" data"
      }
      // return this.$t('labels.datatables.infos', { offset_start: 1, offset_end: this.totalRows, total: this.totalRows })
      return "menampilkan "+this.totalRows+" data";
    },
  },
  watch: {
    actions: {
      handler() {
        if (this.actions) {
          this.action = Object.keys(this.actions)[0]
        }
      },
      immediate: true
    },
    filterProfilUsaha: {
      handler(data){
        this.onFilterProfilUsaha(data);
      }
    },
    filterPunyaUsaha: {
      handler(data){
        this.onFilterPunyaUsaha(data);
      }
    },
    filterSkpd: {
      handler(data){
        this.onFilterSkpd(data);
      }
    },
    filterKecamatan: {
      handler(data){
        this.onFilterKecamatan(data);
      }
    },
    filterSudin: {
      handler(data){
        this.onFilterSudin(data);
      }
    }
  },
  created(){
    if(this.filtersprofil) {
      this.getProfilStatus()
    }
    if(this.filtersskpd) {
      this.getSkpd()
    }
    // if(this.$app.user.is_super_admin == false && this.$app.user.profil.skpd.is_ukpd == 1) {
    if(this.filterskecamatan) {
      this.getKecamatan()
    }
    if(this.filterssudin) {
      this.getSudin()
    }
    if(this.filtersusaha) {
      this.getPunyaUsaha()
    }
  },
  methods: {
    filterTanggal() {
      this.modalPopup = true
    },
    debounceInput: _.debounce(function() {
      this.onContextChanged()
    }, 600),
    // debounceInputStartDate: _.debounce(function() {
    //   this.onContextChanged()
    // }, 600),
    // debounceInputEndDate: _.debounce(function() {
    //   this.onContextChanged()
    // }, 600),
    onContextChanged() {
      this.$emit('context-changed')
    },
    async loadData(sortBy, sortDesc) {
      if(this.filters && _.isEmpty(this.filtersOpt)) {
        await this.getServerTime()
        await this.getYear()
      }
      if(this.$app.user) {
        if (this.$app.user.is_admin_bank_dki && (this.model.start_date && this.model.end_date) != null ) {
          this.modalPopup = false
        }
      }
      try {
        this.loadingData = true
        let routing = _.isEmpty(this.argsRoute)
          ? this.$app.route(this.searchRoute)
          : this.$app.route(this.searchRoute, this.argsRoute)
        let { data } = await this.$http.get(routing, {
          params: {
            paging: this.paging,
            page: this.currentPage,
            perPage: this.perPage,
            column: sortBy,
            direction: sortDesc ? 'desc' : 'asc',
            search: this.searchQuery,
            year: this.filterYear,
            profil_usaha: this.filterProfilUsaha,
            skpd: this.filterSkpd,
            kec: this.filterKecamatan,
            sudin: this.filterSudin,
            usaha: this.filterPunyaUsaha,
            startDate: this.model.start_date,
            endDate: this.model.end_date,
          }
        })

        this.totalRows = data.total
        this.loadingData = false

        return data.data
      } catch (e) {
        this.$app.error(e)
        this.loadingData = false
        return []
      }

      // if (!this.$app.user.is_admin_bank_dki) {
      //   try {
      //     this.loadingData = true
      //     let routing = _.isEmpty(this.argsRoute)
      //       ? this.$app.route(this.searchRoute)
      //       : this.$app.route(this.searchRoute, this.argsRoute)
      //     let { data } = await this.$http.get(routing, {
      //       params: {
      //         paging: this.paging,
      //         page: this.currentPage,
      //         perPage: this.perPage,
      //         column: sortBy,
      //         direction: sortDesc ? 'desc' : 'asc',
      //         search: this.searchQuery,
      //         year: this.filterYear,
      //         profil_usaha: this.filterProfilUsaha,
      //         skpd: this.filterSkpd,
      //         kec: this.filterKecamatan,
      //         sudin: this.filterSudin,
      //         usaha: this.filterPunyaUsaha,
      //         startDate: this.start_date,
      //         endDate: this.end_date,
      //       }
      //     })

      //     this.totalRows = data.total
      //     this.loadingData = false
      //     return data.data
      //   } catch (e) {
      //     this.$app.error(e)
      //     this.loadingData = false
      //     return []
      //   }
      // }

    },
    onExportData() {
      window.location = this.$app.route(this.searchRoute, {
        search: this.searchQuery,
        year: this.filterYear,
        profil_usaha: this.filterProfilUsaha,
        skpd: this.filterSkpd,
        kec: this.filterKecamatan,
        sudin: this.filterSudin,
        usaha: this.filterPunyaUsaha,
        startDate: this.model.start_date,
        endDate: this.model.end_date,
        exportData: true,
        ...this.argsRoute
      })
    },
    onSubmitFilter() {
      window.location = this.$app.route(this.searchRoute, {
        search: this.searchQuery,
        start_date: this.model.start_date,
        end_date: this.model.end_date,
        exportData: true,
        ...this.argsRoute
      })
      this.modalPopup = false
    },
    async deleteRow(params) {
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
            this.$app.route(this.deleteRoute, params)
          )
          if (data.status == 'success') this.onContextChanged()
          this.$app.noty[data.status](data.message)
        } catch (e) {
          this.$app.error(e)
        }
      }
    },
    async onBulkAction() {
      if (this.selected.length == 0) return
      let result = await window.swal({
        title: this.$t('labels.are_you_sure'),
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: this.$t('buttons.cancel'),
        confirmButtonColor: '#dd4b39',
        confirmButtonText: this.$t('buttons.confirm')
      })

      if (result.value) {
        try {
          if (typeof this.actionRoute == 'object') {
            let { params } = this.actionRoute
            let query = {
              action: this.action,
              ids: this.selected.join(',')
            }
            params = Object.assign({}, params, query)
            let act = Object.assign({}, this.actionRoute, {
              params: params,
            })
            this.$router.push(act)
            return
          }
          let action = _.isEmpty(this.argsRoute)
            ? this.$app.route(this.actionRoute)
            : this.$app.route(this.actionRoute, this.argsRoute)
          let { data } = await this.$http.post(action, {
            action: this.action,
            ids: this.selected
          })

          this.onContextChanged()
          this.$emit('update:selected', [])
          this.$app.noty[data.status](data.message)
        } catch (e) {
          this.$app.error(e)
        }
      }
    },
    async getProfilStatus() {
      let data  = [
        { profil_usaha: "SUDAH", text: "SUDAH" },
        { profil_usaha: "BELUM", text: "BELUM" },
      ]

      data.unshift({
        'profil_usaha': null,
        'text': 'Semua'
      })
      this.filtersOptProfilUsaha = Object.assign({},data)
    },
    async getPunyaUsaha() {
      let data  = [
        { usaha: "SUDAH", text: "SUDAH" },
        { usaha: "BELUM", text: "BELUM" },
      ]

      data.unshift({
        'usaha': null,
        'text': 'Semua'
      })
      this.filtersOptPunyaUsaha = Object.assign({},data)
    },
    async getYear() {
      let { data } = await this.$http.get(
        this.$app.route(this.filterRoute)
      )

      data.unshift({
        'tahun': null,
        'text': 'Semua'
      })
      this.filtersOpt = Object.assign({},data)
    },
    async getSkpd() {
      let { data } = await this.$http.get(
        this.$app.route(this.filterRoute)
      )

      data.unshift({
        'skpd': null,
        'text': 'Semua'
      })
      this.filtersOptSkpd = Object.assign({},data)
    },
    async getKecamatan() {
      let { data } = await this.$http.get(
        this.$app.route(this.filterRoute)
      )

      data.unshift({
        'kecamatan': null,
        'text': 'Semua'
      })
      this.filtersOptKecamatan = Object.assign({},data)
    },
    async getSudin() {
      let { data } = await this.$http.get(
        this.$app.route(this.filterRouteSudin)
      )

      data.unshift({
        'sudin': null,
        'text': 'Semua'
      })
      this.filtersOptSudin = Object.assign({},data)
    },
    async getServerTime(){
      if(this.filters){
        let { data } = await this.$http.get(
          this.$app.route(`admin.datetime`)
        )
        this.filterYear = moment(data.date).format('YYYY')
      }
    },
    async onFilter(data) {
      this.filterYear = data
      this.onContextChanged()
    },
    async onFilterProfilUsaha(data) {
      this.filterProfilUsaha = data
      this.onContextChanged()
    },
    async onFilterPunyaUsaha(data) {
      this.filterPunyaUsaha = data
      this.onContextChanged()
    },
    async onFilterSkpd(data) {
      this.filterSkpd = data
      this.onContextChanged()
    },
    async onFilterKecamatan(data) {
      this.filterKecamatan = data
      this.onContextChanged()
    },
    async onFilterSudin(data) {
      this.filterSudin = data
      this.onContextChanged()
    }
  }
}
</script>
