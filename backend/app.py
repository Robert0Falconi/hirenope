import os
from flask import Flask, request, jsonify
from flask_cors import CORS
import pymysql
from datetime import datetime
from dotenv import load_dotenv

# carica .env
load_dotenv()

app = Flask(__name__)

# Config CORS: usa FRONTEND_ORIGIN per limitare l'origine in sviluppo,
# se poi usi reverse-proxy non è necessario
frontend_origin = os.getenv("FRONTEND_ORIGIN")
if frontend_origin:
    CORS(app, origins=[frontend_origin])
else:
    CORS(app)  # attenzione: permette tutte le origini

DB_CONFIG = {
    "host": os.getenv("DB_HOST", "localhost"),
    "port": int(os.getenv("DB_PORT", 3306)),
    "user": os.getenv("DB_USER", "root"),
    "password": os.getenv("DB_PASSWORD", ""),
    "database": os.getenv("DB_NAME", "hirenope_db"),
    "charset": "utf8mb4",
    "cursorclass": pymysql.cursors.DictCursor
}

def month_range(start_year, start_month, end_year, end_month, out_format="YYYY-MM"):
    res = []
    y, m = start_year, start_month
    while (y < end_year) or (y == end_year and m <= end_month):
        if out_format == "YYYYMM":
            res.append(f"{y:04d}{m:02d}")
        else:
            res.append(f"{y:04d}-{m:02d}")
        m += 1
        if m == 13:
            m = 1
            y += 1
    return res

@app.route("/get-unemployment-rate", methods=["POST"])
def get_unemployment_rate():
    # accetta JSON o form urlencoded
    data = {}
    if request.is_json:
        data = request.get_json()
    else:
        data = request.form.to_dict()

    # Campi previsti (dal frontend)
    c1 = data.get("country1")
    c2 = data.get("country2")
    try:
        sm = int(data.get("start_month"))
        sy = int(data.get("start_year"))
        em = int(data.get("end_month"))
        ey = int(data.get("end_year"))
    except Exception:
        return jsonify({"error": "Parametri periodo mancanti o non validi"}), 400

    sex = data.get("sex", "T")
    age = data.get("age", "TOTAL")

    periods = month_range(sy, sm, ey, em)  # YYYY-MM
    if not periods:
        return jsonify({"error": "Intervallo periodi vuoto"}), 400

    # query
    placeholders_periods = ",".join(["%s"] * len(periods))
    sql = f"""
        SELECT `Geopolitical entity (reporting)` AS country,
               TIME_PERIOD,
               OBS_VALUE
        FROM Data_set
        WHERE `Geopolitical entity (reporting)` IN (%s, %s)
          AND TIME_PERIOD IN ({placeholders_periods})
          AND sex = %s
          AND age = %s
    """
    params = [c1, c2] + periods + [sex, age]

    try:
        conn = pymysql.connect(**DB_CONFIG)
        with conn.cursor() as cur:
            cur.execute(sql, tuple(params))
            rows = cur.fetchall()
    except Exception as e:
        return jsonify({"error": f"DB error: {str(e)}"}), 500
    finally:
        try:
            conn.close()
        except:
            pass

    lookup = {(r["country"], r["TIME_PERIOD"]): r["OBS_VALUE"] for r in rows}

    dati_paese_A = []
    dati_paese_B = []
    matches = []
    for p in periods:
        v1 = lookup.get((c1, p))
        v2 = lookup.get((c2, p))
        dati_paese_A.append({"period": p, "value": v1})
        dati_paese_B.append({"period": p, "value": v2})
        matches.append({"period": p, "value_A": v1, "value_B": v2})

    # media semplice (tutti i valori numerici presenti)
    numeric = []
    for m in matches:
        for key in ("value_A", "value_B"):
            try:
                numeric.append(float(m[key]))
            except Exception:
                pass
    eu_mean = sum(numeric) / len(numeric) if numeric else None

    return jsonify({
        "dati_paese_A": dati_paese_A,
        "dati_paese_B": dati_paese_B,
        "matches": matches,
        "eu_mean": eu_mean
    }), 200

if __name__ == "__main__":
    host = os.getenv("API_HOST", "127.0.0.1")
    port = int(os.getenv("API_PORT", 5000))
    app.run(host=host, port=port, debug=True)
