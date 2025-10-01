from fastapi.middleware.cors import CORSMiddleware
from server import app

app.add_middleware(
    CORSMiddleware,
    allow_origins=["http://localhost", "http://tuo-dominio.it"],  # frontend
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)
