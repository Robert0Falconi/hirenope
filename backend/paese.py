#creazione classe Paese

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

class Paese(Base):
    
    #classe Paese mappata su una tabella chiamata 'paesi'

    __tablename__ = "paesi"
    
    id = Column(Integer, primary_key=True, autoincrement=True)
    nome = Column(String(255), nullable=False)
    
    def __init__(self, nome):
        """
        Costruttore della classe Paese
        
        Args:
            nome (str): Nome del paese
            
        """
        self.nome = nome
        
    
    def __repr__(self):
        """
        Rappresentazione dettagliata dell'oggetto per debug
        """
        return (f"<Paese(id={self.id}, nome='{self.nome}')>")
    
    def __str__(self):
        """
        Rappresentazione user-friendly dell'oggetto
        """
        return f"{self.nome}"
    
    def to_dict(self):
        """
        Converte l'oggetto Paese in un dizionario
        
        Returns:
            dict: Dizionario con tutti gli attributi del paese
        """
        return {
            'id': self.id,
            'nome': self.nome,
        }
    
    def info_completa(self):
        """
        Restituisce una stringa con tutte le informazioni del paese
        
        Returns:
            str: Informazioni complete del paese
        """
        infoPaese = f"Nome: {self.nome}\n"
        
            
        return infoPaese.strip()
    