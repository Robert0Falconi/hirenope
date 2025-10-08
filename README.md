
<p align="center">
  <a href="#"><img src="https://github.com/eurix-progettomarconi/hirenope/blob/main/frontend/assets/img/HireNope_Logo.png" alt="HireNope" width="200"></a>
</p>
<p align="center">
    <em>HireNope v1.3.3 - Analisi del tasso di disoccupazione in Europa basata su dati Eurostat</em>
</p>
<p align="center">
<a href="#"><img src="https://img.shields.io/badge/version-1.3.3-blue" alt="Version"></a>
<a href="#"><img src="https://img.shields.io/badge/license-CC%20BY%204.0-green" alt="License"></a>
<a href="#"><img src="https://img.shields.io/badge/last_update-2025-red" alt="Last update"></a>
</p>

---

## Descrizione generale
HireNope è un’applicazione web che raccoglie ed elabora i dati provenienti da Eurostat relativi al tasso di disoccupazione (%) nei vari Paesi europei.  

I dati vengono aggiornati mensilmente da Eurostat a partire da Gennaio 1983; tuttavia, la disponibilità dei dati non garantisce una copertura completa per tutti i periodi e per tutti i Paesi.

Il sistema consente di effettuare confronti e visualizzazioni interattive basate su:
- **Periodi temporali**
- **Fasce d’età**
- **Genere**

L’obiettivo è fornire uno strumento chiaro, intuitivo e aggiornato per analizzare l’andamento del mercato del lavoro in Europa.

---

## Guida all’utilizzo

### 1. Prima pagina – Scelta dei Paesi
- Seleziona due Paesi europei da confrontare (**Paese A** e **Paese B**).
- Usa i menu a tendina per scegliere tra le opzioni disponibili.

> È possibile confrontare qualsiasi coppia di Paesi presenti nel database Eurostat.

### 2. Seconda pagina – Selezione del periodo
- Scegli il periodo temporale desiderato.
- I menù a tendina permettono di selezionare mesi e anni disponibili nel dataset.

### 3. Terza pagina – Filtri di ricerca
È possibile filtrare la ricerca applicando uno o più filtri:
- **Genere:** tutti / uomini / donne
- **Età:** tutti / meno di 25 anni / tra 25 e 74 anni

> Se non viene impostato alcun filtro, il sistema seleziona automaticamente tutti i generi e le fasce d’età.

### 4. Quarta pagina – Visualizzazione dei risultati
- Vengono visualizzate le percentuali del tasso di disoccupazione dei Paesi selezionati, insieme alla media europea dello stesso periodo.
- Per iniziare un nuovo confronto, clicca sul pulsante **“Confronta ancora”** per tornare alla pagina iniziale.

---

## Manuale Amministrazione

### Collegamento al repository Git
Se Git non è già installato sul tuo sistema, scaricalo e installalo seguendo le istruzioni ufficiali: [Git Downloads](https://git-scm.com/downloads).  
Apri il terminale VSCode e digita il comando:  
```bash
git clone https://github.com/eurix-progettomarconi/hirenope.git
```

### Scaricamento dati Eurostat
- Apri il link al dataset Eurostat: [Eurostat - Disoccupazione](https://ec.europa.eu/eurostat/databrowser/view/UNE_RT_M__custom_7680578/bookmark/table?lang=en&bookmarkId=2feeff57-57c9-4278-a50b-7e2279d699c2&c=1696497606157)
- Clicca su **Download** a destra della tabella.
- Seleziona i seguenti parametri:
  - File format: SDMX-CSV 2.0 (csv)  
  - Data scope: Full dataset
- Scarica ed estrai il file CSV.

### Installazione di Docker
- Visita: [Docker Desktop](https://www.docker.com/products/docker-desktop)
- Scarica e installa Docker Desktop per il tuo sistema operativo.
- Verifica l’installazione aprendo il terminale e digitando:  
```bash
docker --version
```

### Build del progetto con Docker
- Apri Docker Desktop.
- Assicurati di essere nella directory del progetto clonato.
- Per costruire le immagini e avviare i container:  
```bash
docker-compose up --build
```
- Se le immagini sono già presenti e vuoi solo avviare i container:  
```bash
docker-compose up
```
- Per fermare i container:  
```bash
docker-compose down
```

### Installazione e configurazione di DBeaver
**Installazione:**
- Vai su [DBeaver Download](https://dbeaver.io/download/)
- Scarica la versione Community per il tuo sistema operativo.
- Installa e avvia DBeaver.

**Configurazione connessione al database:**
- Nella schermata principale, clicca su **New Database Connection**.
- Seleziona **MySQL** come tipo di database.
- Inserisci:
  - Server Host: `localhost`  
  - Username: `root`  
  - Password: prelevata dal file `docker-compose.yml` (MYSQL_ROOT_PASSWORD)
- Vai su **Driver Properties** e modifica la riga `allowPublicKeyRetrieval` impostando il valore su `TRUE`.
- Clicca su **OK** per completare la connessione.

**Importazione dati CSV:**
- Seleziona la connessione appena creata.
- Click destro su **New Table → Import Data**
- Nel caso in cui il Database NON si dovesse creare in automatico:
  - Click destro su **Databases → Create New Database**, assegna un nome e clicca **OK**.
  - Click destro sul nuovo database → **Import Data**.
  - Seleziona **CSV - Import from CSV file(s)** e clicca **Next**.
  - In **Input Files**, clicca **Browse**, seleziona il file CSV Eurostat e clicca **Next**.
  - Procedi con **Proceed** e attendi l’importazione dei dati.
  - Rinominare la tabella importata `data_set`.

### Avvio dell’applicazione HireNope
- Apri il browser e naviga su: [http://0.0.0.0:8000/](http://0.0.0.0:8000/)  
- Da qui potrai accedere e utilizzare l’applicazione.

---

## Fonte dati
- **Fonte:** Eurostat  
- **Licenza dati:** Eurostat Open Data Licence – CC BY 4.0

---

## Crediti
**Autori:**  
- [Roberto Falconi](https://github.com/Robert0Falconi)  
- [Eldar Dedic](https://github.com/breama-oss)  
- [Marco Di Pasquale](https://github.com/Dipaaa05)  

**Creatività:** [Roberto Falconi](https://github.com/Robert0Falconi)

© 2025 – HireNope  
Tutti i diritti riservati. Nessuna parte di questo progetto può essere riprodotta, distribuita o utilizzata per scopi commerciali senza l’autorizzazione scritta degli autori.