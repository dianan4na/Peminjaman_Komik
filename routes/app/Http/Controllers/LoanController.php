<?php

namespace App\Http\Controllers;

use App\Models\Comic;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LoanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    // show borrow form for a specific comic
    public function create(Comic $comic)
    {
        return view('comics.borrow', compact('comic'));
    }

    // store loan
    public function store(Request $request, Comic $comic)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // check stock
        $qty = (int) $data['quantity'];
        if (($comic->stock ?? 0) < $qty) {
            return back()->withErrors(['quantity' => 'Stok tidak cukup'])->withInput();
        }

        // use authenticated user's name (route/controller protected by auth)
        $user = auth()->user();
        $borrower = $user->name ?? $user->username ?? 'Unknown';

        // create loan
        $loan = Loan::create([
            'comic_id' => $comic->id,
            'borrower_name' => $borrower,
            'quantity' => $qty,
            'borrowed_at' => now(),
        ]);

        // decrement stock
        $comic->decrement('stock', $qty);

        return redirect()->route('comics.show', $comic->slug)->with('success', 'Peminjaman berhasil dicatat');
    }

    // show loans for the authenticated user
    public function index()
    {
        $user = auth()->user();
        $userName = $user->name ?? $user->username ?? '';
        $loans = Loan::with('comic')->where('borrower_name', $userName)->orderBy('borrowed_at', 'desc')->get();

        return view('loans.index', compact('loans'));
    }

    // show all loans for admin
    public function adminIndex()
    {
        $loans = Loan::with('comic')->orderBy('borrowed_at', 'desc')->get();

        return view('admin.loans.index', compact('loans'));
    }
}
