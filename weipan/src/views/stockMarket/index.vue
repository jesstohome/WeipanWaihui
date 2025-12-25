<script setup>
import { productCategorys, productList } from '@/api/home.js'
import AppTabbar from '@/components/AppTabbar/index.vue'
import TopBar from '@/components/TopBar/index.vue'
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useWebSocket } from '@vueuse/core'
import lineComponent from '../Home/components/line.vue'
import useUserStore from '@/stores/modules/user.js'
import { showFailToast, showSuccessToast } from 'vant'
import { useI18n } from 'vue-i18n'
const {  t } = useI18n()
const router = useRouter()
const active = ref(0)

// 参数
const queryParams = ref({
  search: '',
  category_id: 2,
  page: 1,
  limit: 100
})
const list = ref([])
const loading = ref(false)
const finished = ref(false)
const refreshing = ref(false)
const userStore = useUserStore()
// 请求
const subs=ref('')
const toGetListData = async () => {
  const res = await productList(queryParams.value)
  res.data.codes.split(',').forEach(code=>{
    subs.value+=`market.${code}.ticker,`
  })
  send(JSON.stringify({ sub: subs.value }))
  const _list=res.data.list.map(item=>{
    item.price=parseFloat(item.price).toFixed(4)
    const type=item.percentage>=0?'+':''
    // item.percentage=type+(item.percentage*100).toFixed(2)
    item.percentage=type+item.percentage
    return item
  })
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

// 改变标签
const changeTabs = (e) => {
  active.value = e
  queryParams.value.category_id = e
  refreshing.value = true
  onRefresh()
}

// 搜索
const onSearch = (val) => {
  refreshing.value = true
  onRefresh()
}
const onCancel = () => {}

// 产品分类
const productCategoryInfo = ref([])
const getproductCategory = async () => {
  const res = await productCategorys()
  productCategoryInfo.value = res.data
  active.value = res.data[0].id
  queryParams.value.category_id = res.data[0].id
}
onMounted(() => {
  getproductCategory()
})

// 去k线
const goRoute = (item) => {
	if(userStore.userInfo?.money < item.minnum){
		showFailToast(t('jiesuo'))
		return false
	}
  const data = '/stockTrend?id=' + item.id + '&code=' + item.code + '&name=' + item.name
  router.push(data)
}

// ws
const ws_base = import.meta.env.VITE_APP_WS_API
const { status, data, send, open, close } = useWebSocket(ws_base, {
  autoReconnect: true,
  onConnected: function (ws) {
    console.log('websocket 连接成功！')
  },
  onDisconnected: function (ws, e) {
    console.log('onDisconnected')
  },
  onMessage: (ws, e) => {
    const wsData = JSON.parse(e.data)
    if (wsData.method === 'ticker') {
      list.value.forEach((item) => {
        if (item.code === wsData.Tick.ch) {
          item.price = wsData.Tick.lastPrice
          item.percentage = wsData.Tick.percentage
        }
      })
    }
    // if (wsData.method === 'UpdateCodePrice') {
    //   list.value.find((item) => {
    //     if (item.code === wsData.data.code) {
    //       item.price = wsData.data.price
    //       item.percentage = wsData.data.percentage
    //       item.wsActive = true
    //     }
    //   })
    //   list.value.find((item) => {
    //     if (item.code !== wsData.data.code) {
    //       item.wsActive = false
    //     }
    //   })
    // }
  },
  onError: function (ws, e) {
    console.log('onError')
  }
})
</script>

<template>
<div style="height: 30px;"></div>
  <div class="px-[16px]">
    <div class="flex flex-row gap-[1rem] text-nowrap overflow-x-auto">
      <span
        v-for="item in productCategoryInfo"
        :key="item.id"
        :class="active === item.id ? 'text-00ffdb' : ''"
        class="text-[18px] font-bold"
        @click="changeTabs(item.id)"
        >{{ item.category }}</span
      >
	  <span
	    :key="3"
	    :class="active === 3 ? 'text-00ffdb' : ''"
	    class="text-[18px] font-bold"
	    @click="changeTabs(3)"
	    >{{$t('guanzhul')}}</span
	  >
    </div>
    <div class="mt-[10px]">
      <!-- 列表 -->
      <van-pull-refresh
        v-model="refreshing"
        class="pb-[50px] content"
        :loosing-text="$t('refresh')"
        @refresh="onRefresh"
      >
        <van-list
          v-model:loading="loading"
          :finished="finished"
          :finished-text="list.length ? $t('noMoreData') : ''"
          @load="onLoad"
        >
          <div v-if="list.length">
            <div
              :gutter="3"
              v-for="item in list"
              @click="goRoute(item)"
              :key="item"
              :class="userStore.userInfo?.money < item.minnum ? 'bg-sky-500/[.3]' : ''"
              style="padding-bottom: 10px;margin-top: 10px;"
            >
              <div span="7">
                <div class="flex items-center">
                  <img
                    :src="item.image || 'https://fastly.jsdelivr.net/npm/@vant/assets/cat.jpeg'"
                    alt=""
                    class="w-[50px] h-[50px]"
					style="border-radius: 50%;"
                  />
				  <div>
					  <div class="ml-[7px]" style="color: #f5f600;">{{ item.name }}</div>
					  <div class="ml-[7px]">${{ item.price }}</div>
					  
				  </div>
                  <div class="text-right" span="5" style="width: 100%;">
                    <span
                      :class="parseFloat(item.percentage) >= 0 ? 'bg-21e57b' : 'bg-red-600'"
                      class="w-20 py-1.5 text-center rounded-[4px]"
                      style="display: inline-block"
                      >{{ item.percentage }}%</span
                    >
                  </div>
                </div>
              </div>
              <div style="margin-top: 10px;border: 2px solid #fff700;">
                <line-component class="pr-[10px]" style="height: 10rem;" :data="item.kline_open" />
              </div>
              
              
            </div>
          </div>
          <van-empty v-else :description="`~${$t('noDataAvailable')}~`">
            <template #image>
              <img alt="" src="@/assets/image/nodata.png" />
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
  overflow-y: scroll;
  height: calc(100vh - 160px);
}

.search {
  :deep(.van-search) {
    padding: 0;
    width: 100%;
    background-color: transparent;
  }

  :deep(.van-search__content) {
    height: 28px;
    align-items: center;
    color: #ffffff;
    background-color: rgb(255, 255, 255, 0.2);
    border-radius: 65px;
  }

  :deep(.van-cell) {
    color: #ffffff;
    padding-left: 0;
  }

  :deep(.van-field__control) {
    color: #fff !important;
  }

  :deep(.van-search__field .van-field__left-icon) {
    color: #fff;
  }

  :deep(.van-field__control::-webkit-input-placeholder) {
    color: #ccc;
    z-index: 999;
  }
}
</style>
