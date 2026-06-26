from fastapi import APIRouter

from app.core.config import settings
from app.schemas.common import ApiResponse, SensitiveTextRequest, SensitiveTextResult
from app.services.safety import check_sensitive_text

router = APIRouter()


@router.get("/health", response_model=ApiResponse[dict])
def health() -> ApiResponse[dict]:
    return ApiResponse(data={"service": "ai-service", "status": "ok", "app_name": settings.app_name})


@router.post("/api/v1/safety/check-sensitive-text", response_model=ApiResponse[SensitiveTextResult])
def check_text(payload: SensitiveTextRequest) -> ApiResponse[SensitiveTextResult]:
    return ApiResponse(data=SensitiveTextResult(**check_sensitive_text(payload.text)))

