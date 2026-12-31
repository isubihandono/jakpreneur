<template>
  <div id="selector-pelatihan">
    <b-card>
      <!-- <template slot="header">
        <h3 class="card-title">Daftar SKPD/Unit Organisasi Pemprov DKI Jakarta</h3>
      </template>-->
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.peserta-pelatihan.search_pelatihan"
        delete-route
        action-route
        :args-route="{jenis: jenisUsaha, skpd_id: skpdId}"
        :length-change="false"
        :paging="true"
        :infos="false"
        :search="true"
        :export-data="false"
        :selected.sync="selected"
      >
        <b-table
          ref="datatable"
          bordered
          hover
          small
          show-empty
          responsive
          no-local-sorting
          selectable
          selected-variant="warning"
          :select-mode="selectMode"
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="created_at"
          :sort-desc="true"
          v-model="showedItems"
          @row-clicked="selectRow"
          @row-dblclicked="selectedRow"
        >
          <!-- <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>-->
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox
              v-if="multiple"
              class="selector"
              :value="row.item"
              v-model="selectedItem"
              @change="pilih"
            ></b-form-checkbox>
            <b-form-radio
              v-else
              class="selector"
              :value="row.item"
              v-model="selectedItem"
              @change="pilih"
            ></b-form-radio>
          </template>
          <template slot="nama" slot-scope="row">
            <span v-text="row.value"></span>
            <b-button class="text-left" v-b-toggle="'collapse-'+row.index" variant="light">
              <b-badge variant="light" size="xs" class="text-info">
                More Info
                <i class="fe fe-chevron-down"></i>
              </b-badge>
            </b-button>
            <b-collapse :id="'collapse-' + row.index" class="mt-2">
              <b-list-group>
                <b-list-group-item>
                  <p v-text="row.item.keterangan"></p>
                </b-list-group-item>
              </b-list-group>
            </b-collapse>
          </template>
          <template slot="lokasi" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="skpd" slot-scope="row">
            <span v-text="row.value.nama"></span>
          </template>
          <template slot="jadwal" slot-scope="row">
            <b-list-group>
              <b-list-group-item v-for="item in row.item.jadwal_aktif" :key="item.slug_path">
                <h5 class="mb-1">{{ item.nama }}</h5>
                <p class="mb-1">{{ item.mulai }} s/d {{ item.selesai }}</p>
              </b-list-group-item>
            </b-list-group>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
import table from '../backend/mixins/table'

export default {
  name: 'SelectorPelatihan',
  mixins: [table],
  props: {
    modalId: {
      type: String,
      default: 'pilih-pelatihan'
    },
    jenisUsaha: {
      type: Number,
      default: 0
    },
    skpdId: {
      type: String,
      default: ''
    },
    multiple: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      selectedItem: null,
      fields: [
        { key: 'checkbox', label: 'Pilih' },
        {
          key: 'nama',
          label: 'Nama Pelatihan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'skpd',
          label: 'SKPD Penyelenggara',
          sortable: true
        },
        {
          key: 'lokasi',
          label: 'Lokasi',
          sortable: false
        },
        {
          key: 'jadwal',
          label: 'Jadwal Pelatihan',
          sortable: false
        }
      ],
      actions: null
    }
  },
  computed: {
    selectMode() {
      return this.multiple ? 'multi' : 'single'
    }
  },
  watch: {
    selectedItem(newValue, oldValue) {
      this.$emit('pilih', newValue)
    }
  },
  created() {
    if (this.multiple) {
      this.selectedItem = []
    } else {
      this.selectedItem = null
    }
  },
  methods: {
    pilih() {
      // this.$emit('pilih', this.selectedItem)
    },
    selectRow(item, index, event) {
      if (this.multiple) {
        this.selectedItem.push(item)
      } else {
        this.selectedItem = item
      }
    },
    selectedRow(item, index, event) {
      // if (this.multiple) {
      //   this.selectedItem.push(item)
      // } else {
      //   this.selectedItem = item
      // }
      this.$emit('dipilih', this.selectedItem)
      this.$root.$emit('bv::hide::modal', this.modalId, '#btnPilihPelatihan')
    }
  }
}
</script>

<style lang="scss">
  #selector-pelatihan {
    .card {
      box-shadow: none;
    }
  }
</style>

