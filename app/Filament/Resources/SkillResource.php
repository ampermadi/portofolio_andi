<?php

namespace App\Filament\Resources;

use App\Models\Skill;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Filament\Resources\SkillResource\Pages;

class SkillResource extends Resource
{
    protected static ?string $model = Skill::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationGroup = 'Portfolio';

    protected static ?string $navigationLabel = 'Skills';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('skill_name')
                    ->label('Skill Name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('proficiency_level')
                    ->options([
                        'Beginner' => 'Beginner',
                        'Intermediate' => 'Intermediate',
                        'Advanced' => 'Advanced',
                        'Expert' => 'Expert'
                    ])
                    ->required(),

                Forms\Components\Select::make('category')
                    ->options([
                        'Programming' => 'Programming',
                        'Framework' => 'Framework',
                        'Database' => 'Database',
                        'Tools' => 'Tools',
                        'Soft Skill' => 'Soft Skill'
                    ])
                    ->required(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),

                Tables\Columns\TextColumn::make('skill_name')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('proficiency_level')
                    ->colors([
                        'gray' => 'Beginner',
                        'info' => 'Intermediate',
                        'warning' => 'Advanced',
                        'success' => 'Expert'
                    ]),

                Tables\Columns\BadgeColumn::make('category')
                    ->colors([
                        'primary' => 'Programming',
                        'info' => 'Framework',
                        'success' => 'Database',
                        'warning' => 'Tools',
                        'gray' => 'Soft Skill'
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()

            ])
            ->filters([

                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'Programming' => 'Programming',
                        'Framework' => 'Framework',
                        'Database' => 'Database',
                        'Tools' => 'Tools',
                        'Soft Skill' => 'Soft Skill'
                    ])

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
            'index' => SkillResource\Pages\ListSkills::route('/'),
            'create' => SkillResource\Pages\CreateSkill::route('/create'),
            'edit' => SkillResource\Pages\EditSkill::route('/{record}/edit'),
        ];
    }
}