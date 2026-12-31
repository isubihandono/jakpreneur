<template>
  <!-- 13 juli 2023 -->
  <div>
    <b-card overflow-auto>
      <template slot="header">
        <h3 class="card-title"></h3>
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
        search-route="admin.pelatihan-wuib-pendamping.get-barang-monitoring"
        :args-route="{ idPesertaPelatihan: slug.id }"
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
          sort-by="ref_pelatihan_wuib_angkatan.created_at"
        >
          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              variant="success"
              v-b-tooltip.hover
              title="Input Monitoring"
              class="mr-1"
              @click="addMonitoring(row.item)"
              ><i class="fe fe-user-plus"></i
            ></b-button>
          </template>
        </b-table>
      </b-datatables>
      <b-modal
        v-model="showFormMonitoring"
        size="lg"
        title="MONITORING"
        hide-footer
      >
        <form
          @submit.prevent="onSubmit"
          enctype="multipart/form-data"
          :novalidate="true"
          class="sertifikasi-form"
        >
          <b-row>
            <b-col xl="12" class="mr-auto">
              <b-card>
                <b-form-group
                  label-cols="3"
                  label="Barang Tersedia"
                  label-for="barang tersedia"
                >
                  <b-form-select
                    v-model="selectedbarangTersedia"
                    value-field="value"
                    text-field="text"
                    :options="optionBarangTersedia"
                  >
                  </b-form-select>
                </b-form-group>
                <b-form-group
                    label="Kode Barang"
                    label-for="kode_barang"
                    :label-cols="3"
                  >
                    <b-form-input
                      id="kode_barang"
                      name="kode_barang"
                      v-model="model.kode_barang"
                      v-validate="'required'"
                      data-vv-name="kode_barang"
                      data-vv-as="Kode Barang"
                      data-vv-delay="600"
                      required
                      :class="{ 'is-invalid': errors.has('kode_barang') }"
                      autocomplete="off"
                    >
                    </b-form-input>
                    <invalid-feedback
                      :error="errors.first('kode_barang')"
                    ></invalid-feedback>
                  </b-form-group>
                  <b-form-group
                    label-cols="3"
                    label="Gelombang"
                    label-for="gelombang"
                  >
                    <b-form-select
                      v-model="selectedGelombang"
                      value-field="val"
                      text-field="txt"
                      :options="OptGelombang"
                      @input="cekInp"
                    >
                    </b-form-select>
                  </b-form-group>
                  <b-form-group
                    label="Tanggal Kunjungan"
                    label-for="tanggal_kunjungan"
                    label-cols="3"
                  >
                    <template slot="label">
                      Tanggal Kunjungan
                    </template>
                    <b-input-group>
                      <template>
                        <p-datetimepicker
                          v-model="model.tanggal_kunjungan"
                          id="tgl_kunjungan"
                          name="tgl_kunjungan"
                          class="col-10"
                          v-validate="'required'"
                          data-vv-name="tgl_kunjungan"
                          data-vv-as="Tanggal Kunjungan"
                          data-vv-delay="600"
                          required
                        ></p-datetimepicker>
                      </template>
                      <b-input-group-append>
                        <b-input-group-text data-toggle>
                          <i class="fe fe-calendar"></i>
                        </b-input-group-text>
                        <b-input-group-text data-clear>
                          <i class="fe fe-x-circle"></i>
                        </b-input-group-text>
                      </b-input-group-append>
                    </b-input-group>
                  </b-form-group>
                  <b-form-group
                    label="Catatan Barang"
                    label-for="catatan"
                    :label-cols="3"
                    :feedback="feedback('catatan')"
                  >
                    <b-form-textarea
                      v-model="model.catatan"
                      required
                      placeholder="Isikan Catatan Disini"
                      v-validate="'required'"
                      data-vv-name="catatan"
                      data-vv-as="catatan"
                    ></b-form-textarea>
                  </b-form-group>
                  <b-form-group
                    label="Foto Barang"
                    label-for="image_barang"
                    :label-cols="3"
                    :feedback="feedback('image_barang')"
                  >
                    <b-input
                      class="hide-me"
                      :required="!imagePreview"
                    ></b-input>
                    <image-cropper
                      size="md"
                      quality="med"
                      :aspect-ratio="1 / 1"
                      @process="onProcess"
                    >
                      <b-img
                        class="image-preview"
                        :src="imagePreview"
                        variant="white"
                      ></b-img>
                    </image-cropper>
                    <small class="text-muted">Rasio gambar 1 : 1</small>
                  </b-form-group>
                  <b-form-group label-cols="3" label="Jenis Kelamin Pasangan">
                    <template slot="label">
                      Surat Berita Acara Monitoring WUIB
                      <b-badge
                        pill
                        variant="danger"
                        class="ml-2 badge-required"
                      >
                        Wajib
                      </b-badge>
                    </template>
                    <b-form-file
                      accept="application/pdf, .docx"
                      v-model="surat_pernyataan_monitoring"
                      :state="Boolean(surat_pernyataan_monitoring)"
                      placeholder="Pilih file surat pernyataan ..."
                      drop-placeholder="Drop file here..."
                    ></b-form-file>
                  </b-form-group>
                  <template v-for="(data, key) in pertanyaan">
                    <div :key="key">
                      <b-form-input
                        style="display: none;"
                        :id="`quest-${key}`"
                        v-model="data.id"
                        readonly
                        data-vv-name="id_pertanyaan"
                        data-vv-as="pertanyaan"
                      ></b-form-input>
                      {{ data.pertanyaan }}

                      <b-form-group class="radio-warga">
                        <template v-if="data.jenis_jawaban == 'radio'">
                          <!-- {{ data.opsiJawaban }} -->
                          <template v-for="(status, idx) in data.opsiJawaban">
                            <b-form-radio
                              v-model="model.ans[key]"
                              :id="`rad-${key}-${idx}`"
                              :name="`rad-${key}`"
                              :value="status"
                              :key="idx"
                            >
                              <span class="radio-content">
                                <div class="desc">{{ status }}</div>
                              </span>
                            </b-form-radio>
                          </template>
                        </template>
                      </b-form-group>
                      <template v-if="data.jenis_jawaban == 'text'">
                        <template>
                          <b-form-textarea
                            v-model="model.ans[key]"
                            placeholder="Isikan Catatan Disini"
                            data-vv-name="catatan"
                            data-vv-as="catatan"
                          ></b-form-textarea>
                        </template>
                        <template v-if="data.is_catatan == true">
                          <b-form-textarea
                            v-model="model.data[key]"
                            placeholder="Isikan Catatan Disini"
                            data-vv-name="catatan"
                            data-vv-as="catatan"
                          ></b-form-textarea>
                        </template>
                      </template>
                      <br />
                    </div>
                  </template>

                  <template v-for="(data, idxx) in slugData.opsiBarang">
                    <div :key="idxx">
                      Bagaimana kondisi Sarana dan Prasarana Produksi yang
                      Diberikan? - {{ data }}
                      <b-form-group>
                        <template v-for="(status, idx) in pertanyaanBarang">
                          <b-form-radio
                            v-model="model.ans2[idxx]"
                            :id="`radi-${idxx}-${idx}`"
                            :name="`radi-${idxx}`"
                            :value="status"
                            :key="idx"
                          >
                            <span class="radio-content">
                              <div class="desc">{{ status }}</div>
                            </span>
                          </b-form-radio>
                        </template>
                      </b-form-group>
                    </div>
                  </template>
              </b-card>
            </b-col>
          </b-row>
          <b-row slot="footer">
            <b-col md class="text-center">
              <b-button
                @click="closeModal()"
                exact
                variant="danger"
                class="mr-1"
                size="sm"
                >{{ $t('buttons.cancel') }}</b-button
              >
              <b-button type="submit" variant="success" size="sm"
                >SIMPAN</b-button
              >
            </b-col>
          </b-row>
        </form>
      </b-modal>
    </b-card>
  </div>
</template>

<script>
import table from '../../../mixins/table'
import form from '../../../mixins/form'
import ImageCropper from '@/backend/components/ImageCropper'
let URL = window.URL || window.webkitURL

export default {
  name: 'ModalMonitoring',
  components: { ImageCropper },
  mixins: [table, form],

  props: {
    slug: {
      type: Object,
      default: null
    }
  },
  data() {
    return {
      loading: false,
      showFormMonitoring: false,
      user: this.$app.user,
      image: null,
      imagePreview: null,
      image_barang: null,
      selectedGelombang: null,
      selectedbarangTersedia: null,
      surat_pernyataan_monitoring: null,
      pertanyaan: [],
      pertanyaanBarang: [],
      slugData: [],
      fields: [
        {
          key: 'actions',
          label: this.$t('labels.actions'),
          class: 'nowrap',
          thStyle: 'width: 10%'
        },
        {
          key: 'kode_bantuan_usaha',
          label: 'Kode Barang',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'nama_barang',
          label: 'Nama Barang',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'nama_paket',
          label: 'Nama Paket',
          sortable: true,
          thStyle: 'width: 50%'
        }
      ],
      OptGelombang: [
        { val: 1, txt: 'Triwulan 1' },
        { val: 2, txt: 'Triwulan 2' },
        { val: 3, txt: 'Triwulan 3' },
        { val: 4, txt: 'Triwulan 4' }
      ],
      optionBarangTersedia: [
        { value: 1, text: 'Tersedia' },
        { value: 2, text: 'Tidak Tersedia' }
      ],
      model: {
        status_barang: null,
        file: null,
        image_barang: null,
        has_image_fasilitas: null,
        tanggal_kunjungan: null,
        catatan: null,
        kode_barang: null,
        gelombang_monitoring: null,
        ans: [],
        question: [],
        ans2: [],
        questionBarang: []
      },
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        onChange: function(selectedDates, dateStr, instance) {
          instance.close()
        }
      }
    }
  },
  watch: {
    image: function(n, o) {
      if (n) {
        this.imagePreview = n.inputURL
      }
    }
  },
  async created() {
    this.getPertanyaan()
    this.getPertanyaanBarang()
    if (this.isNew) {
      this.imagePreview = '/images/placeholder-landscape.png'
    }
  },
  methods: {
    async cekInp() {
      let modelData = {
        peserta_id: this.slug.id,
        gelombang_monitoring: this.selectedGelombang,
        kode_barang:this.model.kode_barang
      }
      let dataPengajuan = await this.$http
        .post(this.$app.route('admin.monitoring-bantuan-usaha.cek-pengajuan-monitoring'), modelData)


      if (dataPengajuan.data.pengajuan == false) {
        let result = await this.$app.swal({
          title: 'Peringatan',
          text: dataPengajuan.data.message,
          type: 'warning',
          showCancelButton: false,
          confirmButtonColor: '#39d2dd',
          confirmButtonText: 'OKE',
          allowOutsideClick: false
        })
        if (result) {
          this.showFormMonitoring = false
        }
      }
    },
    async getPertanyaan() {
      vm.$http
        .get(vm.$app.route('admin.monitoring-bantuan-usaha.get-pertanyaan'))
        .then(res => {
          this.pertanyaan = res.data
        })
    },
    async getPertanyaanBarang() {
      vm.$http
        .get(
          vm.$app.route('admin.monitoring-bantuan-usaha.get-pertanyaan-barang')
        )
        .then(res => {
          this.pertanyaanBarang = res.data
        })
    },
    closeModal() {
      this.showFormMonitoring = false
    },
    addMonitoring(data) {
      this.selectedbarangTersedia = null
      this.showFormMonitoring = true
      this.model.kode_barang = null
      this.model.tanggal_kunjungan = null
      this.model.image_barang = null
      this.model.selectedGelombang = null
      this.slugData = data
    },
    async onProcess(result) {
      this.image = result
    },
    onModelChanged() {
      this.imagePreview = this.model.has_image_fasilitas
        ? this.model.image_barang
        : '/images/placeholder-landscape.png'
    },
    async onSubmit() {
      this.loading = true
      let router = this.$router
      this.model.file = this.surat_pernyataan_monitoring
      let slug = this.slug
      let quest = []
      Object.values(this.pertanyaan).forEach(function(value, key) {
        quest[key] = value.id
      })

      let questBarang = []
      Object.values(this.slugData.opsiBarang).forEach(function(value, key) {
        questBarang[key] = value
      })
      this.model.file = this.surat_pernyataan_monitoring
      this.model.status_barang = this.selectedbarangTersedia
      this.model.gelombang_monitoring = this.selectedGelombang
      this.model.question = quest
      this.model.questionBarang = questBarang
      let action = this.$app.route(
        'admin.pelatihan-wuib-pendamping.store-monitoring',
        {
          slug_path: slug
        }
      )

      let formData = this.$app.objectToFormData(this.model)
      if (this.image) {
        formData.append(
          'image_barang',
          this.image.output,
          this.image.output.name
        )
      }

      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
        this.showFormMonitoring = false
          // this.$router.push('/monitoring-peserta')
          //router.go(-1)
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
    }
  }
}
</script>
<style>
.hide-me {
  display: none;
}
</style>
<style lang="scss">
.sertifikasi-form {
  .image-preview {
    border-radius: 0.35rem;
    margin: 0.7rem 0;
    width: 200px;
    height: auto;
    transition: ease-in-out 0.3s;
    img {
      border-radius: 0.35rem;
      width: 350px;
      height: auto;
      &.image-cover {
        object-fit: cover;
        object-position: right top;
      }
    }
  }
}
</style>
