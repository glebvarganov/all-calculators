<div id="waterCalculator">
    <div class="space-y-6">
        <div>
            <label for="waterUsage" class="block text-sm font-medium text-gray-700 mb-2">Расход воды (м³ в месяц)</label>
            <input type="number" id="waterUsage" value="10" min="0" step="0.1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div>
            <label for="waterTariff" class="block text-sm font-medium text-gray-700 mb-2">Тариф (руб/м³)</label>
            <input type="number" id="waterTariff" value="35" min="0" step="0.1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="water_consumption_btn" calculator="water-consumption" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">В месяц:</span> <span id="waterMonth">—</span></p>
                <p class="text-blue-600"><span class="font-medium">В год:</span> <span id="waterYear">—</span></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('waterCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('water_consumption_btn');
    let hasCalculated = false;
    const inputs = ['waterUsage', 'waterTariff'];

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
        const usage = parseFloat(document.getElementById('waterUsage').value) || 0;
        const tariff = parseFloat(document.getElementById('waterTariff').value) || 0;
        if (usage === 0 || tariff === 0) {
            document.getElementById('waterMonth').textContent = '—';
            document.getElementById('waterYear').textContent = '—';
            return;
        }
        const monthCost = usage * tariff;
        const yearCost = monthCost * 12;
        document.getElementById('waterMonth').textContent = `${monthCost.toFixed(2)} руб`;
        document.getElementById('waterYear').textContent = `${yearCost.toFixed(2)} руб`;
    }
    });
</script>
