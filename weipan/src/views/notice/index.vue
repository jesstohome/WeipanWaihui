<script setup>
import {} from '@/api/home.js'
import TopBar from '@/components/TopBar/index.vue'

// 参数
const queryParams = ref({
  type: 0,
  page: 1
})
const list = ref([])
const loading = ref(false)
const finished = ref(false)
const refreshing = ref(false)
// 请求
const toGetListData = async () => {
  console.log(111)
  // const res = await fn();
  // list.value.push(...res.data.list);
  // queryParams.value.page++;
  // if (res.data.list.length === 0) {
  //   finished.value = true;
  // }
  list.value.push(
    ...[
      { text: 1 },
      { text: 2 },
      { text: 3 },
      { text: 4 },
      { text: 5 },
      { text: 6 },
      { text: 7 },
      { text: 8 }
    ]
  )
  if (list.value.length >= 50) {
    finished.value = true
  }
}
// 加载
const onLoad = async () => {
  if (refreshing.value) {
    queryParams.value.page = 1
    list.value = []
    refreshing.value = false
  }
  await toGetListData()
  loading.value = false
}
// 刷新
const onRefresh = () => {
  finished.value = false
  loading.value = true
  onLoad()
}
</script>

<template>
  <TopBar :title="$t('notice')"></TopBar>
  <div class="content">
    <!-- 列表 -->
    <van-pull-refresh v-model="refreshing" @refresh="onRefresh" :loosing-text="$t('refresh')">
      <van-list
        v-model:loading="loading"
        :finished="finished"
        :finished-text="list.length ? $t('noMoreData') : ''"
        @load="onLoad"
      >
        <div v-if="list.length">
          <div v-for="item in list" :key="item" class="h-[54px]">
            <div>{{ item.text }}</div>
          </div>
        </div>
        <van-empty v-else :description="$t('noDataAvailable')">
          <template #image>
            <img src="@/assets/image/nodata.png" alt="" />
          </template>
        </van-empty>
      </van-list>
    </van-pull-refresh>
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');

.content {
  padding: 0 16px;
  overflow-y: scroll;
  height: calc(100vh - 60px);
}
</style>
