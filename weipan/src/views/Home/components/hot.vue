<template>
    <div 
        class="
        rounded-lg border-solid border-[1px] border-[#21e57b]
        pt-[10px] pb-[20px] px-[8px]
        "
    > 
        <div class="flex flex-col items-stretch">
            <div class="text-white text-[1rem] font-bold">{{ data.name }}</div>
            <div class="pb-[10px] text-[#21e57b] text-[1.2rem] font-bold flex flex-row items-center justify-between">
                {{ data.price }}
                <div class="pl-[7px] text-[#21e57b] text-[0.9rem] font-bold"> {{ data.percentage }}%</div>
            </div>
            <line-component 
                class="h-[2rem] w-full" 
                :data="data.kline_open"
            />
        </div>
    </div>
</template>
<script setup>
import lineComponent from './line.vue'
const props=defineProps({
    data:{
        type:Object,
        required:false,
        default:()=>({})
    }
})
</script>
<style lang="scss" scoped>
</style>