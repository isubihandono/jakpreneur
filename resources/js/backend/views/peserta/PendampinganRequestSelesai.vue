<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false">
      <b-card bg-variant="danger" no-body class="m-0">
        <b-card-body class="p-0">
          <b-progress class="m-3">
            <b-progress-bar variant="danger" :value="100" animated>
              <span class="px-5 py-5 text-white">Sedang diproses...</span>
            </b-progress-bar>
          </b-progress>
        </b-card-body>
      </b-card>
    </ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card class="m-0">
            <template slot="header">
              <h3 class="card-title px-0">
                <i class="fe fe-check"></i>
                Nomor Pengajuan #{{ item.id }}
              </h3>
            </template>
            <b-form-group label-for="nama" :label-cols="3">
              <template slot="label">
                Atas Nama Pendamping:
              </template>
              <b-row>
                <b-col md="12">
                  <span class="font-weight-bold">{{
                    _.get(item, 'response.pendamping.nama')
                  }}</span>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group label-for="rating" :label-cols="3">
              <template slot="label">
                Beri Rating Kepuasan Pendampingan:
              </template>
              <b-row>
                <b-col md="12">
                  <star-rating
                    :show-rating="false"
                    :star-size="56"
                    text-class="rating-text"
                    @rating-selected="setRating"
                  ></star-rating>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group label-for="saran" :label-cols="3">
              <template slot="label">
                Kritik dan Saran:
              </template>
              <b-row>
                <b-col md="12">
                  <b-form-textarea
                    id="saran"
                    max="191"
                    v-validate="'max:191'"
                    data-vv-name="saran"
                    name="saran"
                    placeholder
                    rows="4"
                    v-model="model.saran"
                    :state="errors.has('saran') ? 'invalid' : null"
                    @:keyup="liveCountDown"
                  ></b-form-textarea>
                  <p
                    class="text-right text-small"
                    v-bind:class="{ 'text-danger': generateErr }"
                  >
                    {{ totalRemainCount }}
                  </p>
                  <span
                    v-show="errors.has('saran')"
                    class="text-danger font-size-10 font-italic"
                  >{{ errors.first('saran') }}</span
                  >
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label-for="pernyataan"
              style="margin-bottom: 4rem;"
              :label-cols="3"
            >
              <template slot="label"> </template>
              <b-form-checkbox
                id="pernyataan"
                v-model="pernyataan"
                required
                size="lg"
                value="accepted"
                unchecked-value="not_accepted"
              >
                <p>
                  Dengan ini saya menyatakan bahwa pendampingan tersebut sudah
                  selesai.
                </p>
              </b-form-checkbox>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$emit('cancelled', true)"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >
                  Batal
                </b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pernyataan == 'not_accepted'"
                >
                  Simpan
                </b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import StarRating from 'vue-star-rating'
import { createNamespacedHelpers } from 'vuex'
const pendampinganStore = createNamespacedHelpers('pendampinganrequest')

export default {
  name: 'PendampinganRequestForm',
  components: {
    StarRating
  },
  props: {
    item: {
      type: Object,
      default: () => {}
    }
  },
  data() {
    return {
      pernyataan: 'not_accepted',
      limitmaxCount: 191,
      totalRemainCount: 191,
      generateErr: false,
      model: {
        slug_path: '',
        rating: 0,
        saran: ''
      }
    }
  },
  computed: {
    ...pendampinganStore.mapState({
      loading: 'loadingSimpan'
    })
  },
  async created() {
    this.prepareForm()
  },
  methods: {
    ...pendampinganStore.mapActions({
      selesai: 'selesai'
    }),
    prepareForm() {
      this.model.slug_path = this.item.slug_path
    },
    setRating(rating) {
      this.model.rating = rating
    },
    liveCountDown: function() {
      this.totalRemainCount = this.limitmaxCount - this.model.saran.length
      this.generateErr = this.totalRemainCount < 0
    },
    async onSubmit() {
      let valid = await this.$validator.validateAll().then(result => {
        if (result) {
          return true
        }
        return false
      })
      if (!valid) return
      this.selesai(this.model).then(response => {
        if (!response.status) {
          this.$app.errorAlert(_.get(response, 'message'))
        } else {
          this.$app.noty.success(_.get(response, 'message'))
          this.$emit('submitted', true)
        }
      })
    }
  }
}
</script>

<style scoped>
.badge-required {
  border: 1px solid #f46a46 !important;
  background: #fff !important;
  color: #f46a46 !important;
}
.rating-text {
  font-weight: bold;
  font-size: 1.9em;
  border: 1px solid #cfcfcf;
  padding-left: 10px;
  padding-right: 10px;
  border-radius: 5px;
  color: #9f2d2d;
  background: #fff;
}
</style>
