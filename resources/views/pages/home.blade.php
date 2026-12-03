@extends('layouts.app')
@section('title', 'Civicroom')
@section('meta_description', 'For education in Auckland, Civicroom uses Student Portal instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Auckland · Education</p>
<h1>Student Portal</h1>
<p>For education in Auckland, Civicroom uses Student Portal instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Civicroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Civicroom keeps</h2>
<p class="lede">These six books are the operating record for Student Portal. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Student Portal</h3><p>Student code, Course, Enrolled, Present</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Student Portal</h3><p>Learner, Guardian, Attendance, Active</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Civicroom</h3><p>Reference, Money note, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Auckland</h3><p>Skill, Crew note, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Student Portal</h3><p>Supplier contact, Minimum order, Contract until, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Civicroom</h3><p>Owner, Closed, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Civicroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@student-portal.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@student-portal.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
