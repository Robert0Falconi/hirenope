from pydantic import BaseModel, validator
from typing import List, Dict, Any
import re

class UnemploymentRequest(BaseModel):
    country1: str
    country2: str
    periodo_start: str
    periodo_end: str
    sex: str
    age: str

    @validator("sex")
    def validate_sex(cls, v):
        if v not in ["M", "F", "T"]:
            raise ValueError("Il sesso deve essere M, F o T")
        return v

    @validator("age")
    def validate_age(cls, v):
        if v not in ["Y_LT25", "Y25-74", "TOTAL"]:
            raise ValueError("L'età deve essere Y_LT25, Y25-74 o TOTAL")
        return v

    @validator("periodo_start", "periodo_end")
    def validate_periodo(cls, v):
        if not re.match(r"^\d{4}-\d{2}$", v):
            raise ValueError("Il formato del periodo deve essere AAAA-MM")
        return v

class UnemploymentData(BaseModel):
    obs_value: float
    time_period: str
    seasonal_adjustment: str
    country: str

class UnemploymentResponse(BaseModel):
    success: bool
    data: List[UnemploymentData]
    statistics: Dict[str, Any]
    query_params: UnemploymentRequest
