<template>
  <div class="flex">
    <div class="w-[1px] mr-3 bg-F3F3F3"></div>
    <el-select
      v-model="cycle"
      class="selector"
      placeholder="Select"
      size="large"
      style="width: 90px"
    >
      <el-option
        v-for="item in list_of_periods"
        :key="item.value"
        :label="item.label"
        :value="item.value"
      />
    </el-select>
    <div class="w-[1px] mx-3 bg-F3F3F3"></div>
    <el-select
      v-model="typesOfCandlesticks"
      placeholder="Select"
      size="large"
      style="width: 140px"
      @change="switchCandlestickType"
    >
      <el-option
        v-for="item in list_of_candlesticks"
        :key="item.value"
        :label="item.label"
        :value="item.value"
      />
    </el-select>
    <div class="w-[1px] mx-3 bg-F3F3F3"></div>
    <div class="flex items-center">
      <div
        :class="risingAndFallingStatus === 'up' ? 'bg-E8F1FF' : ''"
        class="h-[32px] flex items-center p-[3px] rounded-md"
      >
        <icon-park
          color="#EB9CA1"
          name="arrow-up-d50nhkcd"
          size="22px"
        ></icon-park>
        <icon-park
          color="#75ACFF"
          name="arrow-down-d50ni5kc"
          size="22px"
        ></icon-park>
      </div>
      <div class="w-[10px]"></div>
      <div
        :class="risingAndFallingStatus === 'down' ? 'bg-E8F1FF' : ''"
        class="h-[32px] flex items-center p-[3px] rounded-md"
      >
        <icon-park
          color="#EB9CA1"
          name="arrow-up-d50nhkcd"
          size="22px"
        ></icon-park>
        <icon-park
          color="#75ACFF"
          name="arrow-down-d50ni5kc"
          size="22px"
        ></icon-park>
      </div>
    </div>
    <div class="w-[1px] mx-3 bg-F3F3F3"></div>
    <div class="flex items-center">
      <div
        class="bg-E8F1FF h-[32px] w-[60px] flex justify-center items-center rounded-md"
        @click="dialogVisible = true"
      >
        <span>指标</span>
      </div>
    </div>
    <div class="w-[1px] mx-3 bg-F3F3F3"></div>
    <ul class="flex lg:hidden">
      <li
        v-for="item in aListOfActionMenus"
        :key="item"
        class="pl-[14px] flex items-center"
        @click="item.click"
      >
        <el-tooltip
          :content="item.content"
          :placement="item.placement"
          class="box-item"
          effect="dark"
        >
          <icon-park :name="item.icon" size="24px"></icon-park>
        </el-tooltip>
      </li>
    </ul>
  </div>
  <el-dialog
    v-model="dialogVisible"
    :before-close="handleClose"
    align-center
    title="指标"
    width="500"
  >
    <div>
      <h5 class="font-600 text-16 mb-1.5 text-191919">主图指标</h5>
      <el-checkbox-group v-model="checkedCities" class="flex flex-col">
        <el-checkbox
          v-for="(item, index) in list_of_metrics"
          :key="index"
          :label="item.label"
          :value="item.label"
        >
          {{ item.label }}({{ item.value }})
        </el-checkbox>
      </el-checkbox-group>
      <h5 class="font-600 text-16 my-1.5 text-191919">幅图指标</h5>
      <el-checkbox-group v-model="subplotIndicator" class="flex flex-col">
        <el-checkbox
          v-for="(item, index) in list_of_attachment"
          :key="index"
          :label="item.label"
          :value="item.label"
        >
          {{ item.label }}({{ item.value }})
        </el-checkbox>
      </el-checkbox-group>
    </div>
    <template #footer>
      <div class="dialog-footer">
        <el-button @click="handleClose">Cancel</el-button>
        <el-button type="primary" @click="handleClose">
          Confirm
        </el-button>
      </div>
    </template>
  </el-dialog>
</template>
<script setup>
import { useChart } from "@/utils/useChart";

const cycle = ref("1m"); //周期
//周期列表
const list_of_periods = ref([
  { label: "1m", value: "1m" },
  { label: "5m", value: "5m" },
  { label: "15m", value: "15m" },
  { label: "30m", value: "30m" },
  { label: "1h", value: "1h" },
  { label: "4h", value: "4h" },
  { label: "1d", value: "1d" },
  { label: "1w", value: "1w" },
  { label: "1M", value: "1M" },
]);

const typesOfCandlesticks = ref("candle_solid"); //蜡烛图类型
//蜡烛图类型列表
const list_of_candlesticks = ref([
  { label: "全实心", value: "candle_solid" },
  { label: "全空心", value: "candle_stroke" },
  { label: "涨空心", value: "candle_up_stroke" },
  { label: "跌空心", value: "candle_down_stroke" },
  { label: "OHLC", value: "ohlc" },
  { label: "面积图", value: "area" },
]);

//切换蜡烛图类型
function switchCandlestickType(type) {
  useChart().changeCandlestick(type);
}

const aListOfActionMenus = ref([
  {
    icon: "zoom-in-d50c2ac6",
    content: "放大",
    placement: "bottom",
    click: () => {
      useChart().magnify();
    },
  },
  {
    icon: "zoom-out-d50c36ch",
    content: "缩小",
    placement: "bottom",
    click: () => {
      useChart().narrow();
    },
  },
  {
    icon: "arrow-left-d50c4akj",
    content: "左移",
    placement: "bottom",
    click: () => {
      useChart().moveLeft();
    },
  },
  {
    icon: "arrow-right-d50c52f1",
    content: "右移",
    placement: "bottom",
    click: () => {
      useChart().moveRight();
    },
  },
  {
    icon: "tailoring-d50c8k8n",
    content: "截图",
    placement: "bottom",
    click: () => {
      useChart().screenshot();
    },
  },
  {
    icon: "full-screen-two-d50c9one",
    content: "全屏",
    placement: "bottom",
    click: () => {
      useChart().fullScreen();
    },
  },
]);

const risingAndFallingStatus = ref("up"); //涨跌状态default:up|down

//指标
const dialogVisible = ref(false);
//主图指标
const checkedCities = ref([]);
//主图指标列表
const list_of_metrics = [
  { label: "MA", value: "移动平均线" },
  { label: "EMA", value: "指数平滑移动平均线" },
  { label: "SMA", value: "算术移动平均线" },
  { label: "BOLL", value: "步林线" },
  { label: "BBI", value: "多空指数" },
];
// 监听 checkedCities 的变化
watch(
  checkedCities,
  (newValue, oldValue) => {
    if (checkedCities.value.length >= 2) {
      checkedCities.value.splice(0, checkedCities.value.length - 1);
      console.log(checkedCities.value);
    }
    if (checkedCities.value.length > 0) {
      useChart().changeIndicator(checkedCities.value[0]);
    }
  },
  { immediate: true }
);

//副图指标
const subplotIndicator = ref([]);

//副图指标列表
const list_of_attachment = [
  { label: "MA", value: "移动平均线" },
  { label: "EMA", value: "指数平滑移动平均线" },
  { label: "VOL", value: "成交量" },
  { label: "MACD", value: "指数平滑异同移动平均线" },
  { label: "BOLL", value: "步林线" },
  { label: "KDJ", value: "随机指标" },
  { label: "RSI", value: "相对强弱指标" },
];

watch(
  subplotIndicator,
  (newValue, oldValue) => {
    if (subplotIndicator.value.length >= 2) {
      subplotIndicator.value.splice(0, subplotIndicator.value.length - 1);
      console.log(subplotIndicator.value);
    }
    if (subplotIndicator.value.length > 0) {
      useChart().changeSubIndicator(subplotIndicator.value[0]);
    }
  },
  { immediate: true }
);

// 关闭对话框
const handleClose = () => {
  dialogVisible.value = false
  checkedCities.value=[]
  subplotIndicator.value=[]
};


</script>
<style lang="scss" scoped>
:deep(.el-select--large .el-select__wrapper) {
  min-height: 32px !important;
}
</style>
