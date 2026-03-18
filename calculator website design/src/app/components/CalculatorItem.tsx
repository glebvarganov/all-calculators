import { ArrowRight } from 'lucide-react';
import { Link } from 'react-router';

interface CalculatorItemProps {
  title: string;
  description: string;
  category: string;
  slug?: string;
}

export function CalculatorItem({ title, description, category, slug }: CalculatorItemProps) {
  // Create slug from title if not provided
  const calculatorSlug = slug || title
    .toLowerCase()
    .replace(/\s+/g, '-')
    .replace(/[^\w\-]+/g, '')
    .replace(/\-\-+/g, '-');

  return (
    <Link
      to={`/calculator/${calculatorSlug}`}
      className="group flex items-start justify-between gap-4 p-4 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 transition-all duration-200"
    >
      <div className="flex-1 min-w-0">
        <div className="flex items-center gap-2 mb-1">
          <h4 className="text-sm font-medium text-gray-900">{title}</h4>
        </div>
        <p className="text-sm text-gray-500 line-clamp-1">{description}</p>
        <span className="inline-block mt-2 text-xs text-gray-400">{category}</span>
      </div>
      <ArrowRight className="h-4 w-4 text-gray-400 group-hover:text-gray-600 group-hover:translate-x-0.5 transition-all shrink-0 mt-0.5" />
    </Link>
  );
}