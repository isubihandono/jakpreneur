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
              <template slot="label" v-for="(data, key) in pertanyaanPemodalan">
                <div :key="key">
                  <b-form-input
                  style="display: none;"
                  :id="`quest-${key}`"
                  v-model="data.id"
                  readonly
                  data-vv-name="id_pertanyaan"
                  data-vv-as="pertanyaan"
                  ></b-form-input>
                  {{key+1}} . &nbsp;&nbsp; {{ data.pertanyaan }}
                  <b-form-group class="radio-warga mt-4">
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
                  </template>
                </b-form-group>
                <br />
              </div>
            </template>
          </b-form-group>
        </b-card>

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
  name: 'modalpemodalan',

  // provide() {
    //   return {
      //     ['getParentValidator']: this.$validator,
      //   }
      // },
      data() {
        return {
          loading: false,
          model: {
            ans: [],
            question: [],
            nik: this.$app.user.username,
            user_id: this.$app.user.id,
          },
          pertanyaanPemodalan: [],
        }
      },
      async created() {
        this.getPertanyaanPemodalan()
      },
      methods: {

        formatTanggal(date) {
          return moment(date).format('YYYY-MM-DD')
        },

        async getPertanyaanPemodalan() {
          vm.$http
          .get(
          vm.$app.route('admin.getPertanyaan.pemodalan', {})
          )
          .then(data => {
            this.pertanyaan = data.data
          })
        },

        async onSubmit() {
          let quest = []
          Object.values(this.pertanyaan).forEach(function(value, key) {
            quest[key] = value.id
          })

          this.loading = true
          let action = this.$app.route('admin.umkm-pemodalan.store')
          this.model.question = quest
          let formData = this.$app.objectToFormData(this.model)
          try {
            let { data } = await this.$http.post(action, formData)
            this.$app.noty[data.status](data.message)
            if (data.status == 'success') {
              window.location.reload()
            } else {
              router.go(-1)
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
