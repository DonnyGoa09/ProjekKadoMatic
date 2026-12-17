<?php

use App\Models\AgeGroup;
use App\Models\EventCategory;
use App\Models\Gift;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

Route::get('/', function () {
    $gifts = Gift::query()->where('is_active', true)->whereIn('stock_status', ['available', 'limited'])
        ->whereHas('partner', fn ($query) => $query->where('is_active', true))
        ->with('partner')->latest()->limit(6)->get();

    return Inertia::render('Home', [
        'occasions' => EventCategory::query()->where('is_active', true)->orderBy('name')->pluck('name', 'slug'),
        'recipients' => AgeGroup::query()->where('is_active', true)->orderBy('min_age')->pluck('name', 'slug'),
        'featured' => $gifts->map(fn (Gift $gift) => giftPayload($gift))->values(),
        'items' => $gifts->take(3)->keyBy('slug')->map(fn (Gift $gift) => giftPayload($gift)),
    ]);
})->name('home');

Route::get('/tentang-kami', fn () => Inertia::render('About', [
    'partners' => Partner::query()->where('is_active', true)->orderBy('name')
        ->withCount(['gifts' => fn ($query) => $query->where('is_active', true)])
        ->get()->map(fn (Partner $partner) => [
            'name' => $partner->name,
            'productCount' => $partner->gifts_count,
        ]),
]))->name('about');
Route::get('/panduan', fn () => Inertia::render('Guide'))->name('guide');

Route::get('/ide', function () {
    $gifts = Gift::query()
        ->where('is_active', true)
        ->whereHas('partner', fn ($query) => $query->where('is_active', true))
        ->with('partner')
        ->orderBy('partner_id')
        ->orderBy('name')
        ->paginate(12);

    return Inertia::render('Ideas', [
        'items' => $gifts->getCollection()->keyBy('slug')->map(fn (Gift $gift) => giftPayload($gift)),
        'pagination' => [
            'currentPage' => $gifts->currentPage(),
            'lastPage' => $gifts->lastPage(),
            'from' => $gifts->firstItem(),
            'to' => $gifts->lastItem(),
            'total' => $gifts->total(),
            'previousPageUrl' => $gifts->previousPageUrl(),
            'nextPageUrl' => $gifts->nextPageUrl(),
        ],
    ]);
})->middleware('throttle:60,1')->name('ideas.index');

Route::get('/upgrade', function () {
    $number = preg_replace('/\\D+/', '', (string) config('services.kadomatic.whatsapp_number'));

    return Inertia::render('Upgrade', [
        'whatsappNumber' => preg_match('/^[1-9][0-9]{7,14}$/', $number) ? $number : null,
        'plans' => [
            ['id' => 'consultation', 'name' => 'Konsultasi hadiah', 'price' => 10000, 'description' => 'Diskusikan kebutuhan penerima, momen, dan anggaran dengan tim KadoMatic untuk mendapatkan saran hadiah yang lebih sesuai.'],
        ],
    ]);
})->middleware('throttle:30,1')->name('upgrade');

Route::post('/rekomendasi', function (Request $request) {
    normalizeRecommendationBudget($request);
    $filters = $request->validate(recommendationFilterRules());

    return to_route('recommendations', $filters, 303);
})->middleware('throttle:12,1');

Route::get('/rekomendasi', function (Request $request) {
    $budgetWasNormalized = normalizeRecommendationBudget($request);
    $validator = Validator::make($request->query(), recommendationFilterRules());

    if ($validator->fails()) {
        return to_route('home');
    }

    $filters = $validator->validated();

    if ($budgetWasNormalized) {
        return to_route('recommendations', $filters);
    }

    $occasionRecord = EventCategory::query()->where('slug', $filters['occasion'])->where('is_active', true)->first();
    $recipientRecord = AgeGroup::query()->where('slug', $filters['recipient'])->where('is_active', true)->first();

    if (! $occasionRecord || ! $recipientRecord) {
        return to_route('home');
    }

    $min = (int) $filters['min'];
    $max = (int) $filters['max'];
    $midpoint = ($min + $max) / 2;
    $halfRange = max(($max - $min) / 2, 1);
    $items = Gift::query()
        ->where('is_active', true)
        ->whereIn('stock_status', ['available', 'limited'])
        ->whereBetween('price', [$min, $max])
        ->whereHas('eventCategories', fn ($query) => $query->whereKey($occasionRecord->id)->where('is_active', true))
        ->whereHas('ageGroups', fn ($query) => $query->whereKey($recipientRecord->id)->where('is_active', true))
        ->with(['partner', 'eventCategories', 'ageGroups'])
        ->get()
        ->map(function (Gift $gift) use ($midpoint, $halfRange) {
            $budgetScore = (int) round(30 - 12 * abs($gift->price - $midpoint) / $halfRange);

            return array_merge(giftPayload($gift), ['budgetScore' => $budgetScore, 'score' => 70 + $budgetScore]);
        })->sortByDesc('score')->keyBy('slug');

    return Inertia::render('Results', [
        'items' => $items,
        'summary' => [$occasionRecord->name, $recipientRecord->name, $min, $max],
        'edit' => '/?'.http_build_query($filters).'#cari',
    ]);
})->middleware('throttle:45,1')->name('recommendations');

Route::get('/hadiah/{slug}', function (Request $request, string $slug) {
    if (strlen($slug) > 180 || ! preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/D', $slug)) {
        return notFoundResponse($request);
    }

    $gift = Gift::query()->where('slug', $slug)->where('is_active', true)
        ->with(['partner', 'eventCategories' => fn ($query) => $query->where('is_active', true), 'ageGroups' => fn ($query) => $query->where('is_active', true)])
        ->first();

    if (! $gift) {
        return notFoundResponse($request);
    }

    $payload = giftPayload($gift);
    $description = trim(preg_replace('/\s+/', ' ', strip_tags((string) $gift->description)));
    $description = mb_strlen($description) > 160 ? mb_substr($description, 0, 157).'…' : $description;

    return Inertia::render('Detail', [
        'gift' => $payload,
        'occasions' => $gift->eventCategories->pluck('name')->all(),
        'recipients' => $gift->ageGroups->pluck('name')->all(),
        'whatsappUrl' => $payload['partner']['whatsappUrl'] ?? null,
        'seo' => [
            'description' => $description ?: 'Lihat detail, harga referensi, dan ketersediaan hadiah di KadoMatic.',
            'title' => $gift->name.' · KadoMatic',
            'robots' => 'index,follow',
            'canonical' => route('gifts.show', ['slug' => $gift->slug]),
            'image' => $payload['photoUrl'],
            'price' => (string) $gift->price,
            'currency' => 'IDR',
        ],
    ]);
})->name('gifts.show');

function recommendationFilterRules(): array
{
    $slugRule = ['bail', 'required', 'string', 'max:120', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/D'];

    return [
        'occasion' => [...$slugRule, Rule::exists('event_categories', 'slug')->where('is_active', true)],
        'recipient' => [...$slugRule, Rule::exists('age_groups', 'slug')->where('is_active', true)],
        'min' => ['bail', 'required', 'integer', 'min:0', 'max:100000000'],
        'max' => ['bail', 'required', 'integer', 'min:0', 'max:100000000'],
    ];
}

function normalizeRecommendationBudget(Request $request): bool
{
    $min = validatedBudgetValue($request->input('min'));
    $max = validatedBudgetValue($request->input('max'));

    if ($min !== null && $max !== null && $min > $max) {
        if ($request->isMethod('GET')) {
            $request->query->add(['min' => $max, 'max' => $min]);
        } else {
            $request->merge(['min' => $max, 'max' => $min]);
        }

        return true;
    }

    return false;
}

function validatedBudgetValue(mixed $value): ?int
{
    if ((! is_string($value) && ! is_int($value)) || ! preg_match('/\A\d{1,9}\z/D', (string) $value)) {
        return null;
    }

    $value = (int) $value;

    return $value <= 100000000 ? $value : null;
}

function notFoundResponse(Request $request)
{
    return Inertia::render('NotFound', [
        'seo' => [
            'title' => 'Hadiah tidak ditemukan · KadoMatic',
            'description' => 'Halaman hadiah yang dicari tidak tersedia.',
            'robots' => 'noindex,nofollow',
        ],
    ])->toResponse($request)->setStatusCode(404);
}

function giftPayload(Gift $gift): array
{
    $partner = $gift->partner;
    $number = $partner?->is_active ? preg_replace('/\D+/', '', (string) $partner->whatsapp_number) : '';
    if (str_starts_with($number, '0')) {
        $number = '62'.substr($number, 1);
    }
    $productUrl = route('gifts.show', ['slug' => $gift->slug]);
    $message = 'Halo '.$partner?->name.', saya ingin membeli '.$gift->name
        .' dengan harga referensi Rp'.number_format((int) $gift->price, 0, ',', '.')
        .'. Mohon info stok dan cara pesan. Foto dan detail produk: '.$productUrl;
    $url = $number && preg_match('/^[1-9][0-9]{7,14}$/', $number)
        ? 'https://wa.me/'.$number.'?text='.rawurlencode($message)
        : null;

    return [
        'slug' => $gift->slug,
        'name' => $gift->name,
        'price' => $gift->price,
        'description' => $gift->description,
        'stockStatus' => $gift->stock_status,
        'photoUrl' => $gift->photo_url,
        'partner' => $partner ? ['name' => $partner->name, 'whatsappUrl' => $url] : null,
    ];
}
