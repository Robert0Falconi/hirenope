#file per rappresentazione di dati processati
import matplotlib.pyplot as plt
import test_db as tdb

df = tdb.result

df.plot()
plt.title('Tasso di disoccupazione')
plt.xlabel('Anno-Mese')
plt.ylabel('Tasso di disoccupazione (%)')
plt.grid(True)
plt.show()

    


