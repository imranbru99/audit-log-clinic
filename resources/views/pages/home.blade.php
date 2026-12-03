@extends('layouts.app')
@section('title', 'Kindredandco')
@section('meta_description', 'Kathmandu is where Kindredandco put Audit Log Clinic. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Kathmandu · Healthcare</p>
<h1>Audit Log Clinic</h1>
<p>Kathmandu is where Kindredandco put Audit Log Clinic. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Kindredandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Kindredandco keeps</h2>
<p class="lede">These six books are the operating record for Audit Log Clinic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Audit Log Clinic</h3><p>Chart, Clinician, Fee, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Audit Log Clinic</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Kindredandco</h3><p>Currency, Money note, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Kathmandu</h3><p>Station, Skill, Emergency contact, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Audit Log Clinic</h3><p>Supplier SKU, Next delivery, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Kindredandco</h3><p>Witness, Next step, Extra note, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Kindredandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@audit-log-clinic.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@audit-log-clinic.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
