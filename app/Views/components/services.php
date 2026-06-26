<section class="py-24">

<div class="container mx-auto">

<div class="text-center mb-16">

<h2 class="text-4xl font-bold">
Our Services
</h2>

</div>

<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

<?php foreach($services as $service): ?>

<div class="p-8 rounded-xl shadow">

<h3 class="font-bold text-xl mb-4">

<?= esc($service['title']); ?>

</h3>

<p>

<?= esc($service['description']); ?>

</p>

</div>

<?php endforeach; ?>

</div>

</div>

</section>