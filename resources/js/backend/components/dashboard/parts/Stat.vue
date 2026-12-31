<template>
  <div class="dashboard-components pt-4">
    <div class="d-flex justify-content-start align-content-center">
      <div :class="`dashb-icon dashb-cust bgc-${bgColor} align-self-center`">
        <fa-icon :icon="`${icon}`"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div :class="`title small txt-${textColor}`">{{ title }}</div>
        <div class="content-dashboard">
          <div :class="`total-peserta mb-0 txt-${textColor}`">{{ jumlah | numeral('0,0.') }}</div>
        </div>
      </div>
    </div>
    <template v-if="!noProgress">
      <b-progress :value="jumlah" :max="maxValue" height="6px" :variant="progressColor" striped class="mb-0 mt-2"></b-progress>
      <div :class="`group-label mt-2`">{{ percentage }}</div>
      <div v-if="groupLabel" :class="`group-label mt-0`">{{ groupLabel }}</div>
    </template>
    <slot name="detail"></slot>
  </div>
</template>

<script>
export default {
  name: 'Stat',
  props: {
    jumlah: {
      type: [Number, String],
      default: 0,
    },
    maxValue: {
      type: [Number, String],
      default: 0,
    },
    icon: {
      type: String,
      default: 'users',
    },
    title: {
      type: String,
      default: 'Peserta',
    },
    textColor: {
      type: String,
      default: 'dark',
    },
    bgColor: {
      type: String,
      default: '',
    },
    groupLabel: {
      type: String,
      default: 'Jakpreneur',
    },
    noProgress: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {

    }
  },
  computed: {
    progressColor() {
      return this.groupLabel == 'Jakpreneur' ? 'orange' : 'info';
    },
    percentage() {
      let percent = (this.jumlah / this.maxValue) * 100
      return !Number.isNaN(percent) ? percent.toFixed(1) + ' %' : 0 +' %'
    }
  },
}
</script>

<style lang="scss">
.dashboard-components {
  background-color: transparent !important;
  padding: .4rem !important;
  .dashb-icon {
    display: flex;
    justify-content: center;
    align-content: center;
    &.dashb-cust {
      padding: .4rem;
      border-radius: .6rem;
      width: 38px;
      height: 38px;
      text-align: center;
      svg {
        align-self: center;
        color: var(--white);
        font-size: .9rem;
      }
    }
    &.bgc-purple {
      background-color: var(--purple);
    }
    &.bgc-orange {
      background-color: var(--orange);
    }
    &.bgc-green {
      background-color: rgb(31, 228, 166);
    }
    &.bgc-gray {
      background-color: rgb(225, 228, 238);
    }
    &.bgc-dark-gray {
      background-color: rgb(87, 87, 89);
    }
    &.bgc-blue {
      background-color: rgb(75, 168, 225);
    }
    &.bgc-red {
      background-color: var(--danger);
    }
  }
  .txt-red {
    color: var(--danger) !important;
  }
  .txt-dark {
    color: var(--dark) !important;
  }
  .txt-purple {
    color: var(--purple) !important;
  }
  .txt-orange {
    color: var(--orange) !important;
  }
  .txt-green {
    color: rgb(31, 228, 166) !important;
  }
  .txt-gray {
    color: rgb(225, 228, 238) !important;
  }
  .txt-dark-gray {
    color: rgb(87, 87, 89) !important;
  }
  .txt-blue {
    color: rgb(75, 168, 225) !important;
  }

  .total-peserta {
    font-size: .98rem !important;
  }

  .group-label {
    font-size: .66rem;
    color: rgb(161, 166, 184) !important;
  }
}
</style>
