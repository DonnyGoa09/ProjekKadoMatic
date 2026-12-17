<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;

class AdminOverview extends Widget
{
    protected string $view = 'filament.widgets.admin-overview';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 0;

    protected function getViewData(): array
    {
        $counts = DB::selectOne(<<<'SQL'
            select
                (select count(*) from gifts) as products,
                (select count(*) from partners) as partners,
                (select count(*) from event_categories) as moments,
                (select count(*) from age_groups) as age_groups
        SQL);

        return [
            'sections' => [
                ['label' => 'Produk toko', 'count' => $counts->products, 'description' => 'Kelola produk, harga, foto, dan stok.', 'url' => route('filament.admin.resources.gifts.index'), 'icon' => 'images/icons/flaticon/gift-box.png'],
                ['label' => 'Mitra toko', 'count' => $counts->partners, 'description' => 'Atur toko dan nomor WhatsApp Business.', 'url' => route('filament.admin.resources.partners.index'), 'icon' => 'images/icons/flaticon/store.png'],
                ['label' => 'Kategori & momen', 'count' => $counts->moments, 'description' => 'Atur momen dan kategori pencarian hadiah.', 'url' => route('filament.admin.resources.event-categories.index'), 'icon' => 'images/icons/flaticon/calendar.png'],
                ['label' => 'Kelompok usia', 'count' => $counts->age_groups, 'description' => 'Atur kelompok usia penerima hadiah.', 'url' => route('filament.admin.resources.age-groups.index'), 'icon' => 'images/icons/flaticon/user-group.png'],
            ],
        ];
    }
}
