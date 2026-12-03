<?php

namespace Arqon\Redirect\Filament\SeoRedirect;

use BackedEnum;
use Arqon\Redirect\Filament\SeoRedirect\Pages\CreateSeoRedirect;
use Arqon\Redirect\Filament\SeoRedirect\Pages\EditSeoRedirect;
use Arqon\Redirect\Filament\SeoRedirect\Pages\ListSeoRedirects;
use Arqon\Redirect\Filament\SeoRedirect\Schemas\SeoRedirectForm;
use Arqon\Redirect\Filament\SeoRedirect\Tables\SeoRedirectTable;
use Arqon\Redirect\Models\SeoRedirect;
use Arqon\Redirect\Traits\HasPackageIcons;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class SeoRedirectResource extends Resource
{
    use HasPackageIcons;

    protected static ?string $model = SeoRedirect::class;

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return static::packageIcon('seo-redirect');
    }

    protected static ?string $recordTitleAttribute = 'source_path';

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return config('arqon-redirect.filament.navigation_group', 'SEO');
    }

    public static function getNavigationLabel(): string
    {
        return config('arqon-redirect.filament.navigation_label', 'SEO Redirects');
    }

    public static function form(Schema $schema): Schema
    {
        return SeoRedirectForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SeoRedirectTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSeoRedirects::route('/'),
            'create' => CreateSeoRedirect::route('/create'),
            'edit' => EditSeoRedirect::route('/{record}/edit'),
        ];
    }
}
