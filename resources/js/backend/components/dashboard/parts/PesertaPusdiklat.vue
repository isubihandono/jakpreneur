<template>
  <div class="pt-3 pb-3 pl-3 pr-3">
    <b-tabs class="tabs-prdct">
      <b-tab title="Data Peserta" id="identitas" active>
        <div class="peserta-wrap text-left p-2">
          <b-row>
            <b-col lg="12">
              <div class="table-responsive">
                <h2>Tabel Pelatihan APBD</h2>
                <table width="100%" class="tabel">
                  <tr>
                    <th>No</th>
                    <th>Nama Pelatihan</th>
                    <th>Jadwal</th>
                    <th>Penyelenggara</th>
                                    
                                    
                  </tr>
                  <tr v-for="(result, index) in getApbd" :key="index">
                    <td></td>
                    <td>{{ result.pelatihan.nama }}</td>
                    <td></td>
                    <td>{{ result.pelatihan.skpd.nama }}</td>
                                  
                  </tr>
                </table>
              </div>
              <h2>Tabel Pelatihan Kolaborator</h2>
              <table width="100%" class="tabel">
                <tr>
                  <th>No</th>
                  <th>Nama Pelatihan</th>
                  <th>Jadwal</th>
                  <th>Penyelenggara</th>
                                    
                                    
                </tr>
                <tr v-for="(result, index) in getKolaborator" :key="index">
                  <td></td>
                  <td>{{ result.pelatihan.nama }}</td>
                  <td></td>
                  <td>{{ result.pelatihan.skpd.nama }}</td>
                                  
                </tr>
              </table>
            </b-col>
          </b-row>

        </div>
      </b-tab>
      <b-tab title="Pelatihan A" id="identitas" active>

      </b-tab>
      <b-tab title="Pelatihan B" id="identitas" active>
              
      </b-tab>
      <b-tab title="Pelatihan C" id="identitas" active>
              
      </b-tab>
      <b-tab title="Pelatihan D" id="identitas" active>
              
      </b-tab>
      <b-tab title="Pelatihan E" id="identitas" active>
              
      </b-tab>
    </b-tabs>
  </div>
</template>
<script>
import table from '../../../mixins/table'

export default {
  name: 'PesertaPusdiklat',
  mixins: [table],
  props: {
    pesertaID: {
      type: String
    }
  },
  data(){
    return{
      getApbd:[],
      getKolaborator: []
    }
    
  },
  created(){
    this.getPelatihanApbd(),
    this.getPelatihanKolaborator()
  },
  methods:{
    async getPelatihanApbd(){
        vm.$http
        .get(
          vm.$app.route('admin.peserta-pusdiklat.getDataApbd',
          {
            id: this.PesertaID
          })
        )
        .then(res => {
          this.getApbd = res.data
        })
    },

    async getPelatihanKolaborator(){
        vm.$http
        .get(
          vm.$app.route('admin.peserta-pusdiklat.getDataKolaborator',
          {
            id: this.PesertaID
          })
        )
        .then(res => {
          this.getKolaborator = res.data
        })
    }
  }
 
    
}
</script>
<style scoped>
.tabel {
  font-family: sans-serif;
  color: #444;
  border-collapse: collapse;
  width: 100%;
  border: 1px solid #f2f5f7;
  margin-left: auto;
  margin-right: auto;
}

.tabel tr th {
  background: #e56f0e;
  color: #fff;
}

.tabel,
th,
td {
  padding: 8px 20px;
  text-align: left;
}

.tabel tr:hover {
  background-color: #f5f5f5;
}

.tabel tr:nth-child(even) {
  background-color: #f2f2f2;
}
</style>