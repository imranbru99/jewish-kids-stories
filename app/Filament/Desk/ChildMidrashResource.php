<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ChildMidrashResource\Pages;
use App\Models\ChildMidrash;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ChildMidrashResource extends Resource
{
    protected static ?string $model = ChildMidrash::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Stories';

    protected static ?string $modelLabel = 'Jewish Kids Stories';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('story_title')->label('Story')->required()->maxLength(180),
                Forms\Components\TextInput::make('belongs_to')->label('Holiday or parasha')->required()->maxLength(180),
                Forms\Components\Select::make('age_band')->label('Age')->options(['4to6' => '4To6', '7to9' => '7To9', '10to12' => '10To12'])->required(),
                Forms\Components\DatePicker::make('told_on')->label('Told'),
                Forms\Components\Toggle::make('told')->label('Told'),
                Forms\Components\TextInput::make('teller')->label('Teller')->required()->maxLength(180),
                Forms\Components\Textarea::make('script')->label('Script')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('story_title')->label('Story')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('belongs_to')->label('Holiday or parasha')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('age_band')->label('Age')->badge()->searchable(),
                Tables\Columns\TextColumn::make('told_on')->label('Told')->date()->sortable(),
                Tables\Columns\IconColumn::make('told')->label('Told')->boolean(),
                Tables\Columns\TextColumn::make('teller')->label('Teller')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('script')->label('Script')->limit(40)->toggleable(),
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
