<template>
  <div class="kriteria-quest p-2">
    <template v-if="items">
      <b-form-checkbox-group
        v-model="selectedQuest"
        :options="items"
        class="mb-3 fs-sm"
        value-field="id"
        text-field="nama"
        stacked
      ></b-form-checkbox-group>
    </template>
    <template v-else>
      <div class="text-center">
        Quest Tidak Ditemukan
      </div>
    </template>
  </div>
</template>

<script>
export default {
  name: 'KurasiQuest',
  props: {
    items: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      selectedQuest: [],
      quests: []
    }
  },
  watch: {
    'selectedQuest':function(o, n) {
      this.$emit('selected', this.selectedQuest)
    },
    'items':function(o, n) {
      this.selectedQuest = []
    }
  },
  created() {},
  methods: {
    isSelected(item) {
      return (this.selectedQuest && this.selectedQuest.slug_path == item.slug_path)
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
