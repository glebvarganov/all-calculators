<div id="internetCalculator">
    <div class="space-y-6">
        <div>
            <label for="monthlyFee" class="block text-sm font-medium text-gray-700 mb-2">Ежемесячная абонентская плата (руб)</label>
            <input type="number" id="monthlyFee" value="500" min="0" step="50" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="additionalFee" class="block text-sm font-medium text-gray-700 mb-2">Дополнительные услуги (руб/месяц)</label>
            <input type="number" id="additionalFee" value="0" min="0" step="50" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="trafficLimit" class="block text-sm font-medium text-gray-700 mb-2">Лимит трафика (ГБ/месяц)</label>
            <input type="number" id="trafficLimit" value="100" min="0" step="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="overtraffic" class="block text-sm font-medium text-gray-700 mb-2">Стоимость сверх лимита (руб/ГБ)</label>
            <input type="number" id="overtraffic" value="10" min="0" step="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="internet_cost_btn" calculator="internet-cost" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">В месяц (базовая):</span> <span id="monthlyResult">—</span></p>
                <p class="text-blue-600"><span class="font-medium">В месяц (с доп. услугами):</span> <span id="monthlyWithExtra">—</span></p>
                <p class="text-blue-600"><span class="font-medium">В год:</span> <span id="yearlyResult">—</span></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('internetCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('internet_cost_btn');
    let hasCalculated = false;
    const inputs = ['monthlyFee', 'additionalFee', 'trafficLimit', 'overtraffic'];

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
        const monthlyFee = parseFloat(document.getElementById('monthlyFee').value) || 0;
        const additionalFee = parseFloat(document.getElementById('additionalFee').value) || 0;
        const trafficLimit = parseFloat(document.getElementById('trafficLimit').value) || 0;
        const overtrafficCost = parseFloat(document.getElementById('overtraffic').value) || 0;

        if (monthlyFee < 0 || additionalFee < 0 || trafficLimit < 0 || overtrafficCost < 0) {
            document.getElementById('monthlyResult').textContent = '—';
            document.getElementById('monthlyWithExtra').textContent = '—';
            document.getElementById('yearlyResult').textContent = '—';
            return;
        }

        const monthly = monthlyFee;
        const monthlyTotal = monthly + additionalFee;
        const yearly = monthlyTotal * 12;

        document.getElementById('monthlyResult').textContent = monthly.toFixed(2) + ' руб';
        document.getElementById('monthlyWithExtra').textContent = monthlyTotal.toFixed(2) + ' руб';
        document.getElementById('yearlyResult').textContent = yearly.toFixed(2) + ' руб';
    }
    });
</script>
