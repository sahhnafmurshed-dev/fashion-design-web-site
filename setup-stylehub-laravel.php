<?php
// StyleHub (Laravel). Run from the root of a fresh Laravel project:  php setup.php
$files = [];
$files['database/migrations/2025_01_01_000000_create_shop_tables.php'] = <<<'__FILE_END__'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', fn(Blueprint $t) => $t->boolean('is_admin')->default(false));
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name'); 
            $t->decimal('price', 10, 2); $t->unsignedInteger('stock')->default(0);
            $t->string('size')->nullable(); $t->string('emoji')->nullable(); $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->decimal('total', 10, 2); $t->string('status')->default('pending');
            $t->string('address'); $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained();
            $t->unsignedInteger('qty'); $t->decimal('price', 10, 2); $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('order_items'); Schema::dropIfExists('orders');
        Schema::dropIfExists('products'); Schema::dropIfExists('categories');
        Schema::table('users', fn(Blueprint $t) => $t->dropColumn('is_admin'));
    }
};
__FILE_END__;
$files['database/seeders/DatabaseSeeder.php'] = <<<'__FILE_END__'
<?php
namespace Database\Seeders;
use App\Models\{Category, Product, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        (new User)->forceFill(['name' => 'Admin', 'email' => 'admin@shop.test', 'password' => Hash::make('password'), 'is_admin' => true])->save();
        (new User)->forceFill(['name' => 'Customer', 'email' => 'user@shop.test', 'password' => Hash::make('password')])->save();
        $ids = [];
        foreach (['Men', 'Women', 'Kids', 'Accessories'] as $n) $ids[$n] = Category::create(['name' => $n])->id;
        foreach ([
            ['Classic White Tee', 'Men', 19.99, 25, '👕'], ['Denim Jacket', 'Men', 59.99, 12, '🧥'], ['Chino Shorts', 'Men', 29.99, 18, '🩳'],
            ['Summer Dress', 'Women', 44.99, 15, '👗'], ['Silk Blouse', 'Women', 39.99, 10, '👚'], ['High Heels', 'Women', 64.99, 8, '👠'],
            ['Kids Hoodie', 'Kids', 24.99, 20, '🧒'], ['Kids Sneakers', 'Kids', 32.99, 14, '👟'], ['Mini Raincoat', 'Kids', 27.99, 3, '🧥'],
            ['Leather Handbag', 'Accessories', 79.99, 6, '👜'], ['Sunglasses', 'Accessories', 24.99, 22, '🕶️'],
            ['Wool Scarf', 'Accessories', 17.99, 4, '🧣'], ['Baseball Cap', 'Accessories', 14.99, 30, '🧢'],
        ] as [$n, $c, $p, $s, $e]) Product::create(['category_id' => $ids[$c], 'name' => $n, 'price' => $p, 'stock' => $s, 'emoji' => $e,
            'size' => $c == 'Accessories' ? 'One size' : 'S–XL']);
    }
}
__FILE_END__;
$files['public/css/style.css'] = <<<'__FILE_END__'
:root{--bg:#f6f6f4;--card:#fff;--tx:#1c1c1c;--mu:#6b6b6b;--bd:#e3e3df;--ac:#111;--act:#fff;--bad:#b3261e;--hdr:#111;--hdt:#fff;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
@media(prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#121212;--card:#1c1c1c;--tx:#eee;--mu:#9a9a9a;--bd:#333;--ac:#f2f2f2;--act:#111;--bad:#ff8a80;--hdr:#1c1c1c;--hdt:#fff}}
:root[data-theme="dark"]{--bg:#121212;--card:#1c1c1c;--tx:#eee;--mu:#9a9a9a;--bd:#333;--ac:#f2f2f2;--act:#111;--bad:#ff8a80;--hdr:#1c1c1c;--hdt:#fff}
html{scroll-padding-top:env(safe-area-inset-top,0px)}
*{box-sizing:border-box}
body{margin:0;font:15px/1.45 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:var(--bg);color:var(--tx)}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);background:var(--hdr);z-index:10}
header{position:sticky;top:env(safe-area-inset-top,0px);z-index:11;background:var(--hdr);color:var(--hdt);display:flex;flex-wrap:wrap;align-items:center;gap:8px;padding:10px 14px}
header b{font-size:18px;margin-right:auto}
nav{display:flex;flex-wrap:wrap;gap:6px}
button,select,input{font:inherit}
button{background:var(--ac);color:var(--act);border:0;border-radius:8px;padding:8px 12px;cursor:pointer}
button.g{background:transparent;color:var(--tx);border:1px solid var(--bd)}
header button{background:transparent;color:var(--hdt);border:1px solid #fff5}
header button.on{background:var(--hdt);color:var(--hdr)}
button:disabled{opacity:.4;cursor:default}
main{max-width:1000px;margin:0 auto;padding:16px}
input,select{width:100%;padding:9px;border:1px solid var(--bd);border-radius:8px;background:var(--card);color:var(--tx)}
td select{width:auto}
.bar{display:flex;gap:8px;margin-bottom:14px}.bar select{width:auto}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px}
.card{background:var(--card);border:1px solid var(--bd);border-radius:12px;padding:12px;display:flex;flex-direction:column;gap:6px}
.img{font-size:56px;text-align:center;background:var(--bg);border-radius:8px;padding:10px}
small,.mu{color:var(--mu)}.bad{color:var(--bad)}
.row{display:flex;justify-content:space-between;align-items:center;gap:8px}
.tw{overflow-x:auto}
table{width:100%;border-collapse:collapse;background:var(--card);border:1px solid var(--bd)}
th,td{padding:9px 10px;border-bottom:1px solid var(--bd);text-align:left;white-space:nowrap}
.form{gap:8px;max-width:460px;margin-top:14px}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px;margin-bottom:16px}
.stats b{font-size:24px}
.badge{padding:2px 8px;border-radius:99px;border:1px solid var(--bd);font-size:12px}
.bars div{display:flex;align-items:center;gap:8px;margin:4px 0}
.bars span{width:90px;flex:none}.bars i{display:block;height:12px;background:var(--ac);border-radius:6px}
#toast{position:fixed;left:50%;bottom:calc(20px + env(safe-area-inset-bottom,0px));transform:translateX(-50%);background:var(--ac);color:var(--act);padding:8px 14px;border-radius:99px;opacity:0;transition:.2s;pointer-events:none;z-index:20}
#toast.on{opacity:1}
header a{color:var(--hdt);border:1px solid #fff5;border-radius:8px;padding:8px 12px;text-decoration:none}
header a.on{background:var(--hdt);color:var(--hdr)}
header form{margin:0}
a.btn{display:inline-block;background:var(--ac);color:var(--act);border-radius:8px;padding:8px 12px;text-decoration:none}
.flash{padding:10px 14px;border-radius:8px;margin-bottom:12px;background:var(--card);border:1px solid var(--bd)}
.flash.bad{border-color:var(--bad)}
td form{display:inline}
__FILE_END__;
$files['app/Models/Category.php'] = <<<'__FILE_END__'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model {
    protected $guarded = [];
    public function products() { return $this->hasMany(Product::class); }
}
__FILE_END__;
$files['app/Models/Order.php'] = <<<'__FILE_END__'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model {
    protected $guarded = [];
    const STATUSES = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
}
__FILE_END__;
$files['app/Models/OrderItem.php'] = <<<'__FILE_END__'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OrderItem extends Model {
    protected $guarded = [];
    public function product() { return $this->belongsTo(Product::class); }
}
__FILE_END__;
$files['app/Models/Product.php'] = <<<'__FILE_END__'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model {
    protected $guarded = [];
    public function category() { return $this->belongsTo(Category::class); }
}
__FILE_END__;
$files['app/Http/Controllers/AuthController.php'] = <<<'__FILE_END__'
<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};
class AuthController extends Controller {
    public function login(Request $r) {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($c)) {
            $r->session()->regenerate();
            return redirect()->intended(auth()->user()->is_admin ? '/admin' : '/');
        }
        return back()->withErrors(['email' => 'Invalid email or password'])->onlyInput('email');
    }
    public function register(Request $r) {
        $d = $r->validate(['name' => 'required', 'email' => 'required|email|unique:users', 'password' => 'required|min:6|confirmed']);
        Auth::login(User::create(['name' => $d['name'], 'email' => $d['email'], 'password' => Hash::make($d['password'])]));
        return redirect('/');
    }
    public function logout(Request $r) {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/');
    }
}
__FILE_END__;
$files['app/Http/Controllers/CartController.php'] = <<<'__FILE_END__'
<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
class CartController extends Controller {
    public function index() {
        $cart = session('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get();
        $total = $products->sum(fn($p) => $p->price * $cart[$p->id]);
        return view('cart', compact('products', 'cart', 'total'));
    }
    public function add(Product $product) {
        if ($product->stock < 1) return back()->with('err', 'Out of stock');
        $cart = session('cart', []);
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + 1, $product->stock);
        session(['cart' => $cart]);
        return back()->with('ok', 'Added to cart');
    }
    public function update(Request $r, Product $product) {
        $cart = session('cart', []);
        if ((int) $r->qty < 1) unset($cart[$product->id]); else $cart[$product->id] = min((int) $r->qty, $product->stock);
        session(['cart' => $cart]);
        return back();
    }
    public function remove(Product $product) {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);
        return back();
    }
}
__FILE_END__;
$files['app/Http/Controllers/OrderController.php'] = <<<'__FILE_END__'
<?php
namespace App\Http\Controllers;
use App\Models\{Order, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class OrderController extends Controller {
    public function index() {
        $orders = Order::where('user_id', auth()->id())->with('items.product')->latest()->get();
        return view('orders', compact('orders'));
    }
    public function store(Request $r) {
        $r->validate(['address' => 'required|string|max:255']);
        $cart = session('cart', []);
        if (!$cart) return back()->with('err', 'Your cart is empty');
        DB::transaction(function () use ($r, $cart) {
            $order = Order::create(['user_id' => auth()->id(), 'address' => $r->address, 'total' => 0]);
            $total = 0;
            foreach (Product::whereIn('id', array_keys($cart))->lockForUpdate()->get() as $p) {
                $q = min($cart[$p->id], $p->stock);
                if ($q < 1) continue;
                $order->items()->create(['product_id' => $p->id, 'qty' => $q, 'price' => $p->price]);
                $p->decrement('stock', $q);
                $total += $q * $p->price;
            }
            $order->update(['total' => $total]);
        });
        session()->forget('cart');
        return redirect()->route('orders')->with('ok', 'Order placed successfully!');
    }
}
__FILE_END__;
$files['app/Http/Controllers/ShopController.php'] = <<<'__FILE_END__'
<?php
namespace App\Http\Controllers;
use App\Models\{Category, Product};
use Illuminate\Http\Request;
class ShopController extends Controller {
    public function index(Request $r) {
        $products = Product::with('category')
            ->when($r->q, fn($q, $v) => $q->where('name', 'like', "%$v%"))
            ->when($r->category, fn($q, $v) => $q->where('category_id', $v))
            ->latest()->get();
        return view('shop', ['products' => $products, 'categories' => Category::all()]);
    }
    public function show(Product $product) { return view('show', compact('product')); }
}
__FILE_END__;
$files['app/Http/Controllers/Admin/DashboardController.php'] = <<<'__FILE_END__'
<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Category, Order, Product};
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller {
    public function index() {
        $by = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->where('orders.status', '!=', 'cancelled')
            ->selectRaw('categories.name as n, SUM(order_items.qty * order_items.price) as t')
            ->groupBy('categories.name')->pluck('t', 'n');
        return view('admin.dashboard', [
            'products' => Product::count(), 'orders' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'revenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
            'by' => $by, 'mx' => max(1, (float) ($by->max() ?? 0)), 'cats' => Category::all(),
            'recent' => Order::with('user')->latest()->take(5)->get(),
            'low' => Product::where('stock', '<', 5)->get(),
        ]);
    }
}
__FILE_END__;
$files['app/Http/Controllers/Admin/OrderController.php'] = <<<'__FILE_END__'
<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class OrderController extends Controller {
    public function index() { return view('admin.orders', ['orders' => Order::with('user', 'items.product')->latest()->get()]); }
    public function update(Request $r, Order $order) {
        $s = $r->validate(['status' => ['required', Rule::in(Order::STATUSES)]])['status'];
        $was = $order->status;
        $k = ($s == 'cancelled' && $was != 'cancelled') ? 1 : (($was == 'cancelled' && $s != 'cancelled') ? -1 : 0);
        if ($k) foreach ($order->items()->with('product')->get() as $i)
            $i->product->update(['stock' => max(0, $i->product->stock + $k * $i->qty)]);
        $order->update(['status' => $s]);
        return back()->with('ok', 'Status updated');
    }
}
__FILE_END__;
$files['app/Http/Controllers/Admin/ProductController.php'] = <<<'__FILE_END__'
<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Category, OrderItem, Product};
use Illuminate\Http\Request;
class ProductController extends Controller {
    private function rules() {
        return ['category_id' => 'required|exists:categories,id', 'name' => 'required|max:255', 
            'price' => 'required|numeric|min:0', 'stock' => 'required|integer|min:0', 'size' => 'nullable', 'emoji' => 'nullable|max:8'];
    }
    public function index() { return view('admin.products', ['products' => Product::with('category')->latest()->get()]); }
    public function create() { return view('admin.form', ['product' => new Product, 'categories' => Category::all()]); }
    public function store(Request $r) {
        Product::create($r->validate($this->rules()));
        return redirect()->route('admin.products.index')->with('ok', 'Product added');
    }
    public function edit(Product $product) { return view('admin.form', ['product' => $product, 'categories' => Category::all()]); }
    public function update(Request $r, Product $product) {
        $product->update($r->validate($this->rules()));
        return redirect()->route('admin.products.index')->with('ok', 'Product updated');
    }
    public function destroy(Product $product) {
        if (OrderItem::where('product_id', $product->id)->exists())
            return back()->with('err', 'Cannot delete: product is part of existing orders. Set stock to 0 instead.');
        $product->delete();
        return back()->with('ok', 'Product deleted');
    }
}
__FILE_END__;
$files['app/Http/Middleware/AdminOnly.php'] = <<<'__FILE_END__'
<?php
namespace App\Http\Middleware;
use Closure;
class AdminOnly {
    public function handle($request, Closure $next) {
        abort_unless(auth()->user()?->is_admin, 403, 'Admins only');
        return $next($request);
    }
}
__FILE_END__;
$files['resources/views/cart.blade.php'] = <<<'__FILE_END__'
@extends('layout')
@section('content')
<h2>Shopping cart</h2>
@if($products->isEmpty())<p class="mu">Your cart is empty.</p><a class="btn" href="{{ route('shop') }}">Continue shopping</a>
@else
<div class="tw"><table><tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
@foreach($products as $p)
<tr><td>{{ $p->emoji ?: '🛍️' }} {{ $p->name }}</td><td>${{ number_format($p->price, 2) }}</td>
<td><form method="post" action="{{ route('cart.update', $p) }}">@csrf<input type="hidden" name="qty" value="{{ $cart[$p->id] - 1 }}"><button class="g">−</button></form>
 {{ $cart[$p->id] }}
<form method="post" action="{{ route('cart.update', $p) }}">@csrf<input type="hidden" name="qty" value="{{ $cart[$p->id] + 1 }}"><button class="g">+</button></form></td>
<td>${{ number_format($p->price * $cart[$p->id], 2) }}</td>
<td><form method="post" action="{{ route('cart.remove', $p) }}">@csrf<button class="g">Remove</button></form></td></tr>
@endforeach</table></div>
@auth
<form method="post" action="{{ route('checkout') }}" class="card form">@csrf<h3>Checkout · Total ${{ number_format($total, 2) }}</h3>
<input name="address" placeholder="Delivery address" required><button>Place order (cash on delivery)</button></form>
@else<p class="card form">Total ${{ number_format($total, 2) }} · <a href="{{ route('login') }}">Login</a> or <a href="{{ route('register') }}">register</a> to checkout.</p>@endauth
@endif
@endsection
__FILE_END__;
$files['resources/views/layout.blade.php'] = <<<'__FILE_END__'
<!doctype html>
<html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>StyleHub – Online Fashion Store</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}"></head>
<body>
@php $adm = request()->is('admin*'); $on = fn($n) => request()->routeIs($n) ? 'on' : ''; @endphp
<header><b>StyleHub{{ $adm ? ' · Admin' : '' }}</b><nav>
@if($adm)
<a class="{{ $on('admin.dashboard') }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
<a class="{{ $on('admin.products.*') }}" href="{{ route('admin.products.index') }}">Products</a>
<a class="{{ $on('admin.orders.*') }}" href="{{ route('admin.orders.index') }}">Orders</a>
<a href="{{ route('shop') }}">← Store</a>
@else
<a class="{{ $on('shop') }}" href="{{ route('shop') }}">Shop</a>
<a class="{{ $on('cart') }}" href="{{ route('cart') }}">Cart ({{ array_sum(session('cart', [])) }})</a>
<a class="{{ $on('orders') }}" href="{{ route('orders') }}">My orders</a>
@auth
@if(auth()->user()->is_admin)<a href="{{ route('admin.dashboard') }}">Admin ⚙</a>@endif
<form method="post" action="{{ route('logout') }}">@csrf<button>Logout</button></form>
@else
<a href="{{ route('login') }}">Login</a><a href="{{ route('register') }}">Register</a>
@endauth
@endif
</nav></header>
<main>
@if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
@if(session('err'))<div class="flash bad">{{ session('err') }}</div>@endif
@if($errors->any())<div class="flash bad">{{ $errors->first() }}</div>@endif
@yield('content')
</main></body></html>
__FILE_END__;
$files['resources/views/login.blade.php'] = <<<'__FILE_END__'
@extends('layout')
@section('content')
<form method="post" action="{{ url('/login') }}" class="card form" style="margin:auto">@csrf<h3>Login</h3>
<input name="email" type="email" value="{{ old('email') }}" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required><button>Login</button></form>
@endsection
__FILE_END__;
$files['resources/views/orders.blade.php'] = <<<'__FILE_END__'
@extends('layout')
@section('content')
<h2>My orders</h2>
@forelse($orders as $o)
<div class="card" style="margin-bottom:10px"><div class="row"><b>Order #{{ $o->id }}</b><span class="badge">{{ ucfirst($o->status) }}</span></div>
<small>{{ $o->created_at->format('d M Y') }} · {{ $o->address }}</small>
@foreach($o->items as $i)<div class="row"><span>{{ $i->product->name }} × {{ $i->qty }}</span><span>${{ number_format($i->price * $i->qty, 2) }}</span></div>@endforeach
<b>Total ${{ number_format($o->total, 2) }}</b></div>
@empty<p class="mu">No orders yet.</p>@endforelse
@endsection
__FILE_END__;
$files['resources/views/register.blade.php'] = <<<'__FILE_END__'
@extends('layout')
@section('content')
<form method="post" action="{{ url('/register') }}" class="card form" style="margin:auto">@csrf<h3>Register</h3>
<input name="name" value="{{ old('name') }}" placeholder="Full name" required>
<input name="email" type="email" value="{{ old('email') }}" placeholder="Email" required>
<input name="password" type="password" placeholder="Password (min 6)" required>
<input name="password_confirmation" type="password" placeholder="Confirm password" required><button>Create account</button></form>
@endsection
__FILE_END__;
$files['resources/views/shop.blade.php'] = <<<'__FILE_END__'
@extends('layout')
@section('content')
<form class="bar" method="get"><input name="q" value="{{ request('q') }}" placeholder="Search products…">
<select name="category" onchange="this.form.submit()"><option value="">All</option>
@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select></form>
<div class="grid">
@forelse($products as $p)
<div class="card"><div class="img">{{ $p->emoji ?: '🛍️' }}</div><b>{{ $p->name }}</b><small>{{ $p->category->name }} · {{ $p->size }}</small>
<div class="row"><b>${{ number_format($p->price, 2) }}</b><small class="{{ $p->stock < 5 ? 'bad' : '' }}">{{ $p->stock ? $p->stock . ' left' : 'Sold out' }}</small></div>
<form method="post" action="{{ route('cart.add', $p) }}">@csrf<button style="width:100%" @disabled($p->stock < 1)>Add to cart</button></form></div>
@empty<p class="mu">No products found.</p>@endforelse
</div>
@endsection
__FILE_END__;
$files['resources/views/admin/dashboard.blade.php'] = <<<'__FILE_END__'
@extends('layout')
@section('content')
<h2>Admin dashboard</h2>
<div class="stats">
@foreach(['Products' => $products, 'Orders' => $orders, 'Revenue' => '$' . number_format($revenue, 2), 'Pending' => $pending] as $l => $v)
<div class="card"><small>{{ $l }}</small><b>{{ $v }}</b></div>@endforeach</div>
<div class="card bars"><b>Sales by category</b>
@foreach($cats as $c)@php $v = $by[$c->name] ?? 0; @endphp
<div><span>{{ $c->name }}</span><i style="width:{{ $v / $mx * 60 }}%"></i><small>${{ number_format($v, 2) }}</small></div>@endforeach</div>
<h3>Low stock (under 5)</h3>
@forelse($low as $p)<div>{{ $p->emoji ?: '🛍️' }} {{ $p->name }} — <span class="bad">{{ $p->stock }} left</span></div>@empty<p class="mu">All products are well stocked.</p>@endforelse
<h3>Recent orders</h3>
@forelse($recent as $o)<div>#{{ $o->id }} · {{ $o->user->name }} · ${{ number_format($o->total, 2) }} · {{ ucfirst($o->status) }}</div>@empty<p class="mu">No orders yet.</p>@endforelse
@endsection
__FILE_END__;
$files['resources/views/admin/form.blade.php'] = <<<'__FILE_END__'
@extends('layout')
@section('content')
<h2>{{ $product->exists ? 'Edit' : 'Add' }} product</h2>
<form method="post" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="card form">
@csrf @if($product->exists) @method('PUT') @endif
<input name="name" placeholder="Name" value="{{ old('name', $product->name) }}" required>
<select name="category_id">@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select>
<input name="price" type="number" step="0.01" min="0" placeholder="Price" value="{{ old('price', $product->price) }}" required>
<input name="stock" type="number" min="0" placeholder="Stock" value="{{ old('stock', $product->stock) }}" required>
<input name="size" placeholder="Sizes" value="{{ old('size', $product->size ?? 'S–XL') }}">
<input name="emoji" placeholder="Emoji icon" value="{{ old('emoji', $product->emoji ?? '👕') }}" maxlength="8">
<div class="row"><button>Save</button><a class="btn" href="{{ route('admin.products.index') }}">Cancel</a></div></form>
@endsection
__FILE_END__;
$files['resources/views/admin/orders.blade.php'] = <<<'__FILE_END__'
@extends('layout')
@section('content')
<h2>Customer orders</h2>
<div class="tw"><table><tr><th>#</th><th>Customer</th><th>Items</th><th>Total</th><th>Date</th><th>Status</th></tr>
@forelse($orders as $o)
<tr><td>{{ $o->id }}</td><td>{{ $o->user->name }}<br><small>{{ $o->address }}</small></td>
<td>{{ $o->items->map(fn($i) => $i->product->name . ' ×' . $i->qty)->join(', ') }}</td>
<td>${{ number_format($o->total, 2) }}</td><td>{{ $o->created_at->format('d M Y') }}</td>
<td><form method="post" action="{{ route('admin.orders.update', $o) }}">@csrf @method('PATCH')
<select name="status" onchange="this.form.submit()">@foreach(\App\Models\Order::STATUSES as $s)<option value="{{ $s }}" @selected($o->status == $s)>{{ ucfirst($s) }}</option>@endforeach</select></form></td></tr>
@empty<tr><td colspan="6">No orders yet.</td></tr>@endforelse</table></div>
@endsection
__FILE_END__;
$files['resources/views/admin/products.blade.php'] = <<<'__FILE_END__'
@extends('layout')
@section('content')
<div class="row"><h2>Products</h2><a class="btn" href="{{ route('admin.products.create') }}">+ Add product</a></div>
<div class="tw"><table><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr>
@foreach($products as $p)
<tr><td>{{ $p->emoji ?: '🛍️' }} {{ $p->name }}</td><td>{{ $p->category->name }}</td><td>${{ number_format($p->price, 2) }}</td><td>{{ $p->stock }}</td>
<td><a class="btn" href="{{ route('admin.products.edit', $p) }}">Edit</a>
<form method="post" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="g">Delete</button></form></td></tr>
@endforeach</table></div>
@endsection
__FILE_END__;
$files['routes/web.php'] = <<<'__FILE_END__'
<?php
use App\Http\Controllers\{AuthController, CartController, OrderController, ShopController};
use App\Http\Controllers\Admin\{DashboardController, OrderController as AdminOrder, ProductController};
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'index'])->name('shop');

Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');

Route::view('/login', 'login')->name('login');
Route::view('/register', 'register')->name('register');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', AdminOnly::class])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class)->except('show');
    Route::get('orders', [AdminOrder::class, 'index'])->name('orders.index');
    Route::patch('orders/{order}', [AdminOrder::class, 'update'])->name('orders.update');
});
__FILE_END__;
foreach ($files as $path => $content) {
    if (!is_dir(dirname($path))) mkdir(dirname($path), 0777, true);
    file_put_contents($path, $content . "\n");
    echo "created $path\n";
}
echo "\nDone. Now run: php artisan migrate --seed && php artisan serve\n";
