# API MEI - Documentação

## Base URL
```
https://api-emissor-mei.preview.emergentagent.com/api
```

## Endpoints Disponíveis

### 1. Status da API
**GET** `/`

Verifica se a API está funcionando.

**Resposta:**
```json
{
  "message": "Sistema MEI API - Gerador de DAS"
}
```

### 2. Consultar CNPJ
**POST** `/cnpj/consultar`

Consulta dados de uma empresa pelo CNPJ usando a API cnpja.com.

**Body:**
```json
{
  "cnpj": "11222333000181"
}
```

**Resposta de Sucesso:**
```json
{
  "success": true,
  "data": {
    "cnpj": "11222333000181",
    "company_name": "NOME DA EMPRESA",
    "status": "Ativa",
    "formatted_cnpj": "11.222.333/0001-81"
  }
}
```

**Resposta de Erro:**
```json
{
  "detail": "CNPJ deve ter 14 dígitos"
}
```

### 3. Gerar DAS
**POST** `/das/gerar`

Gera uma guia DAS para MEI.

**Body:**
```json
{
  "cnpj": "11222333000181",
  "competencia": "2025-01"
}
```

**Resposta de Sucesso:**
```json
{
  "success": true,
  "data": {
    "cnpj": "11222333000181",
    "competencia": "2025-01",
    "valor": 67.00,
    "vencimento": "20/01/2025",
    "codigo_barras": "34191234567890123456789012345678901234567890",
    "linha_digitavel": "34191.23456 78901.234567 89012.345678 9 01234567890"
  },
  "company_info": {
    "cnpj": "11.222.333/0001-81",
    "company_name": "NOME DA EMPRESA"
  }
}
```

### 4. Histórico de DAS
**GET** `/das/historico/{cnpj}`

Retorna o histórico de DAS gerados para um CNPJ.

**Exemplo:** `/das/historico/11222333000181`

**Resposta:**
```json
{
  "success": true,
  "data": [
    {
      "cnpj": "11222333000181",
      "company_name": "NOME DA EMPRESA",
      "competencia": "2025-01",
      "das_data": {
        "valor": 67.00,
        "vencimento": "20/01/2025",
        "codigo_barras": "...",
        "linha_digitavel": "..."
      },
      "created_at": "2025-01-15T10:30:00",
      "api_source": "emitirdas-mei"
    }
  ],
  "total": 1
}
```

## Configuração Atual

### APIs Integradas:
1. **CNPJA.com** - Para consulta de dados de CNPJ
   - API Key configurada no código
   - Endpoint: `https://api.cnpja.com/office/`

2. **EmitirDas-MEI** - Preparado para integração
   - Atualmente com dados mock
   - Estrutura pronta para receber a API real

### Banco de Dados:
- **MongoDB** local
- Collections:
  - `cnpj_consultas` - Armazena consultas de CNPJ
  - `das_gerados` - Armazena DAS gerados
  - `status_checks` - Para compatibilidade com código anterior

## Como Integrar a API do EmitirDas-MEI

No arquivo `/app/backend/server.py`, localize a classe `EmitirDasMEIService` (linha ~82) e substitua o método `get_das_data` com a implementação real da API:

```python
async def get_das_data(self, cnpj: str, competencia: str) -> Dict[Any, Any]:
    """Get DAS data from EmitirDas MEI API"""
    try:
        headers = {
            "Authorization": "Bearer SEU_TOKEN_AQUI",
            "Content-Type": "application/json"
        }
        
        payload = {
            "cnpj": cnpj,
            "competencia": competencia
        }
        
        response = requests.post(
            f"{self.base_url}/gerar-das",  # endpoint real
            headers=headers,
            json=payload,
            timeout=30
        )
        
        if response.status_code == 200:
            data = response.json()
            return {
                "success": True,
                "data": data,
                "api_source": "emitirdas-mei"
            }
        else:
            return {
                "success": False,
                "error": f"API returned status {response.status_code}",
                "api_source": "emitirdas-mei"
            }
            
    except Exception as e:
        logger.error(f"Error generating DAS: {str(e)}")
        return {
            "success": False,
            "error": str(e),
            "api_source": "emitirdas-mei"
        }
```

## Exemplos de Uso com curl

### Consultar CNPJ:
```bash
curl -X POST "https://api-emissor-mei.preview.emergentagent.com/api/cnpj/consultar" \
-H "Content-Type: application/json" \
-d '{"cnpj": "11222333000181"}'
```

### Gerar DAS:
```bash
curl -X POST "https://api-emissor-mei.preview.emergentagent.com/api/das/gerar" \
-H "Content-Type: application/json" \
-d '{"cnpj": "11222333000181", "competencia": "2025-01"}'
```

### Ver Histórico:
```bash
curl -X GET "https://api-emissor-mei.preview.emergentagent.com/api/das/historico/11222333000181"
```