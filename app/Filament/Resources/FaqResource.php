<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FaqResource\Pages;
use App\Models\Faq;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationGroup = 'Konten';

    protected static ?string $navigationLabel = 'FAQ';

    protected static ?string $modelLabel = 'FAQ';

    protected static ?string $pluralModelLabel = 'FAQ';

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Pertanyaan & Jawaban')->schema([
                Forms\Components\TextInput::make('question')
                    ->label('Pertanyaan')
                    ->placeholder('cth: Berapa lama garansi baterai BYD?')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('answer')
                    ->label('Jawaban')
                    ->rows(5)
                    ->required()
                    ->helperText('Tulis lengkap tapi ringkas. Ini yang dibaca Google.')
                    ->columnSpanFull(),
            ]),

            Forms\Components\Section::make('Pengaturan')->schema([
                Forms\Components\Select::make('group')
                    ->label('Kelompok')
                    ->options([
                        'umum' => 'Umum',
                        'harga' => 'Harga & Pembelian',
                        'baterai' => 'Baterai & Charging',
                        'servis' => 'Servis & Garansi',
                    ])
                    ->default('umum')
                    ->required()
                    ->native(false),

                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif (tampil di web)',
                        'inactive' => 'Nonaktif',
                    ])
                    ->default('active')
                    ->required()
                    ->native(false),

                Forms\Components\TextInput::make('order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0)
                    ->helperText('Angka kecil tampil duluan.'),
            ])->columns(3),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('question')
                    ->label('Pertanyaan')
                    ->searchable()
                    ->limit(60)
                    ->weight('bold'),

                Tables\Columns\BadgeColumn::make('group')
                    ->label('Kelompok')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'harga' => 'Harga',
                        'baterai' => 'Baterai',
                        'servis' => 'Servis',
                        default => 'Umum',
                    }),

                Tables\Columns\BadgeColumn::make('status')->colors([
                    'success' => 'active',
                    'gray' => 'inactive',
                ]),

                Tables\Columns\TextColumn::make('order')->label('Urutan')->sortable(),
            ])
            ->defaultSort('order')
            ->reorderable('order')
            ->filters([
                Tables\Filters\SelectFilter::make('group')->label('Kelompok')->options([
                    'umum' => 'Umum',
                    'harga' => 'Harga & Pembelian',
                    'baterai' => 'Baterai & Charging',
                    'servis' => 'Servis & Garansi',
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
            'index' => Pages\ListFaqs::route('/'),
            'create' => Pages\CreateFaq::route('/create'),
            'edit' => Pages\EditFaq::route('/{record}/edit'),
        ];
    }
}