<?php

namespace App\Filament\Imports;

use App\Models\Offer;
use App\Models\Product;
use App\Models\Retailer;
use Filament\Actions\Imports\Exceptions\RowImportFailedException;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class OfferImporter extends Importer
{
    protected static ?string $model = Offer::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('product')->requiredMapping()->rules(['required'])->fillRecordUsing(fn () => null)
                ->example('gordon-premium-dry-gin'),
            ImportColumn::make('retailer')->requiredMapping()->rules(['required'])->fillRecordUsing(fn () => null)
                ->example('godrinks'),
            ImportColumn::make('url')->requiredMapping()->rules(['required', 'url', 'max:1000'])
                ->example('https://godrinks.com/products/gordon-premium-dry-gin'),
            ImportColumn::make('affiliate_url')->rules(['nullable', 'url', 'max:1000']),
            ImportColumn::make('shopify_variant_id')->rules(['nullable', 'regex:/^\d+$/'])->example('40291043868731'),
            ImportColumn::make('price_idr')->numeric()->rules(['nullable', 'integer', 'min:0'])->example('395000'),
            ImportColumn::make('in_stock')->boolean()->rules(['nullable', 'boolean'])->example('1'),
            ImportColumn::make('is_active')->boolean()->rules(['nullable', 'boolean']),
            ImportColumn::make('priority')->integer()->rules(['nullable', 'integer'])->example('1'),
        ];
    }

    public function resolveRecord(): ?Offer
    {
        $product = Product::where('slug', $this->data['product'])->orWhere('name', $this->data['product'])->first();
        $retailer = Retailer::where('slug', $this->data['retailer'])->first();
        if (! $product || ! $retailer) {
            throw new RowImportFailedException('Unknown product or retailer: '.$this->data['product'].' / '.$this->data['retailer']);
        }

        $offer = Offer::withTrashed()->firstOrNew(['product_id' => $product->id, 'retailer_id' => $retailer->id]);
        if ($offer->trashed()) {
            $offer->deleted_at = null;
        }
        $offer->setRelation('product', $product);
        $offer->setRelation('retailer', $retailer);

        return $offer;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Offer import finished: '.number_format($import->successful_rows).' rows imported.';
        if ($failed = $import->getFailedRowsCount()) {
            $body .= ' '.number_format($failed).' rows failed.';
        }

        return $body;
    }
}
