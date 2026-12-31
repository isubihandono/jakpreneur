<template>
  <div>
    <!-- <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading> -->
    <b-row>
      <b-col
        sm="12"
        xl="12"
        style="background: #f46a46; padding: 10px; border-radius: 1em"
        class="shadow rounded-lg"
      >
        <h4 class="text-center text-white">Pilih SKPD Pengampu</h4>
      </b-col>
    </b-row>
    <b-row>
      <b-col cols="12" class="shadow">
        <div class="m-10">
          <b-card
            no-body
            class="text-center"
            v-if="this.model.jenis_usaha.length > 0"
          >
            <div class="bg-light p-10 d-flex flex-column">
              <b-button
                variant="outline-primary"
                v-for="(skpd, index) in options"
                :key="index"
                :value="skpd.id"
                :model="model.skpd_pengampu"
                @click="handleChange(skpd.id)"
                class="mr-2"
              >
                {{ (index + 1) + '. ' + skpd.text }}
              </b-button>
            </div>
            <div class="bg p-10 mt-4" v-show="this.model.skpd_pengampu">
              <b class="alert alert-warning">
                <i class="fe fe-check-circle text-success mr-2"></i>
                {{
                  this.model.skpd_pengampu
                    ? filterOptions(this.model.skpd_pengampu)[0].text
                    : ''
                }}
              </b>
            </div>
          </b-card>
          <b-card v-else>
            <div class="alert alert-info text-center">
              <h4 class="text-center">Anda belum memilih Jenis Usaha !</h4>
            </div>
          </b-card>
        </div>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'FormSKPDPengampu',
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
      options: this.model.jenis_usaha
        ? this.model.jenis_usaha[0].skpd_pengampu
        : [
            { id: 'Dinas KPKP', text: 'Dinas KPKP' },
            { id: 'Dinas TKTE', text: 'Dinas TKTE' },
            { id: 'Dinas Sosial', text: 'Dinas Sosial' },
            { id: 'Dinas PPAPP', text: 'Dinas PPAPP' },
            { id: 'Dinas Parekraf', text: 'Dinas Parekraf' },
            { id: 'Dinas PPKUKM', text: 'Dinas PPKUKM' },
          ],
    }
  },
  computed: {},
  watch: {},
  async created() {},
  components: {},
  methods: {
    filterOptions(id) {
      return this.options.filter((option) => option.id === id)
    },
    handleChange(event) {
      this.model.skpd_pengampu = event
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


