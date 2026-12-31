<template>
    <div class="p-4">
        <div class="header-of-peserta-kurasi">
            <div class="fs-xl fw-600 jakpreneur-color">Info Peserta</div>
            <div class="detail-info mt-3">
                <b-row>
                    <b-col lg="2">
                    <div class="fs-nano fw-600">Nama Peserta</div>
                    <div class="fs-md">{{ this.peserta_kurasi.nama }}</div>
                    </b-col>
                    <b-col lg="2">
                    <div class="fs-nano fw-600">NIK</div>
                    <div class="fs-md">{{ this.peserta_kurasi.nik }}</div>
                    </b-col>
                    <b-col lg="2">
                    <div class="fs-nano fw-600">Nilai Akhir</div>
                    <div class="fs-md">{{ this.wawancara.nilai_akhir }}</div>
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
                <b-form-input id="nilai_wawancara" v-model="wawancara.nilai_wawancara" type="text"  disabled></b-form-input>
                </b-form-group>
            </div>
            <hr>
            <h5 class="jakpreneur-color">II. Non Wawancara</h5>
            <div class="mt-3">
                <template v-if="!loading">
                    <template v-for="(hasil, key) in penilaian">
                        <div class="fs-md mx-2" :key="key">
                            <b-form-group :label=hasil.nama class="mt-3 w-100"></b-form-group>
                            <b-form-input v-model="hasil.nilai" type="text"  disabled></b-form-input>
                        </div>
                       
                    </template>
                </template>
            </div>
        </b-form>
    </div>
</div>
    
    
  </template>
  
  <script>
  export default {
    name: 'PenilaianKurasi',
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
        penilaian: [],       
        wawancara:[],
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
        ]
      }
    },
    created() {
        this.getWwancara()
        this.fetchData()
    //   this.kurasiDetail(this.peserta_kurasi)
    },
    methods: {
      
      parsingOpt(item) {
        return JSON.parse(item)
      },
      async getWwancara(){
        let vm = this
        this.loading = true
        vm.$http
        .get(vm.$app.route('admin.kurasi.get-penilaian-kurasi-peserta-wawancara', { peserta_kurasi_id:this.peserta_kurasi['id'] }))
        .then(res => {
          this.wawancara = res.data
        })
      },
      async fetchData() {
        let vm = this
        this.loading = true
        vm.$http
        .get(vm.$app.route('admin.kurasi.get-penilaian-kurasi-peserta', { peserta_kurasi_id:this.peserta_kurasi['id'] }))
        .then(res => {
          this.penilaian = res.data
        })
        
        this.loading = false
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
  