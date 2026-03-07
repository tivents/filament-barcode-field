<?php

namespace Tivents\FilamentBarcodeField\Commands;

use Illuminate\Console\Command;

class FilamentBarcodeFieldCommand extends Command
{
    public $signature = 'filament-barcode-field';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
