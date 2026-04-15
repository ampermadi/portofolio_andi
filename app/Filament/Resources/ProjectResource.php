<?php

namespace App\Filament\Resources;

use App\Models\Project;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Filament\Resources\ProjectResource\Pages;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationGroup = 'Portfolio';

    protected static ?string $navigationLabel = 'Projects';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('project_title')
                    ->label('Project Title')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('project_type')
                    ->label('Project Type')
                    ->placeholder('Web App / Mobile App / System'),

                Forms\Components\TextInput::make('client_name')
                    ->label('Client Name'),

                Forms\Components\TextInput::make('role')
                    ->label('Role')
                    ->placeholder('Backend Developer / Fullstack'),

                Forms\Components\DatePicker::make('start_date')
                    ->required(),

                Forms\Components\DatePicker::make('end_date'),

                Forms\Components\Toggle::make('is_ongoing')
                    ->label('Project Still Running'),

                Forms\Components\Textarea::make('description')
                    ->rows(4),

                Forms\Components\Textarea::make('technologies')
                    ->label('Technologies Used')
                    ->placeholder('Laravel, MySQL, Bootstrap'),

                Forms\Components\TextInput::make('project_url')
                    ->url(),

                Forms\Components\TextInput::make('github_url')
                    ->url(),

                Forms\Components\FileUpload::make('thumbnail')
                    ->image()
                    ->directory('projects')
                    ->imagePreviewHeight('150'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Image'),

                Tables\Columns\TextColumn::make('project_title')
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),

                Tables\Columns\TextColumn::make('project_type')
                    ->badge(),

                Tables\Columns\TextColumn::make('role'),

                Tables\Columns\IconColumn::make('is_ongoing')
                    ->boolean()
                    ->label('Ongoing'),

                Tables\Columns\TextColumn::make('start_date')
                    ->date(),

                Tables\Columns\TextColumn::make('end_date')
                    ->date(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),

            ])
            ->filters([

                Tables\Filters\TernaryFilter::make('is_ongoing')
                    ->label('Project Status'),

                Tables\Filters\SelectFilter::make('project_type')
                    ->options([
                        'Web App' => 'Web App',
                        'Mobile App' => 'Mobile App',
                        'Desktop App' => 'Desktop App',
                        'API' => 'API',
                        'Other' => 'Other'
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
            'index' => ProjectResource\Pages\ListProjects::route('/'),
            'create' => ProjectResource\Pages\CreateProject::route('/create'),
            'edit' => ProjectResource\Pages\EditProject::route('/{record}/edit'),
        ];
    }
}