#file per la raccolta di dati da API
import pandasdmx

def get_data(geo, age, sex, start, end):
    # Crea un client per Eurostat
    estat = pandasdmx.Request('ESTAT')

    # Scarica dati filtrati (es: Italia, uomini, 15-74 anni)
    key = {
        'freq': 'M',
        's_adj': 'SA',
        'age': age, 
        'unit': 'PC_ACT',
        'sex': sex,     
        'geo': geo
    }
    params = {
            'startPeriod': start,   # es: '2020-01'
            'endPeriod': end       # es: '2023-12'
        }
    data_response = estat.data(
        resource_id = 'UNE_RT_M',
        key = key,
        params = params
    )

    df = data_response.to_pandas()
    return df
df = get_data()
print(df)