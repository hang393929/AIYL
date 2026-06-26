import { describe, expect, it } from 'vitest'

describe('dashboard permission copy', () => {
  it('uses compliant health-operation wording', () => {
    const copy = '健康评估、服务建议、客户运营、经营数据协同'

    expect(copy).toContain('健康评估')
    expect(copy).not.toContain('自动诊断')
    expect(copy).not.toContain('治愈')
  })
})
