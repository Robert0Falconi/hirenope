from fastapi import APIRouter, HTTPException
from schemas import UnemploymentRequest, UnemploymentResponse, UnemploymentData
from eurostat_service import EurostatService
import logging

logger = logging.getLogger(__name__)
router = APIRouter()

eurostat_service = EurostatService()

@router.get("/")
def root():
    return {
        "message": "Unemployment Data API - Eurostat Edition",
        "version": "2.0.0",
        "data_source": "Eurostat API",
        "endpoints": {
            "POST /unemployment-data": "Ottieni dati sulla disoccupazione da Eurostat",
            "GET /health": "Controllo stato dell'API",
            "GET /countries": "Lista paesi disponibili"
        },
    }

@router.get("/health")
def health_check():
    return {
        "status": "healthy",
        "data_source": "Eurostat API",
        "api_url": "https://ec.europa.eu/eurostat/api"
    }

@router.post("/unemployment-data", response_model=UnemploymentResponse)
async def get_unemployment_data(request: UnemploymentRequest):
    """
    Recupera i dati di disoccupazione dall'API Eurostat
    """
    try:
        logger.info(f"Richiesta dati per: {request.country1}, {request.country2}")
        
        # Chiamata al servizio Eurostat
        raw_data = await eurostat_service.fetch_unemployment_data(
            country1=request.country1,
            country2=request.country2,
            periodo_start=request.periodo_start,
            periodo_end=request.periodo_end,
            sex=request.sex,
            age=request.age
        )
        
        if not raw_data:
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
        
        # Converti in oggetti UnemploymentData
        data_list = []
        values = []
        
        for item in raw_data:
            try:
                data_list.append(
                    UnemploymentData(
                        obs_value=item["obs_value"],
                        time_period=item["time_period"],
                        seasonal_adjustment=item["seasonal_adjustment"],
                        country=item["country"]
                    )
                )
                values.append(item["obs_value"])
            except (ValueError, TypeError, KeyError) as e:
                logger.warning(f"Valore non valido ignorato: {item}, errore: {e}")
                continue
        
        # Calcola statistiche
        statistics = (
            {
                "count": len(values),
                "media": round(sum(values) / len(values), 2),
                "min": round(min(values), 2),
                "max": round(max(values), 2)
            }
            if values
            else {"count": 0, "message": "Nessun valore numerico valido trovato"}
        )
        
        logger.info(f"Dati recuperati con successo. {len(data_list)} record trovati.")
        
        return UnemploymentResponse(
            success=True,
            data=data_list,
            statistics=statistics,
            query_params=request,
        )
        
    except Exception as e:
        logger.error(f"Errore durante il recupero dei dati: {e}")
        raise HTTPException(
            status_code=500,
            detail=f"Errore nel recupero dei dati da Eurostat: {str(e)}"
        )

@router.get("/countries")
def get_available_countries():
    """
    Restituisce la lista dei paesi EU disponibili
    """
    countries = [
        "Austria", "Belgium", "Bulgaria", "Croatia", "Cyprus",
        "Czech Republic", "Denmark", "Estonia", "Finland", "France",
        "Germany", "Greece", "Hungary", "Ireland", "Italy",
        "Latvia", "Lithuania", "Luxembourg", "Malta", "Netherlands",
        "Poland", "Portugal", "Romania", "Slovakia", "Slovenia",
        "Spain", "Sweden"
    ]
    
    return {
        "success": True,
        "countries": sorted(countries),
        "count": len(countries),
        "note": "EU27 countries (from 2020)"
    }