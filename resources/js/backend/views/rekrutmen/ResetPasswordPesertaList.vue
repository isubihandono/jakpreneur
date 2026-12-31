<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta</h3>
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
        :search-route="`admin.${resourceRoute}.search`"
        :delete-route="`admin.${resourceRoute}.destroy`"
        :action-route="`admin.${resourceRoute}.batch_action`"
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
          :sort-desc="true"
          v-model="showedItems"
        >
          <template
            slot="nomor"
            slot-scope="row"
          >
            <span> {{ getRowNumber(row.index) }} </span>
          </template>
          <template slot="photo" slot-scope="row">
            <b-img fluid :src="row.item.avatar" :alt="row.item.nama"></b-img>
          </template>
          <template slot="tgl_lahir" slot-scope="row">
            {{ row.item.tgl_lahir | formatDateFull }}
          </template>

          <template
            slot="actions"
            slot-scope="row"
          >
            <b-button
              :disabled="btnResetPass(row.item.kode)"
              size="sm"
              variant="warning"
              @click.prevent="onResetPassword(row.item.nik)"
              v-b-tooltip.hover
              title="Reset Password"
              class="mr-1"
            >
              <i class="fe fe-refresh-cw"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
  import table from '../../mixins/table'

  export default {
    name: 'ResetPasswordPesertaList',
    mixins: [table],
    data(){
      return{
        modelName: 'record',
        resourceRoute: 'reset-password-peserta',
        fields: [
          {
            key: 'actions', label: this.$t('labels.actions'),
            class: 'nowrap'
          },
          {
            key: 'nomor', label: '#'
          },
          {
            key: 'photo',
            label: 'Foto Profil',
            class: 'text-center'
          },
          {
            key: 'nik',
            label: 'NIK',
            sortable: true
          },
          {
            key: 'nama',
            label: 'Nama Peserta',
            sortable: true
          },
          {
            key: 'email',
            label: 'Email',
            sortable: true
          },
          {
            key: 'ponsel',
            label: 'No HP',
            sortable: true
          },
          {
            key: 'tgl_lahir',
            label: 'Tanggal Lahir',
            sortable: false
          },
          {
            key: 'alamat',
            label: 'Alamat',
            sortable: false
          },
          {
            key: 'skpd',
            label: 'SKPD',
            sortable: false
          }
        ],
        actions: null
      }
    },
    methods: {
      btnResetPass(kode){
        if (kode == this.$app.user.profil.skpd.kode) {
          return false
        }
        return true
      },
      async onResetPassword(nik){
        let ask = await this.$app.swal({
          title:'Apakah anda yakin?',
          text:'Password anda akan di reset menjadi : 123456',
          type: 'question',
          showCancelButton: true,
          cancelButtonText: 'Tidak',
          cancelButtonColor: '#cd201f',
          confirmButtonText: 'Ya.'
        })

        if (ask.value) {
          try {
            this.loading = true
            let { data } = await this.$http.post(
              this.$app.route('admin.users.reset-password'), { nik: nik }
            )
            this.loading = false
            this.$app.noty.success(
              'Reset password berhasil!.'
            )
          } catch (e) {
            this.$app.error(e)
          }
        }
      },
    }
  }
</script>

<style>
</style>
