<script setup>
import TopBar from '@/components/TopBar/index.vue'
import { setpaypwd, changepaypwd } from '@/api/user.js'
import { showSuccessToast, showToast } from 'vant'
import { useRouter } from 'vue-router'
import useUserStore from '@/stores/modules/user'
import { useI18n } from 'vue-i18n'
const {  t } = useI18n()
const userStore = useUserStore()
const router = useRouter()

const curpwdShow = ref(true) // 展示当前密码
const pwdShow = ref(true) // 展示密码
const repwdShow = ref(true) // 展示确认密码
// 参数
const form = ref({
  pay_password: '',
  repassword: '',
  old_pay_password: ''
})

// 提交
const onSubmit = async () => {
  if (userStore.userInfo.have_pay === 1) {
    if (!form.value.old_pay_password) return showToast(t('plz_input_current_pay_password'))
  }
  if (!form.value.pay_password) return showToast(t('plz_input_new_pwd'))
  if (!form.value.repassword) return showToast(t('plz_confirm_new_pwd'))
  if (form.value.pay_password !== form.value.repassword) return showToast(t('two_pwds_not_same'))
  const res =
    userStore.userInfo.have_pay === 1 ? await changepaypwd(form.value) : await setpaypwd(form.value)
  if (res.code === 1) {
    showSuccessToast(res.msg)
  }
  router.back('')
}
</script>

<template>
  <TopBar></TopBar>
  <!-- 表单 -->
  <div class="form1 px-[16px]">
    <div class="py-[26px] text-[21px] text-00ffdb font-bold">{{$t('paypwd')}}</div>
    <div class="py-[16px] text-[15px] font-bold">{{ $t('pleaseFillRequiredInfo') }}</div>
    <van-form @submit="onSubmit">
      <div
        v-if="userStore.userInfo.have_pay === 1"
        class="mb-[36px] h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center"
      >
        <img class="w-[31px]" src="@/assets/image/paypwd.png" alt="" />
        <van-field
          v-model="form.old_pay_password"
          :placeholder="$t('plz_input_current_pay_password')"
          :type="curpwdShow ? 'password' : 'number'"
        >
          <template #right-icon>
            <div @click="curpwdShow = !curpwdShow">
              <img v-if="curpwdShow" class="w-[20px]" src="@/assets/image/hide.png" alt="" />
              <img v-else class="w-[20px]" src="@/assets/image/show.png" alt="" />
            </div>
          </template>
        </van-field>
      </div>
      <div
        class="mb-[36px] h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center"
      >
        <img class="w-[31px]" src="@/assets/image/paypwd.png" alt="" />
        <van-field
          v-model="form.pay_password"
          :placeholder="$t('plz_input_new_current_pay_password')"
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
      <div
        class="mb-[36px] h-[41px] pl-[5px] rounded-[20px] border border-00ffdb flex items-center"
      >
        <img class="w-[31px]" src="@/assets/image/repaypwd.png" alt="" />
        <van-field
          v-model="form.repassword"
          :placeholder="$t('plz_confirm_new_current_pay_password')"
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
          <span class="text-[18px] font-bold">{{$t('submit')}}</span>
        </van-button>
      </div>
    </van-form>
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.yzm {
  :deep(.van-button--block) {
    width: auto;
  }
}
</style>
