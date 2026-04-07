<div style="background-color: #f8f9fa; padding: 40px; font-family: sans-serif;">
    <h2 style="margin-bottom: 20px; font-weight: bold; color: #333;">Seznam produktů</h2>

    <div style="background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); padding: 20px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid #eee;">
                    <th style="padding: 15px; color: #888; font-size: 12px; text-transform: uppercase;">Název</th>
                    <th style="padding: 15px; color: #888; font-size: 12px; text-transform: uppercase; text-align: center;">Cena</th>
                    <th style="padding: 15px; color: #888; font-size: 12px; text-transform: uppercase; text-align: center;">Dostupnost</th>
                    <th style="padding: 15px; color: #888; font-size: 12px; text-transform: uppercase; text-align: center;">Kategorie</th>
                    <th style="padding: 15px; color: #888; font-size: 12px; text-transform: uppercase;">Popis</th>
                    <th style="padding: 15px; color: #888; font-size: 12px; text-transform: uppercase;">upravit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr style="border-bottom: 1px solid #f9f9f9;">
                    <td style="padding: 15px; font-weight: bold; color: #333;">{{ $product->name }}</td>
                    
                    <td style="padding: 15px; color: #28a745; font-weight: bold; text-align: center;">
                        {{ number_format($product->price, 2, ',', ' ') }} Kč
                    </td>
                    
                    <td style="padding: 15px; color: #666; font-size: 14px; text-align: center;">
                        {{ $product->is_available ? 'Skladem' : 'Nedostupné' }}
                    </td>

                    <td style="padding: 15px; color: #666; font-size: 14px; text-align: center;">
                        <strong>{{ $product->categoryRel->name ?? 'Bez kategorie' }}</strong>
                    </td>

                    <td style="padding: 15px; color: #888; font-size: 14px;">
                        {{ $product->description }}
                    </td>
                    <td>
                        <a href="{{ route('product.edit', $product->id) }}" style="color: #007bff; text-decoration: none; font-size: 13px;">Upravit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if(session('success'))
    <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
        {{ session('success') }}
    </div>
@endif
</div>