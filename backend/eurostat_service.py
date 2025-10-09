import httpx
import logging
from typing import Dict, List, Optional
from datetime import datetime

logger = logging.getLogger(__name__)

class EurostatService:
    BASE_URL = "https://ec.europa.eu/eurostat/api/dissemination/statistics/1.0/data"
    
    def __init__(self):
        self.timeout = 30.0
    
    async def fetch_unemployment_data(
        self,
        country1: str,
        country2: str,
        periodo_start: str,
        periodo_end: str,
        sex: str,
        age: str
    ) -> Dict:
        """
        Recupera i dati di disoccupazione dall'API Eurostat
        """
        
        # Mappa i paesi ai codici ISO
        geo_codes = self._get_country_codes([country1, country2])
        
        # Mappa il parametro age al formato Eurostat
        age_code = self._map_age_parameter(age)
        
        # Costruisci l'URL
        url = f"{self.BASE_URL}/UNE_RT_M"
        
        # Converti il formato del periodo da "2024-01" a "2024-M01"
        start_formatted = self._format_period(periodo_start)
        end_formatted = self._format_period(periodo_end)
        
        # Parametri della query usando sinceTimePeriod e untilTimePeriod
        # Questo è il modo corretto per filtrare un range di date secondo la documentazione
        params = {
            "format": "JSON",
            "lang": "EN",
            "sinceTimePeriod": start_formatted,
            "untilTimePeriod": end_formatted
        }
        
        try:
            async with httpx.AsyncClient(timeout=self.timeout) as client:
                logger.info(f"Chiamata API Eurostat: {url}")
                logger.info(f"Parametri base: {params}")
                
                response = await client.get(url, params=params)
                
                # Log della risposta per debug
                logger.info(f"Status code: {response.status_code}")
                
                if response.status_code == 400:
                    logger.error(f"Errore 400 - Response: {response.text[:500]}")
                
                response.raise_for_status()
                
                data = response.json()
                logger.info(f"Dati ricevuti da Eurostat")
                
                # Filtra i dati per i paesi richiesti
                return self._parse_and_filter_eurostat_response(
                    data, 
                    geo_codes + ["EU27_2020"],
                    sex,
                    age_code,
                    periodo_start, 
                    periodo_end
                )
                
        except httpx.TimeoutException:
            logger.error("Timeout nella chiamata all'API Eurostat")
            raise Exception("Timeout nel recupero dei dati da Eurostat")
        except httpx.HTTPStatusError as e:
            logger.error(f"Errore HTTP da Eurostat: {e.response.status_code}")
            logger.error(f"URL richiesto: {e.request.url}")
            logger.error(f"Response body: {e.response.text[:1000]}")
            raise Exception(f"Errore nell'API Eurostat: {e.response.status_code}")
        except Exception as e:
            logger.error(f"Errore nel recupero dati Eurostat: {e}")
            raise Exception(f"Errore nel recupero dei dati: {str(e)}")
    
    def _format_period(self, period: str) -> str:
        """
        Converte il formato da "2024-01" a "2024-M01"
        """
        year, month = period.split("-")
        return f"{year}-M{month}"
    
    def _map_age_parameter(self, age: str) -> str:
        """
        Mappa il parametro age al formato Eurostat
        """
        age_mapping = {
            "Y_LT25": "Y_LT25",
            "Y25-74": "Y25-74", 
            "TOTAL": "TOTAL"
        }
        return age_mapping.get(age, "TOTAL")
    
    def _get_country_codes(self, countries: List[str]) -> List[str]:
        """
        Mappa i nomi dei paesi ai codici ISO usati da Eurostat
        """
        country_mapping = {
            "Italy": "IT",
            "Germany": "DE",
            "France": "FR",
            "Spain": "ES",
            "Portugal": "PT",
            "Greece": "EL",
            "Netherlands": "NL",
            "Belgium": "BE",
            "Austria": "AT",
            "Poland": "PL",
            "Romania": "RO",
            "Czech Republic": "CZ",
            "Czechia": "CZ",
            "Hungary": "HU",
            "Sweden": "SE",
            "Denmark": "DK",
            "Finland": "FI",
            "Slovakia": "SK",
            "Ireland": "IE",
            "Croatia": "HR",
            "Lithuania": "LT",
            "Slovenia": "SI",
            "Latvia": "LV",
            "Estonia": "EE",
            "Cyprus": "CY",
            "Luxembourg": "LU",
            "Malta": "MT",
            "Bulgaria": "BG",
            "European Union - 27 countries (from 2020)": "EU27_2020",
        }
        
        codes = []
        for country in countries:
            code = country_mapping.get(country, country)
            codes.append(code)
        
        return codes
    
    def _parse_and_filter_eurostat_response(
        self, 
        data: Dict,
        target_geo_codes: List[str],
        sex: str,
        age: str,
        periodo_start: str, 
        periodo_end: str
    ) -> List[Dict]:
        """
        Parsing della risposta JSON di Eurostat e filtraggio per paesi specifici
        """
        result = []
        
        if "value" not in data or "dimension" not in data:
            logger.warning("Struttura dati Eurostat non valida")
            return result
        
        values = data["value"]
        dimensions = data["dimension"]
        sizes = data.get("size", [])
        
        # Ottieni gli ID delle dimensioni
        dim_ids = data.get("id", [])
        
        # Trova gli indici delle dimensioni
        try:
            unit_idx = dim_ids.index("unit") if "unit" in dim_ids else None
            s_adj_idx = dim_ids.index("s_adj") if "s_adj" in dim_ids else None
            sex_idx = dim_ids.index("sex") if "sex" in dim_ids else None
            age_idx = dim_ids.index("age") if "age" in dim_ids else None
            geo_idx = dim_ids.index("geo") if "geo" in dim_ids else None
            time_idx = dim_ids.index("time") if "time" in dim_ids else None
        except ValueError as e:
            logger.error(f"Errore nel trovare gli indici delle dimensioni: {e}")
            return result
        
        # Ottieni le categorie
        unit_cat = dimensions.get("unit", {}).get("category", {})
        s_adj_cat = dimensions.get("s_adj", {}).get("category", {})
        sex_cat = dimensions.get("sex", {}).get("category", {})
        age_cat = dimensions.get("age", {}).get("category", {})
        geo_cat = dimensions.get("geo", {}).get("category", {})
        time_cat = dimensions.get("time", {}).get("category", {})
        
        # Mappa codici a labels
        geo_labels = geo_cat.get("label", {})
        time_labels = time_cat.get("label", {})
        
        # Mappa indici a codici
        unit_idx_map = {v: k for k, v in unit_cat.get("index", {}).items()}
        s_adj_idx_map = {v: k for k, v in s_adj_cat.get("index", {}).items()}
        sex_idx_map = {v: k for k, v in sex_cat.get("index", {}).items()}
        age_idx_map = {v: k for k, v in age_cat.get("index", {}).items()}
        geo_idx_map = {v: k for k, v in geo_cat.get("index", {}).items()}
        time_idx_map = {v: k for k, v in time_cat.get("index", {}).items()}
        
        # Itera sui valori
        for key_str, value in values.items():
            if value is None:
                continue
            
            key = int(key_str)
            
            # Calcola gli indici multidimensionali
            indices = []
            remaining = key
            for i in range(len(sizes) - 1, -1, -1):
                indices.insert(0, remaining % sizes[i])
                remaining //= sizes[i]
            
            # Estrai i codici per ogni dimensione
            geo_code = geo_idx_map.get(indices[geo_idx]) if geo_idx is not None else None
            time_code = time_idx_map.get(indices[time_idx]) if time_idx is not None else None
            sex_code = sex_idx_map.get(indices[sex_idx]) if sex_idx is not None else None
            age_code = age_idx_map.get(indices[age_idx]) if age_idx is not None else None
            s_adj_code = s_adj_idx_map.get(indices[s_adj_idx]) if s_adj_idx is not None else None
            unit_code = unit_idx_map.get(indices[unit_idx]) if unit_idx is not None else None
            
            # Filtra per i paesi target, sex, age, s_adj e unit
            if (geo_code in target_geo_codes and 
                sex_code == sex and 
                age_code == age and
                s_adj_code == "NSA" and
                unit_code == "PC_ACT"):
                
                geo_label = geo_labels.get(geo_code, geo_code)
                
                # Converti il formato del periodo da 2024-M01 a 2024-01
                formatted_period = time_code.replace("-M", "-") if time_code else ""
                
                # Verifica che il periodo sia nel range richiesto
                if periodo_start <= formatted_period <= periodo_end:
                    result.append({
                        "obs_value": float(value),
                        "time_period": formatted_period,
                        "seasonal_adjustment": "Unadjusted data (i.e. neither seasonally adjusted nor calendar adjusted data)",
                        "country": geo_label,
                        "geo_code": geo_code
                    })
        
        logger.info(f"Parsed e filtrati {len(result)} records da Eurostat")
        return result