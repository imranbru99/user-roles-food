@extends('layouts.app')
@section('title', 'Nimbusdesk')
@section('meta_description', 'User Roles Food at Nimbusdesk is how a Mumbai kitchen opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mumbai · Restaurant</p>
<h1>User Roles Food</h1>
<p>User Roles Food at Nimbusdesk is how a Mumbai kitchen opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Nimbusdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Nimbusdesk keeps</h2>
<p class="lede">These six books are the operating record for User Roles Food. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>User Roles Food</h3><p>Ticket, Table, Course, Bill</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · User Roles Food</h3><p>Guest, Favourite dish, Usual covers, Account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Nimbusdesk</h3><p>Money record, Tax, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mumbai</h3><p>Person, Hours this week, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · User Roles Food</h3><p>Supplier, Preferred, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Nimbusdesk</h3><p>Owner, Location, Closed, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Nimbusdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@user-roles-food.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@user-roles-food.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
