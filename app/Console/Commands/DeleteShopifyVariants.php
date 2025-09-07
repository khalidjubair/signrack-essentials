<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\CartController; // Use the correct namespace

class DeleteShopifyVariants extends Command
{
    protected $signature = 'shopify:delete-variants';

    protected $description = 'Delete Shopify variants that are at least 2 hours old';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $controller = new CartController(); // Call the CartController
        $controller->deleteVariants();

        $this->info('Variants deletion process completed.');
    }
}
