@extends('layouts.app')
@section('title', 'Invoice Salon')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Invoice Salon is the operating desk Marrowfield uses in Sydney for salon and wellness work: customers, stock, money, and the people on the salon.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Invoice Salon</h3><p>Service, Stylist, Price, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Invoice Salon</h3><p>Account, Contact, Owner, Window end</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Marrowfield</h3><p>Payer, Due, Tax, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sydney</h3><p>Role title, Hourly rate, Hours this week, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Invoice Salon</h3><p>Item, Pack quantity, Ships from, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Marrowfield</h3><p>Location, Closed, What happened, Witness</p></div></a></div>
</div></section>
@endsection
