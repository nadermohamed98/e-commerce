<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-s-cube';
    protected static ?string $navigationGroup = 'Store';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Product Details')
                ->schema([
                    FileUpload::make('image')
                        ->label('Product Image')
                        ->image()
                        ->columnSpanFull(),

                    TextInput::make('name')
                        ->afterStateUpdated(fn(Set $set, $state) => $set('slug', \Str::slug($state)))
                        ->live()
                        ->label('Product Name')
                        ->required(),

                    TextInput::make('slug')
                        ->label('Slug')
                        ->readOnly(),

                    TextInput::make('price')
                        ->label('Price ($)')
                        ->numeric()
                        ->required(),

                    TextInput::make('sale_price')
                        ->label('Sale Price ($)')
                        ->numeric()
                        ->nullable(),

                    Textarea::make('description')
                        ->label('Product Description')
                        ->rows(4)
                        ->columnSpanFull(),

                    TextInput::make('stock')
                        ->label('Stock Quantity')
                        ->numeric()
                        ->required()
                        ->minValue(0),

                    Select::make('category_id')
                        ->label('Category')
                        ->relationship('category', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),
                ])
                ->columns(2)
                ->columnSpan(2)
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image'),
                TextColumn::make('name'),
                TextColumn::make('price'),
                TextColumn::make('stock'),
                TextColumn::make('category.name'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
