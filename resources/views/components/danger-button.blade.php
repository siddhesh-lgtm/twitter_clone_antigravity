<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-5 py-2.5 bg-red-600 border border-transparent rounded-full font-semibold text-xs text-white uppercase tracking-widest shadow-md hover:bg-red-500 hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800']) }}>
    {{ $slot }}
</button>
