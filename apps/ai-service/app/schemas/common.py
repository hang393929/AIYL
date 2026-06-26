from typing import Generic, TypeVar

from pydantic import BaseModel, Field

T = TypeVar("T")


class ApiResponse(BaseModel, Generic[T]):
    success: bool = True
    code: str = "OK"
    message: str = "操作成功"
    data: T


class SensitiveTextRequest(BaseModel):
    text: str = Field(min_length=1, max_length=5000)


class SensitiveTextResult(BaseModel):
    passed: bool
    hits: list[str]
    suggestion: str

