<template>
  <div>
    <div class="mb-2">{{ type | title }}</div>
    <b-form-select v-model="exportYear" :options="optYear"></b-form-select>
    <div class="mt-3">
      <b-button
        block
        variant="success"
        :disabled="!exportYear || loading"
        @click.prevent="exportData()"
      ><i class="fe fe-download"></i> {{ loading ? 'Loading' : 'Export' }}</b-button>
    </div>
  </div>
</template>

<script>
import { saveAs } from 'file-saver';
import enc from '@/backend/mixins/enc'

export default {
  name: 'KonfirmasiExport',
  filters: {
    title: function (text) {
      if (!text) return ''
      const words = text.split("-");
      return words.map((word) => {
        return word[0].toUpperCase() + word.substring(1);
      }).join(" ");
    }
  },
  mixins: [enc],
  props: {
    url: {
      type: String,
    },
    type: {
      type: String,
      default: null
    },
    tahun: {
      type: String,
      default: null
    },
    optYear: {
      type: Array,
      default: () => []
    },
  },
  data() {
    return {
      exportYear:this.tahun,
      exportType:this.type,
      loading: false
    }
  },
  methods: {
    async exportData() {
      let years = {'tahun':this.exportYear}
      let type = {'type':this.exporType}
      const encParam = this.encryptParams(JSON.stringify(years))
      this.loading=true

      this.handleOnExport(encParam)
    },
    handleOnExport(param) {
      this.loading=true
      let fd = param
      Promise.resolve(fd)
        .then(fd => this.$http.get(route(this.url, {params:fd}),
          {
            responseType: 'arraybuffer',
            headers: { 'Content-Type': 'blob' }
          },
        ))
        .then(res => {
          if (res.status == 200 ) {
            const filename = res.headers['content-disposition'].split(';').pop().split('=').pop().replaceAll('"', '')
            const blob = new Blob([res.data], { type: res.headers['content-type'] })
            saveAs(blob, filename)
          } else {
            this.$app.error('Proses Ekspor Data Bermasalah')
          }
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => {
          this.loading=false
        })
    }
  }
}
</script>

<style>

</style>
