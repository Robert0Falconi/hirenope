#file per rappresentazione di dati processati
import matplotlib.pyplot as plt
import logica_raccolta as lc

df = lc.df_return()

df.plot(title= 'Tasso di disoccupazione mensile')
plt.xlabel('Anno-Mese')
plt.ylabel('Tasso di disoccupazione (%)')
plt.grid(True)
plt.show()

    


