<?php

namespace App\Filament\Resources\Clients;

use App\Models\Client;
use BackedEnum;
use UnitEnum;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationLabel = 'Clienți';

    protected static ?string $modelLabel = 'Client';

    protected static ?string $pluralModelLabel = 'Clienți';

    protected static string|UnitEnum|null $navigationGroup = 'Clienți';

    protected static ?int $navigationSort = 0;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informații Companie')
                    ->columns(4)
                    ->schema([
                        TextInput::make('company_name')
                            ->label('Nume Companie')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('contact_person')
                            ->label('Persoană de Contact')
                            ->maxLength(255),

                        TextInput::make('cui')
                            ->label('CUI')
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        TextInput::make('reg_com')
                            ->label('Reg. Com.')
                            ->maxLength(255),
                    ]),

                Section::make('Contact')
                    ->columns(4)
                    ->schema([
                        TextInput::make('phone')
                            ->label('Telefon')
                            ->tel()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),

                        Textarea::make('address')
                            ->label('Adresă')
                            ->rows(2),

                        Textarea::make('delivery_address')
                            ->label('Adresă Livrare')
                            ->rows(2),
                    ]),

                Section::make('Date Bancare')
                    ->columns(2)
                    ->schema([
                        TextInput::make('bank_name')
                            ->label('Bancă')
                            ->maxLength(255),

                        TextInput::make('iban')
                            ->label('IBAN')
                            ->maxLength(255),
                    ]),

                Select::make('status')
                    ->label('Status')
                    ->options(Client::STATUSES)
                    ->default('active'),

                Textarea::make('notes')
                    ->label('Notițe')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('company_name')
                    ->label('Nume Companie')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('contact_person')
                    ->label('Persoană de Contact'),

                TextColumn::make('phone')
                    ->label('Telefon'),

                TextColumn::make('cui')
                    ->label('CUI'),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn (string $state) => Client::STATUSES[$state] ?? $state)
                    ->colors([
                        'success' => 'active',
                        'danger' => 'inactive',
                    ]),

                TextColumn::make('orders_count')
                    ->counts('orders')
                    ->label('Comenzi'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Client::STATUSES),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\OrdersRelationManager::class,
            RelationManagers\InvoicesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClients::route('/'),
            'create' => Pages\CreateClient::route('/create'),
            'view' => Pages\ViewClient::route('/{record}'),
            'edit' => Pages\EditClient::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', 'active')->count();
        return $count ?: null;
    }
}
