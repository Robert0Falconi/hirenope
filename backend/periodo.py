#creazione classe periodo

from sqlalchemy import Column, Integer, String, create_engine, text
from sqlalchemy.ext.declarative import declarative_base
from sqlalchemy.orm import sessionmaker
import pymysql

# Creazione del motore SQLAlchemy
engine = create_engine("mysql+pymysql://root:mysql-pwd@localhost:33060/small_library")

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
    print("Connessione al database eurostat...")
    test_connection()
    print("\nElenco tabelle:")
    show_tables()


# Creazione della classe Base
Base = declarative_base()

class Periodo(Base):
    
    #classe Periodo mappata su una tabella chiamata 'periodo di tempo'

    __tablename__ = "periodo di tempo"
    
    id = Column(Integer, primary_key=True, autoincrement=True)
    nome = Column(Integer, nullable=False, unique=True)
    
    
    def __init__(self, nome):
        """
        Costruttore della classe Periodo
        
        Args:
            anno (str): l'anno interessato dall'utente
            mese (str): il mese interessato dall'utente
            """
        self.nome = nome

    def __repr__(self):
        """
        Rappresentazione dettagliata dell'oggetto per debug
        """
        return (f"<Periodo(id={self.id}, nome='{self.nome}')>")
    
    


    
      