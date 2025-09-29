import pymysql

# Connessione al DB
conn = pymysql.connect(
    host="10.10.0.118",
    port=3306,
    user="root",
    password="bimbiDeCarly_yeah",
    database="hirenope_db"
)

cursor = conn.cursor()

# Input da utente
paese = input("Inserisci il paese (colonna 14): ")
periodo = input("Inserisci il periodo (colonna 15): ")
sex = input("Inserisci il sesso (M/F/Tutti): ")
age =  input("Inserisci l'età (Y_LT25/Y25-74/TOTAL): ")

# Query (modifica i nomi colonna e tabella reali)
query = """
    SELECT OBS_VALUE
    FROM Data_set
    WHERE `Geopolitical entity (reporting)` = %s AND TIME_PERIOD = %s AND sex = %s AND age = %s
"""

cursor.execute(query, (paese, periodo, sex, age))
result = cursor.fetchone()

if result:
    print("Valore:", result[0])
else:
    print("Nessun dato trovato.")

cursor.close()
conn.close()
