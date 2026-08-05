<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadResource\Pages;
use App\Models\Lead;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static ?string $navigationGroup = 'Penjualan';

    protected static ?string $navigationLabel = 'Leads Masuk';

    protected static ?string $modelLabel = 'Lead';

    protected static ?string $pluralModelLabel = 'Leads';

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', 'new')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Data Calon Pembeli')->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('phone')
                    ->label('Nomor HP')
                    ->tel()
                    ->required()
                    ->maxLength(30),

                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->maxLength(255),

                Forms\Components\Select::make('car_model_id')
                    ->label('Model yang Diminati')
                    ->relationship('carModel', 'name')
                    ->searchable()
                    ->preload()
                    ->native(false),

                Forms\Components\Textarea::make('message')
                    ->label('Pesan')
                    ->rows(3)
                    ->columnSpanFull(),
            ])->columns(2),

            Forms\Components\Section::make('Tindak Lanjut')->schema([
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'new' => 'Baru Masuk',
                        'contacted' => 'Sudah Dihubungi',
                        'test_drive' => 'Jadwal Test Drive',
                        'closed' => 'Deal / Closing',
                        'lost' => 'Tidak Jadi',
                    ])
                    ->default('new')
                    ->required()
                    ->native(false),

                Forms\Components\Select::make('source')
                    ->label('Sumber')
                    ->options([
                        'form' => 'Form Kontak',
                        'whatsapp' => 'WhatsApp',
                        'walk_in' => 'Datang Langsung',
                        'other' => 'Lainnya',
                    ])
                    ->default('form')
                    ->native(false),

                Forms\Components\Textarea::make('admin_note')
                    ->label('Catatan Internal')
                    ->rows(3)
                    ->helperText('Hanya terlihat oleh admin.')
                    ->columnSpanFull(),
            ])->columns(2),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Masuk')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('phone')
                    ->label('No. HP')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('carModel.name')
                    ->label('Model')
                    ->placeholder('—'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'contacted' => 'Sudah Dihubungi',
                        'test_drive' => 'Test Drive',
                        'closed' => 'Deal',
                        'lost' => 'Tidak Jadi',
                        default => 'Baru',
                    })
                    ->colors([
                        'danger' => 'new',
                        'warning' => 'contacted',
                        'info' => 'test_drive',
                        'success' => 'closed',
                        'gray' => 'lost',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label('Status')->options([
                    'new' => 'Baru Masuk',
                    'contacted' => 'Sudah Dihubungi',
                    'test_drive' => 'Jadwal Test Drive',
                    'closed' => 'Deal / Closing',
                    'lost' => 'Tidak Jadi',
                ]),
                Tables\Filters\SelectFilter::make('car_model_id')
                    ->label('Model')
                    ->relationship('carModel', 'name'),
            ])
            ->actions([
                Tables\Actions\Action::make('whatsapp')
                    ->label('Chat')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(fn (Lead $record): string => 'https://wa.me/'.$record->whatsapp_number.'?text='.urlencode('Halo '.$record->name.', terima kasih sudah menghubungi BYD Kendari.'))
                    ->openUrlInNewTab(),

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
            'index' => Pages\ListLeads::route('/'),
            'create' => Pages\CreateLead::route('/create'),
            'edit' => Pages\EditLead::route('/{record}/edit'),
        ];
    }
}
