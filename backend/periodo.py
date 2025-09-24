#creazione classe periodo

from sqlalchemy import Column, Integer, String
from sqlalchemy.ext.declarative import declarative_base

# Creazione della classe Base
Base = declarative_base()

class Periodo(Base):
    
    #classe Periodo mappata su una tabella chiamata 'periodo di tempo'

    __tablename__ = "periodo di tempo"
    
    id = Column(Integer, primary_key=True, autoincrement=True)
    anno = Column(Integer, nullable=False)
    mese = Column(Integer, nullable=False)
    
    def __init__(self, anno, mese):
        """
        Costruttore della classe Periodo
        
        Args:
            anno (str): l'anno interessato dall'utente
            mese (str): il mese interessato dall'utente
            """
        self.anno = anno
        self.mese = mese

    def __repr__(self):
        """
        Rappresentazione dettagliata dell'oggetto per debug
        """
        return (f"<Periodo(id={self.id}, anno='{self.anno}', "
                f"mese='{self.mese}')>")
    
    def __str__(self):
        """
        Rappresentazione user-friendly dell'oggetto
        """
        return f"{self.anno - self.mese}"
    
    def to_dict(self):
        """
        Converte l'oggetto Periodo in un dizionario
        
        Returns:
            dict: Dizionario con tutti gli attributi del periodo
        """
        return {
            'id': self.id,
            'anno': self.anno,
            'mese': self.mese,
        }
    def info_completa(self):
        """
        Restituisce una stringa con tutte le informazioni del periodo
        
        Returns:
            str: Informazioni complete del periodo
        """
        infoPeriodo = f"Anno: {self.anno}\n"
        infoPeriodo += f"Mese: {self.mese}\n"
            
        return infoPeriodo.strip()

    
      