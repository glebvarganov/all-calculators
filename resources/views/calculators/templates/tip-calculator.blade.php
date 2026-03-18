<div id="tipCalculator">
    <div class="space-y-6">
        <div>
            <label for="billAmount" class="block text-sm font-medium text-gray-700 mb-2">Сумма счёта (руб)</label>
            <input type="number" id="billAmount" value="1000" min="0" step="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Процент чаевых (%)</label>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" class="tip-btn px-3 py-2 border border-gray-300 rounded-lg hover:bg-blue-100 font-medium" data-tip="10">10%</button>
                <button type="button" class="tip-btn px-3 py-2 border border-gray-300 rounded-lg hover:bg-blue-100 font-medium" data-tip="15">15%</button>
                <button type="button" class="tip-btn px-3 py-2 border border-gray-300 rounded-lg hover:bg-blue-100 font-medium" data-tip="20">20%</button>
            </div>
        </div>

        <div>
            <label for="customTip" class="block text-sm font-medium text-gray-700 mb-2">Или свой процент</label>
            <input type="number" id="customTip" value="15" min="0" max="100" step="0.1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="numPeople" class="block text-sm font-medium text-gray-700 mb-2">Количество человек</label>
            <input type="number" id="numPeople" value="1" min="1" max="20" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="tip_calculator_btn" calculator="tip-calculator" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">Сумма чаевых:</span> <span id="tipAmount">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Всего к оплате:</span> <span id="totalAmount">—</span></p>
                <p class="text-blue-600"><span class="font-medium">На человека:</span> <span id="perPerson">—</span></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('tipCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('tip_calculator_btn');
    let hasCalculated = false;
    const inputs = ['billAmount', 'customTip', 'numPeople'];

    // Quick tip buttons
    const tipBtns = calculator.querySelectorAll('.tip-btn');
    tipBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const tip = this.getAttribute('data-tip');
            document.getElementById('customTip').value = tip;
        });
    });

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
        const billAmount = parseFloat(document.getElementById('billAmount').value) || 0;
        const tipPercent = parseFloat(document.getElementById('customTip').value) || 0;
        const numPeople = parseInt(document.getElementById('numPeople').value) || 1;

        if (billAmount <= 0) {
            document.getElementById('tipAmount').textContent = '—';
            document.getElementById('totalAmount').textContent = '—';
            document.getElementById('perPerson').textContent = '—';
            return;
        }

        const tip = billAmount * (tipPercent / 100);
        const total = billAmount + tip;
        const perPerson = total / numPeople;

        document.getElementById('tipAmount').textContent = tip.toFixed(2) + ' руб';
        document.getElementById('totalAmount').textContent = total.toFixed(2) + ' руб';
        document.getElementById('perPerson').textContent = perPerson.toFixed(2) + ' руб';
    }
    });
</script>
