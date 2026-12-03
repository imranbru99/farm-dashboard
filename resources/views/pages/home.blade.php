@extends('layouts.app')
@section('title', 'Brightpost')
@section('meta_description', 'In Auckland, Brightpost runs Farm Dashboard as the daily book of the farm, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Auckland · Agriculture</p>
<h1>Farm Dashboard</h1>
<p>In Auckland, Brightpost runs Farm Dashboard as the daily book of the farm, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Brightpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Brightpost keeps</h2>
<p class="lede">These six books are the operating record for Farm Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Dashboard</h3><p>Field, Crop or herd, Irrigated, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Dashboard</h3><p>Account, Contact, Credit ok, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brightpost</h3><p>Money record, Payer, Paid, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Auckland</h3><p>Person, Role title, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Dashboard</h3><p>Supplier, Supplier SKU, Pack quantity, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brightpost</h3><p>Entry, Time, Location, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Brightpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
