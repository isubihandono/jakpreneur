<template>
  <!-- 13 juli 2023 -->
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <form @submit.prevent="validasiPeserta">
      <b-card overflow-auto>
        <template slot="header">
          <h3 class="card-title">List Peserta Yang Daftar</h3>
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
        <b-datatables
          ref="datasource"
          @context-changed="onContextChanged"
          search-route="admin.pelatihan-wuib-pendamping.show-peserta"
          delete-route="admin.facility.destroyPengumuman"
          action-route="admin.event.batch_action"
          :args-route="{ slug_path: slug }"
          :length-change="true"
          :paging="true"
          :infos="false"
          :search="true"
          :export-data="false"
        >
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
            sort-by="peserta_pelatihan_wuib.created_at"
            :sort-desc="true"
            v-model="showedItems"
          >
            <template slot="HEAD_checkbox" slot-scope="data">
              <b-form-checkbox
                ref="checkAll"
                v-model="isCheckedAll"
                :value="true"
                @click.native.stop
                @change="checkedAll($event)"
              ></b-form-checkbox>
            </template>
            <template slot="checkbox" slot-scope="row">
              <b-form-checkbox
                class="selector"
                :value="row.item.id"
                v-model="model.peserta_id"
                @click.native.stop
                @change="checkedOne($event, row.item.id)"
              ></b-form-checkbox>
            </template>
            <template slot="actions" slot-scope="row">
              <!-- {{ row.item }} -->
              <b-button
                type="button"
                size="sm"
                :href="row.item.original_file"
                variant="primary"
                v-b-tooltip.hover
                title="Surat Pernyataan"
                class="mr-1"
                download
              >
                <i class="fe fe-download"></i>
              </b-button>
            </template>
          </b-table>
        </b-datatables>
        <b-row slot="footer">
          <b-col> </b-col>
          <b-col>
            <b-button
              type="submit"
              variant="success"
              size="sm"
              class="float-left"
              >Validasi</b-button
            >
          </b-col>
        </b-row>
      </b-card>
    </form>
  </div>
</template>

<script>
import table from '../../../mixins/table'
import form from '../../../mixins/form'
export default {
  name: 'ModalAddPeserta',
  mixins: [table, form],
  props: {
    slug: {
      type: String,
      default: null
    }
  },

  data() {
    return {
      model: {
        peserta_id: []
      },
      loading: false,
      isCheckedAll: false,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'checkbox' },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'kk',
          label: 'KK',
          sortable: true
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          sortable: true
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: true
        }
      ]
    }
  },
  methods: {
    checkedAll(e) {
      let vm = this
      if (e) {
        this.showedItems.forEach(item => {
          vm.model.peserta_id.push(item.id)
        })
      } else {
        this.model.peserta_id = []
      }
    },
    checkedOne(chk, item) {
      if (!chk) {
        this.isCheckedAll = false
      }
    },

    async validasiPeserta() {
      let valid = await this.$validator.validate()
      if (!valid) return false

      let verif = await this.$app.swal({
        title:
          'Anda akan memverifikasi data peserta dan Akan mengundang peserta ke tahap berikut nya. Anda yakin?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e55400',
        confirmButtonText: 'Ya! Setuju.'
      })
      if (verif.value) {
        let slug = this.slug

        let action = this.$app.route(
          'admin.pelatihan-wuib-pendamping.validasi-peserta',
          {
            slug_path: slug
          }
        )
        this.loading = true

        let frm = new FormData()
        // frm.append('_method', 'POST')
        // let peserta = this.selected

        let formData = this.$app.objectToFormData(this.model, frm)

        try {
          let { data } = await this.$http.post(action, formData)
          this.loading = false

          this.$app.noty[data.status](data.message)
          // this.resetForm()
          if (data.status == 'success') {
            this.$router.go(-0)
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
}
</script>

<style></style>
