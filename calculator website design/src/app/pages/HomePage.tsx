import { 
  Home, 
  Clock, 
  RefreshCw, 
  Heart, 
  Hammer, 
  Settings, 
  Car, 
  GraduationCap, 
  DollarSign,
  TrendingUp,
  Zap,
  Shield,
  Smartphone,
  FileText
} from 'lucide-react';
import { Header } from '../components/Header';
import { CategoryCard } from '../components/CategoryCard';
import { CalculatorItem } from '../components/CalculatorItem';
import { FeatureCard } from '../components/FeatureCard';
import { FAQItem } from '../components/FAQItem';

const categories = [
  { icon: Home, title: 'Быт', count: 7, color: 'bg-amber-600', slug: 'byt' },
  { icon: Clock, title: 'Дата и время', count: 13, color: 'bg-blue-600', slug: 'data-i-vremya' },
  { icon: RefreshCw, title: 'Конвертеры', count: 5, color: 'bg-green-600', slug: 'konvertery' },
  { icon: Heart, title: 'Красота и здоровье', count: 2, color: 'bg-pink-600', slug: 'krasota-i-zdorove' },
  { icon: Hammer, title: 'Строительство', count: 6, color: 'bg-orange-600', slug: 'stroitelstvo' },
  { icon: Settings, title: 'Технические', count: 34, color: 'bg-gray-700', slug: 'tehnicheskie' },
  { icon: Car, title: 'Транспорт', count: 3, color: 'bg-indigo-600', slug: 'transport' },
  { icon: GraduationCap, title: 'Учеба и наука', count: 31, color: 'bg-purple-600', slug: 'ucheba-i-nauka' },
  { icon: DollarSign, title: 'Финансы', count: 31, color: 'bg-teal-600', slug: 'finansy' },
];

const popularCalculators = [
  { title: 'Калькулятор ИМТ', description: 'Расчет индекса массы тела', category: 'Красота и здоровье', slug: 'kalkulyator-imt' },
  { title: 'Конвертер валют', description: 'Перевод валют по актуальным курсам', category: 'Финансы', slug: 'konverter-valyut' },
  { title: 'Калькулятор процентов', description: 'Расчет процентов от числа', category: 'Финансы', slug: 'kalkulyator-protsentov' },
  { title: 'Калькулятор расхода топлива', description: 'Расчет потребления топлива автомобиля', category: 'Транспорт', slug: 'kalkulyator-rashoda-topliva' },
  { title: 'Конвертер единиц', description: 'Перевод между метрическими и имперскими единицами', category: 'Конвертеры', slug: 'konverter-edinits' },
  { title: 'Калькулятор кредита', description: 'Расчет ежемесячных платежей по кредиту', category: 'Финансы', slug: 'kalkulyator-kredita' },
];

const features = [
  {
    icon: Zap,
    title: 'Быстрые расчеты',
    description: 'Мгновенные вычисления без задержек. Все калькуляторы работают прямо в браузере и не требуют загрузки данных на сервер.',
  },
  {
    icon: Shield,
    title: 'Безопасность данных',
    description: 'Все расчеты выполняются локально на вашем устройстве. Мы не собираем и не храним ваши персональные данные.',
  },
  {
    icon: Smartphone,
    title: 'Работает везде',
    description: 'Адаптивный дизайн для всех устройств - компьютеры, планшеты и смартфоны. Доступ к калькуляторам в любое время.',
  },
  {
    icon: FileText,
    title: 'Точность расчетов',
    description: 'Все формулы проверены и протестированы. Мы используем актуальные данные и стандартные методики расчетов.',
  },
];

const faqs = [
  {
    question: 'Нужна ли регистрация для использования калькуляторов?',
    answer: 'Нет, все калькуляторы на нашем сайте полностью бесплатны и не требуют регистрации. Вы можете начать использовать любой калькулятор сразу после перехода на страницу.',
  },
  {
    question: 'Сохраняются ли мои данные при расчетах?',
    answer: 'Все расчеты производятся локально в вашем браузере. Мы не отправляем введенные данные на сервер и не сохраняем их. Ваша конфиденциальность для нас важна.',
  },
  {
    question: 'Насколько точны расчеты калькуляторов?',
    answer: 'Мы используем проверенные математические формулы и актуальные данные. Все калькуляторы регулярно тестируются на точность. Однако для важных решений рекомендуем дополнительно консультироваться со специалистами.',
  },
  {
    question: 'Можно ли использовать калькуляторы на мобильных устройствах?',
    answer: 'Да, все наши калькуляторы полностью адаптированы для мобильных устройств. Интерфейс автоматически подстраивается под размер экрана вашего телефона или планшета.',
  },
  {
    question: 'Как часто добавляются новые калькуляторы?',
    answer: 'Мы постоянно работаем над расширением коллекции калькуляторов. Новые инструменты добавляются регулярно на основе запросов пользователей и анализа популярных тем.',
  },
  {
    question: 'Что делать, если я нашел ошибку в расчетах?',
    answer: 'Если вы обнаружили неточность в работе калькулятора, пожалуйста, свяжитесь с нами через форму обратной связи. Мы оперативно проверим информацию и исправим ошибку.',
  },
];

export default function HomePage() {
  return (
    <div className="min-h-screen bg-gray-50">
      <Header />
      
      <main className="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        {/* Hero Section */}
        <div className="mb-12 md:mb-16">
          <h1 className="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-3 tracking-tight">
            Онлайн калькуляторы
          </h1>
          <p className="text-base md:text-lg text-gray-600 max-w-3xl">
            Более 130 бесплатных калькуляторов для решения повседневных задач. 
            Быстро, точно и без регистрации.
          </p>
        </div>

        {/* Popular Calculators */}
        <section className="mb-12 md:mb-16">
          <div className="flex items-center gap-2 mb-6">
            <TrendingUp className="h-5 w-5 text-gray-900" />
            <h2 className="text-xl md:text-2xl font-semibold text-gray-900">
              Популярные калькуляторы
            </h2>
          </div>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            {popularCalculators.map((calc) => (
              <CalculatorItem
                key={calc.title}
                title={calc.title}
                description={calc.description}
                category={calc.category}
                slug={calc.slug}
              />
            ))}
          </div>
        </section>

        {/* Categories */}
        <section className="mb-12">
          <h2 className="text-xl md:text-2xl font-semibold text-gray-900 mb-6">
            Все категории
          </h2>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            {categories.map((category) => (
              <CategoryCard
                key={category.title}
                icon={category.icon}
                title={category.title}
                count={category.count}
                color={category.color}
                slug={category.slug}
              />
            ))}
          </div>
        </section>

        {/* Stats */}
        <section className="border-t border-gray-200 pt-12">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div>
              <div className="text-3xl md:text-4xl font-bold text-gray-900 mb-1">132</div>
              <div className="text-sm text-gray-600">Калькуляторов</div>
            </div>
            <div>
              <div className="text-3xl md:text-4xl font-bold text-gray-900 mb-1">9</div>
              <div className="text-sm text-gray-600">Категорий</div>
            </div>
            <div>
              <div className="text-3xl md:text-4xl font-bold text-gray-900 mb-1">100%</div>
              <div className="text-sm text-gray-600">Бесплатно</div>
            </div>
            <div>
              <div className="text-3xl md:text-4xl font-bold text-gray-900 mb-1">24/7</div>
              <div className="text-sm text-gray-600">Доступность</div>
            </div>
          </div>
        </section>

        {/* Features */}
        <section className="mt-16 md:mt-24">
          <h2 className="text-2xl md:text-3xl font-semibold text-gray-900 mb-4 text-center">
            Почему выбирают наш сервис
          </h2>
          <p className="text-center text-gray-600 mb-12 max-w-2xl mx-auto">
            All-Calculators.ru — это современный сервис онлайн калькуляторов, который помогает 
            миллионам пользователей ежедневно решать вычислительные задачи быстро и эффективно.
          </p>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            {features.map((feature) => (
              <FeatureCard
                key={feature.title}
                icon={feature.icon}
                title={feature.title}
                description={feature.description}
              />
            ))}
          </div>
        </section>

        {/* About Section */}
        <section className="mt-16 md:mt-24 bg-white rounded-2xl border border-gray-200 p-8 md:p-12">
          <h2 className="text-2xl md:text-3xl font-semibold text-gray-900 mb-6">
            О сервисе онлайн калькуляторов
          </h2>
          <div className="space-y-4 text-gray-600 leading-relaxed">
            <p>
              <strong className="text-gray-900">All-Calculators.ru</strong> — это бесплатный сервис онлайн калькуляторов, 
              созданный для решения повседневных вычислительных задач. В современной жизни мы постоянно сталкиваемся 
              с необходимостью производить расчеты: от простых финансовых подсчетов до сложных инженерных вычислений.
            </p>
            <p>
              Наша коллекция включает более <strong className="text-gray-900">130 специализированных калькуляторов</strong>, 
              разделенных на 9 тематических категорий. Каждый инструмент разработан с учетом реальных потребностей 
              пользователей и проверен на точность расчетов.
            </p>
            <p>
              Мы понимаем важность конфиденциальности, поэтому все расчеты выполняются локально в вашем браузере. 
              Ваши данные не передаются на сервер и не сохраняются. Сервис работает 24/7, не требует регистрации 
              и полностью бесплатен для всех пользователей.
            </p>
          </div>
        </section>

        {/* Categories Description */}
        <section className="mt-16 md:mt-24">
          <h2 className="text-2xl md:text-3xl font-semibold text-gray-900 mb-6">
            Категории калькуляторов
          </h2>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="bg-white rounded-xl border border-gray-200 p-6">
              <h3 className="text-lg font-semibold text-gray-900 mb-3">Финансовые калькуляторы</h3>
              <p className="text-sm text-gray-600 leading-relaxed mb-4">
                Инструменты для расчета кредитов, ипотеки, депозитов, налогов и других финансовых операций. 
                Конвертер валют с актуальными курсами, калькулятор процентов, расчет доходности инвестиций.
              </p>
              <a href="/category/finansy" className="text-sm font-medium text-blue-600 hover:text-blue-700">
                31 калькулятор →
              </a>
            </div>
            
            <div className="bg-white rounded-xl border border-gray-200 p-6">
              <h3 className="text-lg font-semibold text-gray-900 mb-3">Технические калькуляторы</h3>
              <p className="text-sm text-gray-600 leading-relaxed mb-4">
                Инженерные и научные калькуляторы для профессионалов. Расчет электрических цепей, 
                конструкций, материалов. Конвертеры единиц измерения и специализированные инструменты.
              </p>
              <a href="/category/tehnicheskie" className="text-sm font-medium text-blue-600 hover:text-blue-700">
                34 калькулятора →
              </a>
            </div>
            
            <div className="bg-white rounded-xl border border-gray-200 p-6">
              <h3 className="text-lg font-semibold text-gray-900 mb-3">Учеба и наука</h3>
              <p className="text-sm text-gray-600 leading-relaxed mb-4">
                Математические, физические и химические калькуляторы для студентов и школьников. 
                Решение уравнений, расчет функций, статистические вычисления и многое другое.
              </p>
              <a href="/category/ucheba-i-nauka" className="text-sm font-medium text-blue-600 hover:text-blue-700">
                31 калькулятор →
              </a>
            </div>
            
            <div className="bg-white rounded-xl border border-gray-200 p-6">
              <h3 className="text-lg font-semibold text-gray-900 mb-3">Дата и время</h3>
              <p className="text-sm text-gray-600 leading-relaxed mb-4">
                Калькулятор�� для работы с датами: расчет возраста, разницы между датами, 
                добавление и вычитание дней. Калькулятор рабочих дней и праздников.
              </p>
              <a href="/category/data-i-vremya" className="text-sm font-medium text-blue-600 hover:text-blue-700">
                13 калькуляторов →
              </a>
            </div>
          </div>
        </section>

        {/* FAQ */}
        <section className="mt-16 md:mt-24">
          <h2 className="text-2xl md:text-3xl font-semibold text-gray-900 mb-8 text-center">
            Часто задаваемые вопросы
          </h2>
          <div className="max-w-3xl mx-auto bg-white rounded-2xl border border-gray-200 p-6 md:p-8">
            {faqs.map((faq) => (
              <FAQItem key={faq.question} question={faq.question} answer={faq.answer} />
            ))}
          </div>
        </section>

        {/* SEO Text */}
        <section className="mt-16 md:mt-24 text-sm text-gray-600 leading-relaxed space-y-4">
          <p>
            <strong className="text-gray-900">Онлайн калькуляторы</strong> стали неотъемлемой частью нашей повседневной жизни. 
            Будь то расчет кредита, конвертация валют, определение индекса массы тела или вычисление строительных материалов — 
            бесплатные калькуляторы онлайн помогают экономить время и избегать ошибок в расчетах.
          </p>
          <p>
            На нашем сайте представлены калькуляторы для всех сфер жизни: <strong className="text-gray-900">финансовые калькуляторы</strong> для 
            расчета кредитов и ипотеки, <strong className="text-gray-900">конвертеры валют</strong> с актуальными курсами, 
            калькуляторы для строительства и ремонта, инструменты для здоровья и фитнеса, научные и инженерные калькуляторы.
          </p>
          <p>
            Все наши <strong className="text-gray-900">калькуляторы онлайн бесплатно</strong> доступны без регистрации и смс. 
            Вы можете использовать любой калькулятор прямо сейчас с к��мпьютера, планшета или смартфона. 
            Простой и понятный интерфейс делает работу с калькуляторами быстрой и комфортной.
          </p>
        </section>
      </main>

      {/* Footer */}
      <footer className="border-t border-gray-200 bg-white mt-16 md:mt-24">
        <div className="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-8 mb-8">
            <div>
              <h3 className="text-sm font-semibold text-gray-900 mb-3">Категории</h3>
              <ul className="space-y-2 text-sm text-gray-600">
                <li><a href="/category/finansy" className="hover:text-gray-900">Финансы</a></li>
                <li><a href="/category/tehnicheskie" className="hover:text-gray-900">Технические</a></li>
                <li><a href="/category/ucheba-i-nauka" className="hover:text-gray-900">Учеба и наука</a></li>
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