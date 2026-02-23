<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public $products = [
        [
            'id' => 1,
            'title' => 'HP16D0195NF',
            'price' => 'Intel i5 12th Gen',
            'image' => 'HP16D0195NF.jpg',
            'description' => 'Laptop polyvalent conçu pour la bureautique et
multimédia.'
        ],
        [
            'id' => 2,
            'title' => 'HP14424U3EA',
            'price' => 'Intel i3 11th Gen',
            'image' => 'HP14424U3EA.jpg',
            'description' => 'Portable léger adapté aux tâches quotidiennes.'
        ],
        [
            'id' => 3,
            'title' => 'HUA6901443442959',
            'price' => 'Ryzen 5 4600H',
            'image' => 'HUA6901443442959.jpg',
            'description' => 'Bonne performance pour bureautique + montage
léger.'
        ],
        [
            'id' => 4,
            'title' => 'NXATHEF002',
            'price' => 'Intel i7 10th Gen',
            'image' => 'NXATHEF002.jpg',
            'description' => 'Portable professionnel avec écran Full HD.'
        ],
    ];
    public function index() {
        return view('products.index', ['products'=>$this->products]);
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
        $product = array_filter($this->products, function($product) use ($id){
            return $product['id'] == $id;
        });
        return view('products.show', ['product'=>isset($product)?reset($product):null]);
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
