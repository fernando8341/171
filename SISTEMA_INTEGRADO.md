# Sistema PGMEI Integrado - Documentação

## 📋 **Visão Geral**

O sistema PGMEI foi atualizado para integrar o frontend PHP original com um backend FastAPI moderno, mantendo a interface visual que você conhece mas com APIs mais robustas e preparadas para futuras integrações.

## 🔄 **Arquitetura do Sistema**

### **Frontend (PHP)**
- **index.php** - Página inicial com formulário de CNPJ
- **emitir.php** - Tela principal após login 
- **debito.php** - Seleção de períodos e geração de DAS
- **gerar_das.php** - Página de exibição do DAS gerado

### **Backend (FastAPI)**
- **server.py** - API REST com endpoints modernos
- Integração com API cnpja.com para consulta de CNPJ
- Estrutura preparada para API emitirdas-mei.com
- Banco MongoDB para histórico de operações

## 🚀 **Fluxo de Funcionamento**

### **1. Consulta de CNPJ**
1. Usuario digita CNPJ no **index.php**
2. **emitir.php** recebe o CNPJ e chama a API FastAPI
3. API FastAPI consulta dados na cnpja.com
4. Dados da empresa são exibidos na tela

### **2. Geração de DAS**
1. Usuario acessa **debito.php** 
2. Seleciona períodos desejados
3. Clica em "Apurar/Gerar DAS"
4. Sistema chama API FastAPI para gerar DAS
5. **gerar_das.php** exibe o DAS formatado para impressão

## 🔧 **APIs Disponíveis**

### **Base URL:** `https://api-emissor-mei.preview.emergentagent.com/api`

### **Endpoints:**

**1. Consultar CNPJ**
```http
POST /cnpj/consultar
Content-Type: application/json

{
  "cnpj": "11222333000181"
}
```

**2. Gerar DAS**
```http
POST /das/gerar
Content-Type: application/json

{
  "cnpj": "11222333000181",
  "competencia": "2025-01"
}
```

**3. Histórico de DAS**
```http
GET /das/historico/11222333000181
```

## 📂 **Arquivos Principais Modificados**

### **emitir.php** - Integração com nova API
- Substituiu chamada direta para cnpja.com
- Agora usa a API FastAPI local
- Melhor tratamento de erros

### **gerar_das.php** - Novo arquivo para DAS
- Interface moderna para exibir DAS
- Integração com nova API de geração
- Pronto para impressão
- Códigos de barras e linha digitável

### **debito.php** - JavaScript atualizado
- Botão "Apurar/Gerar DAS" funcionando
- Conversão automática de períodos
- Redirecionamento para geração

## 🎯 **Próximos Passos**

### **Para integrar API emitirdas-mei.com:**

1. **Obter credenciais** da API emitirdas-mei.com
2. **Atualizar server.py** na classe `EmitirDasMEIService`
3. **Substituir dados mock** pelos dados reais da API

### **Exemplo de integração:**
```python
# Em /app/backend/server.py, linha ~82
class EmitirDasMEIService:
    def __init__(self):
        self.base_url = "https://emitirdas-mei.com/api"
        self.api_key = "SUA_CHAVE_AQUI"
    
    async def get_das_data(self, cnpj: str, competencia: str):
        # Implementar chamada real da API
```

## 🔍 **Testando o Sistema**

### **1. Via Frontend PHP:**
- Acesse: `http://seu-dominio/index.php`
- Digite um CNPJ válido
- Teste a geração de DAS

### **2. Via API diretamente:**
```bash
# Consultar CNPJ
curl -X POST "https://api-emissor-mei.preview.emergentagent.com/api/cnpj/consultar" \
-H "Content-Type: application/json" \
-d '{"cnpj": "11222333000181"}'

# Gerar DAS
curl -X POST "https://api-emissor-mei.preview.emergentagent.com/api/das/gerar" \
-H "Content-Type: application/json" \
-d '{"cnpj": "11222333000181", "competencia": "2025-01"}'
```

## 📊 **Vantagens da Nova Arquitetura**

✅ **Frontend original mantido** - Mesma interface que já conhece  
✅ **Backend moderno** - APIs REST padronizadas  
✅ **Histórico de operações** - Dados salvos no MongoDB  
✅ **Melhor tratamento de erros** - Sistema mais robusto  
✅ **Preparado para novas integrações** - Fácil adicionar novas APIs  
✅ **Logs detalhados** - Para debug e monitoramento  

## 🛠️ **Suporte**

O sistema está funcionando e pronto para uso. Para integrar novas APIs ou fazer modificações, consulte:

- **API_DOCUMENTATION.md** - Documentação completa das APIs
- **server.py** - Código fonte do backend
- Logs em `/var/log/supervisor/backend.*.log`

**Sistema atualizado e funcionando!** 🎉