<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $qrCode = QrCode::size(50)->generate('Hello, Laravel 11!');
        $qrCodeImage = 'data:image/png;base64,' . base64_encode($qrCode);

        $base64Image = base64_encode(file_get_contents(asset('images/logo.jpg')));

        $pdf = Pdf::loadView('test.index', compact('qrCodeImage','base64Image'))
        ->setOption('fontDir', public_path('fonts'))
        ->setOption('fontCache', public_path('fonts'))
        ->setOption('defaultFont', 'Biro')
        ->setOption('isHtml5ParserEnabled', true)  // Ensure HTML5 parser is enabled for better rendering
        ->setOption('isPhpEnabled', true); // Enable PHP if needed for other functionality (such as advanced CSS)

        return $pdf->stream();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
