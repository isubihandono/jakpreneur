<template>
  <div>
    <!-- <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading> -->
    <b-row>
      <b-col
        sm="6"
        xl="6"
        style="background: #f46a46; padding: 10px"
        class="rounded"
      >
        <h4 class="text-center text-white">Pilih Lokasi Usaha/ Rencana Usaha</h4>
      </b-col>
    </b-row>
    <br />
    <b-row class="shadow bg-light p-3">
      <b-col md="6" sm="12" xl="6">
        <b-form-group label-for="Kecamatan" style="margin-top: 12px">
          Kecamatan
          <v-select2
            id="kecamatan"
            label="nama"
            :class="`form-control ${
              errors.has('kecamatan') ? 'is-invalid' : ''
            }`"
            class="style-chooser p-0 col text-white"
            required
            v-validate="'required'"
            name="kecamatan"
            data-vv-name="kecamatan"
            data-vv-as="Kecamatan"
            v-model="model.wilayah_pendamping.kecamatan"
            :options="dataKecamatan"
            @search="onSearchKecamatan"
            @search:focus="startSearchKecamatan"
            @change="valueHasChanged"
            transition="none"
          >
            <template slot="spinner">
              <ve-loading
                :active="selectKecamatanLoading"
                :is-full-screen="false"
                spinner="spinner"
                color="#f46a46"
                size="36"
              ></ve-loading>
            </template>
            <template slot="no-options">Ketik Nama Kecamatan</template>
            <template slot="option" slot-scope="option">
              <div class="d-center">{{ option.nama }}</div>
            </template>
            <template slot="selected-option" slot-scope="option">
              <div class="selected d-center text-dark">{{ option.nama }}</div>
            </template>
          </v-select2>
          <div
            v-show="errors.has('kecamatan')"
            class="invalid-feedback"
            v-cloak
          >
            {{ errors.first('kecamatan') }}
          </div>
        </b-form-group>
      </b-col>

      <b-col md="6" sm="12" xl="6">
        <b-form-group label="Kota / Kabupaten Administrasi" label-for="kabupaten">
          <b-form-input
            id="kabupaten"
            type="text"
            v-model="model.wilayah_pendamping.kabupaten"
            v-validate="'required'"
            name="kabupaten"
            data-vv-name="kabupaten"
            data-vv-as="Kabupaten"
            required
            readonly
            :class="{ 'is-invalid': errors.has('kabupaten') }"
          ></b-form-input>
          <div
            v-show="errors.has('kabupaten')"
            class="invalid-feedback"
            v-cloak
          >
            {{ errors.first('kabupaten') }}
          </div>
        </b-form-group>
      </b-col>
    </b-row>

    <!-- {{ model.skpd_pengampu }} -->
  </div>
</template>

<script>
export default {
  name: 'FormWilayahPendamping',
  props: {
    model: {
      type: Object,
      default: () => {},
    },
    attrPage: {
      type: Object,
      default: () => {},
    },
    pages: {
      type: Array,
      default: () => {
        return []
      },
    },
  },
  data() {
    let vm = this
    return {
      loading: false,
      selectKabupatenLoading: false,
      selectKecamatanLoading: false,
      dataKabupaten: [],
      dataKecamatan: [],
    }
  },
  computed: {},
  watch: {
    'model.wilayah_pendamping.kecamatan': function (n, o) {
      if (!this.model.wilayah_pendamping.kecamatan || o != n) {
        this.model.wilayah_pendamping.kabupaten = null
      }
    },
  },
  async created() {},
  components: {},
  methods: {
    valueHasChanged(e) {
      // const val = e
      if (e != null) {
        let idKabupaten = e.id.toString().substring(0, 4)
        if (idKabupaten == '3171') {
          this.model.wilayah_pendamping.kabupaten = 'Jakarta Selatan'
        } else if (idKabupaten == '3172') {
          this.model.wilayah_pendamping.kabupaten = 'Jakarta Timur'
        } else if (idKabupaten == '3173') {
          this.model.wilayah_pendamping.kabupaten = 'Jakarta Pusat'
        } else if (idKabupaten == '3174') {
          this.model.wilayah_pendamping.kabupaten = 'Jakarta Barat'
        } else if (idKabupaten == '3175') {
          this.model.wilayah_pendamping.kabupaten = 'Jakarta Utara'
        } else if (idKabupaten == '3101') {
          this.model.wilayah_pendamping.kabupaten =
            'Administrasi Kepulauan Seribu'
        }
        // console.log(idKabupaten)
      }
    },
    // onSearchKabupaten(search, loading) {
    //   loading(true)
    //   this.searchKabupaten(loading, search, this)
    // },
    // searchKabupaten: _.debounce((loading, search, vm) => {
    //   // let prov = "31"
    //   let kec = vm.model.wilayah_pendamping.kecamatan !== null ? vm.model.wilayah_pendamping.kecamatan : null

    //   vm.selectKabupatenLoading = true
    //   vm.$http
    //     .get(
    //       vm.$app.route('api.kabupaten.allV2', { kec: kec })
    //     )
    //     .then(res => {
    //       vm.dataKabupaten = res.data.items
    //       return res.data.items
    //     })
    //     .then(data => {
    //       vm.dataKabupaten = data
    //     })
    //     .catch(error => {})
    //     .finally(() => {
    //       loading(false)
    //       vm.selectKabupatenLoading = false
    //     })
    // }, 850),
    // startSearchKabupaten() {
    //   this.onSearchKabupaten('', () => {})
    // },

    //PIsah
    onSearchKecamatan(search, loading) {
      loading(true)
      this.searchKecamatan(loading, search, this)
    },
    searchKecamatan: _.debounce((loading, search, vm) => {
      let kab = '31'
      vm.selectKecamatanLoading = true
      vm.$http
        .get(vm.$app.route('api.kecamatan.allV2', { kab: kab }))
        .then((res) => {
          vm.dataKecamatan = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataKecamatan = data
        })
        .catch((error) => {})
        .finally(() => {
          loading(false)
          vm.selectKecamatanLoading = false
        })
    }, 850),
    startSearchKecamatan() {
      this.onSearchKecamatan('', () => {})
    },
  },
}
</script>

<style>
.center {
  display: block;
  margin-left: auto;
  margin-right: auto;
  width: 50%;
}

.card-pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}
.page-index {
  margin-left: 10px;
  width: 15px;
  height: 15px;
  border-radius: 15px;
  background: #f46a46;
}
/* .active {
  width: 20px;
  height: 20px;
  border-radius: 20px;
} */

footer {
  display: flex;
  justify-content: space-between;
}
.btn-float-left {
  float: left;
}
.btn-float-right {
  float: right;
}

.background {
  background-color: #f46a46;
  border: 2px solid white;
  color: #ffffff;
}
select {
  text-align: center;
  text-align-last: center;

  /* webkit*/
}
option {
  text-align: left;
  /* reset to left*/
}
.containeri {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  margin-top: 0;
  margin-bottom: 0;
  top: 0;
  bottom: 0;
}

p.child {
  margin-left: auto;
  margin-right: auto;
  left: 0;
  right: 0;
  text-align: center;
}

p.font {
  color: #ffffff;
  margin-left: (20 * 0.25) !important;
}

a.btn.btn-orange {
  background-color: #f46a46;
  border: 2px solid white;
  color: #ffffff;
}

.choba {
  margin-left: auto;
  margin-right: auto;
  margin-top: 0 !important;
  bottom: 0%;
  left: 0;
  right: 0;
  text-align: center;
}

#field3 > div:nth-child(1) {
  width: 100%;
}
.cover {
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
}
.cover img {
  flex-shrink: 0;
  min-width: 100%;
  min-height: 100%;
}
.remember-me .custom-control-label {
  justify-content: left !important;
}
.btn-confirm-cust,
.btn-cancel-cust {
  border-style: solid !important;
  border-width: 2px !important;
  border-top-color: rgb(70, 127, 207) !important;
  border-bottom-color: rgb(70, 127, 207) !important;
  border-left-color: rgb(70, 127, 207) !important;
  border-right-color: rgb(70, 127, 207) !important;
  font-size: 1.6rem !important;
  margin-bottom: 15px !important;
}
.btn-confirm-cust {
  color: #f46a46 !important;
  border-top-color: #f46a46 !important;
  border-bottom-color: #f46a46 !important;
  border-left-color: #f46a46 !important;
  border-right-color: #f46a46 !important;
}
.btn-confirm-cust:hover {
  background: #f46a46 !important;
  color: #ffffff !important;
}
.bb-radius {
  border-radius: 15px !important;
}
.bb-radius-left {
  border-top-left-radius: 15px;
  border-bottom-left-radius: 15px;
}
.bb-radius-right {
  border-top-right-radius: 15px;
  border-bottom-right-radius: 15px;
}
a.right > p {
  margin-top: -10px;
}
@media (max-width: 767px) {
  a.right {
    float: none !important;
  }

  .remember-me {
    float: right;
    margin-top: -45px;
  }
}
.error-feedback {
  width: 100%;
  margin-top: 0.25rem;
  font-size: 80%;
  color: #dc3545;
}
.flex-end {
  background-color: #f46a46;
  padding: 10px 0;
  display: flex;
  justify-content: flex-end;
}
</style>

<style lang="scss">
.btn-login {
  box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
  background-color: rgba(var(--brand-color), 1) !important;
  border: 1px solid rgba(var(--brand-color), 1) !important;
  color: #ffffff !important;
}

.already {
  .btn-daftar {
    color: rgba(var(--brand-color), 1) !important;
    background-color: var(--white) !important;
    border: 1px solid rgba(var(--brand-color), 1) !important;
  }
}
</style>


