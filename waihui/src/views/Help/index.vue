<script setup>
import { help } from '@/api/home'
import TopBar from '@/components/TopBar/index.vue'
import { onMounted } from 'vue'

const initData = ref([])
const activeNames = ref(['1'])
const getHelp = async () => {
  const res = await help()
  initData.value = res.data
}

onMounted(() => {
  getHelp()
})
</script>

<template>
  <TopBar :title="$t('helpCenter')"></TopBar>
  <div class="content py-[16px]">
    <van-collapse v-model="activeNames" :border="false">
      <van-collapse-item
        v-for="(item, index) in initData"
        :key="item.id"
        :title="index + 1 + `、` + item.question"
        :name="index + 1"
      >
        {{ item.answer }}
      </van-collapse-item>
    </van-collapse>
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.content {
  overflow-y: scroll;
  height: calc(100dvh - 60px);
}
:deep(.van-collapse-item__content) {
  background: none;
  color: #fff;
  font-size: 12px;
  padding-left: 30px;
}
:deep(.van-cell) {
  background: none;
  color: #fff;
}
</style>
