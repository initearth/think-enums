const htmlEntities = {
  '&': '&amp;',
  '<': '&lt;',
  '>': '&gt;',
  '"': '&quot;',
  "'": '&#39;',
}

export function escapeHtml(value = '') {
  return String(value).replace(/[&<>"']/g, (character) => htmlEntities[character])
}

export function highlightHtml(value = '', keyword = '') {
  const text = String(value)
  const needle = keyword.trim().toLowerCase()
  if (!needle) return escapeHtml(text)

  const lower = text.toLowerCase()
  let result = ''
  let cursor = 0
  let index = lower.indexOf(needle, cursor)

  while (index >= 0) {
    result += escapeHtml(text.slice(cursor, index))
    result += `<mark>${escapeHtml(text.slice(index, index + needle.length))}</mark>`
    cursor = index + needle.length
    index = lower.indexOf(needle, cursor)
  }

  return result + escapeHtml(text.slice(cursor))
}

export function scoreSearchItem(item, keyword = '') {
  const needle = keyword.trim().toLowerCase()
  if (!needle) return 0

  const text = String(item?.text ?? '').toLowerCase()
  const link = String(item?.link ?? '').toLowerCase()
  const summary = String(item?.summary ?? '').toLowerCase()
  const section = text.split(' · ').pop()

  let score = 0
  if (text === needle) score += 100
  else if (text.startsWith(needle)) score += 60
  else if (text.includes(needle)) score += 40

  if (section === needle) score += 20
  else if (section.startsWith(needle)) score += 10

  if (link === needle) score += 30
  else if (link.includes(needle)) score += 15

  if (summary === needle) score += 20
  else if (summary.includes(needle)) score += 10

  return score
}

export function searchStatusMessage(status = 'idle', count = 0, hasKeyword = false, visibleCount = count) {
  if (status === 'error') return '搜索索引加载失败，请稍后重试'
  if (status !== 'ready') return '搜索索引加载中…'
  if (!hasKeyword) {
    return visibleCount < count
      ? `显示前 ${visibleCount} 条，共 ${count} 条文档`
      : `共 ${count} 条文档`
  }

  return count > 0 ? `找到 ${count} 条结果` : '没有找到匹配页面'
}

export function rankSearchItems(items = [], keyword = '', limit = 12) {
  const needle = keyword.trim().toLowerCase()
  if (!needle) return items.slice(0, limit)

  return items
    .map((item, index) => ({ item, index, score: scoreSearchItem(item, needle) }))
    .filter((entry) => entry.score > 0)
    .sort((a, b) => b.score - a.score || a.index - b.index)
    .slice(0, limit)
    .map((entry) => entry.item)
}
