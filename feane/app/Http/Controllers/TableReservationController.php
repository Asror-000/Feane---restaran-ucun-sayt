<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DiningTable;
use App\Models\TableReservation;
use Carbon\Carbon;

class TableReservationController extends Controller
{
    // 🔹 INDEX — expired reservationlar avtomatik o‘chadi
    public function index()
    {
        // Expired bo‘lgan bronlarni DB orqali o‘chiramiz (tez va professional)
        TableReservation::where('end_at', '<', now())->delete();

        // Qolgan bronlarni chiqaramiz
        $reservations = TableReservation::with('table')
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('admin.reservations.index', compact('reservations'));
    }

    // 🔹 STORE — yangi bron yaratish
    public function store(Request $request)
    {
          $request->validate([
        'table_id' => ['required', 'exists:tables,id'],

        'name' => ['required', 'string', 'min:2', 'max:100'],

        'phone' => [
            'required',
            'regex:/^[0-9]{9}$/'
        ],

        'email' => [
            'required',
            'email',
            'unique:table_reservations,email'
        ],

        'date' => [
            'required',
            'date',
            'after_or_equal:today'
        ],

        'start_time' => [
            'required',
            'date_format:H:i'
        ],

        'end_time' => [
            'required',
            'date_format:H:i',
            'after:start_time'
        ],

    ],[
        'table_id.required' => 'Stolni tanlang',
        'table_id.exists' => 'Tanlangan stol mavjud emas',

        'name.required' => 'Ismni kiriting',
        'name.min' => 'Ism kamida 2 ta belgidan iborat bo‘lishi kerak',
        'name.max' => 'Ism 100 ta belgidan oshmasligi kerak',

        'phone.required' => 'Telefon raqamni kiriting',
        'phone.regex' => 'Telefon 9 ta raqamdan iborat bo‘lishi kerak (masalan: 901234567)',

        'email.required' => 'Emailni kiriting',
        'email.email' => 'Email noto‘g‘ri formatda',
        'email.unique' => 'Bu email bilan bron allaqachon mavjud',

        'date.required' => 'Bron kunini tanlang',
        'date.after_or_equal' => 'O‘tgan kunni tanlash mumkin emas',

        'start_time.required' => 'Boshlanish vaqtini tanlang',
        'start_time.date_format' => 'Vaqt formati noto‘g‘ri',

        'end_time.required' => 'Tugash vaqtini tanlang',
        'end_time.date_format' => 'Vaqt formati noto‘g‘ri',
        'end_time.after' => 'Tugash vaqti boshlanish vaqtidan keyin bo‘lishi kerak',
    ]);

$table = DiningTable::find($request->table_id);

if(!$table){
    return back()->withErrors(['table_id' => 'Tanlangan stol mavjud emas'])->withInput();
}

// Shu stol bandligini tekshirish
$booked = TableReservation::where('table_id', $table->id)
    ->where('date', $request->date)
    ->where(function($q) use ($request) {
        $q->where('start_time', '<', $request->end_time)
          ->where('end_time', '>', $request->start_time);
    })
    ->exists();

if($booked){
    return back()->withErrors([
        'table_id' => "{$table->capacity} kishilik stol siz tanlagan sana va vaqtda mavjud emas"
    ])->withInput();
}

// 🔥 END_AT
$endAt = Carbon::createFromFormat('Y-m-d H:i', $request->date.' '.$request->end_time);

TableReservation::create([
    'table_id'   => $table->id,
    'date'       => $request->date,
    'start_time' => $request->start_time,
    'end_time'   => $request->end_time,
    'end_at'     => $endAt,
    'name'       => $request->name,
    'phone'      => $request->phone,
    'email'      => $request->email,
]);

return redirect()->back()   // yoki return back()
    ->with('success','Sizning broningiz muvaffaqiyatli saqlandi')
    ->withFragment('book_section'); // bu qismi anchor qo‘shadi

    }

    // 🔹 EDIT — bronni tahrirlash
    public function edit(TableReservation $reservation)
    {
        $tables = DiningTable::orderBy('capacity')->get();
        return view('admin.reservations.edit', compact('reservation','tables'));
    }

    // 🔹 UPDATE — bronni yangilash
    public function update(Request $request, TableReservation $reservation)
    {
 $request->validate([
        'table_id' => ['required', 'exists:tables,id'],

        'name' => ['required', 'string', 'min:2', 'max:100'],

        'phone' => [
            'required',
            'regex:/^[0-9]{9}$/'
        ],

        'email' => [
            'required',
            'email',
            Rule::unique('table_reservations', 'email')->ignore($reservation->id),
        ],

        'date' => [
            'required',
            'date',
            'after_or_equal:today'
        ],

        'start_time' => [
            'required',
            'date_format:H:i'
        ],

        'end_time' => [
            'required',
            'date_format:H:i',
            'after:start_time'
        ],

    ],[
        'table_id.required' => 'Stolni tanlang',
        'table_id.exists' => 'Tanlangan stol mavjud emas',

        'name.required' => 'Ismni kiriting',
        'name.min' => 'Ism kamida 2 ta belgidan iborat bo‘lishi kerak',
        'name.max' => 'Ism 100 ta belgidan oshmasligi kerak',

        'phone.required' => 'Telefon raqamni kiriting',
        'phone.regex' => 'Telefon 9 ta raqamdan iborat bo‘lishi kerak (masalan: 901234567)',

        'email.required' => 'Emailni kiriting',
        'email.email' => 'Email noto‘g‘ri formatda',
        'email.unique' => 'Bu email bilan bron mavjud',

        'date.required' => 'Bron kunini tanlang',
        'date.after_or_equal' => 'O‘tgan kunni tanlash mumkin emas',

        'start_time.required' => 'Boshlanish vaqtini tanlang',
        'start_time.date_format' => 'Vaqt formati noto‘g‘ri',

        'end_time.required' => 'Tugash vaqtini tanlang',
        'end_time.date_format' => 'Vaqt formati noto‘g‘ri',
        'end_time.after' => 'Tugash vaqti boshlanish vaqtidan keyin bo‘lishi kerak',
    ]);

        // End_at serverda hisoblanadi
        $endAt = Carbon::createFromFormat('Y-m-d H:i', $request->date.' '.$request->end_time);

        $reservation->update([
            'table_id'   => $request->table_id,
            'name'       => $request->name,
            'phone'      => $request->phone,
            'email'      => $request->email,
            'date'       => $request->date,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'end_at'     => $endAt,
        ]);

        return redirect()
            ->route('admin.reservations.index')
            ->with('success','Bron yangilandi');
    }

    // 🔹 DESTROY — bronni o‘chirish
    public function destroy(TableReservation $reservation)
    {
        $reservation->delete();
        return back()->with('success','Bron o‘chirildi');
    }
}
