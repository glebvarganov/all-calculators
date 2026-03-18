import { useParams, Link } from 'react-router';
import { ChevronRight, Calculator } from 'lucide-react';
import { Header } from '../components/Header';
import { PercentCalculator } from '../components/calculators/PercentCalculator';
import { IMTCalculator } from '../components/calculators/IMTCalculator';
import { CreditCalculator } from '../components/calculators/CreditCalculator';

const calculatorData: Record<string, {
  title: string;
  description: string;
  category: string;
  categorySlug: string;
  component: React.ComponentType;
  about: string[];
  howToUse: string[];
  faq: Array<{ question: string; answer: string }>;
}> = {
  'kalkulyator-protsentov': {
    title: 'Калькулятор процентов',
    description: 'Быстрый расчет процентов от числа, процентного соотношения, прироста и уменьшения',
    category: 'Финансы',
    categorySlug: 'finansy',
    component: PercentCalculator,
    about: [
      'Калькулятор процентов — универсальный инструмент для выполнения различных операций с процентами. С его помощью можно рассчитать процент от числа, найти процентное соотношение двух чисел, вычислить на сколько процентов изменилось значение.',
      'Калькулятор незаменим в повседневной жизни: расчет скидок в магазине, определение процента выполнения плана, вычисление налогов и комиссий, анализ изменения цен и многое другое.',
      'Все вычисления выполняются мгновенно с точностью до двух знаков после запятой. Результаты можно скопировать или использовать для дальнейших расчетов.',
    ],
    howToUse: [
      'Выберите тип расчета: процент от числа, процентное соотношение или процент изменения',
      'Введите исходные данные в соответствующие поля',
      'Калькулятор автоматически покажет результат',
      'При необходимости измените значения для пересчета',
    ],
    faq: [
      {
        question: 'Как посчитать 20% от числа?',
        answer: 'Выберите режим "Процент от числа", введите число и укажите 20 в поле процентов. Например, 20% от 1000 = 200.',
      },
      {
        question: 'Как узнать, сколько процентов составляет одно число от другого?',
        answer: 'Используйте режим "Процентное соотношение". Введите первое число (часть) и второе число (целое). Калькулятор покажет, какой процент составляет первое число от второго.',
      },
      {
        question: 'Как рассчитать процент скидки?',
        answer: 'Используйте режим "Процент изменения". Введите старую цену и новую цену со скидкой. Калькулятор покажет процент уменьшения (размер скидки).',
      },
    ],
  },
  'kalkulyator-imt': {
    title: 'Калькулятор ИМТ',
    description: 'Расчет индекса массы тела по росту и весу с интерпретацией результата',
    category: 'Красота и здоровье',
    categorySlug: 'krasota-i-zdorove',
    component: IMTCalculator,
    about: [
      'Калькулятор индекса массы тела (ИМТ) — это простой и быстрый способ оценить соответствие веса и роста человека. ИМТ используется врачами и диетологами для первичной оценки здоровья и определения риска заболеваний, связанных с избыточным или недостаточным весом.',
      'Индекс массы тела рассчитывается по формуле: ИМТ = вес (кг) / рост² (м). Полученное значение сравнивается с установленными нормами ВОЗ для определения категории веса.',
      'Важно понимать, что ИМТ — это приблизительный показатель. Он не учитывает мышечную массу, тип телосложения, возраст и другие индивидуальные особенности. Для точной оценки здоровья рекомендуется консультация с врачом.',
    ],
    howToUse: [
      'Введите ваш рост в сантиметрах',
      'Укажите вес в килограммах',
      'Калькулятор автоматически рассчитает ИМТ',
      'Изучите интерпретацию результата и рекомендации',
    ],
    faq: [
      {
        question: 'Какой ИМТ считается нормальным?',
        answer: 'Нормальным считается ИМТ в диапазоне от 18.5 до 24.9. Значения ниже 18.5 указывают на недостаточный вес, выше 25 — на избыточный вес.',
      },
      {
        question: 'Точен ли расчет ИМТ для спортсменов?',
        answer: 'ИМТ может быть неточным для спортсменов с развитой мускулатурой, так как мышцы весят больше жира. В таких случаях рекомендуется использовать дополнительные методы оценки состава тела.',
      },
      {
        question: 'С какого возраста можно использовать калькулятор ИМТ?',
        answer: 'Данный калькулятор предназначен для взрослых от 18 лет. Для детей и подростков используются специальные таблицы ИМТ с учетом возраста и пола.',
      },
    ],
  },
  'kalkulyator-kredita': {
    title: 'Калькулятор кредита',
    description: 'Расчет ежемесячного платежа, переплаты и графика погашения кредита',
    category: 'Финансы',
    categorySlug: 'finansy',
    component: CreditCalculator,
    about: [
      'Калькулятор кредита помогает рассчитать основные параметры кредита: размер ежемесячного платежа, общую сумму выплат, переплату по процентам. Инструмент незаменим при планировании крупных покупок и выборе оптимальных условий кредитования.',
      'Калькулятор поддерживает два типа платежей: аннуитетные (равные платежи на весь срок) и дифференцированные (убывающие платежи). Аннуитетные платежи удобнее для планирования бюджета, а дифференцированные позволяют сэкономить на процентах.',
      'Все расчеты основаны на стандартных банковских формулах и дают точный результат. Вы можете менять параметры и сразу видеть, как это влияет на итоговую переплату.',
    ],
    howToUse: [
      'Введите сумму кредита в рублях',
      'Укажите процентную ставку годовых',
      'Выберите срок кредита в месяцах',
      'Выберите тип платежа (аннуитетный или дифференцированный)',
      'Изучите результаты расчета и график платежей',
    ],
    faq: [
      {
        question: 'В чем разница между аннуитетными и дифференцированными платежами?',
        answer: 'Аннуитетные платежи одинаковы каждый месяц, что удобно для планирования. Дифференцированные платежи уменьшаются со временем, первые платежи больше, но общая переплата меньше.',
      },
      {
        question: 'Учитывает ли калькулятор дополнительные комиссии банка?',
        answer: 'Калькулятор рассчитывает базовые платежи по процентной ставке. Дополнительные комиссии за выдачу, страховку или обслуживание нужно уточнять в банке и добавлять отдельно.',
      },
      {
        question: 'Можно ли использовать калькулятор для ипотеки?',
        answer: 'Да, калькулятор подходит для расчета любых кредитов, включая ипотеку. Для более точного расчета ипотеки рекомендуем использовать специализированный калькулятор ипотеки.',
      },
    ],
  },
};

export default function CalculatorPage() {
  const { slug } = useParams<{ slug: string }>();
  const calculator = slug ? calculatorData[slug] : null;

  if (!calculator) {
    return (
      <div className="min-h-screen bg-gray-50">
        <Header />
        <main className="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
          <div className="text-center">
            <h1 className="text-2xl font-semibold text-gray-900 mb-2">Калькулятор не найден</h1>
            <p className="text-gray-600 mb-6">К сожалению, запрашиваемый калькулятор не существует.</p>
            <Link to="/" className="text-blue-600 hover:text-blue-700 font-medium">
              Вернуться на главную
            </Link>
          </div>
        </main>
      </div>
    );
  }

  const CalculatorComponent = calculator.component;

  return (
    <div className="min-h-screen bg-gray-50">
      <Header />
      
      <main className="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        {/* Breadcrumbs */}
        <nav className="flex items-center gap-2 text-sm text-gray-600 mb-8">
          <Link to="/" className="hover:text-gray-900 transition-colors">
            Главная
          </Link>
          <ChevronRight className="h-4 w-4" />
          <Link to={`/category/${calculator.categorySlug}`} className="hover:text-gray-900 transition-colors">
            {calculator.category}
          </Link>
          <ChevronRight className="h-4 w-4" />
          <span className="text-gray-900">{calculator.title}</span>
        </nav>

        {/* Page Header */}
        <div className="mb-8">
          <div className="flex items-start gap-3 mb-3">
            <div className="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-600">
              <Calculator className="h-6 w-6 text-white" strokeWidth={2} />
            </div>
            <div>
              <h1 className="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                {calculator.title}
              </h1>
              <p className="text-base md:text-lg text-gray-600">
                {calculator.description}
              </p>
            </div>
          </div>
        </div>

        {/* Calculator */}
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
          <div className="lg:col-span-2">
            <CalculatorComponent />
          </div>

          {/* Sidebar */}
          <div className="space-y-6">
            {/* How to use */}
            <div className="bg-white rounded-xl border border-gray-200 p-6">
              <h3 className="text-lg font-semibold text-gray-900 mb-4">Как использовать</h3>
              <ol className="space-y-3">
                {calculator.howToUse.map((step, index) => (
                  <li key={index} className="flex gap-3 text-sm text-gray-600">
                    <span className="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-50 text-blue-600 font-medium text-xs">
                      {index + 1}
                    </span>
                    <span className="pt-0.5">{step}</span>
                  </li>
                ))}
              </ol>
            </div>

            {/* Related calculators */}
            <div className="bg-white rounded-xl border border-gray-200 p-6">
              <h3 className="text-lg font-semibold text-gray-900 mb-4">Похожие калькуляторы</h3>
              <div className="space-y-3">
                <Link
                  to="/calculator/kalkulyator-protsentov"
                  className="block p-3 rounded-lg hover:bg-gray-50 transition-colors"
                >
                  <div className="font-medium text-gray-900 text-sm mb-1">Калькулятор процентов</div>
                  <div className="text-xs text-gray-500">Расчет процентов от числа</div>
                </Link>
                <Link
                  to="/calculator/kalkulyator-imt"
                  className="block p-3 rounded-lg hover:bg-gray-50 transition-colors"
                >
                  <div className="font-medium text-gray-900 text-sm mb-1">Калькулятор ИМТ</div>
                  <div className="text-xs text-gray-500">Индекс массы тела</div>
                </Link>
                <Link
                  to="/calculator/kalkulyator-kredita"
                  className="block p-3 rounded-lg hover:bg-gray-50 transition-colors"
                >
                  <div className="font-medium text-gray-900 text-sm mb-1">Калькулятор кредита</div>
                  <div className="text-xs text-gray-500">Расчет платежей по кредиту</div>
                </Link>
              </div>
            </div>
          </div>
        </div>

        {/* About Section */}
        <section className="bg-white rounded-2xl border border-gray-200 p-8 md:p-12 mb-12">
          <h2 className="text-2xl md:text-3xl font-semibold text-gray-900 mb-6">
            О калькуляторе
          </h2>
          <div className="space-y-4 text-gray-600 leading-relaxed">
            {calculator.about.map((paragraph, index) => (
              <p key={index}>{paragraph}</p>
            ))}
          </div>
        </section>

        {/* FAQ */}
        <section className="mb-12">
          <h2 className="text-2xl md:text-3xl font-semibold text-gray-900 mb-8">
            Часто задаваемые вопросы
          </h2>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            {calculator.faq.map((item, index) => (
              <div key={index} className="bg-white rounded-xl border border-gray-200 p-6">
                <h3 className="font-semibold text-gray-900 mb-3">{item.question}</h3>
                <p className="text-sm text-gray-600 leading-relaxed">{item.answer}</p>
              </div>
            ))}
          </div>
        </section>
      </main>

      {/* Footer */}
      <footer className="border-t border-gray-200 bg-white mt-16 md:mt-24">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-8 mb-8">
            <div>
              <h3 className="text-sm font-semibold text-gray-900 mb-3">Категории</h3>
              <ul className="space-y-2 text-sm text-gray-600">
                <li><Link to="/category/finansy" className="hover:text-gray-900">Финансы</Link></li>
                <li><Link to="/category/tehnicheskie" className="hover:text-gray-900">Технические</Link></li>
                <li><Link to="/category/ucheba-i-nauka" className="hover:text-gray-900">Учеба и наука</Link></li>
              </ul>
            </div>
            <div>
              <h3 className="text-sm font-semibold text-gray-900 mb-3">Популярное</h3>
              <ul className="space-y-2 text-sm text-gray-600">
                <li><Link to="/calculator/kalkulyator-imt" className="hover:text-gray-900">ИМТ калькулятор</Link></li>
                <li><Link to="/calculator/konverter-valyut" className="hover:text-gray-900">Конвертер валют</Link></li>
                <li><Link to="/calculator/kalkulyator-protsentov" className="hover:text-gray-900">Калькулятор %</Link></li>
              </ul>
            </div>
            <div>
              <h3 className="text-sm font-semibold text-gray-900 mb-3">Компания</h3>
              <ul className="space-y-2 text-sm text-gray-600">
                <li><a href="/about" className="hover:text-gray-900">О нас</a></li>
                <li><a href="/contact" className="hover:text-gray-900">Контакты</a></li>
                <li><a href="/privacy" className="hover:text-gray-900">Политика</a></li>
              </ul>
            </div>
            <div>
              <h3 className="text-sm font-semibold text-gray-900 mb-3">Помощь</h3>
              <ul className="space-y-2 text-sm text-gray-600">
                <li><a href="/faq" className="hover:text-gray-900">FAQ</a></li>
                <li><a href="/support" className="hover:text-gray-900">Поддержка</a></li>
                <li><a href="/api" className="hover:text-gray-900">API</a></li>
              </ul>
            </div>
          </div>
          <div className="pt-8 border-t border-gray-200">
            <p className="text-sm text-gray-600">
              © 2026 All-Calculators.ru. Все права защищены.
            </p>
          </div>
        </div>
      </footer>
    </div>
  );
}
