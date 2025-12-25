<script setup>
import { addWallet, currency, detailWallet,editWallet } from '@/api/user.js'
import TopBar from '@/components/TopBar/index.vue'
import { showSuccessToast } from 'vant'
import { onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
const {  t } = useI18n()
const router = useRouter()
const route = useRoute()

// 弹层
const showPicker = ref(false)
const columns = ref([])
const customFieldName = {
  text: 'currency',
  value: 'id'
}
const currencytext = ref()
const onConfirm = ({ selectedOptions }) => {
  form.value.currency_id = selectedOptions[0].id
  currencytext.value = selectedOptions[0].currency
  showPicker.value = false
}

// 参数
const form = ref({
  currency_id: '',
  blockchain: ''
})

// 提交
const onSubmit = async () => {
  if (!form.value.currency_id) return showToast(t('plz_choose_digitiy_type'))
  if (!form.value.blockchain) return showToast(t('plz_input_your_wallet_address'))
  const res = form.value.id ? await editWallet(form.value) : await addWallet(form.value)
  if (res.code === 1) {
    showSuccessToast(res.msg)
    router.back()
  }
}

// 货币类型
const getcurrency = async () => {
  const res = await currency()
  columns.value = res.data
}

// 回显
const getdetailWallet = async () => {
  const res = await detailWallet({ id: route.query.id })
  currencytext.value = columns.value.find((item) => item.id === res.data.currency_id)?.currency
  form.value.currency_id = res.data.currency_id
  form.value.blockchain = res.data.blockchain
  form.value.id = res.data.id
}
onMounted(async() => {
 await getcurrency()
  if (route.query.id) {
    getdetailWallet()
  }
})
</script>

<template>
  <TopBar></TopBar>
  <div class="px-[16px]">
    <div class="py-[26px] text-[26px] text-00ffdb font-bold">{{ $t('binding_wallet') }}</div>
    <div class="py-[15px] text-[15px]">{{$t('pleaseFillRequiredInfo')}}</div>
    <van-form @submit="onSubmit" class="form1">
      <div class="mt-[15px] mb-[8px]">
        <span>{{$t('plz_choose_digitiy_type')}}</span>
        <span class="text-ff4d00">*</span>
      </div>
      <div @click="showPicker = true" class="myInput !bg-00ffdb choosebcard">
        <img class="w-[31px]" src="@/assets/image/bcard-black.png" alt="" />
        <span class="text-[#000] px-[12px]">{{ currencytext ? currencytext : $t('plz_choose') }}</span>
      </div>
      <div class="mt-[15px] mb-[8px]">
        <span>{{ $t('plz_input_your_wallet_address') }}</span>
        <span class="text-ff4d00">*</span>
      </div>
      <div class="myInput">
        <img class="w-[31px]" src="@/assets/image/user.png" alt="" />
        <van-field v-model="form.blockchain" type="number" :placeholder="$t('pleaseInput')"> </van-field>
      </div>
      <div class="mt-[45px] mb-[25px]">
        <van-button round block native-type="submit" class="!bg-00ffdb">
          <span class="text-[18px] font-bold">{{ $t('submit') }}</span>
        </van-button>
      </div>
    </van-form>
  </div>
  <!-- 弹层 -->
  <van-popup v-model:show="showPicker" position="bottom" class="myPicker">
    <van-picker
      :columns-field-names="customFieldName"
      :columns="columns"
      @cancel="showPicker = false"
      @confirm="onConfirm"
    />
  </van-popup>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.content {
  overflow-y: scroll;
  height: calc(100dvh);
}

.choosebcard {
  :deep(.van-field__control) {
    color: #000 !important;
  }
}

.myPicker {
  :deep(.van-picker) {
    background: #091117 !important;
  }
  :deep(.van-picker__mask) {
    background-image: none;
  }
  :deep(.van-picker-column__item) {
    color: #fff !important;
  }
  :deep(.van-picker__toolbar) {
    border-bottom: 1px solid #065952;
  }
  :deep(.van-picker__confirm) {
    color: #009782;
  }
  :deep(.van-picker__frame) {
    background-color: #009782;
    opacity: 0.3;
    right: 0;
    left: 0;
  }
}
</style>
