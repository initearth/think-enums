import assert from 'node:assert/strict'
import { readdirSync, readFileSync } from 'node:fs'
import { join, relative } from 'node:path'
import { test } from 'node:test'
import { fileURLToPath } from 'node:url'

const root = fileURLToPath(new URL('../docs/', import.meta.url))
const skippedDirectories = new Set(['.vitepress', 'dist', 'node_modules', 'public'])

function markdownFiles(directory, files = []) {
  for (const entry of readdirSync(directory, { withFileTypes: true })) {
    const path = join(directory, entry.name)
    if (entry.isDirectory()) {
      if (!skippedDirectories.has(entry.name)) markdownFiles(path, files)
      continue
    }
    if (entry.isFile() && entry.name.endsWith('.md') && entry.name !== 'README.md') files.push(path)
  }

  return files
}

test('every docs page declares a non-empty description', () => {
  const missing = []
  for (const file of markdownFiles(root)) {
    const content = readFileSync(file, 'utf8').replace(/\r\n/g, '\n')
    const end = content.startsWith('---\n') ? content.indexOf('\n---', 4) : -1
    const frontmatter = end === -1 ? '' : content.slice(4, end)
    if (/^description:\s*\S.*$/m.test(frontmatter)) continue
    missing.push(relative(root, file).replace(/\\/g, '/'))
  }

  assert.deepEqual(missing, [])
})
