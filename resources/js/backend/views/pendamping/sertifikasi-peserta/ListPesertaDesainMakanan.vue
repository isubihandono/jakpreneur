<template>
    <div>
        <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <template slot="header">
              <div class="card-options">
                <b-button
                  size="sm"
                  variant="success"
                  class="btn-pill"
                  v-b-tooltip.hover
                  title="Refresh Data"
                >
                  <i class="fe fe-refresh-cw"></i>
                </b-button>
              </div>
            </template>
            <b-datatables
              ref="datasource"
              @context-changed="onContextChanged"
              search-route="admin.facility.show-peserta-desain-makanan"
              delete-route="admin.pelatihan-wuib-pendamping.destroyPesertaAngkatan"
              action-route="admin.event.batch_action"
              :args-route="{ fasilitas_id: is_fasilitas }"
              :length-change="true"
              :paging="true"
              :infos="false"
              :search="true"
              :export-data="false"
              :selected.sync="selected.peserta_id"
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
                :empty-filtered-text="
                  $t('labels.datatables.no_matched_results')
                "
                :fields="fields"
                :items="dataLoadProvider"
                sort-by="ref_sertifikasi.created_at"
                :sort-desc="true"
                v-model="showedItems"
              >
              <template slot="actions" slot-scope="row">
                  <!-- {{ row.item }} -->
                  
                  <b-button
                    size="sm"
                    variant="danger"
                    v-b-tooltip.hover
                    :title="$t('buttons.delete')"
                    :disabled="row.item.verifikasi == 1"
                    @click.stop="onDelete(row.item.id)"
                  >
                    <i class="fe fe-trash"></i>
                  </b-button>
                  <b-button
              v-if="row.item.verifikasi == 0"
              size="sm"
              variant="success"
              :to="{
                name: 'sertifikasi_verifikasi',
                params: { id: row.item.id }
              }"
              v-b-tooltip.hover
              title="verifikasi peserta"
              class="mr-1"
            >
              <i class="fe fe-check"></i>
            </b-button>
                </template> 
                
              </b-table>
            </b-datatables>
    </div>
</template>
<script>
import table from '../../../mixins/table'
import form from '../../../mixins/form'
export default {
  name: 'ModalListPeserta',

  mixins: [table, form],
  props: {
    is_fasilitas: {
        type: [Number, String],
        default: null
      }
  },
  data() {
    return {
      loading: false,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        {
          key: 'name',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'username',
          label: 'NIK',
          sortable: true
        }
      ]
    }
  },
  
}
</script>