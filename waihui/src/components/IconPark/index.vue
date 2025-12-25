<template>
  <BIcon :color="color">
    <BSvg :name="name" :size="size" />
  </BIcon>
</template>
<script setup>
import BIcon from './BIcon.vue'
import BSvg from './BSvg.vue'
defineProps({
  name: {
    type: String,
    required: true
  },
  color: {
    type: String,
    required: false,
    default: '#fff'
  },
  size: {
    type: String,
    required: false,
    default: '30px'
  }
})
</script>

<style scoped></style>
