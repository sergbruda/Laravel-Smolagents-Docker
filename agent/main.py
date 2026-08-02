import os
import requests
from fastapi import FastAPI
from pydantic import BaseModel

app = FastAPI()

OLLAMA_HOST = os.getenv("OLLAMA_HOST", "http://web_ollama:11434")
OLLAMA_MODEL = os.getenv("OLLAMA_MODEL", "phi3:mini")

class PromptRequest(BaseModel):
    prompt: str

@app.post("/run")
async def run_agent(req: PromptRequest):
    try:
        response = requests.post(
            f"{OLLAMA_HOST}/api/generate",
            json={
                "model": OLLAMA_MODEL,
                "prompt": req.prompt,
                "stream": False,
                "options": {
                    "num_ctx": 2048,
                    "num_predict": 512,
                    "temperature": 0.7
                }
            },
            timeout=120
        )
        response.raise_for_status()
        data = response.json()
        return {
            "status": "ok",
            "result": data.get("response", "Нет ответа"),
            "model": OLLAMA_MODEL,
            "done": data.get("done", False)
        }
    except requests.exceptions.Timeout:
        return {"status": "error", "error": "Ollama timeout (>120s). Модель слишком медленная на CPU."}
    except Exception as e:
        return {"status": "error", "error": str(e)}

@app.get("/health")
async def health():
    return {"status": "ok", "ollama": OLLAMA_HOST, "model": OLLAMA_MODEL}
