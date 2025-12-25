<script setup>
import { changelanguage, languageList } from '@/api/user.js'
import { showSuccessToast } from 'vant'
import { showToast } from 'vant'
import { useRouter } from 'vue-router'
import useUserStore from '@/stores/modules/user'
import useBasicData from '@/stores/modules/basicData'
import LangAction from '@/components/LangAction/index.vue'
import { useI18n } from 'vue-i18n'
const { locale, t } = useI18n()
const show = ref(false)
const basicData = useBasicData()
const userStore = useUserStore()
const router = useRouter()
const lanImg=computed(()=>{
  return import.meta.env.VITE_APP_BASE_API+userStore.lanIcon
})
// 展示密码
const pwdShow = ref(true)
const registerType = ref(null) // 注册类型
onMounted(async () => {
  // defautlanguage()
  await basicData.getPlatformInfo()
  registerType.value = await basicData.platformInfos.register_switch[0]
})

// 参数
const form = ref({
  account: '',
  password: ''
})

// 提交
const onSubmit = async () => {
  if (!form.value.account) return showToast(t('pleaseInputUsername'))
  if (!form.value.password) return showToast(t('pleaseInputPassword'))
  await userStore.login(form.value)
  router.push('/home')
}

</script>

<template>
  <van-sticky>
    <LangAction v-model:showAction="show"></LangAction>
  </van-sticky>
  <div class="overflow-y-auto h-dvh  px-[16px] pt-[20px] myActionSheet">
    <div class="flex justify-end">
      <div class="w-[31px] h-[31px]" style="border: 1px solid #00ffdb; border-radius: 15px">
        <van-image  @click="show = true" round width="31px" height="31px" :src="lanImg" />
      </div>
    </div>
    <!-- 表单 -->
    <div class="w-full h-[104px] mb-[45px]">
      <img class="w-[104px] rounded-[50px] mx-auto" :src="basicData.platformInfos.logo" alt="" />
    </div>
    <div class="content">
      <div class="px-[15px] py-[26px] form1 form">
        <div class="text-[29px] font-bold">{{ $t('welcomeBack') }}</div>
        <div>{{ $t('logBackIntoYourAccount') }}</div>
        <van-form @submit="onSubmit">
          <div class="mt-[30px] mb-[8px]">
            <span>{{ $t('userIDorEmail') }}</span>
            <span class="text-ff4d00">*</span>
          </div>
          <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
            <img class="w-[31px]" src="@/assets/image/user.png" alt="" />
            <van-field v-model="form.account" :placeholder="$t('pleaseInput')" />
          </div>
          <div class="pt-[10px] text-right text-00ffdb underline">
            {{ $t('forgotYourUserID') }}?
          </div>
          <div class="mt-[30px] mb-[8px]">
            <span>{{ $t('password') }}</span>
            <span class="text-ff4d00">*</span>
          </div>
          <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
            <img class="w-[31px]" src="@/assets/image/pwd.png" alt="" />
            <van-field
              v-model="form.password"
              :placeholder="$t('pleaseInput')"
              :type="pwdShow ? 'password' : 'text'"
            >
              <template #right-icon>
                <div @click="pwdShow = !pwdShow">
                  <img v-if="pwdShow" class="w-[20px]" src="@/assets/image/hide.png" alt="" />
                  <img v-else class="w-[20px]" src="@/assets/image/show.png" alt="" />
                </div>
              </template>
            </van-field>
          </div>
          <div @click="router.push('/resetpwd')" class="pt-[10px] text-right text-00ffdb underline">
            {{ $t('forgetThePassword') }}?
          </div>
          <div class="mt-[45px] mb-[25px]">
            <van-button round block native-type="submit" class="!bg-00ffdb">
              <span class="text-[18px] font-bold">{{ $t('route.login') }}</span>
            </van-button>
          </div>
        </van-form>
        <div class="text-center">
          <span>{{ $t('newUser') }}？</span>
          <span @click="router.push('/register')" class="text-00ffdb underline">{{
            $t('registerHere')
          }}</span>
        </div>
      </div>
    </div>
    <!-- <van-action-sheet v-model:show="show" :actions="actions" @select="onSelect" class="!bg-black" /> -->
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.content {
  overflow-y: hidden;
  height: calc(100vh);
  padding-bottom: 210px;
}
.form {
  border: 1px solid #104c52;
  border-radius: 20px 80px;
}
</style>
