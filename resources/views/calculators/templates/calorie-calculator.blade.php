<div id="calorieCalculator">
    <div class="space-y-6">
        <div>
            <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Пол</label>
            <select id="gender" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="male">Мужчина</option>
                <option value="female">Женщина</option>
            </select>
        </div>

        <div>
            <label for="age" class="block text-sm font-medium text-gray-700 mb-2">Возраст (лет)</label>
            <input type="number" id="age" value="30" min="1" max="120" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="weight" class="block text-sm font-medium text-gray-700 mb-2">Вес (кг)</label>
            <input type="number" id="weight" value="70" min="1" max="300" step="0.5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="height" class="block text-sm font-medium text-gray-700 mb-2">Рост (см)</label>
            <input type="number" id="height" value="175" min="50" max="250" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div>
            <label for="activity" class="block text-sm font-medium text-gray-700 mb-2">Уровень активности</label>
            <select id="activity" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="1.2">Минимальная (сидячий образ жизни)</option>
                <option value="1.375">Низкая (спорт 1-3 дня в неделю)</option>
                <option value="1.55">Средняя (спорт 3-5 дней в неделю)</option>
                <option value="1.725">Высокая (спорт 6-7 дней в неделю)</option>
                <option value="1.9">Очень высокая (интенсивный спорт)</option>
            </select>
        </div>

        <x-calculate-button id="calorie_calculator_btn" calculator="calorie-calculator" text="Рассчитать" />

        <div class="pt-4 border-t border-gray-200 hidden">
            <p class="text-sm text-gray-600 mb-2">Результат:</p>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 space-y-2">
                <p class="text-blue-600"><span class="font-medium">Базовый метаболизм (BMR):</span> <span id="bmrResult">—</span></p>
                <p class="text-2xl font-bold text-blue-600"><span class="font-medium">Дневная норма калорий:</span> <span id="caloriesResult">—</span></p>
                <div class="mt-4 p-3 bg-white rounded border border-gray-200">
                    <p class="text-xs text-gray-700 mb-2 font-medium">Макросы (для похудения на 500 ккал):</p>
                    <p class="text-xs text-gray-600"><span class="font-medium">Белки (25%):</span> <span id="proteinResult">—</span> г</p>
                    <p class="text-xs text-gray-600"><span class="font-medium">Жиры (30%):</span> <span id="fatsResult">—</span> г</p>
                    <p class="text-xs text-gray-600"><span class="font-medium">Углеводы (45%):</span> <span id="carbsResult">—</span> г</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const calculator = document.getElementById('calorieCalculator');
    const resultBlock = calculator.querySelector('.pt-4.border-t');
    const calcButton = document.getElementById('calorie_calculator_btn');
    let hasCalculated = false;
    const inputs = ['gender', 'age', 'weight', 'height', 'activity'];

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
        const gender = document.getElementById('gender').value;
        const age = parseFloat(document.getElementById('age').value) || 0;
        const weight = parseFloat(document.getElementById('weight').value) || 0;
        const height = parseFloat(document.getElementById('height').value) || 0;
        const activity = parseFloat(document.getElementById('activity').value) || 1.2;

        if (age <= 0 || weight <= 0 || height <= 0) {
            document.getElementById('bmrResult').textContent = '—';
            document.getElementById('caloriesResult').textContent = '—';
            document.getElementById('proteinResult').textContent = '—';
            document.getElementById('fatsResult').textContent = '—';
            document.getElementById('carbsResult').textContent = '—';
            return;
        }

        let bmr;
        if (gender === 'male') {
            bmr = 10 * weight + 6.25 * height - 5 * age + 5;
        } else {
            bmr = 10 * weight + 6.25 * height - 5 * age - 161;
        }

        const tdee = Math.round(bmr * activity);
        const deficitCalories = Math.round(tdee - 500);

        const protein = Math.round((deficitCalories * 0.25) / 4);
        const fats = Math.round((deficitCalories * 0.30) / 9);
        const carbs = Math.round((deficitCalories * 0.45) / 4);

        document.getElementById('bmrResult').textContent = Math.round(bmr) + ' ккал';
        document.getElementById('caloriesResult').textContent = tdee + ' ккал';
        document.getElementById('proteinResult').textContent = protein;
        document.getElementById('fatsResult').textContent = fats;
        document.getElementById('carbsResult').textContent = carbs;
    }
    });
</script>
