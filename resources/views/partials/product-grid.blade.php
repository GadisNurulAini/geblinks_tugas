{{-- Param: $products --}}
<div class="grid" id="grid">
    @foreach ($products as $p)
        <button class="card" type="button"
            data-name="{{ $p->name }}"
            data-price="{{ $p->price_formatted }}"
            data-desc="{{ $p->description }}"
            data-features="{{ json_encode($p->features ?? [], JSON_UNESCAPED_UNICODE) }}"
            data-emoji="{{ $p->emoji }}"
            data-bg="{{ $p->bg }}"
            data-image="{{ $p->image_url }}"
            data-tokopedia="{{ $p->tokopedia_link }}">
            <div class="thumb" style="background: {{ $p->bg }}" aria-hidden="true">
                @if ($p->image_url)
                    <img src="{{ $p->image_url }}" alt="{{ $p->name }}" loading="lazy">
                @else
                    {{ $p->emoji }}
                @endif
            </div>
            <h3>{{ $p->name }}</h3>
            <small>{{ $p->category }}</small>
            <span class="price">{{ $p->price_formatted }}</span>
        </button>
    @endforeach
</div>
