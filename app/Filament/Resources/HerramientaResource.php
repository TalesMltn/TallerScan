<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HerramientaResource\Pages;
use App\Filament\Resources\HerramientaResource\RelationManagers;
use App\Models\Herramienta;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Str;
use Picqer\Barcode\BarcodeGeneratorSVG;

class HerramientaResource extends Resource
{
    protected static ?string $model = Herramienta::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nombre')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),

                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Forms\Components\Select::make('categoria_id')
                    ->relationship('categoria', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label('Categoría'),

                Forms\Components\FileUpload::make('imagen')
                    ->image()
                    ->directory('herramientas')
                    ->imageEditor()
                    ->rules(['nullable', 'file', 'max:2048', 'mimes:png,jpg,jpeg,webp,gif,svg'])
                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'image/gif', 'image/svg+xml'])
                    ->nullable(),

                Forms\Components\TextInput::make('marca')
                    ->maxLength(100)
                    ->nullable(),

                Forms\Components\TextInput::make('stock')
                    ->numeric()
                    ->default(0)
                    ->required()
                    ->label('Stock disponible'),

                Forms\Components\Textarea::make('descripcion')
                    ->rows(4)
                    ->columnSpanFull()
                    ->nullable(),

                Forms\Components\Toggle::make('visible')
                    ->label('Visible en el sitio')
                    ->default(true),

                Forms\Components\Select::make('estado')
                    ->options([
                        'óptimo'       => 'Óptimo',
                        'mantenimiento' => 'En Mantenimiento',
                        'dañado'       => 'Dañado',
                    ])
                    ->default('óptimo')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nombre')
            ->columns([
                TextColumn::make('nombre')
                    ->searchable()
                    ->sortable(),

                ImageColumn::make('imagen')
                    ->label('Imagen')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-no-image.png'))
                    ->extraImgAttributes(['loading' => 'lazy']),

                TextColumn::make('marca')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('stock')
                    ->numeric()
                    ->sortable()
                    ->label('Stock'),

                TextColumn::make('categoria.nombre')
                    ->label('Categoría')
                    ->searchable()
                    ->sortable(),

                ToggleColumn::make('visible')
                    ->label('Visible')
                    ->sortable(),

                TextColumn::make('estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'óptimo'       => 'success',
                        'mantenimiento' => 'warning',
                        'dañado'       => 'danger',
                    })
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                TextColumn::make('codigo_barras')
                    ->label('Código de Barras')
                    ->html() // importante para que renderice el SVG
                    ->formatStateUsing(function ($state, $record) {
                        if (!$state) return '—';

                        $generator = new BarcodeGeneratorSVG();
                        // Generamos el SVG del código
                        $barcodeSvg = $generator->getBarcode($state, $generator::TYPE_CODE_128, 2, 60);

                        // Lo envolvemos en un contenedor para que se vea bien
                        return '<div class="flex justify-center">' . $barcodeSvg . '</div>';
                    })
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('estado')
                    ->label('Estado')
                    ->options([
                        'óptimo'       => 'Óptimo',
                        'mantenimiento' => 'En Mantenimiento',
                        'dañado'       => 'Dañado',
                    ])
                    ->placeholder('Todos los estados')
                    ->multiple(false),

                SelectFilter::make('categoria_id')
                    ->relationship('categoria', 'nombre')
                    ->label('Categoría')
                    ->multiple()
                    ->searchable(),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateDescription('Crea una herramienta para comenzar.')
            ->emptyStateActions([]);
    }

    public static function getRelations(): array
    {
        return [
            // Puedes agregar RelationManagers aquí si quieres (ej: historial de uso)
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListHerramientas::route('/'),
            'create' => Pages\CreateHerramienta::route('/create'),
            'edit'   => Pages\EditHerramienta::route('/{record}/edit'),
        ];
    }
}