<script setup>
import { productCategory, productList } from '@/api/home.js'
import AppTabbar from '@/components/AppTabbar/index.vue'
import TopBar from '@/components/TopBar/index.vue'
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useWebSocket } from '@vueuse/core'
import lineComponent from '../Home/components/line.vue'
const router = useRouter()
const active = ref(0)

// 参数
const queryParams = ref({
  search: '',
  category_id: 1,
  page: 1,
  limit: 100
})
const list = ref([])
const loading = ref(false)
const finished = ref(false)
const refreshing = ref(false)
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
  const res = await productCategory()
  productCategoryInfo.value = res.data
  active.value = res.data[0].id
  queryParams.value.category_id = res.data[0].id
}
onMounted(() => {
  getproductCategory()
})

// 去k线
const goRoute = (item) => {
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
  <TopBar :canBack="false" class="search">
    <template #default>
      <van-search
        v-model="queryParams.search"
        :placeholder="$t('pleaseEnterKeywords')"
        @clear="onCancel"
        @update:model-value="onSearch"
      />
    </template>
  </TopBar>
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
    </div>
    <div class="mt-[10px]">
      <van-row class="text-21e57b">
         <van-col class="text-left" :span="6">{{ $t('name') }}</van-col>
          <van-col class="text-left" :span="7">{{ $t('trend') }}</van-col>
          <van-col class="text-left" :span="6">{{ $t('price') }}</van-col>
          <van-col class="text-right" :span="5">{{ $t('increase') }}</van-col>
      </van-row>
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
            <van-row
              :gutter="5"
              v-for="item in list"
              @click="goRoute(item)"
              :key="item"
              :class="item.wsActive ? 'bg-sky-500/[.3]' : ''"
              class="h-[54px] flex items-center"
              style="border-bottom: 1px solid #104c52"
            >
              <van-col class="text-left" :span="6">
                <div class="flex items-center">
                  <img
                    :src="item.image || 'https://fastly.jsdelivr.net/npm/@vant/assets/cat.jpeg'"
                    alt=""
                    class="w-[24px]"
                  />
                  <span class="ml-[7px]">{{ item.name }}</span>
                </div>
              </van-col>
              <van-col class="text-left px-1" :span="7">
                <line-component class="pr-1" :data="item.kline_open" />
              </van-col>
              <van-col 
                class="text-left" :span="6"
                :class="parseFloat(item.percentage) >= 0 ? 'text-[#21e57b]' : 'text-[#dc2626]'"
              >${{ item.price }}</van-col>
              <van-col class="text-right" :span="5">
                <span
                  :class="parseFloat(item.percentage) >= 0 ? 'bg-21e57b' : 'bg-red-600'"
                  class="w-20 py-1.5 text-center rounded-[4px]"
                  style="display: inline-block"
                  >{{ item.percentage }}%</span
                >
              </van-col>
            </van-row>
          </div>
          <van-empty v-else :description="`~${$t('noDataAvailable')}~`">
            <template #image>
              <!-- <img alt="" src="@/assets/image/nodata.png" /> -->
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
