<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-form
    @submit.prevent="onSubmit"
    enctype="multipart/form-data"
    :novalidate="true"
    class="wuib-form"
    >
    <b-row class="justify-content-center">
      <b-col xl="12">
        <b-card>
          <h3 class="card-title" slot="header">{{ isNew ? 'Tambah Pelatihan' : 'Edit Pelatihan' }}</h3>
          <b-form-group label="SKPD Penyelenggara" label-for="skpd" :label-cols="3">
            <p v-if="!isEmptyObject(model.skpd)" class="border rounded p-3">{{ model.skpd.nama }}</p>
            <!-- <b-input class="hide-me" :required="!model.skpd"></b-input>
              <v-select2
              id="ceklis"
              label="nama"
              required
              v-model="model.skpd"
              :options="dataSkpd"
              @search="onSearchSkpd"
              @search:focus="startSearchSkpd"
              >
              <template slot="no-options">Ketik Nama SKPD</template>
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.nama }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.nama }}</div>
              </template>
            </v-select2>-->
          </b-form-group>
          <b-form-group
          label="Kelompok Sasaran"
          label-for="kelompok_sasaran"
          :label-cols="3"
          :feedback="feedback('kelompok_sasaran')"
          >
          <b-form-radio-group
          id="ks1"
          v-model="model.kelompok_sasaran"
          stacked
          :required="true"
          v-validate="'required'"
          :options="kelompokSasaran"
          name="kelompok_sasaran"
          :state="state('kelompok_sasaran')"
          >
        </b-form-radio-group>
      </b-form-group>
      
      <b-form-group
      label="Jenis Usaha"
      label-for="jenis_usaha"
      :label-cols="3"
      :feedback="feedback('jenis_usaha')"
      >
      <v-select2
      id="jenis_usaha"
      label="nama"
      required
      class="style-chooser p-0 col"
      v-model="model.jenis_usaha"
      :options="jenis_usaha"
      >
      <template slot="no-options">Pilih Jenis Usaha</template>
      <template slot="option" slot-scope="option">
        <div class="d-center">{{ option.nama }}</div>
      </template>
      <template slot="selected-option" slot-scope="option">
        <div class="selected d-center text-dark">{{ option.nama }}</div>
      </template>
    </v-select2>
  </b-form-group>
  <!-- <b-form-group
    label="Ceklis Dokumen"
    description="Daftar dokumen pemberkasan pendaftaran pelatihan yang harus dipenuhi oleh peserta"
    :label-cols="3"
    >
    <ul v-if="ceklis_dokumen !== undefined">
      <li
      v-for="(dok,index) in ceklis_dokumen"
      :key="dok.nama_dokumen"
      >{{ dok.nama_dokumen }}</li>
    </ul>
  </b-form-group>-->
  <!-- <b-form-group
    label="Jenis Pelatihan"
    label-for="validator"
    description="Jika Jenis Pelatihan Wirausaha maka verifikasi berkas pendaftaran oleh Pendamping, dan Non Wirausaha oleh Kasatpel."
    :label-cols="3"
    :feedback="feedback('validator')"
    >
    <b-form-radio-group id="validator" v-model="model.validator" name="validator">
      <b-form-radio value="pendamping"> Wirausaha</b-form-radio>
      <b-form-radio value="kasatpel"> Non Wirausaha</b-form-radio>
    </b-form-radio-group>
  </b-form-group>-->
  <b-form-group
  label="Nama Pelatihan"
  label-for="nama"
  :label-cols="3"
  :feedback="feedback('nama')"
  >
  <b-form-input
  id="nama"
  name="nama"
  required
  v-model="model.nama"
  :state="state('nama')"
  ></b-form-input>
</b-form-group>
<b-form-group
label="Lokasi Pelatihan"
label-for="lokasi"
:label-cols="3"
:feedback="feedback('lokasi')"
>
<b-form-input
id="lokasi"
name="lokasi"
required
v-model="model.lokasi"
:state="state('lokasi')"
></b-form-input>
</b-form-group>
<b-form-group
label="Keterangan"
label-for="keterangan"
:label-cols="3"
:feedback="feedback('keterangan')"
>
<b-form-textarea
id="keterangan"
name="keterangan"
v-model="model.keterangan"
required
:state="state('keterangan')"
:rows="5"
:max-rows="15"
></b-form-textarea>
</b-form-group>

<b-form-group
label="Banner Pelatihan"
label-for="image_banner"
:label-cols="3"
:feedback="feedback('image_banner')"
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
<!-- <b-form-group
  label="Ceklis Dokumen"
  label-for="ceklis"
  description="Daftar ceklis berkas pendaftaran pelatihan yang harus dipenuhi oleh peserta"
  :label-cols="3"
  :feedback="feedback('ceklis')"
  >
  <b-input class="hide-me" :required="!model.dokumen"></b-input>
  <v-select2
  id="ceklis"
  label="nama"
  required
  v-model="model.dokumen"
  :options="dataCeklis"
  @search="onSearchCeklis"
  >
  <template slot="no-options">Ketik...</template>
  <template slot="option" slot-scope="option">
    <div class="d-center">{{ option.nama }}</div>
  </template>
  <template slot="selected-option" slot-scope="option">
    <div class="selected d-center text-dark">{{ option.nama }}</div>
  </template>
</v-select2>
</b-form-group>-->
<h4 class="hr">Data Pemberkasan</h4>
<hr>
<b-form-group
label="Lokasi Pemberkasan"
label-for="berkas_lokasi"
:label-cols="3"
:feedback="feedback('berkas_lokasi')"
>
<b-form-input
id="berkas_lokasi"
name="berkas_lokasi"
required
v-model="model.berkas_lokasi"
:state="state('berkas_lokasi')"
></b-form-input>
</b-form-group>
<b-form-group
label="Mulai Pemberkasan"
label-for="berkas_mulai"
:label-cols="3"
>
<b-row>
  <b-col sm="6">
    <b-input class="hide-me" :required="!model.berkas_mulai"></b-input>
    <b-input-group>
      <p-datetimepicker
      id="berkas_mulai"
      name="berkas_mulai"
      :config="configDate"
      :disabled="isNew ? false : (formatCreatedDate(model.created_at) != currentYear ? true : false)"
      :required="true"
      v-validate="'required'"
      v-model="model.berkas_mulai"
      :state="state('berkas_mulai')"
      ></p-datetimepicker>
      <b-input-group-append>
        <b-input-group-text data-toggle>
          <i class="fe fe-calendar"></i>
        </b-input-group-text>
        <b-input-group-text
        data-clear
        v-if="isNew ? true : (formatCreatedDate(model.created_at) === currentYear ? true : false)"
        >
        <i class="fe fe-x-circle"></i>
      </b-input-group-text>
    </b-input-group-append>
  </b-input-group>
</b-col>
</b-row>
</b-form-group>
<b-form-group
label="Selesai Pemberkasan"
label-for="berkas_selesai"
:label-cols="3"
>
<b-row>
  <b-col sm="6">
    <b-input class="hide-me" :required="!model.berkas_selesai"></b-input>
    <b-input-group>
      <p-datetimepicker
      id="berkas_selesai"
      name="berkas_selesai"
      :config="configDate"
      :required="true"
      v-validate="'required'"
      :disabled="isNew ? false : (formatCreatedDate(model.created_at) != currentYear ? true : false)"
      v-model="model.berkas_selesai"
      :state="state('berkas_selesai')"
      ></p-datetimepicker>
      <b-input-group-append>
        <b-input-group-text data-toggle>
          <i class="fe fe-calendar"></i>
        </b-input-group-text>
        <b-input-group-text
        data-clear
        v-if="isNew ? true : (formatCreatedDate(model.created_at) === currentYear ? true : false)"
        >
        <i class="fe fe-x-circle"></i>
      </b-input-group-text>
    </b-input-group-append>
  </b-input-group>
</b-col>
</b-row>
</b-form-group>
<b-form-group
label="Info Pemberkasan"
label-for="berkas_keterangan"
:label-cols="3"
:feedback="feedback('berkas_keterangan')"
>
<b-form-textarea
id="berkas_keterangan"
name="berkas_keterangan"
required
v-model="model.berkas_keterangan"
:state="state('berkas_keterangan')"
:rows="5"
:max-rows="15"
></b-form-textarea>
</b-form-group>
<b-row slot="footer">
  <b-col md>
    <b-button to="/pelatihan" exact variant="danger" size="sm">{{ $t('buttons.back') }}</b-button>
  </b-col>
  <!-- <b-col md>
    <b-button
    type="submit"
    variant="success"
    size="sm"
    class="float-right"
    :disabled="pending"
    v-if="isNew || this.$app.user.can('Manage Pelatihan SKPD')"
    >{{ isNew ? 'Save' : 'Update' }}</b-button>
  </b-col>-->
  <!-- <b-col md>
    <b-dropdown
    right
    split
    text="Simpan dan Input Angkatan"
    class="float-right"
    variant="success"
    size="sm"
    @click="afterSubmit = 'input_angkatan'; onSubmit()"
    :disabled="pending"
    v-if="isNew || this.$app.user.can('Manage Pelatihan SKPD')"
    >
    <b-dropdown-item @click="afterSubmit = 'selesai'; onSubmit()">Simpan dan Selesai</b-dropdown-item>
  </b-dropdown>
</b-col>-->
<b-col>
  <b-col md>
    <b-button
    type="submit"
    variant="success"
    size="sm"
    class="float-right mr-1"
    :disabled="pending"
    @click="afterSubmit = 'input_angkatan'"
    v-if="this.$app.user.can('Manage Pelatihan SKPD')"
    >{{ 'Tambah Angkatan' }}</b-button>
    <b-button
    type="submit"
    variant="success"
    size="sm"
    class="float-right mr-1"
    :disabled="pending"
    @click="afterSubmit = 'selesai'"
    v-if="!isNew && this.$app.user.can('Manage Pelatihan SKPD')"
    >{{ 'Selesai' }}</b-button>
  </b-col>
</b-col>
</b-row>
</b-card>
</b-col>
</b-row>
</b-form>
</div>
</template>

<script>
import form from '../../mixins/form'
import _ from 'lodash'
import moment from 'moment'
import ImageCropper from '@/backend/components/ImageCropper'

export default {
  name: 'PelatihanForm',
  components : { ImageCropper },
  mixins: [form],
  data() {
    return {
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        dateFormat: 'd-m-Y H:i',
        // commented by kikin 20190516 karena ketika ubah data tglnya jadi kosong
        onOpen: [
        function(selectedDates, dateStr, instance){
          this.set('minDate', 'today')
        },
        ],
      },
      loading: false,
      currentYear: '',
      // jenisPelatihan: [],
      ceklis_dokumen: null,
      dataCeklis: [],
      dataSkpd: [],
      kelompokSasaran: [],
      modelName: 'pelatihan',
      resourceRoute: 'pelatihan',
      listPath: '/pelatihan',
      afterSubmit: 'selesai',
      jenis_usaha: [],
      image: null,
      imagePreview: null,
      model: {
        skpd: null,
        // jenis: null,
        // dokumen: null,
        nama: null,
        lokasi: null,
        kelompok_sasaran: null,
        jenis_usaha: null,
        keterangan: null,
        berkas_mulai: null,
        berkas_selesai: null,
        berkas_lokasi: null,
        berkas_keterangan: null,
        created_at: null,
        image_banner: null,
        image: null,
        thumbnail_image_path: null,
        has_image_banner: false,
        // validator: 'pendamping'
      }
    }
  },
  watch: {
    'model.berkas_selesai': function(n, o) {
      if (this.pending || this.loading) return
      if (moment(n,'DD-MM-YYYY HH:mm').isBefore(moment(this.model.berkas_mulai,'DD-MM-YYYY HH:mm'))) {
        this.setSelesaiBerkas(o)
        this.$app.alert.warning(
        'Tanggal Selesai Pemberkasan Harus Lebih Akhir dari Tanggal Mulai!'
        )
      }
    },
    'model.berkas_mulai': function(n, o) {
      if (this.pending || this.loading) return
      if (this.model.berkas_selesai === null) this.model.berkas_selesai = n
      if (moment(n,'DD-MM-YYYY HH:mm').isAfter(moment(this.model.berkas_selesai,'DD-MM-YYYY HH:mm'))) {
        this.setMulaiBerkas(o)
        this.$app.alert.warning(
        'Tanggal Mulai Pemberkasan Harus Lebih Awal dari Tanggal Selesai!'
        )
      }
    },
    image: function(n, o) {
      if (n) {
        this.imagePreview = n.inputURL
      }
    }
  },
  async created() {
    if (this.isNew) {
      this.imagePreview = '/images/placeholder-landscape.png'
    }
    this.loading = true
    this.checkCreateDate()
    // await this.fetchData()
    
    // this.searchJenis(() => {}, '', this)
    // this.searchCeklis(() => {}, '', this)
    this.getJenisUsaha()
    let { data } = await this.$http.get(
    this.$app.route(`admin.kelompok-sasaran.all`)
    )
    
    if (this.isNew && this.$app.profil !== null) {
      this.model.skpd = this.$app.profil.skpd
    }
    
    this.kelompokSasaran = data.map(item => {
      return { text: item.nama, value: item.id, dokumen: item.dokumen }
    })
    
    this.loading = false
  },
  methods: {
    onSearchSkpd(search, loading) {
      loading(true)
      this.searchSkpd(loading, search, this)
    },
    searchSkpd: _.debounce((loading, search, vm) => {
      vm.$http
      .get(vm.$app.route('admin.skpd.search_all', { q: search }))
      .then(res => {
        vm.dataSkpd = res.data.items
        return res.data.items
      })
      .then(data => {
        vm.dataSkpd = data
      })
      .catch(error => {})
      .finally(() => {
        loading(false)
      })
    }, 350),
    startSearchSkpd() {
      this.onSearchSkpd('', () => {})
    },
    pilihKelompokSasaran(dat) {
      if (dat !== null) {
        this.ceklis_dokumen = dat.ceklis
      }
    },
    setSelesaiBerkas(tgl) {
      let vm = this
      this.$nextTick(() => {
        //using nextTick is necessary because new data was set then we revert back to old one
        vm.model.berkas_selesai = tgl
      })
      
    },
    setMulaiBerkas(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.berkas_mulai = tgl
      })
      
    },
    async onProcess(result) {
      this.image = result
    },
    onChangeImage(e) {
      if (!e) return
      if (!URL) return
      this.imagePreview = URL.createObjectURL(e)
    },
    
    onModelChanged() {
      this.imagePreview = this.model.has_image_banner
      ? this.model.image_banner
      : '/images/placeholder-landscape.png'

      this.pending = true
      var mulai = moment(this.model.berkas_mulai,'YYYY-MM-DD HH:mm').format('DD-MM-YYYY HH:mm')
      var selesai = moment(this.model.berkas_selesai,'YYYY-MM-DD HH:mm').format('DD-MM-YYYY HH:mm')
      
      this.model.berkas_mulai = mulai
      this.model.berkas_selesai = selesai
      this.pending = false
    },
    async onSubmit() {
      this.pending = true
      let router = this.$router
      let action = this.isNew
      ? this.$app.route(`admin.${this.resourceRoute}.store`)
      : this.$app.route(`admin.${this.resourceRoute}.update`, {
        [this.modelName]: this.id
      })
      
      let frm = new FormData()
      
      if (!this.isNew) {
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }
      
      let formData = this.$app.objectToFormData(this.model, frm)
      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }
      
      if (this.image) {
        formData.append(
        'image_banner',
        this.image.output,
        this.image.output.name
        )
      }
      
      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false
        
        if (data.status === 'success' && this.afterSubmit == 'input_angkatan') {
          this.$app.noty[data.status](data.message + ' Anda akan diarahkan ke form Input Angkatan Pelatihan.')
          router.push({ path: `/pelatihan/${data.model.slug_path}/angkatan/create` })
          return
        }
        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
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
    async getJenisUsaha() {
      try {
        let { data } = await this.$http.get(
        this.$app.route(`admin.event-peserta.get-jenis-usaha`)
        )
        
        this.jenis_usaha = data.items
        // if(!this.isNew){
          //   this.model.jenis_usaha = data.items
          // }
          
          return data.items
        } catch (error) {
          this.$app.error(error)
        }
      },
      async checkCreateDate() {
        var sysdate = await this.$http.get(this.$app.route('admin.peserta-indikator.getsysdate'))
        sysdate = moment(sysdate.data.date).format('Y')
        
        this.currentYear = sysdate
      },
      formatCreatedDate(date){
        var year = new Date(date);
        year = moment(year).format('Y');
        return year
      }
    }
  }
</script>

<style>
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
.style-chooser .dropdown-toggle {
  border-radius: .2rem !important;
  line-height: 1.5 !important;
  border: 1px solid rgba(0, 40, 100, 0.12) !important;
  padding: 1px 0 7px !important;
}
.shadow-none {
  -webkit-box-shadow: none !important;
  box-shadow: none !important;
  border: none !important;
}
</style>

<style lang="scss">
.wuib-form {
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
