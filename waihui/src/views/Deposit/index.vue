<script setup>
import { rechargeInfo } from '@/api/user.js'
import TopBar from '@/components/TopBar/index.vue'
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'
const router = useRouter()

// 选择按钮
const selects = ref([])
const card = ref()
const getrechargeInfo = async () => {
  const res = await rechargeInfo()
  selects.value = res.data.currency
  card.value = res.data.card
}
onMounted(() => {
  getrechargeInfo()
})

// 去 充值
const towallet = (e) => {
  router.push({ name: 'depositwallet', query: { item: JSON.stringify(e) } })
}
// 去 银行卡 充值
const tobcardTopup = () => {
  router.push({ name: 'bcardTopup', query: { item: JSON.stringify(card.value) } })
}
</script>

<template>
  <TopBar>
    <template #right>
      <img
        @click="router.push('/deposit/record')"
        class="w-[31px]"
        src="@/assets/image/history.png"
        alt=""
      />
    </template>
  </TopBar>
  <div class="px-[16px]">
    <div class="text-[31px] text-00ffdb font-bold py-[26px]">{{$t('route.deposit')}}</div>
    <div class="pt-[16px] text-[#000]">
      <div
        @click="towallet(item)"
        v-for="item in selects"
        :key="item.id"
        class="flex items-center justify-center h-[41px] mb-[16px] text-[18px] font-bold rounded-3xl bg-ffc700"
      >
        {{ item.currency }}
      </div>
      <div
        @click="tobcardTopup"
        class="bgi flex items-center justify-center h-[41px] mb-[16px] text-[18px] font-bold rounded-3xl bg-ffc700"
      >
        {{$t('route.bcard')}}
      </div>
    </div>
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.bgi {
  background-image: url('@/assets/image/bcardcz.png');
  background-repeat: no-repeat;
  background-size: 31px 31px;
  background-position: 5px 50%;
}
</style>
