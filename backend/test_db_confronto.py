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

# Query per prendere tutti i valori OBS_VALUE
query = """
    SELECT OBS_VALUE
    FROM Data_set
    WHERE `Geopolitical entity (reporting)` = %s
      AND TIME_PERIOD BETWEEN %s AND %s
      AND sex = %s
      AND age = %s
"""

cursor.execute(query, (paese, periodoStart, periodoEnd, sex, age))
results = cursor.fetchall()

# Controllo se ci sono valori
if results:
    # Converti tutti i valori in float (in caso siano stringhe)
    values = [float(val[0]) for val in results]

    # Stampa tutti i valori
    print("\nValori OBS_VALUE:")
    for val in values:
        print(val)

    # Calcola la media in Python
    media = sum(values) / len(values)
    print("\nMedia dei valori OBS_VALUE:", media)
else:
    print("Nessun dato trovato per il periodo specificato.")

cursor.close()
conn.close()
