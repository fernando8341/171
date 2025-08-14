import React, { useState, useEffect } from "react";
import "./App.css";
import { BrowserRouter, Routes, Route } from "react-router-dom";
import axios from "axios";

const BACKEND_URL = process.env.REACT_APP_BACKEND_URL;
const API = `${BACKEND_URL}/api`;

// Components
const Header = () => (
  <header className="bg-green-600 text-white p-6 shadow-lg">
    <div className="container mx-auto">
      <div className="flex items-center space-x-4">
        <img 
          src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=80&h=80&fit=crop&crop=center" 
          alt="PGMEI Logo" 
          className="w-12 h-12 rounded-lg"
        />
        <div>
          <h1 className="text-2xl font-bold">PGMEI</h1>
          <p className="text-green-100">Programa Gerador de DAS do Microempreendedor Individual</p>
        </div>
      </div>
    </div>
  </header>
);

const Footer = () => (
  <footer className="bg-gray-800 text-white p-6 mt-12">
    <div className="container mx-auto flex justify-between items-center">
      <p className="text-green-400">
        <strong>Versão: 4.0.0</strong>
      </p>
      <img 
        src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=200&h=80&fit=crop&crop=center" 
        alt="Simples Nacional" 
        className="h-12 rounded"
      />
    </div>
  </footer>
);

const LoadingSpinner = () => (
  <div className="flex justify-center items-center p-8">
    <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600"></div>
  </div>
);

const CNPJForm = ({ onSubmit, loading }) => {
  const [cnpj, setCnpj] = useState('');

  const formatCNPJ = (value) => {
    const cleanValue = value.replace(/\D/g, '');
    return cleanValue.replace(
      /(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/,
      '$1.$2.$3/$4-$5'
    );
  };

  const handleSubmit = (e) => {
    e.preventDefault();
    if (cnpj.replace(/\D/g, '').length === 14) {
      onSubmit(cnpj);
    }
  };

  const handleCNPJChange = (e) => {
    const formatted = formatCNPJ(e.target.value);
    setCnpj(formatted);
  };

  return (
    <div className="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
      <h2 className="text-xl font-bold text-gray-800 mb-6 text-center">
        Informe o número completo do CNPJ
      </h2>
      
      <form onSubmit={handleSubmit} className="space-y-4">
        <div>
          <label htmlFor="cnpj" className="block text-sm font-medium text-gray-700 mb-2">
            CNPJ completo:
          </label>
          <input
            type="text"
            id="cnpj"
            value={cnpj}
            onChange={handleCNPJChange}
            placeholder="00.000.000/0000-00"
            maxLength="18"
            className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
            disabled={loading}
            required
          />
          <p className="text-xs text-gray-500 mt-1">
            Digite apenas números ou use o formato com pontos, barras e traços
          </p>
        </div>
        
        <button
          type="submit"
          disabled={loading || cnpj.replace(/\D/g, '').length !== 14}
          className="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
        >
          {loading ? 'Consultando...' : 'Continuar'}
        </button>
      </form>
    </div>
  );
};

const CompanyInfo = ({ companyData, onGenerateDAS }) => {
  const [competencia, setCompetencia] = useState('');
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    // Set current month as default
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    setCompetencia(`${year}-${month}`);
  }, []);

  const handleGenerateDAS = async () => {
    setLoading(true);
    await onGenerateDAS(competencia);
    setLoading(false);
  };

  return (
    <div className="max-w-2xl mx-auto space-y-6">
      {/* Company Information */}
      <div className="bg-white rounded-lg shadow-md p-6">
        <h2 className="text-xl font-bold text-gray-800 mb-4">Dados da Empresa</h2>
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <span className="font-semibold text-gray-600">CNPJ:</span>
            <p className="text-gray-800">{companyData.formatted_cnpj}</p>
          </div>
          <div>
            <span className="font-semibold text-gray-600">Nome:</span>
            <p className="text-gray-800">{companyData.company_name}</p>
          </div>
        </div>
      </div>

      {/* Information Panel */}
      <div className="bg-blue-50 border-l-4 border-blue-400 p-6 rounded-lg">
        <div className="space-y-2 text-sm text-blue-800">
          <p className="text-center">
            A contagem da carência (quantidade de contribuições necessárias para ter direito aos benefícios previdenciários) 
            inicia-se a partir do <strong>PRIMEIRO PAGAMENTO EM DIA</strong>.
          </p>
          <p className="text-center">
            O MEI, mesmo sem faturamento, deve pagar mensalmente o DAS (Guia de pagamento).
          </p>
          <p className="text-center">
            Caso o DAS não tenha sido pago até a data de vencimento, o MEI deve emitir e pagar o novo DAS 
            (Guia de Pagamento) com acréscimos legais (multa e juros).
          </p>
        </div>
      </div>

      {/* DAS Generation */}
      <div className="bg-white rounded-lg shadow-md p-6">
        <h3 className="text-lg font-bold text-gray-800 mb-4">Gerar DAS</h3>
        
        <div className="space-y-4">
          <div>
            <label htmlFor="competencia" className="block text-sm font-medium text-gray-700 mb-2">
              Competência (Mês/Ano):
            </label>
            <input
              type="month"
              id="competencia"
              value={competencia}
              onChange={(e) => setCompetencia(e.target.value)}
              className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
              disabled={loading}
            />
          </div>
          
          <button
            onClick={handleGenerateDAS}
            disabled={loading || !competencia}
            className="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors font-medium"
          >
            {loading ? 'Gerando DAS...' : 'Emitir Guia de Pagamento (DAS)'}
          </button>
        </div>
      </div>
    </div>
  );
};

const DASResult = ({ dasData, companyInfo, onBack }) => {
  return (
    <div className="max-w-2xl mx-auto space-y-6">
      {/* Company Info Header */}
      <div className="bg-white rounded-lg shadow-md p-6">
        <h2 className="text-xl font-bold text-gray-800 mb-4">DAS Gerado com Sucesso</h2>
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <div>
            <span className="font-semibold text-gray-600">CNPJ:</span>
            <p className="text-gray-800">{companyInfo.cnpj}</p>
          </div>
          <div>
            <span className="font-semibold text-gray-600">Nome:</span>
            <p className="text-gray-800">{companyInfo.company_name}</p>
          </div>
        </div>
      </div>

      {/* DAS Details */}
      <div className="bg-white rounded-lg shadow-md p-6">
        <h3 className="text-lg font-bold text-gray-800 mb-4">Detalhes do DAS</h3>
        
        <div className="space-y-4">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <span className="font-semibold text-gray-600">Competência:</span>
              <p className="text-gray-800">{dasData.competencia}</p>
            </div>
            <div>
              <span className="font-semibold text-gray-600">Valor:</span>
              <p className="text-gray-800 text-lg font-bold text-green-600">
                R$ {dasData.valor ? dasData.valor.toFixed(2).replace('.', ',') : '67,00'}
              </p>
            </div>
            <div>
              <span className="font-semibold text-gray-600">Vencimento:</span>
              <p className="text-gray-800">{dasData.vencimento}</p>
            </div>
          </div>

          {/* Payment Information */}
          <div className="bg-gray-50 p-4 rounded-lg">
            <h4 className="font-semibold text-gray-800 mb-2">Informações para Pagamento</h4>
            
            <div className="space-y-2">
              <div>
                <span className="text-sm font-medium text-gray-600">Código de Barras:</span>
                <p className="font-mono text-sm bg-white p-2 rounded border break-all">
                  {dasData.codigo_barras}
                </p>
              </div>
              
              <div>
                <span className="text-sm font-medium text-gray-600">Linha Digitável:</span>
                <p className="font-mono text-sm bg-white p-2 rounded border break-all">
                  {dasData.linha_digitavel}
                </p>
              </div>
            </div>
          </div>

          {/* Actions */}
          <div className="flex flex-col sm:flex-row gap-3">
            <button
              onClick={() => window.print()}
              className="flex-1 bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors"
            >
              Imprimir DAS
            </button>
            
            <button
              onClick={onBack}
              className="flex-1 bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors"
            >
              Gerar Novo DAS
            </button>
          </div>
        </div>
      </div>

      {/* Important Notes */}
      <div className="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-lg">
        <div className="space-y-2 text-sm text-yellow-800">
          <p><strong>Atenção:</strong></p>
          <ul className="list-disc list-inside space-y-1 ml-4">
            <li>Guarde este comprovante para controle de pagamento</li>
            <li>O pagamento pode ser feito em qualquer banco, lotérica ou internet banking</li>
            <li>Em caso de atraso, será necessário gerar um novo DAS com acréscimos legais</li>
          </ul>
        </div>
      </div>
    </div>
  );
};

const Home = () => {
  const [step, setStep] = useState('form'); // 'form', 'company', 'das-result'
  const [loading, setLoading] = useState(false);
  const [companyData, setCompanyData] = useState(null);
  const [dasData, setDasData] = useState(null);
  const [error, setError] = useState('');

  const handleCNPJSubmit = async (cnpj) => {
    setLoading(true);
    setError('');
    
    try {
      const response = await axios.post(`${API}/cnpj/consultar`, {
        cnpj: cnpj
      });

      if (response.data.success) {
        setCompanyData(response.data.data);
        setStep('company');
      } else {
        setError('Erro ao consultar CNPJ. Tente novamente.');
      }
    } catch (err) {
      console.error('Error fetching company data:', err);
      setError(
        err.response?.data?.detail || 
        'Erro ao consultar CNPJ. Verifique o número informado e tente novamente.'
      );
    } finally {
      setLoading(false);
    }
  };

  const handleGenerateDAS = async (competencia) => {
    setError('');
    
    try {
      const response = await axios.post(`${API}/das/gerar`, {
        cnpj: companyData.cnpj,
        competencia: competencia
      });

      if (response.data.success) {
        setDasData(response.data.data);
        setStep('das-result');
      } else {
        setError('Erro ao gerar DAS. Tente novamente.');
      }
    } catch (err) {
      console.error('Error generating DAS:', err);
      setError(
        err.response?.data?.detail || 
        'Erro ao gerar DAS. Tente novamente.'
      );
    }
  };

  const handleBackToForm = () => {
    setStep('form');
    setCompanyData(null);
    setDasData(null);
    setError('');
  };

  return (
    <div className="min-h-screen bg-gray-100">
      <Header />
      
      <main className="container mx-auto px-4 py-12">
        {error && (
          <div className="max-w-2xl mx-auto mb-6 bg-red-50 border-l-4 border-red-400 p-4 rounded-lg">
            <div className="flex">
              <div className="ml-3">
                <p className="text-red-700">{error}</p>
              </div>
            </div>
          </div>
        )}

        {step === 'form' && (
          <CNPJForm onSubmit={handleCNPJSubmit} loading={loading} />
        )}

        {step === 'company' && companyData && (
          <CompanyInfo 
            companyData={companyData} 
            onGenerateDAS={handleGenerateDAS}
          />
        )}

        {step === 'das-result' && dasData && companyData && (
          <DASResult 
            dasData={dasData} 
            companyInfo={companyData}
            onBack={handleBackToForm}
          />
        )}

        {loading && <LoadingSpinner />}

        {/* Navigation */}
        {step !== 'form' && (
          <div className="max-w-2xl mx-auto mt-8 text-center">
            <button
              onClick={handleBackToForm}
              className="text-green-600 hover:text-green-800 underline"
            >
              Voltar ao início
            </button>
          </div>
        )}
      </main>
      
      <Footer />
    </div>
  );
};

function App() {
  useEffect(() => {
    // Test API connection on load
    const testConnection = async () => {
      try {
        const response = await axios.get(`${API}/`);
        console.log('API Connected:', response.data.message);
      } catch (e) {
        console.error('API Connection Error:', e);
      }
    };
    
    testConnection();
  }, []);

  return (
    <div className="App">
      <BrowserRouter>
        <Routes>
          <Route path="/" element={<Home />}>
            <Route index element={<Home />} />
          </Route>
        </Routes>
      </BrowserRouter>
    </div>
  );
}

export default App;