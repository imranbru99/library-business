@extends('layouts.app')
@section('title', 'Library Business')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Nimbusdock in Santiago: For local business in Santiago, Nimbusdock uses Library Business instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Library Business</h3><p>Job title, Booked for, Quantity, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Library Business</h3><p>Account, Contact, Quantity, Window end</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Nimbusdock</h3><p>Reference, Chase on, Receipt sent, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Language, Hourly rate, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Library Business</h3><p>Supplier contact, Contract until, Quality ok, Tax number</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Nimbusdock</h3><p>Owner, Closed, Severity, File reference</p></div></a></div>
</div></section>
@endsection
