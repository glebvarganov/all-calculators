<div id="smokingExpensesCalculator">
    <div class="space-y-6">
        <div>
            <label for="cigarettesPerDay" class="block text-sm font-medium text-gray-700 mb-2">Сигарет в день</label>
            <input type="number" id="cigarettesPerDay" value="20" min="1" max="100" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="pricePerCigarette" class="block text-sm font-medium text-gray-700 mb-2">Цена за сигарету (руб)</label>
            <input type="number" id="pricePerCigarette" value="5" min="0" step="0.5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="additionalExpenses" class="block text-sm font-medium text-gray-700 mb-2">Доп. расходы в месяц (зажигалки, пепельницы) (руб)</label>
            <input type="number" id="additionalExpenses" value="200" min="0" step="50" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="smoking_expenses_btn" calculator="smoking-expenses" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">В день:</span> <span id="dayResult">—</span></p>
                <p class="text-blue-600"><span class="font-medium">В месяц:</span> <span id="monthResult">—</span></p>
                <p class="text-lg text-blue-600 font-semibold"><span class="font-medium">В год:</span> <span id="yearResult">—</span></p>
                <div class="mt-4 p-3 bg-red-50 rounded border border-red-200">
                    <p class="text-sm font-semibold text-red-700 mb-2">💰 Если бросить курить:</p>
                    <p class="text-sm text-red-600"><span class="font-medium">Сэкономите в год:</span> <span id="savingsYear">—</span></p>
                    <p class="text-xs text-red-500 mt-2">За 10 лет: <span id="savings10Years">—</span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('smokingExpensesCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('smoking_expenses_btn');
    let hasCalculated = false;
    const inputs = ['cigarettesPerDay', 'pricePerCigarette', 'additionalExpenses'];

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
        const cigarettesPerDay = parseFloat(document.getElementById('cigarettesPerDay').value) || 0;
        const pricePerCigarette = parseFloat(document.getElementById('pricePerCigarette').value) || 0;
        const additionalExpenses = parseFloat(document.getElementById('additionalExpenses').value) || 0;

        if (cigarettesPerDay <= 0 || pricePerCigarette <= 0) {
            document.getElementById('dayResult').textContent = '—';
            document.getElementById('monthResult').textContent = '—';
            document.getElementById('yearResult').textContent = '—';
            document.getElementById('savingsYear').textContent = '—';
            document.getElementById('savings10Years').textContent = '—';
            return;
        }

        const dayExpense = cigarettesPerDay * pricePerCigarette;
        const monthExpense = dayExpense * 30 + additionalExpenses;
        const yearExpense = monthExpense * 12;
        const savings10Years = yearExpense * 10;

        document.getElementById('dayResult').textContent = dayExpense.toFixed(2) + ' руб';
        document.getElementById('monthResult').textContent = monthExpense.toFixed(2) + ' руб';
        document.getElementById('yearResult').textContent = yearExpense.toFixed(2) + ' руб';
        document.getElementById('savingsYear').textContent = yearExpense.toFixed(2) + ' руб';
        document.getElementById('savings10Years').textContent = savings10Years.toFixed(2) + ' руб';
    }
    });
</script>
