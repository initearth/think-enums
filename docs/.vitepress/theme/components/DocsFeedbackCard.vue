<script setup>
defineProps({
  feedback: {
    type: String,
    default: '',
  },
})

const emit = defineEmits(['select'])
</script>

<template>
  <div class="layui-card docs-feedback-card">
    <div class="layui-card-header">
      阅读反馈
    </div>
    <div class="layui-card-body">
      <div class="docs-feedback">
        <span>这篇文章对你有帮助吗？</span>
        <button
          class="layui-btn layui-btn-sm"
          :class="feedback === 'yes' ? 'layui-btn-normal' : 'layui-btn-primary'"
          type="button"
          aria-label="有帮助"
          :aria-pressed="feedback === 'yes'"
          @click="emit('select', 'yes')"
        >
          👍 有帮助
        </button>
        <button
          class="layui-btn layui-btn-sm"
          :class="feedback === 'no' ? 'layui-btn-normal' : 'layui-btn-primary'"
          type="button"
          aria-label="需改进"
          :aria-pressed="feedback === 'no'"
          @click="emit('select', 'no')"
        >
          👎 需改进
        </button>
      </div>
    </div>
  </div>
</template>
