<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\UploadCsv;
use App\Models\ImportProduct;
use Illuminate\Support\Facades\Http;

class ImportCsvJob implements ShouldQueue
{
    use Queueable;

    protected $upload_id;

    public function __construct($upload_id)
    {
        $this->upload_id = $upload_id;
    }

    public function handle(): void
    {
        // dd('Job Working');
        //  $upload = UploadCsv::find($this->upload_id);
//         $upload_value = UploadCsv::where('id',$this->upload_id)->first();
//             if (!$upload_value) {
//                 return;
//             }

//             $upload_value->update([
//     'status' => 'processing'
// ]);
//             $rows = array_map(
//                 'str_getcsv',
//                 file($upload_value->file_path)
//             );

//             $headers = $rows[0];

//             unset($rows[0]);
//             dd($rows);
        try {

            $upload_value = UploadCsv::where('id',$this->upload_id)->first();
            if (!$upload_value) {
                return;
            }

            $upload_value->update([
                'status' => 'processing'
            ]);
            $rows = array_map(
                'str_getcsv',
                file($upload_value->file_path)
            );


            $headers = $rows[0];

            unset($rows[0]);

            foreach ($rows as $row) {

                $data = array_combine(
                    $headers,
                    $row
                );

                $product = ImportProduct::create([

                    'upload_id' => $upload_value->id,

                    'handle' => $data['Handle'] ?? '',

                    'title' => $data['Title'] ?? '',

                    'sku' => $data['Variant SKU'] ?? '',

                    'price' => $data['Variant Price'] ?? '',

                    'status' => 'pending'
                ]);

                try {

                    /*
                    |--------------------------------------------------------------------------
                    | Shopify API Call
                    |--------------------------------------------------------------------------
                    */

                    $response = Http::withHeaders([
                        'X-Shopify-Access-Token' => env('SHOPIFY_TOKEN')
                    ])->post(
                        env('SHOPIFY_STORE_URL') .
                        '/admin/api/2025-01/products.json',
                        [
                            'product' => [

                                'title' =>
                                    $data['Title'] ?? '',

                                'body_html' =>
                                    $data['Body HTML'] ?? '',

                                'vendor' =>
                                    $data['Vendor'] ?? '',

                                'product_type' =>
                                    $data['Product Type'] ?? '',

                                'tags' =>
                                    $data['Tags'] ?? ''
                            ]
                        ]
                    );

                    if ($response->successful()) {

                        $shopifyProduct =
                            $response->json();

                        $product->update([

                            'shopify_product_id' =>
                                $shopifyProduct['product']['id'],

                            'status' => 'success'
                        ]);
                    } else {

                        $product->update([

                            'status' => 'failed',

                            'error_message' =>
                                $response->body()
                        ]);
                    }

                } catch (\Exception $e) {

                    $product->update([

                        'status' => 'failed',

                        'error_message' =>
                            $e->getMessage()
                    ]);
                }
            }

            $upload_value->update([
                'status' => 'completed'
            ]);

        } catch (\Exception $e) {

            UploadCsv::where(
                'id',
                $this->upload_id
            )->update([
                'status' => 'failed'
            ]);
        }
    }
}
