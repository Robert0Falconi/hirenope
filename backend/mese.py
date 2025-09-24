#creazione classe Mese

from periodo import Periodo


class Mese(Periodo):
   
    
    def __init__(self, id, nome):
        self.id = id
        self.nome = nome

        super().__init__(id, nome)