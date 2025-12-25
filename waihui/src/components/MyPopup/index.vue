<script setup>
import { useI18n } from 'vue-i18n'
const { t } = useI18n()
const props = defineProps({
  showpop: {
    type: Boolean,
    default: false
  },
  title: {
    type: String,
    default: '提示'
  },
  content: {
    type: String,
    default: '你确定要退出吗？'
  },
  footerleft: {
    type: String,
    default: '取消'
  },
  footerright: {
    type: String,
    default: '确认'
  }
})
const emits = defineEmits(['update:showpop', 'update:confirm'])

// 取消
const cancel = () => {
  emits('update:showpop', false)
}
// 确认
const confirm = () => {
  emits('update:confirmpop')
}
</script>

<template>
  <van-popup @close="cancel" v-model:show="props.showpop" class="!bg-[#091117] !w-[80%] rounded-lg">
    <div class="pt-[15px] px-[23px] pb-[4px] text-[18px] text-center text-00ffdb">
      <slot name="title">
        {{ props.title }}
      </slot>
    </div>
    <div class="py-[19px] px-[24px] text-[15px] text-center">
      <slot name="content">
        {{ props.content }}
      </slot>
    </div>
    <div class="h-[48px] flex justify-around items-center">
      <slot name="footer">
        <div @click="cancel" class="text-[18px] text-[#828282]">{{ props.footerleft }}</div>
        <div @click="confirm" class="text-[18px] text-2DBD85">{{ props.footerright }}</div>
      </slot>
    </div>
  </van-popup>
</template>

<style lang="scss" scoped></style>
