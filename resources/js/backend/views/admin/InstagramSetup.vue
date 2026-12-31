<template>
  <div class="d-flex ig-wrapper">
    <b-card class="ig-inside">
      <div class="mb-4">
        <h5>Instagram Setup</h5>
      </div>
      <div>
        <fa-icon :icon="['fab', 'instagram']" size="3x"></fa-icon>
      </div>
      <div class="status mt-4">
        <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
        <div class="text-muted fs-nano py-1">Current Token : <mark>{{ model.access_token }}</mark></div>
        <div class="text-muted fs-nano">Last update : {{ model.last_update }}</div>
      </div>
      <hr>
      <div class="mt-1">
        <b-button
          variant="info"
          pill size="md"
          class="mt-3"
          @click="openPortal()">
          Generate Ulang Token
        </b-button>
      </div>
    </b-card>
  </div>
</template>

<script>
import enc from '@/backend/mixins/enc'

export default {
  name: 'InstagramInit',
  mixins: [enc],
  data() {
    return {
      loading: false,
      model: {
        app: null,
        access_token: null,
        last_update: null
      },
      uri: null
    }
  },
  created() {
    this.fetchCurrentToken()
  },
  methods: {
    showAuthWindow(options) {
      options.windowName = options.windowName ||  'ConnectWithOAuth'; // should not include space for IE
      options.windowOptions = options.windowOptions || 'location=0,status=0,width=800,height=400';
      options.callback = options.callback || function(){ window.location.reload(); };
      var that = this;
      that._oauthWindow = window.open(options.path, options.windowName, options.windowOptions);
      that._oauthInterval = window.setInterval(function(){
        if (that._oauthWindow.closed) {
          window.clearInterval(that._oauthInterval);
          options.callback();
        }
      }, 1000);
    },
    openPortal() {
      let vm = this
      var st='toolbar=0,location=0,directories=0,status=0,menubar=0,scrollbars=1,resizable=0,';
      var left = screen.width / 2 - 300, top = screen.height / 2 - 350;
      let url = this.decryptParams(window.settings.ig_setup_uri)
      this.showAuthWindow({
        path: url,
        windowOptions: st+'top=' + top + ',left=' + left + ',width=600,height=650',
        callback: function() {
          vm.fetchCurrentToken()
        }
      });
    },
    async fetchCurrentToken() {
      let vm = this
      vm.loading = true
      try {
        let { data } = await vm.$http.get(vm.$app.route('admin.setup-instagram.current'))
        let res = data.data

        if(data.status) {
          Object.keys(res).forEach(key => {
            if (key in vm.model) {
              vm.model[key] = res[key]
            }
          })
        }

      } catch (error) {
        vm.$app.error(error)
      }

      vm.loading = false
    }
  },
}
</script>

<style lang="scss">
  .ig-wrapper {
    align-items: stretch;
    border: 0 solid #000;
    box-sizing: border-box;
    display: -webkit-box;
    display: -webkit-flex;
    display: -ms-flexbox;
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
    margin: 0;
    padding: 0;
    position: relative;

    .ig-inside {
      text-align: center;
      flex-direction: row;
      flex-grow: 1;
      justify-content: center;
      margin: 0 auto;
      max-width: 435px;
      width: 100%;
    }
  }
</style>
