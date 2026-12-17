<section class="kadomatic-overview" aria-label="Ringkasan dan pintasan pengelolaan">
    <header class="kadomatic-overview__heading">
        <p class="kadomatic-overview__eyebrow">RINGKASAN TOKO</p>
        <h2>Kelola KadoMatic</h2>
        <p>Pilih bagian yang ingin kamu atur. Data ringkasan mengikuti isi database terbaru.</p>
    </header>

    <div class="kadomatic-overview-grid">
    @foreach ($sections as $section)
        <a href="{{ $section['url'] }}" class="kadomatic-overview-card">
            <div class="kadomatic-overview-card__top">
                <div>
                    <p class="kadomatic-overview-card__label">{{ $section['label'] }}</p>
                    <p class="kadomatic-overview-card__count">{{ number_format((int) $section['count'], 0, ',', '.') }}</p>
                </div>
                <span class="kadomatic-overview-card__icon" aria-hidden="true">
                    <img src="{{ asset($section['icon']) }}" alt="" width="28" height="28" loading="lazy">
                </span>
            </div>
            <p class="kadomatic-overview-card__description">{{ $section['description'] }}</p>
            <span class="kadomatic-overview-card__action">
                Buka pengelolaan <span aria-hidden="true">&rarr;</span>
            </span>
        </a>
    @endforeach
    </div>

    <p class="kadomatic-icon-credit">
        Ikon dari Flaticon:
        <a href="https://www.flaticon.com/free-icon/gift-box_8758312" target="_blank" rel="noopener noreferrer sponsored">Ryan Adryawan</a>,
        <a href="https://www.flaticon.com/free-icon/store_10919928" target="_blank" rel="noopener noreferrer sponsored">bsd</a>,
        <a href="https://www.flaticon.com/free-icon/calendar_722132" target="_blank" rel="noopener noreferrer sponsored">edt.im</a>, dan
        <a href="https://www.flaticon.com/free-icon/user-group_5715864" target="_blank" rel="noopener noreferrer sponsored">Bamicon</a>.
    </p>
</section>
