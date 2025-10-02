import pymysql
import os
import logging
from contextlib import contextmanager
from fastapi import HTTPException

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
    conn = None
    try:
        logger.info(f"Tento connessione a {DB_CONFIG['host']}:{DB_CONFIG['port']} come {DB_CONFIG['user']}")
        conn = pymysql.connect(**DB_CONFIG)
        yield conn
    except Exception as e:
        logger.error(f"Errore connessione database: {e}")
        raise HTTPException(status_code=500, detail=f"Errore di connessione al database: {e}")
    finally:
        if conn:
            conn.close()
