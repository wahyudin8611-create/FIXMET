<?php

namespace App\Http\Controllers;

use App\Models\RepairGuide;

class RepairGuideController extends Controller
{
    public function show(RepairGuide $repairGuide)
    {
        $repairGuide->load('steps', 'diagnosis.device');

        return view('repair-guides.show', compact('repairGuide'));
    }
}
