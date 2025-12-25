<script setup>
import { emsSend, register } from '@/api/user.js'
import { showSuccessToast, showToast } from 'vant'
import { useRouter } from 'vue-router'
import { onMounted } from 'vue'
import useBasicData from '@/stores/modules/basicData'
import { useI18n } from 'vue-i18n'
const { t } = useI18n()
const basicData = useBasicData()
const router = useRouter()

const pwdShow = ref(true) // 展示密码
const repwdShow = ref(true) // 展示确认密码
onMounted(async () => {
  await basicData.getPlatformInfo()
  form.value.type = await basicData.platformInfos.register_switch[0]
})

// 参数
const form = ref({
  type: '',
  account: '',
  email: '',
  mobile: '',
  captcha: '',
  password: '',
  repassword: '',
  code: ''
})

// 提交
const onSubmit = async () => {
  if (form.value.type === 'email') {
    if (!form.value.email) return showToast(t('pleaseInputEmail'))
    //if (!form.value.captcha) return showToast(t('pleaseInputVerificationCode'))
  } else if (form.value.type === 'account') {
    if (!form.value.account) return showToast(t('pleaseInputAccount'))
  } else if (form.value.type === 'mobile') {
    if (!form.value.mobile) return showToast(t('pleaseInputMobileNumber'))
  }
  if (!form.value.password) return showToast(t('pleaseInputPassword'))
  if (!form.value.repassword) return showToast(t('pleaseConfirmPassword'))
  if (form.value.password !== form.value.repassword) return showToast(t('passwordsDoNotMatch'))
  if (!form.value.code) return showToast(t('pleaseInput') + t('invitationCode'))
  const res = await register(form.value)
  if (res.code === 1) {
    showSuccessToast(res.msg)
  }
  // router.push('/login')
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
  const res = await emsSend({ account: form.value.email, event: 'register' })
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
      <img class="w-[104px] rounded-[50px] mx-auto" :src="basicData.platformInfos?.logo" alt="" />
    </div>
    <!-- 表单 -->
    <div class="mt-[45px] form1 content">
      <div class="text-[29px] font-bold">{{$t('registrationMethod')}}</div>
      <div class="flex flex-wrap mb-[10px]">
        <span
          @click="form.type = item"
          :class="form.type === item ? 'text-00ffdb' : '#fff'"
          class="mr-[10px] text-[16px]"
          v-for="item in basicData.platformInfos?.register_switch"
          :key="item"
        >
          {{
            item === 'email'
              ? $t('email')
              : item === 'mobile'
                ? $t('mobile')
                : item === 'account'
                  ? $t('account')
                  : ''
          }}
        </span>
      </div>
      <van-form @submit="onSubmit">
        <div v-if="form.type === 'email'">
          <div class="pt-[10px] mb-[8px]">
            <span>{{$t('emailAccount')}}</span>
            <span class="text-ff4d00">*</span>
          </div>
          <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
            <img class="w-[31px]" src="@/assets/image/email.png" alt="" />
            <van-field v-model="form.email" :placeholder="$t('pleaseInput')" />
          </div>
          <!-- <div class="mt-[10px] mb-[8px]">
            <span>{{$t('emailVerificationCode')}}</span>
            <span class="text-ff4d00">*</span>
          </div> -->
          <!-- <div class="flex w-full yzm">
            <div
              class="mr-[5px] h-[41px] flex-1 pl-[5px] rounded-[20px] border border-00ffdb flex items-center"
            >
              <img class="w-[31px]" src="@/assets/image/emailcode.png" alt="" />
              <van-field v-model="form.captcha" type="number" :placeholder="$t('pleaseInput')" />
            </div>
            <van-button
              @click="getCode"
              :disabled="isButtonDisabled"
              round
              block
              class="!bg-00ffdb !w-[40%]"
              >{{ buttonText }}</van-button
            >
          </div> -->
        </div>
        <div v-if="form.type === 'mobile'">
          <div class="pt-[10px] mb-[8px]">
            <span>{{$t('mobile')}}</span>
            <span class="text-ff4d00">*</span>
          </div>
          <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
            <img class="w-[31px]" src="@/assets/image/user.png" alt="" />
            <van-field v-model="form.mobile" :placeholder="$t('pleaseInput')" />
          </div>
        </div>
        <div v-if="form.type === 'account'">
          <div class="pt-[10px] mb-[8px]">
            <span>{{$t('account')}}</span>
            <span class="text-ff4d00">*</span>
          </div>
          <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
            <img class="w-[31px]" src="@/assets/image/user.png" alt="" />
            <van-field v-model="form.account" :placeholder="$t('pleaseInput')" />
          </div>
        </div>
        <div class="mt-[10px] mb-[8px]">
          <span>{{$t('createNewPassword')}}</span>
          <span class="text-ff4d00">*</span>
        </div>
        <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
          <img class="w-[31px]" src="@/assets/image/newpwd.png" alt="" />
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
        <div class="mt-[10px] mb-[8px]">
          <span>{{$t('confirmPassword')}}</span>
          <span class="text-ff4d00">*</span>
        </div>
        <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
          <img class="w-[31px]" src="@/assets/image/repwd.png" alt="" />
          <van-field
            v-model="form.repassword"
            :placeholder="$t('pleaseInput')"
            :type="repwdShow ? 'password' : 'text'"
          >
            <template #right-icon>
              <div @click="repwdShow = !repwdShow">
                <img v-if="repwdShow" class="w-[20px]" src="@/assets/image/hide.png" alt="" />
                <img v-else class="w-[20px]" src="@/assets/image/show.png" alt="" />
              </div>
            </template>
          </van-field>
        </div>
        <div class="mt-[10px] mb-[8px]">
          <span>{{$t('invitationCode')}}</span>
		  <span class="text-ff4d00">*</span>
        </div>
        <div class="h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center">
          <img class="w-[31px]" src="@/assets/image/share.png" alt="" />
          <van-field v-model="form.code" type="number" :placeholder="$t('pleaseInput')" />
        </div>
        <div class="mt-[45px] mb-[25px]">
          <van-button round block native-type="submit" class="!bg-00ffdb">
            <span class="text-[18px] font-bold">{{$t('register')}}</span>
          </van-button>
        </div>
      </van-form>
      <div class="text-center">
        <span>{{$t('alreadyHaveOnlineAccount')}}？</span>
        <span @click="router.push('/login')" class="text-00ffdb underline">{{$t('route.login')}}</span>
      </div>
    </div>
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.content {
  overflow-y: scroll;
  height: calc(100vh);
  padding-bottom: 200px;
}
.yzm {
  :deep(.van-button--block) {
    width: auto;
  }
}
</style>
