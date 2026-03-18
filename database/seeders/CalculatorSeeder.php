<?php

namespace Database\Seeders;

use App\Models\Calculator;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CalculatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $calculators = [
            'byt-zhivotnie' => [
                ['title' => 'Возраст кошки по человеческим меркам', 'slug' => 'cats-age', 'template' => 'cats-age', 'description' => 'Узнайте эквивалент возраста вашей кошки в человеческих годах'],
                ['title' => 'Возраст собаки по человеческим меркам', 'slug' => 'dogs-age', 'template' => 'dogs-age', 'description' => 'Переведите возраст собаки в человеческие годы'],
            ],
            'byt-pokupki' => [
                ['title' => 'Калькулятор чаевых', 'slug' => 'tip-calculator', 'template' => 'tip-calculator', 'description' => 'Быстро рассчитайте размер чаевых к счету'],
                ['title' => 'Срок годности продукта', 'slug' => 'product-expiry', 'template' => 'product-expiry', 'description' => 'Определите когда истечет срок годности товара'],
                ['title' => 'Стоимость продукта в граммах', 'slug' => 'product-cost-grams', 'template' => 'product-cost-grams', 'description' => 'Узнайте стоимость продукта за грамм'],
                ['title' => 'Цена за килограмм продукта', 'slug' => 'price-per-kilogram', 'template' => 'price-per-kilogram', 'description' => 'Рассчитайте цену товара за килограмм'],
                ['title' => 'Стоимость доставки', 'slug' => 'delivery-cost', 'template' => 'delivery-cost', 'description' => 'Определите стоимость доставки груза'],
            ],
            'byt-kommunalnie' => [
                ['title' => 'Расход электроэнергии', 'slug' => 'electricity-consumption', 'template' => 'electricity-consumption', 'description' => 'Рассчитайте потребление электроэнергии и стоимость'],
                ['title' => 'Расход воды', 'slug' => 'water-consumption', 'template' => 'water-consumption', 'description' => 'Определите стоимость потребления воды'],
                ['title' => 'Стоимость отопления', 'slug' => 'heating-cost', 'template' => 'heating-cost', 'description' => 'Рассчитайте расходы на отопление помещения'],
                ['title' => 'Стоимость интернета', 'slug' => 'internet-cost', 'template' => 'internet-cost', 'description' => 'Определите расходы на интернет-услуги'],
                ['title' => 'Счет за телефон', 'slug' => 'phone-bill', 'template' => 'phone-bill', 'description' => 'Определите расходы на мобильную связь'],
            ],
            'byt-zdorovye' => [
                ['title' => 'Индекс массы тела', 'slug' => 'bmi-calculator', 'template' => 'bmi-calculator', 'description' => 'Рассчитайте ИМТ и определите категорию веса'],
                ['title' => 'Дневная норма калорий', 'slug' => 'calorie-calculator', 'template' => 'calorie-calculator', 'description' => 'Определите рекомендуемое потребление калорий'],
                ['title' => 'Расчет расходов на курение', 'slug' => 'smoking-expenses', 'template' => 'smoking-expenses', 'description' => 'Посчитайте сколько вы потратите на сигареты за месяц или год'],
            ],
            'byt-finansy' => [
                ['title' => 'Калькулятор займа', 'slug' => 'loan-calculator', 'template' => 'loan-calculator', 'description' => 'Рассчитайте платежи по займу'],
                ['title' => 'Ипотечный калькулятор', 'slug' => 'mortgage-calculator', 'template' => 'mortgage-calculator', 'description' => 'Рассчитайте платежи по ипотеке'],
                ['title' => 'Расчет налога на зарплату', 'slug' => 'salary-tax-calculator', 'template' => 'salary-tax-calculator', 'description' => 'Определите размер налога на доход'],
                ['title' => 'Бюджет на питание', 'slug' => 'food-budget-calculator', 'template' => 'food-budget-calculator', 'description' => 'Рассчитайте расходы на питание семьи'],
                ['title' => 'Семейный бюджет', 'slug' => 'family-budget', 'template' => 'family-budget', 'description' => 'Планируйте и контролируйте семейный бюджет'],
                ['title' => 'Цель сбережений', 'slug' => 'savings-goal', 'template' => 'savings-goal', 'description' => 'Определите, сколько нужно копить на цель'],
                ['title' => 'Калькулятор инфляции', 'slug' => 'inflation-calculator', 'template' => 'inflation-calculator', 'description' => 'Рассчитайте влияние инфляции на деньги'],
                ['title' => 'Аренда vs покупка', 'slug' => 'rent-vs-buy', 'template' => 'rent-vs-buy', 'description' => 'Сравните стоимость аренды и покупки'],
            ],
            'byt-puteshestviya' => [
                ['title' => 'Бюджет путешествия', 'slug' => 'travel-budget', 'template' => 'travel-budget', 'description' => 'Рассчитайте общую стоимость поездки'],
                ['title' => 'Стоимость переезда', 'slug' => 'moving-cost', 'template' => 'moving-cost', 'description' => 'Рассчитайте стоимость переезда'],
            ],
            'byt-dom' => [
                ['title' => 'Страховка дома', 'slug' => 'home-insurance', 'template' => 'home-insurance', 'description' => 'Рассчитайте стоимость страховки имущества'],
                ['title' => 'Разделение счетов', 'slug' => 'utility-bill-splitter', 'template' => 'utility-bill-splitter', 'description' => 'Разделите коммунальные счета поровну'],
            ],
            'byt-lichnoe' => [
                ['title' => 'Расходы на питомца', 'slug' => 'pet-expenses', 'template' => 'pet-expenses', 'description' => 'Определите стоимость содержания животного'],
                ['title' => 'Бюджет на одежду', 'slug' => 'clothing-budget', 'template' => 'clothing-budget', 'description' => 'Планируйте расходы на одежду'],
                ['title' => 'Стоимость подписок', 'slug' => 'subscription-cost', 'template' => 'subscription-cost', 'description' => 'Определите расходы на все подписки'],
                ['title' => 'Стоимость стирки', 'slug' => 'laundry-cost', 'template' => 'laundry-cost', 'description' => 'Рассчитайте затраты на стирку белья'],
                ['title' => 'Содержание автомобиля', 'slug' => 'car-maintenance', 'template' => 'car-maintenance', 'description' => 'Рассчитайте расходы на содержание машины'],
            ],
            'data-i-vremya' => [
                ['title' => 'Високосный год', 'slug' => 'leap-year', 'template' => 'leap-year', 'description' => 'Проверьте является ли год високосным'],
                ['title' => 'Год по китайскому календарю', 'slug' => 'chinese-zodiac-year', 'template' => 'chinese-zodiac-year', 'description' => 'Узнайте год китайского зодиака'],
                ['title' => 'День недели по дате', 'slug' => 'day-of-week', 'template' => 'day-of-week', 'description' => 'Определите день недели для любой даты'],
                ['title' => 'Знак зодиака по дате', 'slug' => 'zodiac-sign', 'template' => 'zodiac-sign', 'description' => 'Найдите свой знак зодиака по дате рождения'],
                ['title' => 'Калькулятор возраста', 'slug' => 'age-calculator', 'template' => 'age-calculator', 'description' => 'Рассчитайте точный возраст в годах, месяцах и днях'],
                ['title' => 'Калькулятор времени в пределах 24 часов', 'slug' => 'time-calculator', 'template' => 'time-calculator', 'description' => 'Складывайте и вычитайте время в течение дня'],
                ['title' => 'Калькулятор дней между датами', 'slug' => 'days-between', 'template' => 'days-between', 'description' => 'Найдите количество дней между двумя датами'],
                ['title' => 'Номер дня в году', 'slug' => 'day-of-year', 'template' => 'day-of-year', 'description' => 'Определите порядковый номер дня в году'],
                ['title' => 'Номер недели в году', 'slug' => 'week-of-year', 'template' => 'week-of-year', 'description' => 'Узнайте номер недели для любой даты'],
                ['title' => 'Прибавить или вычесть минуты от времени', 'slug' => 'add-subtract-minutes', 'template' => 'add-subtract-minutes', 'description' => 'Добавьте или отнимите минуты от нужного времени'],
                ['title' => 'Прибавить или отнять дни из даты', 'slug' => 'add-subtract-days', 'template' => 'add-subtract-days', 'description' => 'Рассчитайте дату через несколько дней или в прошлом'],
                ['title' => 'Сколько дней в месяце', 'slug' => 'days-in-month', 'template' => 'days-in-month', 'description' => 'Узнайте количество дней в выбранном месяце'],
                ['title' => 'Сколько дней до праздников?', 'slug' => 'days-until-holidays', 'template' => 'days-until-holidays', 'description' => 'Посчитайте сколько дней осталось до важной даты'],
            ],
            'konvertery' => [
                ['title' => 'CMYK в HEX', 'slug' => 'cmyk-to-hex', 'template' => 'cmyk-to-hex', 'description' => 'Конвертируйте цвет из CMYK в HEX формат'],
                ['title' => 'CMYK в RGB', 'slug' => 'cmyk-to-rgb', 'template' => 'cmyk-to-rgb', 'description' => 'Переведите цвет из CMYK в RGB'],
                ['title' => 'Hex в RGB', 'slug' => 'hex-to-rgb', 'template' => 'hex-to-rgb', 'description' => 'Преобразуйте HEX код в RGB значения'],
                ['title' => 'RGB в HEX', 'slug' => 'rgb-to-hex', 'template' => 'rgb-to-hex', 'description' => 'Конвертируйте RGB в HEX код цвета'],
                ['title' => 'Unixtime конвертер', 'slug' => 'unix-time-converter', 'template' => 'unix-time-converter', 'description' => 'Переводите UNIX timestamp в дату и обратно'],
            ],
            'krasota-i-zdorovye' => [
                ['title' => 'Рост будущего ребенка', 'slug' => 'child-height-prediction', 'template' => 'child-height-prediction', 'description' => 'Предскажите рост взрослого ребенка'],
                ['title' => 'Рост и вес ребенка по месяцам', 'slug' => 'child-growth-chart', 'template' => 'child-growth-chart', 'description' => 'Следите за развитием ребенка по возрасту'],
            ],
            'stroitelstvo' => [
                ['title' => 'Вес куба доски', 'slug' => 'board-weight', 'template' => 'default', 'description' => 'Рассчитайте вес деревянных досок'],
                ['title' => 'Размеры и вес кабельных барабанов', 'slug' => 'cable-drum-dimensions', 'template' => 'default', 'description' => 'Определите параметры кабельных барабанов'],
                ['title' => 'Размеры кирпича', 'slug' => 'brick-dimensions', 'template' => 'default', 'description' => 'Узнайте стандартные размеры кирпича'],
                ['title' => 'Расход кирпича', 'slug' => 'brick-consumption', 'template' => 'brick-consumption', 'description' => 'Посчитайте нужное количество кирпича'],
                ['title' => 'Расчет кубов досок', 'slug' => 'wood-cubic-meters', 'template' => 'default', 'description' => 'Рассчитайте объем пиломатериалов'],
                ['title' => 'Сколько весит кирпич', 'slug' => 'brick-weight', 'template' => 'default', 'description' => 'Определите вес кирпича разных типов'],
            ],
            'tehnicheskie' => [
                ['title' => 'Выбор случайного слова из списка', 'slug' => 'random-word-picker', 'template' => 'default', 'description' => 'Выберите случайное слово из вашего списка'],
                ['title' => 'Генератор MD5', 'slug' => 'md5-generator', 'template' => 'default', 'description' => 'Генерируйте MD5 хеш для любого текста'],
                ['title' => 'Генератор профессий', 'slug' => 'profession-generator', 'template' => 'default', 'description' => 'Получите случайную профессию'],
                ['title' => 'Генератор случайных чисел', 'slug' => 'random-number-generator', 'template' => 'default', 'description' => 'Сгенерируйте случайные числа в диапазоне'],
                ['title' => 'Генератор столиц мира', 'slug' => 'world-capitals-generator', 'template' => 'default', 'description' => 'Получите случайную столицу мира'],
                ['title' => 'Генератор стран', 'slug' => 'countries-generator', 'template' => 'default', 'description' => 'Выберите случайную страну'],
                ['title' => 'Замена вхождений в тексте', 'slug' => 'text-replacement', 'template' => 'default', 'description' => 'Заменяйте слова в тексте быстро'],
                ['title' => 'Изменить регистр букв в тексте', 'slug' => 'text-case-converter', 'template' => 'default', 'description' => 'Преобразуйте текст в разные варианты написания'],
                ['title' => 'Исправление раскладки текста', 'slug' => 'keyboard-layout-fixer', 'template' => 'default', 'description' => 'Исправьте текст напечатанный не той раскладкой'],
                ['title' => 'Найти email адреса в тексте', 'slug' => 'email-extractor', 'template' => 'default', 'description' => 'Извлеките все email адреса из текста'],
                ['title' => 'Нумерация строк', 'slug' => 'line-numbering', 'template' => 'default', 'description' => 'Добавьте номера ко всем строкам текста'],
                ['title' => 'Перевернуть текст задом наперед', 'slug' => 'text-reverser', 'template' => 'default', 'description' => 'Разворните текст в обратном порядке'],
                ['title' => 'Перевод целых чисел в другие системы счисления', 'slug' => 'number-base-converter', 'template' => 'default', 'description' => 'Переводите числа между системами счисления'],
                ['title' => 'Перемешать список', 'slug' => 'list-shuffler', 'template' => 'default', 'description' => 'Случайно перемешайте элементы списка'],
                ['title' => 'Подсчёт количества одинаковых строк в списке', 'slug' => 'duplicate-lines-counter', 'template' => 'default', 'description' => 'Найдите количество повторений каждой строки'],
                ['title' => 'Подсчет количества символов', 'slug' => 'character-counter', 'template' => 'default', 'description' => 'Посчитайте символы в тексте'],
                ['title' => 'Расстояние Левенштейна', 'slug' => 'levenshtein-distance', 'template' => 'default', 'description' => 'Рассчитайте расстояние между двумя строками'],
                ['title' => 'Расчет показателя ARPDAU (Средняя выручка с одного пользователя)', 'slug' => 'arpdau-calculator', 'template' => 'default', 'description' => 'Посчитайте среднюю выручку на пользователя в день'],
                ['title' => 'Расчет показателя CAC (Customer Acquisition Cost)', 'slug' => 'cac-calculator', 'template' => 'default', 'description' => 'Рассчитайте стоимость привлечения клиента'],
                ['title' => 'Расчет показателя CPA (Cost Per Action)', 'slug' => 'cpa-calculator', 'template' => 'default', 'description' => 'Определите стоимость за одно действие'],
                ['title' => 'Расчет показателя CPC (Cost Per Click)', 'slug' => 'cpc-calculator', 'template' => 'default', 'description' => 'Рассчитайте стоимость одного клика'],
                ['title' => 'Расчет показателя CPL (Cost Per Lead)', 'slug' => 'cpl-calculator', 'template' => 'default', 'description' => 'Определите стоимость одного лида'],
                ['title' => 'Расчет показателя CPM (Cost Per Mile)', 'slug' => 'cpm-calculator', 'template' => 'default', 'description' => 'Рассчитайте стоимость за тысячу показов'],
                ['title' => 'Расчет показателя CPO (Cost Per Order)', 'slug' => 'cpo-calculator', 'template' => 'default', 'description' => 'Определите стоимость одного заказа'],
                ['title' => 'Расчет показателя CPV (Cost Per Visitor)', 'slug' => 'cpv-calculator', 'template' => 'default', 'description' => 'Рассчитайте стоимость привлечения одного посетителя'],
                ['title' => 'Расчет показателя CR (Коэффициент конверсии)', 'slug' => 'cr-calculator', 'template' => 'default', 'description' => 'Посчитайте процент конверсии'],
                ['title' => 'Расчет показателя CTR (Click Throught Rate)', 'slug' => 'ctr-calculator', 'template' => 'default', 'description' => 'Определите процент кликов'],
                ['title' => 'Расчёт показателя eCPM (Effective Cost Per Mille)', 'slug' => 'ecpm-calculator', 'template' => 'default', 'description' => 'Рассчитайте эффективную стоимость за тысячу показов'],
                ['title' => 'Расчет показателя EPC (Earnings Per Click)', 'slug' => 'epc-calculator', 'template' => 'default', 'description' => 'Определите заработок на один клик'],
                ['title' => 'Расчет показателя LTV (Lifetime Value)', 'slug' => 'ltv-calculator', 'template' => 'default', 'description' => 'Посчитайте полную ценность клиента'],
                ['title' => 'Сортировка списка по алфавиту и в обратном порядке', 'slug' => 'list-sorter', 'template' => 'default', 'description' => 'Быстро отсортируйте список'],
                ['title' => 'Транслитерация кириллицы в латиницу', 'slug' => 'transliterator', 'template' => 'default', 'description' => 'Переведите русский текст в латиницу'],
                ['title' => 'Удаление повторяющихся элементов списка', 'slug' => 'list-deduplicator', 'template' => 'default', 'description' => 'Удалите дубликаты из списка'],
                ['title' => 'Узнать IP сайта', 'slug' => 'ip-checker', 'template' => 'default', 'description' => 'Получите IP адрес по домену'],
            ],
            'transport' => [
                ['title' => 'Расход топлива для поездки на заданное расстояние', 'slug' => 'fuel-consumption-trip', 'template' => 'default', 'description' => 'Рассчитайте сколько топлива нужно для поездки'],
                ['title' => 'Расход топлива на 100 км', 'slug' => 'fuel-consumption-100km', 'template' => 'default', 'description' => 'Определите расход топлива на 100 километров'],
                ['title' => 'Расчет скорости автомобиля по длине тормозного пути', 'slug' => 'braking-distance-speed', 'template' => 'default', 'description' => 'Узнайте скорость по тормозному пути'],
            ],
            'ucheba-i-nauka' => [
                ['title' => 'Биссектриса треугольника', 'slug' => 'triangle-bisector', 'template' => 'default', 'description' => 'Рассчитайте длину биссектрисы треугольника'],
                ['title' => 'Возведение числа в степень', 'slug' => 'power-calculator', 'template' => 'default', 'description' => 'Возведите число в любую степень'],
                ['title' => 'Возведение экспоненты в степень', 'slug' => 'exponential-power', 'template' => 'default', 'description' => 'Рассчитайте экспоненту в степени'],
                ['title' => 'Вычисление НОД и НОК двух чисел', 'slug' => 'gcd-lcm-calculator', 'template' => 'default', 'description' => 'Найдите наибольший общий делитель и наименьшее общее кратное'],
                ['title' => 'Вычисление синуса, косинуса, тангенса и котангенса', 'slug' => 'trigonometric-functions', 'template' => 'default', 'description' => 'Вычислите тригонометрические функции'],
                ['title' => 'Деление с остатком', 'slug' => 'division-remainder', 'template' => 'default', 'description' => 'Разделите число с остатком'],
                ['title' => 'Калькулятор корней', 'slug' => 'square-root-calculator', 'template' => 'default', 'description' => 'Рассчитайте любой корень числа'],
                ['title' => 'Калькулятор процентов', 'slug' => 'percent-calculator', 'template' => 'percent', 'description' => 'Быстро рассчитайте проценты от числа'],
                ['title' => 'Калькулятор степеней', 'slug' => 'exponent-calculator', 'template' => 'default', 'description' => 'Возводите числа в степень'],
                ['title' => 'Квадрат разности', 'slug' => 'difference-square', 'template' => 'default', 'description' => 'Рассчитайте квадрат разности двух чисел'],
                ['title' => 'Квадрат суммы', 'slug' => 'sum-square', 'template' => 'default', 'description' => 'Вычислите квадрат суммы чисел'],
                ['title' => 'Квадратный корень', 'slug' => 'square-root', 'template' => 'default', 'description' => 'Найдите квадратный корень числа'],
                ['title' => 'Куб разности', 'slug' => 'difference-cube', 'template' => 'default', 'description' => 'Рассчитайте куб разности'],
                ['title' => 'Куб суммы', 'slug' => 'sum-cube', 'template' => 'default', 'description' => 'Вычислите куб суммы'],
                ['title' => 'Кубический корень', 'slug' => 'cube-root', 'template' => 'default', 'description' => 'Найдите кубический корень'],
                ['title' => 'Округление чисел', 'slug' => 'number-rounding', 'template' => 'default', 'description' => 'Округлите число до нужного количества знаков'],
                ['title' => 'Площадь круга', 'slug' => 'circle-area', 'template' => 'default', 'description' => 'Рассчитайте площадь круга'],
                ['title' => 'Преобразование обыкновенной дроби в десятичную дробь', 'slug' => 'fraction-to-decimal', 'template' => 'default', 'description' => 'Переведите дробь в десятичное число'],
                ['title' => 'Простые числа', 'slug' => 'prime-numbers', 'template' => 'default', 'description' => 'Найдите простые числа'],
                ['title' => 'Разность квадратов', 'slug' => 'difference-of-squares', 'template' => 'default', 'description' => 'Рассчитайте разность квадратов'],
                ['title' => 'Разность кубов', 'slug' => 'difference-of-cubes', 'template' => 'default', 'description' => 'Вычислите разность кубов'],
                ['title' => 'Среднее арифметическое нескольких чисел', 'slug' => 'arithmetic-mean', 'template' => 'default', 'description' => 'Найдите среднее арифметическое'],
                ['title' => 'Среднее гармоническое нескольких чисел', 'slug' => 'harmonic-mean', 'template' => 'default', 'description' => 'Посчитайте среднее гармоническое'],
                ['title' => 'Среднее геометрическое нескольких чисел', 'slug' => 'geometric-mean', 'template' => 'default', 'description' => 'Рассчитайте среднее геометрическое'],
                ['title' => 'Среднее квадратичное отклонение', 'slug' => 'standard-deviation', 'template' => 'default', 'description' => 'Вычислите стандартное отклонение'],
                ['title' => 'Средний балл успеваемости', 'slug' => 'average-grade', 'template' => 'default', 'description' => 'Рассчитайте средний балл'],
                ['title' => 'Сумма кубов', 'slug' => 'sum-of-cubes', 'template' => 'default', 'description' => 'Вычислите сумму кубов чисел'],
                ['title' => 'Сумма чисел от 1 до N', 'slug' => 'sum-1-to-n', 'template' => 'default', 'description' => 'Найдите сумму всех чисел до N'],
                ['title' => 'Существует ли треугольник?', 'slug' => 'triangle-validator', 'template' => 'default', 'description' => 'Проверьте может ли существовать треугольник'],
                ['title' => 'Факториал числа', 'slug' => 'factorial', 'template' => 'default', 'description' => 'Рассчитайте факториал числа'],
                ['title' => 'Числа Фибоначчи', 'slug' => 'fibonacci', 'template' => 'default', 'description' => 'Вычислите числа Фибоначчи'],
            ],
            'finansy' => [
                ['title' => 'Балансовая стоимость акции', 'slug' => 'book-value-per-share', 'template' => 'default', 'description' => 'Определите балансовую стоимость акции'],
                ['title' => 'Доходность акций, дивидендов', 'slug' => 'dividend-yield', 'template' => 'default', 'description' => 'Рассчитайте доходность от дивидендов'],
                ['title' => 'Доходность дисконтных облигаций', 'slug' => 'bond-yield', 'template' => 'default', 'description' => 'Посчитайте доходность облигаций'],
                ['title' => 'Калькулятор бонусов', 'slug' => 'bonus-calculator', 'template' => 'default', 'description' => 'Рассчитайте размер бонуса'],
                ['title' => 'Калькулятор вкладов', 'slug' => 'deposit-calculator', 'template' => 'default', 'description' => 'Посчитайте доход от вклада'],
                ['title' => 'Калькулятор кэшбэка', 'slug' => 'cashback-calculator', 'template' => 'default', 'description' => 'Определите размер кэшбэка'],
                ['title' => 'Калькулятор Рантье', 'slug' => 'passive-income-calculator', 'template' => 'default', 'description' => 'Рассчитайте пассивный доход'],
                ['title' => 'Калькулятор скидок', 'slug' => 'discount-calculator', 'template' => 'default', 'description' => 'Быстро посчитайте скидку'],
                ['title' => 'Норма дивидендного дохода', 'slug' => 'dividend-return-rate', 'template' => 'default', 'description' => 'Определите норму дивидендного дохода'],
                ['title' => 'Период накопления суммы', 'slug' => 'savings-period-calculator', 'template' => 'default', 'description' => 'Узнайте за сколько накопится нужная сумма'],
                ['title' => 'Прибавление и вычитание процентов', 'slug' => 'compound-interest', 'template' => 'default', 'description' => 'Рассчитайте сложные проценты'],
                ['title' => 'Прибыль на акцию', 'slug' => 'earnings-per-share', 'template' => 'default', 'description' => 'Определите прибыль на одну акцию'],
                ['title' => 'Процентное изменение', 'slug' => 'percentage-change', 'template' => 'default', 'description' => 'Рассчитайте процент изменения'],
                ['title' => 'Разница в процентах', 'slug' => 'percentage-difference', 'template' => 'default', 'description' => 'Найдите процентную разницу'],
                ['title' => 'Расчет амортизации линейным способом', 'slug' => 'straight-line-depreciation', 'template' => 'default', 'description' => 'Посчитайте амортизацию'],
                ['title' => 'Расчет квартальной прибыли по депозиту', 'slug' => 'quarterly-deposit-profit', 'template' => 'default', 'description' => 'Определите квартальную прибыль'],
                ['title' => 'Расчет НДС', 'slug' => 'vat-calculator', 'template' => 'default', 'description' => 'Быстро рассчитайте НДС'],
                ['title' => 'Расчет НДФЛ', 'slug' => 'income-tax-calculator', 'template' => 'default', 'description' => 'Посчитайте налог на доход'],
                ['title' => 'Расчет отношения цена / прибыль', 'slug' => 'pe-ratio', 'template' => 'default', 'description' => 'Определите коэффициент P/E'],
                ['title' => 'Расчет процента девальвация валюты', 'slug' => 'currency-devaluation', 'template' => 'default', 'description' => 'Рассчитайте девальвацию валюты'],
                ['title' => 'Расчет суммы, равной ста процентам', 'slug' => 'full-sum-calculator', 'template' => 'default', 'description' => 'Найдите исходную сумму'],
                ['title' => 'Рентабельность активов (ROA)', 'slug' => 'return-on-assets', 'template' => 'default', 'description' => 'Посчитайте рентабельность активов'],
                ['title' => 'Рентабельность инвестиций (ROI)', 'slug' => 'return-on-investment', 'template' => 'default', 'description' => 'Определите доходность инвестиций'],
                ['title' => 'Рентабельность продаж (ROS)', 'slug' => 'return-on-sales', 'template' => 'default', 'description' => 'Рассчитайте рентабельность продаж'],
                ['title' => 'Рентабельность себестоимости (ROTC)', 'slug' => 'return-on-cost', 'template' => 'default', 'description' => 'Посчитайте рентабельность себестоимости'],
                ['title' => 'Рентабельность собственного капитала (ROE)', 'slug' => 'return-on-equity', 'template' => 'default', 'description' => 'Определите рентабельность капитала'],
                ['title' => 'Сравнение доходности двух проектов', 'slug' => 'compare-projects-roi', 'template' => 'default', 'description' => 'Сравните доходность разных проектов'],
                ['title' => 'Срок окупаемости', 'slug' => 'payback-period', 'template' => 'default', 'description' => 'Узнайте за сколько окупится инвестиция'],
                ['title' => 'Срок окупаемости майнинг фермы', 'slug' => 'mining-payback-period', 'template' => 'default', 'description' => 'Посчитайте окупаемость фермы'],
                ['title' => 'Стоимость рабочего времени', 'slug' => 'hourly-rate-calculator', 'template' => 'default', 'description' => 'Определите стоимость часа работы'],
                ['title' => 'Текущая доходность купонной облигации', 'slug' => 'bond-coupon-yield', 'template' => 'default', 'description' => 'Рассчитайте доходность облигации'],
            ],
        ];

        foreach ($calculators as $categorySlug => $calcs) {
            $category = Category::where('slug', $categorySlug)->first();

            if (!$category) {
                continue;
            }

            foreach ($calcs as $index => $calc) {
                $slug = $calc['slug'] ?? $this->makeSlug($calc['title']);
                $template = $calc['template'] ?? 'default';

                Calculator::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'category_id' => $category->id,
                        'title' => $calc['title'],
                        'template' => $template,
                        'description' => $calc['description'] ?? null,
                        'published' => $calc['published'] ?? true,
                        'active' => $calc['active'] ?? true,
                        'sort_order' => $index,
                    ]
                );
            }
        }
    }

    private function makeSlug(string $title): string
    {
        return mb_strtolower(
            preg_replace(
                ['/[^\w\s-]/u', '/\s+/', '/-+/'],
                ['', '-', '-'],
                $title
            ),
            'UTF-8'
        );
    }
}
