from sqlalchemy import create_engine, text
from sqlalchemy.orm import sessionmaker
from sqlalchemy.ext.declarative import declarative_base
import pymysql


# Creazione del motore SQLAlchemy
engine = create_engine("mysql+pymysql://root:mysql-pwd@localhost:33060/database")

# Creazione della sessione
Session = sessionmaker(bind=engine)
session = Session()

# Test di connessione
def test_connection():
    # Eseguire una query semplice per testare la connessione
    result = session.execute(text("SELECT VERSION()"))
    version = result.fetchone()
    print(f"Connesso a MySQL versione: {version[0]}")

# Esempio di query al database
def show_tables():
    result = session.execute(text("SHOW TABLES"))
    tables = result.fetchall()
    print("Tabelle nel database:")
    for table in tables:
        print(f"- {table[0]}")

# Funzione principale
def main():
    print("Connessione al database...")
    test_connection()
    print("\nElenco tabelle:")
    show_tables()
    
    #qua ci vuole l'istanza della classe oggetto
    
    Base = declarative_base()

    Base.metadata.create_all(engine)

    session.add()
    session.commit()




    # Chiusura della sessione
    session.close()
    print("\nConnessione chiusa.")

if __name__ == "__main__":
    main()