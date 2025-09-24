#file per la raccolta di dati da API
import pandasdmx

def get_data(geo, sex, age, s_adj, unit, start_period, end_period):
    # Crea un client per Eurostat
    estat = pandasdmx.Request('ESTAT')

    # 1. Ottieni il dataflow per vedere se une_rt_m è disponibile
    flows_response = estat.dataflow()
    flows = flows_response.dataflow()

    # Controlla se 'une_rt_m' è presente
    if 'une_rt_m' in flows:
        print("Dataset trovato")
    else:
        print("Dataset non trovato")

    # 2. Richiedi la struttura (DSD - Data Structure Definition)
    dsd_response = estat.datastructure('une_rt_m')
    dsd = dsd_response.datastructures['une_rt_m']
    print(dsd)

    # 3. Scarica dati filtrati (es: Italia, uomini, 15-74 anni)
    data_response = estat.data(
        resource_id = 'une_rt_m',
        key = {
            'geo': geo,        # Paese
            'sex': sex,         # Sesso
            'age': age,    # Età
            's_adj': s_adj,      # Dati destagionalizzati
            'unit': unit    # Percentuale sulla popolazione attiva
        },
        params={'startPeriod': start_period, 'endPeriod': end_period}
    )

    return data_response
get_data('IT', 'M', 'Y15-74', 'SA', 'PC_ACT', '2010', '2023')