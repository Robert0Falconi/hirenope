#creazione classe Tutti

from genere import Genere

class Tutti(Genere):

    def __init__(self, id, nome):
        self.id = id
        self.nome = nome

        super().__init__(id, nome)
