<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex items-center px-5 py-2.5 bg-red-500 hover:bg-red-600 text-white font-medium rounded-xl shadow-md transition duration-200'
]) }}>
    {{ $slot }}
</button>