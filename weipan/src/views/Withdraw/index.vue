<script setup>
import { withdrawInfo, withdraw } from '@/api/user.js'
import TopBar from '@/components/TopBar/index.vue'
import Choosecard from './components/choosecard.vue'
import { showSuccessToast, showToast } from 'vant'
import { onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
const {  t } = useI18n()
const router = useRouter()
const route = useRoute()

// 展示密码
const pwdShow = ref(true)
// 弹框
const showBottom = ref(false)

const form = ref({
  type: route.query.type,
  price: '',
  currency: '',
  blockchain: '',
  bank_card: '',
  bank_name: '',
  bank_account: ''
})

// 提交
const submit = async () => {
  if (!form.value.price) return showToast(t('pleaseEnterAmount'))
  if (!form.value.bank_card) return showToast(route.query.type === '1' ? t('choose_wallet') : t('choose_bank_card'))
  const res = await withdraw(form.value)
  if (res.code === 1) {
    showSuccessToast(res.msg)
    router.back()
  }
}

const itemInfo = (e) => {
  if (route.query.type === '1') {
    form.value.bank_card = e.blockchain
  } else {
    form.value.bank_card = e.bank_card
    form.value.bank_name = e.bank_name
    form.value.bank_account = e.bank_account
  }
}

// 提现信息
const initData = ref()
const getwithdrawInfo = async () => {
  const res = await withdrawInfo()
  initData.value = res.data
}
onMounted(() => {
  getwithdrawInfo()
})
</script>

<template>
  <TopBar>
    <template #right>
      <img
        @click="router.push('/virtual/record')"
        class="w-[31px]"
        src="@/assets/image/history.png"
        alt=""
      />
    </template>
  </TopBar>
  <div class="px-[16px] content form1">
    <div class="py-[26px] text-[31px] text-00ffdb font-bold">{{ $t('withdraw') }}</div>
    <div class="text-[20px] font-bold">
      {{ route.query.type === '1' ? $t('cryptocurrencyWithdrawal') : $t('bankCardWithdrawal') }}
    </div>
    <div class="mt-[26px]">
      <span>{{ $t('withdraw_amount') }}</span>
      <span class="text-ff4d00">*</span>
    </div>
    <div class="mt-[10px] myInput">
      <img class="w-[31px]" src="@/assets/image/withdraw_amount.png" alt="" />
      <van-field v-model="form.price" :placeholder="$t('pleaseInput')" />
    </div>
    <div class="text-00ffdb mt-[5px] flex justify-between">
      <div>{{ $t('available_amount') }}: {{ initData?.balance }}</div>
      <div>{{ $t('commission_percentage') }}: {{ initData?.wfee }}</div>
    </div>
	<div class="text-00ffdb mt-[5px] flex justify-between" v-if="route.query.type === '2'">
	  <div>{{ initData?.money_name }}: {{ (form.price * initData?.rate).toFixed(2) }}</div>
	</div>
    <div class="mt-[26px]">
      <span> {{ route.query.type === '1' ? $t('choose_wallet') : $t('choose_bank_card') }}</span>
      <span class="text-ff4d00">*</span>
    </div>
    <div @click="showBottom = true" class="mt-[10px] myInput !bg-00ffdb choosebcard">
      <img class="w-[31px]" src="@/assets/image/bcard-black.png" alt="" />
      <span class="ml-[12px] text-[#000]">{{ form.bank_card || form.blockchain }}</span>
    </div>
    <!-- <div class="mt-[26px]">
      <span>交易密码</span>
      <span class="text-ff4d00">*</span>
    </div>
    <div class="mt-[10px] myInput">
      <img class="w-[31px]" src="@/assets/image/curpwd.png" alt="" />
      <van-field
        v-model="form.password"
        placeholder="请输入"
        :type="pwdShow ? 'password' : 'number'"
      >
        <template #right-icon>
          <div @click="pwdShow = !pwdShow">
            <img v-if="pwdShow" class="w-[20px]" src="@/assets/image/hide.png" alt="" />
            <img v-else class="w-[20px]" src="@/assets/image/show.png" alt="" />
          </div>
        </template>
      </van-field>
    </div> -->
    <div class="mt-[48px]">
      <van-button @click="submit" block round class="!bg-[#21e57b]">
        <span class="text-[18px] font-bold">{{ $t('submit') }}</span>
      </van-button>
    </div>
  </div>
  <!-- 弹框 -->
  <!-- @update:chooseItem="chooseItem" -->
  <Choosecard
    v-model:showBottom="showBottom"
    @update:itemInfo="itemInfo"
    :type="route.query.type"
  ></Choosecard>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.choosebcard {
  :deep(.van-field__control) {
    color: #000 !important;
  }
}
</style>
