<script setup>
import AppTabbar from '@/components/AppTabbar/index.vue'
import Summarize from './components/summarize.vue'
import TopBar from '@/components/TopBar/index.vue'
import useUserStore from '@/stores/modules/user'
import { useRouter } from 'vue-router'
const router = useRouter()
const userStore = useUserStore()
const goService=()=>{
  router.push({path:'/service'})
}
const showBottom = ref(false)
onMounted(async() => {
    await userStore.getInfo()
})
</script>

<template>
  <van-sticky>
    <TopBar :canBack="false">
    <template #left>
      <span class="text-[18px] font-extrabold">{{$t('personalCenter')}}</span>
    </template>
    <template #right>
      <img class="w-[31px] ml-[10px]" src="@/assets/image/customer.png" alt="" @click="goService" />
      <img
        @click="router.push('/profile/share')"
        class="w-[31px] ml-[10px]"
        src="@/assets/image/myshare.png"
        alt=""
      />
      <img
        @click="router.push('/setting/index')"
        class="w-[31px] ml-[10px]"
        src="@/assets/image/setting.png"
        alt=""
      />
    </template>
    </TopBar>
  </van-sticky>
  <div class="scroll-view">
    <div class="h-[78px] flex items-center px-[20px] pt-[10px] pb-[5px]">
      <img
        class="w-[62px] rounded-full mr-[10px]"
        style="object-fit: cover"
        :src="userStore.userInfo?.avatar ? userStore.userInfo?.avatar : '@/assets/image/logo.png'"
        alt=""
      />
      <span class="text-[18px] font-semibold">{{
        userStore.userInfo?.username ||
        userStore.userInfo?.mobile ||
        userStore.userInfo?.email ||
        '- -'
      }}</span>
    </div>
  <div class="p-[10px] text-[15px] text-00ffdb" style="border-bottom: 1px solid #104c52">{{$t('overview')}}</div>
  <Summarize @update:showBottomPopup="showBottom = $event"></Summarize>
  </div>
  <AppTabbar />
  <van-popup
    v-model:show="showBottom"
    round
    closeable
    close-icon="close"
    position="bottom"
    class="myBottomPopup"
  >
    <div
      class="mt-[50px] mb-[41px] px-[10px] pb-[20px] text-[17px] font-bold"
      style="border-bottom: 1px solid #009782"
    >
    {{$t('selectWithdrawalMethod')}}
    </div>
    <div
      @click="router.push('/withdraw?type=' + '2')"
      class="h-[72px] flex items-center mb-[20px] mx-[15px] px-[20px] rounded-[20px]"
      style="border: 1px solid #009782"
    >
      <img class="w-[31px] mr-[10px]" src="@/assets/image/yhktx.png" alt="" />
      <div class="text-[18px] font-bold">{{$t('bankCardWithdrawal')}}</div>
    </div>
    <div
      @click="router.push('/withdraw?type=' + '1')"
      class="h-[72px] flex items-center mb-[20px] mx-[15px] px-[20px] rounded-[20px]"
      style="border: 1px solid #009782"
    >
      <img class="w-[31px] mr-[10px]" src="@/assets/image/szhbtx.png" alt="" />
      <div class="text-[18px] font-bold">{{$t('cryptocurrencyWithdrawal')}}</div>
    </div>
  </van-popup>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.scroll-view{
  height: calc(100dvh - 110px);
  overflow-y: auto;
}
.myBottomPopup {
  height: 50%;
  background-color: rgba(9, 17, 23, 0.9);
  border: 1px solid #009782;
  padding: 0 15px;
}
</style>
