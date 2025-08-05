<?php

namespace App\Filament\Resources\ProposalResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\Disposition;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Split;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class DispositionRelationManager extends RelationManager
{
    protected static string $relationship = 'disposition';

    protected static ?string $label = 'Disposisi';
    protected static ?string $title = 'Disposisi';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('no_agenda')
                    ->label('Nomor Agenda'),
                Forms\Components\DatePicker::make('tgl_terima_surat')
                    ->label('Tanggal Terima Surat'),
                Forms\Components\Select::make('sifat')
                    ->options([
                        'Sangat Segera' => 'Sangat Segera',
                        'Segera' => 'Segera',
                        'Rahasia' => 'Rahasia',
                    ])
                    ->label('Sifat'),
                Forms\Components\TextInput::make('diteruskan_kpd')
                    ->label('Diteruskan Kepada'),
                Forms\Components\Textarea::make('catatan')
                    ->label('Catatan')
                    ->autosize()
                    ->rows(4)
                    ->columnSpanFull()
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Disposisi')
            // ->description('Manage your clients here.')
            ->recordTitleAttribute('no_agenda')
            ->columns([
                Tables\Columns\TextColumn::make('no_agenda')
                    ->label('Nomor Agenda'),
                Tables\Columns\TextColumn::make('tgl_terima_surat')
                    ->date('d M Y')
                    ->label('Tanggal Terima Surat'),
                Tables\Columns\TextColumn::make('sifat'),
                Tables\Columns\TextColumn::make('diteruskan_kpd')
                    ->label('Diteruskan Kepada'),
                Tables\Columns\TextColumn::make('catatan')
                    ->wrap()
            ])
            ->paginated(false)
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->hidden(fn() => Disposition::count() > 0)
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make()
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
