<template>
  <div>
    <ve-loading
    :active="loading"
    :is-full-screen="false"
    spinner="spinner"
    color="#f46a46"
    size="65"
    ></ve-loading>

    <b-form @submit.prevent="onSubmit">
      <b-row class="justify-content-center pendaftaran">
        <b-col xl="12">
          <b-card>
            <b-form-group :label-cols="12">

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
                  <template v-if="data.jenis_jawaban == 'radio'">
                    {{key+1}} . &nbsp;&nbsp; {{ data.pertanyaan }}
                    <b-form-group class="radio-warga mt-4">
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
                  </b-form-group>
                </template>

                <template v-if="data.jenis_jawaban == 'pilihan'">
                  <b-form-group label-for="nama_komersil" :label-cols="12">
                    <template slot="label">
                      {{key+1}} . &nbsp;&nbsp; {{ data.pertanyaan }}
                      <b-badge pill variant="danger" class="ml-2 badge-required">Pilih Nama Bank</b-badge>
                    </template>
                    <v-multiselect
                    :id="`rad-${key}-${idx}`"
                    :name="`rad-${key}`"
                    v-model="model.ans[key]"
                    :options="dataKomersil"
                    :multiple="true"
                    :close-on-select="true"
                    placeholder=""
                    track-by="nama_komersil"
                    label="nama_komersil"
                    >
                    <template slot="loading">
                      <ve-loading :active="loadingKomersil" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                    </template>
                    <template slot="noResult">Data tidak ditemukan</template>
                  </v-multiselect>
                </b-form-group>
              </template>
              <!-- <b-form-group label-for="data_checkbox" :label-cols="12">
                <template v-if="data.jenis_jawaban == 'checkbox'">
                  <template slot="label">
                    {{key+1}} . &nbsp;&nbsp; {{ data.pertanyaan }}
                  </template>
                  <v-multiselect
                  :id="`checkbox`"
                  :name="`checkbox`"
                  v-model="model.value"
                  :options="options.name"
                  :multiple="true"
                  :close-on-select="true"
                  placeholder=""
                  track-by="data_checkbox"
                  label="data_checkbox"
                  >
                  <template slot="loading">
                    <ve-loading :active="loadingKomersil" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                  </template>
                  <template slot="noResult">Data tidak ditemukan</template>
                </v-multiselect>
              </template>
            </b-form-group> -->

            <template v-if="data.jenis_jawaban == 'checkbox'">
              <b-form-group label-for="data_checkbox" :label-cols="12">
                <template slot="label">
                    {{ `${key+1}. ${data.pertanyaan}` }}
                </template>
                <b-form-select
                :id="`rad-${key}-${idx}`"
                :name="`rad-${key}`"
                v-model="model.ans[key]"
                :options="data.options"
                v-validate="'required'"
                :data-vv-name="`${model.ans[key]}`"
                :data-vv-as="data.pertanyaan"
                required
                :class="{'is-invalid': errors.has(`${model.ans[key]}`), 'w-100':true}"
                >
              </b-form-select>
              <invalid-feedback :error="errors.first(`${model.ans[key]}`)"></invalid-feedback>
            </b-form-group>
          </template>
          <br/>
        </div>
      </template>

    </b-form-group>

    <b-form-group>
      <b-button
      variant="success"
      type="submit"
      size="md"
      class="ripple"
      >
      Kirim
      <i class="fe fe-arrow-right-circle ml-2"></i>
    </b-button>
  </b-form-group>
</b-card>
</b-col>
</b-row>
</b-form>
</div>
</template>

<script>
// import { Validator } from 'vee-validate'
// import { idnLanguage } from 'vuejs-datepicker/dist/locale'
import moment from 'moment'

export default {
  name: 'modalumkm',

  data() {
    return {
      loading: false,
      loadingKomersil: false,
      dataKomersil: [],
      model: {
        nama_komersil: null,
        ans: [],
        question: [],
        nik: this.$app.user.username,
        user_id: this.$app.user.id,
      },
      pertanyaan: [],
    }
  },
  computed: {

  },
  async created() {
    this.getPertanyaan()
  },
  methods: {

    getDataKomersil(data){
      if (data) {
        this.$http
        .get(this.$app.route('admin.namabank.search', {search : data}))
        .then(res => {
          let nama_komersil = res.data.items.map(el => {
            return {
              id:el.id,
              nama_komersil:el.nama_komersil
            }
          })
          this.model.nama_komersil = nama_komersil
        })

        .catch(error => {})
        .finally(() => {
          this.loadingKomersil = false
        })
      }
    },

    formatTanggal(date) {
      return moment(date).format('YYYY-MM-DD')
    },

    async getPertanyaan() {
      vm.$http
      .get(
      vm.$app.route('admin.getPertanyaan.umkm-hijau', {})
      )
      .then(data => {
        this.pertanyaan = data.data
      })
      this.onSearchKomersil(true)
      this.getDataKomersil(this.model.nama_komersil)
    },

    async onSubmit() {
      let quest = []
      Object.values(this.pertanyaan).forEach(function(value, key) {
        quest[key] = value.id
      })

      // this.loading = true
      let action = this.$app.route('admin.umkm-hijau.store')
      this.model.question = quest
      let formData = this.$app.objectToFormData(this.model)
      try {
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          window.location.reload()
        } else {
          // router.go(-1)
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
    },

    onSearchKomersil(loading) {
      setTimeout(() => {
        this.searchKomersil(loading, this)
      }, 500);
    },
    searchKomersil: _.debounce((loading, vm) => {
      vm.loadingKomersil = true

      vm.$http
      .get(vm.$app.route('admin.namabank.search'))
      .then(res => {
        vm.dataKomersil = res.data.items
        return res.data.items
      })
      .catch(error => {})
      .finally(() => {
        vm.loadingKomersil = false
      })
    }, 350),
    startSearchKomersil() {
      this.onSearchKomersil('', () => {})
    },


  },
}
</script>

<style scoped>
.form-datepicker input {
  display: block;
  width: 100%;
  height: calc(1.5em + 0.75rem + 2px);
  padding: 0.375rem 0.75rem;
  font-size: 1rem;
  font-weight: 400;
  line-height: 1.5;
  color: #495057;
  background-color: #fff;
  background-clip: padding-box;
  border: 1px solid #ced4da;
  border-radius: 0;
}
</style>

<style>
@media (max-width: 734px) {
  .tooltip {
    display: none;
  }
  .tooltip-arrow {
    display: none;
  }
}
</style>
<style lang="scss">
#kelompok_sasaran {
  label {
    cursor: pointer;
  }
}

.wizard {
  .wizard-item {
    padding: 2rem;
  }
}

#pendaftaran-peserta {
  @media (min-width: 1280px) {
    .modal-xl {
      max-width: 1140px !important;
    }
  }
  // @media (min-width: 576px) {
    //   padding-left: 0 !important;
    //   .modal-dialog {
      //     max-width: 550px;
      //   }
      // }
    }
  </style>
