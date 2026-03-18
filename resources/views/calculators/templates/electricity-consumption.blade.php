<div id="electricityCalculator">
    <div class="space-y-6">
        <div>
            <label for="power" class="block text-sm font-medium text-gray-700 mb-2">Мощность прибора (Вт)</label>
            <input type="number" id="power" value="100" min="0" step="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div>
            <label for="hours" class="block text-sm font-medium text-gray-700 mb-2">Часов в сутки</label>
            <input type="number" id="hours" value="8" min="0" max="24" step="0.5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div>
            <label for="tariff" class="block text-sm font-medium text-gray-700 mb-2">Тариф (руб/кВт·ч)</label>
            <input type="number" id="tariff" value="5.5" min="0" step="0.1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="electricity_btn" calculator="electricity-consumption" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">В день:</span> <span id="dayResult">—</span></p>
                <p class="text-blue-600"><span class="font-medium">В месяц:</span> <span id="monthResult">—</span></p>
                <p class="text-blue-600"><span class="font-medium">В год:</span> <span id="yearResult">—</span></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('electricityCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('electricity_btn');
    let hasCalculated = false;
    const inputs = ['power', 'hours', 'tariff'];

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
        const power = parseFloat(document.getElementById('power').value) || 0;
        const hours = parseFloat(document.getElementById('hours').value) || 0;
        const tariff = parseFloat(document.getElementById('tariff').value) || 0;
        if (power === 0 || hours === 0 || tariff === 0) {
            document.getElementById('dayResult').textContent = '—';
            document.getElementById('monthResult').textContent = '—';
            document.getElementById('yearResult').textContent = '—';
            return;
        }
        const dayKwh = (power * hours) / 1000;
        const monthKwh = dayKwh * 30;
        const yearKwh = dayKwh * 365;
        const dayCost = dayKwh * tariff;
        const monthCost = monthKwh * tariff;
        const yearCost = yearKwh * tariff;
        document.getElementById('dayResult').textContent = `${dayKwh.toFixed(2)} кВт·ч (${dayCost.toFixed(2)} руб)`;
        document.getElementById('monthResult').textContent = `${monthKwh.toFixed(2)} кВт·ч (${monthCost.toFixed(2)} руб)`;
        document.getElementById('yearResult').textContent = `${yearKwh.toFixed(2)} кВт·ч (${yearCost.toFixed(2)} руб)`;
    }
    });
</script>
