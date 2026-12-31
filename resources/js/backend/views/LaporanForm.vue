<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSave">
      <b-row class="justify-content-center" id="laporan-all">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">Laporan</h3>
            <b-form-group
              label="Bulan - Tahun"
              label-for="nrk"
              :label-cols="3"
            >
              <b-input-group>
                <p-datepicker
                  id="bulan_tahun"
                  name="thbl"
                  input-class="form-control bulan-tahun"
                  wrapper-class="bulan-tahun-wrapper"
                  :required="false"
                  v-validate="'required'"
                  v-model="model.thbl"
                  minimum-view="month"
                  maximum-view="year"
                  :format="formatDateTHBL"
                  :calendar-button="false"
                  :language="id"
                  calendar-button-icon="fe fe-calendar"
                  :clear-button="true"
                  clear-button-icon="fe fe-x-circle"
                  :bootstrap-styling="true"
                ></p-datepicker>
              </b-input-group>
            </b-form-group>
            <b-form-group
              label="Jenis Laporan"
              label-for="jenis_laporan"
              :label-cols="3"
            >
              <v-select2
                id="jenis_laporan"
                label="nama"
                required
                v-model="model.jenis_laporan"
                :options="dataJenislap"
                v-validate="'required'"
                data-vv-name="jenis_laporan"
                data-vv-as="Jenis Laporan"
                transition="none"
                :filter="filterLaporan"
              >
                <template slot="spinner">
                  <ve-loading :active="loadingRef" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Jenis Laporan...</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.code ? `${_.startCase(option.code)} - ` : '' }} {{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.code ? `${_.startCase(option.code)} - ` : '' }} {{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group>
            <b-row slot="footer" class="justify-content-end">
              <b-button @click.stop="$router.go(-1)" exact variant="danger" class="mr-2" size="sm">{{ $t('buttons.back') }}</b-button>
              <b-button
                type="submit"
                variant="success"
                size="sm"
                :disabled="loading"
              >{{ 'Cetak Laporan' }}</b-button>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import moment from 'moment'
import {id} from 'vuejs-datepicker/dist/locale'
import Fuse from 'fuse.js'

export default {
  name: 'LaporanForm',
  data() {
    return {
      id:id,
      loading: false,
      loadSKPD:false,
      loadingRef:false,
      loadBulan:false,
      selectJenisLaporanLoading:false,
      dataJenislap: null,
      selectedVal: '',
      modelName: 'laporan',
      resourceRoute: 'laporan',
      listPath: '/laporan',
      model: {
        thbl: new Date(),
        jenis_laporan: null
      },
      formatDateTHBL(date) {
        moment.locale('id')
        return moment(date).format('MMMM YYYY');
      },
      formatDateBulan(date) {
        moment.locale('id')
        return moment(date).format('MMMM');
      },
      classMonth: 'class-month'
    }
  },
  async created() {
    this.getGeneralReferensi()
  },
  methods: {
    onModelChanged() {
      return true
    },
    semuaBulan(){
      this.model.bulan = null
    },
    async getGeneralReferensi() {
      this.loadingRef = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.general.search`, 12)
        )

        this.dataJenislap = data.items
        // this.dataJenislap.unshift({'id': null,'nama': 'Pilih Jenis Laporan', 'code': null})

        let filtered = _.filter(data.items, { 'nama': this.model.jenis_laporan }).pop()
        this.model[this.type] = filtered ? filtered.id : null

        this.loadingRef = false
      } catch (error) {
        this.loadingRef = false
        this.$app.error(error)
      }
    },
    filterLaporan(options, search) {
      const fuse = new Fuse(options, {
        keys: ['code', 'nama'],
        shouldSort: true,
      })
      return search.length
        ? fuse.search(search).map(({ item }) => item)
        : fuse.list
    },

    //On Save
    async onSave() {
        let thbl = this.model.thbl ? moment(this.model.thbl).format('YYYYMM') : null
        let jenis = this.model.jenis_laporan ? this.model.jenis_laporan.code : null

        let action = ''
        action = `admin.laporan.${jenis.toLowerCase()}`

        let url = route(action, {'thbl' : thbl})

        try {
          if(!thbl && !jenis) {}
          else if(!jenis){
            this.$app.swal({
              title: 'Warning',
              type: 'warning',
              html: 'Jenis laporan harus dipilih!',
              showCloseButton: true,
              showCancelButton: false,
            })
          }
          else {
            window.open(url, '_blank');
            let { data } = await this.$http.get(url)

            this.loading = false
          }
        } catch (e) {
          this.$app.error(e)
        }
    },
  }
}
</script>

<style lang="scss">
.class-month header {
  display: none !important;
}
.class-month .all-month {
  width: 100% !important;
}

#laporan-all {
  .bulan-tahun-wrapper {
    .bulan-tahun {
      border-radius: .3rem;

      &:not(:last-child) {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
      }
    }
    .input-group-append {
      .input-group-text {
        border-radius: .3rem;
        border-left: 0;
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
      }
    }
  }
}

#jenis_laporan {
  &.v-select {
    .dropdown-toggle {
      height: 38px;
      border-radius: .3rem !important;
      border-color: rgba(0, 40, 100, 0.12) !important;
    }

    &.open {
      .dropdown-toggle {
        border-color: rgba(0, 40, 100, 0.12) !important;
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
      }
    }
  }
}
</style>
