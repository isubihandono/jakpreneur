<template>
  <div class="mx-n3 my-3 skpd-pengampu">
    <div class="ml-3 h4 brand-color mb-1">
      Hai <span class="jakpreneur-color">{{ model.nama }},</span> Silakan Pilih SKPD Pengampu
    </div>
    <b-row class="skpd-pengampu--wrapper justify-content-center">
      <template v-if="model.jenis_usaha.length > 0">
        <template v-for="(item, key) in options">
          <b-col lg="4" class="item" :key="key" @click="pilihSKpd(item)">
            <div :class="`inner d-flex flex-column ${item.id == selected ? 'selected' : ''}`">
              <div class="mt-1 skpd-name text-capitalize mr-3">{{ item.text }}</div>
              <div class="mt-auto">
                <b-button
                  block
                  class="mb-0 text-capitalize"
                  id="button-pilih-skpd"
                  pill
                  size="xs"
                  variant="info"
                >Pilih SKPD</b-button>
              </div>
            </div>
          </b-col>
        </template>
      </template>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'SkpdPengampu',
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
    return {
      loading: false,
      selected: null,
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
  created() {
    this.selected = this.model?.skpd_pengampu
  },
  methods: {
    pilihSKpd(item) {
      this.selected = item.id
      this.$emit('input', {data:item.id, type:'skpd_pengampu'})
    }
  }
}
</script>

<style lang="scss">
  .skpd-pengampu {
    &--wrapper {
      .item {
        .inner {
          padding: 1.6rem;
          margin: 1.2rem;
          border-radius: .75rem;
          box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
          position: relative;
          min-height: 165px;
          max-height: 165px;
          transition: all ease-in .3s;

          &:hover {
            background: rgba(255, 244, 242, .5);
            cursor: pointer;
          }

          #button-pilih-skpd {
            text-shadow: none;
            font-size: .9rem;
            border-radius: .73rem !important;
          }

          .skpd-name {
            margin-bottom: 1.4rem;
          }

          &.selected {
            background: #fff4f2;

            &::before {
              content: '';
              position: absolute;
              top: 20px;
              right: 20px;
              width: 25px;
              height: 25px;
              border-radius: 50%;
              background: #f46a46;
            }

            &::after {
              font-family: 'feather' !important;
              font-style: normal;
              font-weight: normal;
              font-variant: normal;
              text-transform: none;
              line-height: 1;
              content: "\E92A";
              position: absolute;
              top: 26px;
              right: 15px;
              width: 25px;
              height: 25px;
              color: #fff;
            }

            #button-pilih-skpd {
              text-shadow: none;
              background: #117a8b;
              border-color: #10707f;
            }
          }
        }
      }
    }
  }
</style>
