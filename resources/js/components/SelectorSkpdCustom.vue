<template>
  <div>
    <div class="p-4 bg-white">
      <div class="text-right">
        <b-button
          size="sm"
          variant="success"
          class="btn-pill mt-n4"
          @click.stop="onContextMobileChanged"
          style="transform:scale(.9)"
        >
          <i class="fe fe-refresh-cw"></i>
        </b-button>
      </div>
      <b-alert variant="info" show class="mt-2">
        <small>
          Pilihlah SKPD dengan wilayah yang sesuai dengan Alamat Usaha atau Alamat Rumah
        </small>
      </b-alert>
      <b-alert v-if="skpdId !== null" variant="warning" show class="pulse">
        <small>
          Anda terdaftar sebagai peserta 2018, anda hanya dapat memilih SKPD sesuai SKPD anda di 2018
        </small>
      </b-alert>

      <data-table-new
        ref="datasourceMobile"
        @context-mobile-changed="onContextMobileChanged"
        search-route="api.skpd.search-new"
        :args-route="{skpd: skpdId}"
        :paging="true"
        :items="dataLoadProviderMobile"
        :search="true"
        sort-by="created_at"
        :sort-desc="false"
        class="selector-skpds"
      >
        <template slot="radioCheckBox" slot-scope="row">
          <b-form-radio
            class="selector"
            :value="row.item"
            v-model="selectedSkpd"
            @change="pilih"
          ></b-form-radio>
        </template>
        <template slot="title" slot-scope="row">
          <div class="selector-skpd mb-0 h6">
            <div v-text="row.item.nama" class="no-clamp pl-3"></div>
          </div><br>
          <div class="text-muted small mb-0">
            {{ row.item.alamat }}
          </div>
        </template>
        <template slot="detail" slot-scope="row">
          <div class="selector-skpd">
            <strong class="d-block">Program</strong>
            <span v-html="row.item.program"></span>
          </div>
          <div class="selector-skpd">
            <strong class="d-block">Deskripsi</strong>
            <span v-html="row.item.description"></span>
          </div>
        </template>
      </data-table-new>
    </div>
  </div>
</template>

<script>
import mobilelist from '../backend/mixins/mobilelist'
import table from '../backend/mixins/table'

export default {
  name: 'SelectorSkpd',
  mixins: [table, mobilelist],
  props: {
    modalId: {
      type: String,
      default: 'pilih-skpd'
    },
    multiple: {
      type: Boolean,
      default: false
    },
    skpdId: {
      type: [Number, String],
      default: null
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
      actions: null,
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
  async created() {
    if (this.multiple) {
      this.selectedSkpd = []
    } else {
      this.selectedSkpd = null
    }
    if (!this.pksLatest) { await this.messageInfo() }
  },
  methods: {
    pilih() {
      // this.$emit('pilih', this.selectedSkpd)
    },
    selectRow(item, index, event) {
      if (this.multiple) {
        this.selectedSkpd.push(item)
      } else {
        this.selectedSkpd = item
      }
    },
    selectedRow(item, index, event) {
      this.$emit('dipilih', this.selectedSkpd)
      this.$root.$emit('bv::hide::modal', this.modalId, '#btnPilihSkpd')
    },
    pilihSKPD(item){
      // this.selectedSkpd = item
    },
    messageInfo() {
      this.$app.swal({
        title: 'Informasi',
        html: 'Silahkan cari <strong>SKPD</strong> yang anda minati dengan cara ketik dikolom <strong>Search</strong>',
        type: 'info'
      })
    },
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
<style lang="scss">
.selector-skpds {
  .item-list {
    display: grid;
    .title {
      padding-top: 0 !important;
      line-height: 0 !important;
      .selector-skpd {
        .no-clamp {
          -webkit-line-clamp: unset;
        }
      }
    }
    .detail-desc {
      align-self: flex-end;
      .selector-skpd {
        padding-left: 2rem !important;
        padding-right: 2rem !important;
        padding-top: .5rem !important;
        padding-bottom: .5rem !important;
        span {
          p {
            margin-bottom: 0;
          }
        }
      }
    }
  }
}
.alert {
  border-radius: .6rem !important;
  border-color: none;
}
</style>
