<script setup>
import { withdrawInfo, recharge } from '@/api/user.js'
import TopBar from '@/components/TopBar/index.vue'
import { showSuccessToast, showToast } from 'vant'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()
const router = useRouter()
const route = useRoute()

const form = ref({
  type: '2',
  bank_name: '', //银行名称
  bank_account: '', //银行账号名称
  bank_card: '', //银行卡号
  price: '' //金额
})
const huilv = ref()
const getwithdrawInfo = async () => {
  const res = await withdrawInfo()
  huilv.value = res.data
}
const initData = ref()
onMounted(() => {
  if (route.query.item) {
    initData.value = JSON.parse(route.query.item)
    form.value.bank_name = initData.value.bank_name
    form.value.bank_account = initData.value.bank_account
    form.value.bank_card = initData.value.bank_card
  }
  getwithdrawInfo()
})

// 提交
const submit = async () => {
  if (!form.value.price) return showToast(t('pleaseEnterAmount'))
  const res = await recharge(form.value)
  if (res.code === 1) {
    showSuccessToast(res.msg)
    router.back()
  }
}
</script>

<template>
  <TopBar></TopBar>
  <div class="px-[16px] content form1">
    <div class="pt-[26px] text-[31px] text-00ffdb font-bold">{{$t('route.bcardTopup')}}</div>
    <div class="mt-[26px]">
      <span>{{$t('bankName')}}</span>
      <span class="text-ff4d00">*</span>
    </div>
    <div
      class="mt-[10px] flex items-center h-[43px] rounded-[20px]"
      style="border: 1px solid #00ffdb"
    >
      <van-field readonly :model-value="form.bank_name" />
    </div>
    <div class="mt-[26px]">
      <span>{{$t('bankAccountName')}}</span>
      <span class="text-ff4d00">*</span>
    </div>
    <div
      class="mt-[10px] flex items-center h-[43px] rounded-[20px]"
      style="border: 1px solid #00ffdb"
    >
      <van-field readonly :model-value="form.bank_account" />
    </div>
    <div class="mt-[26px]">
      <span>{{$t('bankCardNumber')}}</span>
      <span class="text-ff4d00">*</span>
    </div>
    <div
      class="mt-[10px] flex items-center h-[43px] rounded-[20px]"
      style="border: 1px solid #00ffdb"
    >
      <van-field readonly :model-value="form.bank_card" />
    </div>
    <div class="mt-[26px]">
      <span>{{$t('rechargeAmount')}}</span>
      <span class="text-ff4d00">*</span>
    </div>
    <div
      class="mt-[10px] flex items-center h-[43px] rounded-[20px]"
      style="border: 1px solid #00ffdb"
    >
      <van-field v-model="form.price" :placeholder="$t('pleaseInput')" />
    </div>
	<div class="text-00ffdb mt-[5px] flex justify-between">
	  <div>{{ huilv?.money_name }}: {{ (form.price * huilv?.rate).toFixed(2) }}</div>
	</div>
    <!-- <div class="mt-[26px]">
      <span>交易密码</span>
      <span class="text-ff4d00">*</span>
    </div>
    <div
      class="mt-[10px] flex items-center h-[43px] rounded-[20px]"
      style="border: 1px solid #00ffdb"
    >
      <van-field v-model="form.pwd" placeholder="请输入" />
    </div> -->
    <div class="mt-[48px]">
      <van-button @click="submit" block round class="!bg-[#21e57b]">
        <span class="text-[18px] font-bold">{{$t('submit')}}</span>
      </van-button>
    </div>
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');

.content {
  overflow-y: scroll;
  height: calc(100vh);
  padding-bottom: 100px;
}
</style>
