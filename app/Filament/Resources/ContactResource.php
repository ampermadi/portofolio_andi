<?php

namespace App\Filament\Resources;

use App\Models\Contact;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Filament\Resources\ContactResource\Pages;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static ?string $navigationIcon = 'heroicon-o-phone';

    protected static ?string $navigationGroup = 'Portfolio';

    protected static ?string $navigationLabel = 'Contacts';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('contact_type')
                    ->label('Contact Type')
                    ->options([
                        'Email' => 'Email',
                        'Phone' => 'Phone',
                        'WhatsApp' => 'WhatsApp',
                        'LinkedIn' => 'LinkedIn',
                        'GitHub' => 'GitHub',
                        'Instagram' => 'Instagram',
                        'Website' => 'Website'
                    ])
                    ->required(),

                Forms\Components\TextInput::make('contact_value')
                    ->label('Contact Value')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('example@email.com / https://github.com/user'),

                Forms\Components\Toggle::make('is_public')
                    ->label('Publicly Visible')
                    ->default(true)

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('contact_type')
                    ->colors([
                        'primary' => 'Email',
                        'success' => 'Phone',
                        'warning' => 'WhatsApp',
                        'info' => 'LinkedIn',
                        'gray' => 'GitHub',
                    ]),

                Tables\Columns\TextColumn::make('contact_value')
                    ->searchable()
                    ->limit(40),

                Tables\Columns\IconColumn::make('is_public')
                    ->boolean()
                    ->label('Public'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()

            ])
            ->filters([

                Tables\Filters\TernaryFilter::make('is_public')
                    ->label('Visibility'),

                Tables\Filters\SelectFilter::make('contact_type')
                    ->options([
                        'Email' => 'Email',
                        'Phone' => 'Phone',
                        'WhatsApp' => 'WhatsApp',
                        'LinkedIn' => 'LinkedIn',
                        'GitHub' => 'GitHub',
                        'Instagram' => 'Instagram',
                        'Website' => 'Website'
                    ])

            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ContactResource\Pages\ListContacts::route('/'),
            'create' => ContactResource\Pages\CreateContact::route('/create'),
            'edit' => ContactResource\Pages\EditContact::route('/{record}/edit'),
        ];
    }
}