<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit" enctype="multipart/form-data" :novalidate="true" class="kurasi-form">
      <b-row>
        <b-col xl="12" class="mx-auto">
          <b-card>
            <h3 class="card-title" slot="header">
              {{ isNew ? 'Tambah Kurasi' : 'Edit Kurasi' }}
            </h3>
            <b-form-group label="Nama Kurasi" label-for="nama_kurasi" :label-cols="3">
              <b-form-input
                id="nama_kurasi"
                name="nama_kurasi"
                v-model="model.nama_kurasi"
                v-validate="'required'"
                data-vv-name="nama_kurasi"
                data-vv-as="Nama Kurasi"
                data-vv-delay="600"
                required
                :class="{'is-invalid': errors.has('nama_kurasi')}"
                autocomplete="off">
              </b-form-input>
              <invalid-feedback :error="errors.first('nama_kurasi')"></invalid-feedback>
            </b-form-group>

            <b-form-group label="Jenis Kurasi" label-for="jenis_kurasi" :label-cols="3" class="radio-jenis-kurasi">
              <div class="w-50">
                <template v-for="(status, key) in jenisKurasi.options">
                  <b-form-radio
                    v-model="model.jenis_kurasi"
                    name="jenis-kurasi-radios"
                    :value="status.value"
                    required
                    v-validate="'required'"
                    data-vv-name="jenis-kurasi-radios"
                    data-vv-as="Jenis Kurasi"
                    :key="key"
                  >
                    <span class="radio-content ripple">
                      <div class="desc">{{ status.text }}</div>
                      <div class="circle">
                        <i class="fe fe-check"></i>
                      </div>
                    </span>
                  </b-form-radio>
                </template>
              </div>
            </b-form-group>

            <b-form-group
              label="Jenis Usaha"
              label-for="jenis_usaha_id"
              :label-cols="3"
              :feedback="feedback('jenis_usaha_id')"
            >
              <v-multiselect
                v-model="model.jenis_usaha_id"
                :options="jenisUsaha.options"
                :multiple="true"
                :close-on-select="true"
                :clear-on-select="false"
                :allow-empty="false"
                placeholder=""
                track-by="nama"
                label="nama"
                v-validate="'required'"
                name="jenis_usaha_id"
                data-vv-name="jenis_usaha_id"
                data-vv-as="Jenis Usaha"
                data-vv-delay="600"
                :class="{'is-invalid': errors.has('jenis_usaha_id')}"
                @search-change="onSearchJenisUsaha"
                required
              >
                <template slot="loading">
                  <ve-loading :active="jenisUsaha.loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
            </b-form-group>

            <b-form-group
              label="Nama Penyelenggara"
              label-for="penyelenggara"
              :label-cols="3">
              <b-input
                id="penyelenggara"
                name="penyelenggara"
                v-model="model.penyelenggara"
                required
                disabled
                autocomplete="off"
              ></b-input>
            </b-form-group>

            <b-form-group
              label="Banner"
              label-for="image_banner"
              :label-cols="3"
              :feedback="feedback('image_banner')"
            >
              <b-input class="hide-me" :required="!imagePreview"></b-input>
              <image-cropper
                size="md"
                quality="med"
                :aspect-ratio="3/4"
                @process="onProcess"
              >
                <b-img
                  class="image-preview"
                  style="aspect-ratio: 3 / 4"
                  fluid
                  :src="imagePreview"
                  variant="white"
                ></b-img>
              </image-cropper>
              <small class="text-muted">Rasio gambar 3 : 4</small>
            </b-form-group>

            <b-form-group
              label="Deskripsi Kurasi"
              label-for="deskripsi"
              :label-cols="3"
              :feedback="feedback('deskripsi')"
              :class="{'is-invalid': errors.has('deskripsi')}"
            >
              <p-richtexteditor
                name="deskripsi"
                v-model="model.deskripsi"
                :image-upload="false"
                v-validate="'required'"
                data-vv-name="deskripsi"
                data-vv-as="Deskripsi Kurasi"
                data-vv-delay="600"
              ></p-richtexteditor>
              <invalid-feedback :error="errors.first('deskripsi')"></invalid-feedback>
            </b-form-group>

            <b-row no-gutters>
              <b-col lg="3" md="3" sm="12">
                Jadwal
              </b-col>
              <b-col lg="4" md="4" sm="12">
                <b-form-group label="Mulai Pendaftaran" label-for="jadwal_pendaftaran_mulai">
                  <template slot="label">
                    <small><i class="fe fe-chevrons-down font-weight-bold"></i> Mulai Pendaftaran</small>
                  </template>
                  <b-input-group>
                    <p-datetimepicker
                      id="jadwal_pendaftaran_mulai"
                      name="jadwal_pendaftaran_mulai"
                      :config="configDate"
                      v-model="model.jadwal_pendaftaran_mulai"
                      class="col-10"
                      v-validate="'required'"
                      data-vv-name="jadwal_pendaftaran_mulai"
                      data-vv-as="Mulai Pendaftaran"
                      data-vv-delay="600"
                      :class="{'is-invalid': errors.has('jadwal_pendaftaran_mulai')}"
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
                  <invalid-feedback :error="errors.first('jadwal_pendaftaran_mulai')"></invalid-feedback>
                </b-form-group>
                <b-form-group label="Selesai Pendaftaran" label-for="jadwal_pendaftaran_selesai">
                  <template slot="label">
                    <small><i class="fe fe-chevrons-up font-weight-bold"></i> Selesai Pendaftaran</small>
                  </template>
                  <b-input-group>
                    <p-datetimepicker
                      id="jadwal_pendaftaran_selesai"
                      name="jadwal_pendaftaran_selesai"
                      :config="configDate"
                      v-model="model.jadwal_pendaftaran_selesai"
                      class="col-10"
                      v-validate="'required'"
                      data-vv-name="jadwal_pendaftaran_selesai"
                      data-vv-as="Selesai Pendaftaran"
                      data-vv-delay="600"
                      :class="{'is-invalid': errors.has('jadwal_pendaftaran_selesai')}"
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
                  <invalid-feedback :error="errors.first('jadwal_pendaftaran_selesai')"></invalid-feedback>
                </b-form-group>
              </b-col>
              <b-col lg="5" md="4" sm="12" class="pl-7">
                <b-form-group label="Mulai Kurasi" label-for="jadwal_pelaksanaan_mulai">
                  <template slot="label">
                    <small><i class="fe fe-chevrons-down font-weight-bold"></i> Mulai Kurasi</small>
                  </template>
                  <b-input-group>
                    <p-datetimepicker
                      id="jadwal_pelaksanaan_mulai"
                      name="jadwal_pelaksanaan_mulai"
                      :config="configDate"
                      v-model="model.jadwal_pelaksanaan_mulai"
                      class="col-10"
                      v-validate="'required'"
                      data-vv-name="jadwal_pelaksanaan_mulai"
                      data-vv-as="Jadwal Mulai"
                      data-vv-delay="600"
                      :class="{'is-invalid': errors.has('jadwal_pelaksanaan_mulai')}"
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
                  <invalid-feedback :error="errors.first('jadwal_pelaksanaan_mulai')"></invalid-feedback>
                </b-form-group>
                <b-form-group label="Selesai Kurasi" label-for="jadwal_pelaksanaan_selesai">
                  <template slot="label">
                    <small><i class="fe fe-chevrons-up font-weight-bold"></i> Selesai Kurasi</small>
                  </template>
                  <b-input-group>
                    <p-datetimepicker
                      id="jadwal_pelaksanaan_selesai"
                      name="jadwal_pelaksanaan_selesai"
                      :config="configDate"
                      v-model="model.jadwal_pelaksanaan_selesai"
                      class="col-10"
                      required
                      v-validate="'required'"
                      data-vv-name="jadwal_pelaksanaan_selesai"
                      data-vv-as="Jadwal Selesai"
                      data-vv-delay="600"
                      :class="{'is-invalid': errors.has('jadwal_pelaksanaan_selesai')}"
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
                  <invalid-feedback :error="errors.first('jadwal_pelaksanaan_selesai')"></invalid-feedback>
                </b-form-group>
              </b-col>
            </b-row>
            <b-form-group label="Lokasi" label-for="lokasi" :label-cols="3" description="Tempat penyelenggaraan acara">
              <b-form-input
                id="lokasi"
                name="lokasi"
                v-model="model.lokasi"
                required
                v-validate="'required'"
                data-vv-name="lokasi"
                data-vv-as="Lokasi"
                data-vv-delay="600"
                :class="{'is-invalid': errors.has('lokasi')}"
                autocomplete="off"></b-form-input>
              <invalid-feedback :error="errors.first('lokasi')"></invalid-feedback>
            </b-form-group>
            <b-form-group label="Nama Penanggung Jawab" label-for="penanggung_jawab" :label-cols="3" description="Penanggung jawab event">
              <b-form-input
                id="penanggung_jawab"
                name="penanggung_jawab"
                v-model="model.penanggung_jawab"
                required
                v-validate="'required'"
                data-vv-name="penanggung_jawab"
                data-vv-as="Nama Penanggung Jawab"
                data-vv-delay="600"
                :class="{'is-invalid': errors.has('penanggung_jawab')}"
                autocomplete="off"></b-form-input>
              <invalid-feedback :error="errors.first('penanggung_jawab')"></invalid-feedback>
            </b-form-group>
            <b-form-group label="No. HP Penanggung Jawab" label-for="phone_penanggung_jawab" :label-cols="3" description="Nomor HP penanggung jawab event">
              <b-form-input
                id="phone_penanggung_jawab"
                name="phone_penanggung_jawab"
                v-model="model.phone_penanggung_jawab"
                required autocomplete="off"
                v-validate="'required'"
                data-vv-name="phone_penanggung_jawab"
                data-vv-as="No. HP Penanggung Jawab"
                data-vv-delay="600"
                :class="{'is-invalid': errors.has('phone_penanggung_jawab')}"
                v-mask="'#############'"></b-form-input>
              <invalid-feedback :error="errors.first('phone_penanggung_jawab')"></invalid-feedback>
            </b-form-group>

            <b-form-group label="Kasi Dinas" label-for="kasatpel" :label-cols="3" description="Kasatpel yang memvalidasi kurasi">
              <v-multiselect
                v-model="model.kasatpel"
                :options="kasatpel.options"
                :option-height="104"
                :multiple="false"
                :close-on-select="true"
                placeholder=""
                track-by="nama"
                label="nama"
                name="kasatpel"
                v-validate="'required'"
                data-vv-name="kasatpel"
                data-vv-as="Kasatpel"
                data-vv-delay="600"
                :class="{'is-invalid': errors.has('kasatpel')}"
                @search-change="onSearchKasatpel"
              >
                <template slot="loading">
                  <ve-loading :active="kasatpel.loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="singleLabel" slot-scope="props">
                  <span class="option__desc">
                    <div class="option__title">{{ props.option.nama }}</div>
                    <div class="option__small">{{ props.option.skpd ? props.option.skpd.nama : null }}</div>
                  </span>
                </template>
                <template slot="option" slot-scope="props">
                  <div class="option__desc">
                    <div class="option__title">{{ props.option.nama }}</div>
                    <div class="option__small">{{ props.option.skpd ? props.option.skpd.nama : null }}</div>
                  </div>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
              <invalid-feedback :error="errors.first('kasatpel')"></invalid-feedback>
            </b-form-group>

            <b-form-group label="Pendamping Dinas" label-for="pendamping" :label-cols="3" description="Pendamping Kurasi">
              <v-multiselect
                v-model="model.pendamping"
                :options="pendamping.options"
                :multiple="false"
                :close-on-select="true"
                placeholder=""
                track-by="nama"
                label="nama"
                v-validate="'required'"
                data-vv-name="pendamping"
                data-vv-as="Pendamping"
                data-vv-delay="600"
                :class="{'is-invalid': errors.has('pendamping')}"
                @search-change="onSearchPendamping"
              >
                <template slot="loading">
                  <ve-loading :active="pendamping.loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="singleLabel" slot-scope="props">
                  <span class="option__desc">
                    <div class="option__title">{{ props.option.nama }}</div>
                    <div class="option__small">{{ props.option.skpd ? props.option.skpd.nama : null }}</div>
                  </span>
                </template>
                <template slot="option" slot-scope="props">
                  <div class="option__desc">
                    <div class="option__title">{{ props.option.nama }}</div>
                    <div class="option__small">{{ props.option.skpd ? props.option.skpd.nama : null }}</div>
                  </div>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
              <invalid-feedback :error="errors.first('pendamping')"></invalid-feedback>
            </b-form-group>

            <b-row slot="footer">
              <b-col md class="text-center">
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  variant="danger"
                  class="mr-1"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
                <!-- v-if="this.$app.user.can('Manage Kurasi')" -->
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  :disabled="loading"
                >{{ isNew ? 'Simpan' : 'Update' }}</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import form from '@/backend/mixins/form'
import _ from 'lodash'
import moment from 'moment'
import ImageCropper from '@/backend/components/ImageCropper'
let URL = window.URL || window.webkitURL

export default {
  name: 'KurasiForm',
  components: {ImageCropper},
  mixins: [form],
  data() {
    let vm = this
    return {
      loading: false,
      loadingKasatpel: false,
      loadingPendamping: false,
      loadPenyelenggara: false,
      loadJenisPemasaran: false,
      penyelenggaraLain: false,
      jenisPemasaranLain: false,
      listPath: '/kurasi',
      modelName: 'record',
      image_banner: null,
      selectedJenis: 3,
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        // dateFormat: 'd-m-Y H:i',
        onChange: function(selectedDates, dateStr, instance) {
          instance.close()
        }
      },
      jenisKurasi: {
        options: [
          {text:'Tertutup', value: 1},
          {text:'Terbuka', value: 2}
        ],
        loading: false
      },
      jenisUsaha: {
        options: [],
        loading: false
      },
      kasatpel: {
        options: [],
        loading: false
      },
      pendamping: {
        options: [],
        loading: false
      },
      image: null,
      imagePreview: null,
      model: {
        nama_kurasi: null,
        penyelenggara: null,
        penyelenggara_id: null,
        deskripsi: null,
        jenis_usaha_id: null,
        jadwal_pendaftaran_mulai: null,
        jadwal_pendaftaran_selesai: null,
        jadwal_pelaksanaan_mulai: null,
        jadwal_pelaksanaan_selesai: null,
        lokasi: null,
        penanggung_jawab: null,
        phone_penanggung_jawab: null,
        kasatpel_id: null,
        pendamping_id: null,
        created_by: null,
        jenis_kurasi: 1, //1:Tertutup, 2:Terbuka
        image_banner: null,
        image: null,
        thumbnail_image_path: null,
        has_image_banner: false,
      },
    }
  },
  watch: {
    'image': function(n, o) {
      if(n) {
        this.imagePreview = n.inputURL
      }
    },
    'model.jadwal_pendaftaran_selesai': function(n, o) {
      if (this.pending || this.loading) return
      let tgl = moment(n, 'YYYY-MM-DD');
      if (this.isEmptyObject(this.model.jadwal_pendaftaran_mulai)) {
        this.setMulaiPendaftaran(n)
        this.setSelesaiPendaftaran(n)
        return
      }
      if (tgl.isBefore(moment(this.model.jadwal_pendaftaran_mulai, 'YYYY-MM-DD'))) {
        this.setSelesaiPendaftaran(o)
        this.$app.alert.warning(
          'Selesai Pendaftaran Harus Lebih Akhir dari Mulai Pendaftaran!'
        )
      }else{
        this.setSelesaiPendaftaran(n)
      }
    },
    'model.jadwal_pendaftaran_mulai': function(n, o) {
      if (this.pending || this.loading) return
      if (this.isEmptyObject(this.model.jadwal_pendaftaran_selesai)) {
        this.setMulaiPendaftaran(n)
        this.setSelesaiPendaftaran(n)
        return
      }
      if (moment(n, 'YYYY-MM-DD').isAfter(moment(this.model.jadwal_pendaftaran_selesai, 'YYYY-MM-DD'))) {
        this.setMulaiPendaftaran(o)
        this.$app.alert.warning(
          'Mulai Pendaftaran Harus Lebih Awal dari Selesai Pendaftaran!'
        )
      }else{
        this.setMulaiPendaftaran(n)
      }
    },
    'model.jadwal_pelaksanaan_selesai': function(n, o) {
      if (this.pending || this.loading) return
      let tgl = moment(n, 'YYYY-MM-DD');
      if (this.isEmptyObject(this.model.jadwal_pelaksanaan_mulai)) {
        this.setMulai(n)
        this.setSelesai(n)
        return
      }
      if (tgl.isBefore(moment(this.model.jadwal_pelaksanaan_mulai, 'YYYY-MM-DD'))) {
        this.setSelesai(o)
        this.$app.alert.warning(
          'Selesai Kurasi Harus Lebih Akhir dari Tanggal Mulai!'
        )
      }else{
        this.setSelesai(n)
      }
    },
    'model.jadwal_pelaksanaan_mulai': function(n, o) {
      if (this.pending || this.loading) return

      if (moment(n, 'YYYY-MM-DD').isBefore(moment(this.model.jadwal_pendaftaran_selesai, 'YYYY-MM-DD'))) {
        this.setMulai(o)
        this.$app.alert.warning(
          'Mulai Kurasi Harus Lebih Akhir dari Selesai Pendaftaran!'
        )
        return
      }

      if (this.isEmptyObject(this.model.jadwal_pelaksanaan_selesai)) {
        this.setMulai(n)
        this.setSelesai(n)
        return
      }

      if (moment(n, 'YYYY-MM-DD').isAfter(moment(this.model.jadwal_pelaksanaan_selesai, 'YYYY-MM-DD'))) {
        this.setMulai(o)
        this.$app.alert.warning(
          'Mulai Kurasi Harus Lebih Awal dari Tanggal Selesai!'
        )
      }else{
        this.setMulai(n)
      }
    },
    'kasatpel.options':function(n, o) {
      if(!this.isNew) {
        this.model.kasatpel = _.find(n, {id:this.model.kasatpel_id})
      }
    },
    'pendamping.options':function(n, o) {
      if(!this.isNew) {
        this.model.pendamping = _.find(n, {id:this.model.pendamping_id})
      }
    }
  },
  async created() {
    this.setPenyeleggara()
    if(this.isNew) {
      this.imagePreview = '/images/placeholder-portrait.png'
    }
  },
  methods: {
    async setPenyeleggara() {
      this.model.penyelenggara = this.$app.profil.nama_skpd
      this.model.penyelenggara_id = this.$app.profil.skpd.id
    },
    async onProcess(result) {
      this.image = result
    },
    addDays(days) {
      var date = new Date();
      date.setDate(date.getDate() + days);
      return date;
    },
    onChangeImage(e) {
      if (! e) return
      if (! URL) return
      this.imagePreview = URL.createObjectURL(e)
    },
    onModelChanged() {
      this.imagePreview = this.model.has_image_banner ? this.model.image_banner : '/images/placeholder-landscape.png'
    },
    async fetchData() {
      this.loading = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.kurasi.show`, {
              [this.modelName]: this.id
            })
          )
          let res = data.data

          Object.keys(res).forEach(key => {
            if (key in this.model) {
              this.model[key] = res[key]
            }
          })
        }
        await this.onSearchKasatpel(null,true,1)
        await this.onSearchPendamping(null,true,2)
        // await this.onSearchPenyelenggara(null,true)
        await this.onSearchJenisUsaha(null,true)

        if (!this.isNew) {
          // this.model.jenis_usaha_id = _.find(this.jenisUsaha.options, {id:this.model.jenis_usaha_id})
          // console.log(this.jenisUsaha.options);
          // console.log(this.model.jenis_usaha_id);
          this.onModelChanged()
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    async beforeSubmit() {
      this.model.created_by = this.model.created_by.nrk

      this.model.kasatpel = {
        id:this.model.kasatpel.id,
        nama:this.model.kasatpel.nama
      }
      this.model.pendamping = {
        id:this.model.pendamping.id,
        nama:this.model.pendamping.nama
      }
    },
    async onSubmit() {
      let isSuccess = await this.$validator.validate()
      if(!isSuccess) return false

      if (!this.isNew) {
        this.beforeSubmit()
      }

      this.loading = true

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.kurasi.store')
        : this.$app.route('admin.kurasi.update', {
            [this.modelName]: this.id
          })
      let formData = this.$app.objectToFormData(this.model)
      // console.log(this.image);

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      if(this.image) {
        formData.append('image_banner', this.image.output, this.image.output.name)
      }

      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          // router.push({name: 'event_stakeholder', params: {id: data.data.slug_path}})
          router.go(-1)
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
    },
    deleteFileUpload() {
      this.$refs.upload.reset()
      this.model.file_url = null
      this.model.image_url = null
      this.model.has_upload = false
    },
    onSearchKasatpel(search, loading, type) {
      this.searchKasatpel(loading, search, this, type)
    },
    searchKasatpel: _.debounce((loading, search, vm, type) => {
      let condition = type === 1 ? 'kasatpel' : 'pendamping'
      let cari = search === true ? null : search
      vm[condition].loading = true
      vm.$http
        .get(vm.$app.route(`admin.kurasi.search-kasi-or-pendamping`, {search:cari, tugas_code:type}))
        .then(res => {
          vm[condition].options = res.data.items
          return res.data.items
        })
        .catch(error => {})
        .finally(() => {
          vm[condition].loading = false
        })
    }, 350),
    onSearchPendamping(search, loading, type) {
      this.searchPendamping(loading, search, this, type)
    },
    searchPendamping: _.debounce((loading, search, vm, type) => {
      let condition = type === 1 ? 'kasatpel' : 'pendamping'
      let cari = search === true ? null : search
      vm[condition].loading = true
      vm.$http
        .get(vm.$app.route(`admin.kurasi.search-kasi-or-pendamping`, {search:cari, tugas_code:type}))
        .then(res => {
          vm[condition].options = res.data.items
          return res.data.items
        })
        .catch(error => {})
        .finally(() => {
          vm[condition].loading = false
        })
    }, 350),
    onSearchPenyelenggara(search, loading) {
      // loading(true)
      this.searchPenyelenggara(loading, search, this)
    },
    searchPenyelenggara: _.debounce((loading, search, vm) => {
      let cari = search === true ? null : search
      vm.loadPenyelenggara = true
      vm.$http
        .get(vm.$app.route('admin.event-stakeholder.search-skpd', {search : cari}))
        .then(res => {
          vm.penyelenggara = res.data.items
          return res.data.items
        })
        .catch(error => {})
        .finally(() => {
          // loading(false)
          vm.loadPenyelenggara = false
        })
    }, 350),
    startSearchPenyelenggara() {
      this.onSearchPenyelenggara('', () => {})
    },
    onSearchJenisUsaha(search, loading) {
      this.searchJenisUsaha(loading, search, this)
    },
    searchJenisUsaha: _.debounce((loading, search, vm) => {
      let cari = search === true ? null : search
      vm.jenisUsaha.loading = true
      vm.$http
        .get(vm.$app.route('admin.kurasi.all-kriteria', {search : cari}))
        .then(res => {
          vm.jenisUsaha.options = res.data.data
          return res.data
        })
        .catch(error => {})
        .finally(() => {
          // loading(false)
          vm.jenisUsaha.loading = false
        })
    }, 350),
    startSearchJenisUsaha() {
      this.onSearchJenisUsaha('', () => {})
    },
    setSelesai(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.jadwal_pelaksanaan_selesai = tgl
      })
    },
    setMulai(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.jadwal_pelaksanaan_mulai = tgl
      })
    },
    clearMulai() {
      let vm = this
      vm.model.jadwal_pelaksanaan_mulai = null
    },
    clearSelesai() {
      let vm = this
      vm.model.jadwal_pelaksanaan_selesai = null
    },
    setSelesaiPendaftaran(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.jadwal_pendaftaran_selesai = tgl
      })
    },
    setMulaiPendaftaran(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.jadwal_pendaftaran_mulai = tgl
      })
    },
    clearMulaiPendaftaran() {
      let vm = this
      vm.model.jadwal_pendaftaran_mulai = null
    },
    clearSelesaiPendaftaran() {
      let vm = this
      vm.model.jadwal_pendaftaran_selesai = null
    },
  }
}
</script>

<style>
  .style-chooser .dropdown-toggle {
    border-radius: .2rem !important;
    line-height: 1.5 !important;
    border: 1px solid rgba(0, 40, 100, 0.12) !important;
  }
  .multiselect__clear {
    position: absolute;
    right: 41px;
    height: 40px;
    width: 40px;
    display: block;
    cursor: pointer;
    z-index: 2;
  }
  .multiselect__select:before {
    z-index: 1 !important;
  }
  .multiselect__clear:before, .multiselect__clear:after {
    content: "";
    display: block;
    position: absolute;
    width: 3px;
    height: 16px;
    background: #aaa;
    top: 12px;
    right: 4px;
    z-index: 1 !important;
  }
  .multiselect__clear:before {
    transform: rotate(45deg)
  }
  .multiselect__clear:after {
    transform: rotate(-45deg)
  }
  .tags-input {
    max-width: 100% !important;
  }
  .tags-input .ti-input {
    border: 1px solid rgba(0, 40, 100, 0.12) !important;
    border-radius: 3px !important;
  }
  .hide-me {
    display: none;
  }
  .lainnya:hover {
    background: #41b883;
    outline: none;
    color: #fff;
  }
</style>

<style lang="scss">
.multiselect {
  &.is-invalid {
    .multiselect__tags {
      border: 1px solid #cd201f;
    }
  }
}

.is-invalid {
  .custom-file-label {
    border: 1px solid #cd201f;
  }
  .ck{
    &.ck-editor {
      border: 1px solid #cd201f;
      border-radius: 3px;
   }
   &.ck-toolbar, &.ck-editor__editable_inline {
     border: none;
   }
  }
}

.ck {
  &.ck-toolbar {
    border-color: rgba(0, 40, 100, 0.12);
  }
  &.ck-editor__editable_inline {
    border-color: rgba(0, 40, 100, 0.12);
    border-top: none;
  }
  &.ck-editor__main>.ck-editor__editable:not(.ck-focused) {
    border-color: rgba(0, 40, 100, 0.12);
    border-top:none;
  }
  &.ck-editor__editable:not(.ck-editor__nested-editable).ck-focused {
    box-shadow: none;
    border-color: rgba(0, 40, 100, 0.12);
    border-top:none;
  }
}

@mixin option__desc {
  .option__desc {
    .option__small {
      margin-top: .1rem;
      font-size: .65rem;
      color: var(--secondary);
    }
  }
}
.multiselect__single {
  @include option__desc;
}
.multiselect__element {
  .multiselect__option {
    @include option__desc;
    &--highlight {
      .option__desc {
        .option__small {
          color: var(--white);
        }
      }
    }
  }
}
.kurasi-form {
  .image-preview {
      border-radius: .35rem;
      margin: .7rem 0;
      width: 200px;
      height: auto;
      transition: ease-in-out 0.3s;
      img {
        border-radius: .35rem;
        width: 350px;
        height: auto;
        &.image-cover {
          object-fit: cover;
          object-position: right top;
        }
      }
  }

  .radio-jenis-kurasi {
    width: 100%;
    margin-top: 5px;
    margin-bottom: 5px;
    .custom-radio {
      display: inline-flex;
      width: 50%;
      margin: 0;
      padding-left: 0;
      border: 1px solid hsl(0, 0%, 100%);
      .custom-control-input {
        border: 1px solid hsl(0, 0%, 100%);
        display: none;
        &:not(:disabled) ~ label {
          cursor: pointer;
        }
        &:disabled ~ label {
          color: hsla(150, 5%, 75%, 1);
          border-color: hsla(150, 5%, 75%, 1);
          box-shadow: none;
          cursor: not-allowed;
        }

        &:checked {
          &+label {
            .radio-content {
              color: rgba(var(--brand-color),1);
              background: rgba(var(--brand-color), .07);

              .desc {
                color: rgba(var(--brand-color), 1);
              }
              .circle {
                background: rgba(var(--brand-color), 1);
                i {
                  visibility:visible;
                }
              }
            }
          }
        }
      }
      .custom-control-label {
        margin: 0 8px 8px 0;
        width: 100%;
        .radio-content {
          position: relative;
          transition: all ease .3s;
          height: 100%;
          display: block;
          background: white;
          border-radius: 10px;
          padding: .7rem 1.5rem;
          text-align: center;
          border: 1px solid rgba(0, 40, 100, 0.12);
          // box-shadow: 0px 8px 12px -6px hsla(0, 0%, 0%, 0.1);
          text-align: left;
          font-size: .88rem;

          .desc {
            text-align: left;
            color: var(--dark);
            font-size: 1.1rem;
            font-weight: 600;
          }

          .circle {
            background: hsl(0, 0%, 93%);
            width: 22px;
            height: 22px;
            position: absolute;
            top: 10px;
            right: 10px;
            border-radius: 25px;
            text-align: center;

            i {
              visibility: hidden;
              color: var(--white);
              font-weight: 600;
              position: relative;
              top: 1.8px;
              @include for-size(phone-only) {
                position: relative;
                top: 2.6px;
              }
            }
          }
        }
        &::after, &::before {
          display: none;
        }
      }
    }
  }
}

</style>
