<script setup>
import { myOrderList } from '@/api/home.js'
import AppTabbar from '@/components/AppTabbar/index.vue'
import TopBar from '@/components/TopBar/index.vue'
import RefreshList from '@/components/RefreshList/index.vue'
import { useI18n } from 'vue-i18n'
const {  t } = useI18n()
// 参数
const queryParams = ref({
  // type: 0,
  status: 1,
  date: '',
  page: 1,
  limit: 20
})
//  list
const list = ref([])
const total = ref(0)
const listData = async () => {
  const res = await myOrderList(queryParams.value)
  total.value = res.data.count
  if (res.data.list.length < queryParams.value.limit) {
    refreshData.value.finished = true
  } else {
    refreshData.value.finished = false
  }
  return res
}
const refreshData = ref({
  loading: false,
  listLoading: false,
  finished: false,
  disabled: true
})
const onRefresh = async () => {
  queryParams.value.page = 1
  refreshData.value.finished = false
  const res = await listData()
  list.value = res.data.list
  refreshData.value.loading = false
}
const onLoad = async () => {
  refreshData.value.listLoading = true
  queryParams.value.page += 1
  const res = await listData()
  list.value.push(...res.data.list)
  refreshData.value.listLoading = false
}
//  list

// 改变标签
const changeTabs = (e) => {
  queryParams.value.status = e
  onRefresh()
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

// 确定 时间
const onConfirm = ({ selectedValues }) => {
  queryParams.value.date = selectedValues.join('-')
  onRefresh()
  showDatePicker.value = false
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


//计算时间
const getNowFormatDate = (time) => {
  //获取当前时间戳
  const CURRENT_SYSTEM_TIME = new Date().getTime()
  //结束时间
  const END_TIME = time * 1000
  if (END_TIME - CURRENT_SYSTEM_TIME <= 0) {
    return 0
  }
  return END_TIME - CURRENT_SYSTEM_TIME
}

const delete_data = (item) => {
  //删除数据
  list.value.splice(item)
}

onMounted(() => {
  getCurrentDate()
  onRefresh()
})
</script>

<template>
  <van-sticky>
    <TopBar :canBack="false" :title="$t('orderRecord')">
      <template #right>
        <van-icon name="ellipsis" size="20px" @click="showDatePicker = true" />
      </template>
    </TopBar>
  </van-sticky>
 
  <div class="scroll-view px-[16px] py-[12px]">
    <span
      :class="queryParams.status === 1 ? 'text-00ffdb' : ''"
      class="text-[15px] mx-[17px]"
      @click="changeTabs(1)"
    >{{$t('inProgress')}}</span
    >
    <span
      :class="queryParams.status === 2 ? 'text-00ffdb' : ''"
      class="text-[15px]"
      @click="changeTabs(2)"
    >{{$t('settled')}}</span
    >
    <div class="mt-[10px]">
      <!-- 列表 -->
      <refresh-list :data="refreshData" @load="onLoad" @refresh="onRefresh">
        <van-space v-if="list.length" class="py-5" direction="vertical" fill size="16px">
          <div
              v-for="(item,index) in list"
              :key="item"
              class="py-[12px] px-[16px] rounded-[10px] mb-[12px]"
              style="border: 1px solid #104c52"
            >
              <div class="flex items-center justify-between">
                <div>
                  <span>{{ item.product?.name }}</span>
                </div>
                <div class="text-[12px]">{{ item.open_time_text }}</div>
              </div>
              <div class="h-[26px] pb-[5px] flex items-center justify-between">
                <div class="flex">
                  <div class="flex">
                    <div
                      class="px-[3px] mr-[5px] text-00ffdb text-[12px] rounded-[2px]"
                      style="border: 1px solid #00ffdb"
                    >
                    {{$t('secondContract')}}
                    </div>
                    <div
                      :class="item.type === '2' ? 'text-[#EA3943]' : 'text-00ffdb'"
                      :style="
                      item.type === '2'
                        ? { border: '1px solid #EA3943' }
                        : { border: '1px solid #00ffdb' }
                    "
                      class="px-[3px] text-00ffdb text-[12px] rounded-[2px]"
                    >
                      {{ item.type === '1' ? $t('buyUp') : item.type === '2' ? $t('buyDown') : '' }}
                    </div>
                  </div>
                </div>
                <div
                  v-if="item.status === '2'"
                  :class="item.open_result === '2' ? 'text-[#EA3943]' : 'text-00ffdb'"
                  class="text-00ffdb"
                >
                  {{ item.open_result === '1' ? $t('profit') + ': ' : item.open_result === '2' ? $t('loss') + ': ' : ''
                  }}{{
                    item.open_result === '1'
                      ? item.compensate_amount
                      : item.open_result === '2'
                        ? item.reward_amount
                        : ''
                  }}
                </div>
                <div v-else>
                  <van-count-down :time="getNowFormatDate(item.close_time)" @finish="delete_data(index)">
                    <template #default="timeData">
                      <div class="flex border-[#00ffdb] border rounded-[2px] px-3 text-00ffdb text-[12px]">
                        <span class="block">{{ timeData.hours }}</span>
                        <span class="colon">:</span>
                        <span class="block">{{ timeData.minutes }}</span>
                        <span class="colon">:</span>
                        <span class="block">{{ timeData.seconds }}</span>
                      </div>
                    </template>
                  </van-count-down>
                </div>
              </div>
              <div class="pb-[5px] flex items-center justify-between">
                <span class="text-[12px]">{{$t('price')}}</span>
                <span class="text-[12px]">{{ item.open_price }}</span>
              </div>              
              <div class="pb-[5px] flex items-center justify-between">
                <span class="text-[12px]">{{$t('investment')}}</span>
                <span class="text-[12px]">{{ item.bet_amount }}</span>
              </div>
              <div class="pb-[5px] flex items-center justify-between">
                <span class="text-[12px]">{{$t('status')}}</span>
                <span class="text-00ffdb">{{
                    item.status === '1' ? $t('inProgress') : item.status === '2' ? $t('settled') : ''
                  }}</span>
              </div>
          </div>
        </van-space>
        <van-empty v-else :description="$t('noDataAvailable')">
          <template #image>
          </template>
        </van-empty>
      </refresh-list>
    </div>
  </div>
  <AppTabbar />
  <!-- 时间选择器 -->
  <van-popup v-model:show="showDatePicker" class="myDatePicker" position="bottom">
    <van-date-picker
      v-model="currentDate"
      :columns-type="columnsType"
      :formatter="formatter"
      :max-date="maxDate"
      :min-date="minDate"
      :cancel-button-text="$t('cancel')"
      :confirm-button-text="$t('confirm')"
      @cancel="showDatePicker = false"
      @confirm="onConfirm"
    />
  </van-popup>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');

.scroll-view {
  overflow-y: scroll;
  height: calc(100vh - 110px);
}
</style>
