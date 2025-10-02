from fastapi import APIRouter, HTTPException
from database import get_db_connection, logger
from schemas import UnemploymentRequest, UnemploymentResponse, UnemploymentData
from typing import List

router = APIRouter()

@router.get("/")
def root():
    return {
        "message": "Unemployment Data API",
        "version": "1.0.0",
        "endpoints": {
            "POST /unemployment-data": "Ottieni dati sulla disoccupazione",
            "GET /health": "Controllo stato dell'API",
        },
    }

@router.get("/health")
def health_check():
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

@router.post("/unemployment-data", response_model=UnemploymentResponse)
def get_unemployment_data(request: UnemploymentRequest):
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
                    logger.warning(f"Valore non valido ignorato: {obs_value}, errore: {e}")
                    continue

            statistics = (
                {"count": len(values), "media": round(sum(values) / len(values), 2)}
                if values
                else {"count": 0, "message": "Nessun valore numerico valido trovato"}
            )

            logger.info(f"Query eseguita con successo. {len(data_list)} record trovati.")

            return UnemploymentResponse(
                success=True,
                data=data_list,
                statistics=statistics,
                query_params=request,
            )

    except Exception as e:
        logger.error(f"Errore durante l'esecuzione della query: {e}")
        raise HTTPException(status_code=500, detail=f"Errore interno del server: {str(e)}")

@router.get("/countries")
def get_available_countries():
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
