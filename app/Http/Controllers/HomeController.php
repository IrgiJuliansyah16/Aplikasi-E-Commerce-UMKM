<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $reqsearch = $request->get('search');  
        $produkdb = Produk::leftJoin('kategori','produk.id_kategori','=','kategori.id')
                    ->select('kategori.nama_kategori','produk.*')
                    ->where('produk.stock', '>', 0);

        // Fetch approved reviews
        $approvedReviews = \App\Models\Review::where('status', 'approved')->latest()->take(10)->get();

        $data = [
            'title'     => 'FashionTrend',
            'kategori'  => Kategori::All(),
            'produk'    => $produkdb->latest()->paginate(8),
            'approvedReviews' => $approvedReviews,
        ];
        return view('contents.frontend.home', $data);
    }

    public function kategori(Request $request, $id)
    {
        $category = Kategori::findOrFail($id);

        // Get stores (users) that have products in this category
        $stores = User::whereHas('produk', function ($query) use ($id) {
            $query->where('id_kategori', $id);
        })->get();

        // For each store, get their products in this category
        $storesWithProducts = $stores->map(function ($store) use ($id) {
            $store->produk_in_category = $store->produk()->where('id_kategori', $id)->get();
            return $store;
        });

        $data = [
            'title' => $category->nama_kategori,
            'kategori' => Kategori::all(),
            'storesWithProducts' => $storesWithProducts,
        ];

        return view('contents.frontend.kategori', $data);
    }

    public function search(Request $request)
    {
        $reqsearch = $request->get('keyword');  
        $produkdb = Produk::leftJoin('kategori','produk.id_kategori','=','kategori.id')
            ->select('kategori.nama_kategori','produk.*')
            ->when($reqsearch, function($query, $reqsearch){
                $search = '%'.$reqsearch.'%';
                return $query->whereRaw('nama_kategori like ? or nama_produk like ?', [
                        $search, $search
                    ]);
            });
        $data = [
            'title'     => 'Cari : '.$reqsearch,
            'kategori'  => Kategori::All(),
            'produk'    => $produkdb->latest()->paginate(8),
        ];
        return view('contents.frontend.kategori', $data);
    }

    public function produk(Request $request, $id)
    {
        $reqsearch = $request->get('keyword');  
        $produkdb = Produk::leftJoin('kategori','produk.id_kategori','=','kategori.id')
            ->select('kategori.nama_kategori','produk.*')->where('produk.id', $id)->first();

        if(!$produkdb){ abort('404'); }

        $data = [
            'title'     => $produkdb->nama_produk,
            'kategori'  => Kategori::All(),
            'profil_toko' => User::find(1),
            'edit'      => $produkdb,
        ];
        return view('contents.frontend.produk', $data);
    }

    public function redir_admin(){
        return redirect('admin');
    }

    public function toko($id)
    {
        $store = User::findOrFail($id);

        // Calculate average rating and total review count for the store's products
        $productIds = $store->produk()->pluck('id');
        $reviews = \App\Models\Review::whereIn('produk_id', $productIds)->where('status', 'approved');

        $averageRating = $reviews->avg('rating');
        $reviewCount = $reviews->count();

        return view('contents.frontend.toko', [
            'title' => $store->nama_usaha ?? 'Toko',
            'store' => $store,
            'kategori' => Kategori::all(),
            'averageRating' => $averageRating,
            'reviewCount' => $reviewCount,
        ]);
    }

    public function produkByStore($id)
    {
        $store = User::findOrFail($id);
        $products = $store->produk()->paginate(12);

        return view('contents.frontend.produk_by_store', [
            'title' => 'Produk dari ' . ($store->nama_usaha ?? 'Toko'),
            'store' => $store,
            'products' => $products,
            'kategori' => Kategori::all(),
        ]);
    }

    public function storeList()
    {
        $stores = User::all();

        return view('contents.frontend.store_list', [
            'title' => 'Daftar Toko',
            'stores' => $stores,
        ]);
    }
}
