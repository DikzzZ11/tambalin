<?php

namespace App\Filament\Resources;

use App\Enums\Platform;
use App\Filament\Resources\ContentResource\Pages;
use App\Models\Content;
use App\Services\ContentSyncService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContentResource extends Resource
{
    protected static ?string $model = Content::class;
    protected static ?string $navigationIcon = 'heroicon-o-play-circle';
    protected static ?string $modelLabel = 'Konten';
    protected static ?string $pluralModelLabel = 'Konten';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Link Konten')->schema([
                Forms\Components\TextInput::make('url')
                    ->label('Link URL TikTok / Instagram')
                    ->url()->required()->unique(ignoreRecord: true)->columnSpanFull()
                    ->helperText('TikTok = konten mitra bengkel, Instagram = konten user. Platform terdeteksi otomatis dari link.')
                    ->rules([
                        fn () => function (string $attribute, $value, \Closure $fail) {
                            if (! Platform::fromUrl($value)) {
                                $fail('Link harus dari tiktok.com atau instagram.com');
                            }
                        },
                    ]),
               
                Forms\Components\Select::make('media_type')
                    ->options(['video' => 'Video', 'photo' => 'Foto'])->default('video')->required(),
            ])->columns(2),

            Forms\Components\Section::make('Detail')->schema([
                Forms\Components\TextInput::make('title')->label('Judul'),
                Forms\Components\TextInput::make('author_name')->label('Nama Akun'),
                Forms\Components\Textarea::make('caption')->columnSpanFull(),
            ])->columns(2),

            Forms\Components\Section::make('Metrik (bisa diisi manual jika belum pakai API)')->schema([
                Forms\Components\TextInput::make('likes_count')->label('Suka')->numeric()->default(0),
                Forms\Components\TextInput::make('comments_count')->label('Komentar')->numeric()->default(0),
                Forms\Components\TextInput::make('views_count')->label('Views')->numeric()->default(0),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail_url')->label('')->square(),
                Tables\Columns\TextColumn::make('platform')->badge()->sortable(),
                Tables\Columns\TextColumn::make('source_type')->label('Asal')
                    ->formatStateUsing(fn ($state) => $state === 'mitra_bengkel' ? 'Mitra Bengkel' : 'User Aplikasi'),
                Tables\Columns\TextColumn::make('title')->label('Judul')->limit(35)->searchable()->placeholder('-'),
                Tables\Columns\TextColumn::make('author_name')->label('Akun')->searchable()->placeholder('-'),
                Tables\Columns\TextColumn::make('likes_count')->label('Suka')->numeric()->sortable(),
                Tables\Columns\TextColumn::make('comments_count')->label('Komentar')->numeric()->sortable(),
                Tables\Columns\TextColumn::make('views_count')->label('Views')->numeric()->sortable(),
                Tables\Columns\TextColumn::make('posted_at')->label('Posting')->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('platform')->options(Platform::class),
            ])
            ->actions([
                Tables\Actions\Action::make('open')->label('Buka Link')->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Content $r) => $r->url)->openUrlInNewTab(),
                Tables\Actions\Action::make('sync')->label('Sync')->icon('heroicon-o-arrow-path')
                    ->action(fn (Content $r) => app(ContentSyncService::class)->sync($r)),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()])
            ->defaultSort('posted_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContents::route('/'),
            'create' => Pages\CreateContent::route('/create'),
            'edit' => Pages\EditContent::route('/{record}/edit'),
        ];
    }
}
