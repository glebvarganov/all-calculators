<div id="productExpiryCalculator">
    <div class="space-y-6">
        <div>
            <label for="purchaseDate" class="block text-sm font-medium text-gray-700 mb-2">Дата покупки</label>
            <input type="date" id="purchaseDate" value="2026-03-19" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="shelfLife" class="block text-sm font-medium text-gray-700 mb-2">Срок хранения (дней)</label>
            <input type="number" id="shelfLife" value="30" min="1" max="3650" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="product_expiry_btn" calculator="product-expiry" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">Дата истечения:</span> <span id="expiryDate">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Осталось дней:</span> <span id="daysLeft">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Статус:</span> <span id="status">—</span></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('productExpiryCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('product_expiry_btn');
    let hasCalculated = false;
    const inputs = ['purchaseDate', 'shelfLife'];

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
        const purchaseDateStr = document.getElementById('purchaseDate').value;
        const shelfLife = parseInt(document.getElementById('shelfLife').value) || 0;

        if (!purchaseDateStr || shelfLife <= 0) {
            document.getElementById('expiryDate').textContent = '—';
            document.getElementById('daysLeft').textContent = '—';
            document.getElementById('status').textContent = '—';
            return;
        }

        const purchaseDate = new Date(purchaseDateStr);
        const expiryDate = new Date(purchaseDate);
        expiryDate.setDate(expiryDate.getDate() + shelfLife);

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const daysLeft = Math.ceil((expiryDate - today) / (1000 * 60 * 60 * 24));

        let status = '✓ Годен';
        let statusClass = 'text-green-600';

        if (daysLeft < 0) {
            status = '✗ Истёк срок';
            statusClass = 'text-red-600';
        } else if (daysLeft <= 3) {
            status = '⚠ Заканчивается';
            statusClass = 'text-orange-600';
        }

        const expiryDateStr = expiryDate.toLocaleDateString('ru-RU');

        document.getElementById('expiryDate').textContent = expiryDateStr;
        document.getElementById('daysLeft').textContent = daysLeft + ' дней';
        document.getElementById('status').innerHTML = '<span class="' + statusClass + '">' + status + '</span>';
    }
    });
</script>
