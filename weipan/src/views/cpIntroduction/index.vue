<script setup>
import { company } from '@/api/home.js'
import TopBar from '@/components/TopBar/index.vue'
import { onMounted, ref } from 'vue'

const initData = ref()
const getcompany = async () => {
  const res = await company()
  initData.value = res.data.content
}

onMounted(() => {
  getcompany()
})
</script>

<template>
  <TopBar :title="$t('route.cpIntroduction')"></TopBar>
  <div class="content" v-html="initData"></div>
</template>

<style lang="scss" scoped>
.content {
  padding: 0 16px 10px;
  overflow-y: scroll;
  height: calc(100vh - 50px);
}
</style>
