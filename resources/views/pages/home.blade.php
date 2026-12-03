@extends('layouts.app')
@section('title', 'Keelhouse')
@section('meta_description', 'Keelhouse keeps Quote Generator Manufacturing on one screen so a manufacturing team in Karachi can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Karachi · Manufacturing</p>
<h1>Quote Generator Manufacturing</h1>
<p>Keelhouse keeps Quote Generator Manufacturing on one screen so a manufacturing team in Karachi can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Keelhouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Keelhouse keeps</h2>
<p class="lede">These six books are the operating record for Quote Generator Manufacturing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Quote Generator Manufacturing</h3><p>Quote number, Prospect, Valid until, Good quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Quote Generator Manufacturing</h3><p>Account, Contact, City, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Keelhouse</h3><p>Payer, Issued, Tax, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Role title, Shift, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Quote Generator Manufacturing</h3><p>Item, Supplier SKU, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Keelhouse</h3><p>Owner, Location, What happened, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Keelhouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@quote-generator-manufacturing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@quote-generator-manufacturing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
