<?php

namespace App\Filament\Resources\ProposalResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use App\Models\Progress;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Actions\ActionGroup;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class ProgressesRelationManager extends RelationManager
{
    protected static string $relationship = 'progresses';

    protected static ?string $label = 'Progress'; // ubah label button
    protected static ?string $title = 'Progress'; // ubah title halaman

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('bidang')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('progress')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull()
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            // ->recordTitleAttribute('progress')
            ->columns([
                Tables\Columns\TextColumn::make('No')
                    ->rowIndex(),
                Tables\Columns\TextColumn::make('bidang'),
                Tables\Columns\TextColumn::make('progress')->grow(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('H:i, d M Y')
                    ->label('Waktu, Tanggal')
            ])
            ->paginated(false)
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
