<template>
  <div class="border border-solid border-F3F3F3 px-3 pt-3 flex-1">
    <KLineDeploy />
    <div class="h-[32px] ml-[12px] flex items-center">
      <h5 class="font-500 text-16">BTC/USDT</h5>
    </div>
    <div class="w-full container1" ref="chartContainer">
      <div ref="canvas" id="kline-chart" />
    </div>
  </div>
</template>
<script setup>
import KLineDeploy from "@/components/klinecharts/KLineDeploy.vue";

import { useChart } from "@/hooks/useKline.js";
import { transformedDataArray } from "./data.js";

useChart();

// 调整图表大小 自适应
const chartContainer = ref(null);
const canvas = ref(null);
let klineChartInstance = null;

// 监听容器尺寸变化，调整图表大小
const resizeObserver = new ResizeObserver((entries) => {
  if (entries && entries[0]) {
    const { width, height } = entries[0].contentRect;
    canvas.value.width = width;
    canvas.value.height = height;
    if (klineChartInstance) {
      klineChartInstance.resize(); // 调整K线图大小
    }
  }
  useChart().chart.value.applyNewData(transformedDataArray); // 刷新数据
});

onMounted(() => {
  resizeObserver.observe(chartContainer.value);
  klineChartInstance = useChart().chart.value; // 初始化K线图
});

onUnmounted(() => {
  resizeObserver.disconnect();
});
</script>
<style lang="scss" scoped>
.container1 {
  width: 100%;
  height: calc(100% - 39px - 32px);
}
#kline-chart {
  width: 100%;
  height: 100%;
  // height: auto; /* 设置 Canvas 高度为自动，保持宽高比 */
  // display: block; /* 保证 Canvas 占据整个容器空间 */
  // height: calc(100% - 39px - 40px);
  // height: 490px;
}
</style>
