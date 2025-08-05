<?php

namespace App\Filament\Resources\ProposalResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\Instruction;
use App\Models\GeneralDisposition;
use Filament\Tables\Actions\ActionGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class GeneralDispositionRelationManager extends RelationManager
{
    protected static string $relationship = 'general_disposition';

    protected static ?string $label = 'Disposisi Umum';
    protected static ?string $title = 'Disposisi Umum';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('no_agenda')
                    ->required()
                    ->label('Nomor Agenda'),
                Forms\Components\DatePicker::make('tgl_terima_surat')
                    ->label('Tanggal Terima Surat')
                    ->required(),
                Forms\Components\Select::make('sifat')
                    ->label('Sifat')
                    ->options([
                        'Sangat Segera' => 'Sangat Segera',
                        'Segera' => 'Segera',
                        'Penting' => 'Penting',
                        'Pribadi' => 'Pribadi',
                        'Rahasia' => 'Rahasia',
                    ]),
                Forms\Components\Select::make('arahan')
                    ->label('Arahan')
                    ->required()
                    // ->options(Instruction::all()->pluck('name', 'id')),
                    ->options([
                        'Buat tanggapan dan saran' => 'Buat tanggapan dan saran',
                        'Telaah dan laporkan' => 'Telaah dan laporkan',
                        'Proses lebih lanjut/didukung/dibantu' => 'Proses lebih lanjut/didukung/dibantu',
                        'Diproses sesuai ketentuan perundang-undangan' => 'Diproses sesuai ketentuan perundang-undangan',
                        'Teliti/Cermati' => 'Teliti/Cermati',
                        'Ikuti Perkembangannya' => 'Ikuti Perkembangannya',
                        'Koordinasikan/Konfirmasikan' => 'Koordinasikan/Konfirmasikan',
                        'Bicarakan dengan Saya' => 'Bicarakan dengan Saya',
                        'Siapkan bahan' => 'Siapkan bahan',
                        'Wakil dan laporkan' => 'Wakil dan laporkan',
                        'Edarkan untuk Eselon II' => 'Edarkan untuk Eselon II',
                        'ACC/Ingatkan' => 'ACC/Ingatkan',
                        'Diterima' => 'Diterima',
                        'UMP' => 'UMP',
                        'File/Simpan' => 'File/Simpan',
                    ]),
                Forms\Components\Textarea::make('catatan')
                    ->label('Catatan')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull()
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Disposisi Umum')
            // ->description('Manage your clients here.')
            ->recordTitleAttribute('no_agenda')
            ->columns([
                Tables\Columns\TextColumn::make('no_agenda')
                    ->label('Nomor Agenda'),
                Tables\Columns\TextColumn::make('tgl_terima_surat')
                    ->date('d M Y')
                    ->label('Tanggal Terima Surat'),
                Tables\Columns\TextColumn::make('sifat'),
                Tables\Columns\TextColumn::make('arahan')
                    ->label('Arahan'),
                Tables\Columns\TextColumn::make('catatan')
                    ->wrap(),
            ])
            ->paginated(false)
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->hidden(fn() => GeneralDisposition::count() > 0),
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
