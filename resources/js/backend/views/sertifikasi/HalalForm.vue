<template>
  <div>
    <b-row>
      <b-col cols="12">
        <b-alert show variant="info">
          <h4 class="alert-heading">
            <i class="fe fe-info-circle"></i>Informasi
          </h4>
          <p>
            Silahkan anda mengisi form pengajuan sertifikat dengan benar,
            lengkap dan sesuai dengan data yang anda miliki.
          </p>
          <hr />
          <p class="mb-0">
            *). Pilih Profil Usaha yang sudah di verifikasi oleh pendamping.
            <br />
            *). Pastikan Produk yang ingin diajukan produk yang sejenis.
            <br />
            *). Hanya bisa mengajukan salah satu usaha dan produk yang bersifat
            sama.
          </p>
        </b-alert>
      </b-col>
      <b-col lg="12">
        <b-card class="p-4">
          <template slot="header">
            <h4 class="card-title">
              Pengajuan Sertifikat {{ pengumuman.nama_fasilitasi }} -
              {{ pengumuman.nama }} Tahun : {{ pengumuman.tahun }}
            </h4>
          </template>
          <template v-if="pengumuman.nama_kegiatan == 492">
            <b-button
                type="button"
                size="sm"
                href="https://bit.ly/DokumenHakMerek2022"
                variant="primary"
                v-b-tooltip.hover
                title="Format Persyaratan"
                class="mr-1"
                target="_blank"
              >
                <i class="fe fe-download"> Download format persyaratan</i>
              </b-button>
          </template>
          <hr />

          <b-form-group label-cols="6" label="NIK KTP">
            <strong>{{ nik }}</strong>
          </b-form-group>

          <b-form-group label-cols="6" label="Nomor HP">
            <strong>{{ ponsel }}</strong>
          </b-form-group>
          <b-form-group label-cols="10" label="omset">
            <template slot="label">
              <h5 class="text-left">
                Jadwal Pendaftaran
              </h5>
            </template>
          </b-form-group>
          <b-form-group label-cols="6" label="Mulai">
            <strong>{{
              pengumuman.jadwal_pendaftaran_mulai | formatDateNoTime
            }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Selesai">
            <strong>{{
              pengumuman.jadwal_pendaftaran_mulai | formatDateNoTime
            }}</strong>
          </b-form-group>
        </b-card>
      </b-col>
      <b-col lg="12" md="12" sm="12" class="data-peserta">
        <b-card class="p-4"
          ><b-form
            ref="formPengajuan"
            @submit.prevent="ajukanSertifikasi"
            :nonvalidate="true"
          >
            <b-form-group label-cols="6">
              <b-form-group label-cols="6" label="Pilih Profil Usaha">
                <template slot="label">
                  Pilih Profil Usaha
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-select
                  v-model="selectedProfilUsaha"
                  value-field="id"
                  text-field="nama_komersil"
                  :options="profilUsaha"
                >
                </b-form-select>
              </b-form-group>
              <b-form-group label-cols="6" label="nib">
                <template slot="label">
                  Nomor NIB
                </template>
                <b-form-input
                  v-model="model.nomor_nib"
                  cols="1"
                  autocomplete="off"
                  required
                  disabled
                ></b-form-input>
                
              </b-form-group>
              <b-form-group label-cols="6" label="omset">
                <template slot="label">
                  Total Omset Per Tahun
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <!-- <b-form-input
                  v-model="model.omset"
                  cols="1"
                  autocomplete="off"
                  required
                  disabled
                ></b-form-input> -->
                <currency-input
                  class="form-control"
                  required
                  :decimal-length="0"
                  v-model="model.omset"
                  currency="IDR"
                  locale="id"
                  disabled
                >
                </currency-input>
              </b-form-group>
              <b-form-group label="Berkas NIB" label-for="upload" horizontal>
                    <b-form-file
                      accept="application/pdf, .docx"
                      v-model="surat_nib"
                      :state="Boolean(surat_nib)"
                      placeholder="Piih file surat bukti NIB..."
                      drop-placeholder="Drop file here..."
                      v-validate="'required'"
                      required
                    ></b-form-file>
                  </b-form-group>
              <template v-if="selectedProfilUsaha">
                <b-form-group>
                  <h5 class="text-header fw-bold">
                    Pilih Beberapa Produk Yang Ingin Anda Daftarkan Sertifikasi
                  </h5>
                </b-form-group>
                <b-form-group
                  label="Produk Usaha"
                  label-for="jenis_usaha_id"
                  :label-cols="3"
                >
                  <v-multiselect
                    v-model="model.id_produk"
                    :options="produkUsaha.data_produk"
                    :multiple="true"
                    :close-on-select="true"
                    :clear-on-select="false"
                    :allow-empty="false"
                    track-by="nama_produk"
                    label="nama_produk"
                    v-validate="'required'"
                    data-vv-delay="600"
                    required
                  >
                  </v-multiselect></b-form-group>
                </template>
                

              <template slot="label" v-for="(data, key) in pertanyaan">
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
                      <template v-if="model.ans[key] == 'PUNYA'">
                        <b-form-file
                          accept="application/jpg, .png"
                          v-model="model.upload_file[key]"
                          :id="`rad-${key}-${idx}`"
                          :name="`rad-${key}`"
                          :key="idx"
                          :state="Boolean(upload_file)"
                          placeholder="Piih file Desain Makanan"
                          drop-placeholder="Drop file here..."
                        ></b-form-file>
                      </template>
                      
                      <!-- <template v-if="data.is_catatan == true">
                      <b-form-textarea
                        v-model="model.detailCatatan[idx]"
                        required
                        placeholder="Isikan Catatan Disini"
                        v-validate="'required'"
                        data-vv-name="catatan"
                        data-vv-as="catatan"
                      ></b-form-textarea>
                    </template> -->
                    </template>
                  </b-form-group>

                  <template v-if="data.jenis_jawaban == 'text'">
                    <template>
                      <b-form-textarea
                        v-model="model.ans[key]"
                        required
                        placeholder="Isikan Catatan Disini"
                        v-validate="'required'"
                        data-vv-name="catatan"
                        data-vv-as="catatan"
                      ></b-form-textarea>
                    </template>
                    <template v-if="data.is_catatan == true">
                      <b-form-textarea
                        v-model="model.data[key]"
                        required
                        placeholder="Isikan Catatan Disini"
                        v-validate="'required'"
                        data-vv-name="catatan"
                        data-vv-as="catatan"
                      ></b-form-textarea>
                    </template>
                  </template>
                  <br />
                </div>
              </template>
            </b-form-group>

            <b-form-group>
              <b-button variant="success" type="submit" size="sm">
                Ajukan Sertifikasi
                <i class="fe fe-chevron-up"></i>
              </b-button> 
            </b-form-group>
          </b-form>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'PengajuanPemodalanUsahaForm',
  props: {
    id: {
      type: String
    }
  },
  data() {
    return {
      surat_nib: null,
      produkUsaha: {
        omset: null,
        produk_id: null,

        data_produk: []
      },
      model: {
        omset: null,
        tahun: null,
        profil_usaha: null,
        nomor_nib:null,
        id_produk: [],
        question: [],
        ans: [],
        upload_file:[],
        file_persyaratan:null,
        file_nib:null
      },
      jenis_usaha_id: null,
      nik: this.$app.user.username,
      ponsel: this.$app.user.ponsel,

      selectedProfilUsaha: null,
      idProdukUsaha: false,
      details: [
        { val: 1, txt: 'Ya' },
        { val: 2, txt: 'Tidak' }
      ],
      profilUsaha: [],
      pertanyaan: [],
      pengumuman: [],
      omsetpeserta:[]
    }
  },
  watch: {
    selectedProfilUsaha(value) {
      let filtered = _.filter(this.profilUsaha, ['id', value]).pop()
      this.profil_usaha = filtered
      this.idProdukUsaha = true
      this.model.nomor_nib = this.profil_usaha.nib
      this.getProdukUsaha(value)
    }
  },
  created() {
    this.cekPengajuan()
    this.getPengumuman()
    this.getPertanyaan()
    this.getProfilUsaha()
    this.getOmsetPeserta()
    //this.onSearchJenisUsaha(null, true)
  },
  methods: {
    async getOmsetPeserta(){
      vm.$http
        .get(vm.$app.route('admin.facility.get-omset-peserta'))
        .then(res => {
          this.model.omset = res.data
        })
        
    },
    async cekPengajuan() {
      let modelData = {
        user_id: this.$app.user.id,
        id_fasilitas: this.id
      }
      let dataPengajuan = await this.$http
        .post(this.$app.route('api.pengajuan.check'), modelData)
        .catch(error => {
          if (error.response && error.response.status === 422) {
            //validation failed
            this.$app.error(
              'Ada isian yang harus diperbaiki! ' + error.response.message
            )
          } else if (error.response.status === 419) {
            this.$app.error(
              'Session Expire! Coba Refresh Kembali Halaman Web Ini.'
            )
          } else {
            this.$app.error(error)
          }
        })
        .finally(() => {
          this.loading = false
        })

      if (dataPengajuan.data.pengajuan == false) {
        let result = await this.$app.swal({
          title: 'Peringatan',
          text: 'Maaf, status anda sedang dalam pengajuan',
          type: 'warning',
          showCancelButton: false,
          confirmButtonColor: '#39d2dd',
          confirmButtonText: 'Maaf ya',
          allowOutsideClick: false
        })
        if (result) {
          this.$router.push('/perizinan-sertifikasi')
        }
      }
    },
    async getProfilUsaha() {
      vm.$http
        .get(vm.$app.route('admin.facility.getProfilUsaha', { id: this.nik }))
        .then(res => {
          this.profilUsaha = res.data
        })
    },

    async getProdukUsaha(value) {
      vm.$http
        .get(vm.$app.route('admin.facility.getProdukUsaha', { id: value }))
        .then(res => {
          this.produkUsaha = res.data
        })
    },

    async getPengumuman() {
      vm.$http
        .get(vm.$app.route('admin.facility.getHalal', { id: this.id }))
        .then(res => {
          this.pengumuman = res.data.data
        })
    },

    async getPertanyaan() {
      vm.$http
        .get(
          vm.$app.route('admin.facility.getPertanyaanPengajuan', {
            id: this.id
          })
        )
        .then(res => {
          this.pertanyaan = res.data
        })
    },

    async ajukanSertifikasi() {
      if(this.pengumuman.nama_kegiatan == 492){
        let dataPengajuan = await this.$http
        .get(this.$app.route('admin.facility.cekKuotaHki', {
          id:this.id
        }))

        if (dataPengajuan.data.status == false) {
          let result = await this.$app.swal({
            title: 'Peringatan',
            text: 'Maaf, Kuota Sudah Penuh',
            type: 'error',
            showCancelButton: false,
            confirmButtonColor: '#39d2dd',
            confirmButtonText: 'Maaf ya',
            allowOutsideClick: false
          })
          if (result) {
            this.$router.push('/perizinan-sertifikasi')
          }
        }else{
          this.onSave()
        }
      }else{
        this.onSave()
      }
    },
    async onSave(){
      let quest = []
        Object.values(this.pertanyaan).forEach(function(value, key) {
          quest[key] = value.id
        })
      this.loading = true
      let action = this.$app.route('admin.facility.storeSertifikasi')
      this.model.profil_usaha = this.selectedProfilUsaha
      this.model.id_fasilitas = this.pengumuman.id
      this.model.tahun = this.pengumuman.tahun
      this.model.question = quest
      this.model.file_nib = this.surat_nib
      
      let formData = this.$app.objectToFormData(this.model)
      try {
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          this.$router.push('/perizinan-sertifikasi')
        } else {
          router.go(-1)
          //alert('gagal')
        }
      } catch (e) {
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

<style lang="scss">
.form-group {
  .form-row {
    .col {
      padding-top: calc(0.375rem + 1px);
      padding-bottom: calc(0.375rem + 1px);
      margin-bottom: 0;
      font-size: inherit;
      line-height: 1.5;
    }
  }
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
.multiselect__clear:before,
.multiselect__clear:after {
  content: '';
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
  transform: rotate(45deg);
}
.multiselect__clear:after {
  transform: rotate(-45deg);
}

.card-header {
  border-bottom: none;
}

.data-peserta {
  .image-preview {
    border-radius: 0.35rem;
    width: 145px;
    transition: ease-in-out 0.3s;
  }
}

#modal-message {
  .modal-header {
    border-bottom: none !important;
  }

  .message {
    margin-bottom: 0.7rem;

    i {
      font-size: 2.4rem;
    }

    span {
      font-size: 1.6rem;
    }
  }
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
  .ck {
    &.ck-editor {
      border: 1px solid #cd201f;
      border-radius: 3px;
    }
    &.ck-toolbar,
    &.ck-editor__editable_inline {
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
  &.ck-editor__main > .ck-editor__editable:not(.ck-focused) {
    border-color: rgba(0, 40, 100, 0.12);
    border-top: none;
  }
  &.ck-editor__editable:not(.ck-editor__nested-editable).ck-focused {
    box-shadow: none;
    border-color: rgba(0, 40, 100, 0.12);
    border-top: none;
  }
}

@mixin option__desc {
  .option__desc {
    .option__small {
      margin-top: 0.1rem;
      font-size: 0.65rem;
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
          & + label {
            .radio-content {
              color: rgba(var(--brand-color), 1);
              background: rgba(var(--brand-color), 0.07);

              .desc {
                color: rgba(var(--brand-color), 1);
              }
              .circle {
                background: rgba(var(--brand-color), 1);
                i {
                  visibility: visible;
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
          transition: all ease 0.3s;
          height: 100%;
          display: block;
          background: white;
          border-radius: 10px;
          padding: 0.7rem 1.5rem;
          text-align: center;
          border: 1px solid rgba(0, 40, 100, 0.12);
          // box-shadow: 0px 8px 12px -6px hsla(0, 0%, 0%, 0.1);
          text-align: left;
          font-size: 0.88rem;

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
        &::after,
        &::before {
          display: none;
        }
      }
    }
  }
}
</style>
