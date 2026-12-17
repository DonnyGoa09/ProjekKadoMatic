<?php

namespace App\Filament\Resources\AgeGroups;

use App\Filament\Resources\AgeGroups\Pages\ManageAgeGroups;
use App\Models\AgeGroup;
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

class AgeGroupResource extends Resource
{
    protected static ?string $model = AgeGroup::class;

    protected static string|BackedEnum|null $navigationIcon = '/images/icons/flaticon/user-group.png';

    protected static ?string $navigationLabel = 'Kelompok usia';

    protected static ?string $modelLabel = 'kelompok usia';

    protected static ?string $pluralModelLabel = 'kelompok usia';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama kelompok')->required()->maxLength(120)
                ->live(onBlur: true)->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
            TextInput::make('slug')->label('Slug')->required()->unique(ignoreRecord: true)->maxLength(140),
            TextInput::make('min_age')->label('Usia minimum')->numeric()->integer()->minValue(0)->maxValue(120),
            TextInput::make('max_age')->label('Usia maksimum')->numeric()->integer()->minValue(0)->maxValue(120)
                ->gte('min_age')->helperText('Kosongkan jika tidak ada batas maksimum.'),
            Toggle::make('is_active')->label('Tersedia untuk pencarian')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Kelompok usia')->searchable()->sortable(),
            TextColumn::make('min_age')->label('Usia minimum')->placeholder('—'),
            TextColumn::make('max_age')->label('Usia maksimum')->placeholder('Tidak dibatasi'),
            TextColumn::make('gifts_count')->counts('gifts')->label('Produk terkait')->sortable(),
            TextColumn::make('is_active')->label('Status')->badge()->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Nonaktif'),
        ])->filters([TernaryFilter::make('is_active')->label('Status aktif')])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageAgeGroups::route('/')];
    }
}
