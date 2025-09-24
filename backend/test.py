# Esplora le dimensioni del dataset
import pandasdmx

# Crea un client per Eurostat
estat = pandasdmx.Request('ESTAT')

#ottieni il dataflow
flows_response = estat.dataflow('UNE_RT_M')
flow = flows_response.dataflow['UNE_RT_M']

# Ottieni la struttura (DataStructureDefinition)
dsd = flow.structure

for dim in dsd.dimensions.components:
    print(dim.id)

    if dim.id == 'age':
        age_dim = dim
        print(f"Codici validi per AGE (dimension {age_dim.id}):")
        codelist_id = age_dim.local_representation.enumerated.id
        codelist = flows_response.codelist[codelist_id]
        for code in codelist:
            print(code.id)
    else:
        print("Dimensione 'age' non trovata.")