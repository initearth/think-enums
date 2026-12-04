<script setup>
import { computed } from 'vue'
import { useData, withBase } from 'vitepress'

const { frontmatter } = useData()

const hero = computed(() => frontmatter.value.hero ?? {})
const actions = computed(() => hero.value.actions ?? [])
const features = computed(() => frontmatter.value.features ?? [])

function isExternal(link = '') {
  return /^(https?:)?\/\//.test(link)
}

function href(link = '') {
  return isExternal(link) ? link : withBase(link)
}

function actionClass(theme) {
  return theme === 'alt' ? 'layui-btn layui-btn-primary' : 'layui-btn layui-btn-normal'
}
</script>

<template>
  <div class="docs-header">
    <div class="layui-container">
      <ul class="layui-nav docs-nav">
        <li class="layui-nav-item"><a :href="withBase('/')">think-enums</a></li>
        <li class="layui-nav-item"><a :href="withBase('/guide/')">指南</a></li>
        <li class="layui-nav-item"><a :href="withBase('/api/')">API</a></li>
        <li class="layui-nav-item">
          <a href="https://github.com/initearth/think-enums" target="_blank" rel="noreferrer">GitHub</a>
        </li>
      </ul>
    </div>
  </div>

  <section class="layui-bg-gray docs-hero">
    <div class="layui-container layui-text-center">
      <h1 class="docs-hero-title">{{ hero.name }}</h1>
      <p class="docs-hero-text">{{ hero.text }}</p>
      <p class="docs-hero-tagline">{{ hero.tagline }}</p>
      <div class="docs-hero-actions">
        <a
          v-for="action in actions"
          :key="action.text"
          :href="href(action.link)"
          :target="isExternal(action.link) ? '_blank' : undefined"
          :rel="isExternal(action.link) ? 'noreferrer' : undefined"
          :class="actionClass(action.theme)"
        >
          {{ action.text }}
        </a>
      </div>
    </div>
  </section>

  <main class="layui-container docs-main">
    <div class="layui-row layui-col-space15">
      <div v-for="feature in features" :key="feature.title" class="layui-col-xs12 layui-col-md6">
        <div class="layui-card docs-card">
          <div class="layui-card-header">{{ feature.title }}</div>
          <div class="layui-card-body">{{ feature.details }}</div>
        </div>
      </div>
    </div>

    <fieldset class="layui-elem-field layui-field-title">
      <legend>文档版本</legend>
    </fieldset>
    <div class="layui-panel layui-text">
      文档发布在站点根目录，当前内容对应最新稳定版：
      <a :href="withBase('/')">文档首页</a>。
    </div>

    <fieldset class="layui-elem-field layui-field-title">
      <legend>安装</legend>
    </fieldset>
    <pre class="layui-code">composer require initearth/think-enums
php think service:discover</pre>
  </main>

  <div class="docs-footer layui-text-center">MIT License · initearth</div>
</template>
