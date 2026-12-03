<?php

namespace App\Filament\Books;

use App\Filament\Books\QuoteSalonDiaryResource\Pages;
use App\Models\QuoteSalonDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuoteSalonDiaryResource extends Resource
{
    protected static ?string $model = QuoteSalonDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Summitloft';

    protected static ?string $modelLabel = 'Diary · Summitloft';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('attachment_ref')->label('File reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('minutes_spent')->label('Minutes')->numeric(),
                Forms\Components\TextInput::make('next_step')->label('Next step')->required()->maxLength(180),
                Forms\Components\DatePicker::make('happened_on')->label('Happened'),
                Forms\Components\DatePicker::make('follow_up_on')->label('Follow up'),
                Forms\Components\Select::make('severity')->label('Severity')->options(['info' => 'Info', 'watch' => 'Watch', 'act' => 'Act', 'stop' => 'Stop'])->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('attachment_ref')->label('File reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes_spent')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_step')->label('Next step')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('happened_on')->label('Happened')->date()->sortable(),
                Tables\Columns\TextColumn::make('follow_up_on')->label('Follow up')->date()->sortable(),
                Tables\Columns\TextColumn::make('severity')->label('Severity')->badge()->searchable(),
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
