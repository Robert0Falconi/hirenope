from fastapi import FastAPI, HTTPException
from pydantic import BaseModel, validator
import pymysql
from typing import List, Dict, Any
import logging
from contextlib import contextmanager
import os

from fastapi.middleware.cors import CORSMiddleware

app = FastAPI(title="Unemployment Data API", version="1.0.0")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],  # aggiungi il dominio del tuo frontend
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)


# Inizio Schemas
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
        import re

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


# Fine Schemas

# Inizio Database
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

DB_CONFIG = {
    "host": os.getenv("DB_HOST", "localhost"),
    "port": int(os.getenv("DB_PORT", 3306)),
    "user": os.getenv("DB_USER", "root"),
    "password": os.getenv("DB_PASSWORD", ""),
    "database": os.getenv("DB_NAME", ""),
    "charset": os.getenv("DB_CHARSET", "utf8mb4"),
}


@contextmanager
def get_db_connection():
    """Context manager per gestire le connessioni al database"""
    conn = None
    try:
        logger.info(
            f"Tento connessione a {DB_CONFIG['host']}:{DB_CONFIG['port']} come {DB_CONFIG['user']}"
        )
        conn = pymysql.connect(**DB_CONFIG)
        yield conn
    except Exception as e:
        logger.error(f"Errore connessione database: {e}")
        raise HTTPException(
            status_code=500, detail=f"Errore di connessione al database: {e}"
        )
    finally:
        if conn:
            conn.close()


# Fine Database


# Inizio Routes
@app.get("/")
def root():
    """Endpoint di benvenuto"""
    return {
        "message": "Unemployment Data API",
        "version": "1.0.0",
        "endpoints": {
            "POST /unemployment-data": "Ottieni dati sulla disoccupazione",
            "GET /health": "Controllo stato dell'API",
        },
    }


@app.get("/health")
def health_check():
    """Controllo stato dell'API e connessione database"""
    try:
        with get_db_connection() as conn:
            cursor = conn.cursor()
            cursor.execute("SELECT 1")
            cursor.fetchone()
            cursor.close()
        return {"status": "healthy", "database": "connected"}
    except Exception as e:
        logger.error(f"Health check fallito: {e}")
        raise HTTPException(status_code=503, detail="Servizio non disponibile")


@app.post("/unemployment-data", response_model=UnemploymentResponse)
def get_unemployment_data(request: UnemploymentRequest):
    """
    Ottieni dati sulla disoccupazione per paese, periodo, sesso ed età specificati.

    - **paese**: Nome del paese
    - **periodo_start**: Periodo iniziale (formato AAAA-MM)
    - **periodo_end**: Periodo finale (formato AAAA-MM)
    - **sex**: Sesso (M/F/T)
    - **age**: Fascia d'età (Y_LT25/Y25-74/TOTAL)
    """

    EU_COUNTRY = "European Union - 27 countries (from 2020)"

    query = """
        SELECT OBS_VALUE, TIME_PERIOD, `Seasonal adjustment`, `Geopolitical entity (reporting)`
        FROM data_set
        WHERE `Geopolitical entity (reporting)` IN (%s, %s, %s)
        AND TIME_PERIOD BETWEEN %s AND %s
        AND sex = %s
        AND age = %s
        AND `Unit of measure` = 'Percentage of population in the labour force'
        AND `Seasonal adjustment` = 'Unadjusted data (i.e. neither seasonally adjusted nor calendar adjusted data)'
        ORDER BY TIME_PERIOD
    """

    params = [
        request.country1,
        request.country2,
        EU_COUNTRY,
        request.periodo_start,
        request.periodo_end,
        request.sex,
        request.age,
    ]

    try:
        with get_db_connection() as conn:
            cursor = conn.cursor()
            cursor.execute(query, params)
            results = cursor.fetchall()
            cursor.close()

            if not results:
                logger.info(f"Nessun dato trovato per i parametri: {request.dict()}")
                return UnemploymentResponse(
                    success=False,
                    data=[],
                    statistics={
                        "count": 0,
                        "message": "Nessun dato trovato per il periodo specificato",
                    },
                    query_params=request,
                )

            # Elaborazione risultati
            data_list = []
            values = []

            for obs_value, time_period, seasonal_adj, country in results:
                try:
                    float_value = float(obs_value)
                    values.append(float_value)
                    data_list.append(
                        UnemploymentData(
                            obs_value=float_value,
                            time_period=time_period,
                            seasonal_adjustment=seasonal_adj,
                            country=country,
                        )
                    )
                except (ValueError, TypeError) as e:
                    logger.warning(
                        f"Valore non valido ignorato: {obs_value}, errore: {e}"
                    )
                    continue

            # Calcolo statistiche
            if values:
                statistics = {
                    "count": len(values),
                    "media": round(sum(values) / len(values), 2),
                }
            else:
                statistics = {
                    "count": 0,
                    "message": "Nessun valore numerico valido trovato",
                }

            logger.info(
                f"Query eseguita con successo. {len(data_list)} record trovati."
            )

            return UnemploymentResponse(
                success=True,
                data=data_list,
                statistics=statistics,
                query_params=request,
            )

    except Exception as e:
        logger.error(f"Errore durante l'esecuzione della query: {e}")
        raise HTTPException(
            status_code=500, detail=f"Errore interno del server: {str(e)}"
        )


@app.get("/countries")
def get_available_countries():
    """Ottieni la lista dei paesi disponibili nel database"""
    query = "SELECT DISTINCT `Geopolitical entity (reporting)` FROM data_set ORDER BY `Geopolitical entity (reporting)`"

    try:
        with get_db_connection() as conn:
            cursor = conn.cursor()
            cursor.execute(query)
            results = cursor.fetchall()
            cursor.close()

            countries = [result[0] for result in results if result[0]]

            return {"success": True, "countries": countries, "count": len(countries)}

    except Exception as e:
        logger.error(f"Errore nel recupero dei paesi: {e}")
        raise HTTPException(status_code=500, detail="Errore nel recupero dei paesi")


# Fine Routes

if __name__ == "__main__":
    import uvicorn

    uvicorn.run(app, host="0.0.0.0", port=8001)
