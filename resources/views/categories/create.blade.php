<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Vytvořit novou kategorii') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Název kategorie</label>
                        <input type="text" name="name" id="name" 
                               value="{{ old('name') }}" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                        
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }} </p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Uložit kategorii
                        </button>
                        <a href="{{ route('categories.index') }}" class="text-sm text-gray-600 hover:underline">Zrušit</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>