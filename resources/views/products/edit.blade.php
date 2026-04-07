<div style="background-color: #f8f9fa; padding: 40px; font-family: sans-serif;">
    <h2 style="margin-bottom: 20px; font-weight: bold; color: #333;">Upravit produkt: {{ $product->name }}</h2>

    <div style="background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 30px; max-width: 600px;">
        <form action="{{ route('product.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 15px;">
                <label style="display:block; color: #888; font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">Název produktu</label>
                <input type="text" name="name" value="{{ $product->name }}" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; color: #888; font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">Cena (Kč)</label>
                <input type="number" step="0.01" name="price" value="{{ $product->price }}" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; color: #888; font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">Kategorie</label>
                <select name="category" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $product->category == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; color: #888; font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">Popis</label>
                <textarea name="description" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; height: 80px;">{{ $product->description }}</textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="color: #333; font-size: 14px; cursor: pointer;">
                    <input type="checkbox" name="is_available" value="1" {{ $product->is_available ? 'checked' : '' }}> Skladem
                </label>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" style="background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold;">Uložit změny</button>
                <a href="{{ route('product.index') }}" style="text-decoration: none; color: #666; padding: 10px 20px; font-size: 14px;">Zrušit</a>
            </div>
        </form>
    </div>
</div>