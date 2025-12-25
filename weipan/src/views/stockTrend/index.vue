<template>
  <van-sticky>
    <div class="h-[60px] px-[15px] flex flex-row justify-between items-center">
      <div class="basis-1/4" @click="leftBack">
        <img :src="backImg" alt="" class="w-[32px] h-[32px]" />
      </div>
      <div class="basis-2/4 text-center text-white text-[1.5rem] font-bold">
        {{ name || tabbarStock?.name }}
      </div>
      <div class="basis-1/4">
      </div>
    </div>
  </van-sticky>
  <div class="content-view h-dvh py-[15px] pb-[80px] overflow-y-auto flex flex-col items-stretch">
    <div class="px-[15px] pb-[30px] flex flex-row items-center gap-[10px] text-white dropdownMenu">
      <div v-if="!type" class="text-[1.2rem] font-bold">{{ name || tabbarStock?.name }}</div>
      <van-dropdown-menu v-else active-color="#00ffdb">
        <van-dropdown-item v-model="value1" :options="option1" @change="dropdownChange" />
      </van-dropdown-menu>
      <div class="text-[1.8rem] font-bold"></div>
      <div class="flex flex-row gap-[5px] text-[1rem] font-bold text-ff4d00">
        <div>$</div>
        <div>{{ wsPrice || '- -' }}</div>
      </div>    
    </div>
    <k-line ref="klineRef" class="pl-[10px] pr-[0] h-[30rem]" />
    <div class="pt-[20px] border-solid border-b border-[#0f5f51]">
      <div class="px-[0px] pb-[10px]">
        <van-tabs
          v-model:active="active"
          :line-width="lineWidth"
          shrink
          color="#22d494"
          line-height="2px"
          title-active-color="#22d494"
          title-inactive-color="#05766b"
          @change="tabChange"
        >
          <van-tab 
            v-for="(item,index) in klineTypes" :key="index"
            :title="item.name"
           />
        </van-tabs>
      </div>
    </div>
    <Trade :tradeList="tradeList" />
  </div>
  <div :class="type ? 'bottom-[50px]' : ''" class="fixed bottom-0 w-full flex py-3">
    <div
      class="bg-[#22D494] basis-1/2 rounded-3xl text-center py-3 font-bold text-xl mx-3"
      @click="buyUp"
    >
    {{ $t('buy') }}
    </div>
    <div
      class="bg-[#FFC700] basis-1/2 rounded-3xl text-center py-3 font-bold text-xl mx-3"
      @click="buyDown"
    >
    {{ $t('sell') }}
    </div>
  </div>
  <AppTabbar v-if="type" />
  <van-popup
    v-model:show="showBottom"
    class="myBottomPopup"
    close-icon="close"
    closeable
    position="bottom"
    round
  >
    <div class="mt-[45px] flex items-center justify-between">
      <div class="flex items-center">
        <div>{{ name || tabbarStock?.name }}</div>
        <div
          class="py-[3px] ml-[10px] px-[10px] text-[10px] rounded-[5px]"
          style="border: 1px solid #00ffdb"
        >
          {{ orderInfo.type === 1 ? $t('buyUp') :  $t('buyDown') }}
        </div>
      </div>
      <div>{{$t('avai_balance')}}:{{ userStore.userInfo?.money }}USDT</div>
    </div>
    <div class="pt-[32px] pb-[12px]">{{ $t('choose_time') }}</div>
    <div class="flex justify-between">
      <div
        v-for="(item, index) in period_list"
        :key="item"
        :class="orderInfo.cycle_id == item.id || (xuanze == true && (item.id == 3 || item.id == 1)) ? 'bg-[#FFC700]' : 'bg-[#F1F1F1]'"
        class="p-[9px] min-w-[82px] text-center rounded-[10px]"
        @click="selectPeriod(item)"
      >
        <div class="text-[#000]">{{ microlist[index] }}</div>
        <div class="text-[#000]">{{ Math.round(item.odds * 100) }}%</div>
      </div>
    </div>
    <div class="pt-[20px] pb-[12px]">{{ orderInfo.type === 1 ? $t('buy') : $t('sell') }}</div>
    <div class="form1 myInput !h-[40px] !rounded-[5px] mb-[20px]">
      <van-field v-model="orderInfo.bet_amount" :placeholder="$t('pleaseInput')" text="number" />
    </div>
    <div class="flex justify-between mb-[32px] flex-wrap">
      <div
        v-for="item in 8"
        :key="item"
        :class="orderInfo.bet_amount == item * 100 ? 'bg-[#FFC700]' : 'bg-[#F1F1F1]'"
        class="p-[9px] mb-[10px] min-w-[82px] text-center rounded-[10px]"
      >
        <div class="text-[#000]" @click="orderInfo.bet_amount = item * 100">{{ item * 100 }}</div>
      </div>
    </div>
    <div class="mb-[25px]">
      <van-button block class="!bg-00ffdb" native-type="submit" round @click="postOrder">
        <span class="text-[18px] font-bold">
          {{ $t('confirm') }} {{ orderInfo.type === 1 ?  $t('buy') : $t('sell') }}
        </span>
      </van-button>
    </div>
  </van-popup>
  <van-popup
    v-model:show="showCountDown"
    class="!bg-[#1a1a1a] !bg-opacity-60 !w-[90%] rounded-lg text-center pt-[9px] pb-[25px] px-[12px]"
  >
    <div class="flex flex-row justify-end">
      <div 
        class="bg-[#4a4a4a] rounded-full w-[32px] h-[32px] flex flex-col justify-center items-center"
        @click="showCountDown = false"
      >
        <van-icon name="cross" color="#ffffff" size="14px" />
      </div>
    </div>
    <div class="pb-[20px] flex flex-row items-center justify-center gap-[10px]">
      <div class="bg-[#03FFDB] rounded w-[21.2px] h-[21.2px] flex flex-col justify-center items-center">
        <van-image :src="countDownImg" width="12px" height="16px" />
      </div>
      <div class="text-center text-[#03FFDB] text-[20px] font-bold">{{ $t('count_down') }}</div>
    </div>
    <div class="px-[4rem]">
      <div 
      class="text-[#03FFDB] rounded-[10px] py-[15px] px-[30px] flex flex-col items-center gap-[10px]" 
      style="border: 1px solid #03ffdb"
    >
        <div>{{ $t('left_time') }}</div>
        <div class="flex flex-row items-center gap-[10px]">
          <div class="flex flex-col items-center gap-[8px]">
            <div class="rounded px-[24px] py-[8px] bg-[#03FFDB] text-[#191919] text-[31px] font-semibold">
              {{ leftMinutes }}
            </div>
            <div class="text-[1rem]">{{ $t('minutes') }}</div>
          </div>
          <div class="pb-[30px] text-[32px] font-semibold">
            :
          </div>
          <div class="flex flex-col items-center gap-[8px]">
            <div class="rounded px-[24px] py-[8px] bg-[#03FFDB] text-[#191919] text-[31px] font-semibold">
              {{ leftSeconds }}
            </div>
            <div class="text-[1rem]">{{ $t('second') }}</div>
          </div>
        </div>
      </div>
    </div>
    <div class="mt-[10px] px-[4rem] flex justify-between">
      <div>{{ $t('choose_time') }}</div>
      <div>
        <span class="mr-[5px]">{{ countDownData.period }}S</span>
        <span>{{ countDownData.odds * 100 }}%</span>
      </div>
    </div>
    <div class="mt-[5px] px-[4rem] flex justify-between">
      <div>{{ $t('buy_amount') }}</div>
      <div>{{ orderInfo.bet_amount }}</div>
    </div>
  </van-popup>
  <van-popup
    v-model:show="showTradeDetail"
    class="!bg-[#1a1a1a] !bg-opacity-60 !w-[90%] rounded-lg text-center p-[64px]"
  >
    <div class="mb-[12px] text-center text-[20px] text-[#03FFDB]">{{ $t('order_result') }}</div>

    <div class="mt-[50px] flex justify-between">
      <div class="text-[17px]">{{ $t('amount') }}</div>
      <div
        class="text-[17px]"
        :class="tradeDetail?.open_result === '1' ? 'text-00ffdb' : 'text-red-600'"
      >
        {{
          tradeDetail?.open_result === '1'
            ? '+' + tradeDetail?.reward_amount
            : '-' + tradeDetail?.compensate_amount
        }}
      </div>
    </div>
  </van-popup>
</template>

<script setup>
import KLine from '@/components/klinecharts/index.vue'
import backImg from '@/assets/image/back.png'
import { useRoute, useRouter } from 'vue-router'
import { useWebSocket } from '@vueuse/core'
import useUserStore from '@/stores/modules/user.js'
import { productDetail, submitOrder, myOrderList, orderDetail, productList } from '@/api/home.js'
import { klineData } from '@/api/products.js'
import { showFailToast, showSuccessToast } from 'vant'
import { onMounted } from 'vue'
import Trade from './components/trade.vue'
import AppTabbar from '@/components/AppTabbar/index.vue'
import countDownImg from '@/assets/image/countDown.png'
import to from 'await-to-js'
import { useI18n } from 'vue-i18n'
const {  t } = useI18n()
const router = useRouter()
const route = useRoute()
const userStore = useUserStore()
const { id, name, code, type } = route.query
const leftBack = () => {
  if (type) {
    router.push('/home')
  } else {
    router.back()
  }
}
const microlist = ref(['Stock Market +1','Leverage','Otc','Order'])
// 1、头部 下拉表单
const tabbarStock = ref({}) //  选中产品 
const value1 = ref(undefined) //  选中产品的id
const option1 = ref([]) // 产品列表
// 参数
const queryProductList = ref({
  page: 1,
  limit: 100
})
// 请求
const toGetProductList = async () => {
  const [err,res] = await to(productList(queryProductList.value))
  if(err){
    console.log(err)
    return
  }
  if (res.data.list.length) {
    if(code){
      const target=res.data.list.find(item=>(item.code===code))
      tabbarStock.value = {
        id: target.id,
        code: target.code,
        name: target.name,
        categoryId: target.category_id,
      }
      value1.value = target.id
    }else{
      const first=res.data.list[0]
      tabbarStock.value = {
        id: first.id,
        code: first.code,
        name: first.name,
        categoryId: first.category_id,
      }
      value1.value = first.id
    }
    option1.value=res.data.list.map((item) => {
      return {
        text: item.name,
        value: item.id,
        code: item.code,
        categoryId: item.category_id,
      }
    })
  }
}
// 下拉菜单 选择
const dropdownChange = async (e) => {
  const target=option1.value.find((item) => (item.value === e))
  console.log(target)
  tabbarStock.value = {
    id: e,
    name: target.text,
    code: target.code,
    categoryId: target.categoryId,
  }
  value1.value = e
  await getk() // 获取k线数据
  await closews()  
  openws() // ws  
  getproductDetail() // 4、获取周期详情
  toGetListData() // 6、订单列表
}

// websocket
let closews
const wsPrice = ref()
const ws_base = import.meta.env.VITE_APP_WS_API
const isReconnect=ref(false)
const openws = () => {
  const {
    status,
    data,
    send,
    open,
    close
  } = useWebSocket(ws_base, {
    autoReconnect:true,
    onConnected: function (ws) {
      console.log('websocket 连接成功！')
      if(isReconnect.value){
        send(JSON.stringify({sub: `market.${tabbarStock.value.code}.kline.${klineType.value.value}`}))
        isReconnect.value=false
      }
      // send(JSON.stringify({sub: `market.${tabbarStock.value.code}.kline.${klineType.value.value}`}))
      // send(JSON.stringify({ sub: `market.${tabbarStock.value.code}.kline.${klineType.value.value},market.${tabbarStock.value.code}.ticker`}))
    },
    onDisconnected: function (ws, e) {
      console.log('onDisconnected')
      isReconnect.value=true
    },
    onError: function (ws, e) {
      console.log('onError')
    },
    onMessage: (ws, e) => {
      const res=JSON.parse(e.data)
      if(res.method==='kline'){
        const _tick=res.Tick
        const price=parseFloat(_tick.close)
        console.log(price)
        wsPrice.value=price
        klineRef.value.updateData({
            timestamp: _tick.id*1000, // 假设 id 是秒级别的时间戳，这里转换成毫秒级别的时间戳
            open: parseFloat(_tick.open),
            close: price,
            low: parseFloat(_tick.low),
            high: parseFloat(_tick.high),
            turnover: parseFloat(_tick.count),
            volume: parseInt(_tick.vol),
        })
      }
      // else if(res.method==='ticker'){
      //   wsPrice.value=res.Tick.lastPrice
      // }
    }
  })
  closews = close
  // send(JSON.stringify({ code:tabbarStock.value.code,period:klineType.value.value,type:'getPriceByCode'}))
  // send(JSON.stringify({ sub: `market.${tabbarStock.value.code}.kline.${klineType.value.value},market.${tabbarStock.value.code}.ticker`}))
  send(JSON.stringify({sub: `market.${tabbarStock.value.code}.kline.${klineType.value.value}`}))
}

// 3、获取k线数据---
const klineTypes=ref([
  {
    name:t('trend'),value:'1min'
  },
  {
    name:'1D',value:'1day'
  },
  {
    name:'1W',value:'1week'
  },
  {
    name:'1M',value:'1min'
  },
  {
    name:'5M',value:'5min'
  },
  {
    name:'15M',value:'15min'
  },
])
const klineType=computed(()=>{
  return klineTypes.value[active.value]
})
const klineTimer=ref(null)
const dayKline=async()=>{
  const [err,res]=await to(klineData({
    code: tabbarStock.value.code,
    period: klineType.value.value,
  }))
  if(err){
    console.log(err)
    return []
  }
  if(res.code===1){
    // wsPrice.value=res.data.data[0].close
    // if(!klineTimer.value){
    //   klineTimer.value=setInterval(getk, 1000*3)
    // }
    return res.data.data.reverse()
  }
  return []
}
const klineList=ref([])
const getk = async()=>{ 
  const data= await dayKline()
  wsPrice.value=data[data.length-1].close
  const _data = data.map(item=>{
    return {
      timestamp: item.id * 1000, // 假设 id 是秒级别的时间戳，这里转换成毫秒级别的时间戳
      open: parseFloat(item.open),
      close: parseFloat(item.close),
      low: parseFloat(item.low),
      high: parseFloat(item.high),
      volume: parseInt(item.vol),
      turnover: parseFloat(item.amount)
    }
  })
  klineList.value=_data
  klineRef.value.loadData(_data)
  if (active.value) {
      klineRef.value.setStyles({
        candle: {
          type: 'candle_solid'
        }
      })
    } else {
      klineRef.value.setStyles({
        candle: {
          type: 'area'
        }
      })
    }
}
const tabChange = async() => {
  getk()
  await closews()  
  openws()
}
const klineRef = ref(null)

//
const active = ref(0)
const lineWidth = computed(() => {
  return active.value ? '20px' : '50px'
})

// 4、获取周期详情
const period_list = ref(null)
const getproductDetail = () => {
  productDetail({ id: id || tabbarStock.value.id }).then((res) => {
    period_list.value = res.data.cycles
  }).catch((err) => console.log(err))
}
// 选择周期
const countDownData = ref({})
const xuanze=ref(false)
const selectPeriod = (item) => {
  console.log('item', item)
  countDownData.value = {
    period: item.period,
    odds: item.odds
  }
  if(orderInfo.value.cycle_id == 1 && item.id == 3){
	  xuanze.value = true
  }else if(orderInfo.value.cycle_id == 3 && item.id == 1){
	  xuanze.value = true
  }else{
	  xuanze.value = false
  }
  
  orderInfo.value.cycle_id = item.id
  if(xuanze.value == true){
  	  orderInfo.value.cycle_id = 3
  }
}

// 5、下单
const orderInfo = ref({
  type: 1, //1买涨 2买跌
  product_id: null, //产品id
  cycle_id: null, //周期id
  bet_amount: null //投注金额
})
// 买卖
const showBottom = ref(false)
const showCountDown = ref(false)
const countDown = ref(0)
const leftMinutes=computed(()=>{
  if(!countDown.value){
    return '00'
  }
  return Math.floor(countDown.value/60).toString().padStart(2,'0')
})
const leftSeconds=computed(()=>{
  if(!countDown.value){
    return '00'
  }
  return (countDown.value%60).toString().padStart(2,'0')
})
// 买涨
const buyUp = () => {
  orderInfo.value.type = 1
  showBottom.value = true
}
// 买跌
const buyDown = () => {
  orderInfo.value.type = 2
  showBottom.value = true
}
// 下单
const showTradeDetail = ref(false)
const tradeDetail = ref({})
const timerId = ref(null)
const postOrder = () => {
  orderInfo.value.product_id = id || tabbarStock.value.id
  if (!orderInfo.value.cycle_id) {
    showFailToast(t('plz_choose_time'))
    return
  }
  if(xuanze.value){
	  orderInfo.value.beizhu = 'Stock Market +1 + Otc'
  }else{
	  orderInfo.value.beizhu = microlist.value[orderInfo.value.cycle_id-1]
  }
  submitOrder(orderInfo.value).then((res) => {
    if (res.code === 1) {
      toGetListData()
      showBottom.value = false
      showCountDown.value = true
	  xuanze.value = false
      const _period=res.data.period
      countDown.value = _period
      const timerId2 = setInterval(() => {
        if(countDown.value===0){
          return 
        }
        countDown.value -=1
      }, 1000)
      setTimeout(
        async () => {
          timerId.value = setInterval(async () => {
            const res2 = await orderDetail({ order_id: res.data.id })
            console.log('res2', res2)
            if (res2.data.open_result !== '0') {
              clearInterval(timerId.value)
              tradeDetail.value = res2.data
              showCountDown.value = false
              showTradeDetail.value = true
              toGetListData()
            }
          }, 1000)
          clearInterval(timerId2)
          countDown.value = 0
        },
        _period * 1000 + 1200
      )
    } else {
      showFailToast(res.msg)
      showBottom.value = false
    }
  })
}

// 6、订单列表
const queryParams = ref({
  page: 1,
  limit: 10,
  product_id: null
})
const tradeList = ref([])
// 请求
const toGetListData = async () => {
  queryParams.value.product_id = id || tabbarStock.value.id
  const [err,res] = await to(myOrderList(queryParams.value))
  if(err){
    console.log(err)
    return
  }
  tradeList.value = res.data.list
}
onMounted(async () => {
  wsPrice.value=0
  await toGetProductList() // 1、下拉表单
  getk() // 获取外汇k线数据
  getproductDetail() // 4、获取周期详情
  toGetListData() // 6、订单列表
  openws() // ws
})
onUnmounted(() => {
  klineTimer.value&& clearInterval(klineTimer.value)
  timerId.value&&clearInterval(timerId.value)
  closews&&closews()
})
</script>
<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.content-view {
  --van-tabs-nav-background: transparent;
  --van-padding-sm: 0;

  ::v-deep(.van-tab--grow) {
    flex: 0;
    margin-right: 20px;
  }
}

.myBottomPopup {
  background-color: rgba(9, 17, 23, 0.9);
  border: 1px solid #009782;
  padding: 0 15px;
}

.dropdownMenu {
  :deep(.van-dropdown-menu__bar) {
    background: none;
    box-shadow: none;
  }
  :deep(.van-dropdown-menu__item) {
    justify-content: start;
  }
  :deep(.van-dropdown-menu__title) {
    color: #fff;
    padding-left: 0;
    font-size: 18px !important;
  }
  :deep(.van-popup) {
    background: none !important;
  }
  :deep(.van-cell) {
    background: #080f14 !important;
    color: #fff;
  }
  :deep(.van-picker__toolbar) {
    border-bottom: 1px solid #065952;
  }
}
</style>
