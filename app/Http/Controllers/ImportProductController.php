<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ImportProduct;
use App\Models\UploadCsv;
use App\Jobs\ImportCsvJob;

class ImportProductController extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try{
            // $data['result'] = ImportProduct::getLists($request->all());
            $data['result'] = ImportProduct::get();
            return view('product',$data);
        }
        catch(\Exception $ex){
            return redirect()->back()->with('error', $ex->getMessage() . ' '. $ex->getLine() . ' '. $ex->getFile()); 
        }
    }

    /**
     * Add or update data
    **/
    public static function uploadCsv(Request $request) {
        try {
            $obj = new self;
            // $data = $request->except('_token');
            if($request->hasFile('csv_file')){
                $img = $request->file('csv_file');
                $name = time().rand().'.'.$img->getClientOriginalExtension();
                $img->move(public_path('uploads/csv'), $name);
                $upload_id = UploadCsv::insertGetId([
                    'file_name' => $name,
                    'file_path' => public_path('uploads/csv/').$name,
                    'status' => 'pending',
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                ImportCsvJob::dispatch($upload_id);
            }
 
            return ['status' => true, 'message' => "Product updated successfully."];
        }
        catch (\Exception $e) {
            return ['status' => false, 'message' => $e->getMessage() . ' '. $e->getLine() . ' '. $e->getFile()];
        }
    }

    public function ajaxList(){
        $result = ImportProduct::get();
        return view('includes.product_list', compact('result'));
    }
}
