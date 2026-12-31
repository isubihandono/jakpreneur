<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pelatihan Kolaborasi Yang Akan Dilaksanakan</h3>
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
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.pesertapltkolaborators.list"
        :actions="actions"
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
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="ref_pelatihan_kolaborator.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template
            slot="nomor"
            slot-scope="row"
          >
            <span> {{ getRowNumber(row.index) }} </span>
          </template>
          <template
            slot="penyelenggara"
            slot-scope="row"
          >
            <span> {{ row.item.nama_penyelenggara }} </span>
          </template>
          <template slot="nama_pelatihan" slot-scope="row">
            <h5>
              {{ row.item.nama_pelatihan }}
            </h5>
            <small class="mt-1">Kolaborator :</small>
            <h6>
              <template v-for="penyelenggara in row.item.penyelenggara_detail">
                <b-badge pill variant="success" :key="penyelenggara.id" class="mt-1 mr-1 pl-2 pr-2">{{ penyelenggara.nama_penyelenggara }}</b-badge>
              </template>
            </h6>
          </template>
          <template
            slot="tanggal_pelatihan"
            slot-scope="row"
          >
            <span> {{ row.item.tanggal_pelatihan | formatDateNoTime }} </span>
          </template>
          <!-- <template
            slot="lokasi_pelatihan"
            slot-scope="row"
          >
            <span> {{ row.item.lokasi_pelatihan }} </span>
          </template> -->
          <template
            slot="keterangan"
            slot-scope="row"
          >
            <span> {{ row.item.keterangan_pelatihan }} </span>
          </template>
          <template slot="jumlah_peserta" slot-scope="row">
            <!-- <b-btn variant="light" v-b-toggle="'pelatihan'+row.index" class="m-1 text-dark">
              {{ row.item.validasi_jumlah_peserta_kasatpel }} Orang
              <i class="fe fe-chevrons-down"></i>
            </b-btn>
            <b-collapse :id="'pelatihan'+row.index">
              <b-card no-body class="bg-light shadow">
                <div class="p-2 lext-left">
                  <b-badge pill variant="success" class="mt-1 p-2">{{ row.item.validasi_jumlah_peserta_kasatpel }} Orang Tervalidasi Kasatpel</b-badge>
                  <b-badge pill variant="warning" class="mt-1 p-2">{{ row.item.verifikasi_jumlah_peserta_pendamping }} Orang Terverifikasi Pendamping</b-badge>
                  <b-badge pill variant="secondary" class="mt-1 p-2">{{ row.item.belum_validasi_jumlah_peserta }} Orang Belum Tervalidasi / Terverifikasi</b-badge>
                  <b-badge pill variant="danger" class="mt-1 p-2">{{ row.item.jumlah_peserta_ditolak }} Orang Ditolak</b-badge>
                </div>
              </b-card>
            </b-collapse> -->
            <b-badge pill variant="success" class="mt-1 p-2">{{ row.item.validasi_jumlah_peserta_kasatpel }} Orang </b-badge>
          </template>
          <template
            slot="created_by"
            slot-scope="row"
          >
            <span> {{ row.item.nama }} </span>
          </template>
          <template
            slot="status_validasi"
            slot-scope="row"
          >
            <b-badge
              pill
              :variant="getStatus(row.item.status_validasi)"
              class="p-1 pl-2 pr-2"
            >{{ getStatusValidasi(row.item.status_validasi) }}</b-badge>
            <!-- {{ row.item.peserta_plt.pelatihan_kolab_id }} -->
          </template>

          <template slot="actions" slot-scope="row">
            <!-- <div v-if="row.item.jumlah_kuota < 1">
              <b-button
                size="sm"
                v-b-tooltip.hover
                variant="primary"
                @click="failed"
                title="Pilih"
                class="mr-1"
              >
                <i class="fe fe-check-circle"></i> Pilih
              </b-button>
            </div>
            <div v-else> -->
            <b-button
              :disabled="row.item.is_selected"
              size="sm"
              v-b-tooltip.hover
              :variant="getVariantBtn(row.item.is_selected)"
              @click="save(row.item.id, row.item.jumlah_kuota)"
              title="Pilih"
              class="mr-1"
            >
              <div v-if="row.item.is_selected">
                <i class="fe-closed"></i> Closed
              </div>
              <div v-else>
                <i class="fe fe-check-circle"></i> Pilih
              </div>
            </b-button>
            <!-- </div> -->
          </template>
        </b-table>
      </b-datatable>
    </b-card>

    <PesertaPltKolab></PesertaPltKolab>
  </div>
</template>

<script>
import table from '../mixins/table'
import PesertaPltKolab from './PesertaPltKolab'

export default {
  name: 'PesertaPelatihanKolaborators',
  components: { PesertaPltKolab },
  mixins: [table],
  data(){
    return {
      loading: false,
        fields: [
          {
            key: 'actions', label: this.$t('labels.actions'),
            class: 'nowrap'
          },
          {
            key: 'nomor', label: '#'
          },
          {
            key: 'nama_pelatihan', label: 'Nama Pelatihan', sortable: true
          },
          {
            key: 'tanggal_pelatihan', label: 'Tanggal Pelatihan', sortable: false
          },
          {
            key: 'lokasi_pelatihan', label: 'Lokasi Pelatihan', sortable: false
          },
          {
            key: 'jumlah_peserta', label: 'Jumlah Peserta', sortable: false
          }
        ],
      actions: null
    }
  },
  methods: {
    getStatus(item){
      if(item != null){
        if(item == 1 || 2){
          return 'success'
        }
        return 'danger'
      }
      return 'secondary'
    },
    getStatusValidasi(item) {
      if(item != null){
        if(item == 2){
          return 'Terverifikasi Oleh Kasatpel'
        } else if(item == 1){
          return 'Terverifikasi Oleh Pendamping'
        }
        return 'Ditolak'
      }
      return 'Belum Validasi'
    },
    getVariantBtn(item) {
        if(item == true){
          return 'danger'
        } else {
          return 'primary'
        }
    },
    async save(pelatihan, jumlah_kuota) {
      let confirm = await this.$app.swal({
        html: '<h5>Apakah anda yakin dengan pelatihan yang anda pilih ?</h5>',
        width: 500,
        imageUrl: 'https://image.flaticon.com/icons/svg/1786/1786650.svg',
        imageWidth: 110,
        showCloseButton: false,
        showCancelButton: true,
        confirmButtonText: 'Ya, Saya Yakin',
        confirmButtonColor: '#8dc659',
        cancelButtonText: 'Tidak',
        cancelButtonColor: '#dc3545',
      })

      if (confirm.value) {
        let router = this.$router
        let action = this.$app.route('admin.pesertapltkolaborators.store')

        try {
          let { data } = await this.$http.post(action, { pelatihan : pelatihan, jumlah_kuota : jumlah_kuota })

          this.$app.noty[data.status](data.message)
          router.go(0)
          // this.$router.push({name: 'peserta_pelatihan_kolaborators'})

        } catch (error) {
          if (error.response.status === 422) {
            this.validation = error.response.data
            return
          }

          if (error.response.status === 419) {
            this.$app.error('auth session has expire, refreshing the page...')
            windows.location.href = '/login'
            return
          }
          this.$app.error(error)
        }
      }
    },
    // async failed() {
    //   let confirm = await this.$app.swal({
    //     html: '<h5>Jumlah Kuota Tidak Mencukupi, Harap Memilih Pelatihan Lain.</h5>',
    //     width: 500,
    //     imageUrl: 'https://www.flaticon.com/premium-icon/icons/svg/1376/1376295.svg',
    //     imageWidth: 110,
    //     showCloseButton: false,
    //     showCancelButton: false,
    //     cancelButtonText: 'Kembali',
    //     cancelButtonColor: '#dc3545',
    //   })

    // }
  }

}
</script>

<style>
</style>
