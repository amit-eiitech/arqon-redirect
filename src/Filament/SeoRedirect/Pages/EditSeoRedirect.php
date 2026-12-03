<?php

namespace Arqon\Redirect\Filament\SeoRedirect\Pages;

use Arqon\Redirect\Filament\SeoRedirect\SeoRedirectResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSeoRedirect extends EditRecord
{
    protected static string $resource = SeoRedirectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->icon(SeoRedirectResource::packageIcon('delete')),
        ];
    }
}
