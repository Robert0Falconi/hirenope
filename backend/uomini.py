#creazione classe Uomini

from genere import Genere


class Uomini(Genere):
   
    
    def __init__(self, id, nome):
        self.id = id
        self.nome = nome

        super().__init__(id, nome)