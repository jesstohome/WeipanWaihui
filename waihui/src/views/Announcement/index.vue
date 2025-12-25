<script setup>
import TopBar from '@/components/TopBar/index.vue'
import { useRoute } from 'vue-router'
const route = useRoute()
console.log(route.query.detail);
</script>

<template>
  <TopBar :title="$t('announcement')"></TopBar>
  <div class="content" v-html="route.query?.detail"></div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');

.content {
  padding: 0 16px;
  overflow-y: scroll;
  height: calc(100vh - 60px);
}
</style>
