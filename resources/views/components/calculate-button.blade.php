<button
    type="button"
    id="{{ $id }}"
    class="w-full py-3 px-6 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold rounded-lg transition-colors text-base"
    data-calculator="{{ $calculator }}"
>
    {{ $text ?? 'Рассчитать' }}
</button>
