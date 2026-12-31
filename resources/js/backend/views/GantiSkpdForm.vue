<template>
  <div>
    <b-card>
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <PesertaInfo :model="profil" v-cloak></PesertaInfo>
      <br>
    </b-card>
    <b-card style="min-height:100px">
      <form @submit.prevent="onSubmit">
        <div v-if="profil.skpd">
          <b-form-group :label-cols="3">
            <template slot="label">
              SKPD Saat Ini
            </template>
            <b-card bg-variant="primary">
              <b-row no-gutters class="align-items-center">
                <b-col lg="11" class="h5">
                  <p>
                    <span v-text="profil.skpd.nama"></span>
                  </p>
                </b-col>
                <b-col
                  lg="1"
                  class="text-right"
                >
                  <b-btn
                    class="btn-details"
                    variant="light"
                    pill
                    v-b-toggle.collapse-1
                  ><i class="fe fe-chevron-up"></i
                  ></b-btn>
                </b-col>
                <b-col cols="12" class="small">
                  <b-collapse
                    id="collapse-1"
                    class="mt-2"
                  >
                    <h5>Lokasi:</h5>
                    <p>
                      <span v-text="profil.skpd.alamat"></span>
                    </p>
                    <h5>Deskripsi SKPD:</h5>
                    <p>
                      <span v-html="profil.skpd.description"></span>
                    </p>
                    <h5>Program yang di jalankan:</h5>
                    <p>
                      <span v-html="profil.skpd.program"></span>
                    </p>
                  </b-collapse>
                </b-col>
              </b-row>
            </b-card>
          </b-form-group>

          <b-form-group :label-cols="3">
            <template slot="label">
              SKPD yang diminati:
              <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
            </template>
            <div v-if="dipilihSkpd">
              <b-card bg-variant="primary">
                <b-row no-gutters class="align-items-center">
                  <b-col lg="11" class="h5">
                    <p>
                      <span v-text="skpd.nama"></span>
                    </p>
                  </b-col>
                  <b-col
                    lg="1"
                    class="text-right"
                  >
                    <b-btn
                      class="btn-details"
                      variant="light"
                      pill
                      v-b-toggle.collapse-2
                    ><i class="fe fe-chevron-up"></i
                    ></b-btn>
                  </b-col>
                  <b-col cols="12" class="small">
                    <b-collapse
                      id="collapse-2"
                      class="mt-2"
                    >
                      <h5>Lokasi:</h5>
                      <p>
                        <span v-text="skpd.alamat"></span>
                      </p>
                      <h5>Deskripsi SKPD:</h5>
                      <p>
                        <span v-html="skpd.description"></span>
                      </p>
                      <h5>Program yang di jalankan:</h5>
                      <p>
                        <span v-html="skpd.program"></span>
                      </p>
                    </b-collapse>
                  </b-col>
                </b-row>
              </b-card>
            </div>
            <div class="mt-1">
              <b-input
                class="hide-me"
                v-model="model.skpd_id"
                :required="!dipilihSkpd"
                v-validate="'required'"
                data-vv-name="skpd_id"
                data-vv-as="SKPD"
              ></b-input>
              <b-button
                variant="outline-info"
                @click="showSelectorSkpd = !showSelectorSkpd"
                ref="btnPilihSkpd"
              >Pilih SKPD</b-button>
              <invalid-feedback :error="errors.first('skpd_id')"></invalid-feedback>
              <b-modal
                id="pilihSkpd"
                v-model="showSelectorSkpd"
                size="xl"
                title="Pilih SKPD yang diminati"
                @ok="handlePilihSkpdOk"
              >
                <div>
                  <selector-skpd-custom
                    modal-id="pilihSkpd"
                    @pilih="skpdPilih"
                    @dipilih="skpdDipilih"
                    :skpd-id="skpdId">
                  </selector-skpd-custom>
                </div>
              </b-modal>
            </div>
          </b-form-group><br><hr>
          <b-row slot="footer">
            <b-col md>
              <b-button
                :to="{name: 'ganti_skpd_list'}"
                exact
                class="float-right"
                variant="danger"
                size="sm"
              >
                {{ $t('buttons.back') }}
              </b-button>
            </b-col>
            <b-col md>
              <b-button
                type="submit"
                class="float-left"
                variant="success"
                size="sm"
              >
                Save
              </b-button>
            </b-col>
          </b-row>
        </div>
        <div v-else>
          <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65" style="min-height:50px"></ve-loading>
        </div>
      </form>
    </b-card>
  </div>
</template>

<script>
import PesertaInfo from './parts/PesertaInfo'
import SelectorSkpdCustom from '../../../js/components/SelectorSkpdCustom.vue'


export default {
  name: 'GantiSkpdForm',
  components: { PesertaInfo, SelectorSkpdCustom },
  props: {
    id: {
      type: String,
      default: ''
    }
  },
  data(){
    return {
      modelName: 'peserta',
      resourceRoute: 'peserta',
      profil: {},
      showSelectorSkpd: false,
      model:{
        skpd_id: null,
      },
      selectedSkpd: null,
      skpd: null,
      skpdId: null
    }
  },
  computed: {
    dipilihSkpd() {
      return this.skpd !== null
    },
  },
  created() {
    this.fetchPeserta()
  },
  methods: {
    async fetchPeserta() {
      this.loading = true
      let { data } = await this.$http.get(
        this.$app.route('admin.peserta.show', { peserta: this.id })
      )
      this.profil = data
      this.loading = false
    },
    skpdDipilih(item) {
      this.model.skpd_id = item.id
      this.skpd = item
    },
    skpdPilih(item) {
      this.selectedSkpd = item
    },
    handlePilihSkpdOk(event) {
      this.model.skpd_id = this.selectedSkpd.id
      this.skpd = this.selectedSkpd
    },
    async onSubmit() {
      this.loading = true

      let router = this.$router
      let action = this.$app.route('admin.peserta.gantiSkpd',{
          [this.modelName]: this.id
        })
      let formData = this.$app.objectToFormData(this.model)

      formData.append('_method', 'PATCH')

      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty[data.status](data.message)
        router.go(-1)

      } catch (error) {
        if (error.response.status === 422) {
          this.validation = error.response.data
          return
        }

        if (error.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          windows.location.href = '/login'
          return
        }
        this.$app.error(error)
      }
    },
  }
}
</script>

<style lang="scss" scoped>
  .btn-details{
    width: 30px;
    height: 30px;
    box-shadow: 0 1px 4px -1px rgba(150,170,180,0.5);
    text-align: center;
    padding: 6px 0;
    font-size: 16px;
    line-height: 1.5;
    border-radius: 15px;
    color: #aaa;
    transition: all 0.25s ease 0s;
    transform: rotate(0deg);
    &.collapsed {
      transform: rotate(180deg)
    }
    i{
      position: relative;
      top: -3px;
    }
  }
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
</style>
