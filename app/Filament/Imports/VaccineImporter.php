<?php

namespace App\Filament\Imports;

use App\Models\Vaccine;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class VaccineImporter extends Importer
{
    protected static ?string $model = Vaccine::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('vaccine_name')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('description')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('duration_in_months')
                ->requiredMapping()
                ->numeric()
                ->rules(['required', 'integer']),
        ];
    }

    public function resolveRecord(): Vaccine
    {
        return new Vaccine();
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your vaccine import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
