def geo_input():
    geo = input("Inserisci il codice geografico (es. IT per Italia, FR per Francia): ")
    return geo.strip().upper()

def age_input():
    age = input("Inserisci il codice età (es. Y15-74 per 15-74 anni, TOTAL per tutti): ")
    return age.strip().upper()

def sex_input():
    sex = input("Inserisci il sesso (M per maschi, F per femmine, T per totale): ")
    return sex.strip().upper()

def start_input():
    start = input("Inserisci il periodo iniziale (formato AAAA-MM, es. 2020-01): ")
    return start.strip()

def end_input():
    end = input("Inserisci il periodo finale (formato AAAA-MM, es. 2023-12): ")
    return end.strip()
