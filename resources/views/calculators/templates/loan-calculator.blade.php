<div id="loanCalculator">
    <div class="space-y-6">
        <div>
            <label for="loanAmount" class="block text-sm font-medium text-gray-700 mb-2">Сумма займа (руб)</label>
            <input type="number" id="loanAmount" value="100000" min="0" step="1000" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div>
            <label for="loanRate" class="block text-sm font-medium text-gray-700 mb-2">Годовая процентная ставка (%)</label>
            <input type="number" id="loanRate" value="12" min="0" max="100" step="0.1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div>
            <label for="loanMonths" class="block text-sm font-medium text-gray-700 mb-2">Срок (месяцев)</label>
            <input type="number" id="loanMonths" value="24" min="1" max="600" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="loan_calculator_btn" calculator="loan-calculator" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">Ежемесячный платеж:</span> <span id="monthlyPayment">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Общая переплата:</span> <span id="totalOverpay">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Итого к выплате:</span> <span id="totalPayment">—</span></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('loanCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('loan_calculator_btn');
    let hasCalculated = false;
    const inputs = ['loanAmount', 'loanRate', 'loanMonths'];

    if (calcButton) {
        calcButton.addEventListener('click', function() {
            calculateLoan();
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
                if (hasCalculated) calculateLoan();
            });
            el.addEventListener('change', function() {
                if (hasCalculated) calculateLoan();
            });
        }
    });

    function calculateLoan() {
        const amount = parseFloat(document.getElementById('loanAmount').value) || 0;
        const rate = parseFloat(document.getElementById('loanRate').value) || 0;
        const months = parseInt(document.getElementById('loanMonths').value) || 0;
        if (amount === 0 || months === 0) {
            document.getElementById('monthlyPayment').textContent = '—';
            document.getElementById('totalOverpay').textContent = '—';
            document.getElementById('totalPayment').textContent = '—';
            return;
        }
        const monthlyRate = rate / 100 / 12;
        const monthly = amount * (monthlyRate * Math.pow(1 + monthlyRate, months)) / (Math.pow(1 + monthlyRate, months) - 1);
        const total = monthly * months;
        const overpay = total - amount;
        document.getElementById('monthlyPayment').textContent = monthly.toFixed(2) + ' руб';
        document.getElementById('totalOverpay').textContent = overpay.toFixed(2) + ' руб';
        document.getElementById('totalPayment').textContent = total.toFixed(2) + ' руб';
    }
    });
</script>
