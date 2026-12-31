<template>
  <div class="upload-drag">
    <ve-loading :active="$refs.upload && $refs.upload.active" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div class="upload">
      <ul v-if="files.length">
        <li v-for="file in files" :key="file.id">
          <span>{{ file.name }}</span> -
          <span>{{ file.size | formatSize }}</span> -
          <b-badge variant="danger" v-if="file.error" v-cloak>{{ errorMessage(file.error) }}</b-badge>
          <b-badge variant="success" v-else-if="file.success">success</b-badge>
          <b-badge variant="info" v-else-if="file.active">active</b-badge>
          <span v-else></span>
        </li>
      </ul>
      <div v-else>
        <b-card bg-variant="info">
          <h4 class="text-center py-5">Drop files disini untuk upload atau klik tombol Pilih File</h4>
        </b-card>
      </div>

      <div v-show="$refs.upload && $refs.upload.dropActive" class="drop-active">
        <h3>Drop files disini untuk upload</h3>
      </div>

      <div class="upload-btn">
        <file-upload
          class="btn btn-primary"
          :post-action="postRoute"
          :put-action="putRoute"
          :multiple="multiple"
          :drop="dropZone"
          v-model="files"
          :data="data"
          :size="maxSize"
          :extensions="extensions"
          :accept="acceptFile"
          @input-file="inputFile"
          ref="upload"
          :headers="{'X-CSRF-Token': csrf_token}"
          :name="name"
        >
          <i class="fe fe-plus"></i>
          Pilih file
        </file-upload>
        <button
          type="button"
          class="btn btn-success"
          v-if="!$refs.upload || !$refs.upload.active"
          @click.prevent="$refs.upload.active = true"
        >
          <i class="fe fe-arrow-up" aria-hidden="true"></i>
          Mulai Upload
        </button>
        <button
          type="button"
          class="btn btn-danger"
          v-else
          @click.prevent="$refs.upload.active = false"
        >
          <i class="fa fa-stop" aria-hidden="true"></i>
          Batalkan Upload
        </button>
      </div>
    </div>
  </div>
</template>

<script>
// import FileUpload from 'vue-upload-component'
import FileUpload from '../../components/Plugins/FileUpload'

export default {
  name: 'UploadFile',
  components: {
    FileUpload
  },
  props: {
    data: {
      type: Object,
      default: () => {}
    },
    multiple: {
      type: Boolean,
      default: true
    },
    dropZone: {
      type: Boolean,
      default: true
    },
    postRoute: {
      type: String,
      default: null
    },
    maxSize: {
      type: Number,
      default: 1024 * 1024
    },
    extensions: {
      type: Array,
      default: () => ['pdf', 'jpg', 'png']
    },
    name: {
      type: String,
      default: 'file',
    },
    acceptFile: {
      type: String,
      default: null
    },
    putRoute: {
      type: String,
      default: null
    }
  },
  data() {
    return {
      files: [],
      csrf_token: null
    }
  },
  mounted() {
    this.csrf_token = window._token
  },
  methods: {
    errorMessage(error) {
      if (error == 'size') {
        this.$app.error(
          'File yang diupload melebihi maximum ukuran file yang dibolehkan!'
        )
        return 'ukuran file terlalu besar'
      }
      if (error == 'extension') {
        this.$app.error('Jenis/Extensi file bukan termasuk yang dibolehkan!')
        return 'jenis/ekstensi file tidak dibolehkan'
      }

      if (error == 'denied') {
        this.$app.error('Upload file tidak dibolehkan!')
        return 'upload file tidak dibolehkan'
      }

      if (error == 'timeout') {
        this.$app.error('Timeout! Koneksi internet tidak memadai.')
        return 'timeout'
      }

      if (error == 'network') {
        this.$app.error('Tidak ada koneks internet!')
        return 'tidak ada internet'
      }

      if (error == 'server') {
        this.$app.error('Server error!')
        return 'Server error'
      }

      return 'unknown'
    },
    inputFile(newFile, oldFile) {
      if (newFile && !oldFile) {
        // Add file
      }

      if (newFile && oldFile) {
        // Update file

        // Start upload
        if (newFile.active !== oldFile.active) {
          // console.log('Start upload', newFile.active, newFile)
          // min size
          // if (newFile.size >= 0 && newFile.size < 100 * 1024) {
          //   newFile = this.$refs.upload.update(newFile, {error: 'size'})
          // }
        }

        // Upload progress
        if (newFile.progress !== oldFile.progress) {
          // console.log('progress', newFile.progress, newFile)
        }

        // Upload error
        if (newFile.error !== oldFile.error) {
          // console.log('error', newFile.error, newFile)
          this.$emit('on-error', newFile.error)
        }

        // Uploaded successfully
        if (newFile.success !== oldFile.success) {
          // console.log('success', newFile.success, newFile)
          this.$emit('on-success', true)
        }
      }

      if (!newFile && oldFile) {
        // Remove file

        // Automatically delete files on the server
        if (oldFile.success && oldFile.response.id) {
          // $.ajax({
          //   type: 'DELETE',
          //   url: '/file/delete?id=' + oldFile.response.id,
          // });
        }
      }

      // Automatic upload
      // if (Boolean(newFile) !== Boolean(oldFile) || oldFile.error !== newFile.error) {
      //   if (!this.$refs.upload.active) {
      //     this.$refs.upload.active = true
      //   }
      // }
    }
  }
}
</script>

<style>
.upload-drag label.btn {
  margin-bottom: 0;
  margin-right: 1rem;
}
.upload-drag .drop-active {
  top: 0;
  bottom: 0;
  right: 0;
  left: 0;
  position: fixed;
  z-index: 9999;
  opacity: 0.6;
  text-align: center;
  background: #000;
}
.upload-drag .drop-active h3 {
  margin: -0.5em 0 0;
  position: absolute;
  top: 50%;
  left: 0;
  right: 0;
  -webkit-transform: translateY(-50%);
  -ms-transform: translateY(-50%);
  transform: translateY(-50%);
  font-size: 40px;
  color: #fff;
  padding: 0;
}
</style>
