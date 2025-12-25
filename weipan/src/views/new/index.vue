<script setup>
import { news } from '@/api/home.js'
import AppTabbar from '@/components/AppTabbar/index.vue'
import axios from 'axios'
import { useRouter } from 'vue-router'
const router = useRouter()

// 参数
const queryParams = ref({
  exchanges: 'CCY',
  page: 1,
  language: 'zh'
})
const list = ref([])
const loading = ref(false)
const finished = ref(false)
const refreshing = ref(false)
// 请求
const toGetListData = async () => {
  const res = await axios.get('https://www.goldcfd.cc/', {
    params: queryParams.value
  })
  list.value.push(...res.data.data)
  queryParams.value.page++
  if (res.data.data.length === 0) {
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

const goDetail=(e)=>{
  window.location.href=e
}
</script>

<template>
  <div class="text-[30px] p-[16px] pb-0 text-00ffdb font-bold">新闻</div>
  <div class="content">
    <div class="px-[7px] pb-[50px]">
      <!-- 列表 -->
      <van-pull-refresh v-model="refreshing" @refresh="onRefresh" loosing-text="刷新">
        <van-list
          v-model:loading="loading"
          :finished="finished"
          :finished-text="list.length ? '没有更多了' : ''"
          @load="onLoad"
        >
          <div v-if="list?.length">
            <div
              @click="goDetail(item.url)"
              v-for="item in list"
              :key="item.id"
              class="py-[15px] flex items-center"
              style="border-bottom: 1px solid #104c52"
            >
              <div class="w-[104px] h-[78px] mr-[15px]">
                <img
                  class="w-full h-full rounded-[10px]"
                  style="object-fit: cover"
                  :src="item.image_url || 'https://fastly.jsdelivr.net/npm/@vant/assets/cat.jpeg'"
                  alt=""
                />
              </div>
              <div class="flex-1">
                <div class="text-[13px]">
                  {{ item.title }}
                </div>
                <div class="text-00ffdb text-[10px]">{{item.get_at}}</div>
              </div>
            </div>
          </div>
          <van-empty v-else description="~暂无数据~">
            <template #image>
              <img src="@/assets/image/nodata.png" alt="" />
            </template>
          </van-empty>
        </van-list>
      </van-pull-refresh>
    </div>
  </div>
  <AppTabbar />
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.content {
  padding: 0 10px;
  overflow-y: scroll;
  max-height: calc(100vh - 50px);
}
</style>
