<template>
  <div class="mt-[20px] px-[16px] pb-[100px]">
    <div class="pb-[10px] text-[18px] text-00ffdb font-bold">{{ $t('order_info') }}</div>
    <div v-if="props.tradeList">
      <div
        v-for="item in props.tradeList"
        :key="item"
        class="py-[12px] px-[16px] rounded-[10px] mb-[12px]"
        style="border: 1px solid #104c52"
      >
        <div class="flex items-center justify-between">
          <div>
            <span>{{ item.product?.name }}</span>
          </div>
          <div class="text-[12px]">{{ item.open_time_text }}</div>
        </div>
        <div class="h-[26px] pb-[5px] flex items-center justify-between">
          <div class="flex">
            <div class="flex">
              <div
                class="px-[3px] mr-[5px] text-00ffdb text-[12px] rounded-[2px]"
                style="border: 1px solid #00ffdb"
              >
                {{ $t('secondContract') }}
              </div>
              <div
                :class="item.type === '2' ? 'text-[#EA3943]' : 'text-00ffdb'"
                :style="
                  item.type === '2'
                    ? { border: '1px solid #EA3943' }
                    : { border: '1px solid #00ffdb' }
                "
                class="px-[3px] text-00ffdb text-[12px] rounded-[2px]"
              >
                {{ item.type === '1' ? $t('buyUp') : item.type === '2' ? $t('buyDown') : '' }}
              </div>
            </div>
          </div>
          <div
            v-if="item.status === '2'"
            :class="item.open_result === '2' ? 'text-[#EA3943]' : 'text-00ffdb'"
            class="text-00ffdb"
          >
            {{ item.open_result === '1' ? $t('benefit')+'：' : item.open_result === '2' ? $t('loss')+'：' : ''
            }}{{
              item.open_result === '1'
                ? item.compensate_amount
                : item.open_result === '2'
                  ? item.reward_amount
                  : ''
            }}
          </div>
        </div>
        <div class="pb-[5px] flex items-center justify-between">
          <span class="text-[12px]">{{$t('price')}}</span>
          <span class="text-[12px]">{{ item.open_price }}</span>
        </div>
        <div class="pb-[5px] flex items-center justify-between">
          <span class="text-[12px]">{{ $t('investment') }}</span>
          <span class="text-[12px]">{{ item.bet_amount }}</span>
        </div>
        <div class="pb-[5px] flex items-center justify-between">
          <span class="text-[12px]">{{$t('status') }}</span>
          <span class="text-00ffdb">{{
            item.status === '1' ? $t('inProgress') : item.status === '2' ? $t('settled') : ''
          }}</span>
        </div>
      </div>
    </div>
    <van-empty v-else :description="$t('noDataAvailable')">
      <template #image>
        <img alt="" src="@/assets/image/nodata.png" />
      </template>
    </van-empty>
  </div>
</template>

<script setup>
const props=defineProps({
  tradeList:{
    type:Array
  }
})
console.log(props.tradeList);
</script>

<style></style>
