# logica_raccolta.py
import pandasdmx
import input_utente as indata

#raccolta flusso di dati da Eurostat
def get_data(geo, age, sex, start, end):
    estat = pandasdmx.Request('ESTAT')
    key = {
        'freq': 'M',
        's_adj': 'SA',
        'age': age,
        'unit': 'PC_ACT',
        'sex': sex,
        'geo': geo
    }
    params = {
        'startPeriod': start,
        'endPeriod': end
    }
    data_response = estat.data(resource_id='UNE_RT_M', key=key, params=params)
    df = data_response.to_pandas()
    return df

#raccolta dati
def df_return():
    df = get_data(indata.geo_input(), indata.age_input(), indata.sex_input(), indata.start_input(), indata.end_input())
    return df
