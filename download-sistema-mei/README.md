# Sistema MEI - Arquivos Atualizados

## Arquivos incluídos neste pacote:

### Backend (FastAPI):
- `backend/server.py` - API principal atualizada
- `backend/requirements.txt` - Dependências Python
- `API_DOCUMENTATION.md` - Documentação completa

## Como usar:

1. **Instalar dependências:**
```bash
cd backend
pip install -r requirements.txt
```

2. **Configurar .env:**
Crie um arquivo `backend/.env` com:
```
MONGO_URL="mongodb://localhost:27017"
DB_NAME="mei_database"
CORS_ORIGINS="*"
```

3. **Executar:**
```bash
cd backend
uvicorn server:app --host 0.0.0.0 --port 8001
```

## APIs disponíveis:

### Base URL: http://localhost:8001/api

### Endpoints:
- `GET /` - Status da API
- `POST /cnpj/consultar` - Consultar CNPJ
- `POST /das/gerar` - Gerar DAS
- `GET /das/historico/{cnpj}` - Histórico

## Exemplo de uso:

```bash
# Consultar CNPJ
curl -X POST "http://localhost:8001/api/cnpj/consultar" \
-H "Content-Type: application/json" \
-d '{"cnpj": "11222333000181"}'

# Gerar DAS
curl -X POST "http://localhost:8001/api/das/gerar" \
-H "Content-Type: application/json" \
-d '{"cnpj": "11222333000181", "competencia": "2025-01"}'
```

## Para integrar API do emitirdas-mei.com:

No arquivo `server.py`, localize a classe `EmitirDasMEIService` (linha ~82) e atualize com os dados reais da API.

Versão: 4.0.0 - Sistema MEI Atualizado