#creazione classe TuttiGeneri

from genere import Genere

class TuttiGeneri(Genere):

    def __init__(self, id, nome):
        self.id = id
        self.nome = nome

        super().__init__(id, nome)
