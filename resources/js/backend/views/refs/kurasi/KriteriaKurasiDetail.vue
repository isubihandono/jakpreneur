<template>
  <div class="detail-kriteria" id="kriteria-kurasi-detail">
    <b-card>
      <div class="m-2">
        <div class="d-flex justify-content-between">
          <div class="fs-lg fw-600">Kriteria</div>
          <b-button variant="outline-danger" size="sm" @click="$router.go(-1)" class="mr-1"><i class="fe fe-arrow-left"></i> Kembali</b-button>
        </div>
        <hr>
        <form @submit.prevent="updateKriteria">
          <b-row>
            <b-col lg="9">
              <b-form-group
                label="Nama Kriteria"
                label-for="nama"
              >
                <template v-if="!isEdit">
                  <div class="fw-600 fs-lg">
                    {{ kriteria.nama }}
                  </div>
                </template>
                <b-form-input
                  id="nama"
                  v-else
                  name="nama"
                  type="text"
                  v-model="kriteria.nama"
                  autocomplete="off"
                ></b-form-input>
              </b-form-group>
              <b-form-group
                label="Icon"
                label-for="image"
              >
                <b-input class="hide-me" :required="!imagePreview"></b-input>
                <image-cropper
                  size="md"
                  quality="med"
                  :aspect-ratio="1/1"
                  @process="onProcess"
                >
                  <b-img
                    class="image-preview"
                    :src="imagePreview"
                    variant="white"
                  ></b-img>
                </image-cropper>
                <small class="text-muted">Recomended image size 300×300 pixel or Ratio 1:1</small>
              </b-form-group>
            </b-col>
            <b-col lg="3" class="text-right">
              <b-button v-if="!isEdit" @click="changeKriteria" variant="success" size="sm"><i class="fe fe-edit"></i> Ubah Kriteria</b-button>
              <div v-if="isEdit">
                <b-button variant="danger" size="sm" @click="changeKriteria" class="mr-1"><i class="fe fe-x"></i> Batal</b-button>
                <b-button type="submit" variant="success" size="sm">Simpan Kriteria</b-button>
              </div>
            </b-col>
          </b-row>
        </form>
        <div class="d-flex justify-content-between">
          <div class="fs-lg fw-600">Detail Kriteria</div>
          <b-button variant="success" size="sm" @click="onTambah()" class="mr-1"><i class="fe fe-plus"></i> Tambah Kriteria</b-button>
        </div>
      </div>
      <hr>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.kriteria-kurasi.search-detail"
        delete-route="admin.kriteria-kurasi.drop-detail"
        :args-route="{ kriteria: id }"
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
          sort-by="created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope>
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="icon" slot-scope="{ item }">
            <b-img :src="item.icon" width="125px"></b-img>
          </template>
          <template slot="actions" slot-scope="{ item }">
            <b-button
              size="sm"
              variant="primary"
              @click.stop="onUbah(item)"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              @click.stop="onDelete(item.slug_path)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>

    <b-modal
      size="md"
      id="modal-edit-details"
      title="Ubah Kriteria Kurasi"
      hide-footer
      no-enforce-focus
      centered
      v-if="modal.show"
      v-model="modal.show"
    >
      <kriteria-kurasi-detail-form :id="id" :item="modal.selected" :is-edit="modal.isEdit" @done="onDone"></kriteria-kurasi-detail-form>
    </b-modal>
  </div>
</template>

<script>
import table from '@/backend/mixins/table'
import ImageCropper from '@/backend/components/ImageCropper'
import KriteriaKurasiDetailForm from '@/backend/views/refs/kurasi/KriteriaKurasiDetailForm'

export default {
  name: 'KriteriaKurasiDetail',
  components: {ImageCropper, KriteriaKurasiDetailForm},
  mixins: [table],
  props: ['id'],
  data() {
    return {
      modelName: 'kriteria',
      loading: false,
      pending: false,
      kriteria: {
        nama: null,
        icon: null,
        jumlah_kriteria: null,
        kategori : null,
        has_image: false,
        image: null
      },
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap w-2' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'deskripsi',
          label: 'Deskripsi',
          sortable: true
        },
      ],
      modal: {
        show: false,
        isEdit: false,
        selected: null
      },
      isEdit: false,
      image: null,
      imagePreview: null
    }
  },
  computed: {
    slug() {
      return ('slug_path' in this.kriteria) ? this.kriteria.slug_path : null
    }
  },
  watch: {
    'image': function(n, o) {
      if(n) {
        this.imagePreview = n.inputURL
      }
    },
  },
  created() {
    this.fetchData()
    this.imagePreview = '/images/placeholder-box.png'
  },
  methods: {
    async onProcess(result) {
      this.image = result
    },
    async fetchData(){
      this.loading = true
      try {
        let { data } = await this.$http.get(this.$app.route('admin.kriteria-kurasi.show', {
          kriteria: this.id
        }))

        const res = data.data

        Object.keys(res).forEach(key => {
          if (key in this.kriteria) {
            this.kriteria[key] = res[key]
          }
        })

        this.imagePreview = res.icon
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    changeKriteria() {
      this.isEdit = !this.isEdit
    },
    async updateKriteria() {
      this.pending = true
      let action = this.$app.route(`admin.kriteria-kurasi.update`, {
        kriteria: this.id
      })
      let frm = new FormData()
      frm.append('_method', 'PATCH')  //ini perlu diset diawal untuk mengantisipasi data yang banyak

      let formData = this.$app.objectToFormData(this.kriteria, frm)
      if(this.image) {
        formData.append('image', this.image.output, this.image.output.name)
      }

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false

        this.$app.noty[data.status](data.message)
        if(data.status === 'success') {
          this.isEdit = false
          this.fetchData()
        }
      } catch (e) {
        this.pending = false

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
    },
    onTambah() {
      this.modal.show = !this.modal.show
      this.modal.isEdit = false
    },
    onUbah(item) {
      this.modal.show = !this.modal.show
      this.modal.isEdit = true
      this.modal.selected = item
    },
    onDone(condition) {
      this.modal.show = false
      this.modal.isEdit = false
      this.modal.selected = null
      if(condition !== 'cancel') {
        this.onContextChanged()
      }
    }
  }
}
</script>

<style lang="scss">
  #kriteria-kurasi-detail {
    .image-preview {
      border-radius: .35rem;
      width: calc(400px/3);
      height: calc(400px/3);
      transition: ease-in-out 0.3s;
    }
  }

.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}
</style>

