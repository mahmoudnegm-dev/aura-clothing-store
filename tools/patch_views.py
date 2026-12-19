import pathlib

p = pathlib.Path('resources/views/layouts/store.blade.php')
s = p.read_text(encoding='utf-8')
s = s.replace("asset('css/app.css') }}", "asset('css/app.css') }}?v=20261219b")
s = s.replace("asset('js/app.js') }}", "asset('js/app.js') }}?v=20261219b")
p.write_text(s, encoding='utf-8')
print('layout ok')

p = pathlib.Path('resources/views/store/products.blade.php')
s = p.read_text(encoding='utf-8')
s = s.replace('''    <div class="container page-head">
        <nav class="breadcrumb">''', '''    <div class="container">
        <nav class="breadcrumb">''')
s = s.replace('''        <h1 class="page-title">{{ $category ? $category->name : __('shop.listing.title') }}</h1>
        @if ($category && $category->description)
            <p class="lead" style="margin-top:10px">{{ $category->description }}</p>
        @endif
    </div>''', '''        <div class="page-head">
            <div>
                <h1 class="page-title">{{ $category ? $category->name : __('shop.listing.title') }}</h1>
                @if ($category && $category->description)
                    <p class="lead">{{ $category->description }}</p>
                @endif
            </div>
        </div>
    </div>''')
p.write_text(s, encoding='utf-8')
print('products ok')
