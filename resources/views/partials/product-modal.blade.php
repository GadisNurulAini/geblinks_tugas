<div class="ov" id="ov" role="dialog" aria-modal="true" aria-labelledby="m-name" data-wa="{{ config('company.whatsapp_url') }}">
    <div class="modal">
        <button class="x" id="x" type="button" aria-label="Tutup">×</button>
        <div class="thumb" id="m-thumb"></div>
        <div class="mb">
            <h2 id="m-name"></h2>
            <span class="price" id="m-price"></span>
            <p id="m-desc" style="margin:0"></p>
            <ul id="m-feat"></ul>
            <div class="acts">
                <a class="btn btn-p" id="m-tp" href="{{ config('company.tokopedia') }}" target="_blank" rel="noopener">Beli di Tokopedia (gebliks)</a>
                <a class="btn btn-k" id="m-wa" href="{{ config('company.whatsapp_url') }}" target="_blank" rel="noopener">Tanya lewat WhatsApp</a>
            </div>
        </div>
    </div>
</div>
