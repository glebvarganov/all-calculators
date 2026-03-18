<div id="mortgageCalculator">
    <div class="space-y-6">
        <div>
            <label for="propertyPrice" class="block text-sm font-medium text-gray-700 mb-2">Стоимость недвижимости (руб)</label>
            <input type="number" id="propertyPrice" value="5000000" min="0" step="100000" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="downPayment" class="block text-sm font-medium text-gray-700 mb-2">Первоначальный взнос (руб)</label>
            <input type="number" id="downPayment" value="1000000" min="0" step="100000" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="interestRate" class="block text-sm font-medium text-gray-700 mb-2">Годовая процентная ставка (%)</label>
            <input type="number" id="interestRate" value="8.5" min="0" max="20" step="0.1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="mortgageTerm" class="block text-sm font-medium text-gray-700 mb-2">Срок кредита (лет)</label>
            <input type="number" id="mortgageTerm" value="20" min="1" max="50" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="mortgage_calculator_btn" calculator="mortgage-calculator" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">Стоимость недвижимости:</span> <span id="propertyPriceResult">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Первоначальный взнос:</span> <span id="downPaymentResult">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Сумма кредита:</span> <span id="loanAmount">—</span></p>
                <p class="text-lg text-blue-600 font-semibold"><span class="font-medium">Ежемесячный платёж:</span> <span id="monthlyPayment">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Переплата по кредиту:</span> <span id="totalInterest">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Общая выплата:</span> <span id="totalPayment">—</span></p>

                <div class="mt-4 pt-4 border-t border-blue-200">
                    <p class="text-blue-600"><span class="font-medium">Рекомендуемый доход:</span> <span id="recommendedIncome">—</span></p>
                    <p class="text-xs text-gray-600 mt-1">* Ежемесячный платёж не должен превышать 30% дохода</p>
                </div>

                <div class="mt-4 pt-4 border-t border-blue-200">
                    <p class="text-blue-600"><span class="font-medium">Налоговый вычет (13%):</span> <span id="taxReturn">—</span></p>
                    <p class="text-xs text-gray-600 mt-1">* От первоначального взноса и процентов по кредиту</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('mortgageCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('mortgage_calculator_btn');
    let hasCalculated = false;
    const inputs = ['propertyPrice', 'downPayment', 'interestRate', 'mortgageTerm'];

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
        const propertyPrice = parseFloat(document.getElementById('propertyPrice').value) || 0;
        const downPayment = parseFloat(document.getElementById('downPayment').value) || 0;
        const interestRate = parseFloat(document.getElementById('interestRate').value) || 0;
        const mortgageTerm = parseInt(document.getElementById('mortgageTerm').value) || 0;

        if (propertyPrice <= 0 || downPayment < 0 || mortgageTerm <= 0) {
            document.getElementById('propertyPriceResult').textContent = '—';
            document.getElementById('downPaymentResult').textContent = '—';
            document.getElementById('loanAmount').textContent = '—';
            document.getElementById('monthlyPayment').textContent = '—';
            document.getElementById('totalPayment').textContent = '—';
            document.getElementById('totalInterest').textContent = '—';
            document.getElementById('recommendedIncome').textContent = '—';
            document.getElementById('taxReturn').textContent = '—';
            return;
        }

        const loanAmount = propertyPrice - downPayment;

        if (loanAmount <= 0) {
            document.getElementById('propertyPriceResult').textContent = propertyPrice.toFixed(0) + ' ₽';
            document.getElementById('downPaymentResult').textContent = downPayment.toFixed(0) + ' ₽';
            document.getElementById('loanAmount').textContent = '0 ₽';
            document.getElementById('monthlyPayment').textContent = '0 ₽';
            document.getElementById('totalPayment').textContent = propertyPrice.toFixed(0) + ' ₽';
            document.getElementById('totalInterest').textContent = '0 ₽';
            document.getElementById('recommendedIncome').textContent = '0 ₽';
            document.getElementById('taxReturn').textContent = '0 ₽';
            return;
        }

        const monthlyRate = interestRate / 100 / 12;
        const numberOfPayments = mortgageTerm * 12;

        let monthlyPayment;
        if (monthlyRate === 0) {
            monthlyPayment = loanAmount / numberOfPayments;
        } else {
            monthlyPayment = loanAmount * (monthlyRate * Math.pow(1 + monthlyRate, numberOfPayments)) / (Math.pow(1 + monthlyRate, numberOfPayments) - 1);
        }

        const totalPayment = monthlyPayment * numberOfPayments;
        const totalInterest = totalPayment - loanAmount;

        // Рекомендуемый доход (платёж не должен быть более 30% дохода)
        const recommendedIncome = monthlyPayment / 0.30;

        // Налоговый вычет 13% от первоначального взноса + 13% от процентов
        // но с учётом лимитов в России
        const maxDeductionDownPayment = 260000; // максимум за взнос
        const maxDeductionInterest = 390000; // максимум за проценты

        const deductionDownPayment = Math.min(downPayment * 0.13, maxDeductionDownPayment);
        const deductionInterest = Math.min(totalInterest * 0.13, maxDeductionInterest);
        const totalTaxReturn = deductionDownPayment + deductionInterest;

        document.getElementById('propertyPriceResult').textContent = propertyPrice.toFixed(0) + ' ₽';
        document.getElementById('downPaymentResult').textContent = downPayment.toFixed(0) + ' ₽';
        document.getElementById('loanAmount').textContent = loanAmount.toFixed(0) + ' ₽';
        document.getElementById('monthlyPayment').textContent = monthlyPayment.toFixed(0) + ' ₽';
        document.getElementById('totalPayment').textContent = totalPayment.toFixed(0) + ' ₽';
        document.getElementById('totalInterest').textContent = totalInterest.toFixed(0) + ' ₽';
        document.getElementById('recommendedIncome').textContent = recommendedIncome.toFixed(0) + ' ₽';
        document.getElementById('taxReturn').textContent = totalTaxReturn.toFixed(0) + ' ₽';
    }
    });
</script>
