<template>
  <div class="kriteria-group-lists p-2">
    <div class="row justify-content-center align-items-center">
      <template v-if="kriterias">
        <template v-for="(kriteria, key) in kriterias">
          <div :key="key" class="col-3 p-3 group-items" @click="select(kriteria)">
            <div class="items fw-600 d-flex justify-content-center align-items-center flex-column" :class="{
              'selected':isSelected(kriteria)
            }">
              <b-img :src="`${kriteria.icon}`" width="60px"></b-img>
              <div class="items--label">
                {{ kriteria.nama }}
              </div>
            </div>
          </div>
        </template>
      </template>
      <template v-else>
        <div class="text-center">
          Jenis Usaha Ditemukan
        </div>
      </template>
    </div>
  </div>
</template>

<script>
export default {
  name: 'JenisUsaha',
  props: {
    peserta: {
      type: Object,
      default: () => {}
    }
  },
  data() {
    return {
      selectedJenisUsaha: null,
      kriterias: []
    }
  },
  created() {
    this.fetchKriteria()
  },
  methods: {
    async fetchKriteria(){
      let url = this.$app.route('admin.kurasi.all-kriteria')
      let {data} = await this.$http.get(url)
      this.kriterias = data.data
    },
    select(item) {
      this.$emit('selected', item)
      return this.selectedJenisUsaha = item
    },
    isSelected(item) {
      return (this.selectedJenisUsaha && this.selectedJenisUsaha.slug_path == item.slug_path)
    }
  }
}
</script>

<style lang="scss">
  .kriteria-group-lists {
    .group-items {
      padding: 1rem;
      .items {
        padding: .8rem;
        border-radius: .6rem;
        transition: all ease-in .3s;
        box-shadow: rgba(0, 0, 0, 0.06) 0px 1px 8px 1px;

        &--label {
          margin-top: 1.3rem;
          font-size: .8rem;
          text-align: center;
        }

        &:hover {
          cursor: pointer;
          background: #f46a46;
          color: #fff;
        }

        &.selected {
          background: #f46a46;
          color: #fff;
        }
      }
    }
  }
</style>
