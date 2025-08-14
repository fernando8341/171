from fastapi import FastAPI, APIRouter, HTTPException, Depends
from fastapi.responses import JSONResponse
from dotenv import load_dotenv
from starlette.middleware.cors import CORSMiddleware
from motor.motor_asyncio import AsyncIOMotorClient
import os
import logging
import requests
import asyncio
from pathlib import Path
from pydantic import BaseModel, Field
from typing import List, Optional, Dict, Any
import uuid
from datetime import datetime
import json

ROOT_DIR = Path(__file__).parent
load_dotenv(ROOT_DIR / '.env')

# MongoDB connection
mongo_url = os.environ['MONGO_URL']
client = AsyncIOMotorClient(mongo_url)
db = client[os.environ['DB_NAME']]

# Create the main app without a prefix
app = FastAPI()

# Create a router with the /api prefix
api_router = APIRouter(prefix="/api")

# Configure logging
logging.basicConfig(
    level=logging.INFO,
    format='%(asctime)s - %(name)s - %(levelname)s - %(message)s'
)
logger = logging.getLogger(__name__)

# Define Models
class CNPJRequest(BaseModel):
    cnpj: str

class CNPJData(BaseModel):
    id: str = Field(default_factory=lambda: str(uuid.uuid4()))
    cnpj: str
    company_name: str
    status: str
    created_at: datetime = Field(default_factory=datetime.utcnow)
    api_source: str
    raw_data: Dict[Any, Any] = {}

class DASRequest(BaseModel):
    cnpj: str
    competencia: str  # YYYY-MM format

class StatusCheck(BaseModel):
    id: str = Field(default_factory=lambda: str(uuid.uuid4()))
    client_name: str
    timestamp: datetime = Field(default_factory=datetime.utcnow)

class StatusCheckCreate(BaseModel):
    client_name: str

# API Service Classes
class CNPJAService:
    def __init__(self):
        self.api_key = "a54ebfca-c474-4716-b418-340f0a2b1902-4b1c855c-1ee0-45bd-8564-bce8f4791b4a"
        self.base_url = "https://api.cnpja.com/office/"
    
    async def get_company_data(self, cnpj: str) -> Dict[Any, Any]:
        """Get company data from CNPJA API"""
        try:
            clean_cnpj = cnpj.replace('.', '').replace('/', '').replace('-', '')
            
            headers = {
                "Authorization": self.api_key
            }
            
            response = requests.get(
                f"{self.base_url}{clean_cnpj}",
                headers=headers,
                timeout=30
            )
            
            if response.status_code == 200:
                data = response.json()
                return {
                    "success": True,
                    "data": data,
                    "company_name": data.get('company', {}).get('name', ''),
                    "status": data.get('status', {}).get('text', ''),
                    "api_source": "cnpja"
                }
            else:
                return {
                    "success": False,
                    "error": f"API returned status {response.status_code}",
                    "api_source": "cnpja"
                }
                
        except Exception as e:
            logger.error(f"Error fetching CNPJ data: {str(e)}")
            return {
                "success": False,
                "error": str(e),
                "api_source": "cnpja"
            }

class EmitirDasMEIService:
    def __init__(self):
        self.base_url = "https://emitirdas-mei.com/api"  # Placeholder - needs real endpoint
    
    async def get_das_data(self, cnpj: str, competencia: str) -> Dict[Any, Any]:
        """Get DAS data from EmitirDas MEI API - placeholder implementation"""
        # This is a placeholder implementation
        # When you get the real API details, we'll implement this properly
        try:
            # For now, return mock data
            return {
                "success": True,
                "data": {
                    "cnpj": cnpj,
                    "competencia": competencia,
                    "valor": 67.00,  # Mock value
                    "vencimento": "20/01/2025",
                    "codigo_barras": "34191234567890123456789012345678901234567890",
                    "linha_digitavel": "34191.23456 78901.234567 89012.345678 9 01234567890"
                },
                "api_source": "emitirdas-mei",
                "message": "DAS generated successfully"
            }
        except Exception as e:
            logger.error(f"Error generating DAS: {str(e)}")
            return {
                "success": False,
                "error": str(e),
                "api_source": "emitirdas-mei"
            }

# Initialize services
cnpja_service = CNPJAService()
emitirdas_service = EmitirDasMEIService()

# Routes
@api_router.get("/")
async def root():
    return {"message": "Sistema MEI API - Gerador de DAS"}

@api_router.post("/cnpj/consultar")
async def consultar_cnpj(request: CNPJRequest):
    """Consulta dados de uma empresa pelo CNPJ"""
    try:
        # Clean CNPJ
        clean_cnpj = request.cnpj.replace('.', '').replace('/', '').replace('-', '')
        
        if len(clean_cnpj) != 14:
            raise HTTPException(status_code=400, detail="CNPJ deve ter 14 dígitos")
        
        # Get data from CNPJA API
        result = await cnpja_service.get_company_data(clean_cnpj)
        
        if result["success"]:
            # Save to database
            cnpj_data = CNPJData(
                cnpj=clean_cnpj,
                company_name=result["company_name"],
                status=result["status"],
                api_source=result["api_source"],
                raw_data=result["data"]
            )
            
            await db.cnpj_consultas.insert_one(cnpj_data.dict())
            
            return {
                "success": True,
                "data": {
                    "cnpj": clean_cnpj,
                    "company_name": result["company_name"],
                    "status": result["status"],
                    "formatted_cnpj": f"{clean_cnpj[:2]}.{clean_cnpj[2:5]}.{clean_cnpj[5:8]}/{clean_cnpj[8:12]}-{clean_cnpj[12:]}"
                }
            }
        else:
            raise HTTPException(status_code=400, detail=result["error"])
            
    except HTTPException:
        raise
    except Exception as e:
        logger.error(f"Error consulting CNPJ: {str(e)}")
        raise HTTPException(status_code=500, detail=str(e))

@api_router.post("/das/gerar")
async def gerar_das(request: DASRequest):
    """Gera DAS para MEI"""
    try:
        # Clean CNPJ
        clean_cnpj = request.cnpj.replace('.', '').replace('/', '').replace('-', '')
        
        if len(clean_cnpj) != 14:
            raise HTTPException(status_code=400, detail="CNPJ deve ter 14 dígitos")
        
        # First, get company data to validate
        cnpj_result = await cnpja_service.get_company_data(clean_cnpj)
        
        if not cnpj_result["success"]:
            raise HTTPException(status_code=400, detail="CNPJ não encontrado")
        
        # Generate DAS using EmitirDas MEI service
        das_result = await emitirdas_service.get_das_data(clean_cnpj, request.competencia)
        
        if das_result["success"]:
            # Save DAS generation to database
            das_record = {
                "id": str(uuid.uuid4()),
                "cnpj": clean_cnpj,
                "company_name": cnpj_result["company_name"],
                "competencia": request.competencia,
                "das_data": das_result["data"],
                "created_at": datetime.utcnow(),
                "api_source": das_result["api_source"]
            }
            
            await db.das_gerados.insert_one(das_record)
            
            return {
                "success": True,
                "data": das_result["data"],
                "company_info": {
                    "cnpj": f"{clean_cnpj[:2]}.{clean_cnpj[2:5]}.{clean_cnpj[5:8]}/{clean_cnpj[8:12]}-{clean_cnpj[12:]}",
                    "company_name": cnpj_result["company_name"]
                }
            }
        else:
            raise HTTPException(status_code=400, detail=das_result["error"])
            
    except HTTPException:
        raise
    except Exception as e:
        logger.error(f"Error generating DAS: {str(e)}")
        raise HTTPException(status_code=500, detail=str(e))

@api_router.get("/das/historico/{cnpj}")
async def historico_das(cnpj: str):
    """Retorna histórico de DAS gerados para um CNPJ"""
    try:
        clean_cnpj = cnpj.replace('.', '').replace('/', '').replace('-', '')
        
        # Get DAS history from database
        cursor = db.das_gerados.find({"cnpj": clean_cnpj}).sort("created_at", -1)
        das_list = await cursor.to_list(length=100)
        
        return {
            "success": True,
            "data": das_list,
            "total": len(das_list)
        }
        
    except Exception as e:
        logger.error(f"Error fetching DAS history: {str(e)}")
        raise HTTPException(status_code=500, detail=str(e))

# Legacy compatibility endpoints
@api_router.post("/status", response_model=StatusCheck)
async def create_status_check(input: StatusCheckCreate):
    status_dict = input.dict()
    status_obj = StatusCheck(**status_dict)
    _ = await db.status_checks.insert_one(status_obj.dict())
    return status_obj

@api_router.get("/status", response_model=List[StatusCheck])
async def get_status_checks():
    status_checks = await db.status_checks.find().to_list(1000)
    return [StatusCheck(**status_check) for status_check in status_checks]

# Include the router in the main app
app.include_router(api_router)

app.add_middleware(
    CORSMiddleware,
    allow_credentials=True,
    allow_origins=os.environ.get('CORS_ORIGINS', '*').split(','),
    allow_methods=["*"],
    allow_headers=["*"],
)

@app.on_event("shutdown")
async def shutdown_db_client():
    client.close()