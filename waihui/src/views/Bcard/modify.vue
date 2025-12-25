<script setup>
import { addBankCard, detailBankCard, editBankCard } from '@/api/user.js'
import TopBar from '@/components/TopBar/index.vue'
import { showSuccessToast } from 'vant'
import { onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()
const router = useRouter()
const route = useRoute()

// 参数
const form = ref({
  bank_name: '',
  bank_account: '',
  bank_card: '',
  opening_branch: '',
  bank_code: '',
  swift: '',
  phone: '',
})

// 提交
const onSubmit = async () => {
  if (!form.value.bank_name) return showToast(t('pleaseEnterBankName'))
  if (!form.value.bank_account) return showToast(t('pleaseEnterBankAccountName'))
  if (!form.value.bank_card) return showToast(t('pleaseEnterBankCard'))
  // if (!form.value.opening_branch) return showToast(t('pleaseEnterBranch'))
  // if (!form.value.bank_code) return showToast(t('pleaseEnterBankCode'))
  // if (!form.value.swift) return showToast(t('pleaseEnterSwiftCode'))
  if (!form.value.phone) return showToast(t('pleaseEnterContactNumber'))
  const res = form.value.id ? await editBankCard(form.value) : await addBankCard(form.value)
  if (res.code === 1) {
    showSuccessToast(res.msg)
  }
  router.back('')
}

// 回显
const getdetailBankCard = async () => {
  const res = await detailBankCard({ id: route.query.id })
  const { bank_name,bank_account,bank_card,opening_branch,bank_code,swift,phone,id}=res.data
  form.value={
    bank_name,bank_account,bank_card,opening_branch,bank_code,swift,phone,id
  }
}
onMounted(() => {
  if (route.query.id) {
    getdetailBankCard()
  }
})
</script>

<template>
  <TopBar></TopBar>
  <div class="px-[16px]">
    <div class="py-[26px] text-[26px] text-00ffdb font-bold">{{$t('bindBankCard')}}</div>
    <van-form @submit="onSubmit" class="form1 content">
      <div class="py-[15px] text-[15px]">{{$t('pleaseFillRequiredInfo')}}</div>
      <div class="mt-[15px] mb-[8px]">
        <span>{{$t('bankName')}}</span>
        <span class="text-ff4d00">*</span>
      </div>
      <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
        <img class="w-[31px]" src="@/assets/image/bname.png" alt="" />
        <van-field v-model="form.bank_name" :placeholder="$t('pleaseInput')" />
      </div>
      <div class="mt-[15px] mb-[8px]">
        <span>{{$t('bankAccountName')}}</span>
        <span class="text-ff4d00">*</span>
      </div>
      <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
        <img class="w-[31px]" src="@/assets/image/user.png" alt="" />
        <van-field v-model="form.bank_account" :placeholder="$t('pleaseInput')" />
      </div>
      <div class="mt-[15px] mb-[8px]">
        <span>{{$t('bankCardNumber')}}</span>
        <span class="text-ff4d00">*</span>
      </div>
      <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
        <img class="w-[31px]" src="@/assets/image/bcardnum.png" alt="" />
        <van-field v-model="form.bank_card" type="number" :placeholder="$t('pleaseInput')"> </van-field>
      </div>
      <!-- <div class="mt-[15px] mb-[8px]">
        <span>{{$t('branch')}}</span>
        <span class="text-ff4d00">*</span>
      </div>
      <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
        <img class="w-[31px]" src="@/assets/image/bcardnum.png" alt="" />
        <van-field v-model="form.opening_branch" :placeholder="$t('pleaseInput')"> </van-field>
      </div> -->
      <!-- <div class="mt-[15px] mb-[8px]">
        <span>{{$t('bankCode')}}</span>
        <span class="text-ff4d00">*</span>
      </div>
      <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
        <img class="w-[31px]" src="@/assets/image/bcardnum.png" alt="" />
        <van-field v-model="form.bank_code" :placeholder="$t('pleaseInput')"> </van-field>
      </div> -->
      <!-- <div class="mt-[15px] mb-[8px]">
        <span>{{$t('swiftCode')}}</span>
        <span class="text-ff4d00">*</span>
      </div>
      <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
        <img class="w-[31px]" src="@/assets/image/bcardnum.png" alt="" />
        <van-field v-model="form.swift" :placeholder="$t('pleaseInput')"> </van-field>
      </div> -->
      <div class="mt-[15px] mb-[8px]">
        <span>{{$t('contactNumber')}}</span>
        <span class="text-ff4d00">*</span>
      </div>
      <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
        <img class="w-[31px]" src="@/assets/image/bcardnum.png" alt="" />
        <van-field v-model="form.phone" :placeholder="$t('pleaseInput')"> </van-field>
      </div>
      <div class="mt-[45px] mb-[25px]">
        <van-button round block native-type="submit" class="!bg-00ffdb">
          <span class="text-[18px] font-bold">{{ form.id ? $t('edit') : $t('submit') }}</span>
        </van-button>
      </div>
    </van-form>
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');

.content {
  overflow-y: scroll;
  height: calc(100dvh - 150px);
}
</style>
