import { Calculator, Search } from 'lucide-react';

export function Header() {
  return (
    <header className="sticky top-0 z-50 w-full border-b border-gray-200 bg-white">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex h-16 items-center justify-between">
          <a href="/" className="flex items-center gap-3">
            <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-900">
              <Calculator className="h-5 w-5 text-white" />
            </div>
            <span className="text-lg font-semibold text-gray-900">All-Calculators</span>
          </a>

          <nav className="hidden md:flex items-center gap-8">
            <a href="/" className="text-sm text-gray-600 hover:text-gray-900 transition-colors">
              Главная
            </a>
            <a href="/all" className="text-sm text-gray-600 hover:text-gray-900 transition-colors">
              Все калькуляторы
            </a>
            <a href="/popular" className="text-sm text-gray-600 hover:text-gray-900 transition-colors">
              Популярные
            </a>
          </nav>

          <button className="flex items-center gap-2 px-3 py-1.5 text-sm text-gray-600 hover:text-gray-900 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
            <Search className="h-4 w-4" />
            <span className="hidden sm:inline">Поиск</span>
            <kbd className="hidden md:inline-block ml-2 px-2 py-0.5 text-xs bg-gray-100 border border-gray-200 rounded">
              Ctrl K
            </kbd>
          </button>
        </div>
      </div>
    </header>
  );
}