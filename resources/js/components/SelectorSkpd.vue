<template>
  <div>
    <div class="p-6 bg-white">
      <div class="text-right">
        <b-button
          size="sm"
          variant="success"
          class="btn-pill mt-n4 btn-refresh"
          @click.stop="onContextChanged"
          style="transform:scale(.9)"
        >
          <i class="fe fe-refresh-cw"></i>
        </b-button>
      </div>
      <b-datatable-list
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="api.skpd.search"
        title="Daftar SKPD"
        :paging="true"
        :filter="false"
        :items="dataLoadProvider"
        :search="true"
        sort-by="created_at"
        :sort-desc="false"
      >
        <template slot="radioCheckBox" slot-scope="row">
          <b-form-radio
            class="selector"
            :value="row.item"
            v-model="selectedSkpd"
            @change="pilih"
            @dblclick="onDoubleClick(row.item)"
          ></b-form-radio>
        </template>
        <template slot="title" slot-scope="row">
          <div class="mb-0 h5" @click="pilih(row.item)" @dblclick="onDoubleClick(row.item)">
            {{ row.item.nama }}
          </div>
          <div v-if="row.item.alamat" class="text-muted small mb-0">
            {{ row.item.alamat }}
          </div>
        </template>
        <template slot="detail" slot-scope="row">
          <div class="program mt-2">
            <h5 class="mb-0">Program</h5>
            <span v-html="row.item.program"></span>
          </div>
          <div class="description">
            <h5 class="mb-0">Deskripsi</h5>
            <span v-html="row.item.description"></span>
          </div>
        </template>
      </b-datatable-list>
    </div>

  </div>
</template>

<script>
import table from '../backend/mixins/tablelist'

export default {
  name: 'SelectorSkpd',
  mixins: [table],
  props: {
    modalId: {
      type: String,
      default: 'pilih-skpd'
    },
    multiple: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      selectedSkpd: null,
      fields: [
        {
          key: 'checkbox',
          label: 'Pilih',
          class: 'text-center'
        },
        {
          key: 'nama',
          label: 'SKPD Penyelenggara',
          sortable: true
        },
        {
          key: 'alamat',
          label: 'Lokasi',
          sortable: true
        },
        {
          key: 'description',
          label: 'Deskripsi SKPD',
          class: 'text-left desc-width',
          sortable: false
        },
        {
          key: 'program',
          label: 'Program yang dijalankan',
          sortable: false
        }
      ],
      actions: null
    }
  },
  computed: {
    selectMode() {
      return this.multiple ? 'multi' : 'single';
    },
  },
  watch: {
    selectedSkpd(newValue, oldValue) {
      this.$emit('pilih', newValue)
    }
  },
  created() {
    if (this.multiple) {
      this.selectedSkpd = []
    } else {
      this.selectedSkpd = null
    }
  },
  methods: {
    pilih(e) {
      this.selectedSkpd = e
    },
    onDoubleClick(e) {
      // this.$emit('pilih', this.selectedSkpd)
      this.$emit('onDoubleClick')
      this.$emit('dipilih', this.selectedSkpd)
    },
    selectRow(item, index, event) {
      if (this.multiple) {
        this.selectedSkpd.push(item)
      } else {
        this.selectedSkpd = item
      }
    },
    selectedRow(item, index, event) {
      // if (this.multiple) {
      //   this.selectedSkpd.push(item)
      // } else {
      //   this.selectedSkpd = item
      // }
      this.$emit('dipilih', this.selectedSkpd)
      this.$root.$emit('bv::hide::modal', this.modalId, '#btnPilihSkpd')
    }
  }
}
</script>

<style scoped>
.no-shadow {
  box-shadow:none !important;
}
</style>
<style>
.desc-width {
  width: 30% !important;
}
</style>
