@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-gray-50 border-gray-200 focus:border-green-500 focus:ring-green-500 focus:ring-2 focus:ring-offset-0 rounded-lg shadow-none text-gray-900 text-sm transition duration-150']) }}>
