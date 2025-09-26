#creazione classe Under25

from eta import Eta


class Under25(Eta):
   
    
    def __init__(self, id, anno_eta):
        self.id = id
        self.anno_eta = anno_eta

        super().__init__(id, anno_eta)