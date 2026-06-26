from pydantic_settings import BaseSettings, SettingsConfigDict


class Settings(BaseSettings):
    app_name: str = "healthcare-operations-ai-service"
    environment: str = "local"
    postgres_host: str = "localhost"
    postgres_db: str = "healthcare_ai"
    postgres_user: str = "healthcare_ai"
    postgres_password: str = "healthcare_ai_secret"
    redis_host: str = "localhost"

    model_config = SettingsConfigDict(env_file=".env", env_file_encoding="utf-8", extra="ignore")


settings = Settings()

