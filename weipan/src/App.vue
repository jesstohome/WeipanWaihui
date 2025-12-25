<template>
  <!-- <router-view v-slot="{ Component }">
    <keep-alive :include="['Home', 'Explore', 'Bag', 'Filter']">
      <component :is="Component" />
    </keep-alive>
  </router-view> -->
  <div class="bg">
    <router-view> </router-view>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'

// onMounted(async () => {
//   //
//   let userAgentInfo = window.navigator.userAgent
//   let Agents = ['Android', 'iPhone', 'SymbianOS', 'Windows Phone', 'iPad', 'iPod']
//   // pc
//   if (
//     !Agents.some((item) => userAgentInfo.toLowerCase().includes(item.toLowerCase())) &&
//     !(self.frameElement && self.frameElement.tagName === 'IFRAME')
//   ) {
//     // 检查页面是否已经有iframe 这个判断让页面拥有只保留一个iframe
//     let ifrTag = document.getElementsByTagName('iframe')[0]
//     if (ifrTag) {
//       // 如果有，则删除它
//       ifrTag.remove()
//     } else {
//       let ifrTag = document.createElement('iframe')
//       document.body.innerHTML = ''
//       ifrTag.setAttribute('src', window.location.href)
//       let styleObj = {
//         width: '480px',
//         height: '100vh',
//         position: 'absolute',
//         left: '50%',
//         transform: 'translateX(-50%)'
//       }
//       const entries = Object.entries(styleObj)
//       entries.forEach(([key, value]) => {
//         ifrTag.style[key] = value
//       })
//       document.body.append(ifrTag)
//     }
//   }
// })
</script>

<style scoped>
.bg {
  background-image: url('@/assets/image/bgpage.png');
  background-size: cover;
  background-repeat: no-repeat;
  width: 100vw;
  height: 100vh;
  color: #fff;
}
</style>
