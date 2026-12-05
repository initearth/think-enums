<script setup>
defineProps({
  groups: {
    type: Array,
    default: () => [],
  },
  expandedGroups: {
    type: Object,
    default: () => ({}),
  },
  currentPath: {
    type: String,
    default: '/',
  },
  siteLogo: {
    type: String,
    default: '/logo.svg',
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

const emit = defineEmits(['group-click'])

const sideGroupIcons = ['layui-icon-home', 'layui-icon-component', 'layui-icon-util', 'layui-icon-app']
const sideIconMap = {
  开始使用: 'layui-icon-home',
  核心能力: 'layui-icon-component',
  API: 'layui-icon-util',
  帮助与资源: 'layui-icon-app',
  项目信息: 'layui-icon-read',
}

function sideIcon(text, index = 0) {
  return sideIconMap[text] ?? sideGroupIcons[index % sideGroupIcons.length]
}

function isGroupExpanded(group, expanded) {
  return Boolean(group.items?.length) && expanded[group.text] !== false
}

function isSubgroupExpanded(group, item, expanded) {
  return Boolean(item.items?.length) && expanded[`${group.text}/${item.text}`] !== false
}

function isActive(link = '', path = '/') {
  return path === link || (link !== '/' && path.startsWith(`${link}/`))
}
</script>

<template>
  <div class="layui-side docs-side">
    <div class="layui-side-scroll">
      <div
        class="layui-logo docs-side-logo"
        title="返回文档首页"
      >
        <a :href="withBase('/')">
          <img
            class="logo"
            :src="withBase(siteLogo)"
            alt=""
          >
          <span class="title">think-enums</span>
        </a>
      </div>

      <div id="side">
        <ul
          lay-filter="docs-sidebar"
          class="layui-nav arrow mytsa-menu layui-nav-tree mytsa-nav-tree"
        >
          <li
            v-for="(group, index) in groups"
            :key="group.text"
            class="layui-nav-item"
            :class="{
              'layui-nav-itemed': isGroupExpanded(group, expandedGroups),
              'layui-this': !group.items?.length && isActive(group.link, currentPath),
            }"
          >
            <a
              v-if="group.link"
              :href="withBase(group.link)"
              :target="isExternal(group.link) ? '_blank' : undefined"
              :rel="isExternal(group.link) ? 'noopener noreferrer' : undefined"
              :aria-current="isActive(group.link, currentPath) ? 'page' : undefined"
              @click="emit('group-click', { event: $event, item: group })"
            >
              <i
                class="layui-icon"
                :class="sideIcon(group.text, index)"
              />
              <span>{{ group.text }}</span>
            </a>
            <button
              v-else
              type="button"
              :aria-expanded="String(isGroupExpanded(group, expandedGroups))"
              :aria-controls="group.items?.length ? 'docs-side-group-' + index : undefined"
              @click="emit('group-click', { event: $event, item: group })"
            >
              <i
                class="layui-icon"
                :class="sideIcon(group.text, index)"
              />
              <span>{{ group.text }}</span>
            </button>
            <dl
              v-if="group.items?.length"
              :id="'docs-side-group-' + index"
              class="layui-nav-child"
            >
              <dd
                v-for="(item, itemIndex) in group.items"
                :key="item.text"
                :class="{
                  'layui-this': item.link && isActive(item.link, currentPath),
                  'docs-nav-subitem': item.items?.length,
                  'layui-nav-itemed': isSubgroupExpanded(group, item, expandedGroups),
                }"
              >
                <a
                  v-if="item.link"
                  :href="withBase(item.link)"
                  :target="isExternal(item.link) ? '_blank' : undefined"
                  :rel="isExternal(item.link) ? 'noopener noreferrer' : undefined"
                  :aria-current="isActive(item.link, currentPath) ? 'page' : undefined"
                  @click="emit('group-click', { event: $event, item, parent: group })"
                >{{ item.text }}</a>
                <button
                  v-else
                  type="button"
                  :aria-expanded="String(isSubgroupExpanded(group, item, expandedGroups))"
                  :aria-controls="item.items?.length ? 'docs-side-subgroup-' + index + '-' + itemIndex : undefined"
                  @click="emit('group-click', { event: $event, item, parent: group })"
                >
                  {{ item.text }}
                </button>
                <dl
                  v-if="item.items?.length"
                  :id="'docs-side-subgroup-' + index + '-' + itemIndex"
                  class="layui-nav-child docs-nav-subchild"
                >
                  <dd
                    v-for="child in item.items"
                    :key="child.text"
                    :class="{ 'layui-this': child.link && isActive(child.link, currentPath) }"
                  >
                    <a
                      v-if="child.link"
                      :href="withBase(child.link)"
                      :target="isExternal(child.link) ? '_blank' : undefined"
                      :rel="isExternal(child.link) ? 'noopener noreferrer' : undefined"
                      :aria-current="isActive(child.link, currentPath) ? 'page' : undefined"
                    >{{ child.text }}</a>
                    <button
                      v-else
                      type="button"
                    >
                      {{ child.text }}
                    </button>
                  </dd>
                </dl>
              </dd>
            </dl>
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>
