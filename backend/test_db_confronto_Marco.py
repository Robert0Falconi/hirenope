import pymysql

# Connessione al DB
conn = pymysql.connect(
    host="localhost",
    port=3306,
    user="root",
    password="bimbiDeCarly_yeah",
    database="hirenope_db"
)

cursor = conn.cursor()

# Input da utente
paese = input("Inserisci il paese: ")
periodoStart = input("Inserisci il periodo iniziale (AAAA-MM): ")
periodoEnd = input("Inserisci il periodo finale (AAAA-MM): ")
sex = input("Inserisci il sesso (M/F/T): ")
age = input("Inserisci l'età (Y_LT25/Y25-74/TOTAL): ")

# Query SOLO per dati grezzi (Unadjusted)
query = """
    SELECT OBS_VALUE, TIME_PERIOD, `Seasonal adjustment`
    FROM Data_set
    WHERE `Geopolitical entity (reporting)` = %s
      AND TIME_PERIOD BETWEEN %s AND %s
      AND sex = %s
      AND age = %s
      AND `Unit of measure` = 'Percentage of population in the labour force'
      AND `Seasonal adjustment` = 'Unadjusted data (i.e. neither seasonally adjusted nor calendar adjusted data)'
    ORDER BY TIME_PERIOD
"""

params = [paese, periodoStart, periodoEnd, sex, age]

cursor.execute(query, params)
results = cursor.fetchall()

if results:
    values = []
    for obs_value, time_period, seasonal_adj in results:
        values.append(float(obs_value))
        seasonal_short = seasonal_adj[:20] + "..." if len(seasonal_adj) > 20 else seasonal_adj
    # Media dei risultati sul periodo
    print(f"Media: {sum(values) / len(values):.2f}%")

else:
    print("Nessun dato trovato per il periodo specificato.")

cursor.close()
conn.close()
