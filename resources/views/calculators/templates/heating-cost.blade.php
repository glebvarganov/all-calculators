<div id="heatingCalculator">
    <div class="space-y-6">
        <div>
            <label for="area" class="block text-sm font-medium text-gray-700 mb-2">Площадь помещения (м²)</label>
            <input type="number" id="area" value="50" min="1" step="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="heatingTariff" class="block text-sm font-medium text-gray-700 mb-2">Тариф на отопление (руб/м²)</label>
            <input type="number" id="heatingTariff" value="250" min="0" step="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="heatingMonths" class="block text-sm font-medium text-gray-700 mb-2">Месяцев отопления в году</label>
            <input type="number" id="heatingMonths" value="6" min="1" max="12" step="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="heating_cost_btn" calculator="heating-cost" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">В месяц:</span> <span id="monthResult">—</span></p>
                <p class="text-blue-600"><span class="font-medium">За сезон:</span> <span id="seasonResult">—</span></p>
                <p class="text-blue-600"><span class="font-medium">В год (среднее):</span> <span id="yearResult">—</span></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('heatingCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('heating_cost_btn');
    let hasCalculated = false;
    const inputs = ['area', 'heatingTariff', 'heatingMonths'];

    if (calcButton) {
        calcButton.addEventListener('click', function() {
            calculate();
            if (!hasCalculated && resultBlock) {
                resultBlock.classList.remove('hidden');
                hasCalculated = true;
            }
        });
    }

    inputs.forEach(id => {
        const el = calculator.querySelector('#' + id);
        if (el) {
            el.addEventListener('input', function() {
                if (hasCalculated) calculate();
            });
            el.addEventListener('change', function() {
                if (hasCalculated) calculate();
            });
        }
    });

    function calculate() {
        const area = parseFloat(document.getElementById('area').value) || 0;
        const tariff = parseFloat(document.getElementById('heatingTariff').value) || 0;
        const months = parseInt(document.getElementById('heatingMonths').value) || 0;

        if (area <= 0 || tariff <= 0 || months <= 0) {
            document.getElementById('monthResult').textContent = '—';
            document.getElementById('seasonResult').textContent = '—';
            document.getElementById('yearResult').textContent = '—';
            return;
        }

        const monthCost = area * tariff;
        const seasonCost = monthCost * months;
        const yearAverage = seasonCost / 12;

        document.getElementById('monthResult').textContent = monthCost.toFixed(2) + ' руб';
        document.getElementById('seasonResult').textContent = seasonCost.toFixed(2) + ' руб';
        document.getElementById('yearResult').textContent = yearAverage.toFixed(2) + ' руб';
    }
    });
</script>
