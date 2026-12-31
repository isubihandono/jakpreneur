<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <section id="page-title" class="dark page-title-classic page-contact">
      <form @submit.prevent="onSave">  
        <b-container class="mt-0 pt-0 text-center">
          <div class="kolaborator-title border-rounded">
            <h2>PENGAJUAN JENIS USAHA</h2>
            <div class="kolab-img kolaborator-male"></div>
            <div class="kolab-img kolaborator-female"></div>
          </div>

          <div data-v-4db8aea1="" class="col-sm-24 col-xl-24">
            <div data-v-4db8aea1="" class="mt-2 bg-white rounded px-0 py-2 col-sm-12 col-xl-12"> 
            </div> 
          </div>

          <div data-v-4db8aea1="" class="col-sm-12 col-xl-12">
            <div data-v-4db8aea1="" class="mt-2 bg-white rounded px-0 py-2 col-sm-12 col-xl-12"> 
            </div> 
          </div>
        
          <div class="container">

            <div data-v-52dd364f="" id="formRegister" class="form-register">
              <div data-v-52dd364f="" class="px-5 pb-3 mb-5">
              
          
                <div data-v-4db8aea1="" class="row text-left mb-4 no-gutters">
              
                  <div role="group" class="form-group mb-4">

                    <div data-v-4db8aea1="" class="mt-2 bg-white rounded px-0 py-2 col-sm-6 col-xl-12"> 
                      <h4 class="text-blue mt-5">Cari Kode Jenis Kelompok Usaha Anda <a href="https://oss.go.id/informasi/kbli-berbasis-risiko" target="_blank" rel="noopener noreferrer">Disini</a> </h4>
                    </div>
                    <label for="nama" class="d-block mt-1 font-weight-bold"><h4 data-v-4db8aea1="" class="mb-0">Masukkan Kode Jenis Usaha Anda</h4></label>


                    <div style="float:left;"> 
                      <input id="kodeUsaha" name="kodeUsaha" type="text" class="text-uppercase form-control" data-vv-name="kodeUsaha" data-vv-as="kodeUsaha" size="5" text-align="center"> 
                    </div>
                    <div class="clear" style="float:left;">&nbsp;&nbsp;&nbsp;</div>
                    <div style="float:right;"> 
                      <input id="namaUsaha" name="namaUsaha" type="text" class="form-control" data-vv-name="namaUsaha" data-vv-as="Nama Lengkap" size="50"> 
                    </div>

                    <label for="nama" class="d-block mt-1 font-weight-bold"><h5 data-v-4db8aea1="" class="mb-0">Deskripsi</h5></label>

                    <div class="form-outline mb-4">
                      <textarea class="form-control" id="deskripsiUsaha" rows="3"></textarea>
                    </div>

                    <div class="form-outline mb-4">
                  
                      <b-button
                        type="submit"
                        variant="success"
                        size="sm"
                        class="float-right"
                      >{{ isNew ? 'Save' : 'Ajukan' }}</b-button>
               
                    </div>

                  </div> 
                     

                </div>
        
                  
              </div>
            </div> 
        
          </div>
        </b-container>
      </form>
      
    </section>
   
  </div>
</template>

<script>
export default {
  name: 'Peserta',
  data() {
    return {
      loading: false,
      searchText: null,
      listPath: '/registrasi',
      contacts: []
    }
  },
  async created(){
    this.fetchData()
  },
  methods: {
    async onSave() {
      // let cek = await this.cekNrk(false) //cuman cek nrk tanpa tampil popup
      let exist = await this.dataExist()
      if (!exist) {
        this.onSubmit()
      }
    },
    async dataExist() {
      alert(this.kodeUsaha);
      this.loading = true
      let { data } = await this.$http
        .post(this.$app.route('registrasi.pengajuan_usaha.cek', { kode: this.kodeUsaha }))
        .catch(error => {
          return { data: { status: false } }
        })
      this.loading = false

      if (data.status) {
        this.$app.alert.warning(
          'Username tersebut sudah didaftarkan! kurator tersebut tidak bisa ditambahkan.'
        )
        return true
      }

      return false
    }
  }
}
</script>

<style>
  .btn-phone {
    background-color: #ffffff !important;
    color: #1abc9c !important;
    border-color: #1abc9c !important;
    text-shadow: none !important;
    font-size: 1.2rem !important;
  }
  .card-contact {
    border-radius: 15px !important;
    border: none !important;
    border-left: 8px solid #ff6600 !important;
  }

  .card-contact:hover {
    transition: all .15s ease;
    transform: translateY(-20px);
    cursor: pointer;
  }
  .page-contact {
    background-color: #ffffff !important;
    border-bottom: none !important;
    border-top: none !important;
  }
  .contact-content {
    max-width: 1140px !important
  }
  .btn-detail:hover {
    background-color: #2EE59D !important;
  }
</style>
