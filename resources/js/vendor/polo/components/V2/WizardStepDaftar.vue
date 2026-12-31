<template>
  <div class="step-progress__wrapper">
    <!-- <div class="row">
      <div class="col-md-12 text-center"><button class="btn btn-block">TEST</button></div>
    </div> -->
    <div class="step-progress__wrapper-before"></div>
    <div class="step-progress__bar">
      <div
        class="step-progress__step"
        v-for="(step, index) in steps"
        :class="{
          'step-progress__step--active': step.id === currentStep,
          'step-progress__step--valid': checkValid(step),
          'have-usaha': isHaveUsaha,
        }"
        :key="index"
      >
        <!-- <i :class="`fe ${step.icon}`"></i>
        <div class="step-progress__step-icon" :class="iconClass">{{ step.title }}</div> -->
        <div class="step-progress__step-label">{{ step.title }}</div>
      </div>
    </div>
    <!-- <div
      class="step-progress__wrapper-after"
      :style="{transform: 'scaleX(' + scaleX + ') translateY(-50%) perspective(1000px)'}">
    </div> -->
  </div>
</template>

<script>
export default {
  name: 'WizardStep',
  props: {
    steps: {
      type: Array,
      default() {
        return []
      },
    },
    userSteps: {
      type: Array,
      default() {
        return []
      },
    },
    currentStep: {
      type: Number,
      default: 0,
    },
    iconClass: {
      type: String,
      default: 'fe fe-check',
    },
  },
  data() {
    return {
      isHaveUsaha: false,
    }
  },
  computed: {
    scaleX() {
      return 0
      let step = this.currentStep
      if (step < 0) {
        step = 0
      } else if (step >= this.steps.length) {
        step = this.steps.length - 1
      }
      return step / (this.steps.length - 1)
    },
  },
  methods: {
    haveUsaha(step) {
      this.isHaveUsaha = step
    },
    checkValid(item) {
      let step = this.userSteps.find(function (el) {
        return el.id == item.id
      })
      if (step == null || typeof step == 'undefined') return false
      return !step.active
    },
  },
}
</script>

<style scoped>
</style>

<style lang="scss" scoped>
$brand-color: rgb(244, 106, 70);
$red: rgb(244, 106, 70);
$graylight: #f3f3f0;
$blue: #45aaf2;
$boxWidth: 1000px;

.step-progress__wrapper {
  width: 50%;
  margin: 0 auto;
  position: relative;
  @media (min-width: 576px) {
    width: 85%;
  }

  .step-progress__wrapper-before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    height: 0.3rem;
    width: 100%;
    background-color: $graylight;
    transform: translateY(-50%) perspective(1000px);
    opacity: 0;
  }

  .step-progress__wrapper-after {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    height: 0.3rem;
    width: 100%;
    background-color: red;
    transform: scaleX(0) translateY(-50%) perspective(1000px);
    transform-origin: left center;
    transition: transform 0.5s ease;
    // opacity: 0;
  }

  .step-progress__bar {
    width: 100%;
    height: 100px;
    display: grid;
    justify-content: center;
    align-items: center;
    // margin-bottom: 40px;

    .step-progress__step {
      z-index: 2;
      position: relative;
      // opacity: 0;
      display: none;

      &:after {
        content: '';
        position: absolute;
        z-index: -1;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%) perspective(1000px);
        // width: calc(100%);
        // width:100%;
        // margin:0;
        width: 100%;
        min-width: $boxWidth;
        object-fit: contain;
        // max-width:991px;
        // flex-wrap: wrap;
        // display: flex;
        height: 60px;
        background-color: #fff;
        border-radius: 0%;
        border: 3px solid $graylight;
        transition: 0.3s ease;
        // opacity: 0;
      }
      @media (max-width: 767px) {
        &:after {
          width: 100%;
          height: 50px;
          min-width: 300px;
        }
      }

      @media (min-width: 767px) {
        &:after {
          width: 100%;
          height: 50px;
          min-width: 600px;
        }
      }

      @media (min-width: 1000px) {
        &:after {
          width: 100%;
          height: 50px;
          min-width: 1000px;
        }
      }

      i {
        color: $graylight;
        position: relative;
        top: 3px;
        font-size: 1.2rem;
      }
      span {
        color: $graylight;
        transition: 0.3s ease;
        display: block;
        font-size: 50px;
        transform: translate3d(0, 0, 0) scale(1) perspective(1000px);
        font-weight: 900;
        text-align: center;
        opacity: 1;
      }

      &.have-usaha {
        &::after {
          border: 3px solid $blue;
        }
        i {
          position: relative;
          top: 3px;
          font-size: 1.2rem;
          color: $blue;
        }
      }

      &.step-progress__step--active {
        background: $brand-color;
        z-index: 100;
        color: #fff;
        // opacity: 100;
        display: block;

        &::after {
          border: 3px solid $red;
          background: $red;
        }
        i {
          position: relative;
          top: 3px;
          font-size: 1.2rem;
          color: #fff;
        }
        span {
          color: $red;
        }
        .step-progress__step-label {
          color: #fff;
          font-size: 1.2rem;
          margin-top: -30px;
        }
        .step-progress__step-icon {
          opacity: 1;
        }
      }
      .step-progress__step--valid {
        // display:none;

        &::after {
          background-color: limegreen;
          border: 5px solid limegreen;
        }
        .step-progress__step-icon {
          // display:none;
          opacity: 1;
          transform: translate3d(-50%, -50%, 0) scale(1) perspective(1000px);
        }
        span {
          // display:none;
          color: $graylight;
          opacity: 0;
          transform: translate3d(0, 0, 0) scale(2) perspective(1000px);
        }
        .step-progress__step-label {
          color: limegreen;
        }
      }

      .step-progress__step-label {
        position: absolute;
        top: calc(100% + 20px);
        left: 50%;
        transform: translateX(-50%) perspective(1000px);
        white-space: nowrap;
        font-size: 0.85rem;
        font-weight: 600;
        color: rgba(0, 0, 0, 0);
        transition: 0.3s ease;
      }

      .step-progress__step-icon {
        font-size: 36px;
        color: #fff;
        position: absolute;
        left: 50%;
        top: 50%;
        transition: transform 0.3s ease;
        opacity: 0;
        transform: translate3d(-50%, -50%, 0) scale(0) perspective(1000px);
      }
      @media (max-width: 767px) {
        .step-progress__step-icon {
          font-size: 22px;
        }
      }
    }
    @media (max-width: 767px) {
      .step-progress__step span {
        font-size: 28px;
      }
    }
  }
}
</style>
