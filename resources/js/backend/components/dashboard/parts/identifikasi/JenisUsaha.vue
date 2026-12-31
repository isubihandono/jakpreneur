<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <!-- <fa-icon icon="shop"></fa-icon> -->
        <i class="fe fe-shopping-bag"></i>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Jenis Usaha</div>
      </div>
      <div class="d-flex flex-row-reverse">
        <b-button
          variant="outline-primary"
          pill
          @click.prevent="exportData()"
          size="sm"
          v-b-tooltip.hover.left
          title="Export CSV"
        >
          <i class="fe fe-download"></i>
        </b-button>
      </div>
    </div>
    <div class="d-flex flex-column mt-2">
      <div v-if="dataJenisusaha > [0]">
        <loading
          v-if="loading"
          :loading="loading"
          :counts="1"
          class="mt-n2"
          width="700"
          height="425"
          type="single-full2"
        >
        </loading>
        <template v-else>
          <ul class="list-group list-group-flush scroll-down">
            <li class="list-group-item px-0">
              <div class="row align-items-center mb-3" v-for="usaha in dataJenisusaha" :key="usaha.jenis_usaha">
                <div class="col-auto">
                  <div class="avatar rounded-circle">
                    <img :src="`/assets/jakpreneur/icons/jenis_usaha/${usaha.id}.svg`" class="image-avatar">
                  </div>
                </div>
                <div class="col">
                  <span class="float-right text-muted">Total: {{ usaha.jumlah }}</span>
                  <h5>{{ usaha.jenis_usaha }}</h5>
                  <b-progress
                    :value="(parseInt(usaha.jumlah) / totalUsaha)*100"
                    height="5px"
                    variant="primary"
                    :animated="true"
                    style="width: 100%;"
                  ></b-progress>
                </div>
              </div>
            </li>
          </ul>
        </template>
      </div>
      <div v-else>
        <ErrorMessage
          message="Belum Ada Data Jenis Usaha"
          :font-size="20"
          image="/assets/jakpreneur/report.svg"
          :image-size="300"
          class="img-error"
        ></ErrorMessage>
      </div>
    </div>
  </div>
</template>

<script>
import Loading from "@/backend/components/Loading"
import ErrorMessage from "@/components/error/ErrorMessage";

export default {
  name: 'JenisUsaha',
  components: {
    Loading,
    ErrorMessage
  },
  data() {
    return {
      loading: false,
      dataJenisusaha: []
    }
  },
  computed: {
    totalUsaha: function() {
      var sum = 0
      sum = this.dataJenisusaha.reduce(function(accumulator, item) {
        return accumulator + parseInt(item.jumlah)
      }, 0)
      return sum
    },
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      this.$http
        .get(route('admin.dashboard-identifikasi.identifikasi_jenis_usaha'))
        .then(jenis_usaha => {
          this.dataJenisusaha = jenis_usaha.data
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => (this.loading = false))
    },
    exportData(){
      window.location = this.$app.route('admin.dashboard-identifikasi.export-jenis-usaha', {
        exportData: true,
      })
    }
  }
}
</script>

<style lang="scss">
.list-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 0;
  padding-left: 0;
  min-height: 355px;
  max-height: 355px;
  &.scroll-down{
    overflow-x: hidden;
    overflow-y: scroll;
    padding-right: 10px;
  }

  .image-avatar{
    margin-top: 5px;
    margin-left: 2px;
  }

  .rounded-circle{
    background-color: #fff6e7;
  }

  .avatar{
    width: 50px;
    height: 50px;
  }
}

.img-error{
  min-height: 360px;
}
</style>
