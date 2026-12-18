@if (session('status'))
    <div class="flash flash--ok" role="status">
        <span>{{ session('status') }}</span>
        <button type="button" class="flash__close" aria-label="{{ __('shop.common.close') }}">&times;</button>
    </div>
@endif
@if (session('error'))
    <div class="flash flash--err" role="alert">
        <span>{{ session('error') }}</span>
        <button type="button" class="flash__close" aria-label="{{ __('shop.common.close') }}">&times;</button>
    </div>
@endif
