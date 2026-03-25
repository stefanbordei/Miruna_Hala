<?php

namespace App\Filament\Resources\Invoices;

use App\Models\Invoice;
use BackedEnum;
use UnitEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Facturi';

    protected static ?string $modelLabel = 'Factură';

    protected static ?string $pluralModelLabel = 'Facturi';

    protected static string|UnitEnum|null $navigationGroup = 'Clienți';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalii Factură')
                    ->columns(3)
                    ->schema([
                        TextInput::make('invoice_number')
                            ->label('Număr Factură')
                            ->default(fn () => Invoice::generateInvoiceNumber())
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Select::make('client_id')
                            ->label('Client')
                            ->relationship('client', 'company_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('status')
                            ->label('Status')
                            ->options(Invoice::STATUSES)
                            ->default('draft'),
                    ]),

                Section::make('Document Factură')
                    ->schema([
                        FileUpload::make('file_path')
                            ->label('Încarcă Factură (PDF/Imagine)')
                            ->disk('public')
                            ->directory('invoices')
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                            ->maxSize(10240)
                            ->openable()
                            ->downloadable()
                            ->previewable()
                            ->columnSpanFull(),

                        TextInput::make('file_name')
                            ->label('Denumire Fișier')
                            ->maxLength(255),
                    ]),

                Section::make('Date & Plată')
                    ->columns(4)
                    ->schema([
                        DatePicker::make('issue_date')
                            ->label('Data Emiterii'),

                        DatePicker::make('due_date')
                            ->label('Data Scadentă'),

                        DatePicker::make('payment_reminder_date')
                            ->label('Reminder Plată'),

                        Select::make('payment_method')
                            ->label('Metodă de Plată')
                            ->options(Invoice::PAYMENT_METHODS)
                            ->nullable(),
                    ]),

                Section::make('Sumă')
                    ->columns(3)
                    ->schema([
                        TextInput::make('subtotal')
                            ->label('Subtotal')
                            ->numeric()
                            ->prefix('RON'),

                        TextInput::make('vat_percent')
                            ->label('TVA')
                            ->numeric()
                            ->suffix('%')
                            ->default(19),

                        TextInput::make('total')
                            ->label('Total')
                            ->numeric()
                            ->prefix('RON'),
                    ]),

                Textarea::make('notes')
                    ->label('Notițe')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_number')
                    ->label('Număr Factură')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('client.company_name')
                    ->label('Client')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Invoice::STATUSES[$state] ?? $state)
                    ->color(fn (string $state): string => Invoice::STATUS_COLORS[$state] ?? 'gray'),

                TextColumn::make('total')
                    ->label('Total')
                    ->money('RON')
                    ->sortable(),

                TextColumn::make('due_date')
                    ->label('Data Scadentă')
                    ->date('d.m.Y')
                    ->sortable(),

                TextColumn::make('payment_reminder_date')
                    ->label('Reminder')
                    ->date('d.m.Y')
                    ->color('warning')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('payment_method')
                    ->label('Metodă de Plată')
                    ->formatStateUsing(fn (?string $state) => $state ? (Invoice::PAYMENT_METHODS[$state] ?? $state) : '-'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Invoice::STATUSES),

                SelectFilter::make('client_id')
                    ->label('Client')
                    ->relationship('client', 'company_name'),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', 'overdue')->count();
        return $count ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }
}
