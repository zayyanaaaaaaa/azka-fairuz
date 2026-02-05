<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EducationLevelResource\Pages;
use App\Models\EducationLevel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;

class EducationLevelResource extends Resource
{
    protected static ?string $model = EducationLevel::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    
    protected static ?string $navigationLabel = 'Jenjang Pendidikan';
    
    // Array mata pelajaran berdasarkan jenjang
    private static array $subjectsByLevel = [
        'SD' => [
            'Bahasa Indonesia',
            'Matematika',
            'IPA',
            'IPS',
            'PPKn',
            'Seni Budaya',
            'PJOK',
        ],
        'SMP' => [
            'Bahasa Indonesia',
            'Matematika',
            'IPA',
            'IPS',
            'Bahasa Inggris',
            'PPKn',
        ],
        'SMA' => [
            'Bahasa Indonesia',
            'Matematika',
            'Bahasa Inggris',
            'Fisika',
            'Kimia',
            'Biologi',
            'Ekonomi',
        ],
    ];

    // Array ekstrakurikuler berdasarkan jenjang
    private static array $extracurricularByLevel = [
        'SD' => [
            'Pramuka',
            'Melukis',
            'Olahraga',
            'Musik',
        ],
        'SMP' => [
            'Pramuka',
            'Paskibra',
            'Robotika',
            'Olahraga',
            'Seni',
        ],
        'SMA' => [
            'Pramuka',
            'Paskibra',
            'Robotika',
            'Olahraga',
            'Seni',
            'Debat',
        ],
    ];

    // Array deskripsi kurikulum berdasarkan jenjang
    private static array $descriptionByLevel = [
        'SD' => 'Program Sekolah Dasar kami dirancang untuk membangun fondasi pendidikan yang kuat dengan fokus pada pengembangan karakter, literasi, dan numerasi. Kami mengintegrasikan pembelajaran akademis dengan pengalaman bermakna yang merangsang kreativitas dan rasa ingin tahu.',
        'SMP' => 'Program Sekolah Menengah Pertama kami menyiapkan siswa untuk transisi ke pendidikan menengah atas dengan kurikulum yang komprehensif dan seimbang. Kami mengintegrasikan pembelajaran akademis dengan pengembangan karakter dan keterampilan abad 21.',
        'SMA' => 'Program Sekolah Menengah Atas kami mempersiapkan siswa untuk menghadapi tantangan global dengan kurikulum yang mendalam dan relevan. Kami menekankan pengembangan keterampilan berpikir kritis, kolaborasi, dan kesiapan karir.',
    ];

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // SECTION: Informasi Dasar
                Section::make('Informasi Dasar')
                    ->description('Pilih jenjang - data akan disiapkan otomatis')
                    ->icon('heroicon-o-book-open')
                    ->columns(2)
                    ->schema([
                        Select::make('name')
                            ->label('Pilih Jenjang Pendidikan')
                            ->options([
                                'SD' => 'Sekolah Dasar (SD)',
                                'SMP' => 'Sekolah Menengah Pertama (SMP)',
                                'SMA' => 'Sekolah Menengah Atas (SMA)',
                            ])
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                // Set mata pelajaran otomatis
                                $subjects = self::$subjectsByLevel[$state] ?? [];
                                $set('subjects', $subjects);
                                
                                // Set ekstrakurikuler otomatis
                                $extracurriculars = self::$extracurricularByLevel[$state] ?? [];
                                $set('extracurriculars', $extracurriculars);
                                
                                // Set deskripsi otomatis
                                $description = self::$descriptionByLevel[$state] ?? '';
                                $set('curriculum', $description);
                            })
                            ->columnSpanFull(),
                        
                        FileUpload::make('image')
                            ->label('Gambar Jenjang')
                            ->image()
                            ->directory('education-levels')
                            ->columnSpan(1),
                        
                        TextInput::make('order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0)
                            ->columnSpan(1),
                    ]),

                // SECTION: Deskripsi Kurikulum
                Section::make('Deskripsi Kurikulum')
                    ->description('Dapat diedit sesuai kebutuhan')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Textarea::make('curriculum')
                            ->label('Deskripsi Kurikulum')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),

                // SECTION: Deskripsi Umum
                Section::make('Deskripsi Umum')
                    ->description('Deskripsi lengkap tentang jenjang pendidikan')
                    ->icon('heroicon-o-pencil-square')
                    ->schema([
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),

                // SECTION: Mata Pelajaran
                Section::make('Mata Pelajaran')
                    ->description('Otomatis berdasarkan jenjang yang dipilih, dapat diedit')
                    ->icon('heroicon-o-bookmark')
                    ->schema([
                        TagsInput::make('subjects')
                            ->label('Daftar Mata Pelajaran')
                            ->placeholder('Mata pelajaran akan ditampilkan otomatis')
                            ->columnSpanFull(),
                    ]),

                // SECTION: Ekstrakurikuler
                Section::make('Ekstrakurikuler')
                    ->description('Otomatis berdasarkan jenjang yang dipilih, dapat diedit')
                    ->icon('heroicon-o-star')
                    ->schema([
                        TagsInput::make('extracurriculars')
                            ->label('Daftar Ekstrakurikuler')
                            ->placeholder('Masukkan ekstrakurikuler, tekan Enter untuk menambah')
                            ->columnSpanFull(),
                    ]),

                // SECTION: Jadwal Pelajaran
                Section::make('Jadwal Pelajaran')
                    ->description('Input jadwal pelajaran mingguan')
                    ->icon('heroicon-o-calendar')
                    ->schema([
                        Repeater::make('jadwal_pelajaran')
                            ->label('Jadwal Pelajaran')
                            ->schema([
                                TextInput::make('hari')
                                    ->label('Hari')
                                    ->placeholder('Contoh: Senin, Selasa, dst')
                                    ->columnSpan(1),
                                TextInput::make('mata_pelajaran')
                                    ->label('Mata Pelajaran')
                                    ->placeholder('Contoh: Matematika')
                                    ->columnSpan(1),
                                TextInput::make('keterangan')
                                    ->label('Keterangan')
                                    ->placeholder('Contoh: Jam 08:00-09:30')
                                    ->columnSpan(1),
                            ])
                            ->columns(3)
                            ->collapsible()
                            ->columnSpanFull(),
                    ]),

                // SECTION: File Kurikulum
                Section::make('File Kurikulum')
                    ->description('Upload file kurikulum dalam format PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->schema([
                        FileUpload::make('file_kurikulum')
                            ->label('File Kurikulum (PDF)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->directory('kurikulum-files')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Jenjang Pendidikan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('curriculum')
                    ->label('Deskripsi')
                    ->limit(50)
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEducationLevels::route('/'),
            'create' => Pages\CreateEducationLevel::route('/create'),
            'edit' => Pages\EditEducationLevel::route('/{record}/edit'),
        ];
    }
}

