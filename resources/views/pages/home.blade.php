@extends('layouts.app')
@section('title', 'Northtable')
@section('meta_description', 'Property Listing Manager is the operating desk Northtable uses in Johannesburg for real estate work: customers, stock, money, and the people on the portfolio.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Johannesburg · Real estate</p>
<h1>Property Listing Manager</h1>
<p>Property Listing Manager is the operating desk Northtable uses in Johannesburg for real estate work: customers, stock, money, and the people on the portfolio.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Northtable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Northtable keeps</h2>
<p class="lede">These six books are the operating record for Property Listing Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Property Listing Manager</h3><p>Property code, Address, Units, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Property Listing Manager</h3><p>Account, Contact, Customer since, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Northtable</h3><p>Currency, Late fee, Approved, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Johannesburg</h3><p>Phone, Hired, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Property Listing Manager</h3><p>Ships from, Supply note, Last cost, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Northtable</h3><p>Location, What happened, Witness, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Northtable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@property-listing-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@property-listing-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
