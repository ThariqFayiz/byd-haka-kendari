<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CarModelResource\Pages;
use App\Models\CarModel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CarModelResource extends Resource
{
    protected static ?string $model = CarModel::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationGroup = 'Katalog Mobil';

    protected static ?string $navigationLabel = 'Model Mobil';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Group::make()->schema([

                Forms\Components\Section::make('Informasi Model')->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Model')
                        ->placeholder('cth: Atto 1')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (string $state, Set $set) => $set('slug', Str::slug($state))),

                    Forms\Components\TextInput::make('slug')
                        ->label('Slug (URL)')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                        ->helperText('Otomatis dari nama. Ini yang muncul di URL.'),

                    Forms\Components\Select::make('type')
                        ->label('Tipe Kendaraan')
                        ->options([
                            'ev' => '100% Listrik (EV)',
                            'phev' => 'Plug-in Hybrid (DM)',
                            'hybrid' => 'Hybrid',
                        ])
                        ->default('ev')
                        ->required()
                        ->native(false)
                        ->helperText('Menentukan badge yang tampil di web.'),

                    Forms\Components\TextInput::make('short_description')
                        ->label('Deskripsi Singkat')
                        ->placeholder('cth: SUV listrik kompak untuk keluarga')
                        ->maxLength(255)
                        ->helperText('Muncul di kartu model & homepage.'),

                    Forms\Components\RichEditor::make('description')
                        ->label('Deskripsi Lengkap')
                        ->fileAttachmentsDisk('public')
                        ->fileAttachmentsDirectory('car-models-content')
                        ->fileAttachmentsVisibility('public')
                        ->columnSpanFull(),
                ]),

                Forms\Components\Section::make('Spesifikasi Utama')
                    ->description('Tampil sebagai highlight di halaman detail model.')
                    ->schema([
                        Forms\Components\TextInput::make('range_km')
                            ->label('Jarak Tempuh')
                            ->placeholder('cth: 410 km'),
                        Forms\Components\TextInput::make('battery_capacity')
                            ->label('Kapasitas Baterai')
                            ->placeholder('cth: 60.5 kWh'),
                        Forms\Components\TextInput::make('acceleration')
                            ->label('Akselerasi 0-100 km/h')
                            ->placeholder('cth: 7.3 detik'),
                        Forms\Components\TextInput::make('charging_time')
                            ->label('Waktu Fast Charging')
                            ->placeholder('cth: 30 menit (30-80%)'),
                    ])->columns(2),

                Forms\Components\Section::make('Varian & Harga')
                    ->description('Tiap varian otomatis muncul di halaman Pricelist & detail model.')
                    ->schema([
                        Forms\Components\Repeater::make('variants')
                            ->relationship()
                            ->label('')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nama Varian')
                                    ->placeholder('cth: Comfort, Premium')
                                    ->required(),
                                Forms\Components\TextInput::make('price')
                                    ->label('Harga OTR')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->required(),
                                Forms\Components\KeyValue::make('specs')
                                    ->label('Spesifikasi Varian')
                                    ->keyLabel('Label')
                                    ->valueLabel('Nilai')
                                    ->addActionLabel('Tambah Spesifikasi')
                                    ->reorderable()
                                    ->helperText('cth: Motor → 150 kW, Torsi → 310 Nm, Penggerak → FWD')
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->orderable('order')
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Varian')
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? null),
                    ]),

                Forms\Components\Section::make('SEO')
                    ->description('Menentukan tampilan di hasil pencarian Google.')
                    ->collapsible()
                    ->schema([
                        Forms\Components\TextInput::make('meta_title')
                            ->label('Meta Title')
                            ->maxLength(60)
                            ->helperText('Kosongkan untuk pakai nama model.'),
                        Forms\Components\Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->rows(2)
                            ->maxLength(160)
                            ->helperText('Kosongkan untuk pakai deskripsi singkat.'),
                    ]),

            ])->columnSpan(2),

            Forms\Components\Group::make()->schema([

                Forms\Components\Section::make('Status')->schema([
                    Forms\Components\Select::make('status')
                        ->options([
                            'active' => 'Aktif (tampil di web)',
                            'inactive' => 'Nonaktif (disembunyikan)',
                        ])
                        ->default('active')
                        ->required()
                        ->native(false),

                    Forms\Components\TextInput::make('order')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(0)
                        ->helperText('Angka kecil tampil duluan.'),
                ]),

                Forms\Components\Section::make('Foto Model')->schema([
                    Forms\Components\FileUpload::make('thumbnail')
                        ->label('')
                        ->image()
                        ->imageEditor()
                        ->directory('car-models')
                        ->helperText('Disarankan rasio 16:10, di bawah 500KB.'),
                ]),

            ])->columnSpan(1),

        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')->label(''),
                Tables\Columns\TextColumn::make('name')->label('Model')->searchable()->weight('bold'),
                Tables\Columns\BadgeColumn::make('type')
                    ->label('Tipe')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'phev' => 'Plug-in Hybrid',
                        'hybrid' => 'Hybrid',
                        default => 'Listrik',
                    })
                    ->colors([
                        'info' => 'ev',
                        'warning' => fn ($state) => in_array($state, ['phev', 'hybrid']),
                    ]),
                Tables\Columns\TextColumn::make('variants_count')
                    ->label('Varian')
                    ->counts('variants'),
                Tables\Columns\BadgeColumn::make('status')->colors([
                    'success' => 'active',
                    'gray' => 'inactive',
                ]),
                Tables\Columns\TextColumn::make('order')->label('Urutan')->sortable(),
            ])
            ->defaultSort('order')
            ->filters([
                Tables\Filters\SelectFilter::make('type')->label('Tipe')->options([
                    'ev' => '100% Listrik',
                    'phev' => 'Plug-in Hybrid',
                    'hybrid' => 'Hybrid',
                ]),
                Tables\Filters\SelectFilter::make('status')->options([
                    'active' => 'Aktif',
                    'inactive' => 'Nonaktif',
                ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCarModels::route('/'),
            'create' => Pages\CreateCarModel::route('/create'),
            'edit' => Pages\EditCarModel::route('/{record}/edit'),
        ];
    }
}