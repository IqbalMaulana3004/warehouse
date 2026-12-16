<?php

namespace App\Http\Controllers;

use App\Models\Bastb;
use App\Models\Warehouse;

class BastbController extends Controller
{
    public function show(Bastb $bastb)
    {
        $items = $bastb->outbounds()
            ->with('item')
            ->get()
            ->map(function ($row) {
                return (object) [
                    'code_id'          => $row->item->code_id ?? '-',
                    'item_description' => $row->item->description ?? '-',
                    'sn_msisdn'        => $row->sn_msisdn,
                    'qty'              => $row->qty,
                ];
            });

        $managerName = Warehouse::first()?->manager_name ?? 'Iqbal Maulana';

        return view('bastb-print', [
            'bastbNo'     => $bastb->bastb_no,
            'date'        => $bastb->bastb_date,
            'toLokal'     => $bastb->to_lokal,
            'projectId'   => $bastb->project_id,
            'city'        => $bastb->city,
            'items'       => $items,
            'managerName' => $managerName,
        ]);
    }
}