<script setup>
import { banner, hotProduct, announcement, guanzhuapi } from '@/api/home.js'
import AppTabbar from '@/components/AppTabbar/index.vue'
import TopBar from '@/components/TopBar/index.vue'
import { useRouter } from 'vue-router'
import useBasicData from '@/stores/modules/basicData'
import { useWebSocket } from '@vueuse/core'
import useUserStore from '@/stores/modules/user'
import LangAction from '@/components/LangAction/index.vue'
import hot from './components/hot.vue'
import lineComponent from './components/line.vue'
import { showFailToast, showSuccessToast } from 'vant'
import to from 'await-to-js'
import { useI18n } from 'vue-i18n'
const {  t } = useI18n()
const show = ref(false) // 语言
const basicData = useBasicData()
const router = useRouter()
const goService=()=>{
  router.push({path:'/service'})
}
const userStore = useUserStore()
const lanImg=computed(()=>{
  return import.meta.env.VITE_APP_BASE_API+userStore.lanIcon
})
const showBottom = ref(true)

// 去k线
const goRoute = (item) => {
  const data = '/stockTrend?id=' + item.id + '&code=' + item.code + '&name=' + item.name
  router.push(data)
}

const guanzhu = async (item) => {
  const res = await guanzhuapi({proid:item.id})
  if(res){
	  showFailToast(t('guanzhu'))
  }
}

// 轮播
const bannerList = ref([])
const getbanner = async () => {
  const res = await banner()
  bannerList.value = res.data
}

// 产品分类
const productCategoryData = ref([])
const hotProducts=computed(()=>{
  const _length=productCategoryData.value.length
  if(_length){
    if(_length>2){
      return productCategoryData.value.slice(0,3)
    }
    return productCategoryData.value
  }
  return []
})
const getproductCategory = async () => {
  const res = await hotProduct()
  productCategoryData.value = res.data.list.map(item=>{
    item.price=parseFloat(item.price).toFixed(4)
    const type=item.percentage>=0?'+':''
    item.percentage=type+item.percentage
    // item.kline_open=item.kline_open.map(item=>(parseFloat(item)))
    return item
  })
  res.data.codes.split(',').forEach(code=>{
    subs.value+=`market.${code}.ticker,`
  })
  send(JSON.stringify({ sub: subs.value }))
}

// ws
const subs=ref('')
let wsClose
const ws_base = import.meta.env.VITE_APP_WS_API
const { status, data, send, open, close } = useWebSocket(ws_base, {
  autoReconnect: true,
  onConnected: function (ws) {
    console.log('websocket 连接成功！')
  },
  onDisconnected: function (ws, e) {
    console.log('onDisconnected')
    if(subs.value){
      send(JSON.stringify({ sub: subs.value }))
    }
  },
  onMessage: (ws, e) => {
    const wsData = JSON.parse(e.data)
    if (wsData.method === 'ticker') {
      productCategoryData.value.forEach((item) => {
        if (item.code === wsData.Tick.ch) {
          item.price = wsData.Tick.lastPrice
          item.percentage = wsData.Tick.percentage
          // item.wsActive = true
        }else{
          item.wsActive = false
        }
      })
    }
  },
  onError: function (ws, e) {
    console.log('onError')
  }
})
wsClose=close
// ws
//  轮询
const timer=ref(null)
//  轮询

// 公告列表
const announcementList = ref()
const showAnnouncement = ref(userStore.first)
const getannouncement = async () => {
  const res = await announcement()
  announcementList.value = res.data
}
const toAnnouncementDetail = (e) => {
  router.push({ name: 'announcement', query: { detail: e } })
}

// const init=async()=>{
//   await basicData.getPlatformInfo()
//   getbanner()
//   getproductCategory()
//   getannouncement()
//   userStore.first = false
// }
// init()
onMounted(async () => {
  await basicData.getPlatformInfo()
  getbanner()
  getproductCategory()
  getannouncement()
  userStore.first = false
  // timer.value=setInterval(getproductCategory,1000*5)
})
onUnmounted(() => {
  timer.value&&clearInterval(timer.value)
  wsClose && wsClose()
})
</script>

<template>
  <!-- 语言 -->
  <LangAction v-model:showAction="show"></LangAction>
  <TopBar :canBack="false">
    <template #left>
      <div class="w-[32px] h-[32px]">
        <img :src="basicData.platformInfos?.logo" alt="" class="w-[32px] rounded-[15px]" />
      </div>
      <span class="ml-[10px] text-[18px]">{{ basicData.platformInfos?.name }}</span>
    </template>
    <template #right>
      <div
        @click="show = true"
        class="ml-[10px] h-[32px] w-fit"
        style="border: 1px solid #00ffdb; border-radius: 15px"
      >
        <van-image round width="31px" height="31px" :src="lanImg" />
      </div>
      <img 
        alt="" class="w-[31px] ml-[10px]" src="@/assets/image/customer.png" 
        @click="goService"
      />
      <!-- <img
        alt=""
        class="w-[31px] ml-[10px]"
        src="@/assets/image/notice.png"
        @click="router.push('/notice')"
      /> -->
    </template>
  </TopBar>
  <div class="content">
    <!-- 轮播 -->
    <van-swipe :autoplay="2000" :show-indicators="false" class="my-swipe h-[131px] mt-[10px]">
      <van-swipe-item v-for="(item, index) in bannerList" :key="index">
        <img :src="item" alt="" class="w-full" />
      </van-swipe-item>
    </van-swipe>
    <!-- 快速访问 -->
    <div class="mt-[18px] mb-[18px]">
      <span class="text-[18px] font-bold">{{ $t('quickAccess') }}</span>
      <div class="flex justify-around mt-[14px]">
        <div @click="router.push('/deposit/index')">
          <img alt="" class="mx-auto" src="@/assets/image/visit1.png" />
          <div class="text-center">{{ $t('quickRecharge') }}</div>
        </div>
        <div @click="router.push('/service')">
          <img alt="" class="mx-auto" src="@/assets/image/visit2.png" />
          <div class="text-center">{{ $t('onlineCustomerService') }}</div>
        </div>
        <div @click="router.push('/cpIntroduction')">
          <img alt="" class="mx-auto" src="@/assets/image/visit3.png" />
          <div class="text-center">{{ $t('companyIntroduction') }}</div>
        </div>
        <div @click="router.push('/withdraw?type=1')">
          <img alt="" class="mx-auto" src="@/assets/image/tx.png" />
          <div class="text-center">{{ $t('withdraw') }}</div>
        </div>
      </div>
    </div>
    <!-- 热门 -->
    <div class="pb-[18px] flex flex-col items-stretch">
      <span class="text-[18px] font-bold">{{ $t('hot') }}</span>
      <div 
        class="
          pt-[5px] 
          flex flex-row flex-nowrap overflow-x-auto
        "
        :class="hotProducts.length > 2 ? 'justify-between' : 'gap-3'"
      >
        <hot 
          class="w-[29dvw]"
          v-for="(item,index) in hotProducts"
          :key="'hot'+index"
          :data="item"
          @click="goRoute(item)"
        />
      </div>
    </div>
    <!-- 外汇 -->
    <div class="pb-[50px]">
      <span class="text-[18px] font-bold">{{ $t('data') }}</span>
      <div class="mt-[2px]">
        <van-row class="text-21e57b" gutter="0">
		<van-col :span="3" class="text-left">{{ $t('tianjia') }}</van-col>
          <van-col :span="6" class="text-left">{{ $t('name') }}</van-col>
          <van-col :span="7">{{ $t('trend') }}</van-col>
          <van-col class="text-left" :span="4">{{ $t('price') }}</van-col>
          <van-col class="text-right" :span="4">{{ $t('increase') }}</van-col>
        </van-row>
        <!-- 列表 -->
        <div v-if="productCategoryData?.length">
                <van-row
                  v-for="item in productCategoryData"
                  :gutter="10"
                  :key="item.id"
                  class="h-[54px] flex items-center"
                  :class="item.wsActive ? 'bg-sky-500/[.3]' : ''"
                  style="border-bottom: 1px solid #104c52"
                >
				<van-col :span="3" class="text-left" @click="guanzhu(item)">
					<img alt="" class="w-[24px]" src="@/assets/image/add.png" />
				</van-col>
                  <van-col :span="6" class="text-left" @click="goRoute(item)">
                    <div class="flex justify-start">
                      <img :src="item.image" alt="" class="w-[24px]" />
                      <span class="ml-[7px]">{{ item.name }}</span>
                    </div>
                  </van-col>
                  <van-col :span="6" @click="goRoute(item)">
                    <line-component class="pr-[10px]" style="overflow: hidden;" :data="item.kline_open" />
                  </van-col>
                  <van-col 
                    class="text-left" :span="4"
                    :class="parseFloat(item.percentage) >= 0 ? 'text-[#21e57b]' : 'text-[#dc2626]'"
					@click="goRoute(item)"
                  >
                    ${{ item.price }}
                  </van-col>
                  <van-col class="text-right" :span="4" @click="goRoute(item)">
                    <span
                      :class="parseFloat(item.percentage) >= 0 ? 'bg-[#21e57b]' : 'bg-red-600'"
                      class="w-20 py-2 text-center rounded-lg"
                      style="display: inline-block"
                      >{{ item.percentage }}%</span
                    >
                  </van-col>
                </van-row>
              </div>
              <van-empty v-else :description="`~${$t('noDataAvailable')}~`">
                <template #image>
                  <img alt="" src="@/assets/image/nodata.png" />
                </template>
              </van-empty>
            </div>
          </div>
        </div>
  <!-- 公告列表 -->
  <van-popup
    v-model:show="showAnnouncement"
    class="!bg-[#1a1a1a] !w-[90%] rounded-lg px-[16px] py-[30px]"
  >
    <div class="mb-[12px] flex justify-between items-center">
      <span class="text-[20px] font-bold text-[#03FFDB]">{{ $t('announcement') }}</span>
      <div class="flex items-center">
        <img src="@/assets/image/image_98.png" alt="" />
        <img src="@/assets/image/image_97.png" alt="" />
      </div>
    </div>
    <div class="ellipsis" v-html="announcementList?.announcement"></div>
    <div class="text-center mt-[30px]">
      <button
        @click="toAnnouncementDetail(announcementList?.announcement)"
        class="text-[16px] text-center w-[70%] bg-00ffdb h-[32px] rounded-[16px] text-[#000]"
      >
      {{ $t('viewDetails') }}
      </button>
    </div>
  </van-popup>
  <AppTabbar />
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.content {
  padding: 0 16px;
  overflow-y: scroll;
  height: calc(100dvh - 110px);
}
.ellipsis {
  display: -webkit-box;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 6;
  overflow: hidden;
  text-overflow: ellipsis;
}
</style>
