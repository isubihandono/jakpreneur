<template>
    <div>
        <b-card overflow-auto>
            <ve-loading
        :active="loadingPeserta"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <template slot="header">
        <h3 class="card-title">Daftar Validasi Peserta Sertifikasi</h3>
        <div class="card-options">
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
      <form @submit.prevent="savePeserta">
          <b-datatables
            ref="datasource"
            @context-changed="onContextChanged"
            search-route="admin.facility.searchValidateSertifikasi"
            :args-route="{ is_angkatan: idAngkatan }"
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
              :sort-desc="true"
              v-model="showedItems"
            >
              <template slot="HEAD_checkbox" slot-scope="data">
                <b-form-checkbox
                  :value="true"
                  v-model="selectAll"
                  @click.native.stop
                  @change="checkedAll($event)"
                ></b-form-checkbox>
              </template>
              <template slot="checkbox" slot-scope="row">
                <b-form-checkbox
                  class="selector"
                  :value="row.item.id"
                  v-model="selected"
                ></b-form-checkbox>
              </template>
              <template slot="nik" slot-scope="row">
                <small>{{ row.item.username }}</small>
              </template>
              <template slot="nama" slot-scope="row">
                <small>{{ row.item.nama_peserta }}</small>
              </template>
              <template slot="usaha" slot-scope="row">
                <template v-if="!isEmptyObject(row.item)">
                  <div class="mb-2">
                    <div class="font-weight-bold small mb-0">Nama Usaha</div>
                    <small>{{
                      row.item.nama_komersil ? row.item.nama_komersil : null
                    }}</small>
                  </div>
                  <div class="mb-2">
                    <div class="font-weight-bold small mb-0">Alamat</div>
                    <small>{{
                      row.item.alamat_usaha ? row.item.alamat_usaha : null
                    }}</small>
                  </div>
                  <div class="mb-2">
                    <div class="font-weight-bold small mb-0">Jenis Usaha</div>
                    <small>{{
                      row.item.jenis_usaha ? row.item.jenis_usaha : null
                    }}</small>
                  </div>
                </template>
              </template>
            </b-table>
          </b-datatables>
          <b-row slot="footer">
            <!-- <b-col md>
              <b-button
                @click.stop="$router.go(-1)"
                exact
                variant="danger"
                size="md"
              >{{ $t('buttons.back') }}</b-button>
            </b-col> -->
            <b-col md>
              <b-button
                type="submit"
                variant="success"
                size="md"
                class="float-left"
                :disabled="loadingPeserta"
                >Simpan</b-button
              >
            </b-col>
          </b-row>
        </form>
        </b-card>
    </div>
  </template>
  
  <script>
  import table from '../../mixins/table'
  export default {
    name: 'ModalAddPeserta',
    mixins: [table],
    props: {
      idAngkatan: {
        type: [Number, String],
        default: null
      }
    },
    data() {
      return {
        loadingPeserta: false,
        getKuota: [],
        is_angkatan: null,
        selected: [],
        fields: [
          { key: 'checkbox' },
          {
            key: 'nik',
            label: 'NIK',
            sortable: true
          },
          {
            key: 'nama',
            label: 'Nama',
            sortable: true
          },
          {
            key: 'usaha',
            label: 'Usaha',
            class: 'nowrap',
            sortable: false
          }
        ]
      }
    },
    created() {
      this.getDataAngkatan()
    },
    methods: {
      async getDataAngkatan() {
        vm.$http
          .get(
            vm.$app.route('admin.facility.getKuotaAngkatan', {
              id: this.idAngkatan
            })
          )
          .then(res => {
            this.getKuota = res.data
          })
      },
      async savePeserta() {
        let router = this.$router
        let action = ''
        let formData = ''
  
        this.loading = true
        this.loadingPeserta = true
  
        if (this.selected.length == 0) return false
        let selectedPeserta = _.map(this.selected, function(item) {
          return {
            // peserta_id : item.id,
            // profil_usaha_id : item.profil_usaha_id
            id_sertifikasi: item
          }
        })
        //console.log(selectedPeserta)
        action = this.$app.route('admin.facility.storeValidasiPeserta')
        formData = {
          // 'event':_.defaultTo(this.$route.params.id, this.eventid),
          peserta: selectedPeserta,
          angkatan_id: this.idAngkatan
        }
  
        try {
          let { data } = await this.$http.post(action, formData)
          if (data.status == 'success') {
            this.loading = false
            this.loadingPeserta = false
            this.$app.noty[data.status](data.message)
            router.go(-1)
          } else {
            router.go(-1)
            //alert('gagal')
          }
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
        this.loading = false
        this.loadingPeserta = false
      }
    }
  }
  </script>
  
  <style>
  .shadow-none {
    -webkit-box-shadow: none !important;
    box-shadow: none !important;
    border: none !important;
  }
  </style>
  