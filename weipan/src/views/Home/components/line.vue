<template>
    <div ref="echartRef" class="h-[2rem]" />
</template>
<script setup> 
import * as echarts from 'echarts'
const { proxy } = getCurrentInstance()
const props=defineProps({
    data:{
        type:Array,
        required:false,
        default:()=>([
            820, 932, 901, 934, 1290, 1330, 1320,888,801,777,
            321, 234, 201, 156, 108, 97, 88, 77, 66, 55,
            991, 932, 901, 934, 1290, 1330, 1320,888,801,2000,
        ])
    }
})
const echart = ref(null)
const echartOption=ref({
  grid: {
    top: '0%',
    left: '0%',
    right: '0%',
    bottom: '0%',
    width:'100%',
  },
  xAxis: {
    type: 'category',
    data: [],
    boundaryGap: false,
    show: false, 
  },
  yAxis: {
    type: 'value',
    show: false, 
    nameGao: 0,
    splitNumber:30,
    min:(value)=>{
      return value.min
    }
  },
  series: [
    {
      data:props.data,
      type: 'line',
      smooth: true,
      symbol: 'none',
      itemStyle: {
        color: 'rgba(33, 229, 123, 1)',
      },
    }
  ]
})
watch(()=>props.data,(newVal,oldVal)=>{
  echart.value.setOption({
    series:[
      {data:newVal}
    ]
  })
})
onMounted(()=>{
    echart.value = echarts.init(proxy.$refs.echartRef)
    echart.value.setOption(echartOption.value,false,false)
})
</script>
<style lang="scss" scoped>
</style>