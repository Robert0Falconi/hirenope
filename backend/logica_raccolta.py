# logica_raccolta.py
import pandasdmx
from input_utente import geo_input, age_input, sex_input, start_input, end_input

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

# Input dall'utente
geo = geo_input()
age = age_input()
sex = sex_input()
start = start_input()
end = end_input()

# Raccolta dati
df = get_data(geo, age, sex, start, end)
print(df)
