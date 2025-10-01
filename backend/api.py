from fastapi import FastAPI, Query

app = FastAPI()

@app.get("/hello")
def say_hello_get(message: str = Query(None, description="Your input message")):
    # Read-only: just returns a fixed greeting, ignoring the input
    return {"reply": "Hello from GET! This is a read-only endpoint."}

@app.post("/hello")
def say_hello_post(msg: dict):
    # Responds with the message sent
    message = msg.get("message", "")
    return {"reply": f"Hello! You said (POST): {message}"}
