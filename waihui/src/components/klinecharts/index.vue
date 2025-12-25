<template>
  <div class="w-full" ref="chartContainer">
    <div ref="canvas" id="kline-chart" />
  </div>
</template>
<script setup>
// import KLineDeploy from "@/components/KLineDeploy.vue";
import { useChart } from '@/hooks/useKline.js'
import { transformedDataArray } from './data.js'
// const props = defineProps({
//   transformedDataArray: {
//     type: Array
//   }
// })

useChart()

// 调整图表大小 自适应
const chartContainer = ref(null)
const canvas = ref(null)
let klineChartInstance = null

// 监听容器尺寸变化，调整图表大小
const resizeObserver = new ResizeObserver((entries) => {
  if (entries && entries[0]) {
    const { width, height } = entries[0].contentRect
    canvas.value.width = width
    canvas.value.height = height
    if (klineChartInstance) {
      klineChartInstance.resize() // 调整K线图大小
    }
  }
  // useChart().chart.value.applyNewData(transformedDataArray) // 刷新数据
})

const setStyles = (style) => {
  useChart().chart.value.setStyles(style)
}
const loadData=data=>{
  // console.log('K线数据初次加载',data)
  useChart().chart.value.applyNewData(data)
}

const updateData=data=>{
  // console.log('K线数据更新',data)
  useChart().chart.value.updateData(data)
}

const getDataList=()=>{
  return useChart().chart.value.getDataList()
}

onMounted(() => {
  resizeObserver.observe(chartContainer.value)
  klineChartInstance = useChart().chart.value // 初始化K线图
  useChart().addSubIndicator(['MACD'])
})

onUnmounted(() => {
  resizeObserver.disconnect()
})
defineExpose({
  setStyles,
  loadData,
  updateData,
  getDataList,
})
</script>
<style lang="scss" scoped>
#kline-chart {
  width: 100%;
  height: 100%;
  // height: auto; /* 设置 Canvas 高度为自动，保持宽高比 */
  // display: block; /* 保证 Canvas 占据整个容器空间 */
  // height: calc(100% - 39px - 40px);
  // height: 490px;
}
</style>
