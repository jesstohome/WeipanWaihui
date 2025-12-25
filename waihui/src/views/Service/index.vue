<template>
<!--    <van-sticky>
    <div class="h-[60px] px-[15px] flex flex-row justify-between items-center">
      <div class="basis-1/4" @click="goBack">
        <img :src="backImg" alt="" class="w-[32px] h-[32px]" />
      </div>
      <div class="basis-2/4 text-center text-white text-[1.5rem] font-bold">
        {{ $t('customer_service')}}
      </div>
      <div class="basis-1/4" />
    </div>
  </van-sticky> -->
  <iframe
    class="h-dvh w-full overflow-y-auto"
    frameborder="0"
    :src="serivceUrl"
  >
</iframe>
</template>
<script setup>
import backImg from '@/assets/image/back.png'
import useBasicData from '@/stores/modules/basicData'
const basicData = useBasicData()
const serivceUrl=computed(()=>{
    return basicData.platformInfos.kefu_url
})
const router=useRouter()
const goBack=()=>{
    router.back()
}
</script>
<style lang="scss" scoped>

</style>