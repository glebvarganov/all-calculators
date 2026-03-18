<div id="productCostGramsCalculator">
    <div class="space-y-6">
        <div>
            <label for="totalPrice" class="block text-sm font-medium text-gray-700 mb-2">Цена за килограмм (руб)</label>
            <input type="number" id="totalPrice" value="500" min="0" step="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="weight" class="block text-sm font-medium text-gray-700 mb-2">Вес (граммы)</label>
            <input type="number" id="weight" value="250" min="0" step="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="product_cost_grams_btn" calculator="product-cost-grams" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">Стоимость:</span> <span id="cost">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Цена за грамм:</span> <span id="pricePerGram">—</span></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('productCostGramsCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('product_cost_grams_btn');
    let hasCalculated = false;
    const inputs = ['totalPrice', 'weight'];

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
        const totalPrice = parseFloat(document.getElementById('totalPrice').value) || 0;
        const weight = parseFloat(document.getElementById('weight').value) || 0;

        if (totalPrice <= 0 || weight <= 0) {
            document.getElementById('cost').textContent = '—';
            document.getElementById('pricePerGram').textContent = '—';
            return;
        }

        const cost = (totalPrice / 1000) * weight;
        const pricePerGram = totalPrice / 1000;

        document.getElementById('cost').textContent = cost.toFixed(2) + ' руб';
        document.getElementById('pricePerGram').textContent = pricePerGram.toFixed(2) + ' руб';
    }
    });
</script>
