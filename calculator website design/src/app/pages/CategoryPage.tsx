import { useParams, Link } from 'react-router';
import { ChevronRight, DollarSign } from 'lucide-react';
import { Header } from '../components/Header';
import { CalculatorItem } from '../components/CalculatorItem';

const categoryData: Record<string, {
  title: string;
  description: string;
  icon: any;
  color: string;
  calculators: Array<{ title: string; description: string }>;
  seoText: string[];
}> = {
  'finansy': {
    title: 'Финансы',
    description: 'Финансовые калькуляторы для расчета кредитов, депозитов, налогов, конвертации валют и других денежных операций',
    icon: DollarSign,
    color: 'bg-teal-600',
    calculators: [
      { title: 'Калькулятор кредита', description: 'Расчет ежемесячных платежей по кредиту с учетом процентной ставки' },
      { title: 'Калькулятор ипотеки', description: 'Расчет ипотечного кредита, переплаты и графика платежей' },
      { title: 'Конвертер валют', description: 'Перевод между валютами по актуальным курсам ЦБ РФ' },
      { title: 'Калькулятор процентов', description: 'Расчет процентов от числа, процентного соотношения и прироста' },
      { title: 'Калькулятор депозита', description: 'Расчет доходности вклада с учетом капитализации процентов' },
      { title: 'Калькулятор НДС', description: 'Выделение и начисление НДС 20% для бухгалтерских расчетов' },
      { title: 'Калькулятор НДФЛ', description: 'Расчет налога на доходы физических лиц' },
      { title: 'Калькулятор досрочного погашения', description: 'Расчет экономии при досрочном погашении кредита' },
      { title: 'Калькулятор аннуитетных платежей', description: 'Расчет графика аннуитетных платежей по кредиту' },
      { title: 'Калькулятор дифференцированных платежей', description: 'Расчет убывающих платежей по кредиту' },
      { title: 'Калькулятор рефинансирования', description: 'Расчет выгоды от рефинансирования кредита' },
      { title: 'Калькулятор инвестиций', description: 'Расчет доходности инвестиционного портфеля' },
      { title: 'Калькулятор сложных процентов', description: 'Расчет накоплений с учетом реинвестирования' },
      { title: 'Калькулятор инфляции', description: 'Расчет влияния инфляции на покупательную способность' },
      { title: 'Калькулятор стоимости акций', description: 'Оценка справедливой стоимости акций компании' },
      { title: 'Калькулятор облигаций', description: 'Расчет доходности облигаций и купонных выплат' },
      { title: 'Калькулятор пенсионных накоплений', description: 'Прогноз размера пенсионных накоплений' },
      { title: 'Калькулятор ОСАГО', description: 'Расчет стоимости обязательного страхования автомобиля' },
      { title: 'Калькулятор КАСКО', description: 'Расчет стоимости добровольного страхования транспорта' },
      { title: 'Калькулятор лизинга', description: 'Расчет платежей по лизингу автомобиля или оборудования' },
      { title: 'Калькулятор налога на имущество', description: 'Расчет налога на недвижимое имущество' },
      { title: 'Калькулятор транспортного налога', description: 'Расчет транспортного налога для автовладельцев' },
      { title: 'Калькулятор налога с продажи квартиры', description: 'Расчет НДФЛ при продаже недвижимости' },
      { title: 'Калькулятор материнского капитала', description: 'Расчет использования материнского капитала в ипотеке' },
      { title: 'Калькулятор семейной ипотеки', description: 'Расчет льготной ипотеки для семей с детьми' },
      { title: 'Калькулятор зарплаты', description: 'Расчет чистой зарплаты после уплаты налогов' },
      { title: 'Калькулятор отпускных', description: 'Расчет суммы отпускных выплат' },
      { title: 'Калькулятор больничного', description: 'Расчет пособия по временной нетрудоспособности' },
      { title: 'Калькулятор командировочных', description: 'Расчет суточных и командировочных расходов' },
      { title: 'Калькулятор алиментов', description: 'Расчет размера алиментов на детей' },
      { title: 'Калькулятор пени', description: 'Расчет пени за просрочку платежей' },
    ],
    seoText: [
      'Финансовые калькуляторы — это незаменимые инструменты для планирования личного и семейного бюджета, принятия важных финансовых решений. С их помощью можно быстро и точно рассчитать кредитные платежи, доходность инвестиций, налоговые обязательства и многое другое.',
      'Калькулятор кредита позволяет рассчитать ежемесячный платеж, общую сумму переплаты и график погашения для любого типа кредита. Калькулятор ипотеки поможет спланировать покупку жилья и выбрать оптимальные условия кредитования с учетом первоначального взноса и процентной ставки.',
      'Конвертер валют использует актуальные курсы Центрального Банка РФ для точного пересчета денежных сумм между различными валютами. Калькулятор НДС незаменим для бухгалтеров и предпринимателей при расчете налога на добавленную стоимость.',
      'Все финансовые калькуляторы работают онлайн бесплатно и не требуют регистрации. Расчеты выполняются мгновенно с использованием проверенных формул и актуальных данных. Результаты можно сохранить или распечатать для дальнейшего использования.',
    ],
  },
};

export default function CategoryPage() {
  const { slug } = useParams<{ slug: string }>();
  const category = slug ? categoryData[slug] : null;

  if (!category) {
    return (
      <div className="min-h-screen bg-gray-50">
        <Header />
        <main className="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
          <div className="text-center">
            <h1 className="text-2xl font-semibold text-gray-900 mb-2">Категория не найдена</h1>
            <p className="text-gray-600 mb-6">К сожалению, запрашиваемая категория не существует.</p>
            <Link to="/" className="text-blue-600 hover:text-blue-700 font-medium">
              Вернуться на главную
            </Link>
          </div>
        </main>
      </div>
    );
  }

  const Icon = category.icon;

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
          <span className="text-gray-900">{category.title}</span>
        </nav>

        {/* Category Header */}
        <div className="mb-12">
          <div className="flex items-start gap-4 mb-4">
            <div className={`flex h-14 w-14 shrink-0 items-center justify-center rounded-xl ${category.color}`}>
              <Icon className="h-7 w-7 text-white" strokeWidth={2} />
            </div>
            <div>
              <h1 className="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                {category.title}
              </h1>
              <p className="text-base md:text-lg text-gray-600">
                {category.description}
              </p>
            </div>
          </div>
          
          <div className="flex items-center gap-6 mt-6 text-sm text-gray-600">
            <div>
              <span className="font-semibold text-gray-900">{category.calculators.length}</span> калькуляторов
            </div>
            <div>Бесплатно и без регистрации</div>
          </div>
        </div>

        {/* Calculators List */}
        <section className="mb-16">
          <h2 className="text-xl md:text-2xl font-semibold text-gray-900 mb-6">
            Все калькуляторы категории
          </h2>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            {category.calculators.map((calc) => (
              <CalculatorItem
                key={calc.title}
                title={calc.title}
                description={calc.description}
                category={category.title}
              />
            ))}
          </div>
        </section>

        {/* SEO Text */}
        <section className="bg-white rounded-2xl border border-gray-200 p-8 md:p-12 mb-12">
          <h2 className="text-2xl md:text-3xl font-semibold text-gray-900 mb-6">
            О калькуляторах категории "{category.title}"
          </h2>
          <div className="space-y-4 text-gray-600 leading-relaxed">
            {category.seoText.map((paragraph, index) => (
              <p key={index}>{paragraph}</p>
            ))}
          </div>
        </section>

        {/* Related Categories */}
        <section>
          <h2 className="text-xl md:text-2xl font-semibold text-gray-900 mb-6">
            Другие популярные категории
          </h2>
          <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <Link
              to="/category/tehnicheskie"
              className="flex items-center gap-3 p-4 rounded-xl border border-gray-200 bg-white hover:border-gray-300 hover:shadow-sm transition-all"
            >
              <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gray-700">
                <span className="text-white text-sm font-semibold">34</span>
              </div>
              <div>
                <h3 className="font-medium text-gray-900">Технические</h3>
                <p className="text-xs text-gray-500">34 калькулятора</p>
              </div>
            </Link>

            <Link
              to="/category/ucheba-i-nauka"
              className="flex items-center gap-3 p-4 rounded-xl border border-gray-200 bg-white hover:border-gray-300 hover:shadow-sm transition-all"
            >
              <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-purple-600">
                <span className="text-white text-sm font-semibold">31</span>
              </div>
              <div>
                <h3 className="font-medium text-gray-900">Учеба и наука</h3>
                <p className="text-xs text-gray-500">31 калькулятор</p>
              </div>
            </Link>

            <Link
              to="/category/data-i-vremya"
              className="flex items-center gap-3 p-4 rounded-xl border border-gray-200 bg-white hover:border-gray-300 hover:shadow-sm transition-all"
            >
              <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-600">
                <span className="text-white text-sm font-semibold">13</span>
              </div>
              <div>
                <h3 className="font-medium text-gray-900">Дата и время</h3>
                <p className="text-xs text-gray-500">13 калькуляторов</p>
              </div>
            </Link>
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
                <li><a href="/calc/imt" className="hover:text-gray-900">ИМТ калькулятор</a></li>
                <li><a href="/calc/currency" className="hover:text-gray-900">Конвертер валют</a></li>
                <li><a href="/calc/percent" className="hover:text-gray-900">Калькулятор %</a></li>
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
