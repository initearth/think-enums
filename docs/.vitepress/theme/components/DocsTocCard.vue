<script setup>
defineProps({
  headings: {
    type: Array,
    default: () => [],
  },
  activeHeading: {
    type: String,
    default: '',
  },
})

const emit = defineEmits(['navigate'])
</script>

<template>
  <aside
    v-if="headings.length"
    class="layui-card docs-toc-card"
  >
    <div class="layui-card-header">
      本页目录
    </div>
    <div class="layui-card-body">
      <nav class="docs-toc-nav">
        <a
          v-for="heading in headings"
          :key="heading.slug"
          :href="'#' + heading.slug"
          :class="{ active: activeHeading === heading.slug, 'docs-toc-level-3': heading.level === 3 }"
          :aria-current="activeHeading === heading.slug ? 'location' : undefined"
          @click="emit('navigate', { event: $event, slug: heading.slug })"
        >
          {{ heading.title }}
        </a>
      </nav>
    </div>
  </aside>
</template>
