<script setup>
import { emsSend, resetpwd } from '@/api/user.js'
import useUserStore from '@/stores/modules/user'
import { showSuccessToast, showToast } from 'vant'
import { useRouter } from 'vue-router'
import useBasicData from '@/stores/modules/basicData'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()
const basicData = useBasicData()
const router = useRouter()
const userStore = useUserStore()

const pwdShow = ref(false) // 展示密码
const repwdShow = ref(false) // 展示确认密码
const registerType = ref(null) // 注册类型
onMounted(async () => {
  await basicData.getPlatformInfo()
  registerType.value = await basicData.platformInfos.register_switch[0]
})

// 参数
const form = ref({
  email: '',
  captcha: '',
  newpassword: '',
  repassword: ''
})

// 提交
const onSubmit = async () => {
  if (!form.value.email) return showToast(t('pleaseInputEmail'))
  if (!form.value.captcha) return showToast(t('pleaseInputVerificationCode'))
  if (!form.value.newpassword) return showToast(t('pleaseInputPassword'))
  if (!form.value.repassword) return showToast(t('pleaseConfirmPassword'))
  if (form.value.newpassword !== form.value.repassword) return showToast(t('passwordsDoNotMatch'))
  const res = await resetpwd(form.value)
  if (res.code === 1) {
    showSuccessToast(res.msg)
  }
  await userStore.afterRePwd()
  router.push('/login')
}

// 验证码
const countdownTime = ref(5) // 倒计时时间 秒
const isCounting = ref(false) // 是否正在倒计时
const intervalId = ref(null) // setInterval的ID
// 计算按钮文本
const buttonText = computed(() =>
  isCounting.value ? `${countdownTime.value}s ${t('resend')}` : t('getOTPCode')
)
// 计算按钮是否禁用
const isButtonDisabled = computed(() => isCounting.value)
// 获取验证码 / 倒计时
const getCode = async () => {
  if (isCounting.value) return // 如果已经在倒计时，则不执行
  if (!form.value.email) return showToast(t('pleaseInputEmail'))
  const res = await emsSend({ account: form.value.email, event: 'resetpwd' })
  if (res.code === 1) {
    showSuccessToast(res.msg)
  }

  isCounting.value = true
  countdownTime.value = 5 // 重置倒计时时间
  intervalId.value = setInterval(() => {
    if (countdownTime.value > 1) {
      countdownTime.value--
    } else {
      clearInterval(intervalId.value)
      isCounting.value = false
    }
  }, 1000)
}
</script>

<template>
  <div class="px-[16px] pt-[44px]">
    <div class="w-full h-[104px]">
      <img class="w-[104px] rounded-[50px] mx-auto" :src="basicData.platformInfos.logo" alt="" />
    </div>
    <!-- 表单 -->
    <div class="mt-[45px] form1 content">
      <div class="text-[29px] font-bold">{{ $t('forgetThePassword') }}？</div>
      <div>{{ $t('resetYourLoginPassword') }}</div>
      <van-form @submit="onSubmit">
        <div class="mt-[20px] mb-[8px]">
          <span>{{ $t('emailAccount') }}</span>
          <span class="text-ff4d00">*</span>
        </div>
        <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
          <img class="w-[31px]" src="@/assets/image/email.png" alt="" />
          <van-field v-model="form.email" :placeholder="$t('pleaseInput')" />
        </div>
        <div class="mt-[20px] mb-[8px]">
          <span>{{ $t('emailVerificationCode') }}</span>
          <span class="text-ff4d00">*</span>
        </div>
        <div class="flex w-full yzm">
          <div
            class="mr-[5px] flex-1 h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center"
          >
            <img class="w-[31px]" src="@/assets/image/emailcode.png" alt="" />
            <van-field v-model="form.captcha" :placeholder="$t('pleaseInput')" type="number" />
          </div>
          <van-button
            @click="getCode"
            :disabled="isButtonDisabled"
            round
            block
            class="!bg-00ffdb w-[40%]"
            >{{ buttonText }}</van-button
          >
        </div>
        <div class="mt-[20px] mb-[8px]">
          <span>{{ $t('createNewPassword') }}</span>
          <span class="text-ff4d00">*</span>
        </div>
        <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
          <img class="w-[31px]" src="@/assets/image/newpwd.png" alt="" />
          <van-field
            v-model="form.newpassword"
            :placeholder="$t('pleaseInput')"
            :type="pwdShow ? 'password' : 'number'"
          >
            <template #right-icon>
              <div @click="pwdShow = !pwdShow">
                <img v-if="pwdShow" class="w-[20px]" src="@/assets/image/hide.png" alt="" />
                <img v-else class="w-[20px]" src="@/assets/image/show.png" alt="" />
              </div>
            </template>
          </van-field>
        </div>
        <div class="mt-[20px] mb-[8px]">
          <span>{{ $t('confirmPassword') }}</span>
          <span class="text-ff4d00">*</span>
        </div>
        <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
          <img class="w-[31px]" src="@/assets/image/repwd.png" alt="" />
          <van-field
            v-model="form.repassword"
            :placeholder="$t('pleaseInput')"
            :type="repwdShow ? 'password' : 'number'"
          >
            <template #right-icon>
              <div @click="repwdShow = !repwdShow">
                <img v-if="repwdShow" class="w-[20px]" src="@/assets/image/hide.png" alt="" />
                <img v-else class="w-[20px]" src="@/assets/image/show.png" alt="" />
              </div>
            </template>
          </van-field>
        </div>
        <div class="mt-[45px] mb-[25px]">
          <van-button round block native-type="submit" class="!bg-00ffdb">
            <span class="text-[18px] font-bold">{{ $t('reset') }}</span>
          </van-button>
        </div>
      </van-form>
      <div class="text-center">
        <span>{{ $t('recallAccount') }}</span>
        <span @click="router.push('/login')" class="text-00ffdb underline">{{
          $t('route.login')
        }}</span>
      </div>
    </div>
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.content {
  overflow-y: scroll;
  height: calc(100vh);
  padding-bottom: 210px;
}
.yzm {
  :deep(.van-button--block) {
    width: auto;
  }
  :deep(.van-button--normal) {
    padding: 0 10px;
  }
}
</style>
