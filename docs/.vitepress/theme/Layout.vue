<script setup>
import DefaultTheme from 'vitepress/theme'
import { useData, useRoute } from 'vitepress'
import { computed, nextTick, onMounted, watch } from 'vue'
import Home from './Home.vue'

const { Layout } = DefaultTheme
const route = useRoute()
const { frontmatter } = useData()

const isHome = computed(() => frontmatter.value.layout === 'home')

function applyLayuiComponents() {
  document.querySelectorAll('.vp-doc table').forEach((table) => {
    table.classList.add('layui-table')
  })

  document.querySelectorAll('.vp-doc blockquote').forEach((quote) => {
    quote.classList.add('layui-elem-quote')
  })

  document.querySelectorAll('.vp-doc :not(pre) > code').forEach((code) => {
    code.classList.add('layui-code')
  })

  document.querySelectorAll('.VPButton.brand').forEach((button) => {
    button.classList.add('layui-btn', 'layui-btn-normal')
  })

  document.querySelectorAll('.VPButton.alt').forEach((button) => {
    button.classList.add('layui-btn', 'layui-btn-primary')
  })
}

onMounted(applyLayuiComponents)
watch(() => route.path, () => nextTick(applyLayuiComponents))
</script>

<template>
  <Home v-if="isHome" />
  <Layout v-else />
</template>
