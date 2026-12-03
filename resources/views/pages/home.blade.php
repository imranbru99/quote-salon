@extends('layouts.app')
@section('title', 'Summitloft')
@section('meta_description', 'Amsterdam is where Summitloft put Quote Salon. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Salon and wellness</p>
<h1>Quote Salon</h1>
<p>Amsterdam is where Summitloft put Quote Salon. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Summitloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Summitloft keeps</h2>
<p class="lede">These six books are the operating record for Quote Salon. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Quote Salon</h3><p>Service, Stylist, Price, Retail product used</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Quote Salon</h3><p>Account, Contact, Opened, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Summitloft</h3><p>Payer, Net, Tax, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Role title, Phone, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Quote Salon</h3><p>Item, Lead days, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Summitloft</h3><p>File reference, Minutes, Next step, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Summitloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@quote-salon.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@quote-salon.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
