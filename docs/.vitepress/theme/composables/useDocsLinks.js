export function useDocsLinks(site) {
  function isExternal(path = '') {
    return /^(https?:)?\/\//.test(path)
  }

  function withBase(path = '') {
    if (isExternal(path)) return path
    const base = site.value?.base || '/'
    if (path.startsWith(base)) return path
    return `${base.replace(/\/$/, '')}/${path.replace(/^\//, '')}`
  }

  function externalAttrs(link = '') {
    return isExternal(link) ? ' target="_blank" rel="noopener noreferrer"' : ''
  }

  return { isExternal, withBase, externalAttrs }
}
