<script setup>
import { changelanguage, languageList } from '@/api/user.js'
import { showSuccessToast, showFailToast } from 'vant'
import { useI18n } from 'vue-i18n'
import useUserStore from '@/stores/modules/user'
const userStore = useUserStore()
//多语言
const { locale, t } = useI18n()
const props = defineProps({
  showAction: {
    type: Boolean,
    default: false
  }
})
const emits = defineEmits(['update:showAction'])
// 切换语言
// 展示选项卡
// 选项卡内容
const actions = ref([])
const langList = ref([])
//请求参数
const lang1 = ref({
  lang: localStorage.getItem('lang') || 'zh-cn'
})
// 获取语言列表
const defautlanguage = () => {
  languageList({ page: 1, limit: 10 }).then((res) => {
    langList.value = res.data.list
    // userStore.defaultLang = langList.value.find((i) => {
    //   if (i.is_default === 1) {
    //     return i.file_name
    //   }
    // })
    actions.value = langList.value.map((item) => ({
      name: item.language_name,
      file_name: item.file_name,
      icon:item.icon
    }))
    // 存入一个数据判断是否执行过此功能,如未执行,就获取默认语言,如果获取过,页面更新就不再执行存入默认语言
  })
}
// 选中语言
const langShow = ref(localStorage.getItem('langShow'))
const onSelect = (item) => {
  emits('update:showAction', false)
  lang1.value.lang = item.file_name
  locale.value = item.file_name
  localStorage.setItem('lang', item.file_name)
  localStorage.setItem('langShow', item.name)
  localStorage.setItem('langIcon', item.icon)
  langShow.value = localStorage.getItem('langShow')
  changelanguage(lang1.value).then((res) => {
    if (res.code === 1) {
      showSuccessToast(res.msg)
    } else {
      showFailToast(res.msg)
    }
    location.reload()
  })
}
defautlanguage()
changelanguage(lang1.value)
</script>

<template>
  <div class="myActionSheet">
    <van-action-sheet
      @close="emits('update:showAction', false)"
      :show="showAction"
      :actions="actions"
      @select="onSelect"
    />
  </div>
</template>

<style lang="scss" scoped>
@import url('@/assets/style/main.scss');
</style>
