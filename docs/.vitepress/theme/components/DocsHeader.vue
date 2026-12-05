<script setup>
defineProps({
  sideCollapsed: {
    type: Boolean,
    default: false,
  },
  mobileSidebarOpen: {
    type: Boolean,
    default: false,
  },
  dark: {
    type: Boolean,
    default: false,
  },
  currentPath: {
    type: String,
    default: '/',
  },
  withBase: {
    type: Function,
    required: true,
  },
})

const emit = defineEmits(['toggle-sidebar', 'refresh', 'open-search', 'toggle-theme', 'open-settings'])
</script>

<template>
  <div
    class="layui-header docs-header"
    :inert="mobileSidebarOpen"
  >
    <ul class="layui-nav layui-layout-left docs-header-left">
      <li
        class="layui-nav-item"
        lay-unselect
      >
        <button
          type="button"
          class="layui-icon docs-collapse-link"
          :class="sideCollapsed ? 'layui-icon-spread-left' : 'layui-icon-shrink-right'"
          :aria-label="sideCollapsed ? '展开左侧菜单' : '折叠左侧菜单'"
          :aria-expanded="String(!sideCollapsed)"
          aria-controls="side"
          @click="emit('toggle-sidebar', $event)"
        />
      </li>
      <li
        class="layui-nav-item layui-hide-xs"
        lay-unselect
      >
        <button
          type="button"
          class="layui-icon layui-icon-refresh-1"
          title="刷新"
          aria-label="刷新页面"
          @click="emit('refresh')"
        />
      </li>
      <li class="layui-nav-item layui-hide-xs">
        <button
          class="docs-header-btn docs-search-trigger"
          type="button"
          aria-label="搜索文档（Ctrl K、⌘ K 或 /）"
          @click="emit('open-search')"
        >
          <i class="layui-icon layui-icon-search" />
          <span>搜索文档</span>
          <kbd>Ctrl K / ⌘ K</kbd>
        </button>
      </li>
    </ul>

    <ul class="layui-nav layui-layout-right docs-header-right">
      <li class="layui-nav-item layui-hide-xs">
        <a
          :href="withBase('/')"
          :class="{ 'layui-this': currentPath === '/' }"
          :aria-current="currentPath === '/' ? 'page' : undefined"
        >文档首页</a>
      </li>
      <li class="layui-nav-item layui-hide-xs">
        <a
          :href="withBase('/guide/quickstart')"
          :class="{ 'layui-this': currentPath === '/guide/quickstart' }"
          :aria-current="currentPath === '/guide/quickstart' ? 'page' : undefined"
        >快速开始</a>
      </li>
      <li class="layui-nav-item layui-hide-xs">
        <a
          :href="withBase('/api/')"
          :class="{ 'layui-this': currentPath.startsWith('/api/') }"
          :aria-current="currentPath.startsWith('/api/') ? 'page' : undefined"
        >API 总览</a>
      </li>
      <li class="layui-nav-item layui-hide-xs">
        <a
          :href="withBase('/changelog')"
          :class="{ 'layui-this': currentPath === '/changelog' }"
          :aria-current="currentPath === '/changelog' ? 'page' : undefined"
        >版本说明</a>
      </li>
      <li class="layui-nav-item">
        <button
          class="docs-header-btn docs-theme-toggle"
          type="button"
          :aria-label="dark ? '切换亮色模式' : '切换暗色模式'"
          @click="emit('toggle-theme')"
        >
          <i
            class="layui-icon"
            :class="dark ? 'layui-icon-light' : 'layui-icon-moon'"
          />
        </button>
      </li>
      <li class="layui-nav-item layui-show-sm-inline-block layui-hide-xs">
        <a
          href="https://github.com/initearth/think-enums"
          target="_blank"
          rel="noopener noreferrer"
          aria-label="GitHub 仓库"
        >
          <svg
            viewBox="0 0 16 16"
            aria-hidden="true"
          >
            <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82A7.6 7.6 0 0 1 8 4.92c.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A7.995 7.995 0 0 0 16 8c0-4.42-3.58-8-8-8z" />
          </svg>
        </a>
      </li>
      <li
        class="layui-nav-item"
        lay-unselect
      >
        <button
          class="docs-header-btn"
          type="button"
          aria-label="主题设置"
          title="主题设置"
          @click="emit('open-settings')"
        >
          <i class="layui-icon layui-icon-set" />
        </button>
      </li>
    </ul>
  </div>
</template>
