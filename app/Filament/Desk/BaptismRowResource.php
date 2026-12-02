<?php

namespace App\Filament\Desk;

use App\Filament\Desk\BaptismRowResource\Pages;
use App\Models\BaptismRow;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BaptismRowResource extends Resource
{
    protected static ?string $model = BaptismRow::class;

    protected static ?string $navigationIcon = 'heroicon-o-bookmark';

    protected static ?string $navigationLabel = 'Baptisms';

    protected static ?string $modelLabel = 'Baptism Records';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('candidate')->label('Candidate')->required()->maxLength(180),
                Forms\Components\DatePicker::make('baptized_on')->label('Date'),
                Forms\Components\TextInput::make('minister')->label('Minister')->required()->maxLength(180),
                Forms\Components\TextInput::make('godparents')->label('Godparents')->required()->maxLength(180),
                Forms\Components\Toggle::make('infant')->label('Infant'),
                Forms\Components\TextInput::make('register_no')->label('Register number')->required()->maxLength(180),
                Forms\Components\Textarea::make('margin')->label('Register margin')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('candidate')->label('Candidate')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('baptized_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('minister')->label('Minister')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('godparents')->label('Godparents')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('infant')->label('Infant')->boolean(),
                Tables\Columns\TextColumn::make('register_no')->label('Register number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('margin')->label('Register margin')->limit(40)->toggleable(),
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
