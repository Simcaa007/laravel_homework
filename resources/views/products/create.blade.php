<x-app-layout>
    <div class="max-w-2xl mx-auto p-6 bg-white shadow-md rounded-lg mt-10">
        <h2 class="text-2xl font-bold mb-6">Nový produkt</h2>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg border border-red-400">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-bold">Název produktu</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <div class="mb-4">
                <label class="block font-bold">Kategorie</label>
                <select name="category" class="w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">Vyberte kategorii</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"> {{ $cat->name }} </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-bold">Cena</label>
                <input type="number" name="price" step="0.01" value="{{ old('price') }}" class="w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <div class="mb-4">
                <label class="block font-bold">Popisek</label>
                <textarea name="description" rows="4" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('description') }}</textarea>
            </div>

            <div class="mb-6 flex items-center">
                <input type="checkbox" name="is_available" value="1" id="is_available" {{ old('is_available') ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm">
                <label for="is_available" class="ml-2">Produkt je dostupný</label>
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md font-semibold uppercase tracking-widest hover:bg-gray-700">
                    Uložit produkt
                </button>
                <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:underline">Zrušit</a>
            </div>
        </form>
    </div>
</x-app-layout>