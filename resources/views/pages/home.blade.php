@extends('layouts.app')
@section('title', 'Nimbusdock')
@section('meta_description', 'Nimbusdock in Santiago: For local business in Santiago, Nimbusdock uses Library Business instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Santiago · Local business</p>
<h1>Library Business</h1>
<p>Nimbusdock in Santiago: For local business in Santiago, Nimbusdock uses Library Business instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Nimbusdock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Nimbusdock keeps</h2>
<p class="lede">These six books are the operating record for Library Business. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Library Business</h3><p>Job title, Booked for, Quantity, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Library Business</h3><p>Account, Contact, Quantity, Window end</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Nimbusdock</h3><p>Reference, Chase on, Receipt sent, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Language, Hourly rate, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Library Business</h3><p>Supplier contact, Contract until, Quality ok, Tax number</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Nimbusdock</h3><p>Owner, Closed, Severity, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Nimbusdock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@library-business.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@library-business.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
