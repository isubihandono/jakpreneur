<template>
  <div>
    <!-- <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading> -->
    <b-card id="kategori-form">
      <h3 class="card-title font-weight-bold" slot="header">
        <i class="fe fe-edit"></i>
        <!-- {{ isNew ? 'Tambah KBLI Jenis Usaha' : 'Edit KBLI Jenis Usaha' }} -->
        Tambah Galeri Jenis Usaha
      </h3>
      <form class="p-4" action="#" method="post" @submit.prevent="store">
        <b-form-group :label-cols="3">
          <template slot="label">
            Kategori Jenis Usaha
          </template>
          <select v-model="model.jenis_usaha_id" id="subject" class="style-chooser p-0 col">
            <option v-for="jenisusaha in jenisusahas" :key="jenisusaha.id" :value="jenisusaha.id">
              {{ jenisusaha.nama }}
            </option>
          </select>
        </b-form-group>
        <b-form-group :label-cols="3">
          <template slot="label">
            Upload Image
          </template>
          <!-- <div class="avatar img-fluid img-circle" style="margin-top:10px">
                <img :src="getImageTemplate()" v-bind:style="model.styleObject"/>
            </div> -->
          <input type="file" @change="uploadImageTemplate">
        </b-form-group>
        <div class="mt-5 text-right">
          <b-button type="button" variant="danger" size="sm" @click="$router.go(-1)" class="mr-1">Batal</b-button>
          <b-button type="submit" variant="success" size="sm">Simpan</b-button>
        </div>
      </form>
    </b-card>
  </div>
</template>

<script>
// import table from '../mixins/table'
import axios from 'axios'
export default {
  name: 'GaleriJenisUsahaForm',
  //   mixins: [table],
  data() {
    return {
      modelName: 'galeri-jenisusaha-creat',
      resourceRoute: 'galeri-jenisusaha-create',
      stickyHeader: true,
      styleObject: {
        color: 'black',
        fontSize: '16px',
      },
      // loading: false,
      // theErrors:[],
      jenisusahas:[],
      kblis:[],
      skpds:[],
      model:{
          jenis_usaha_id:'',
          upload_image:'',
        //   styleObject: {
        //            width: '100px',
        //            height: '100px',
        //   }
      },
    }
  },

  computed: {
  },

  mounted() {
    this.getJenisUsaha();
  },

  methods: {
        async getJenisUsaha(){
            let response = await axios.get('/api/jenisusahas')
            if (response.status === 200){
                this.jenisusahas = response.data.data
            }
        },

        uploadImageTemplate(e){
             let file = e.target.files[0];
                let reader = new FileReader();

                if(file['size'] < 2111775)
                {
                    reader.onloadend = (file) => {
                    //console.log('RESULT', reader.result)
                     this.model.upload_image = reader.result;
                    }
                     reader.readAsDataURL(file);
                }else{
                    alert('File size can not be bigger than 2 MB')
                }
            },

         async store(){
           let response = await axios.post('/api/create-galeri-jenisusaha', this.model)

                if (response.status == 200){
                    this.model.jenis_usaha_id=""
                    this.model.upload_image=""
                    // this.loading = false;
                    // this.theErrors=[]
                    // this.succesMessage= response.data.message
                }

        }

  },
}
</script>
