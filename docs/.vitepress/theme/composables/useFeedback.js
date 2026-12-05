import { ref } from 'vue'

export function useFeedback({ page, currentPath, toast }) {
  const feedback = ref('')

  function sendFeedback(value) {
    feedback.value = value
    const title = `[文档反馈] ${page.value?.title || currentPath.value}`
    const body = [
      `页面：${currentPath.value}`,
      `反馈：${value === 'yes' ? 'yes' : 'no'}`,
      '',
      '补充说明：',
    ].join('\n')
    const url = `https://github.com/initearth/think-enums/issues/new?title=${encodeURIComponent(title)}&body=${encodeURIComponent(body)}`
    const opened = window.open(url, '_blank', 'noopener,noreferrer')
    if (!opened) toast('请手动打开 GitHub Issues 页面提交反馈')
  }

  function resetFeedback() {
    feedback.value = ''
  }

  return { feedback, sendFeedback, resetFeedback }
}
