<script setup>
import { computed } from 'vue'

const props = defineProps({
  frontmatter: {
    type: Object,
    default: () => ({}),
  },
  base: {
    type: String,
    default: '/',
  },
  logo: {
    type: String,
    default: '',
  },
})

const hero = computed(() => props.frontmatter.hero ?? {})
const actions = computed(() => hero.value.actions ?? [])
const features = computed(() => props.frontmatter.features ?? [])
const install = computed(() => props.frontmatter.install ?? {})
const status = computed(() => props.frontmatter.status ?? [])
const logoSource = computed(() => props.logo || '/logo.svg')

const featureIcons = ['layui-icon-engine', 'layui-icon-auz', 'layui-icon-set', 'layui-icon-util']

const quickLinks = [
  { title: '快速开始', detail: '安装、注入服务并运行第一个枚举', link: '/guide/quickstart', icon: 'layui-icon-release' },
  { title: '定义枚举', detail: '语义解析、比较与前端导出', link: '/guide/enums', icon: 'layui-icon-component' },
  { title: '多语言', detail: '语言包、回退顺序与自定义路径', link: '/guide/i18n', icon: 'layui-icon-template-1' },
  { title: 'API 参考', detail: 'EnumEnhance 与 EnumI18n 方法速查', link: '/api/', icon: 'layui-icon-read' },
]

function isExternal(link = '') {
  return /^(https?:)?\/\//.test(link)
}

function withBase(path = '') {
  const base = props.base
  if (path.startsWith(base)) return path
  return `${base.replace(/\/$/, '')}/${path.replace(/^\//, '')}`
}

function href(link = '') {
  return isExternal(link) ? link : withBase(link)
}

function featureIcon(index) {
  return featureIcons[index % featureIcons.length]
}
</script>

<template>
  <div class="docs-workbench">
    <div class="layui-card docs-welcome-card">
      <div class="layui-card-header">
        项目概览
        <span class="docs-card-subtitle">think-enums documentation</span>
      </div>
      <div class="layui-card-body">
        <div class="docs-welcome">
          <div class="docs-welcome-mark">
            <img
              :src="withBase(logoSource)"
              alt=""
            >
          </div>
          <div class="docs-welcome-content">
            <div class="docs-welcome-title">
              <h1>{{ hero.name }}</h1>
              <span
                v-if="hero.badge"
                class="layui-badge layui-bg-green"
              >{{ hero.badge }}</span>
            </div>
            <p class="docs-welcome-lead">
              {{ hero.text }}
            </p>
            <p class="docs-welcome-tagline">
              {{ hero.tagline }}
            </p>
            <div class="docs-welcome-actions">
              <a
                v-for="action in actions"
                :key="action.text"
                :href="href(action.link)"
                :target="isExternal(action.link) ? '_blank' : undefined"
                :rel="isExternal(action.link) ? 'noreferrer' : undefined"
                class="layui-btn layui-btn-sm"
                :class="action.theme === 'alt' ? 'layui-btn-primary' : 'layui-btn-normal'"
              >
                {{ action.text }}
              </a>
            </div>
            <div
              v-if="status.length"
              class="docs-welcome-status"
            >
              <span
                v-for="item in status"
                :key="item.label"
                class="docs-status-item"
              >
                <span class="docs-status-label">{{ item.label }}</span>
                <strong>{{ item.value }}</strong>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="layui-row layui-col-space10 docs-workbench-grid">
      <div class="layui-col-xs12 layui-col-md5">
        <div class="layui-card docs-workbench-card">
          <div class="layui-card-header">
            {{ install.title || '快速安装' }}
          </div>
          <div class="layui-card-body">
            <div class="docs-install-steps">
              <div
                v-for="(command, index) in install.commands ?? []"
                :key="`${index}-${command}`"
                class="docs-install-step"
              >
                <span class="docs-step-no">{{ index + 1 }}</span>
                <code>{{ command }}</code>
              </div>
            </div>
            <p class="docs-install-note">
              <i class="layui-icon layui-icon-ok-circle" />
              服务发现自动注册 EnumI18n
            </p>
          </div>
        </div>
      </div>

      <div class="layui-col-xs12 layui-col-md7">
        <div class="layui-card docs-workbench-card">
          <div class="layui-card-header">
            核心能力
            <span class="docs-card-subtitle">点击能力查看对应文档</span>
          </div>
          <div class="layui-card-body docs-feature-list">
            <a
              v-for="(feature, index) in features"
              :key="feature.title"
              class="docs-feature-item"
              :href="href(feature.link ?? '/guide/')"
              :target="isExternal(feature.link ?? '/guide/') ? '_blank' : undefined"
              :rel="isExternal(feature.link ?? '/guide/') ? 'noreferrer' : undefined"
            >
              <i
                class="layui-icon"
                :class="featureIcon(index)"
              />
              <span class="docs-feature-text">
                <strong>{{ feature.title }}</strong>
                <small>{{ feature.details }}</small>
              </span>
              <i class="layui-icon layui-icon-right docs-feature-arrow" />
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="layui-card docs-workbench-card">
      <div class="layui-card-header">
        文档导航
        <span class="docs-card-subtitle">常用入口</span>
      </div>
      <div class="layui-card-body">
        <div class="layui-row layui-col-space15 docs-quick-grid">
          <div
            v-for="link in quickLinks"
            :key="link.title"
            class="layui-col-xs12 layui-col-sm6 layui-col-lg3"
          >
            <a
              class="docs-quick-link"
              :href="href(link.link)"
            >
              <i
                class="layui-icon"
                :class="link.icon"
              />
              <strong>{{ link.title }}</strong>
              <span>{{ link.detail }}</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
