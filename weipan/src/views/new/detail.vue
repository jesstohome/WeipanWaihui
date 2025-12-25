<script setup>
import TopBar from '@/components/TopBar/index.vue'
</script>

<template>
  <TopBar title="新闻详情"></TopBar>
  <div class="content">大型科技股周一再度上涨</div>
</template>

<style lang="scss" scoped>
.content {
  padding: 0 16px 10px;
  overflow-y: scroll;
  height: calc(100vh - 50px);
}
</style>
