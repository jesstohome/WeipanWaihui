<script setup>
import TopBar from '@/components/TopBar/index.vue'
import QRCode from 'qrcode'
import { saveAs } from 'file-saver'
import useClipboard from 'vue-clipboard3'
import useBasicData from '@/stores/modules/basicData'
import useUserStore from '@/stores/modules/user'
import { useI18n } from 'vue-i18n'
const { locale, t } = useI18n()
const basicData = useBasicData()
const userStore = useUserStore()
const { toClipboard } = useClipboard()

// 复制
const cpcode = ref(null)
const copycpcode = async () => {
  await toClipboard(cpcode.value.innerHTML)
  showSuccessToast(t('copySuccessful'))
}

// 保存二维码
const downloadImage = async () => {
  try {
    const response = await fetch(qrCodeData.value)
    const blob = await response.blob()
    saveAs(blob, 'downloaded-qrcode.jpg')
  } catch (error) {
    console.error(error)
  }
}

// 生成二维码
const qrCodeData = ref('')
const generateQRCode = (e) => {
  const options = {
    errorCorrectionLevel: 'H',
    type: 'image/png',
    quality: 0.92,
    margin: 2 // 自定义边距大小，单位为modules
  }
  QRCode.toDataURL(e, options)
    .then((url) => {
      qrCodeData.value = url
    })
    .catch((err) => {
      console.error(err)
    })
}
onMounted(async () => {
  await basicData.getPlatformInfo()
  generateQRCode(basicData.platformInfos?.h5_url)
})
</script>

<template>
  <TopBar></TopBar>
  <div class="text-center px-[16px] content">
    <img class="w-[104px] mx-auto" :src="basicData.platformInfos?.logo" alt="" />
    <div class="mt-[20px] py-[20px] px-[16px] form">
      <div class="text-00ffdb text-[27px] font-bold">{{ $t('referralQRCode') }}</div>
      <div
        class="mb-[15px] mx-auto w-[240px] h-[240px] rounded-[20px]"
        style="border: 1px solid #00ffdb"
      >
        <div class="mt-[20px] mx-auto !w-[176px] h-[176px] flex justify-center items-center bgi">
          <img class="w-[156px]" :src="qrCodeData" alt="" />
        </div>

        <div class="font-bold pt-[10px] flex items-center justify-center">
          <span class="mr-[5px] text-00ffdb">{{ $t('invitationCode') }}:</span>
          <span ref="cpcode" class="mr-[5px]">{{ userStore.userInfo?.code }}</span>
          <img
            @click="copycpcode"
            class="w-[20px]"
            style="object-fit: cover"
            src="@/assets/image/copy.png"
            alt=""
          />
        </div>
      </div>
      <button
        @click="downloadImage"
        class="mt-[20px] w-[240px] text-00ffdb text-[18px] font-bold rounded-[20px] text-center leading-[41px]"
        style="border: 1px solid #00ffdb"
      >
        {{ $t('saveQRCode') }}
      </button>
    </div>
  </div>
</template>

<style lang="scss" scoped>
.content {
  overflow-y: scroll;
  height: calc(100dvh);
  padding-bottom: 100px;
}
.form {
  border: 1px solid #104c52;
  border-radius: 20px 80px;
  background-color: rgba(0, 0, 0, 0.3);
}
.bgi {
  background-image: url('@/assets/image/bgqrcode.png');
  background-size: contain;
  background-repeat: no-repeat;
  background-position: center;
  z-index: 999;
}
</style>
