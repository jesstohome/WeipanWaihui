<template>
  <div class="nav-container">
    <div class="nav-left">
      <!-- <icon-park name="left" v-if="canBack" @click="handleBack" /> -->
      <img class="w-[31px]" src="@/assets/image/back.png" v-if="canBack" @click="handleBack" alt="">
      <slot name="left"></slot>
    </div>
    <slot>
      <div class="nav-middle">{{ title }}</div>
    </slot>
    <div class="nav-right">
      <slot name="right"></slot>
    </div>
  </div>
</template>

<script setup>
import { useRouter } from "vue-router"
const router = useRouter()

defineProps({
  title: {
    type: String
  },
  canBack: {
    type: Boolean,
    default: true
  }
})

const handleBack = () => {
  router.back()
}
</script>

<style lang="scss" scoped>
.nav-container {
  height: 60px;
  margin: 0 16px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  position: relative;
  .nav-left {
    display: flex;
    align-items: center;
    z-index: 999;
  }
  .nav-middle {
    position: absolute;
    width: 100%;
    text-align: center;
    font-size: 18px;
    font-weight: 800;
    letter-spacing: 1px;
  }
  .nav-right {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    letter-spacing: 1px;
  }
}
</style>
