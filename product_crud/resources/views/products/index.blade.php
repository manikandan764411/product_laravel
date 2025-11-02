<x-app-layout>
    <div style="position: relative; padding: 20px;">
        <!-- Top Right Corner Buttons -->
        <div style="position: absolute; top: 20px; right: 20px; display: flex; gap: 10px; align-items: center;">
            <form method="GET" action="{{ route('products.index') }}" style="display: flex; gap: 8px; align-items: center;">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <button type="submit" style="padding: 8px 16px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">Search</button>
                @if(request('q'))
                    <a href="{{ route('products.index') }}" style="padding: 8px 12px; background: #dc3545; color: white; text-decoration: none; border-radius: 4px;">Clear</a>
                @endif
            </form>
            <a href="{{ route('products.create') }}" class="btn btn-primary" style="padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;">Add Product</a>
        </div>

        <!-- Centered Content -->
        <div style="display: flex; flex-direction: column; align-items: center; padding-top: 80px;">
            <h2>Product List</h2>

            <table border="1" cellpadding="10" style="border-collapse: collapse; margin: 20px auto;">
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>

                @foreach($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->price }}</td>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" width="100" style="display: block; margin-bottom: 5px;">
                            <a href="{{ route('products.download-image', $product->id) }}" style="color: blue; text-decoration: underline;">Download Image</a>
                        @else
                            <p>No image</p>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('products.edit', $product->id) }}" style="margin-right: 10px;">Edit</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline;">
                            @csrf @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</x-app-layout>
