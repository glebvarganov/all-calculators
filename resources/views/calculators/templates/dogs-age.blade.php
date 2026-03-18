<div id="dogsAgeCalculator">
    <div class="space-y-6">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="dogYears" class="block text-sm font-medium text-gray-700 mb-2">Годы</label>
                <input type="number" id="dogYears" value="5" min="0" max="30" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label for="dogMonths" class="block text-sm font-medium text-gray-700 mb-2">Месяцы</label>
                <input type="number" id="dogMonths" value="0" min="0" max="11" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        </div>

        <x-calculate-button id="dogs_age_btn" calculator="dogs-age" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">Возраст в человеческих годах:</span> <span id="humanAge">—</span></p>
                <p class="text-sm text-gray-600 mt-2">Примечание: собачьи годы рассчитываются как: первый год = 15 человеческих лет, второй год = 9 лет, остальные = 5 лет за каждый год</p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('dogsAgeCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('dogs_age_btn');
    let hasCalculated = false;
    const inputs = ['dogYears', 'dogMonths'];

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
        const years = parseInt(document.getElementById('dogYears').value) || 0;
        const months = parseInt(document.getElementById('dogMonths').value) || 0;
        const dogAge = years + (months / 12);

        if (dogAge < 0) {
            document.getElementById('humanAge').textContent = '—';
            return;
        }

        let humanAge = 0;
        if (dogAge <= 1) {
            humanAge = dogAge * 15;
        } else if (dogAge <= 2) {
            humanAge = 15 + (dogAge - 1) * 9;
        } else {
            humanAge = 15 + 9 + (dogAge - 2) * 5;
        }

        document.getElementById('humanAge').textContent = humanAge.toFixed(1) + ' лет';
    }
    });
</script>
