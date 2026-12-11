<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Review;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FishLinkController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->where('stock', '>', 0)->latest();
        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(fn($sub) => $sub->where('name', 'like', "%{$q}%")
                ->orWhere('seller_name', 'like', "%{$q}%")
                ->orWhere('location', 'like', "%{$q}%"));
        }
        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('category', $request->category);
        }
        if ($request->filled('location') && $request->location !== 'All') {
            $query->where('location', 'like', '%'.$request->location.'%');
        }
        if ($request->boolean('delivery')) $query->where('delivery_available', true);

        return view('fishlink.index', [
            'products' => $query->get(),
            'categories' => ['Seafood', 'Prawn', 'Crab', 'Shellfish'],
            'reviews' => Review::latest()->take(6)->get(),
            'filters' => $request->only('q', 'category', 'location', 'delivery'),
        ]);
    }

    public function loginForm() { return view('fishlink.login'); }

    public function login(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'role' => ['required', 'in:buyer,seller'],
        ]);
        session(['fishlink_user' => $data]);
        return redirect()->route($data['role'] === 'seller' ? 'seller' : 'home')
            ->with('success', 'Welcome to FishLink, '.$data['name'].'!');
    }

    public function logout()
    {
        session()->forget('fishlink_user');
        return redirect()->route('home')->with('success', 'You have logged out.');
    }

    public function switchMode($mode)
    {
        abort_unless(in_array($mode, ['buyer', 'seller']), 404);
        if (!session('fishlink_user')) return redirect()->route('login');
        $user = session('fishlink_user');
        $user['role'] = $mode;
        session(['fishlink_user' => $user]);
        return redirect()->route($mode === 'seller' ? 'seller' : 'home');
    }

    public function switchLanguage($language)
    {
        abort_unless(in_array($language, ['en', 'ms', 'zh']), 404);
        session(['locale' => $language]);
        app()->setLocale($language);
        return back();
    }

    private function requireUser()
    {
        if (!session('fishlink_user')) return redirect()->route('login');
        return null;
    }

    public function sellerDashboard()
    {
        if ($redirect = $this->requireUser()) return $redirect;
        $name = session('fishlink_user.name');
        $products = Product::where('seller_name', $name)->latest()->get();
        $orders = Order::where('seller_name', $name)->latest()->get();
        return view('fishlink.seller', compact('products', 'orders'));
    }

    public function createProduct()
    {
        if ($redirect = $this->requireUser()) return $redirect;
        return view('fishlink.product-form', ['product' => new Product()]);
    }

    public function storeProduct(Request $request)
    {
        if ($redirect = $this->requireUser()) return $redirect;
        $data = $this->validateProduct($request);
        $data['seller_name'] = session('fishlink_user.name');
        Product::create($data);
        return redirect()->route('seller')->with('success', 'Your listing has been added.');
    }

    public function editProduct(Product $product)
    {
        if ($redirect = $this->requireUser()) return $redirect;
        abort_unless($product->seller_name === session('fishlink_user.name'), 403);
        return view('fishlink.product-form', compact('product'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        if ($redirect = $this->requireUser()) return $redirect;
        abort_unless($product->seller_name === session('fishlink_user.name'), 403);
        $data = $this->validateProduct($request);
        $data['seller_name'] = session('fishlink_user.name');
        $product->update($data);
        return redirect()->route('seller')->with('success', 'Listing updated.');
    }

    public function deleteProduct(Product $product)
    {
        if ($redirect = $this->requireUser()) return $redirect;
        abort_unless($product->seller_name === session('fishlink_user.name'), 403);
        $product->delete();
        return redirect()->route('seller')->with('success', 'Listing deleted.');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:Seafood,Prawn,Crab,Shellfish'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'in:kg,pack,piece'],
            'location' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1000'],
            'emoji' => ['required', 'string', 'max:12'],
            'delivery_available' => ['nullable', 'boolean'],
        ]);
    }

    public function showProduct(Product $product)
    {
        return view('fishlink.show', [
            'product' => $product,
            'reviews' => Review::where('seller_name', $product->seller_name)->latest()->get(),
        ]);
    }

    public function storeOrder(Request $request, Product $product)
    {
        if ($redirect = $this->requireUser()) return $redirect;
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'delivery_address' => ['required', 'string', 'max:250'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);
        if ($data['quantity'] > $product->stock) {
            return back()->withErrors(['quantity' => 'There is not enough stock available.'])->withInput();
        }
        Order::create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'seller_name' => $product->seller_name,
            'buyer_name' => session('fishlink_user.name'),
            'quantity' => $data['quantity'],
            'unit' => $product->unit,
            'delivery_address' => $data['delivery_address'],
            'note' => $data['note'] ?? null,
            'status' => 'Requested',
        ]);
        $product->decrement('stock', $data['quantity']);
        return redirect()->route('orders')->with('success', 'Your order request has been submitted.');
    }


public function updateOrderStatus(Request $request, Order $order)
{
    if ($redirect = $this->requireUser()) return $redirect;

    $data = $request->validate([
        'status' => ['required', 'in:Accepted,Rejected'],
    ]);

    // Only the seller who owns this order can update it.
    if ($order->seller_name !== session('fishlink_user.name')) {
        abort(403, 'You are not authorised to update this order.');
    }

    // Only Requested orders can be updated.
    if ($order->status !== 'Requested') {
        return back()->with('error', 'This order has already been processed.');
    }

    DB::transaction(function () use ($order, $data) {

        $lockedOrder = Order::whereKey($order->id)
            ->lockForUpdate()
            ->firstOrFail();

        // Check again in case the order was updated elsewhere.
        if ($lockedOrder->status !== 'Requested') {
            return;
        }

        if ($data['status'] === 'Rejected' && $lockedOrder->product_id) {
            $product = Product::whereKey($lockedOrder->product_id)
                ->lockForUpdate()
                ->first();

            // Restore the reserved stock.
            if ($product) {
                $product->increment('stock', $lockedOrder->quantity);
            }
        }

        $lockedOrder->update([
            'status' => $data['status'],
        ]);
    });

    return back()->with(
        'success',
        'Order has been ' . strtolower($data['status']) . ' successfully.'
    );
}


    public function orders()
    {
        if ($redirect = $this->requireUser()) return $redirect;
        $user = session('fishlink_user');
        $orders = Order::where($user['role'] === 'seller' ? 'seller_name' : 'buyer_name', $user['name'])
            ->latest()->get();
        return view('fishlink.orders', compact('orders'));
    }

    public function reviews()
    {
        return view('fishlink.reviews', ['reviews' => Review::latest()->get()]);
    }

    public function storeReview(Request $request)
    {
        if ($redirect = $this->requireUser()) return $redirect;
        $data = $request->validate([
            'seller_name' => ['required', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);
        $data['buyer_name'] = session('fishlink_user.name');
        Review::create($data);
        return redirect()->route('reviews')->with('success', 'Thank you for your review.');
    }

    public function reportForm() { return view('fishlink.report'); }

    public function storeReport(Request $request)
    {
        if ($redirect = $this->requireUser()) return $redirect;
        $data = $request->validate([
            'type' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:1500'],
        ]);
        $data['reporter_name'] = session('fishlink_user.name');
        Report::create($data);
        return redirect()->route('home')->with('success', 'Your report has been received.');
    }

    public function about() { return view('fishlink.about'); }
    public function chats() { return view('fishlink.chats'); }
    public function profile() { return view('fishlink.profile'); }
}
