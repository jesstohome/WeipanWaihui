<script setup>
import { recharge } from '@/api/user.js'
import QRCode from 'qrcode'
import TopBar from '@/components/TopBar/index.vue'
import { uploadFile } from '@/api/common.js'
import { showSuccessToast, showToast } from 'vant'
import { saveAs } from 'file-saver'
import useClipboard from 'vue-clipboard3'
import { onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
const {  t } = useI18n()
const { toClipboard } = useClipboard()
const router = useRouter()
const route = useRoute()

const initData = ref()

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
onMounted(() => {
  if (route.query.item) {
    initData.value = JSON.parse(route.query.item)
    form.value.currency = initData.value.currency
    generateQRCode(initData.value.blockchain)
  }
})

// 表单
const form = ref({
  type: '1',
  price: null,
  image: '',
  currency: ''
})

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

// 图片读取
const fileList = ref([])
const afterRead = (file) => {
  file.status = 'uploading'
  file.message = t('uploading')
  const formData = new FormData()
  formData.append('file', file.file)
  uploadFile(formData)
    .then((res) => {
      form.value.image = res.data.url
    })
    .catch((err) => {
      file.status = 'failed'
      file.message = t('uploadFailed')
    })
    .finally(() => {
      file.status = 'done'
    })
}

// 提交
const submit = async () => {
  if (!form.value.price) return showToast(t('pleaseEnterAmount'))
  if (!form.value.image) return showToast(t('pleaseUploadProof'))
  const res = await recharge(form.value)
  if (res.code === 1) {
    showSuccessToast(res.msg)
    router.back()
  }
}
</script>

<template>
  <TopBar></TopBar>
  <div ref="root" class="px-[16px] content form1">
    <div class="py-[26px] text-[31px] text-00ffdb font-bold">{{$t('deposit')}} {{ initData?.currency }}</div>
    <div class="px-[16px] py-[26px] form rounded-[20px]">
      <div class="text-[20px] text-center text-00ffdb font-bold">{{ initData?.currency }}</div>
      <div
        class="mt-[10px] mx-auto !w-[229px] h-[229px] rounded-[20px] flex justify-center items-center bgi"
        style="border: 1px solid #00ffdb"
      >
        <img ref="qrcodeimg" class="w-[176px]" :src="qrCodeData" alt="" />
      </div>
      <div class="text-00ffdb text-center pt-[10px]">{{$t('rechargeAddress')}}</div>
      <div class="mb-[20px] text-center flex items-center justify-center">
        <span ref="cpcode">{{ initData?.blockchain }}</span>
        <img
          @click="copycpcode"
          class="w-[20px]"
          style="object-fit: cover"
          src="@/assets/image/copy.png"
          alt=""
        />
      </div>
      <button
        @click="downloadImage"
        class="w-full text-00ffdb text-[18px] font-bold rounded-[20px] text-center leading-[41px]"
        style="border: 1px solid #00ffdb"
      >
      {{$t('saveQRCode')}}
      </button>
      <div class="text-[16px] font-bold mt-[26px]">{{$t('balance')}}</div>
      <div
        class="mt-[10px] flex items-center h-[43px] rounded-[20px]"
        style="border: 1px solid #00ffdb"
      >
        <van-field v-model="form.price" type="number" :placeholder="$t('pleaseInput')" />
      </div>
      <div class="text-[16px] font-bold mt-[26px]">{{$t('uploadProof')}}</div>
      <div class="text-[13px] text-ff4d00">{{$t('afterRechargePleaseUploadScreenshot')}}</div>
      <div class="mt-[10px] mb-[20px] myuploader">
        <van-uploader
          v-model="fileList"
          multiple
          :max-count="1"
          :after-read="afterRead"
          :reupload="true"
        >
          <template #default>
            <div class="bg-[#0e393f] !h-[166px] flex flex-col items-center justify-center">
              <img class="w-[31px] mb-[10px]" src="@/assets/image/upload2.png" alt="" />
              <span class="text-[12px]">{{$t('chooseFile')}}</span>
            </div>
          </template>
        </van-uploader>
      </div>
      <div class="text-[13px] mb-[10px] text-ff4d00">{{$t('importantReminder')}}</div>
      <div class="flex mb-[10px]">
        <div class="mr-[10px] text-ff4d00">*</div>
        <div>{{$t('doNotDepositNonBTCAssets')}}</div>
      </div>
      <div class="flex">
        <div class="mr-[10px] text-ff4d00">*</div>
        <div>{{$t('fundsWillBeCreditedAfter3Confirmations')}}</div>
      </div>
      <div class="mt-[48px]">
        <van-button @click="submit" block round class="!bg-00ffdb">
          <span class="text-[18px] font-bold">{{$t('submit')}}</span>
        </van-button>
      </div>
    </div>
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');

.content {
  overflow-y: scroll;
  height: calc(100dvh);
  padding-bottom: 70px;
}
.form {
  border: 1px solid #009782;
  background-color: rgba(0, 0, 0, 0.3);
}
.bgi {
  background-image: url('@/assets/image/bgqrcode.png');
  background-size: 208px 208px;
  background-repeat: no-repeat;
  background-position: center;
  z-index: 999;
}

.myuploader {
  :deep(.van-uploader) {
    display: block;
  }
  :deep(.van-uploader__wrapper) {
    display: block;
  }
  :deep(.van-uploader__preview) {
    margin: 0;
  }
  :deep(.van-uploader__preview-image) {
    width: 100% !important;
    height: 166px;
  }
}
</style>
