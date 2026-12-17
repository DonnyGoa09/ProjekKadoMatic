<?php

namespace App\Filament\Resources\Gifts;

use App\Filament\Resources\Gifts\Pages\ManageGifts;
use App\Models\Gift;
use App\Models\Partner;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class GiftResource extends Resource
{
    protected static ?string $model = Gift::class;

    protected static string|BackedEnum|null $navigationIcon = '/images/icons/flaticon/gift-box.png';

    protected static ?string $navigationLabel = 'Produk toko';

    protected static ?string $modelLabel = 'produk';

    protected static ?string $pluralModelLabel = 'produk toko';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama produk')->required()->maxLength(160)
                ->live(onBlur: true)->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
            TextInput::make('slug')->label('Slug URL')->required()->unique(ignoreRecord: true)->maxLength(180),
            Textarea::make('description')->label('Deskripsi')->required()->rows(4)->columnSpanFull(),
            TextInput::make('price')->label('Harga referensi (Rp)')->numeric()->integer()->minValue(0)->required()->prefix('Rp'),
            Select::make('partner_id')->label('Toko / mitra')->relationship('partner', 'name')->searchable()->preload()->required()
                ->default(fn (): ?int => Partner::query()->where('slug', 'infinity-flowers')->value('id')),
            Select::make('stock_status')->label('Ketersediaan')->options(['available' => 'Tersedia', 'limited' => 'Stok terbatas', 'unavailable' => 'Tidak tersedia'])->required()->default('available'),
            Select::make('eventCategories')->label('Momen yang cocok')->relationship(titleAttribute: 'name')->multiple()->preload()->searchable()->required(),
            Select::make('ageGroups')->label('Kelompok usia')->relationship(titleAttribute: 'name')->multiple()->preload()->searchable()->required(),
            FileUpload::make('image_path')->label('Foto produk')->image()
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(4096)->disk('local')->directory('temporary-product-images')
                ->fetchFileInformation(false)
                ->getUploadedFileUsing(fn (string $file): array => [
                    'name' => basename($file),
                    'size' => 0,
                    'type' => 'image/'.(strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'jpg' ? 'jpeg' : strtolower(pathinfo($file, PATHINFO_EXTENSION))),
                    'url' => str_starts_with($file, 'images/')
                        ? asset($file)
                        : rtrim((string) config('services.supabase.url'), '/').'/storage/v1/object/public/'
                            .rawurlencode((string) config('services.supabase.storage_bucket')).'/'.implode('/', array_map('rawurlencode', explode('/', $file))),
                ])
                ->saveUploadedFileUsing(function ($file): string {
                    $supabaseUrl = rtrim((string) config('services.supabase.url'), '/');
                    $serviceKey = (string) config('services.supabase.service_role_key');
                    $bucket = (string) config('services.supabase.storage_bucket');

                    if ($supabaseUrl === '' || $serviceKey === '' || $bucket === '') {
                        throw ValidationException::withMessages([
                            'image_path' => 'Upload foto belum dikonfigurasi. Hubungi pengelola untuk menyambungkan Supabase Storage.',
                        ]);
                    }

                    $mime = $file->getMimeType();
                    if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                        throw ValidationException::withMessages(['image_path' => 'Pilih gambar JPG, PNG, atau WebP.']);
                    }

                    $extension = match ($mime) {
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        default => 'webp',
                    };
                    $path = 'products/'.Str::uuid().'.'.$extension;

                    try {
                        Http::connectTimeout(5)->timeout(30)
                            ->withHeaders([
                                'apikey' => $serviceKey,
                                'Content-Type' => $mime,
                                'x-upsert' => 'true',
                            ])
                            ->withBody($file->get(), $mime)
                            ->post($supabaseUrl.'/storage/v1/object/'.$bucket.'/'.$path)
                            ->throw();
                    } catch (Throwable $exception) {
                        report($exception);
                        throw ValidationException::withMessages([
                            'image_path' => 'Foto gagal diunggah ke Supabase Storage. Periksa konfigurasi bucket dan coba lagi.',
                        ]);
                    }

                    return $path;
                })
                ->helperText('Unggah foto dari HP atau komputer (JPG, PNG, WebP, maksimal 4 MB).'),
            Toggle::make('is_active')->label('Tampilkan di situs')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            ImageColumn::make('photo_url')->label('Foto')->defaultImageUrl(asset('images/gift-guide.webp'))->square(),
            TextColumn::make('name')->label('Produk')->searchable()->sortable(),
            TextColumn::make('price')->label('Harga')->numeric(decimalPlaces: 0)->sortable()->prefix('Rp '),
            TextColumn::make('partner.name')->label('Toko')->placeholder('Belum ditautkan'),
            TextColumn::make('stock_status')->label('Ketersediaan')->badge()->formatStateUsing(fn ($state) => match ($state) {
                'available' => 'Tersedia', 'limited' => 'Stok terbatas', default => 'Tidak tersedia'
            }),
            TextColumn::make('is_active')->label('Status')->badge()->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Disembunyikan'),
        ])->filters([TernaryFilter::make('is_active')->label('Status aktif')])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageGifts::route('/')];
    }
}
