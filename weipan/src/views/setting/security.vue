<script setup>
import TopBar from '@/components/TopBar/index.vue'
import { useRouter } from 'vue-router'
const router = useRouter()

</script>

<template>
  <TopBar></TopBar>
  <div class="px-[16px]">
    <div class="pt-[25px] pb-[56px] text-00ffdb text-[31px] font-extrabold">{{ $t('security') }}</div>
    <div @click="router.push('/setting/paypwd')" class="px-[16px] h-[76px] markborder mb-[10px]">
      <div class="flex h-full justify-between items-center mb-[10px]">
        <div class="flex items-center">
          <img class="w-[31px]" src="@/assets/image/dealpwd.png" alt="" />
          <span class="mx-[17px] text-[19px] font-bold">{{$t('paypwd')}}</span>
        </div>
        <div>
          <img class="w-[20px]" src="@/assets/image/right.png" alt="" />
        </div>
      </div>
    </div>
    <div @click="router.push('/setting/loginpwd')" class="px-[16px] h-[76px] markborder mb-[10px]">
      <div class="flex h-full justify-between items-center mb-[10px]">
        <div class="flex items-center">
          <img class="w-[31px]" src="@/assets/image/loginpwd.png" alt="" />
          <span class="mx-[17px] text-[19px] font-bold">{{ $t('loginpwd') }}</span>
        </div>
        <div>
          <img class="w-[20px]" src="@/assets/image/right.png" alt="" />
        </div>
      </div>
    </div>
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
:deep(.van-button) {
  position: relative;
  height: 44px !important;
  width: 234px;
  color: #000 !important;
}
:deep(.van-button__text) {
  font-size: 18px !important;
  font-weight: 800;
}
</style>
