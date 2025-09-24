#creazione classe Genere

from sqlalchemy import Column, Integer, String
from sqlalchemy.ext.declarative import declarative_base

# Creazione della classe Base
Base = declarative_base()

class Genere(Base):
    
    #classe Genere mappata su una tabella chiamata 'genere'

    __tablename__ = "genere"
    
    id = Column(Integer, primary_key=True, autoincrement=True)
    tutti = Column(String(255), nullable=False, unique=True)
    uomini = Column(String(255), nullable=False)
    donne = Column(String(255), nullable=False)
    
    def __init__(self, nome, popolazione, superficie=None):
        """
        Costruttore della classe Paese
        
        Args:
            nome (str): Nome del paese
            popolazione (str): Popolazione del paese
            superficie (int, optional): Superficie del paese
        """
        self.nome = nome
        self.popolazione = popolazione
        self.superficie = superficie
        
    
    def __repr__(self):
        """
        Rappresentazione dettagliata dell'oggetto per debug
        """
        return (f"<Paese(id={self.id}, nome='{self.nome}', "
                f"popolazione='{self.popolazione}', superficie='{self.superficie}')>")
    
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
            'popolazione': self.popolazione,
            'superficie': self.superficie
        }
    
    def info_completa(self):
        """
        Restituisce una stringa con tutte le informazioni del paese
        
        Returns:
            str: Informazioni complete del paese
        """
        infoPaese = f"Nome: {self.nome}\n"
        infoPaese += f"Popolazione: {self.popolazione}\n"
        
        if self.superficie:
            infoPaese += f"Superficie: {self.superficie}\n"
            
        return infoPaese.strip()