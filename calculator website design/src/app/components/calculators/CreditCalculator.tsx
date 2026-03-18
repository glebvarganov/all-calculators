import { useState } from 'react';

export function CreditCalculator() {
  const [amount, setAmount] = useState('');
  const [rate, setRate] = useState('');
  const [months, setMonths] = useState('');
  const [type, setType] = useState<'annuity' | 'differentiated'>('annuity');

  const calculateAnnuity = () => {
    const P = parseFloat(amount);
    const r = parseFloat(rate) / 100 / 12;
    const n = parseFloat(months);
    
    if (isNaN(P) || isNaN(r) || isNaN(n) || P <= 0 || r <= 0 || n <= 0) return null;
    
    const monthlyPayment = P * (r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
    const totalPayment = monthlyPayment * n;
    const overpayment = totalPayment - P;
    
    return {
      monthlyPayment: monthlyPayment.toFixed(2),
      totalPayment: totalPayment.toFixed(2),
      overpayment: overpayment.toFixed(2),
    };
  };

  const calculateDifferentiated = () => {
    const P = parseFloat(amount);
    const r = parseFloat(rate) / 100 / 12;
    const n = parseFloat(months);
    
    if (isNaN(P) || isNaN(r) || isNaN(n) || P <= 0 || r <= 0 || n <= 0) return null;
    
    const principalPayment = P / n;
    const firstPayment = principalPayment + (P * r);
    const lastPayment = principalPayment + (principalPayment * r);
    
    let totalPayment = 0;
    for (let i = 0; i < n; i++) {
      const remainingPrincipal = P - (principalPayment * i);
      const interestPayment = remainingPrincipal * r;
      totalPayment += principalPayment + interestPayment;
    }
    
    const overpayment = totalPayment - P;
    
    return {
      firstPayment: firstPayment.toFixed(2),
      lastPayment: lastPayment.toFixed(2),
      totalPayment: totalPayment.toFixed(2),
      overpayment: overpayment.toFixed(2),
    };
  };

  const annuityResult = type === 'annuity' ? calculateAnnuity() : null;
  const diffResult = type === 'differentiated' ? calculateDifferentiated() : null;

  return (
    <div className="bg-white rounded-2xl border border-gray-200 p-6 md:p-8">
      <h2 className="text-xl font-semibold text-gray-900 mb-6">Параметры кредита</h2>
      
      <div className="space-y-6">
        <div>
          <label className="block text-sm font-medium text-gray-700 mb-2">
            Сумма кредита (₽)
          </label>
          <input
            type="number"
            value={amount}
            onChange={(e) => setAmount(e.target.value)}
            placeholder="Например: 1000000"
            className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
          />
        </div>
        
        <div>
          <label className="block text-sm font-medium text-gray-700 mb-2">
            Процентная ставка (% годовых)
          </label>
          <input
            type="number"
            step="0.1"
            value={rate}
            onChange={(e) => setRate(e.target.value)}
            placeholder="Например: 12.5"
            className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
          />
        </div>

        <div>
          <label className="block text-sm font-medium text-gray-700 mb-2">
            Срок кредита (месяцев)
          </label>
          <input
            type="number"
            value={months}
            onChange={(e) => setMonths(e.target.value)}
            placeholder="Например: 60"
            className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
          />
        </div>

        <div>
          <label className="block text-sm font-medium text-gray-700 mb-3">
            Тип платежей
          </label>
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <button
              onClick={() => setType('annuity')}
              className={`p-4 rounded-lg border-2 transition-all text-left ${
                type === 'annuity'
                  ? 'border-blue-600 bg-blue-50'
                  : 'border-gray-200 hover:border-gray-300'
              }`}
            >
              <div className="font-semibold text-sm mb-1">Аннуитетные</div>
              <div className="text-xs text-gray-500">Равные платежи</div>
            </button>
            
            <button
              onClick={() => setType('differentiated')}
              className={`p-4 rounded-lg border-2 transition-all text-left ${
                type === 'differentiated'
                  ? 'border-blue-600 bg-blue-50'
                  : 'border-gray-200 hover:border-gray-300'
              }`}
            >
              <div className="font-semibold text-sm mb-1">Дифференцированные</div>
              <div className="text-xs text-gray-500">Убывающие платежи</div>
            </button>
          </div>
        </div>

        {annuityResult && (
          <div className="border-t border-gray-200 pt-6 space-y-4">
            <h3 className="font-semibold text-gray-900">Результаты расчета:</h3>
            
            <div className="bg-blue-50 rounded-xl p-5 border border-blue-200">
              <div className="text-sm text-blue-600 font-medium mb-1">Ежемесячный платеж</div>
              <div className="text-3xl font-bold text-blue-900">{parseFloat(annuityResult.monthlyPayment).toLocaleString('ru-RU')} ₽</div>
            </div>

            <div className="grid grid-cols-2 gap-4">
              <div className="p-4 bg-gray-50 rounded-lg">
                <div className="text-xs text-gray-600 mb-1">Переплата</div>
                <div className="text-xl font-bold text-gray-900">
                  {parseFloat(annuityResult.overpayment).toLocaleString('ru-RU')} ₽
                </div>
              </div>
              
              <div className="p-4 bg-gray-50 rounded-lg">
                <div className="text-xs text-gray-600 mb-1">Общая сумма</div>
                <div className="text-xl font-bold text-gray-900">
                  {parseFloat(annuityResult.totalPayment).toLocaleString('ru-RU')} ₽
                </div>
              </div>
            </div>
          </div>
        )}

        {diffResult && (
          <div className="border-t border-gray-200 pt-6 space-y-4">
            <h3 className="font-semibold text-gray-900">Результаты расчета:</h3>
            
            <div className="grid grid-cols-2 gap-4">
              <div className="bg-blue-50 rounded-lg p-4 border border-blue-200">
                <div className="text-xs text-blue-600 font-medium mb-1">Первый платеж</div>
                <div className="text-xl font-bold text-blue-900">
                  {parseFloat(diffResult.firstPayment).toLocaleString('ru-RU')} ₽
                </div>
              </div>

              <div className="bg-green-50 rounded-lg p-4 border border-green-200">
                <div className="text-xs text-green-600 font-medium mb-1">Последний платеж</div>
                <div className="text-xl font-bold text-green-900">
                  {parseFloat(diffResult.lastPayment).toLocaleString('ru-RU')} ₽
                </div>
              </div>
            </div>

            <div className="grid grid-cols-2 gap-4">
              <div className="p-4 bg-gray-50 rounded-lg">
                <div className="text-xs text-gray-600 mb-1">Переплата</div>
                <div className="text-xl font-bold text-gray-900">
                  {parseFloat(diffResult.overpayment).toLocaleString('ru-RU')} ₽
                </div>
              </div>
              
              <div className="p-4 bg-gray-50 rounded-lg">
                <div className="text-xs text-gray-600 mb-1">Общая сумма</div>
                <div className="text-xl font-bold text-gray-900">
                  {parseFloat(diffResult.totalPayment).toLocaleString('ru-RU')} ₽
                </div>
              </div>
            </div>
          </div>
        )}
      </div>
    </div>
  );
}
