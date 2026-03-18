<div id="pricePerKilogramCalculator">
    <div class="space-y-6">
        <div>
            <label for="totalCost" class="block text-sm font-medium text-gray-700 mb-2">Общая стоимость (руб)</label>
            <input type="number" id="totalCost" value="250" min="0" step="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="totalWeight" class="block text-sm font-medium text-gray-700 mb-2">Общий вес (граммы)</label>
            <input type="number" id="totalWeight" value="500" min="0" step="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="price_per_kilogram_btn" calculator="price-per-kilogram" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">Цена за килограмм:</span> <span id="pricePerKg">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Цена за грамм:</span> <span id="pricePerGram">—</span></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('pricePerKilogramCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('price_per_kilogram_btn');
    let hasCalculated = false;
    const inputs = ['totalCost', 'totalWeight'];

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
        const totalCost = parseFloat(document.getElementById('totalCost').value) || 0;
        const totalWeight = parseFloat(document.getElementById('totalWeight').value) || 0;

        if (totalCost <= 0 || totalWeight <= 0) {
            document.getElementById('pricePerKg').textContent = '—';
            document.getElementById('pricePerGram').textContent = '—';
            return;
        }

        const pricePerKg = (totalCost / totalWeight) * 1000;
        const pricePerGram = totalCost / totalWeight;

        document.getElementById('pricePerKg').textContent = pricePerKg.toFixed(2) + ' руб';
        document.getElementById('pricePerGram').textContent = pricePerGram.toFixed(2) + ' руб';
    }
    });
</script>
