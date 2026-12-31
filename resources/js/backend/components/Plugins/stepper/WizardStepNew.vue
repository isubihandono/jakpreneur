<template>
  <div :class="`step-progress__wrapper style-2 ${noLabel ? 'no-label' : ''}`">
    <div class="step-progress__wrapper-before"></div>
    <div class="step-progress__bar">
      <div
        class="step-progress__step"
        v-for="(step, index) in steps"
        :class="{'step-progress__step--active': step.id === currentStep, 'step-progress__step--valid': checkValid(step)}"
        :key="index"
      >
        <i :class="`fe ${step.icon}`"></i>
        <div v-if="!noLabel" class="step-progress__step-label" :style="`font-size:${labelSize}`">{{ step.title }}</div>
      </div>
    </div>
    <div
      class="step-progress__wrapper-after"
      :style="{transform: 'scaleX(' + scaleX + ') translateY(-50%) perspective(1000px)'}"
    ></div>
  </div>
</template>

<script>
export default {
  name: 'WizardStepNew',
  props: {
    steps: {
      type: Array,
      default() {
        return []
      }
    },
    userSteps: {
      type: Array,
      default() {
        return []
      }
    },
    currentStep: {
      type: Number,
      default: 0
    },
    iconClass: {
      type: String,
      default: 'fe fe-check'
    },
    labelSize: {
      type: String,
      default: '.88rem'
    },
    noLabel: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      isHaveUsaha: false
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
    haveUsaha(step){
      this.isHaveUsaha = step
    },
    checkValid(item) {
      let step = this.userSteps.find(function(el) {
        return el.id == item.id;
      })
      if (step == null || typeof step == "undefined") return false
      return !step.active
    }
  }
}
</script>

<style scoped>
</style>

<style lang="scss" scoped>
$brand-color: rgb(244, 106, 70);
$red: rgb(244, 106, 70);
$graylight: #F3F3F0;
$blue: #45aaf2;

.step-progress__wrapper {
  &.style-2 {
    width: 50%;
    margin: 0 auto;
    position: relative;

    &.no-label {
      width: 85%;
      .step-progress__bar {
        .step-progress__step {
          padding: .8rem;
          i {
            top: 0;
            padding-right: 0;
          }

          &.step-progress__step--active {
            padding: .8rem;
            i {
              top: 0;
              padding-right: 0;
            }
          }
        }
      }
    }

    @media (min-width: 576px) {
      width: 95%;
    }

    .step-progress__wrapper-before {
      content: '';
      position: absolute;
      left: 0;
      top: 50%;
      height: .3rem;
      width: 100%;
      background-color: $graylight;
      transform: translateY(-50%) perspective(1000px);
    }

    .step-progress__wrapper-after {
      content: '';
      position: absolute;
      left: 0;
      top: 50%;
      height: .3rem;
      width: 100%;
      background-color: red;
      transform: scaleX(0) translateY(-50%) perspective(1000px);
      transform-origin: left center;
      transition: transform 0.5s ease;
    }

    .step-progress__bar {
      width: 100%;
      display: flex;
      height: 100px;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;

      .step-progress__step {
        z-index: 2;
        position: relative;
        display: flex;
        padding: .45rem;
        border-radius: .65rem;
        background-color: $graylight;

        // &:after {
        //   content: '';
        //   position: absolute;
        //   z-index: -1;
        //   left: 50%;
        //   top: 50%;
        //   transform: translate(-50%, -50%) perspective(1000px);
        //   width: 60px;
        //   height: 60px;
        //   background-color: #fff;
        //   border-radius: 50%;
        //   border: 3px solid $graylight;
        //   transition: 0.3s ease;
        // }
        @media (max-width: 767px) {
          &:after {
            width: 50px;
            height: 50px;
          }
        }
        i {
          // color: $graylight;
          position: relative;
          top: 3px;
          font-size: 1.2rem;
          padding-right: .6rem;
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
          &::after{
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
          background: $brand-color; z-index: 100; color: #fff;
          &::after{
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
          }
          .step-progress__step-icon {
            opacity: 1;
          }
        }
        .step-progress__step--valid {
          &::after {
            background-color: limegreen;
            border: 5px solid limegreen;
          }
          .step-progress__step-icon {
            opacity: 1;
            transform: translate3d(-50%, -50%, 0) scale(1) perspective(1000px);
          }
          span {
            color: $graylight;
            opacity: 0;
            transform: translate3d(0, 0, 0) scale(2) perspective(1000px);
          }
          .step-progress__step-label {
            color: limegreen;
          }
        }

        .step-progress__step-label {
          // position: absolute;
          // top: calc(100% + 20px);
          // left: 50%;
          // transform: translateX(-50%) perspective(1000px);
          // white-space: nowrap;
          // font-size: .88rem;
          font-weight: 400;
          // color: rgba(0, 0, 0, 0);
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
}
</style>
