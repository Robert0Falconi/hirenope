# Creazione classe Età

from sqlalchemy import Column, Integer, String
from sqlalchemy.ext.declarative import declarative_base




# Creazione della classe Base
Base = declarative_base()

class Eta(Base):
    
    # Classe Eta mappata su una tabella chiamata 'age'

    __tablename__ = "age"
    
    id = Column(Integer, primary_key=True, autoincrement=True)
    anno_eta = Column(Integer, nullable=False)
    
    # Rappresentazione dettagliata dell'oggetto in debug
    def __repr__(self):   
        return f"<Genere(id={self.id}, nome='{self.anno_eta}')>"