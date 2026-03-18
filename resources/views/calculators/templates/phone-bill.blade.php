<div id="phoneBillCalculator">
    <div class="space-y-6">
        <div>
            <label for="baseFee" class="block text-sm font-medium text-gray-700 mb-2">Абонентская плата (руб)</label>
            <input type="number" id="baseFee" value="300" min="0" step="50" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="minutes" class="block text-sm font-medium text-gray-700 mb-2">Минут разговора (минуты)</label>
            <input type="number" id="minutes" value="100" min="0" step="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="minutePrice" class="block text-sm font-medium text-gray-700 mb-2">Цена за минуту (руб)</label>
            <input type="number" id="minutePrice" value="3" min="0" step="0.5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="sms" class="block text-sm font-medium text-gray-700 mb-2">СМС сообщений</label>
            <input type="number" id="sms" value="50" min="0" step="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="smsPrice" class="block text-sm font-medium text-gray-700 mb-2">Цена за СМС (руб)</label>
            <input type="number" id="smsPrice" value="1.5" min="0" step="0.1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="internet" class="block text-sm font-medium text-gray-700 mb-2">Интернет (ГБ)</label>
            <input type="number" id="internet" value="5" min="0" step="0.5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="internetPrice" class="block text-sm font-medium text-gray-700 mb-2">Цена за ГБ интернета (руб)</label>
            <input type="number" id="internetPrice" value="50" min="0" step="10" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="phone_bill_btn" calculator="phone-bill" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">Абонентская плата:</span> <span id="baseFeeResult">—</span></p>
                <p class="text-blue-600"><span class="font-medium">За минуты:</span> <span id="minutesResult">—</span></p>
                <p class="text-blue-600"><span class="font-medium">За СМС:</span> <span id="smsResult">—</span></p>
                <p class="text-blue-600"><span class="font-medium">За интернет:</span> <span id="internetResult">—</span></p>
                <p class="text-lg text-blue-600 font-semibold"><span class="font-medium">Итого в месяц:</span> <span id="totalMonth">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Итого в год:</span> <span id="totalYear">—</span></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('phoneBillCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('phone_bill_btn');
    let hasCalculated = false;
    const inputs = ['baseFee', 'minutes', 'minutePrice', 'sms', 'smsPrice', 'internet', 'internetPrice'];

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
        const baseFee = parseFloat(document.getElementById('baseFee').value) || 0;
        const minutes = parseFloat(document.getElementById('minutes').value) || 0;
        const minutePrice = parseFloat(document.getElementById('minutePrice').value) || 0;
        const sms = parseFloat(document.getElementById('sms').value) || 0;
        const smsPrice = parseFloat(document.getElementById('smsPrice').value) || 0;
        const internet = parseFloat(document.getElementById('internet').value) || 0;
        const internetPrice = parseFloat(document.getElementById('internetPrice').value) || 0;

        if (baseFee < 0 || minutes < 0 || minutePrice < 0 || sms < 0 || smsPrice < 0 || internet < 0 || internetPrice < 0) {
            document.getElementById('baseFeeResult').textContent = '—';
            document.getElementById('minutesResult').textContent = '—';
            document.getElementById('smsResult').textContent = '—';
            document.getElementById('internetResult').textContent = '—';
            document.getElementById('totalMonth').textContent = '—';
            document.getElementById('totalYear').textContent = '—';
            return;
        }

        const minutesCost = minutes * minutePrice;
        const smsCost = sms * smsPrice;
        const internetCost = internet * internetPrice;
        const totalMonth = baseFee + minutesCost + smsCost + internetCost;
        const totalYear = totalMonth * 12;

        document.getElementById('baseFeeResult').textContent = baseFee.toFixed(2) + ' руб';
        document.getElementById('minutesResult').textContent = minutesCost.toFixed(2) + ' руб';
        document.getElementById('smsResult').textContent = smsCost.toFixed(2) + ' руб';
        document.getElementById('internetResult').textContent = internetCost.toFixed(2) + ' руб';
        document.getElementById('totalMonth').textContent = totalMonth.toFixed(2) + ' руб';
        document.getElementById('totalYear').textContent = totalYear.toFixed(2) + ' руб';
    }
    });
</script>
