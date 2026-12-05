<script setup>
defineProps({
  prevItem: {
    type: Object,
    default: null,
  },
  nextItem: {
    type: Object,
    default: null,
  },
  withBase: {
    type: Function,
    required: true,
  },
  isExternal: {
    type: Function,
    required: true,
  },
})
</script>

<template>
  <div
    v-if="prevItem || nextItem"
    class="layui-card docs-nav-card"
  >
    <div class="layui-card-header">
      页面导航
    </div>
    <div class="layui-card-body">
      <div class="docs-pager">
        <a
          v-if="prevItem"
          class="layui-card docs-pager-card"
          :href="withBase(prevItem.link)"
          :target="isExternal(prevItem.link) ? '_blank' : undefined"
          :rel="isExternal(prevItem.link) ? 'noopener noreferrer' : undefined"
        >
          <span>上一篇</span>
          <strong>{{ prevItem.text }}</strong>
        </a>
        <a
          v-if="nextItem"
          class="layui-card docs-pager-card docs-pager-next"
          :href="withBase(nextItem.link)"
          :target="isExternal(nextItem.link) ? '_blank' : undefined"
          :rel="isExternal(nextItem.link) ? 'noopener noreferrer' : undefined"
        >
          <span>下一篇</span>
          <strong>{{ nextItem.text }}</strong>
        </a>
      </div>
    </div>
  </div>
</template>
