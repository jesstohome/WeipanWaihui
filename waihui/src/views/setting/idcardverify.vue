<script setup>
import { verified, postverified } from '@/api/user.js'
import { uploadFile, realAuthentication } from '@/api/common.js'
import idcardf from '@/assets/image/idcardf.png'
import idcardb from '@/assets/image/idcardb.png'
import toast from '@/utils/toast.js'
import { onMounted } from 'vue'
import { useI18n } from 'vue-i18n'
const {  t } = useI18n()
const router = useRouter()

// 弹层
const showPicker = ref(false)
const columns = ref([
  { text: t('identity_card'), value: '1' },
  { text: t('passport'), value: '2' },
  { text: t('driving_license'), value: '3' },
  { text: 'SSN', value: '4' }
])
const type = ref(columns.value[0].text)
const onConfirm = ({ selectedOptions }) => {
  type.value = selectedOptions[0].text
  form.value.type = selectedOptions[0].value
  showPicker.value = false
}

// 表单
const form = ref({
  type: columns.value[0].value,
  truename: '',
  idcard: null,
  front_card_image: '',
  back_card_image: ''
})

const uploadShow = ref(false)
const uploaderRef = ref(null)
const fileList = ref([])
const fileType = ref('f')
const _idcardf = ref('')
const _idcardb = ref('')
// 选择文件
const handlerChooseFile = (type) => {
  fileType.value = type
  uploaderRef.value.chooseFile()
}

// 读取文件
const afterRead = async (file) => {
  toast.loading()
  const formData = new FormData()
  formData.append('file', file.file)
  uploadFile(formData)
    .then((res) => {
      console.log(res.data)
      if (fileType.value === 'f') {
        form.value.front_card_image = res.data.url
        _idcardf.value = res.data.fullurl
      } else {
        form.value.back_card_image = res.data.url
        _idcardb.value = res.data.fullurl
      }
    })
    .catch((err) => {})
    .finally(() => {
      toast.close()
    })
}
// 移除图片
const removeImg = (type) => {
  if (type === 'f') {
    form.value.front_card_image = ''
    _idcardf.value = ''
  } else {
    form.value.back_card_image = ''
    _idcardb.value = ''
  }
}

// 提交表单
const handlerSubmit = () => {
  if (!form.value.truename || !form.value.idcard) {
    toast.show({ msg: t('plz_input_complete_info') })
    return
  }
  if (!form.value.front_card_image || !form.value.back_card_image) {
    toast.show({ msg: t('plz_upload_identity_info') })
    return
  }
  toast.loading()
  postverified(form.value)
    .then((res) => {
      if (res.code === 1) {
        toast.success({ msg: res.msg })
        router.back()
      } else {
        toast.show({ msg: res.msg })
      }
    })
    .catch((err) => console.log(err))
}

// 审核状态
const auditStatus = ref('')
const getverified = async () => {
  const res = await verified()
  if (res.data) {
    auditStatus.value = res.data.status
    form.value = {
      type: res.data.type,
      truename: res.data.truename,
      idcard: res.data.idcard,
      front_card_image: res.data.front_card_image,
      back_card_image: res.data.back_card_image,
      id: res.data.id,
      status: 0,
    }
    _idcardf.value = res.data.front_card_image
    _idcardb.value = res.data.back_card_image
    type.value = columns.value.find((item) => item.value === res.data.status)?.text
  }
}

onMounted(async () => {
  getverified()
})
</script>

<template>
  <div v-if="auditStatus === '0'" class="text-center px-[16px] flex h-full items-center">
    <div class="w-full border2 px-[16px] py-[100px]">
      <img class="w-[100px] mx-auto" src="@/assets/image/auditing.svg" alt="" />
      <div class="pt-[40px] text-[32px] text-00ffdb font-bold">{{ $t('auditing') }}</div>
      <div class="pt-[20px] pb-[40px]">
        {{ $t('audit_info') }}
      </div>
      <van-button @click="router.back()" round block class="!bg-00ffdb">
        <span class="text-[18px] font-bold">{{ $t('back') }}</span>
      </van-button>
    </div>
  </div>
  <div v-else-if="auditStatus === '1'" class="text-center px-[16px] flex h-full items-center">
    <div class="w-full border2 px-[16px] py-[100px]">
      <img class="w-[100px] mx-auto" src="@/assets/image/auditSuccess.svg" alt="" />
      <div class="py-[40px] text-[32px] text-00ffdb font-bold">{{$t('audit_success')}}</div>
      <van-button @click="router.back()" round block class="!bg-00ffdb">
        <span class="text-[18px] font-bold">{{ $t('back') }}</span>
      </van-button>
    </div>
  </div>
  <div v-else>
    <TopBar></TopBar>
    <div class="px-[16px] pt-[10px] content">
      <div class="text-[20px] text-00ffdb font-bold">KYC {{$t('idcardverify')}}</div>
      <div class="text-[16px] py-[10px]">{{ $t('pleaseFillRequiredInfo') }}</div>
      <div
        @click="showPicker = true"
        class="myInput form1 mb-[15px] !h-[39px] !pl-[12px] !bg-00ffdb choosebcard"
      >
        <div class="w-[25%] text-[#000]">{{ $t('authentication_type') }}</div>
        <div class="flex-1">
          <span class="text-[#000]">{{ type ? type : $t('plz_choose') }}</span>
        </div>
      </div>
      <div class="flex items-center h-[39px] px-[12px] mb-[15px] form1 border1">
        <div class="w-[25%]">{{$t('name')}}</div>
        <div class="flex-1">
          <van-field v-model="form.truename" :placeholder="$t('pleaseInput')" />
        </div>
      </div>
      <div class="flex items-center h-[39px] px-[12px] mb-[15px] form1 border1">
        <div class="w-[25%]">{{$t('identity_no')}}</div>
        <div class="flex-1">
          <van-field v-model="form.idcard" :placeholder="$t('pleaseInput')" />
        </div>
      </div>
      <div class="text-[16px] font-bold pt-[20px] pb-[10px]">{{$t('upload_your_identity_card')}}</div>
      <div class="flex justify-center">
        <div class="w-[50%] mr-[10px] flex flex-col items-center">
          <div class="text-00ffdb pb-[10px]">{{$t('identity_front')}}</div>
          <van-badge v-if="_idcardf">
            <van-image :src="_idcardf" height="128px" @click="handlerChooseFile('f')" />
            <template #content>
              <van-icon name="cross" @click="removeImg('f')" />
            </template>
          </van-badge>
          <van-image
            v-else
            :src="idcardf"
            width="100%"
            height="128px"
            @click="handlerChooseFile('f')"
          />
        </div>
        <div class="w-[50%] flex flex-col items-center">
          <div class="text-00ffdb pb-[10px]">{{$t('identity_back')}}</div>
          <van-badge v-if="_idcardb">
            <van-image :src="_idcardb" height="128px" @click="handlerChooseFile('b')" />
            <template #content>
              <van-icon name="cross" @click="removeImg('b')" />
            </template>
          </van-badge>
          <van-image
            v-else
            :src="idcardb"
            width="100%"
            height="128px"
            @click="handlerChooseFile('b')"
          />
        </div>
      </div>
      <div class="pt-[35px]">
        <div class="text-[16px] font-bold pb-[5px]">{{$t('authentication_upload_tip1')}}</div>
        <li>{{$t('authentication_upload_tip1')}}</li>
        <li>{{$t('authentication_upload_tip1')}}</li>
        <li>{{$t('authentication_upload_tip1')}}</li>
        <li>{{$t('authentication_upload_tip1')}}</li>
      </div>
      <div class="mt-[30px]">
        <van-button block color="#00ffdb" class="!h-[41px] !rounded-[20px]" @click="handlerSubmit">
          <span class="text-[#000] text-[18px] font-semibold">
            {{ auditStatus === '-1' ? $t('edit') : $t('submit') }}
          </span>
        </van-button>
      </div>
      <!-- 隐藏图片选择器 -->
      <van-uploader
        v-show="uploadShow"
        ref="uploaderRef"
        v-model="fileList"
        :after-read="afterRead"
      />
    </div>
    <van-popup v-model:show="showPicker" position="bottom" class="myPicker">
      <van-picker :columns="columns" @cancel="showPicker = false" @confirm="onConfirm" />
    </van-popup>
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
.content {
  overflow-y: scroll;
  height: calc(100dvh);
  padding-bottom: 100px;
}
// 边框
.border1 {
  border: 1px solid #00ffdb;
  border-radius: 20px;
}
// 边框
.border2 {
  border: 1px solid #104c52;
  border-radius: 20px 80px;
}

.choosebcard {
  :deep(.van-field__control) {
    color: #000 !important;
  }
}
</style>
