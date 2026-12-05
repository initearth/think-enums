import assert from 'node:assert/strict'
import test from 'node:test'
import { evaluateAudit } from '../tools/check-npm-audit.mjs'

const now = new Date('2026-12-05T00:00:00.000Z')
const known = {
  id: 'GHSA-TEST-0000-0000',
  package: 'dev-tool',
  severity: 'high',
  reason: '测试夹具：仅影响开发期。',
  reviewedAt: '2026-12-05',
  expiresAt: '2027-03-05',
}
const allowlist = { version: 1, entries: [known] }

function makeReport({ advisories = [known], fixAvailable = false } = {}) {
  const vulnerabilities = {}

  for (const item of advisories) {
    const key = item.package
    vulnerabilities[key] ??= {
      severity: item.severity,
      isDirect: true,
      fixAvailable,
      via: [],
    }
    vulnerabilities[key].via.push({
      source: 1,
      name: item.package,
      title: item.id,
      url: `https://github.com/advisories/${item.id.toLowerCase()}`,
      severity: item.severity,
      range: '<=1.0.0',
    })
  }

  return {
    metadata: { vulnerabilities: { total: advisories.length } },
    vulnerabilities,
  }
}

test('accepts an allowed advisory without warnings', () => {
  const result = evaluateAudit(makeReport(), allowlist, now)

  assert.deepEqual(result.errors, [])
  assert.deepEqual(result.warnings, [])
  assert.equal(result.allowed.length, 1)
  assert.ok(result.allowed[0].includes(known.id))
})

test('fails on an unlisted high advisory', () => {
  const result = evaluateAudit(makeReport({
    advisories: [
      known,
      { id: 'GHSA-NEW-HIGH-0001', package: 'other-tool', severity: 'high' },
    ],
  }), allowlist, now)

  assert.ok(result.errors.some((message) => message.includes('GHSA-NEW-HIGH-0001') && message.includes('高危公告')))
})

test('warns but passes on an unlisted moderate advisory', () => {
  const result = evaluateAudit(makeReport({
    advisories: [
      known,
      { id: 'GHSA-NEW-MOD-0002', package: 'other-tool', severity: 'moderate' },
    ],
  }), allowlist, now)

  assert.deepEqual(result.errors, [])
  assert.ok(result.warnings.some((message) => message.includes('GHSA-NEW-MOD-0002')))
})

test('strict warnings fails on an unlisted moderate advisory', () => {
  const result = evaluateAudit(makeReport({
    advisories: [
      known,
      { id: 'GHSA-NEW-MOD-0002', package: 'other-tool', severity: 'moderate' },
    ],
  }), allowlist, now, { strictWarnings: true })

  assert.ok(result.errors.some((message) => message.includes('GHSA-NEW-MOD-0002') && message.includes('中危公告')))
  assert.deepEqual(result.warnings, [])
  assert.equal(result.status, 'FAILED')
})

test('audit result distinguishes OK from OK-with-warnings', () => {
  const clean = evaluateAudit(makeReport(), allowlist, now)
  const warned = evaluateAudit(makeReport({
    advisories: [
      known,
      { id: 'GHSA-NEW-MOD-0002', package: 'other-tool', severity: 'moderate' },
    ],
  }), allowlist, now)

  assert.equal(clean.status, 'OK')
  assert.equal(warned.status, 'OK-with-warnings')
})

test('fails when an allowed advisory gains a fix', () => {
  const result = evaluateAudit(makeReport({ fixAvailable: true }), allowlist, now)

  assert.ok(result.errors.some((message) => message.includes('已有可用修复')))
})

test('fails on stale and expired allowlist entries', () => {
  const stale = evaluateAudit(makeReport({ advisories: [] }), allowlist, now)
  assert.ok(stale.errors.some((message) => message.includes('过期未使用')))

  const expired = evaluateAudit(makeReport(), allowlist, new Date('2027-03-06T00:00:00.000Z'))
  assert.ok(expired.errors.some((message) => message.includes('到期')))
})

test('fails on future or inconsistent review dates', () => {
  const future = evaluateAudit(
    makeReport(),
    { version: 1, entries: [{ ...known, reviewedAt: '2026-12-06' }] },
    now,
  )
  assert.ok(future.errors.some((message) => message.includes('未来日期')))

  const inconsistent = evaluateAudit(
    makeReport(),
    { version: 1, entries: [{ ...known, expiresAt: '2026-12-01' }] },
    now,
  )
  assert.ok(inconsistent.errors.some((message) => message.includes('晚于 expiresAt')))
})
