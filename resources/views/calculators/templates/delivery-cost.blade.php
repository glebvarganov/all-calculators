<div id="deliveryCostCalculator">
    <div class="space-y-6">
        <div>
            <label for="distance" class="block text-sm font-medium text-gray-700 mb-2">Расстояние (км)</label>
            <input type="number" id="distance" value="10" min="0" step="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="weight" class="block text-sm font-medium text-gray-700 mb-2">Вес (кг)</label>
            <input type="number" id="weight" value="5" min="0" step="0.5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="costPerKm" class="block text-sm font-medium text-gray-700 mb-2">Стоимость за км (руб)</label>
            <input type="number" id="costPerKm" value="20" min="0" step="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="costPerKg" class="block text-sm font-medium text-gray-700 mb-2">Стоимость за кг (руб)</label>
            <input type="number" id="costPerKg" value="50" min="0" step="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="delivery_cost_btn" calculator="delivery-cost" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">За расстояние:</span> <span id="distanceCost">—</span></p>
                <p class="text-blue-600"><span class="font-medium">За вес:</span> <span id="weightCost">—</span></p>
                <p class="text-lg text-blue-600 font-semibold"><span class="font-medium">Итого:</span> <span id="totalCost">—</span></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('deliveryCostCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('delivery_cost_btn');
    let hasCalculated = false;
    const inputs = ['distance', 'weight', 'costPerKm', 'costPerKg'];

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
        const distance = parseFloat(document.getElementById('distance').value) || 0;
        const weight = parseFloat(document.getElementById('weight').value) || 0;
        const costPerKm = parseFloat(document.getElementById('costPerKm').value) || 0;
        const costPerKg = parseFloat(document.getElementById('costPerKg').value) || 0;

        if (distance < 0 || weight < 0 || costPerKm < 0 || costPerKg < 0) {
            document.getElementById('distanceCost').textContent = '—';
            document.getElementById('weightCost').textContent = '—';
            document.getElementById('totalCost').textContent = '—';
            return;
        }

        const distanceCost = distance * costPerKm;
        const weightCost = weight * costPerKg;
        const totalCost = distanceCost + weightCost;

        document.getElementById('distanceCost').textContent = distanceCost.toFixed(2) + ' руб';
        document.getElementById('weightCost').textContent = weightCost.toFixed(2) + ' руб';
        document.getElementById('totalCost').textContent = totalCost.toFixed(2) + ' руб';
    }
    });
</script>
