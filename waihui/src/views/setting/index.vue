<script setup>
import TopBar from '@/components/TopBar/index.vue'
import MyPopup from '@/components/MyPopup/index.vue'
import useUserStore from '@/stores/modules/user'
import { useRouter } from 'vue-router'
import useClipboard from 'vue-clipboard3'
import { useI18n } from 'vue-i18n'
const {  t } = useI18n()
import { showSuccessToast } from 'vant'
const { toClipboard } = useClipboard()
const router = useRouter()
const userStore = useUserStore()

// 退出
const showpop = ref(false)
const logout = () => {
  showpop.value = true
}
const confirmlogout = async () => {
  await userStore.logOut()
  router.push('/login')
  showpop.value = false
}

// 复制
const ivcode = ref(null)
const copyivcode = async () => {
  await toClipboard(ivcode.value.innerHTML)
  showSuccessToast(t('copySuccessful'))
}
</script>

<template>
  <TopBar></TopBar>
  <div class="px-[16px]">
    <div class="pt-[25px] pb-[56px] text-00ffdb text-[31px] font-extrabold">{{$t('setting')}}</div>
    <div @click="router.push('/idcardverify')" class="px-[16px] h-[76px] markborder mb-[10px]">
      <div class="flex h-full justify-between items-center mb-[10px]">
        <div class="flex items-center">
          <img class="w-[31px]" src="@/assets/image/kycyz.png" alt="" />
          <span class="mx-[17px] text-[19px] font-bold">KYC {{$t('idcardverify')}}</span>
        </div>
        <div>
          <img class="w-[20px]" src="@/assets/image/right.png" alt="" />
        </div>
      </div>
    </div>
    <div @click="router.push('/bcard/index')" class="px-[16px] h-[76px] markborder mb-[10px]">
      <div class="flex h-full justify-between items-center mb-[10px]">
        <div class="flex items-center">
          <img class="w-[31px]" src="@/assets/image/bdcard.png" alt="" />
          <span class="mx-[17px] text-[19px] font-bold">{{ $t('bindBankCard') }}</span>
        </div>
        <div>
          <img class="w-[20px]" src="@/assets/image/right.png" alt="" />
        </div>
      </div>
    </div>
    <div @click="router.push('/virtual/index')" class="px-[16px] h-[76px] markborder mb-[10px]">
      <div class="flex h-full justify-between items-center mb-[10px]">
        <div class="flex items-center">
          <img class="w-[31px]" src="@/assets/image/bdcard.png" alt="" />
          <span class="mx-[17px] text-[19px] font-bold">{{ $t('bind_digital_currency') }}</span>
        </div>
        <div>
          <img class="w-[20px]" src="@/assets/image/right.png" alt="" />
        </div>
      </div>
    </div>
    <div @click="router.push('/setting/security')" class="px-[16px] h-[76px] markborder mb-[10px]">
      <div class="flex h-full justify-between items-center mb-[10px]">
        <div class="flex items-center">
          <img class="w-[31px]" src="@/assets/image/safecenter.png" alt="" />
          <span class="mx-[17px] text-[19px] font-bold">{{$t('security')}}</span>
        </div>
        <div>
          <img class="w-[20px]" src="@/assets/image/right.png" alt="" />
        </div>
      </div>
    </div>
    <div class="flex items-center h-[76px] px-[16px]">
      <img class="w-[31px]" src="@/assets/image/share2.png" alt="" />
      <div class="mx-[17px]">
        <span class="text-[19px]"> {{$t('invitationCode')}}：</span>
        <span ref="ivcode" class="text-[19px] font-bold">{{ userStore.userInfo?.code }}</span>
      </div>
      <img @click="copyivcode" class="w-[20px]" src="@/assets/image/copy.png" alt="" />
    </div>
  </div>
  <div class="w-full text-center fixed bottom-[45px]">
    <van-button @click="logout" round color="#00ffdb">
      <template #default>
        <div class="flex items-center">
          <img
            class="w-[31px] absolute left-0 ml-[5px]"
            src="@/assets/image/mywithdraw.png"
            alt=""
          />
          <span class="text-[18px] font-extrabold">{{ $t('exit') }}</span>
        </div>
      </template>
    </van-button>
  </div>
  <!-- 退出 -->
  <MyPopup 
    v-model:showpop="showpop" @update:confirmpop="confirmlogout"
    :title="$t('tip')" :content="$t('you_confirm_exit')" :footerleft="$t('cancel')" 
    :footerright="$t('confirm')"
  ></MyPopup>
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
