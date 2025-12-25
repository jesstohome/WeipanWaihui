<script setup>
import useUserStore from '@/stores/modules/user'
import { useRouter } from 'vue-router'
const router = useRouter()
const userStore = useUserStore()
const emits = defineEmits(['update:showBottomPopup'])

// 提现
const showBottomPopup = () => {
  emits('update:showBottomPopup', true)
}
</script>

<template>
  <div class="p-[20px] pb-[31px]" style="border-bottom: 1px solid #104c52">
    <div class="flex flex-row gap-10">
      <div>
      		  <div class="text-[16px] text-00ffdb">{{$t('creditScore')}}</div>
      		  <div class="text-[22px] font-semibold">{{ userStore.userInfo.credit_score }}</div>
      		</div>
      <div>
        <div class="text-[16px] text-00ffdb">{{$t('totalValue')}}</div>
        <div class="text-[22px] font-semibold">{{ userStore.userInfo.money }} USD</div>
      </div>
      <!-- <div>
        <div class="text-[16px] text-00ffdb">{{ userStore.userInfo.money_name }}</div>
        <div class="text-[22px] font-semibold">{{ userStore.userInfo.rate_money }}</div>
      </div> -->
    </div>
    
    <div class="mt-[5px]">
      <span class="text-[11px]">{{$t('todaysProfit')}}：</span>
      <span class="text-[11px] text-21e57b">{{ userStore.userInfo.today_profit }}</span>
    </div>
    <div>
      <span class="mr-[5px] text-[11px]">{{$t('updatedAt')}}</span>
      <span class="text-[11px]">{{ userStore.userInfo.time }}</span>
    </div>
    <div class="flex justify-between mt-[15px]">
      <div>
        <div>{{$t('totalProfit')}}</div>
      </div>
      <div class="text-right font-semibold">
        <div>{{ userStore.userInfo.total_profit }}</div>
      </div>
    </div>
  </div>
  <div class="px-[20px] pt-[36px] content">
    <van-button @click="router.push('/deposit/index')" round color="#ff9900">
      <template #default>
        <div class="flex items-center">
          <img
            class="w-[31px] absolute left-0 ml-[5px]"
            src="@/assets/image/mydeposit.png"
            alt=""
          />
          <span class="text-[16px] font-extrabold">{{$t('recharge')}}</span>
        </div>
      </template>
    </van-button>
    <van-button @click="showBottomPopup" round color="#21e57b">
      <template #default>
        <div class="flex items-center">
          <img
            class="w-[31px] absolute left-0 ml-[5px]"
            src="@/assets/image/mywithdraw.png"
            alt=""
          />
          <span class="text-[16px] font-extrabold">{{$t('withdraw')}}</span>
        </div>
      </template>
    </van-button>
    <van-button @click="router.push('/profile/transaction')" round color="#21c4d1">
      <template #default>
        <div class="flex items-center">
          <img
            class="w-[31px] absolute left-0 ml-[5px]"
            src="@/assets/image/myhistory.png"
            alt=""
          />
          <span class="text-[16px] font-extrabold">{{$t('transactionRecord')}}</span>
        </div>
      </template>
    </van-button>
    <van-button @click="router.push('/help')" round color="#2DBD85">
      <template #default>
        <div class="flex items-center">
          <img
            class="w-[31px] absolute left-0 ml-[5px]"
            src="@/assets/image/help.svg"
            alt=""
          />
          <span class="text-[16px] font-extrabold">{{$t('helpCenter')}}</span>
        </div>
      </template>
    </van-button>
    <van-button @click="router.push('/privacyAgreement')" round color="#009782">
      <template #default>
        <div class="flex items-center">
          <img
            class="w-[31px] absolute left-0 ml-[5px]"
            src="@/assets/image/law.svg"
            alt=""
          />
          <span class="text-[16px] font-extrabold">{{$t('privacyPolicy')}}</span>
        </div>
      </template>
    </van-button>
  </div>
</template>

<style lang="scss" scoped>
:deep(.van-button) {
  position: relative;
  height: 44px !important;
  width: 100%;
  color: #000 !important;
  margin-bottom: 20px;
}
:deep(.van-button__text) {
  font-size: 16px !important;
  font-weight: 800;
}
</style>
