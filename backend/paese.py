#creazione classe Paese

from sqlalchemy import Column, Integer, String
from sqlalchemy.ext.declarative import declarative_base


# Creazione della classe Base
Base = declarative_base()


class Paese(Base):
    
    #classe Paese mappata su una tabella chiamata 'paesi'

    __tablename__ = "paesi"
    
    id = Column(Integer, primary_key=True, autoincrement=True)
    sigla = Column(String(255), nullable=False)
    nome = Column(String(255), nullable=False)
    
    def __init__(self, sigla, nome):
        """
        Costruttore della classe Paese
        
        Args:
            sigla (str): Abbreviazione del nome del paese
            nome (str): Nome del paese
            
        """
        self.sigla = sigla
        self.nome = nome
        
    
    def __repr__(self):
        """
        Rappresentazione dettagliata dell'oggetto per debug
        """
        return (f"<Paese(id={self.id}, sigla='{self.sigla}, nome='{self.nome}')>")
    
    def __str__(self):
        """
        Rappresentazione user-friendly dell'oggetto
        """
        return f"{self.sigla - self.nome}"
    
    def to_dict(self):
        """
        Converte l'oggetto Paese in un dizionario
        
        Returns:
            dict: Dizionario con tutti gli attributi del paese
        """
        return {
            'id': self.id,
            'sigla': self.sigla,
            'nome': self.nome
        }
    
    def info_completa(self):
        """
        Restituisce una stringa con tutte le informazioni del paese
        
        Returns:
            str: Informazioni complete del paese
        """
        infoPaese = f"Sigla: {self.sigla}\n"
        infoPaese = f"Nome: {self.nome}\n"
        
            
        return infoPaese.strip()
    