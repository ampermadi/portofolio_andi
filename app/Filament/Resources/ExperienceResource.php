<?php

namespace App\Filament\Resources;

use App\Models\Experience;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Filament\Resources\ExperienceResource\Pages;

class ExperienceResource extends Resource
{
    protected static ?string $model = Experience::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Portfolio';

    protected static ?string $navigationLabel = 'Experiences';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('position_title')
                    ->label('Position Title')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('organization_name')
                    ->label('Organization / Company')
                    ->required()
                    ->maxLength(255),

                Forms\Components\DatePicker::make('start_date')
                    ->required(),

                Forms\Components\DatePicker::make('end_date'),

                Forms\Components\Toggle::make('is_current')
                    ->label('Currently Working Here'),

                Forms\Components\Textarea::make('description')
                    ->rows(4)
                    ->placeholder('Describe responsibilities, achievements, or activities'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),

                Tables\Columns\TextColumn::make('position_title')
                    ->searchable(),

                Tables\Columns\TextColumn::make('organization_name')
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_current')
                    ->boolean()
                    ->label('Current'),

                Tables\Columns\TextColumn::make('start_date')
                    ->date(),

                Tables\Columns\TextColumn::make('end_date')
                    ->date(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),

            ])
            ->filters([

                Tables\Filters\TernaryFilter::make('is_current')
                    ->label('Employment Status'),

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
            'index' => ExperienceResource\Pages\ListExperiences::route('/'),
            'create' => ExperienceResource\Pages\CreateExperience::route('/create'),
            'edit' => ExperienceResource\Pages\EditExperience::route('/{record}/edit'),
        ];
    }
}