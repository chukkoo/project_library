<?php
namespace App\Http\Controllers;
use App\Models\Library;
use Illuminate\Http\Request;
use App\Models\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{
    public function index()
    {
        $libraries = Library::all();

        return view("library.index", ["libraries" => $libraries]);
        }
    public function borrowingForm($id)
    {
        $library = Library::find($id);

        return view('borrow', ['library' => $library]);
    }
    public function borrow(Request $request)
    {
        $library = Library::find($request->id);
        $library->user_id = Auth::id();
        $library->save();

        $log = new Log();
        $log->library_id = $request->id;
        $log->user_id = Auth::id();
        $log->rent_date = Carbon::now();
        $log->return_due_date = $request->return_due_date;
        $log->return_date = null;
        $log->save();

        return redirect("/library/index");
    }
    public function returnBook(Request $request)
    {
        $library = Library::find($request->id);
        $library->user_id = 0;
        $library->save();

        $sql = Log::query();
        $sql->where("user_id", Auth::id());
        $sql->where("library_id", $request->id);
        $sql->orderBy("rent_date", "desc");
        $log = $sql->first();
        $log->return_date = Carbon::now();
        $log->save();

        return redirect("/library/index");

    }
    public function history()
    {
        $logs = Log::where("user_id", Auth::id())->get();

        return view("library.borrowHistory", ["logs" => $logs]);
    }
}