import { useState } from 'react';

export function IMTCalculator() {
  const [height, setHeight] = useState('');
  const [weight, setWeight] = useState('');

  const calculateIMT = () => {
    const h = parseFloat(height);
    const w = parseFloat(weight);
    if (isNaN(h) || isNaN(w) || h <= 0 || w <= 0) return null;
    const heightInMeters = h / 100;
    return (w / (heightInMeters * heightInMeters)).toFixed(1);
  };

  const getCategory = (imt: number) => {
    if (imt < 16) return { name: 'Выраженный дефицит массы тела', color: 'text-red-700', bg: 'bg-red-50', border: 'border-red-200' };
    if (imt < 18.5) return { name: 'Недостаточная масса тела', color: 'text-orange-700', bg: 'bg-orange-50', border: 'border-orange-200' };
    if (imt < 25) return { name: 'Нормальная масса тела', color: 'text-green-700', bg: 'bg-green-50', border: 'border-green-200' };
    if (imt < 30) return { name: 'Избыточная масса тела', color: 'text-yellow-700', bg: 'bg-yellow-50', border: 'border-yellow-200' };
    if (imt < 35) return { name: 'Ожирение 1 степени', color: 'text-orange-700', bg: 'bg-orange-50', border: 'border-orange-200' };
    if (imt < 40) return { name: 'Ожирение 2 степени', color: 'text-red-700', bg: 'bg-red-50', border: 'border-red-200' };
    return { name: 'Ожирение 3 степени', color: 'text-red-900', bg: 'bg-red-100', border: 'border-red-300' };
  };

  const imt = calculateIMT();
  const category = imt ? getCategory(parseFloat(imt)) : null;

  return (
    <div className="bg-white rounded-2xl border border-gray-200 p-6 md:p-8">
      <h2 className="text-xl font-semibold text-gray-900 mb-6">Рассчитайте свой ИМТ</h2>
      
      <div className="space-y-6">
        <div>
          <label className="block text-sm font-medium text-gray-700 mb-2">
            Рост (см)
          </label>
          <input
            type="number"
            value={height}
            onChange={(e) => setHeight(e.target.value)}
            placeholder="Например: 170"
            className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
          />
        </div>
        
        <div>
          <label className="block text-sm font-medium text-gray-700 mb-2">
            Вес (кг)
          </label>
          <input
            type="number"
            value={weight}
            onChange={(e) => setWeight(e.target.value)}
            placeholder="Например: 70"
            className="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
          />
        </div>

        {imt && category && (
          <div>
            <div className={`${category.bg} rounded-xl p-6 border ${category.border} mb-4`}>
              <div className="text-sm font-medium mb-2 text-gray-600">Ваш индекс массы тела:</div>
              <div className={`text-4xl font-bold ${category.color} mb-3`}>{imt}</div>
              <div className={`text-base font-semibold ${category.color}`}>{category.name}</div>
            </div>

            {/* Scale */}
            <div className="space-y-2 text-sm">
              <div className="text-gray-700 font-medium mb-3">Таблица ИМТ (ВОЗ):</div>
              <div className="flex justify-between items-center py-2 px-3 rounded-lg bg-gray-50">
                <span className="text-gray-600">Менее 16</span>
                <span className="text-gray-500">Выраженный дефицит</span>
              </div>
              <div className="flex justify-between items-center py-2 px-3 rounded-lg bg-gray-50">
                <span className="text-gray-600">16 - 18.5</span>
                <span className="text-gray-500">Недостаточная масса</span>
              </div>
              <div className="flex justify-between items-center py-2 px-3 rounded-lg bg-green-50 border border-green-200">
                <span className="text-green-700 font-medium">18.5 - 25</span>
                <span className="text-green-700 font-medium">Норма</span>
              </div>
              <div className="flex justify-between items-center py-2 px-3 rounded-lg bg-gray-50">
                <span className="text-gray-600">25 - 30</span>
                <span className="text-gray-500">Избыточная масса</span>
              </div>
              <div className="flex justify-between items-center py-2 px-3 rounded-lg bg-gray-50">
                <span className="text-gray-600">30 - 35</span>
                <span className="text-gray-500">Ожирение 1 степени</span>
              </div>
              <div className="flex justify-between items-center py-2 px-3 rounded-lg bg-gray-50">
                <span className="text-gray-600">35 - 40</span>
                <span className="text-gray-500">Ожирение 2 степени</span>
              </div>
              <div className="flex justify-between items-center py-2 px-3 rounded-lg bg-gray-50">
                <span className="text-gray-600">Более 40</span>
                <span className="text-gray-500">Ожирение 3 степени</span>
              </div>
            </div>

            <div className="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
              <p className="text-sm text-blue-900">
                <strong>Важно:</strong> ИМТ — это приблизительный показатель. Для точной оценки здоровья 
                обратитесь к врачу или диетологу.
              </p>
            </div>
          </div>
        )}
      </div>
    </div>
  );
}
