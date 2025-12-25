<template>
  <router-view></router-view>
  <div class="h-[50px]"></div>
  <van-tabbar
    v-model="active"
    inactive-color="#838789"
    active-color="#00ffdb"
    route
    class="!bg-[#080f14]"
  >
    <van-tabbar-item v-for="item in icon" :key="item.name" :to="item.route" replace>
      {{ item.name }}
      <template #icon="{ active }">
        <img :src="active ? item.icon_1 : item.icon_2" alt="" />
      </template>
    </van-tabbar-item>
  </van-tabbar>
</template>

<script setup>
import { hotProduct } from '@/api/home.js'
import { computed, onActivated, onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()
const route = useRoute()

const active = ref(0)

const icon = ref([
  {
    route: '/home',
    name: t('route.home'),
    icon_1: new URL('@/assets/image/homeactive.png', import.meta.url).href,
    icon_2: new URL('@/assets/image/home.png', import.meta.url).href
  },
  {
    route: '/market',
    name: t('route.market'),
    icon_1: new URL('@/assets/image/marketactive.png', import.meta.url).href,
    icon_2: new URL('@/assets/image/market.png', import.meta.url).href
  },
  {
    route: '/stockTrend?type=tabbar',
    name: t('trend'),
    icon_1: new URL('@/assets/image/newactive.png', import.meta.url).href,
    icon_2: new URL('@/assets/image/new.png', import.meta.url).href
  },
  {
    route: '/trade',
    name: t('route.trade'),
    icon_1: new URL('@/assets/image/tradeactive.png', import.meta.url).href,
    icon_2: new URL('@/assets/image/trade.png', import.meta.url).href
  },
  {
    route: '/profile',
    name: t('route.profile'),
    icon_1: new URL('@/assets/image/myactive.png', import.meta.url).href,
    icon_2: new URL('@/assets/image/my.png', import.meta.url).href
  }
])

// 去k线
// 产品
// const stockTrendItem = ref()
// const getproductCategory = async () => {
//   const res = await hotProduct()
//   stockTrendItem.value = res.data.list?.[0]
//   const kroute =
//     '/stockTrend?id=' +
//     stockTrendItem.value.id +
//     '&code=' +
//     stockTrendItem.value.code +
//     '&name=' +
//     stockTrendItem.value.name +
//     '&type=' +
//     'tabbar'
//   icon.value[2].route = kroute
// }

onActivated(() => {
  icon.value.forEach((item, index) => {
    if (item.route === route.path) {
      active.value = index
    }
  })
})

onMounted(() => {
  // getproductCategory()
})
</script>
<style scoped>
:deep(.van-tabbar) {
  height: 50px !important;
  border-top: 1px solid #104c52 !important;
}

:deep(.van-tabbar-item--active) {
  background-color: #080f14 !important;
}
</style>
