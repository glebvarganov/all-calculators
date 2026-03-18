import { LucideIcon } from 'lucide-react';
import { Link } from 'react-router';

interface CategoryCardProps {
  icon: LucideIcon;
  title: string;
  count: number;
  color: string;
  slug: string;
}

export function CategoryCard({ icon: Icon, title, count, color, slug }: CategoryCardProps) {
  return (
    <Link
      to={`/category/${slug}`}
      className="group relative flex items-start gap-4 p-5 rounded-xl border border-gray-200 bg-white hover:border-gray-300 hover:shadow-sm transition-all duration-200"
    >
      <div className={`flex h-11 w-11 shrink-0 items-center justify-center rounded-lg ${color}`}>
        <Icon className="h-5 w-5 text-white" strokeWidth={2} />
      </div>

      <div className="flex-1 min-w-0">
        <h3 className="text-base font-medium text-gray-900 group-hover:text-gray-700 transition-colors">
          {title}
        </h3>
        <p className="text-sm text-gray-500 mt-0.5">
          {count} {count === 1 ? 'калькулятор' : count < 5 ? 'калькулятора' : 'калькуляторов'}
        </p>
      </div>
    </Link>
  );
}