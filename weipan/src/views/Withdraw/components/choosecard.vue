<script setup>
import { getmyBankCard, delBankCard, myWallet,delWallet } from '@/api/user.js'
import { showSuccessToast } from 'vant'
import { onMounted } from 'vue'
const router = useRouter()
const props = defineProps({
  showBottom: {
    type: Boolean,
    default: true
  },
  type: {
    type: String
  }
})
const emits = defineEmits(['update:showBottom', 'update:chooseItem', 'update:itemInfo'])

// 关闭
const close = () => {
  emits('update:showBottom', false)
}

const chooseItem = ref(1)
const itemInfo = ref({})

// 参数
const queryParams = ref({
  page: 1,
  limit: 10
})
const list = ref([])
const loading = ref(false)
const finished = ref(false)
const refreshing = ref(false)
// 请求
const toGetListData = async () => {
  const res =
    props.type === '1' ? await myWallet(queryParams.value) : await getmyBankCard(queryParams.value)
  list.value.push(...res.data.list)
  queryParams.value.page++
  if (res.data.list.length === 0 || list.value.length >= res.data.count) {
    finished.value = true
  }
  if (list.value.length) {
    chooseId.value = list.value[0].id
    chooseItem.value = list.value[0].bank_card
    emits('update:chooseItem', list.value[0].bank_card)
    emits('update:itemInfo', list.value[0])
  }
}
// 加载
const onLoad = async () => {
  console.log('refreshing')
  if (refreshing.value) {
    queryParams.value.page = 1
    list.value = []
    refreshing.value = false
  }
  await toGetListData()
  loading.value = false
}
// 刷新
const onRefresh = () => {
  finished.value = false
  loading.value = true
  onLoad()
}

//
const chooseId = ref()
const handlechooseItem = (item) => {
  chooseId.value = item.id
  chooseItem.value = props.type === '1' ? item.blockchain : item.bank_card
  itemInfo.value = item
}
// 确定
const confirm = () => {
  emits('update:chooseItem', chooseItem.value)
  emits('update:itemInfo', itemInfo.value)
  close()
}

// 添加
const add = async (e) => {
  if (props.type === '1') {
    router.push('/virtual/modify')
  } else {
    router.push('/bcard/modify')
  }
}
// 删除
const deleteItem = async (e) => {
  let res
  if (props.type === '1') {
    res = await delWallet({ id: e })
  } else {
    res = await delBankCard({ id: e })
  }
  if (res.code === 1) {
    showSuccessToast(res.msg)
  }
  refreshing.value = true
  await onRefresh()
}

onMounted(() => {
  refreshing.value = true
  onRefresh()
})
</script>

<template>
  <!-- 弹框 -->
  <van-popup
    v-model:show="props.showBottom"
    round
    closeable
    close-icon="close"
    @close="close"
    position="bottom"
    class="myBottomPopup"
  >
    <div
      class="mt-[50px] px-[10px] pb-[16px] flex items-center justify-between"
      style="border-bottom: 1px solid #009782"
    >
      <div class="text-[17px] font-bold">{{ props.type === '1' ? 'Chọn ví' : 'Chọn thẻ ngân hàng' }}</div>
      <div @click="add" class="flex items-center">
        <img class="w-[20px]" src="@/assets/image/add.png" alt="" />
        <span class="text-00ffdb text-[15px] font-bold ml-[5px]">{{
          props.type === '1' ? 'Thêm vào' : 'Thêm thẻ ngân hàng'
        }}</span>
      </div>
    </div>
    <!-- 列表 -->
    <div class="h-[474px] p-[10px]" style="overflow-y: scroll">
      <van-pull-refresh v-model="refreshing" @refresh="onRefresh" loosing-text="làm cho khỏe lại">
        <van-list
          v-model:loading="loading"
          :finished="finished"
          :finished-text="list.length ? 'không còn nữa' : ''"
          @load="onLoad"
        >
          <div v-if="list.length">
            <div
              @click="handlechooseItem(item)"
              v-for="item in list"
              :key="item.id"
              :class="chooseId === item.id ? 'bg-00ffdb' : 'bg-[#777]'"
              class="h-[153px] px-[20px] pb-[20px] mb-[10px] rounded-[10px] text-[#000]"
            >
              <div class="flex justify-end pt-[10px]">
                <van-icon
                  @click.stop="deleteItem(item.id)"
                  name="delete-o"
                  size="20"
                  :color="chooseId === item.id ? '#fff' : '#00ffdb'"
                />
              </div>
              <div class="pb-[20px] text-[16px] font-semibold">
                {{ props.type === '1' ? item.currency : item.bank_name }}
              </div>
              <div class="pt-[5px] h-[29px] text-[16px] font-semibold">
                <span v-if="props.type === '2'">{{ item.bank_account }}</span>
              </div>
              <div class="pt-[5px] text-[16px] font-semibold">
                {{ props.type === '1' ? item.blockchain : item.bank_card }}
              </div>
            </div>
          </div>
          <van-empty v-else description="~Không có dữ liệu~" class="!pt-[100px]">
            <template #image>
              <img src="@/assets/image/nodata.png" alt="" />
            </template>
          </van-empty>
        </van-list>
      </van-pull-refresh>
    </div>
    <div class="my-[16px] mx-[10px]">
      <van-button @click="confirm" block round class="!bg-[#21e57b]">
        <span class="text-[18px] font-bold">Chắc chắn</span>
      </van-button>
    </div>
  </van-popup>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');

.myBottomPopup {
  background-color: rgba(9, 17, 23, 0.9);
  border: 1px solid #009782;
  padding: 0 15px;
}
</style>
