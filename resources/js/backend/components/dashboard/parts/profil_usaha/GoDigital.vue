<template>
  <div>
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon h4 mb-0 text-info align-self-center">
        <i class="fe fe-monitor"></i>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="h5 mb-0 title">Go Digital</div>
      </div>
      <div class="d-flex flex-row-reverse" v-if="!$app.user.is_admin_bpk">
        <b-dropdown size="sm" class="mt-n1 mb-0" right no-caret variant="link" toggle-class="text-decoration-none">
          <template slot="text">
            <span v-b-tooltip.hover title="Export">
              <i class="fe fe-more-vertical"></i>
            </span>
          </template>
          <b-dropdown-item-button @click.prevent="exportDataPerorangan">
            <span>
              <i class="fe fe-download"></i> Export Peserta Go-Digital
            </span>
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="exportDataPerplatform">
            <span>
              <i class="fe fe-download"></i> Export Platform Go-Digital
            </span>
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="exportDataEorder">
            <span>
              <i class="fe fe-download"></i> Export Peserta E-Order
            </span>
          </b-dropdown-item-button>
        </b-dropdown>
      </div>
    </div>
    <div class="d-flex flex-column mt-2">
      <div>
        <loading
          v-if="loading"
          :loading="loading"
          :counts="1"
          class="mt-n2"
          width="700"
          height="325"
          type="single-full2"
        >
        </loading>
        <template v-else>
          <template v-if="dataGoDigital > [0]">
            <vue-perfect-scrollbar class="scroll-area" :settings="psSettings">
              <ul class="list-group list-group-flush">
                <li class="list-group-item px-0" style="padding: 0rem 0rem;border: 0px solid rgba(0, 40, 100, 0.12);">
                  <!-- EORDER LINE -->
                  <template v-if="dataGoDigitalEorder > [0]">
                    <div class="row align-items-center mt-2 mb-2 pl-0 pr-3" v-for="itemsEorder in dataGoDigitalEorder" :key="itemsEorder.namee">
                      <b-col lg="1">
                        <div class="image-refs">
                          <img :src="`/assets/ref-icon/eorder.png`" class="image-avatar">
                        </div>
                      </b-col>
                      <b-col lg="11">
                        <span class="float-right text-muted">Total : {{ itemsEorder.jumlah_peserta_jakpre_di_eo }}</span>
                        <h5> {{ itemsEorder.namee }} </h5>
                        <div class="float-right text-muted percent">
                          {{ (parseInt(itemsEorder.jumlah_peserta_jakpre_di_eo) / totalUsaha)*100 | numeral('0,0.[00]') }}%
                        </div>
                        <b-progress
                          :value="(parseInt(itemsEorder.jumlah_peserta_jakpre_di_eo) / totalUsaha)*100"
                          height="10px"
                          variant="primary"
                          :animated="true"
                          style="width: 93%;"
                        ></b-progress>
                      </b-col>
                    </div>
                  </template>
                  <!-- Eorder Line -->
                  <template v-if="dataGoDigital > [0]">
                    <div class="row align-items-center mt-2 mb-2 pl-0 pr-3" v-for="items in dataGoDigital" :key="items.kategori">
                      <b-col lg="1">
                        <div class="image-refs">
                          <img :src="`/assets/ref-icon/${items.code}.png`" class="image-avatar">
                        </div>
                      </b-col>
                      <b-col lg="11">
                        <span class="float-right text-muted">Total : {{ items.jumlah }}</span>
                        <h5> {{ items.kategori }} </h5>
                        <div class="float-right text-muted percent">
                          {{ (parseInt(items.jumlah) / totalUsaha)*100 | numeral('0,0.[00]') }}%
                        </div>
                        <b-progress
                          :value="(parseInt(items.jumlah) / totalUsaha)*100"
                          height="10px"
                          variant="primary"
                          :animated="true"
                          style="width: 93%;"
                        ></b-progress>
                      </b-col>
                    </div>
                  </template>
                </li>
              </ul>
            </vue-perfect-scrollbar>
          </template>
          <template v-else>
            <ErrorMessage
              message="Belum Ada Data"
              :font-size="20"
              image="/assets/jakpreneur/report.svg"
              :image-size="300"
              class="img-error"
            ></ErrorMessage>
          </template>
        </template>
      </div>
    </div>
  </div>
</template>

<script>
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import Loading from "@/backend/components/Loading"
import ErrorMessage from "@/components/error/ErrorMessage";

  export default {
    name: 'GoDigital',
    components: {
      Loading,
      ErrorMessage,
      VuePerfectScrollbar,
    },
    data() {
      return {
        filterSelected:null,
        loading: false,
        psSettings: {
          maxScrollbarLength: 200,
          minScrollbarLength: 40,
          suppressScrollX: true,
          wheelPropagation: false,
          interceptRailY: (styles) => ({ ...styles, height: 0 })
        },
        dataGoDigital: [],
      }
    },
    dataEorder() {
      return {
        loading: false,
        psSettings: {
          maxScrollbarLength: 200,
          minScrollbarLength: 40,
          suppressScrollX: true,
          wheelPropagation: false,
          interceptRailY: (styles) => ({ ...styles, height: 0 })
        },
        dataGoDigitalEorder: [],
      }
    },
    computed: {
      totalUsaha: function() {
        var sum = 0
        sum = this.dataGoDigital.reduce(function(accumulator, item) {
          return accumulator + parseInt(item.jumlah)
        }, 0)
        return sum
      },
      totalUsahaEorder: function() {
        var sum = 0
        sum = this.dataGoDigitalEorder.reduce(function(accumulator, item) {
          return accumulator + parseInt(item.jumlah_peserta)
        }, 0)
        return sum
      },
    },
    created() {
      this.fetchData(filter)
    },
    methods:{
      async fetchData(filter) {
       // alert(filter)
        this.loading = true
        this.$http.get(
          route('admin.dashboard.go_digital',{filter: filter})
        ).then(data => {
          this.dataGoDigital = data.data[0],
          this.dataGoDigitalEorder = data.data[1]
        }).catch(error => {
          this.$app.error(error)
        }).finally(()=> this.loading = false)
      },
      async exportDataPerplatform() {
        window.location = this.$app.route('admin.dashboard.export_perplatform')
      },
      async exportDataPerorangan() {
        window.location = this.$app.route('admin.dashboard.export_perorangan')
      },
      async exportDataEorder() {
        window.location = this.$app.route('admin.dashboard.export_eorder')
      },

    }
  }
</script>

<style lang="scss" scoped>
#dashboard-profil-usaha{
  .dashb-icon{
    background-color: #fff6e7;
    padding: .45rem .55rem;
    border-radius: 6px;
    text-align: center;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    justify-content: center;
    -ms-flex-line-pack: center;
    align-content: center;
  }

  .scroll-area {
    position: relative;
    // height: calc(63vh - 55px);
    margin: auto;
  }

  .list-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 0;
    padding-left: 0;
    min-height: 355px;
    max-height: 355px;

    .image-refs {
      padding: .5rem;
      .image-avatar{
        width: 42px;
        height: 42px;
      }
    }
  }

  .img-error{
    min-height: 360px;
  }

  .percent{
    margin-top: -10px;
  }

}
</style>
