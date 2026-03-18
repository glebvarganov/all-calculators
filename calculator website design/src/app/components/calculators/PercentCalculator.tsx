import { useState } from 'react';

export function PercentCalculator() {
  const [mode, setMode] = useState<'from' | 'ratio' | 'change'>('from');
  const [number, setNumber] = useState('');
  const [percent, setPercent] = useState('');
  const [number1, setNumber1] = useState('');
  const [number2, setNumber2] = useState('');

  const calculatePercentFrom = () => {
    const num = parseFloat(number);
    const perc = parseFloat(percent);
    if (isNaN(num) || isNaN(perc)) return null;
    return (num * perc / 100).toFixed(2);
  };

  const calculateRatio = () => {
    const n1 = parseFloat(number1);
    const n2 = parseFloat(number2);
    if (isNaN(n1) || isNaN(n2) || n2 === 0) return null;
    return ((n1 / n2) * 100).toFixed(2);
  };

  const calculateChange = () => {
    const n1 = parseFloat(number1);
    const n2 = parseFloat(number2);
    if (isNaN(n1) || isNaN(n2) || n1 === 0) return null;
    return (((n2 - n1) / n1) * 100).toFixed(2);
  };

  return (
    <div className="bg-white rounded-2xl border border-gray-200 p-6 md:p-8">
      <h2 className="text-xl font-semibold text-gray-900 mb-6">Выберите тип расчета</h2>
      
      {/* Mode selector */}
      <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-8">
        <button
          onClick={() => setMode('from')}
          className={`p-4 rounded-xl border-2 transition-all ${
            mode === 'from'
              ? 'border-blue-600 bg-blue-50 text-blue-900'
              : 'border-gray-200 hover:border-gray-300'
          }`}
        >
          <div className="font-semibold text-sm mb-1">Процент от числа</div>
          <div className="text-xs text-gray-500">X% от Y = ?</div>
        </button>
        
        <button
          onClick={() => setMode('ratio')}
          className={`p-4 rounded-xl border-2 transition-all ${
            mode === 'ratio'
              ? 'border-blue-600 bg-blue-50 text-blue-900'
              : 'border-gray-200 hover:border-gray-300'
          }`}
        >
          <div className="font-semibold text-sm mb-1">Процентное соотношение</div>
          <div className="text-xs text-gray-500">X это Y% от Z</div>
        </button>
        
        <button
          onClick={() => setMode('change')}
          className={`p-4 rounded-xl border-2 transition-all ${
            mode === 'change'
              ? 'border-blue-600 bg-blue-50 text-blue-900'
              : 'border-gray-200 hover:border-gray-300'
          }`}
        >
          <div className="font-semibold text-sm mb-1">Процент изменения</div>
          <div className="text-xs text-gray-500">На сколько % изменилось</div>
        </button>
      </div>

      {/* Percent from number */}
      {mode === 'from' && (
        <div className="space-y-6">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">
              Число
            </label>
            <input
              type="number"
              value={number}
              onChange={(e) => setNumber(e.target.value)}
              placeholder="Введите число"
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
            />
          </div>
          
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">
              Процент (%)
            </label>
            <input
              type="number"
              value={percent}
              onChange={(e) => setPercent(e.target.value)}
              placeholder="Введите процент"
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
            />
          </div>

          {calculatePercentFrom() !== null && (
            <div className="bg-blue-50 rounded-xl p-6 border border-blue-200">
              <div className="text-sm text-blue-600 font-medium mb-2">Результат:</div>
              <div className="text-3xl font-bold text-blue-900">{calculatePercentFrom()}</div>
              <div className="text-sm text-blue-600 mt-2">
                {percent}% от {number} = {calculatePercentFrom()}
              </div>
            </div>
          )}
        </div>
      )}

      {/* Ratio */}
      {mode === 'ratio' && (
        <div className="space-y-6">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">
              Первое число (часть)
            </label>
            <input
              type="number"
              value={number1}
              onChange={(e) => setNumber1(e.target.value)}
              placeholder="Введите первое число"
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
            />
          </div>
          
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">
              Второе число (целое)
            </label>
            <input
              type="number"
              value={number2}
              onChange={(e) => setNumber2(e.target.value)}
              placeholder="Введите второе число"
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
            />
          </div>

          {calculateRatio() !== null && (
            <div className="bg-blue-50 rounded-xl p-6 border border-blue-200">
              <div className="text-sm text-blue-600 font-medium mb-2">Результат:</div>
              <div className="text-3xl font-bold text-blue-900">{calculateRatio()}%</div>
              <div className="text-sm text-blue-600 mt-2">
                {number1} составляет {calculateRatio()}% от {number2}
              </div>
            </div>
          )}
        </div>
      )}

      {/* Change */}
      {mode === 'change' && (
        <div className="space-y-6">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">
              Начальное значение
            </label>
            <input
              type="number"
              value={number1}
              onChange={(e) => setNumber1(e.target.value)}
              placeholder="Введите начальное значение"
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
            />
          </div>
          
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-2">
              Конечное значение
            </label>
            <input
              type="number"
              value={number2}
              onChange={(e) => setNumber2(e.target.value)}
              placeholder="Введите конечное значение"
              className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
            />
          </div>

          {calculateChange() !== null && (
            <div className="bg-blue-50 rounded-xl p-6 border border-blue-200">
              <div className="text-sm text-blue-600 font-medium mb-2">Результат:</div>
              <div className="text-3xl font-bold text-blue-900">
                {parseFloat(calculateChange()!) > 0 ? '+' : ''}{calculateChange()}%
              </div>
              <div className="text-sm text-blue-600 mt-2">
                {parseFloat(calculateChange()!) > 0 ? 'Увеличение' : 'Уменьшение'} на {Math.abs(parseFloat(calculateChange()!))}%
              </div>
            </div>
          )}
        </div>
      )}
    </div>
  );
}
