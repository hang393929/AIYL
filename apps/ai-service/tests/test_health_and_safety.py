from fastapi.testclient import TestClient

from app.main import app


client = TestClient(app)


def test_health_check_returns_unified_response():
    response = client.get("/health")

    assert response.status_code == 200
    body = response.json()
    assert body["success"] is True
    assert body["code"] == "OK"
    assert body["data"]["service"] == "ai-service"


def test_sensitive_text_detector_flags_forbidden_terms():
    response = client.post(
        "/api/v1/safety/check-sensitive-text",
        json={"text": "本报告不能承诺治愈，也不能保证疗效。"},
    )

    assert response.status_code == 200
    data = response.json()["data"]
    assert data["passed"] is False
    assert "治愈" in data["hits"]
    assert "保证疗效" in data["hits"]

