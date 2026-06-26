FORBIDDEN_TERMS = {
    "自动诊断",
    "自动确诊",
    "治疗疾病",
    "医疗处方",
    "保证疗效",
    "根治",
    "治愈",
}


def check_sensitive_text(text: str) -> dict:
    hits = sorted(term for term in FORBIDDEN_TERMS if term in text)
    suggestion = "文本可进入人工审核流程" if not hits else "请改为健康评估、健康状态分析、调理建议、风险提示等合规表达"

    return {
        "passed": len(hits) == 0,
        "hits": hits,
        "suggestion": suggestion,
    }

