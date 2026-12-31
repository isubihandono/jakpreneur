<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-card>
      <h3 class="card-title" slot="header">
        <i class="fe fe-edit"></i>
        Form Monitoring Barang Peserta
      </h3>
      <b-card-body>
        <div class="col-lg-12 mr-auto">
          <b-row>
            <b-col>
              <b-form-group
                label="Nama Pelatihan"
                label-for="nama_pelatihan"
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-input
                      id="nama_pelatihan"
                      name="nama_pelatihan"
                      required
                      placeholder
                      plaintext
                      v-model="model.nama_pelatihan"
                    >
                    </b-form-input>
                  </b-col>
                </b-row>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group
                label="Jenis Barang"
                label-for="jenis_barang"
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-input
                      id="jenis_barang"
                      name="jenis_barang"
                      required
                      placeholder
                      plaintext
                      v-model="model.jenis_barang"
                    >
                    </b-form-input>
                    <!-- <span>
                      {{ pksLatest ? pksLatest.peserta.nama : null }}
                    </span> -->
                  </b-col>
                </b-row>
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-form-group
                label="Nama Peserta"
                label-for="nama"
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-input
                      id="nama"
                      name="nama"
                      required
                      placeholder
                      plaintext
                      v-model="model.nama"
                    >
                    </b-form-input>
                  </b-col>
                </b-row>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group
                label="Nama Barang"
                label-for="nama_barang"
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-input
                      id="nama_barang"
                      name="nama_barang"
                      required
                      placeholder
                      plaintext
                      v-model="model.nama_barang"
                    >
                    </b-form-input>
                    <!-- <span>
                      {{ pksLatest ? pksLatest.peserta.nama : null }}
                    </span> -->
                  </b-col>
                </b-row>
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-form-group
                label="NIK KTP"
                label-for="nik"
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-input
                      id="nik"
                      name="nik"
                      required
                      placeholder
                      plaintext
                      v-model="model.nik"
                    >
                    </b-form-input>
                  </b-col>
                </b-row>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group
                label="Nama Usaha"
                label-for="nama_usaha"
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-input
                      id="nama_usaha"
                      name="nama_usaha"
                      required
                      placeholder
                      plaintext
                      v-model="model.nama_usaha"
                    >
                    </b-form-input>
                    <!-- <span>
                      {{ pksLatest ? pksLatest.peserta.nama : null }}
                    </span> -->
                  </b-col>
                </b-row>
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-form-group
                label="NIK KK"
                label-for="kk"
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-input
                      id="kk"
                      name="kk"
                      required
                      placeholder
                      plaintext
                      v-model="model.kk"
                    >
                    </b-form-input>
                  </b-col>
                </b-row>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group
                label="Alamat Usaha"
                label-for="alamat_usaha"
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-input
                      id="alamat_usaha"
                      name="alamat_usaha"
                      required
                      placeholder
                      plaintext
                      :value="
                        model.alamat_usaha
                          ? model.alamat_usaha
                          : 'Belum isi alamat usaha'
                      "
                    >
                    </b-form-input>
                    <!-- <span>
                      {{ pksLatest ? pksLatest.peserta.nama : null }}
                    </span> -->
                  </b-col>
                </b-row>
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-form-group
                label="Mulai"
                label-for="mulai"
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-input
                      id="mulai"
                      name="mulai"
                      required
                      placeholder
                      plaintext
                      v-model="model.mulai"
                    >
                    </b-form-input>
                  </b-col>
                </b-row>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group
                label="Penyelenggara"
                label-for="penyelenggara"
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-input
                      id="penyelenggara"
                      name="penyelenggara"
                      required
                      placeholder
                      plaintext
                      v-model="model.penyelenggara"
                    >
                    </b-form-input>
                    <!-- <span>
                      {{ pksLatest ? pksLatest.peserta.nama : null }}
                    </span> -->
                  </b-col>
                </b-row>
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-form-group
                label="Selesai"
                label-for="selesai"
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-input
                      id="selesai"
                      name="selesai"
                      required
                      placeholder
                      plaintext
                      v-model="model.selesai"
                    >
                    </b-form-input>
                  </b-col>
                </b-row>
              </b-form-group>
            </b-col>
            <b-col></b-col>
          </b-row>
        </div>
      </b-card-body>
    </b-card>
    <b-card>
      <h3 class="card-title" slot="header">Penilaian</h3>
      <b-card-body>
        <b-form @submit.prevent="onSubmit" class="monitoring-form">
          <!-- :novalidate="true" -->
          <b-form-group
            label="Nama Petugas"
            label-for="nama_petugas"
            :label-cols="3"
          >
            <b-form-input
              id="nama_petugas"
              name="nama_petugas"
              v-model="forms.nama_petugas"
              v-validate="'required'"
              data-vv-name="nama_petugas"
              data-vv-as="Nama Petugas"
              data-vv-delay="600"
              required
              autocomplete="off"
            >
            </b-form-input>
          </b-form-group>
          <b-form-group
            label="Ponsel Petugas"
            label-for="ponsel_petugas"
            :label-cols="3"
          >
            <b-form-input
              id="ponsel_petugas"
              name="ponsel_petugas"
              type="number"
              v-model="forms.ponsel_petugas"
              v-validate="'required'"
              data-vv-name="ponsel_petugas"
              data-vv-as="Ponsel Petugas"
              data-vv-delay="600"
              required
              autocomplete="off"
            >
            </b-form-input>
          </b-form-group>
          <b-form-group
            label="Unit Kerja"
            label-for="unit_kerja"
            :label-cols="3"
          >
            <b-form-input
              id="unit_kerja"
              name="unit_kerja"
              v-model="forms.unit_kerja"
              v-validate="'required'"
              data-vv-name="unit_kerja"
              data-vv-as="Unit Kerja"
              data-vv-delay="600"
              required
              autocomplete="off"
            >
            </b-form-input>
          </b-form-group>
          <b-form-group
            label="Gelombang Monitoring"
            label-for="gelombang_monitoring"
            :label-cols="3"
          >
            <b-form-input
              id="gelombang_monitoring"
              name="gelombang_monitoring"
              v-model="forms.gelombang_monitoring"
              type="number"
              v-validate="'required'"
              data-vv-name="gelombang_monitoring"
              data-vv-as="Gelombang Monitoring"
              data-vv-delay="600"
              required
              autocomplete="off"
            >
            </b-form-input>
          </b-form-group>
          <b-form-group label="Jumlah" label-for="jumlah" :label-cols="3">
            <b-form-input
              id="jumlah"
              name="jumlah"
              type="number"
              v-model="forms.jumlah"
              v-validate="'required'"
              data-vv-name="jumlah"
              data-vv-as="Jumlah"
              data-vv-delay="600"
              required
              autocomplete="off"
            >
            </b-form-input>
          </b-form-group>
          <b-form-group
            label="Tanggal Kunjungan"
            label-for="tanggal_kunjungan"
            :label-cols="3"
          >
            <b-input-group>
              <p-datetimepicker
                id="tanggal_kunjungan"
                name="tanggal_kunjungan"
                :config="configDate"
                v-model="forms.tanggal_kunjungan"
                class="mr-auto"
                v-validate="'required'"
                data-vv-name="tanggal_kunjungan"
                data-vv-as="Tamggal Mulai"
                data-vv-delay="600"
                :class="{
                  'is-invalid': errors.has('tanggal_kunjungan'),
                }"
                required
              ></p-datetimepicker>
              <b-input-group-append>
                <b-input-group-text data-toggle>
                  <i class="fe fe-calendar"></i>
                </b-input-group-text>
                <b-input-group-text data-clear>
                  <i class="fe fe-x-circle"></i>
                </b-input-group-text>
              </b-input-group-append>
            </b-input-group>
            <invalid-feedback
              :error="errors.first('tanggal_kunjungan')"
            ></invalid-feedback>
          </b-form-group>
          <b-form-group
            label="Foto  Monitoring"
            label-for="image_monitoring"
            :label-cols="3"
            :feedback="feedback('image_monitoring')"
          >
            <b-input class="hide-me" :required="!imagePreview"></b-input>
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
          <template v-if="!loading">
            <template v-for="(ref, key) in pertanyaans">
              <div class="fs-md" :key="key">
                <template v-if="ref.jenis_jawaban == 'radio'">
                  <b-form-group :label-cols="3">
                    <template slot="label">
                      <div class="lg">
                        {{ `${ref.pertanyaan}` }}
                      </div>
                    </template>

                    <b-form-radio-group
                      :id="`${ref.id}`"
                      :name="`${ref.id}`"
                      v-model="jawaban[ref.id]"
                      :options="parsingOpt(ref.pilihan)"
                      v-validate="'required'"
                      :data-vv-name="`${ref.id}`"
                      :data-vv-as="ref.pertanyaan"
                      required
                      :class="{
                        'is-invalid': errors.has(`${ref.id}`),
                      }"
                    >
                    </b-form-radio-group>
                    <!-- <invalid-feedback
                      :error="errors.first(`${ref.field}`)"
                    ></invalid-feedback> -->
                  </b-form-group>
                  <template v-if="ref.is_catatan == 1">
                    <b-form-group :label-cols="3">
                      <template slot="label">
                        <div class="lg">Catatan</div>
                      </template>
                      <b-form-textarea
                        :id="`${ref.id}`"
                        :name="`${ref.id}`"
                        v-model="catatan[ref.id]"
                        autocomplete="off"
                      ></b-form-textarea>
                    </b-form-group>
                  </template>
                </template>
                <template v-if="ref.jenis_jawaban == 'text'">
                  <b-form-group :label-cols="3">
                    <template slot="label">
                      <div class="lg">
                        {{ `${ref.pertanyaan}` }}
                      </div>
                    </template>
                    <b-form-textarea
                      :id="`${ref.id}`"
                      v-model="jawaban[ref.id]"
                      rows="3"
                      max-rows="4"
                      v-validate="'required'"
                      :data-vv-name="`${ref.id}`"
                      :data-vv-as="ref.pertanyaan"
                      required
                      :class="{
                        'is-invalid': errors.has(`${ref.id}`),
                      }"
                    ></b-form-textarea>
                    <invalid-feedback
                      :error="errors.first(`${ref.id}`)"
                    ></invalid-feedback>
                  </b-form-group>
                </template>
              </div>
            </template>
          </template>
          <template v-else>
            <div class="text-center p-3">Memuat data...</div>
          </template>
          <div class="d-flex justify-content-between mx-2">
            <b-button variant="danger" size="md" @click="$emit('onBack')">
              <i class="fe fe-chevron-left mr-1"></i>Kembali
            </b-button>
            <b-button variant="success" size="md" type="submit">
              Simpan
            </b-button>
          </div>
        </b-form>
      </b-card-body>
    </b-card>
  </div>
</template>

<script>
import form from '../../../../mixins/form'
import moment from 'moment'
import ImageCropper from '@/backend/components/ImageCropper'

export default {
  name: 'FormMonitoringBantuanUsaha',
  components: { ImageCropper },
  mixins: [form],
  data() {
    return {
      loading: false,
      pertanyaans: null,
      image: null,
      imagePreview: null,
      image_monitoring: null,
      model: {
        id: null,
        bantuan_usaha_id: null,
        nik: null,
        kk: null,
        nama: null,
        ponsel: null,
        nama_usaha: null,
        jenis_usaha: null,
        alamat_usaha: null,
        kode_barang: null,
        nama_pelatihan: null,
        nama_barang: null,
        tahun: null,
        jenis_barang: null,
        kode_bantuan: null,
        tanggal_pemberian: null,
        mulai: null,
        selesai: null,
        lokasi: null,
        penyelenggara: null,
        slug_path: null,
      },
      forms: {
        nama_petugas: null,
        ponsel_petugas: null,
        unit_kerja: null,
        gelombang_monitoring: null,
        tanggal_kunjungan: null,
        jumlah: null,
      },
      jawaban: {},
      catatan: {},
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        onChange: function (seleinstctedDates, dateStr, instance) {
          instance.close()
        },
      },
    }
  },
  watch: {
    image: function (n, o) {
      if (n) {
        this.imagePreview = n.inputURL
      }
    },
  },
  created() {
    this.fetchData()
    this.fetchPertanyaan()
    this.imagePreview = '/images/placeholder-landscape.png'
  },
  methods: {
    async onSubmit() {
      let vm = this
      let params = {
        slug_path: vm.model.slug_path,
      }
      const datas = [vm.forms, vm.jawaban, vm.catatan]
      let action = this.$app.route(
        'admin.monitoring-bantuan-usaha.proses-monitoring',
        params
      )
      let frm = this.$app.objectToFormData(datas)

      if (this.image) {
        frm.append(
          'image_hasil_monitoring',
          this.image.output,
          this.image.output.name
        )
      }
      let question = `Proses Monitoring Bantuan Usaha<br>`

      let confirmation = await vm.$app.swal({
        title: 'Apakah anda yakin?',
        html: question,
        type: 'question',
        showCancelButton: true,
        cancelButtonText: 'Tidak',
        cancelButtonColor: '#cd201f',
        confirmButtonText: 'Ya.',
      })

      if (confirmation.value) {
        try {
          vm.loading = true
          let { data } = await this.$http.post(action, frm)

          vm.$app.noty[data.status](data.message)
          if (data.status == 'success') {
            router.push({ url: '/monitoring-bantuan-usaha-peserta' })
            // router.go(-1)
          } else {
            router.go(-1)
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
    },
    async onProcess(result) {
      this.image = result
    },
    parsingOpt(item) {
      var test = item.split(',')
      var js = JSON.stringify(test)

      return JSON.parse(js)
    },
    async fetchData() {
      let vm = this
      let kodeBantuan = vm.$root._route.params.kodeBantuan
      let kodeBarang = vm.$root._route.params.kodeBarang
      vm.loading = true
      try {
        let { data } = await vm.$http.get(
          vm.$app.route('admin.monitoring-bantuan-usaha.get-peserta', {
            kode_bantuan: kodeBantuan,
            kode_barang: kodeBarang,
          })
        )
        Object.keys(data.data[0]).forEach((key) => {
          if (key in this.model) {
            this.model[key] = data.data[0][key]
          }
        })
        if (data.status == 'error') {
          this.$app.error(data.message)
        }
      } catch (error) {
        this.$app.error(error)
      }
      this.loading = false
    },
    async fetchPertanyaan() {
      let vm = this
      vm.loading = true

      const url = vm.$app.route('admin.monitoring-bantuan-usaha.get-pertanyaan')

      let { data } = await vm.$http.get(url)
      let res = data
      vm.pertanyaans = res

      vm.loading = false
    },
    format(value, event) {
      return moment(value).format('D MMMM YYYY')
    },
  },
}
</script>

<style>
.hide-me {
  display: none;
}
</style>
<style lang="scss">
.monitoring-form {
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
