<script setup>
import { myWallet,delWallet } from '@/api/user.js'
import TopBar from '@/components/TopBar/index.vue'
import { showSuccessToast } from 'vant'
const router = useRouter()

// 参数
const queryParams = ref({
  page: 1,
  limit: 10
})
const list = ref([])
const loading = ref(false)
const finished = ref(false)
const refreshing = ref(false)
// 请求
const toGetListData = async () => {
  const res = await myWallet(queryParams.value)
  list.value.push(...res.data.list)
  queryParams.value.page++
  if (res.data.list.length === 0 || list.value.length >= res.data.count) {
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

// 去数字货币详情
const toModifyDetail = (e) => {
  router.push('/virtual/modify?id=' + e)
}

// 删除数字货币
const todelBankCard = async (e) => {
  const res = await delWallet({ id: e })
  if (res.code === 1) {
    showSuccessToast(res.msg)
  }
  refreshing.value = true
  onRefresh()
}
</script>

<template>
  <TopBar></TopBar>
  <div class="px-[16px]">
    <div class="py-[26px] text-[31px] font-extrabold text-00ffdb">{{ $t('digital_currency') }}</div>
    <div @click="router.push('/virtual/modify')" class="flex justify-end items-center mb-[20px]">
      <img class="w-[20px]" src="@/assets/image/add.png" alt="" />
      <span class="ml-[10px] text-00ffdb">{{ $t('add_digitiy_currency') }}</span>
    </div>
    <!-- 列表 -->
    <div class="content">
      <van-pull-refresh v-model="refreshing" @refresh="onRefresh" :loosing-text="$t('refresh')">
        <van-list
          v-model:loading="loading"
          :finished="finished"
          :finished-text="list.length ? $t('noMoreData') : ''"
          @load="onLoad"
        >
          <div v-if="list.length">
            <div
              @click="toModifyDetail(item.id)"
              v-for="item in list"
              :key="item.id"
              class="h-[156px] px-[20px] pb-[20px] mb-[10px] bg-00ffdb rounded-[10px] text-[#000]"
            >
              <div class="flex justify-end pt-[10px]">
                <van-icon
                  @click.stop="todelBankCard(item.id)"
                  name="delete-o"
                  size="20"
                  color="#fff"
                />
              </div>
              <div class="pb-[20px] text-[16px] font-semibold">{{ item.currency }}</div>
              <div class="h-[20px] text-[16px] font-semibold"></div>
              <div class="pt-[10px] text-[16px] font-semibold">{{ item.blockchain }}</div>
            </div>
          </div>
          <van-empty v-else :description="$t('noDataAvailable')" class="!pt-[100px]">
            <template #image>
              <img src="@/assets/image/nodata.png" alt="" />
            </template>
          </van-empty>
        </van-list>
      </van-pull-refresh>
    </div>
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');

.content {
  overflow-y: scroll;
  height: calc(100dvh - 200px);
}
</style>
