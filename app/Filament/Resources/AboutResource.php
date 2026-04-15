<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AboutResource\Pages;
use App\Models\About;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AboutResource extends Resource
{
    protected static ?string $model = About::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';

    protected static ?string $navigationLabel = 'About';

    protected static ?string $navigationGroup = 'Portfolio';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required()
                    ->unique(ignoreRecord: true),

                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->rows(5)
                    ->required(),

                Forms\Components\Textarea::make('professional_vision')
                    ->label('Professional Vision')
                    ->rows(3),

                Forms\Components\Textarea::make('mission')
                    ->label('Mission')
                    ->rows(3),

                Forms\Components\TextInput::make('location')
                    ->maxLength(255),

                Forms\Components\DatePicker::make('date_of_birth')
                    ->label('Date of Birth')

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),

                Tables\Columns\TextColumn::make('location')
                    ->searchable(),

                Tables\Columns\TextColumn::make('date_of_birth')
                    ->date(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => AboutResource\Pages\ListAbouts::route('/'),
            'create' => AboutResource\Pages\CreateAbout::route('/create'),
            'edit' => AboutResource\Pages\EditAbout::route('/{record}/edit'),
        ];
    }
}