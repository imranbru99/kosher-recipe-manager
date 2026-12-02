@extends('layouts.app')

@section('title', 'Kosherpot')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Judaism</p>
        <h1>Kosherpot</h1>
        <p>Kosherpot stores a recipe, whether it is meat, dairy, or pareve, and the hechsher notes for a Passover version.</p>
        <p>Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Recipes</a></div>
        <ul><li><strong>Recipe</strong> — recorded on each recipes row.</li><li><strong>Category</strong> — recorded on each recipes row.</li><li><strong>Serves</strong> — recorded on each recipes row.</li><li><strong>Passover version</strong> — recorded on each recipes row.</li><li><strong>Hechsher note</strong> — recorded on each recipes row.</li><li><strong>Last made</strong> — recorded on each recipes row.</li><li><strong>Method</strong> — recorded on each recipes row.</li></ul>
    </div>
</section>
@endsection
