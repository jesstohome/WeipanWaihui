<script setup>
import { rechargeLog, withdrawLog } from '@/api/user.js'
import TopBar from '@/components/TopBar/index.vue'
import { useI18n } from 'vue-i18n'
const {  t } = useI18n()
const router = useRouter()

// 弹层
const showPicker = ref(false)
const columns = ref([
  { text: t('all'), value: 'all' },
  { text: t('rejected'), value: '-1' },
  { text: t('pendingReview'), value: '0' },
  { text: t('approved'), value: '1' }
])
const type = ref(columns.value[0].text)
const onConfirm = ({ selectedOptions }) => {
  type.value = selectedOptions[0].text
  queryParams.value.status = selectedOptions[0].value
  showPicker.value = false
  refreshing.value = true
  onRefresh()
}

// 参数
const queryParams = ref({
  status: '',
  page: 1,
  limit: 10
})
const list = ref([])
const loading = ref(false)
const finished = ref(false)
const refreshing = ref(false)
// 请求
const toGetListData = async () => {
  const res = await withdrawLog(queryParams.value)
  list.value.push(...res.data.list)
  queryParams.value.page++
  if (res.data.list.length === 0 || list.value.length >= res.data.total) {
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
  <TopBar></TopBar>
  <div class="px-[16px] pb-[60px] content">
    <div class="py-[26px] text-[31px] font-extrabold text-00ffdb">{{ $t('route.record') }}</div>
    <div class="mb-[20px] flex items-center">
      <span class="text-00ffdb">{{ type }}</span>
      <img  @click="showPicker = true" class="ml-[5px] w-[12px]" src="@/assets/image/down.png" alt="">
    </div>
    <!-- 列表 -->
    <div>
      <van-pull-refresh v-model="refreshing" @refresh="onRefresh" :loosing-text="$t('refresh')">
        <van-list
          v-model:loading="loading"
          :finished="finished"
          :finished-text="list.length ? $t('noMoreData') : ''"
          @load="onLoad"
        >
          <div v-if="list.length">
            <div
              v-for="item in list"
              :key="item"
              class="p-[12px] pt-[16px] mb-[10px] rounded-[10px] curborder"
            >
              <div class="pb-[15px] flex justify-between font-bold">
                <div class="text-[16px]">{{ $t('type') }}</div>
                <div class="text-[16px]">{{ item.type == 1 ? $t('digital_currency') : $t('bcard') }}</div>
              </div>
              <div class="flex justify-between">
                <div>{{ $t('openingHours') }}</div>
                <div>{{ item.createtime }}</div>
              </div>
              <div class="flex justify-between">
                <div>ID</div>
                <div>{{ item.order_sn }}</div>
              </div>
              <div class="flex justify-between">
                <div>{{ $t('quantity') }}</div>
                <div>{{ item.price || '- -' }}</div>
              </div>
              <div class="flex justify-between">
                <div>{{$t('status')}}</div>
                <div>
                  {{
                    item.status === 0
                      ? $t('pendingReview')
                      : item.status === -1
                        ? $t('rejected')
                        : item.status === 1
                          ? $t('approved')
                          : ''
                  }}
                </div>
              </div>
            </div>
          </div>
          <van-empty v-else description="~暂无数据~" class="!pt-[100px]">
            <template #image>
              <img src="@/assets/image/nodata.png" alt="" />
            </template>
          </van-empty>
        </van-list>
      </van-pull-refresh>
    </div>
  </div>
  <!-- 弹层 -->
  <van-popup v-model:show="showPicker" position="bottom" class="myPicker">
    <van-picker :columns="columns" @cancel="showPicker = false" @confirm="onConfirm" />
  </van-popup>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');

.content {
  overflow-y: scroll;
  height: calc(100dvh);
}
.curborder {
  background-color: rgba(0, 0, 0, 0.3);
  border: 1px solid #009782;
}
</style>
