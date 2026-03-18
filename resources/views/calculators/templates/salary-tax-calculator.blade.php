<div id="salaryTaxCalculator">
    <div class="space-y-6">
        <div>
            <label for="grossSalary" class="block text-sm font-medium text-gray-700 mb-2">Брутто зарплата (руб)</label>
            <input type="number" id="grossSalary" value="100000" min="0" step="1000" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="taxRate" class="block text-sm font-medium text-gray-700 mb-2">Налоговая ставка (%)</label>
            <select id="taxRate" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="auto">Прогрессивная (13%/15% при доходе &gt; 5млн)</option>
                <option value="13">13% (резидент РФ, плоская)</option>
                <option value="15">15% (иностранный гражданин, менее 90 дней)</option>
                <option value="30">30% (иностранный гражданин, более 90 дней)</option>
                <option value="35">35% (доходы от приза)</option>
            </select>
        </div>

        <div>
            <label for="deductions" class="block text-sm font-medium text-gray-700 mb-2">Социальные вычеты (руб)</label>
            <input type="number" id="deductions" value="0" min="0" step="1000" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <p class="text-xs text-gray-500 mt-1">Образование, медицина, благотворительность (макс. 120,000 руб/год)</p>
        </div>

        <div>
            <label for="standardDeduction" class="block text-sm font-medium text-gray-700 mb-2">Стандартный налоговый вычет (руб/месяц)</label>
            <select id="standardDeduction" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="0">Нет</option>
                <option value="1400">1,400 руб (чернобыльцы и др.)</option>
                <option value="3000">3,000 руб (инвалиды ВОВ)</option>
                <option value="500">500 руб (дети, инвалиды)</option>
            </select>
        </div>

        <x-calculate-button id="salary_tax_btn" calculator="salary-tax-calculator" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">Брутто:</span> <span id="grossResult">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Налоговая база:</span> <span id="taxableBase">—</span></p>
                <p class="text-blue-600"><span class="font-medium">НДФЛ:</span> <span id="taxAmount">—</span></p>
                <p class="text-xs text-gray-600" id="taxBreakdown"></p>
                <p class="text-blue-600"><span class="font-medium">Стандартный вычет:</span> <span id="stdDeductionResult">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Социальные вычеты:</span> <span id="deductionsResult">—</span></p>

                <div class="mt-4 pt-4 border-t border-blue-200">
                    <p class="text-lg text-blue-600 font-semibold"><span class="font-medium">На руки:</span> <span id="netSalary">—</span></p>
                </div>

                <div class="mt-4 pt-4 border-t border-blue-200">
                    <p class="text-blue-600"><span class="font-medium">Процент налога:</span> <span id="effectiveTaxRate">—</span></p>
                    <p class="text-blue-600"><span class="font-medium">Экономия с вычетами:</span> <span id="taxSavings">—</span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('salaryTaxCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('salary_tax_btn');
    let hasCalculated = false;
    const inputs = ['grossSalary', 'taxRate', 'deductions', 'standardDeduction'];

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
        const grossSalary = parseFloat(document.getElementById('grossSalary').value) || 0;
        let taxRate = document.getElementById('taxRate').value;
        const deductions = parseFloat(document.getElementById('deductions').value) || 0;
        const standardDeduction = parseFloat(document.getElementById('standardDeduction').value) || 0;

        if (grossSalary <= 0) {
            document.getElementById('grossResult').textContent = '—';
            document.getElementById('taxableBase').textContent = '—';
            document.getElementById('taxAmount').textContent = '—';
            document.getElementById('stdDeductionResult').textContent = '—';
            document.getElementById('deductionsResult').textContent = '—';
            document.getElementById('netSalary').textContent = '—';
            document.getElementById('effectiveTaxRate').textContent = '—';
            document.getElementById('taxSavings').textContent = '—';
            document.getElementById('taxBreakdown').textContent = '';
            return;
        }

        // Вычитаем стандартный вычет (если есть)
        let taxableBase = grossSalary - standardDeduction;

        // Вычитаем социальные вычеты (если есть)
        const maxDeductions = 120000;
        const socialDeductions = Math.min(deductions, maxDeductions);
        taxableBase = Math.max(taxableBase - socialDeductions, 0);

        // Рассчитываем налог
        let taxAmount = 0;
        let taxBreakdownText = '';

        if (taxRate === 'auto') {
            // Прогрессивная ставка: 13% до 5млн, 15% на сумму свыше (с 2024 года)
            const THRESHOLD = 5000000;
            if (taxableBase <= THRESHOLD) {
                taxAmount = (taxableBase * 13) / 100;
                taxBreakdownText = '(13% до 5млн)';
            } else {
                const firstPart = THRESHOLD * 13 / 100;
                const secondPart = (taxableBase - THRESHOLD) * 15 / 100;
                taxAmount = firstPart + secondPart;
                taxBreakdownText = `(13% на 5млн: ${firstPart.toFixed(0)}₽ + 15% на ${(taxableBase - THRESHOLD).toFixed(0)}₽: ${secondPart.toFixed(0)}₽)`;
            }
        } else {
            taxRate = parseFloat(taxRate);
            taxAmount = (taxableBase * taxRate) / 100;
        }

        const netSalary = grossSalary - taxAmount;

        // Без вычетов (для сравнения экономии)
        let taxWithoutDeductions = 0;
        if (taxRate === 'auto') {
            const THRESHOLD = 5000000;
            if (grossSalary <= THRESHOLD) {
                taxWithoutDeductions = (grossSalary * 13) / 100;
            } else {
                const firstPart = THRESHOLD * 13 / 100;
                const secondPart = (grossSalary - THRESHOLD) * 15 / 100;
                taxWithoutDeductions = firstPart + secondPart;
            }
        } else {
            const currentRate = parseFloat(document.getElementById('taxRate').value);
            taxWithoutDeductions = (grossSalary * currentRate) / 100;
        }
        const taxSavings = taxWithoutDeductions - taxAmount;

        // Эффективная налоговая ставка
        const effectiveRate = (taxAmount / grossSalary) * 100;

        document.getElementById('grossResult').textContent = grossSalary.toFixed(2) + ' ₽';
        document.getElementById('taxableBase').textContent = taxableBase.toFixed(2) + ' ₽';
        document.getElementById('taxAmount').textContent = taxAmount.toFixed(2) + ' ₽';
        document.getElementById('taxBreakdown').textContent = taxBreakdownText;
        document.getElementById('stdDeductionResult').textContent = standardDeduction > 0 ? standardDeduction.toFixed(2) + ' ₽' : '0 ₽';
        document.getElementById('deductionsResult').textContent = socialDeductions > 0 ? socialDeductions.toFixed(2) + ' ₽' : '0 ₽';
        document.getElementById('netSalary').textContent = netSalary.toFixed(2) + ' ₽';
        document.getElementById('effectiveTaxRate').textContent = effectiveRate.toFixed(2) + '%';
        document.getElementById('taxSavings').textContent = taxSavings > 0 ? taxSavings.toFixed(2) + ' ₽' : '0 ₽';
    }
    });
</script>
