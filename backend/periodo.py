#creazione classe periodo

from sqlalchemy import Column, Integer, String
from sqlalchemy.ext.declarative import declarative_base


# Creazione della classe Base
Base = declarative_base()

class Periodo(Base):
    
    #classe Periodo mappata su una tabella chiamata 'periodo di tempo'

    __tablename__ = "periodo di tempo"
    
    id = Column(Integer, primary_key=True, autoincrement=True)
    nome = Column(String, nullable=False, unique=True)
    
    
    def __init__(self, nome):
        """
        Costruttore della classe Periodo
        
        Args:
            nome (str): il nome del periodo di tempo
            """
        self.nome = nome

    def __repr__(self):
        """
        Rappresentazione dettagliata dell'oggetto per debug
        """
        return (f"<Periodo(id={self.id}, nome='{self.nome}')>")
    
    


    
      