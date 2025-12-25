<script setup>
import { billList } from '@/api/user.js'
import TopBar from '@/components/TopBar/index.vue'
import { showSuccessToast } from 'vant'
import { onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()
const router = useRouter()
const route = useRoute()

const active = ref(0)
// 参数
const queryParams = ref({
  date: '',
  page: 1,
  limit: 20
})

const list = ref([])
const loading = ref(false)
const finished = ref(false)
const refreshing = ref(false)
// 请求
const toGetListData = async () => {
  const res = await billList(queryParams.value)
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

// 日期选择器
const showDatePicker = ref(false)
const currentDate = ref([])
const minDate = new Date(2020, 6, 1)
const maxDate = new Date()
const columnsType = ['year', 'month', 'day']
const formatter = (type, option) => {
  if (type === 'year') {
    option.text += t('year')
  }
  if (type === 'month') {
    option.text += t('month')
  }
  return option
}

// 确定
const onConfirm = ({ selectedValues }) => {
  queryParams.value.date = selectedValues.join('-')
  refreshing.value = true
  onRefresh()
  showDatePicker.value = false
}
// 取消
const cancel = () => {
  showDatePicker.value = false
  queryParams.value.date = ''
  refreshing.value = true
  onRefresh()
}

// 获取当前日期
const getCurrentDate = () => {
  const date = new Date()
  // 获取年、月、日
  let year = date.getFullYear().toString()
  let month = (date.getMonth() + 1).toString()
  let day = date.getDate().toString()
  // 如果月份或日期只有一位数，前面加0
  if (month.length < 2) {
    month = '0' + month
  }
  if (day.length < 2) {
    day = '0' + day
  }
  // 将日期转化为数组格式
  currentDate.value = [year, month, day]
}

onMounted(() => {
  getCurrentDate()
})
</script>

<template>
  <TopBar :title="$t('transactionRecord')" :canBack="false">
    <template #left>
      <van-icon @click="router.back()" name="arrow-left" size="20px" />
    </template>
    <template #right>
      <van-icon @click="showDatePicker = true" name="ellipsis" size="20px" />
    </template>
  </TopBar>
  <div class="px-[16px]">
    <!-- 列表 -->
    <van-pull-refresh
      class="pb-[50px] content"
      v-model="refreshing"
      @refresh="onRefresh"
      :loosing-text="$t('refresh')"
    >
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
            class="p-[16px] rounded-[10px] mb-[12px]"
            style="border: 1px solid #104c52"
          >
            <div class="pb-[20px] flex items-center justify-between">
              <div>{{ item.memo }}</div>
              <div :class="active === 1 ? 'text-[#EA3943]' : 'text-00ffdb'" class="text-00ffdb">
                {{ item.money }}
              </div>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-[12px]">{{ item.createtime }}</span>
              <span>{{ $t('balance') }}：{{ item.after }}</span>
            </div>
          </div>
        </div>
        <van-empty v-else :description="`~${$t('noDataAvailable')}~`">
          <template #image>
            <img src="@/assets/image/nodata.png" alt="" />
          </template>
        </van-empty>
      </van-list>
    </van-pull-refresh>
  </div>
  <!-- 时间选择器 -->
  <van-popup v-model:show="showDatePicker" position="bottom" class="myDatePicker">
    <van-date-picker
      v-model="currentDate"
      :confirm-button-text="$t('confirm')"
      :cancel-button-text="$t('cancel')"
      :min-date="minDate"
      :max-date="maxDate"
      :formatter="formatter"
      :columns-type="columnsType"
      @cancel="cancel"
      @confirm="onConfirm"
    />
  </van-popup>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.content {
  overflow-y: scroll;
  height: calc(100dvh - 60px);
}
</style>
