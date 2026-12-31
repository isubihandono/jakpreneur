<template>
    <div class="p-4">
        <div class="header-of-peserta-kurasi">
            <div class="fs-xl fw-600 jakpreneur-color">Info Peserta</div>
            <div class="detail-info mt-3">
                <b-row>
                    <b-col lg="3">
                    <div class="fs-nano fw-600">Nama Peserta</div>
                    <div class="fs-md">{{ this.peserta_kurasi.nama }}</div>
                    </b-col>
                    <b-col lg="2">
                    <div class="fs-nano fw-600">NIK</div>
                    <div class="fs-md">{{ this.peserta_kurasi.nik }}</div>
                    </b-col>
                    <b-col lg="4">
                    <div class="fs-nano fw-600">Alamat Usaha</div>
                    <div class="fs-md">{{ this.peserta_kurasi.alamat_usaha }}</div>
                    </b-col>
                </b-row>
            </div>
        </div>
        <hr>
        <div class="body-of-peserta-kurasi">
        <b-form @submit.prevent="cekGrade" :novalidate="true">
            <h5 class="jakpreneur-color">I. Wawancara</h5>
            <div class="wawancara mx-2">
                <b-form-group label="Nilai Wawancara" class="mt-3 w-100" description="Nilai 0 - 100">
                <b-form-input id="nilai_wawancara" v-model="model.nilai_wawancara" type="number"  min="0" max="100"></b-form-input>
                </b-form-group>
            </div>
            <hr>
            <h5 class="jakpreneur-color">II. Non Wawancara</h5>
            <div class="mt-3">
                <template v-if="!loading">
                    <template v-for="(penilaian, key) in penilaians">
                        <div class="fs-md mx-2" :key="key">
                            <template v-if="penilaian.type == 'radio'">
                                <b-form-group class="mb-5">
                                    <template slot="label">
                                        <div class="fs-lg fw-600">{{ `${key+1}. ${penilaian.nama}` }}</div>
                                    </template>
                                    <b-form-radio-group
                                        :id="`${penilaian.field}`"
                                        :name="`${penilaian.field}`"
                                        v-model="model[penilaian.field]"
                                        :options="parsingOpt(penilaian.options)"
                                        v-validate="'required'"
                                        :data-vv-name="`${penilaian.field}`"
                                        :data-vv-as="penilaian.nama"
                                        :disabled="currated"
                                        required
                                        :class="{'is-invalid': errors.has(`${penilaian.field}`)}">
                                    </b-form-radio-group>
                                    <template v-if="penilaian.id == 14 && model[penilaian.field] == 'Pernah'">
                                    <hr>
                                        <b-form-group class="mb-5">
                                            <template slot="label">
                                                <div class="fs-lg fw-600">Jika sudah, berapa penghasilan pada acara tersebut?</div>
                                            </template>
                                        <b-form-select
                                            id="bazar"
                                            name="bazar"
                                            v-model="model.bazar"
                                            :options="OptBazar"
                                            v-validate="'required'"
                                            data-vv-name="value"
                                            data-vv-as="text"
                                            :disabled="currated"
                                            required
                                            :class="{'is-invalid': errors.has(`${penilaian.field}`), 'w-100':true}">
                                        </b-form-select>
                                            <invalid-feedback :error="errors.first(`${penilaian.field}`)"></invalid-feedback>
                                        </b-form-group>
                                    </template>
                                    <invalid-feedback :error="errors.first(`${penilaian.field}`)"></invalid-feedback>
                                </b-form-group>
                            </template>
                            <template v-if="penilaian.type == 'input'">
                                <b-form-group class="mb-5">
                                    <template slot="label">
                                        <div class="fs-lg fw-600">
                                            {{ `${key+1}. ${penilaian.nama}` }}
                                        </div>
                                    </template>
                                        <b-form-input
                                            :id="`${penilaian.field}`"
                                            v-model="model[penilaian.field]"
                                            v-validate="'required'"
                                            :data-vv-name="`${penilaian.field}`"
                                            :disabled="currated"
                                            :data-vv-as="penilaian.nama"
                                            required
                                            :class="{'is-invalid': errors.has(`${penilaian.field}`), 'w-100':true}">
                                        </b-form-input>
                                        <invalid-feedback :error="errors.first(`${penilaian.field}`)"></invalid-feedback>
                                </b-form-group>
                            </template>
                            <template v-if="penilaian.type == 'number'">
                                <b-form-group class="mb-5">
                                    <template slot="label">
                                        <div class="fs-lg fw-600">{{ `${key+1}. ${penilaian.nama}` }}</div>
                                    </template>
                                    <b-form-input
                                        :id="`${penilaian.field}`"
                                        v-model="model[penilaian.field]"
                                        v-validate="'required'"
                                        type="number"
                                        :data-vv-name="`${penilaian.field}`"
                                        :disabled="currated"
                                        :data-vv-as="penilaian.nama"
                                        required
                                        @input="() => { if(model[penilaian.field] > 100 || model[penilaian.field] < 0) { model[penilaian.field] = 0 }}"
                                        :class="{'is-invalid': errors.has(`${penilaian.field}`), 'w-100':true}">
                                    </b-form-input>
                                    <small tabindex="-1" class="form-text text-muted" id="__BVID__91__BV_description_">Nilai 0 - 100</small>
                                    <invalid-feedback :error="errors.first(`${penilaian.field}`)"></invalid-feedback>
                                </b-form-group>
                            </template>
                            <template v-if="penilaian.type == 'text'">
                                <b-form-group class="mb-5">
                                    <template slot="label">
                                        <div class="fs-lg fw-600">{{ `${key+1}. ${penilaian.nama}` }}</div>
                                    </template>
                                    <b-form-textarea
                                        :id="`${penilaian.field}`"
                                        v-model="model[penilaian.field]"
                                        rows="3"
                                        max-rows="4"
                                        v-validate="'required'"
                                        :data-vv-name="`${penilaian.field}`"
                                        :disabled="currated"
                                        :data-vv-as="penilaian.nama"
                                        required
                                        :class="{'is-invalid': errors.has(`${penilaian.field}`)}"
                                    ></b-form-textarea>
                                    <invalid-feedback :error="errors.first(`${penilaian.field}`)"></invalid-feedback>
                                </b-form-group>
                            </template>
                            <template v-if="penilaian.type == 'checkbox'">
                                <b-form-group class="mb-5">
                                    <template slot="label">
                                        <div class="fs-lg fw-600">
                                            {{ `${key+1}. ${penilaian.nama}` }}
                                        </div>
                                    </template>
                                    <b-form-checkbox-group
                                        :id="`${penilaian.field}`"
                                        :name="`${penilaian.field}`"
                                        v-model="model[penilaian.field]"
                                        :options="parsingOpt(penilaian.options)"
                                        v-validate="'required'"
                                        :data-vv-name="`${penilaian.field}`"
                                        :data-vv-as="penilaian.nama"
                                        :disabled="currated"
                                        required
                                        :class="{'is-invalid': errors.has(`${penilaian.field}`)}"
                                    ></b-form-checkbox-group>
                                    <invalid-feedback :error="errors.first(`${penilaian.field}`)"></invalid-feedback>
                                </b-form-group>
                            </template>
                            <template v-if="penilaian.type == 'select'">
                                <b-form-group class="mb-5">
                                    <template slot="label">
                                        <div class="fs-lg fw-600">{{ `${key+1}. ${penilaian.nama}` }}</div>
                                    </template>
                                    <b-form-select
                                        :id="`${penilaian.field}`"
                                        :name="`${penilaian.field}`"
                                        v-model="model[penilaian.field]"
                                        :options="parsingOpt(penilaian.options)"
                                        v-validate="'required'"
                                        :data-vv-name="`${penilaian.field}`"
                                        :data-vv-as="penilaian.nama"
                                        :disabled="currated"
                                        required
                                        :class="{'is-invalid': errors.has(`${penilaian.field}`), 'w-100':true}">
                                        <invalid-feedback :error="errors.first(`${penilaian.field}`)"></invalid-feedback>
                                    </b-form-select>
                                </b-form-group>
                            </template>
                            <template v-if="penilaian.note && penilaian.id != 16">
                                <b-form-group :label="`Catatan ${penilaian.nama}`" class="mt-n3">
                                    <b-form-textarea
                                        :id="`catatan_${penilaian.field}`"
                                        v-model="model[`catatan_${penilaian.field}`]"
                                        rows="3"
                                        max-rows="4"
                                        :disabled="currated">
                                    </b-form-textarea>
                                </b-form-group>
                            </template>
                        </div>
                    </template>
                </template>
            </div>
            <div class="d-flex justify-content-between mx-2">
                <b-button  variant="info" size="md" @click="$emit('onBack')">
                    <i class="fe fe-chevron-left mr-1"></i>kembali
                </b-button>
                <b-button variant="success" v-if="!currated" size="md" type="submit">
                    <i class="fe fe-zap mr-1"></i>Proses Kurasi
                </b-button>
            </div>
        </b-form>
    </div>
</div>
    
    
  </template>
  
  <script>
  export default {
    name: 'PenilaianKurasi',
    components: {
      ImageCropper: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/ImageCropper'),
    },
    props: {
        peserta_kurasi: {
            type: Object,
            default: () => {}
        },
    },
    data() {
      return {
        loading: false,
        loadingSubmit: false,
        selected: null,
        penilaians: [],
        temp:[],
        nilaiGrade: null,
        OptBazar:
        [
        {text:"Kurang dari Rp. 500.000", value:1},
        {text:"Rp. 1.000.000 – Rp. 3.000.000", value:2},
        {text:"Lebh dari Rp. 3.000.000", value:3}
        ],
        
        
        model: {
          foto_produk: [
          {id: null, file: null},
          {id: null, file: null},
          {id: null, file: null},
          ],
        },
        preview: [
        {id: null, file: null, image_url: null},
        {id: null, file: null, image_url: null},
        {id: null, file: null, image_url: null},
        ],
        event: {
          options: [],
          selected: null
        },
        finalGrade: ''
      }
    },
    created() {
      this.fetchData()
    },
    methods: {
      
      parsingOpt(item) {
        return JSON.parse(item)
      },
    //   async getDataPeserta(){
    //     let vm = this
    //     this.loading = true
    //     try {
    //       let { data } = await this.$http.get(
    //       this.$app.route(`admin.kurasi.get-penilaian-kurasi`, {id:this.idPeserta})
    //       )
    //       let res = data.data
    //       this.penilaians = res
    //       this.temp = res
          
    //       if(this.currated) { //jika sudah kurasi makan set semua data yg sudah terinput
    //         this.model = this.produk
            
    //         this.preview = Object.assign(this.preview, this.produk.foto_produk);
    //         _.map(this.produk.foto_produk, (foto, idx) => {
    //           return vm.hasImage(foto, idx)
    //         })
    //       }
    //     } catch (error) {
    //       this.$app.error(error)
    //     }
        
    //     this.loading = false
    //   },
      async fetchData() {
        let vm = this
        this.loading = true
        try {
          let { data } = await this.$http.get(
          this.$app.route(`admin.kurasi.get-penilaian-kurasi`, {food:this.isFood})
          )
          let res = data.data
          this.penilaians = res
          this.temp = res
          
          if(this.currated) { //jika sudah kurasi makan set semua data yg sudah terinput
            this.model = this.produk
            
            this.preview = Object.assign(this.preview, this.produk.foto_produk);
            _.map(this.produk.foto_produk, (foto, idx) => {
              return vm.hasImage(foto, idx)
            })
          }
        } catch (error) {
          this.$app.error(error)
        }
        
        this.loading = false
      },
      async cekGrade(){
        let vm = this
        // let isSuccess = await vm.$validator.validate()
        // if(!isSuccess) return false
        let params = {
          pesertaKurasi: vm.peserta_kurasi.id,
        }
        let frm = new FormData()
        let formData = vm.$app.objectToFormData(vm.model, frm)
        // if(this.model.foto_produk) {
        //   this.model.foto_produk.forEach((data) => {
        //     if(data.id !== null) {
        //       formData.append('foto_produk[][file]', this.model.foto_produk[data.id].file.output, this.model.foto_produk[data.id].file.output.name)
        //     }
        //   })
        // }
        try {
          //vm.loadingSubmit = true
          let { data } = await vm.$http.post(
          vm.$app.route(`admin.pesertakurasinonjakpre.grade-kurasi-premier`, params), formData)
        //   this.nilaiGrade = data
          let confirmation = await vm.$app.swal({
            title:'Peserta Atas Nama',
            html: '<h2>' + data.nama_peserta + ' Dengan Produk ' + data.produk + ' mendapatkan hasil kurasi ' + data.nilai + '</h2>' + '</br> <h4>Apakah anda yakin akan melanjutkan proses?</h4>',
            type: 'question',
            showCancelButton: true,
            cancelButtonText: 'Tidak',
            cancelButtonColor: '#cd201f',
            confirmButtonText: 'Ya.'
          });
          if (confirmation.value) {
            this.onProcess()
          }
        } catch (e) {
          vm.$app.error(e)
        }
      },
      async onProcess() {
        let vm = this
        // let isSuccess = await vm.$validator.validate()
        // if(!isSuccess) return false
        
        // let question = `Ingin mengkurasi produk <br>
        // <div class="fw-600">${produk.nama_produk}</div>`
        
        // let confirmation = await vm.$app.swal({
        //   title:'Apakah anda yakin?',
        //   html: question,
        //   type: 'question',
        //   showCancelButton: true,
        //   cancelButtonText: 'Tidak',
        //   cancelButtonColor: '#cd201f',
        //   confirmButtonText: 'Ya.'
        // })
        
        let params = {
          pesertaKurasi: vm.peserta_kurasi.id,
        }
        let frm = new FormData()
        let formData = vm.$app.objectToFormData(vm.model, frm)
        
        // if(this.model.foto_produk) {
        //   this.model.foto_produk.forEach((data) => {
        //     if(data.id !== null) {
        //       formData.append('foto_produk[][file]', this.model.foto_produk[data.id].file.output, this.model.foto_produk[data.id].file.output.name)
        //     }
        //   })
        // }
        
        // if (confirmation.value) {
          try {
            //vm.loadingSubmit = true
            let { data } = await vm.$http.post(
            vm.$app.route(`admin.pesertakurasinonjakpre.proses-kurasi-premier`, params),
            formData
            )
            
            vm.loadingSubmit = false
            vm.$app.noty[data.status](data.message)
            vm.$emit('done')
            router.go(-1)
          } catch (e) {
            vm.$app.error(e)
            vm.loadingSubmit = false
          }
        // }
      },
      async onProcessPhoto(result) {
        let vm = this
        let index = result.element_id.split('_').pop()
        vm.model.foto_produk[index].id = index
        vm.model.foto_produk[index].file = result
        
        vm.preview[index].id = index
        vm.preview[index].file = result
        vm.preview[index].image_url = result.inputURL
        vm.$emit('process', vm.model.foto_produk)
      },
      removeGambar(id) {
        this.model.images = this.model.foto_produk.filter((file, index) => {
          return index === id
        })
        
        // clear preview and model foto produk
        this.model.foto_produk[id].id = null
        this.preview[id].image_url = null
        
        let cropper = this.$refs[`imgProduk${id}`]
        let labelUploader = cropper[0].$refs.label_uploader
        
        // get label for id, ex:input-for-image-uploader-uniqueID
        let forLabel = labelUploader.htmlFor.split(' ').shift();
        labelUploader.setAttribute('for', [`${forLabel}`])
      },
      hasImage(id = null, index) {
        if(id) {
          let cropper = this.$refs[`imgProduk${index}`]
          if(cropper != undefined) {
            let labelUploader = cropper[0].$refs.label_uploader
            labelUploader.setAttribute('for', [`${labelUploader.htmlFor} has-image`])
            return true
          }
          return true
        }
        
        return false
      }
    }
  }
  </script>
  
  <style lang="scss">
  .foto_produk_group {
    display: inline-block;
    padding-left: .5rem;
    
    .product-image {
      position: relative;
      height: auto;
      box-sizing: border-box;
      display: inline-block;
      line-height: normal !important;
      padding: 10px 5px;
      border-width: initial;
      border-style: none;
      border-color: initial;
      border-image: initial;
      background: none;
      overflow: hidden;
      
      label {
        cursor: pointer;
      }
      label[for*="has-image"] {
        cursor: default;
        .image-icon {
          display: none;
        }
      }
      
      .product-image-container {
        width: 125px;
        height: 125px;
        border-radius: 10px;
        border: 1px dashed rgba(151, 151, 151, 0.3);
        overflow: hidden;
        .img-product {
          width: 100%;
          height: auto;
          transition: ease-in-out 0.3s;
          box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
        }
      }
      .btn-remove-pict {
        cursor: pointer;
        position: absolute;
        top: 20px;
        right: 15px;
        opacity: .9;
        &:hover {
          opacity: 1;
        }
        
        .badge {
          padding: 7px;
          border-radius: 8px;
        }
      }
      .image-icon {
        display: inline-block;
        width: 50px;
        height: 50px;
        position: absolute;
        top: 50%;
        left: 52.8%;
        transform: translate(-50%, -50%);
        opacity: .5;
        background-size: contain;
        background-position: center center;
        background-repeat: no-repeat;
        background-image: url('/assets/jakpreneur/imgplaceholder.svg');
      }
    }
  }
  
  .radio-event-options {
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
          padding: .7rem 1rem;
          text-align: center;
          border: 1px solid rgba(0, 40, 100, 0.12);
          text-align: left;
          font-size: .88rem;
          
          .desc {
            text-align: left;
            color: var(--dark);
            font-size: .9rem;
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
  </style>
  