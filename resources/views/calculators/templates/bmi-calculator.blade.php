<div id="bmiCalculator">
    <div class="space-y-6">
        <div>
            <label for="weight" class="block text-sm font-medium text-gray-700 mb-2">Вес (кг)</label>
            <input type="number" id="weight" value="70" min="1" max="300" step="0.5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="height" class="block text-sm font-medium text-gray-700 mb-2">Рост (см)</label>
            <input type="number" id="height" value="175" min="50" max="250" step="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <x-calculate-button id="bmi_calculator_btn" calculator="bmi-calculator" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-2xl font-bold text-blue-600"><span id="bmiValue">—</span></p>
                <p class="text-blue-600"><span class="font-medium">Категория:</span> <span id="bmiCategory">—</span></p>
                <div class="mt-4 p-3 bg-white rounded border border-gray-200">
                    <p class="text-xs text-gray-700 mb-2 font-medium">Классификация:</p>
                    <p class="text-xs text-gray-600">Недостаточный вес: < 18.5</p>
                    <p class="text-xs text-gray-600">Нормальный вес: 18.5 - 24.9</p>
                    <p class="text-xs text-gray-600">Избыточный вес: 25 - 29.9</p>
                    <p class="text-xs text-gray-600">Ожирение: ≥ 30</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('bmiCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('bmi_calculator_btn');
    let hasCalculated = false;
    const inputs = ['weight', 'height'];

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
        const weight = parseFloat(document.getElementById('weight').value) || 0;
        const height = parseFloat(document.getElementById('height').value) || 0;

        if (weight <= 0 || height <= 0) {
            document.getElementById('bmiValue').textContent = '—';
            document.getElementById('bmiCategory').textContent = '—';
            return;
        }

        const heightMeters = height / 100;
        const bmi = weight / (heightMeters * heightMeters);

        let category = '';
        let categoryColor = '';

        if (bmi < 18.5) {
            category = 'Недостаточный вес';
            categoryColor = 'text-blue-600';
        } else if (bmi < 25) {
            category = 'Нормальный вес';
            categoryColor = 'text-green-600';
        } else if (bmi < 30) {
            category = 'Избыточный вес';
            categoryColor = 'text-orange-600';
        } else {
            category = 'Ожирение';
            categoryColor = 'text-red-600';
        }

        document.getElementById('bmiValue').textContent = bmi.toFixed(1);
        document.getElementById('bmiCategory').innerHTML = '<span class="' + categoryColor + '">' + category + '</span>';
    }
    });
</script>
