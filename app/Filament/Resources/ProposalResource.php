<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Category;
use App\Models\Proposal;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\ActionGroup;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\ProposalResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Resources\RelationManagers\RelationGroup;
use App\Filament\Resources\ProposalResource\RelationManagers;
use Filament\Pages\Page;
use Filament\Resources\Pages\EditRecord;

class ProposalResource extends Resource
{
    // use HasPageShield;
    protected static ?string $model = Proposal::class;

    protected static ?string $navigationGroup = 'Proposal Management';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->columnSpan(1),
                Forms\Components\TextInput::make('asal_surat')
                    ->label('Asal Surat')
                    ->required()
                    ->maxLength(255)
                    ->columnSpan(1),
                Forms\Components\DatePicker::make('tgl_surat')
                    ->label('Tanggal Surat')
                    ->required()
                    ->columnSpan(1),
                Forms\Components\TextInput::make('no_surat')
                    ->label('Nomor Surat')
                    ->required()
                    ->maxLength(255)
                    ->columnSpan(1),
                Forms\Components\Textarea::make('perihal')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'masih diproses' => 'Masih Diproses',
                        'selesai' => 'Selesai',
                    ])->visible(fn(Page $livewire) => $livewire instanceof EditRecord)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Tables\Columns\TextColumn::make('category.name')
                //     ->label('Kategori'),
                Tables\Columns\TextColumn::make('asal_surat')
                    ->label('Asal Surat')
                    ->searchable(),
                Tables\Columns\TextColumn::make('no_surat')
                    ->label('Nomor Surat')
                    ->copyable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'masih diproses' => 'warning',
                        'selesai' => 'success',
                    })
                // Tables\Columns\TextColumn::make('created_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('updated_at')
                //     ->dateTime()
                //     ->sortable()
                //     ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                ])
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
            // RelationGroup::make('disposition', [
            RelationManagers\GeneralDispositionRelationManager::class,
            RelationManagers\DispositionRelationManager::class,
            RelationManagers\ProgressesRelationManager::class,
            // ]),
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProposals::route('/'),
            'create' => Pages\CreateProposal::route('/create'),
            'view' => Pages\ViewProposal::route('/{record}'),
            'edit' => Pages\EditProposal::route('/{record}/edit'),
        ];
    }
}
