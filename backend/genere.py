# Creazione classe Genere

from sqlalchemy import Column, Integer, String
from sqlalchemy.ext.declarative import declarative_base




# Creazione della classe Base
Base = declarative_base()

class Genere(Base):
    
    # Classe Genere mappata su una tabella chiamata 'genere'

    __tablename__ = "genere"
    
    id = Column(Integer, primary_key=True, autoincrement=True)
    nome = Column(String(20), nullable=False, unique=True)
    
    # Rappresentazione dettagliata dell'oggetto in debug
    def __repr__(self):   
        return f"<Genere(id={self.id}, nome='{self.nome}')>"
        
    
   
  
   
    