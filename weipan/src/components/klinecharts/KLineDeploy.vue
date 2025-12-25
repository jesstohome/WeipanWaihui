<template>
  <ul class="flex w-full">
    <li v-for="item in menu" class="px-[8px] pt-[3px]">
      <el-tooltip
          :content="item.content"
          :placement="item.placement"
          class="box-item"
          effect="dark"
      >
        <icon-park :name="item.icon" size="36px" @click="item.click"></icon-park>
      </el-tooltip>
    </li>
    <el-popover :width="70" placement="right" trigger="click">
      <template #reference>
        <li class="px-[8px] pt-[3px] rounded-md hover:bg-E8F1FF flex justify-center items-center">
          <icon-park name="Frame-d50p9p45" size="30px"></icon-park>
        </li>
      </template>
      <ul class="flex flex-col justify-center items-center">
        <li v-for="item in secondaryMenu" class="pt-[3px]">
          <el-tooltip
              :content="item.content"
              :placement="item.placement"
              class="box-item"
              effect="dark"
          >
            <icon-park :name="item.icon" size="36px" @click="item.click"></icon-park>
          </el-tooltip>
        </li>
      </ul>
    </el-popover>

  </ul>
</template>
<script setup>
import { useChart } from '@/hooks/useKline.js';
// horizontalRayLine  水平射线
//horizontalSegment 水平线段
//horizontalStraightLine 水平直线
const menu = ref([
  {
    icon: 'Frame-5',
    content: '水平直线',
    placement: 'bottom',
    click: () => {
      useChart().addOverlay('horizontalStraightLine');
    }
  },
  {
    icon: 'Frame-3',
    content: '垂直直线',
    placement: 'bottom',
    click: () => {
      useChart().addOverlay('verticalStraightLine');
    }
  },
  {
    icon: 'Frame-4',
    content: '水平射线',
    placement: 'bottom',
    click: () => {
      useChart().addOverlay('horizontalRayLine');
    }
  },
  {
    icon: 'Frame-2',
    content: '垂直射线',
    placement: 'bottom',
    click: () => {
      useChart().addOverlay('verticalRayLine');
    }
  },
  {
    icon: 'Frame-1', content: '线段', placement: 'bottom',
    click: () => {
      useChart().addOverlay('segment');
    }
  },
]);

const secondaryMenu = ref([
  {
    icon: 'Frame-14', content: '水平线段', placement: 'right',
    click: () => {
      useChart().addOverlay('horizontalSegment');
    }
  },
  {
    icon: 'Frame-13', content: '垂直线段', placement: 'right',
    click: () => {
      useChart().addOverlay('verticalSegment');
    }
  },
  {
    icon: 'Frame-12', content: '直线', placement: 'right',
    click: () => {
      useChart().addOverlay('straightLine');
    }
  },
  {
    icon: 'Frame-11', content: '射线', placement: 'right',
    click: () => {
      useChart().addOverlay('rayLine');
    }
  },
  {
    icon: 'Frame-10', content: '价格线', placement: 'right',
    click: () => {
      useChart().addOverlay('priceLine');
    }
  },
  {
    icon: 'Frame-9', content: '水平直线', placement: 'right',
    click: () => {
      useChart().addOverlay('parallelStraightLine');
    }
  },
  {
    icon: 'Frame-8', content: '价格通道线', placement: 'right',
    click: () => {
      useChart().addOverlay('priceChannelLine');
    }
  },
  {
    icon: 'Frame-7', content: '斐波那契線', placement: 'right',
    click: () => {
      useChart().addOverlay('fibonacciLine');
    }
  },
  {
    icon: 'Frame-6', content: '清空图形', placement: 'right',
    click: () => {
      useChart().removeOverlay();
    }
  },
]);
</script>
<style lang="scss" scoped>
</style>
<style>
.el-popover {
  min-width: 70px !important;
}
</style>
