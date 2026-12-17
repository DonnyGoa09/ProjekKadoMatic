<?php

namespace App\Filament\Resources\Partners;

use App\Filament\Resources\Partners\Pages\ManagePartners;
use App\Models\Partner;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PartnerResource extends Resource
{
    protected static ?string $model = Partner::class;

    protected static string|BackedEnum|null $navigationIcon = '/images/icons/flaticon/store.png';

    protected static ?string $navigationLabel = 'Mitra toko';

    protected static ?string $modelLabel = 'mitra';

    protected static ?string $pluralModelLabel = 'mitra toko';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama toko')->required()->maxLength(160)
                ->live(onBlur: true)->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
            TextInput::make('slug')->label('Slug')->required()->unique(ignoreRecord: true)->maxLength(180),
            TextInput::make('whatsapp_number')->label('Nomor WhatsApp Business')->tel()->nullable()->maxLength(20)
                ->regex('/^\+?[0-9][0-9\s-]{7,18}$/')->helperText('Pakai kode negara, contoh 6281234567890. Tanpa tanda + atau spasi paling aman.'),
            Toggle::make('is_active')->label('Mitra aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Toko')->searchable()->sortable(),
            TextColumn::make('whatsapp_number')->label('Nomor WhatsApp')->placeholder('Belum diatur'),
            TextColumn::make('gifts_count')->counts('gifts')->label('Jumlah produk')->sortable(),
            TextColumn::make('is_active')->label('Status')->badge()->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Nonaktif'),
        ])->filters([TernaryFilter::make('is_active')->label('Status aktif')])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePartners::route('/')];
    }
}
