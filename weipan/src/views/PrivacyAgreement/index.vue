<script setup>
import TopBar from '@/components/TopBar/index.vue'
import { pagreement } from '@/api/home'
import { onMounted } from 'vue'

const initData = ref()
const getpagreement = async () => {
  const res = await pagreement()
  initData.value=res.data.content
}
onMounted(() => {
  getpagreement()
})
</script>

<template>
  <TopBar :title="$t('privacyPolicy')"></TopBar>
  <div class="content p-[16px] text-wrap" v-html="initData"></div>
</template>

<style lang="scss" scoped>
.content {
  overflow-y: scroll;
  height: calc(100dvh - 60px);
}
</style>
