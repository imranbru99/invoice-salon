@extends('layouts.app')
@section('title', 'Marrowfield')
@section('meta_description', 'Invoice Salon is the operating desk Marrowfield uses in Sydney for salon and wellness work: customers, stock, money, and the people on the salon.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sydney · Salon and wellness</p>
<h1>Invoice Salon</h1>
<p>Invoice Salon is the operating desk Marrowfield uses in Sydney for salon and wellness work: customers, stock, money, and the people on the salon.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Marrowfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Marrowfield keeps</h2>
<p class="lede">These six books are the operating record for Invoice Salon. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Invoice Salon</h3><p>Service, Stylist, Price, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Invoice Salon</h3><p>Account, Contact, Owner, Window end</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Marrowfield</h3><p>Payer, Due, Tax, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sydney</h3><p>Role title, Hourly rate, Hours this week, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Invoice Salon</h3><p>Item, Pack quantity, Ships from, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Marrowfield</h3><p>Location, Closed, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Marrowfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@invoice-salon.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@invoice-salon.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
