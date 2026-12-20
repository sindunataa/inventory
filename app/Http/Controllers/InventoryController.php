<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
    // ini adalah data dummy
    private array $items = [
        [
            'sku' => 'ATK-001', 
            'name' => 'Kertas HVS A4', 
            'stock' => 25, 
            'min_stock' => 10
        ],
        [
            'sku' => 'ATK-002', 
            'name' => 'Pulpen Hitam',  
            'stock' => 4,  
            'min_stock' => 12
        ],
        [
            'sku' => 'ATK-003', 
            'name' => 'Mouse USB',  
            'stock' => 12,  
            'min_stock' => 12
        ],
    ];

    # ini adalah contoller index
    public function index(Request $request)
    {
        $q = $request->query('q');

        $items = [];
        foreach ($this->items as $item) {
            if (! $q || str_contains(strtolower($item['name']), strtolower($q))) {
                $items[] = $item;
            }
        }
    
        return view('inventory.index', ['items' => $items]);
    }

    public function show(string $sku)
    {
        foreach ($this->items as $item) {
            if ($item['sku'] === $sku) {
                return view('inventory.show', ['item' => $item]);
            }
        }
    
        abort(404);   // SKU tidak ditemukan → halaman 404
    }

}
