<?php
namespace App\Http\Controllers;
use App\TaxTaskNote;
use Illuminate\Http\Request;

Class TaxTaskNoteController extends Controller{
    use BasicController;

	public function store(Request $request,$id){

		$note = TaxTaskNote::firstOrNew(['tax_task_id' => $id,'user_id' => \Auth::user()->id]);
		$note->note = $request->input('note');
	    $note->save();
		$this->logActivity(['module' => 'tax task','secondary_module' => 'note','unique_id' => $id,'secondary_id' => $note->id, 'activity' => 'activity_saved']);
	    
        if($request->has('ajax_submit')){
            $response = ['message' => trans('messages.note').' '.trans('messages.saved'), 'status' => 'success']; 
            return response()->json($response, 200, array('Access-Controll-Allow-Origin' => '*'));
        }
	    return redirect('/tax-task/'.$id."#note-tab")->withSuccess(trans('messages.note').' '.trans('messages.saved'));
	}
}
?>