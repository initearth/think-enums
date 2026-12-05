export const sideGroupIcons = ['layui-icon-home', 'layui-icon-component', 'layui-icon-util', 'layui-icon-app']

export const sideIconMap = {
  开始使用: 'layui-icon-home',
  核心能力: 'layui-icon-component',
  API: 'layui-icon-util',
  帮助与资源: 'layui-icon-app',
  项目信息: 'layui-icon-read',
}

export function sideIcon(text, index = 0) {
  return sideIconMap[text] ?? sideGroupIcons[index % sideGroupIcons.length]
}

export function isGroupExpanded(group, expanded = {}) {
  return Boolean(group.items?.length) && expanded[group.text] !== false
}

export function isSubgroupExpanded(group, item, expanded = {}) {
  return Boolean(item.items?.length) && expanded[`${group.text}/${item.text}`] !== false
}

export function isActive(link = '', path = '/') {
  return path === link || (link !== '/' && path.startsWith(`${link}/`))
}
